<?php

namespace App\Models\Customers;

use App\Casts\Json;
use App\Casts\Date;
use App\Models\Agencies\Agencies;
use App\Models\Reservations\ReservationRejects;
use App\Models\Reservations\Reservations;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use JsonException;

class Customers extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'agency_id',
        'name',
        'email',
        'phone',
        'emergency_contact',
        'address_line_1',
        'address_line_2',
        'zip_code',
        'tax_number',
        'tax_office',
        'customer_type',
        'company_name',
        'nationality',
        'passport_number',
        'passport_issue_date',
        'passport_expiry_date',
        'birth_date',
        'visa_type',
        'visa_issue_date',
        'visa_expiry_date',
        'passport_image',
        'image',
        'active',
        'notes',
    ];

    protected $casts = [
        'emergency_contact' => Json::class,
        'notes' => Json::class,
        'active' => 'boolean',
        'visa_issue_date' => Date::class,
        'visa_expiry_date' => Date::class,
        'birth_date' => Date::class,
    ];

    /* ——— RELATIONS ——— */
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agencies::class, 'agency_id');
    }

    // public function location(): BelongsTo { return $this->belongsTo(Location::class,'location_id'); }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reservations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Reservations::class, 'customer_id');
    }

    public function reservationCustomerDetails(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Reservations\ReservationCustomerDetail::class, 'customer_id');
    }

    public function reservationRejects(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ReservationRejects::class, 'customer_id');
    }


    /**
     * @throws JsonException
     */
    public function getEmergencyContactAttribute($value)
    {
        return json_decode($value, false, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @throws JsonException
     */
    public function getNotesAttribute($value)
    {
        return json_decode($value, false, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @throws JsonException
     */
    public function setEmergencyContactAttribute($value): void
    {
        $this->attributes['emergency_contact'] = json_encode($value, JSON_THROW_ON_ERROR);
    }

    /**
     * @throws JsonException
     */
    public function setNotesAttribute($value): void
    {
        $this->attributes['notes'] = json_encode($value, JSON_THROW_ON_ERROR);
    }

    /* ——— HELPER METHODS ——— */

    /**
     * Müşteri aktif mi?
     */
    public function isActive(): bool
    {
        return $this->active === true;
    }

    /**
     * Müşteri türü
     */
    public function isIndividual(): bool
    {
        return $this->customer_type === 'individual';
    }

    public function isCorporate(): bool
    {
        return $this->customer_type === 'corporate';
    }

    /**
     * Müşteri özeti
     */
    public function getSummary(): string
    {
        $type = $this->isCorporate() ? 'Kurumsal' : 'Bireysel';
        $status = $this->isActive() ? 'Aktif' : 'Pasif';

        return "{$this->name} ({$type} - {$status})";
    }

    /**
     * Tam ad
     */
    public function getFullName(): string
    {
        return $this->name;
    }

    /**
     * İletişim bilgileri
     */
    public function getContactInfo(): array
    {
        return [
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address_line_1,
            'zip_code' => $this->zip_code,
        ];
    }

    /**
     * Acil durum kişisi bilgileri
     */
    public function getEmergencyContactInfo(): array
    {
        if (is_array($this->emergency_contact)) {
            return $this->emergency_contact;
        }

        return [];
    }

    /**
     * Vize bilgileri
     */
    public function hasValidVisa(): bool
    {
        if (!$this->visa_expiry_date) return false;

        $expiryDate = \Carbon\Carbon::parse($this->visa_expiry_date);
        return $expiryDate->isFuture();
    }

    /**
     * Pasaport bilgileri
     */
    public function hasValidPassport(): bool
    {
        if (!$this->passport_expiry_date) return false;

        $expiryDate = \Carbon\Carbon::parse($this->passport_expiry_date);
        return $expiryDate->isFuture();
    }

    /**
     * Müşteri yaşı
     */
    public function getAge(): ?int
    {
        if (!$this->birth_date) return null;

        $birthDate = \Carbon\Carbon::parse($this->birth_date);
        return $birthDate->age;
    }

    /**
     * Müşteri yaş kategorisi
     */
    public function getAgeCategory(): string
    {
        $age = $this->getAge();
        if (!$age) return 'Bilinmeyen';

        if ($age < 18) return 'Çocuk';
        if ($age < 30) return 'Genç';
        if ($age < 50) return 'Yetişkin';
        if ($age < 65) return 'Orta Yaş';

        return 'Yaşlı';
    }

    /**
     * Müşteri notları
     */
    public function getNotesArray(): array
    {
        if (is_array($this->notes)) {
            return $this->notes;
        }

        return [];
    }

    /**
     * Müşteri durumu özeti
     */
    public function getStatusSummary(): string
    {
        $type = $this->isCorporate() ? 'Kurumsal' : 'Bireysel';
        $status = $this->isActive() ? 'Aktif' : 'Pasif';
        $age = $this->getAgeCategory();

        return "{$type} - {$status} - {$age}";
    }
}
