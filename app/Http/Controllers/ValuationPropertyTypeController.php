<?php

namespace App\Http\Controllers;

use App\Models\ValuationPropertyType;
use Illuminate\Http\Request;

class ValuationPropertyTypeController extends Controller
{
    public function index()
    {
        $propertyTypes = ValuationPropertyType::all();
        return view('valuation_property_types.index', compact('propertyTypes'));
    }

    public function create()
    {
        return view('valuation_property_types.create');
    }

    public function store(Request $request)
    {
        $type = new ValuationPropertyType();
        $type->name = $request->name;
        $type->save();

        return redirect()->route('valuation-property-types.index')->with('success', __('Property type successfully created.'));
    }

    public function edit($id)
    {
        $type = ValuationPropertyType::find($id);
        return view('valuation_property_types.edit', compact('type'));
    }

    public function update(Request $request, $id)
    {
        $type = ValuationPropertyType::find($id);
        $type->name = $request->name;
        $type->save();

        return redirect()->route('valuation-property-types.index')->with('success', __('Property type successfully updated.'));
    }

    public function destroy($id)
    {
        $type = ValuationPropertyType::find($id);
        $type->delete();

        return redirect()->route('valuation-property-types.index')->with('success', __('Property type successfully deleted.'));
    }
}
