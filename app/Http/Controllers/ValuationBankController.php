<?php

namespace App\Http\Controllers;

use App\Models\ValuationBank;
use Illuminate\Http\Request;

class ValuationBankController extends Controller
{
    public function index()
    {
        $banks = ValuationBank::all();
        return view('valuation_banks.index', compact('banks'));
    }

    public function create()
    {
        return view('valuation_banks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:valuation_banks,code|max:255',
        ]);

        $bank = new ValuationBank();
        $bank->name = $request->name;
        $bank->code = $request->code;
        $bank->save();

        return redirect()->route('valuation-banks.index')->with('success', __('Bank successfully created.'));
    }

    public function edit($id)
    {
        $bank = ValuationBank::find($id);
        return view('valuation_banks.edit', compact('bank'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:valuation_banks,code,' . $id,
        ]);

        $bank = ValuationBank::find($id);
        $bank->name = $request->name;
        $bank->code = $request->code;
        $bank->save();

        return redirect()->route('valuation-banks.index')->with('success', __('Bank successfully updated.'));
    }

    public function destroy($id)
    {
        $bank = ValuationBank::find($id);
        $bank->delete();

        return redirect()->route('valuation-banks.index')->with('success', __('Bank successfully deleted.'));
    }
}
