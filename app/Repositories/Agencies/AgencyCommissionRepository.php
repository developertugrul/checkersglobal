<?php

namespace App\Repositories\Agencies;

use App\Models\Agencies\Commission;
use App\Repositories\BaseRepository;

class AgencyCommissionRepository extends BaseRepository
{

    protected function model(): string
    {
        return Commission::class;
    }
}
