<?php

namespace App\Http\Controllers\Reservations;

use App\Http\Controllers\Controller;
use App\Models\Reservations\Reservations;
use Barryvdh\DomPDF\Facade\Pdf;

class ReservationVoucherController extends Controller
{
    public function show(int $id)
    {
        $reservation = Reservations::with([
            'customerDetails',
            'orderedProducts',
            'vehicleType',
            'paymentDetails',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('reservations.voucher', [
            'reservation' => $reservation,
        ])->setPaper('a4');

        $filename = 'reservation-' . ($reservation->unique_id ?? $reservation->id) . '.pdf';
        return $pdf->download($filename);
    }
}


