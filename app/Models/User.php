<?php

namespace App\Models;

use App\Models\Agencies\Agencies;
use App\Models\Concerns\HasCompanyPermissions;
use App\Models\Reservations\ReservationRejects;
use App\Models\Reservations\Reservations;
use App\Models\Settings\PromoCode;
use App\Models\Taxi\TaxiProvider;
use App\Models\Users\UserPermissions;
use App\Models\Vehicles\Vehicles;
use App\Observers\User\UserObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use NotificationChannels\WebPush\HasPushSubscriptions;
use App\Notifications\VerifyEmail;
use App\Notifications\ResetPassword;

#[ObservedBy(UserObserver::class)]
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasApiTokens;
    use HasCompanyPermissions;
    use HasPushSubscriptions;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'is_active',
        'is_admin',
        'user_type',
        'agency_id',
        'taxi_provider_id',
        'top_user_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_admin' => 'boolean',
        ];
    }

    // protected $with = ['agency', 'permissions'];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agencies::class, 'agency_id', 'id');
    }

    public function taxiProvider(): BelongsTo
    {
        return $this->belongsTo(TaxiProvider::class, 'taxi_provider_id', 'id');
    }

    public function agencies(): HasMany
    {
        return $this->hasMany(Agencies::class, 'default_user_id', 'id');
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(UserPermissions::class, 'user_id', 'id');
    }

    public function reservations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Reservations::class, 'user_id');
    }

    public function createdReservations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Reservations::class, 'user_id');
    }

    public function approvedReservations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Reservations::class, 'approved_by');
    }

    public function driverReservations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Reservations::class, 'driver_id');
    }

    public function vehicles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Vehicles::class, 'driver_id');
    }

    public function ownedAgencies(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Agencies::class, 'owner_id');
    }

    public function ownedTaxiProviders(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Taxi\TaxiProvider::class, 'owner_id');
    }

    public function promoCodes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PromoCode::class, 'user_id');
    }

    public function createdPromoCodes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PromoCode::class, 'created_by');
    }

    public function updatedPromoCodes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PromoCode::class, 'updated_by');
    }

    public function createdProducts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Extras\Products::class, 'created_by');
    }

    public function updatedProducts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Extras\Products::class, 'updated_by');
    }

    public function destinations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Destination\Destinations::class, 'employee_id');
    }

    public function reservationRejects(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ReservationRejects::class, 'employee_id');
    }

    public function driverRejects(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ReservationRejects::class, 'driver_id');
    }

    /**
     * Send the password reset notification.
     *
     * @param string $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmail);
    }

    /**
     * Get user initials from name
     *
     * @return string
     */
    public function initials(): string
    {
        $name = trim($this->name);

        if (empty($name)) {
            return 'U';
        }

        $words = explode(' ', $name);

        if (count($words) === 1) {
            return strtoupper(substr($name, 0, 2));
        }

        $initials = '';
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }

        return substr($initials, 0, 2);
    }
}
