<?php

namespace App\Http\Controllers\TaxiProvider\Reservations;

use App\Http\Controllers\Controller;
use App\Models\Reservations\Reservations;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaxiProviderReservationController extends Controller
{
    public function index(Request $request): View
    {
        $provider = $request->user()?->taxiProvider;
        $reservations = Reservations::query()
            ->when($provider, fn($q) => $q->where('taxi_provider_id', $provider->id))
            ->latest('id')
            ->paginate(10);
        return view('taxi_provider.reservations.index', compact('reservations'));
    }

    public function accept(Request $request, int $id)
    {
        $provider = $request->user()?->taxiProvider;
        $res = Reservations::where('id', $id)
            ->when($provider, fn($q) => $q->where('taxi_provider_id', $provider->id))
            ->firstOrFail();
        $res->provider_status = 'approved';
        $res->save();
        try { Mail::raw('Rezervasyon provider tarafından KABUL edildi: '.$res->unique_id, fn($m) => $m->to('info@checkersglobal.com')->subject('Rezervasyon Kabul')); } catch (\Throwable) {}
        return back()->with('success', __('Updated'));
    }

    public function reject(Request $request, int $id)
    {
        $provider = $request->user()?->taxiProvider;
        $res = Reservations::where('id', $id)
            ->when($provider, fn($q) => $q->where('taxi_provider_id', $provider->id))
            ->firstOrFail();
        $res->provider_status = 'rejected';
        $res->save();
        try { Mail::raw('Rezervasyon provider tarafından REDDEDİLDİ: '.$res->unique_id, fn($m) => $m->to('info@checkersglobal.com')->subject('Rezervasyon Reddetme')); } catch (\Throwable) {}
        return back()->with('success', __('Updated'));
    }
}
