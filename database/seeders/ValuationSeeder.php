<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ValuationBank;
use App\Models\ValuationPropertyType;
use App\Models\ValuationBankForm;
use App\Models\ValuationLead;

class ValuationSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Create Property Types
        $flat = ValuationPropertyType::updateOrCreate(['name' => 'FLAT']);
        $land = ValuationPropertyType::updateOrCreate(['name' => 'LAND AND BUILDING']);
        $rowHouse = ValuationPropertyType::updateOrCreate(['name' => 'ROW HOUSE']);

        // 2. Create Banks
        $sbi = ValuationBank::updateOrCreate(['code' => 'SBI'], ['name' => 'State Bank of India']);
        $icici = ValuationBank::updateOrCreate(['code' => 'ICICI'], ['name' => 'ICICI Bank Ltd']);
        $pnb = ValuationBank::updateOrCreate(['code' => 'PNB'], ['name' => 'Punjab National Bank']);
        $axis = ValuationBank::updateOrCreate(['code' => 'AXIS'], ['name' => 'AXIS Bank']);

        // 3. Create SBI FLAT Format (Exact 1:1)
        ValuationBankForm::updateOrCreate(
            ['bank_id' => $sbi->id, 'property_type_id' => $flat->id],
            ['fields' => [
                ['label' => 'Reference Number', 'type' => 'text', 'name' => 'ref_no'],
                ['label' => 'Date of Inspection', 'type' => 'date', 'name' => 'date_inspection'],
                ['label' => 'Name of Applicant', 'type' => 'text', 'name' => 'applicant_name'],
                ['label' => 'Property Address', 'type' => 'textarea', 'name' => 'property_address'],
                ['label' => 'Fair Market Value (Rs)', 'type' => 'number', 'name' => 'market_value'],
                ['label' => 'Realizable Value (Rs)', 'type' => 'number', 'name' => 'realizable_value'],
                ['label' => 'Distress Sale Value (Rs)', 'type' => 'number', 'name' => 'distress_value'],
                ['label' => 'DLC Value (Rs)', 'type' => 'number', 'name' => 'dlc_value'],
                ['label' => 'SECTION I: GENERAL', 'type' => 'section_header', 'name' => 'sec_1'],
                ['label' => 'Purpose of Valuation', 'type' => 'text', 'name' => 'valuation_purpose'],
                ['label' => 'Name of Owner', 'type' => 'text', 'name' => 'owner_name'],
                ['label' => 'SECTION II: APARTMENT BUILDING', 'type' => 'section_header', 'name' => 'sec_2'],
                ['label' => 'Age of Building (Years)', 'type' => 'number', 'name' => 'building_age'],
                ['label' => 'No. of Floors in Building', 'type' => 'number', 'name' => 'total_floors'],
                ['label' => 'Width of Road (ft)', 'type' => 'number', 'name' => 'road_width'],
                ['label' => 'Quality of Construction', 'type' => 'text', 'name' => 'const_quality'],
                ['label' => 'SECTION III: APARTMENT / FLAT', 'type' => 'section_header', 'name' => 'sec_3'],
                ['label' => 'Floor on which flat/apt is located', 'type' => 'text', 'name' => 'floor_no'],
                ['label' => 'Built-up Area (sqft)', 'type' => 'number', 'name' => 'built_up_area'],
                ['label' => 'Super Built-up Area (sqft)', 'type' => 'number', 'name' => 'super_area'],
                ['label' => 'No. of Rooms (BHK)', 'type' => 'text', 'name' => 'bhk'],
                ['label' => 'SECTION IV: MARKETABILITY', 'type' => 'section_header', 'name' => 'sec_4'],
                ['label' => 'Supply and Demand position', 'type' => 'text', 'name' => 'supply_demand'],
                ['label' => 'Proximity to Hospital/Railway etc', 'type' => 'text', 'name' => 'market_proximity'],
                ['label' => 'SECTION V: RATE CALCULATION', 'type' => 'section_header', 'name' => 'sec_5'],
                ['label' => 'Rate of Land (Rs/sqft)', 'type' => 'number', 'name' => 'land_rate'],
                ['label' => 'Rate of Construction (Rs/sqft)', 'type' => 'number', 'name' => 'const_rate'],
                ['label' => 'Composite Rate (Rs/sqft)', 'type' => 'number', 'name' => 'composite_rate'],
                ['label' => 'SECTION VII: VALUATION', 'type' => 'section_header', 'name' => 'sec_7'],
                ['label' => 'Final Value (Rs)', 'type' => 'number', 'name' => 'final_value'],
                ['label' => 'Property Photo 1', 'type' => 'file', 'name' => 'photo_1'],
                ['label' => 'Property Photo 2', 'type' => 'file', 'name' => 'photo_2'],
            ]]
        );

        // 4. Create ICICI FLAT Format
        ValuationBankForm::updateOrCreate(
            ['bank_id' => $icici->id, 'property_type_id' => $flat->id],
            ['fields' => [
                ['label' => 'Property GPS Coordinates', 'type' => 'text', 'name' => 'gps'],
                ['label' => 'Unit Number / Flat No', 'type' => 'text', 'name' => 'unit_no'],
                ['label' => 'Super Built Area', 'type' => 'number', 'name' => 'super_area'],
                ['label' => 'Occupancy Status', 'type' => 'text', 'name' => 'occupancy'],
                ['label' => 'Neighborhood (Posh/Mid/Low)', 'type' => 'text', 'name' => 'neighborhood'],
                ['label' => 'Main Entrance Photo', 'type' => 'file', 'name' => 'photo_entrance'],
                ['label' => 'Living Room Photo', 'type' => 'file', 'name' => 'photo_living'],
                ['label' => 'Marketability Rating (1-10)', 'type' => 'number', 'name' => 'market_rating']
            ]]
        );

        // Sample Lead for SBI
        ValuationLead::create([
            'bank_id' => $sbi->id,
            'property_type_id' => $flat->id,
            'agent_name' => 'Rajesh Kumar',
            'address' => 'Flat No. 402, Sunshine Residency, Noida Sector 15',
            'status' => 'PENDING',
            'data' => [
                'ref_no' => 'VAL/SBI/2023/101',
                'date_inspection' => '2023-10-25',
                'applicant_name' => 'Kaynat Sheikh & Mohammed Firdos Alam Shekl',
                'property_address' => 'Flat No. 402, Sunshine Residency, Noida Sector 15',
                'market_value' => 7500000,
                'realizable_value' => 6750000,
                'distress_value' => 5625000,
                'dlc_value' => 4500000,
                'valuation_purpose' => 'Mortgage',
                'owner_name' => 'Kaynat Sheikh',
                'building_age' => 5,
                'total_floors' => 12,
                'road_width' => 30,
                'const_quality' => 'Excellent',
                'floor_no' => '4th Floor',
                'built_up_area' => 1250,
                'super_area' => 1500,
                'bhk' => '3 BHK',
                'supply_demand' => 'High Demand',
                'market_proximity' => 'Hospital - 1km, Railway - 5km',
                'land_rate' => 3000,
                'const_rate' => 2000,
                'composite_rate' => 5000,
                'final_value' => 7500000,
            ]
        ]);
    }
}
