<?php

namespace App\Console\Commands;

use App\Services\Commissions\CommissionService;
use Illuminate\Console\Command;

class CheckCommissions extends Command
{
    protected $signature = 'check-commissions';
    protected $description = 'Process pending referral commissions and credit agency wallets when eligible';

    public function handle(CommissionService $service): int
    {
        $count = $service->processPendingCommissions();
        $this->info("Processed {$count} commissions.");
        return self::SUCCESS;
    }
}


