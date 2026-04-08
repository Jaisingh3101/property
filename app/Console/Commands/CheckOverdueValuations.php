<?php

namespace App\Console\Commands;

use App\Models\ValuationLead;
use App\Models\Utility;
use Illuminate\Console\Command;

class CheckOverdueValuations extends Command
{
    protected $signature = 'valuation:check-overdue';
    protected $description = 'Check for overdue valuation leads and send alerts.';

    public function handle()
    {
        $overdueLeads = ValuationLead::where('status', 'PENDING')
            ->where('due_date', '<', date('Y-m-d'))
            ->get();

        foreach ($overdueLeads as $lead) {
            // Send alert (e.g., email or notification)
            $this->info("Lead {$lead->id} is overdue at {$lead->address}. Sending alert...");

            // In a real system, you'd send a notification here.
            // Utility::sendEmailTemplate('valuation_overdue', [...]);
        }
    }
}
