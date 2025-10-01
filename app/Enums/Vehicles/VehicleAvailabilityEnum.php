<?php

namespace App\Enums\Vehicles;

enum VehicleAvailabilityEnum: string
{
    case AVAILABLE = 'available';
    case UNAVAILABLE = 'unavailable';

    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => __('vehicles.Available'),
            self::UNAVAILABLE => __('vehicles.Unavailable'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::AVAILABLE => 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300',
            self::UNAVAILABLE => 'bg-red-200 dark:bg-red-700 text-red-800 dark:text-red-300',
        };
    }
}


