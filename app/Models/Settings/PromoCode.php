<?php

namespace App\Models\Settings;

use App\Casts\Decimal;
use App\Models\Reservations\Reservations;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromoCode extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'code',
        'description',
        'discount_amount',
        'discount_percentage',
        'valid_from',
        'valid_until',
        'is_active',
        'is_single_use',
        'usage_limit',
        'total_used',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'discount_amount' => Decimal::class,
        'discount_percentage' => Decimal::class,
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_active' => 'boolean',
        'is_single_use' => 'boolean',
        'usage_limit' => 'integer',
        'total_used' => 'integer',
    ];

    /* ——— RELATIONS ——— */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservations::class, 'promo_code_id');
    }
}
