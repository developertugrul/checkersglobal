<?php

namespace App\Models\Agencies;

use App\Models\Reservations\Reservations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    protected $table = 'commissions';
    protected $fillable = [
        'reservation_id',
        'agency_id',
        'referrer_agency_id',
        'source_type',
        'commission_rate',
        'commission_amount',
        'status',
        'earned_at',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservations::class, 'reservation_id');
    }

    public function agency()
    {
        return $this->belongsTo(Agencies::class, 'agency_id');
    }

    public function referrerAgency()
    {
        return $this->belongsTo(Agencies::class, 'referrer_agency_id');
    }
}
