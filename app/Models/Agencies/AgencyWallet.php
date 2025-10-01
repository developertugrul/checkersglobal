<?php

namespace App\Models\Agencies;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id', 'balance', 'currency'
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agencies::class, 'agency_id');
    }
}


