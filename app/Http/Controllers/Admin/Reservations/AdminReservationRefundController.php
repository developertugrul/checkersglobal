<?php

namespace App\Http\Controllers\Admin\Reservations;

use App\Http\Controllers\Controller;
use App\Models\Reservations\Reservations;
use App\Services\Payments\GarantiPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminReservationRefundController extends Controller
{
    public function refund(int $id, Request $request, GarantiPaymentService $service): RedirectResponse
    {
        $reservation = Reservations::with('paymentDetails')->findOrFail($id);
        $request->validate([
            'amount' => ['nullable','numeric','min:0']
        ]);
        $amount = $request->input('amount');
        $result = $service->refund($reservation, $amount !== null ? (float)$amount : null);
        if (!($result['success'] ?? false)) {
            return back()->with('error', $result['message'] ?? 'İade başarısız');
        }
        return back()->with('success', __('Updated'));
    }
}


