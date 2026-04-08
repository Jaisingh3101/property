<?php

namespace App\Http\Controllers;

use App\Models\ValuationLead;
use App\Models\ValuationSubmission;
use App\Models\ValuationHistory;
use App\Models\ValuationBank;
use App\Models\ValuationPropertyType;
use App\Models\Employee;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\ValuationExport;
use Maatwebsite\Excel\Facades\Excel;

class ValuationLeadController extends Controller
{
    public function export()
    {
        return Excel::download(new ValuationExport, 'valuation_report.xlsx');
    }
    public function index()
    {
        $leads = ValuationLead::with(['bank', 'propertyType'])->get();
        return view('valuation_leads.index', compact('leads'));
    }

    public function create()
    {
        $banks = ValuationBank::all()->pluck('name', 'id');
        $propertyTypes = ValuationPropertyType::all()->pluck('name', 'id');
        $employees = Employee::where('created_by', Auth::user()->creatorId())->get()->pluck('name', 'id');
        return view('valuation_leads.create', compact('banks', 'propertyTypes', 'employees'));
    }

    public function store(Request $request)
    {
        $lead = new ValuationLead();
        $lead->bank_id = $request->bank_id;
        $lead->property_type_id = $request->property_type_id;
        $lead->agent_name = $request->agent_name;
        $lead->address = $request->address;
        $lead->latitude = $request->latitude;
        $lead->longitude = $request->longitude;
        $lead->status = 'PENDING';
        
        $slaDays = Utility::getValByName('valuation_sla_days') ?? 3;
        $lead->due_date = date('Y-m-d', strtotime("+$slaDays days"));
        
        $lead->save();

        return redirect()->route('valuation-leads.index')->with('success', __('Lead successfully created.'));
    }

    public function show($id)
    {
        $lead = ValuationLead::with(['bank', 'propertyType', 'submission'])->find($id);
        $history = ValuationHistory::where('address', 'like', '%' . $lead->address . '%')->get();
        return view('valuation_leads.show', compact('lead', 'history'));
    }

    public function submit(Request $request, $id)
    {
        $lead = ValuationLead::findOrFail($id);
        
        $submission = new ValuationSubmission();
        $submission->lead_id = $lead->id;
        $submission->data = $request->data;
        $submission->latitude = $request->lat;
        $submission->longitude = $request->long;
        $submission->save();

        $lead->status = 'SURVEYED';
        $lead->save();

        // Create History record
        $history = new ValuationHistory();
        $history->address = $lead->address;
        $history->latitude = $submission->latitude;
        $history->longitude = $submission->longitude;
        $history->amount = $request->amount ?? 0;
        $history->valuation_date = date('Y-m-d');
        $history->lead_id = $lead->id;
        $history->data = $submission->data;
        $history->save();

        return redirect()->back()->with('success', __('Valuation submitted successfully.'));
    }

    public function history($id)
    {
        $lead = ValuationLead::findOrFail($id);
        $history = ValuationHistory::where('address', 'like', '%' . $lead->address . '%')->get();
        return view('valuation_leads.history', compact('lead', 'history'));
    }
}
