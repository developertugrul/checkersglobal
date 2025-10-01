<?php

namespace App\Notifications\Mails\Reservations;

use App\Models\Reservations\Reservations;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationPaidNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Reservations $reservation)
    {
        $this->onQueue('emails');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $res = $this->reservation;

        return (new MailMessage)
            ->subject('PAID Reservation #' . ($res->unique_id ?? $res->id))
            ->view('emails.reservations.paid_admin', [
                'reservation' => $res,
            ]);
    }
}


