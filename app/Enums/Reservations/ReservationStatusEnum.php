<?php

namespace App\Enums\Reservations;

enum ReservationStatusEnum: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::PENDING => __('reservation.labels.pending'),
            self::CONFIRMED => __('reservation.labels.confirmed'),
            self::COMPLETED => __('reservation.labels.completed'),
            self::CANCELLED => __('reservation.labels.cancelled'),
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => 'bg-yellow-200 dark:bg-yellow-700 text-yellow-800 dark:text-yellow-300',
            self::CONFIRMED => 'bg-blue-200 dark:bg-blue-700 text-blue-800 dark:text-blue-300',
            self::COMPLETED => 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300',
            self::CANCELLED => 'bg-red-200 dark:bg-red-700 text-red-800 dark:text-red-300',
        };
    }
}

<?php

namespace App\Enums\Reservations;

/**
 * Defines the possible statuses for a reservation.
 *
 * This enum provides a type-safe way to represent the state of a reservation
 * throughout its lifecycle, from creation to completion or failure.
 */
enum ReservationStatusEnum: string
{
    // Align with reservations.status enum: ['pending','confirmed','cancelled','delayed','completed','continued']
    case PENDING   = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
    case DELAYED   = 'delayed';
    case COMPLETED = 'completed';
    case CONTINUED = 'continued';

    public function label(): string
    {
        return match ($this) {
            self::PENDING   => __('reservation.pending'),
            self::CONFIRMED => __('reservation.confirmed'),
            self::CANCELLED => __('reservation.cancelled'),
            self::DELAYED   => __('reservation.delayed'),
            self::COMPLETED => __('reservation.completed'),
            self::CONTINUED => __('reservation.continued'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING   => 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-300',
            self::CONFIRMED => 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300',
            self::CANCELLED => 'bg-red-200 dark:bg-red-700 text-red-800 dark:text-red-300',
            self::DELAYED   => 'bg-yellow-200 dark:bg-yellow-700 text-yellow-800 dark:text-yellow-300',
            self::COMPLETED => 'bg-blue-200 dark:bg-blue-700 text-blue-800 dark:text-blue-300',
            self::CONTINUED => 'bg-indigo-200 dark:bg-indigo-700 text-indigo-800 dark:text-indigo-300',
        };
    }

    public static function casesArray(): array
    {
        return array_map(static fn($case) => $case->value, self::cases());
    }
}
