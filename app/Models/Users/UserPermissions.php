<?php

namespace App\Models\Users;

use App\Models\Settings\Departments;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPermissions extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'permission',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Departments::class, 'department_id', 'id')->select('id', 'name', 'slug');
    }

}
