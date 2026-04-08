<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ValuationBank;
use App\Models\ValuationLead;
use App\Models\ValuationSubmission;
use App\Models\ValuationBankForm;
use App\Models\ValuationPropertyType;
use Illuminate\Support\Facades\Auth;

class AuctionAuditController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_leads' => ValuationLead::count(),
            'pending' => ValuationLead::where('status', 'PENDING')->count(),
            'surveyed' => ValuationLead::where('status', 'SURVEYED')->count(),
            'verified' => ValuationLead::where('status', 'VERIFIED')->count(),
        ];
        
        $settings = \App\Models\Utility::settings();
        $slaDays = $settings['valuation_sla_days'] ?? 3;

        $leads = ValuationLead::with('bank', 'propertyType')->latest()->get()->map(function($lead) use ($slaDays) {
            $lead->has_history = false;
            if ($lead->latitude && $lead->longitude) {
                // Approximate 1 degree = 111km. 50m = 0.00045 degrees approx.
                // Using basic box check for performance if needed, but keeping it simple for now.
                $lead->has_history = ValuationSubmission::where('latitude', '!=', null)
                    ->whereRaw("ABS(latitude - ?) < 0.0005 AND ABS(longitude - ?) < 0.0005", [$lead->latitude, $lead->longitude])
                    ->exists();
            }

            // SLA Check
            $lead->is_delayed = false;
            if ($lead->status != 'VERIFIED') {
                $created = \Carbon\Carbon::parse($lead->created_at);
                if ($created->diffInDays(\Carbon\Carbon::now()) >= $slaDays) {
                   $lead->is_delayed = true;
                }
            }
            return $lead;
        });

        $banks = ValuationBank::all();
        $pTypes = ValuationPropertyType::all();
        $employees = \App\Models\User::where('type', 'Employee')->get();

        return view('valuation.dashboard', compact('stats', 'leads', 'banks', 'pTypes', 'employees'));
    }

    public function agentDashboard()
    {
        $leads = ValuationLead::where('status', 'PENDING')->with('bank', 'propertyType')->get();
        return view('valuation.agent_dashboard', compact('leads'));
    }

    public function survey($id)
    {
        $lead = ValuationLead::findOrFail($id);
        $bankForm = ValuationBankForm::where('bank_id', $lead->bank_id)
            ->where('property_type_id', $lead->property_type_id)
            ->first();

        if (!$bankForm) {
            return back()->with('error', 'Form format not defined for this bank/property type.');
        }

        return view('valuation.survey', compact('lead', 'bankForm'));
    }

    public function submitSurvey(Request $request, $id)
    {
        $lead = ValuationLead::findOrFail($id);
        
        $data = $request->except(['_token', 'lat', 'long']);

        // Handle File Uploads
        foreach ($request->allFiles() as $key => $file) {
            $path = $file->store('surveys', 'public');
            $data[$key] = '/storage/' . $path;
        }

        // Save submission data with coordinates from device
        ValuationSubmission::create([
            'lead_id' => $lead->id,
            'data' => $data,
            'latitude' => $request->lat,
            'longitude' => $request->long,
        ]);

        $lead->update(['status' => 'SURVEYED']);

        return redirect()->route('auction.dashboard')->with('success', 'Survey submitted! Files uploaded successfully.');
    }

    // ─── Route-aliased methods (routes use short names) ───

    /** Route: auction.store → POST auction-audit/store */
    public function store(Request $request)
    {
        ValuationLead::create([
            'bank_id'          => $request->bank_id,
            'property_type_id' => $request->property_type_id,
            'agent_name'       => $request->agent_name,
            'address'          => $request->address,
            'latitude'         => $request->latitude,
            'longitude'        => $request->longitude,
            'status'           => 'PENDING',
        ]);
        return back()->with('success', 'New Survey Task Dispatched!');
    }

    /** Route: auction.verify → GET auction-audit/verify/{id} */
    public function verify($id)
    {
        $lead = ValuationLead::with('bank', 'propertyType', 'submission')->findOrFail($id);

        $history = [];
        if ($lead->latitude && $lead->longitude) {
            $history = ValuationSubmission::with(['lead.bank'])
                ->where('latitude', '!=', null)
                ->whereRaw(
                    'ABS(latitude - ?) < 0.0005 AND ABS(longitude - ?) < 0.0005',
                    [$lead->latitude, $lead->longitude]
                )
                ->latest()->take(5)->get();
        }

        return view('valuation.verify', compact('lead', 'history'));
    }

    /** Route: auction.approve → POST auction-audit/approve/{id} */
    public function approve($id)
    {
        $lead = ValuationLead::findOrFail($id);
        $lead->update(['status' => 'VERIFIED']);
        return redirect()->route('auction.dashboard')->with('success', 'Lead Verified & Certified!');
    }

    /** Route: auction.report → GET auction-audit/report/{id} */
    public function report($id)
    {
        return $this->report_view($id);
    }

    /** Internal helper – also used by report() */
    public function getHistory($id)
    {
        $lead = ValuationLead::findOrFail($id);
        if (!$lead->latitude || !$lead->longitude) return response()->json([]);

        $history = ValuationSubmission::with(['lead.bank'])
            ->where('latitude', '!=', null)
            ->whereRaw(
                'ABS(latitude - ?) < 0.0005 AND ABS(longitude - ?) < 0.0005',
                [$lead->latitude, $lead->longitude]
            )
            ->latest()->get();

        return response()->json($history);
    }


    // ─── NEW: Step 1 – receive uploaded HTML + bank/type then go to mapper ───

    public function processHtml(Request $request)
    {
        $request->validate([
            'bank_id'          => 'required',
            'property_type_id' => 'required',
            'html_content'     => 'required',
        ]);

        session([
            'temp_html' => $request->html_content,
            'temp_bank' => $request->bank_id,
            'temp_type' => $request->property_type_id,
        ]);

        return redirect()->route('auction.forms.mapper');
    }

    // ─── NEW: Step 2 – visual click-to-map page ───

    public function visualMapper()
    {
        $html = session('temp_html');
        if (!$html) {
            return redirect()->route('auction.forms.create')
                             ->with('error', 'Please upload HTML first.');
        }

        $bank = ValuationBank::find(session('temp_bank'));
        $type = ValuationPropertyType::find(session('temp_type'));

        return view('valuation.forms.visual_mapper', compact('html', 'bank', 'type'));
    }

    // ─── NEW: Step 3 – save Blade template + fields JSON to DB ───

    public function saveVisualDesign(Request $request)
    {
        // fetch() sends JSON body — decode it
        $body = $request->json()->all();
        $modifiedHtml = $body['modified_html'] ?? $request->input('modified_html', '');
        $fieldsJson   = $body['fields_json']   ?? $request->input('fields_json', '[]');

        $bank = ValuationBank::find(session('temp_bank'));
        $type = ValuationPropertyType::find(session('temp_type'));

        if (!$bank || !$type) {
            return response()->json(['success' => false, 'message' => 'Session expired. Please start over.'], 422);
        }

        $bankCode = strtolower($bank->code);
        $typeSlug = strtolower(str_replace(' ', '_', $type->name));

        // Save modified HTML as Blade: resources/views/valuation/reports/{bankCode}/{typeSlug}.blade.php
        $dir = resource_path("views/valuation/reports/{$bankCode}");
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        // Wrap in @verbatim..@endverbatim zone if needed, but keep raw HTML for now
        file_put_contents("{$dir}/{$typeSlug}.blade.php", $modifiedHtml);

        // Save agent-fillable fields schema
        $fields = is_array($fieldsJson)
            ? $fieldsJson
            : (json_decode($fieldsJson, true) ?? []);

        ValuationBankForm::updateOrCreate(
            ['bank_id' => $bank->id, 'property_type_id' => $type->id],
            ['fields'  => $fields]
        );

        session()->forget(['temp_html', 'temp_bank', 'temp_type']);

        return response()->json([
            'success'  => true,
            'message'  => 'Format saved! Agent survey form ready.',
            'redirect' => route('auction.forms.index'),
        ]);
    }

    // ─── NEW: Forms index page ───

    public function formsIndex()
    {
        $forms = ValuationBankForm::with('bank', 'propertyType')->get();
        return view('valuation.forms.index', compact('forms'));
    }

    /** Backward-compat aliases */
    public function storeLead(Request $request) { return $this->store($request); }
    public function verifyLead($id)             { return $this->verify($id);    }
    public function approveLead($id)            { return $this->approve($id);   }
    public function generateReport($id)         { return $this->report_view($id); }

    private function report_view($id)
    {
        $lead = ValuationLead::with('bank', 'propertyType', 'submission')->findOrFail($id);

        if ($lead->status != 'VERIFIED') {
            return back()->with('error', 'Lead must be VERIFIED before generating report.');
        }

        // ⚠️ Must match saveVisualDesign() slug format exactly
        $bankCode = strtolower($lead->bank->code);
        $typeSlug = strtolower(str_replace(' ', '_', $lead->propertyType->name));

        $viewPath = "valuation.reports.{$bankCode}.{$typeSlug}";
        $data     = $lead->submission->data ?? [];

        if (view()->exists($viewPath)) {
            return view($viewPath, compact('lead', 'data'));
        }

        return view('valuation.report_template', compact('lead'));
    }

    // ─── NEW: Forms create/upload page ───

    public function formsCreate()
    {
        $banks = ValuationBank::all();
        $types = ValuationPropertyType::all();
        return view('valuation.forms.create', compact('banks', 'types'));
    }
}
