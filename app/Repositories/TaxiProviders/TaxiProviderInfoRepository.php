<?php

namespace App\Repositories\TaxiProviders;

use App\Models\Taxi\Info\TaxiProviderGeneralInfo;
use App\Repositories\BaseRepository;

class TaxiProviderInfoRepository extends BaseRepository
{

    protected function model(): string
    {
        return TaxiProviderGeneralInfo::class;
    }
}
