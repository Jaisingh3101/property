<?php

namespace App\Exports;

use App\Models\ValuationLead;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ValuationExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $data = ValuationLead::with(['bank', 'propertyType', 'submission'])->get();
        
        $exportData = [];
        foreach ($data as $lead) {
            $exportData[] = [
                'ID' => $lead->id,
                'Bank' => $lead->bank->name ?? '',
                'Property Type' => $lead->propertyType->name ?? '',
                'Applicant/Agent' => $lead->agent_name,
                'Address' => $lead->address,
                'Status' => $lead->status,
                'Valuation Amount' => $lead->submission->amount ?? 'N/A',
                'Survey Date' => $lead->submission->created_at ?? 'N/A',
                'Due Date' => $lead->due_date,
            ];
        }

        return collect($exportData);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Bank',
            'Property Type',
            'Applicant/Agent',
            'Address',
            'Status',
            'Valuation Amount',
            'Survey Date',
            'Due Date',
        ];
    }
}
