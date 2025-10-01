<?php

namespace App\Enums\Reservations;

enum PaymentStatusEnum: string
{
    case PAID = 'paid';
    case PENDING = 'pending';

    public function label(): string
    {
        return match($this) {
            self::PAID => __('reservation.labels.paid'),
            self::PENDING => __('reservation.labels.pending_payment'),
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PAID => 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300',
            self::PENDING => 'bg-yellow-200 dark:bg-yellow-700 text-yellow-800 dark:text-yellow-300',
        };
    }
}


