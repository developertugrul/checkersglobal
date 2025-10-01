<?php

namespace App\Repositories\TaxiProviders;

use App\Models\Taxi\TaxiProvider;
use App\Repositories\BaseRepository;

class TaxiProviderRepository extends BaseRepository
{
    protected function model(): string
    {
        return TaxiProvider::class;
    }
}
