<?php

namespace App\Repositories\Authorization;

use App\Models\Settings\Departments;
use App\Repositories\BaseRepository;

class DepartmentRepository extends BaseRepository
{

    protected function model(): string
    {
        return Departments::class;
    }
}
