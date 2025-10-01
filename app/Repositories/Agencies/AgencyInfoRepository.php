<?php

namespace App\Repositories\Agencies;

use App\Models\Agencies\Info\AgencyGeneralInfo;
use App\Repositories\BaseRepository;

class AgencyInfoRepository extends BaseRepository
{

    protected function model(): string
    {
        return AgencyGeneralInfo::class;
    }
}
