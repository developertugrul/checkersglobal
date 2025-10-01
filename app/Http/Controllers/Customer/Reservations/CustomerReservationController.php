<?php

namespace App\Http\Controllers\Customer\Reservations;

use App\Http\Controllers\Controller;
use App\Models\Reservations\Reservations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class CustomerReservationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $rows = Reservations::query()
            ->where('customer_id', $user->id)
            ->latest('id')
            ->paginate(10);
        return view('customer.reservations.index', compact('rows'));
    }

    public function create(): View
    {
        return view('customer.reservations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // Delegate to API; frontend uses Livewire/JS. Here we fallback to redirect to index.
        return redirect()->route('customer.reservations.index')->with('success', __('Saved'));
    }

    public function history(Request $request): View
    {
        $user = $request->user();
        $rows = Reservations::query()
            ->where('customer_id', $user->id)
            ->where('status', 'completed')
            ->latest('id')
            ->paginate(10);
        return view('customer.reservations.history', compact('rows'));
    }

    public function requestCancel(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();
        $res = Reservations::where('id', $id)->where('customer_id', $user->id)->firstOrFail();
        $res->status = 'cancelled';
        $res->save();
        try { \Mail::raw('Müşteri iptal talebi: '.$res->unique_id, fn($m) => $m->to('info@checkersglobal.com')->subject('Müşteri İptal Talebi')); } catch (\Throwable) {}
        return back()->with('success', __('Updated'));
    }
}
