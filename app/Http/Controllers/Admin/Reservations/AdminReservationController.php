<?php

namespace App\Http\Controllers\Admin\Reservations;

use App\Http\Controllers\Controller;
use App\Models\Reservations\Reservations;
use App\Services\Maps\GoogleRoutesService;
use App\Enums\Reservations\ReservationStatusEnum;
use App\Enums\Reservations\PaymentStatusEnum;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminReservationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Reservations::with([
            'user','agency','taxiProvider','vehicle','driver','fromDestination','toDestination','flightDetails','paymentDetails'
        ]);

        // Default: show paid reservations, upcoming first
        if (!$request->has('payment_status')) {
            $query->where('payment_status', PaymentStatusEnum::PAID->value);
        } else if ($request->input('payment_status') !== '') {
            $query->where('payment_status', $request->input('payment_status'));
        }

        // Status filters
        $statusFilter = (string)$request->input('status', '');
        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        // Parent/child round-trip filter
        if ($request->has('has_parent') && $request->input('has_parent') !== '') {
            $hp = (string)$request->input('has_parent');
            if ($hp === '1') { $query->whereNotNull('parent_reservation_id'); }
            if ($hp === '0') { $query->whereNull('parent_reservation_id'); }
        }

        // Special filters
        if ($request->boolean('has_flight')) {
            $query->whereNotNull('flight_number');
        }
        if ($request->boolean('has_cancel_request')) {
            $query->whereHas('rejects');
        }

        // Sorting: upcoming first
        $query->orderBy('date_of_arrival')->orderBy('time_of_arrival');

        $perPage = (int)$request->input('per_page', 20);
        $reservations = $query->paginate($perPage);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function details(int $id, GoogleRoutesService $routes): View
    {
        $res = Reservations::with([
            'user',
            'agency',
            'taxiProvider',
            'vehicle',
            'driver',
            'fromDestination',
            'toDestination',
            'flightDetails',
            'paymentDetails',
            'orderedProducts.product',
            'customerDetails',
            'petDetails',
        ])->findOrFail($id);
        $route = null;
        if ($res->pickup_latitude && $res->pickup_longitude && $res->dropoff_latitude && $res->dropoff_longitude) {
            $route = $routes->computeRoute([
                'lat' => (float)$res->pickup_latitude,
                'lng' => (float)$res->pickup_longitude,
            ], [
                'lat' => (float)$res->dropoff_latitude,
                'lng' => (float)$res->dropoff_longitude,
            ]);
        }
        return view('admin.reservations.partials.details', compact('res','route'));
    }

    public function show(int $id, GoogleRoutesService $routes): View
    {
        $res = Reservations::with([
            'user',
            'agency',
            'taxiProvider',
            'vehicle',
            'driver',
            'fromDestination',
            'toDestination',
            'flightDetails',
            'paymentDetails',
            'orderedProducts.product',
            'customerDetails',
            'petDetails',
            'parentReservation',
            'childReservations',
        ])->findOrFail($id);

        $route = null;
        if ($res->pickup_latitude && $res->pickup_longitude && $res->dropoff_latitude && $res->dropoff_longitude) {
            $route = $routes->computeRoute([
                'lat' => (float)$res->pickup_latitude,
                'lng' => (float)$res->pickup_longitude,
            ], [
                'lat' => (float)$res->dropoff_latitude,
                'lng' => (float)$res->dropoff_longitude,
            ]);
        }

        return view('admin.reservations.show', compact('res','route'));
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $res = Reservations::findOrFail($id);
        if ($res->payment_status === PaymentStatusEnum::PAID->value) {
            return back()->with('error', __('reservation.labels.paid') . ' - ' . __('reservation.labels.status'));
        }
        $res->delete();
        return redirect()->route('admin.reservations.index')->with('status', __('Deleted'));
    }
}
