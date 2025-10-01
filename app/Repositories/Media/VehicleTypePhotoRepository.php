<?php

namespace App\Repositories\Media;

use App\Models\Files\Images\VehicleTypePhoto;
use App\Repositories\BaseRepository;

class VehicleTypePhotoRepository extends BaseRepository
{

    protected function model(): string
    {
        return VehicleTypePhoto::class;
    }
}
