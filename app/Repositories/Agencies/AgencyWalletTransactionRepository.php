<?php

namespace App\Repositories\Agencies;

use App\Models\Agencies\AgencyWalletTransaction;
use App\Repositories\BaseRepository;

class AgencyWalletTransactionRepository extends BaseRepository
{

    protected function model(): string
    {
        return AgencyWalletTransaction::class;
    }
}
