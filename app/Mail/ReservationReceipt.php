<?php

namespace App\Mail;

use App\Models\Reservations\Reservations;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationReceipt extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Reservations $reservation,
        public bool $success,
        public array $payment = []
    ) {}

    public function build()
    {
        $subject = $this->success
            ? ('Reservation Confirmed #' . ($this->reservation->unique_id ?? $this->reservation->id))
            : ('Reservation Payment Failed #' . ($this->reservation->unique_id ?? $this->reservation->id));

        return $this->subject($subject)
            ->view('emails.reservations.receipt');
    }
}

