<?php

namespace App\Http\Controllers\Agency\Reservations;

use App\Http\Controllers\Controller;
use App\Models\Reservations\Reservations;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgencyReservationController extends Controller
{
    public function index(Request $request): View
    {
        $agency = $request->user()?->agency ?? $request->user()?->agencies()->first();
        $reservations = Reservations::query()
            ->when($agency, fn($q) => $q->where('agency_id', $agency->id))
            ->when($request->string('payment') === 'unpaid', fn($q) => $q->where('payment_status', '!=', 'paid'))
            ->latest('id')
            ->paginate(10);

        return view('agency.reservations.index', [
            'reservations' => $reservations,
            'filterPayment' => $request->string('payment'),
        ]);
    }

    public function show(Request $request, int $id): View
    {
        $agency = $request->user()?->agency ?? $request->user()?->agencies()->first();
        $reservation = Reservations::query()
            ->when($agency, fn($q) => $q->where('agency_id', $agency->id))
            ->with(['customer','vehicle','orderedProducts','paymentDetails'])
            ->findOrFail($id);

        return view('agency.reservations.show', [
            'reservation' => $reservation,
        ]);
    }
}
