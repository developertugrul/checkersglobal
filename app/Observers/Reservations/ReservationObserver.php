<?php

namespace App\Observers\Reservations;

use App\Models\Reservations\Reservations;
use App\Notifications\Mails\Reservations\ReservationPaidNotification;
use Illuminate\Support\Facades\Notification;
use App\Services\Commissions\CommissionService;

class ReservationObserver
{
    /**
     * Handle the Reservations "created" event.
     */
    public function created(Reservations $reservations): void
    {
        //
    }

    /**
     * Handle the Reservations "updated" event.
     */
    public function updated(Reservations $reservations): void
    {
        // Ödeme başarılı olduğunda yöneticiye e-posta gönder
        if ($reservations->wasChanged('payment_status') && $reservations->payment_status === 'paid') {
            // info@checkersglobal.com adresine gönder
            Notification::route('mail', 'info@checkersglobal.com')
                ->notify(new ReservationPaidNotification(
                    $reservations->fresh([
                        'customer',
                        'vehicleType',
                        'fromDestination',
                        'toDestination',
                        'orderedProducts',
                        'paymentDetails',
                        'flightDetails',
                        'petDetails',
                        'agency',
                        'taxiProvider',
                        'driver',
                        'user',
                    ])
                ));

            // Create referral commission record if applicable
            try {
                app(CommissionService::class)->maybeCreateCommissionForReservation($reservations);
            } catch (\Throwable $e) {
                // swallow to not block payment flow
            }
        }
    }

    /**
     * Handle the Reservations "deleted" event.
     */
    public function deleted(Reservations $reservations): void
    {
        //
    }

    /**
     * Handle the Reservations "restored" event.
     */
    public function restored(Reservations $reservations): void
    {
        //
    }

    /**
     * Handle the Reservations "force deleted" event.
     */
    public function forceDeleted(Reservations $reservations): void
    {
        //
    }
}
