<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Services\Payments\GarantiPaymentService;
use Illuminate\Http\Request;

class GarantiPaymentController extends Controller
{
    public function __construct(private GarantiPaymentService $service)
    {
    }

    public function init3d(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|integer|exists:reservations,id',
            'amount'         => 'required|numeric|min:0.01',
            'installment'    => 'nullable|integer|min:0',
            'card.name'      => 'required|string',
            'card.number'    => 'required|string',
            'card.month'     => 'required|string',
            'card.year'      => 'required|string',
            'card.cvv'       => 'required|string',
        ]);

        $result = $this->service->initiatePayment($validated, $request->ip() ?: '127.0.0.1');
        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function response(Request $request)
    {
        $result = $this->service->handle3DResponse($request->all());

        // If JSON expected (API client), return JSON
        if ($request->expectsJson()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        // Try to load reservation for view
        $reservation = null;
        if (!empty($result['reservation_id'])) {
            $reservation = \App\Models\Reservations\Reservations::find($result['reservation_id']);
        }

        return response()->view('payments.response', [
            'success' => (bool)($result['success'] ?? false),
            'reservation' => $reservation,
            'message' => $result['message'] ?? null,
        ]);
    }
}
