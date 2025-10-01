<?php

namespace App\Repositories\User;

use App\Models\Users\UserPermissions;
use App\Repositories\BaseRepository;

class UserPermissionRepository extends BaseRepository
{

    protected function model(): string
    {
        return UserPermissions::class;
    }
}
