<?php

namespace App\Repositories\Media;

use App\Models\Files\Images\PhotoGallery;
use App\Repositories\BaseRepository;

class PhotoGalleryRepository extends BaseRepository
{

    protected function model(): string
    {
        return PhotoGallery::class;
    }
}
