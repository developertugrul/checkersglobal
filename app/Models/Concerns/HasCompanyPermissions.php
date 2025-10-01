<?php

namespace App\Models\Concerns;

use App\Models\Settings\Departments;
use App\Models\Users\UserPermissions;

trait HasCompanyPermissions
{
    /**
     * İlgili şirkette belirtilen departman-yetkisine sahip mi?
     */
    public function hasPermission(string $permission, string $departmentSlug): bool
    {
        // Admin her şeye erişir
        if (auth()->user()?->is_admin) {
            return true;
        }

        // Departman kaydı
        $department = Departments::where('slug', trim($departmentSlug))->first();
        if (! $department) {
            return false;
        }

        // Asıl yetki sorgusu
        return UserPermissions::query()
            ->where('user_id', $this->id)
            ->where('department_id', $department->id)
            ->where('permission', $permission)
            ->exists();
    }
}
