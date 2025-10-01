<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Payments\GarantiPaymentService;
use App\Models\Reservations\Reservations;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(
        private GarantiPaymentService $paymentService
    ) {}

    public function process(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'reservation_id' => 'required|integer|exists:reservations,id',
                'amount' => 'required|numeric|min:0.01',
                'card' => 'required|array',
                'card.number' => 'required|string',
                'card.month' => 'required|string',
                'card.year' => 'required|string',
                'card.cvv' => 'required|string',
                'card.name' => 'required|string',
                'installment' => 'integer|min:0|max:12',
                'context' => 'nullable|string'
            ]);

            $reservation = Reservations::findOrFail($validated['reservation_id']);

            // Check if reservation is already paid
            if ($reservation->payment_status === 'paid') {
                return response()->json([
                    'success' => false,
                    'message' => 'This reservation has already been paid'
                ], 400);
            }

            // Get client IP
            $clientIp = $request->ip() ?? '127.0.0.1';

            // Process payment
            $result = $this->paymentService->initiatePayment([
                'reservation_id' => $reservation->id,
                'amount' => $validated['amount'],
                'card' => $validated['card'],
                'installment' => $validated['installment'] ?? 0,
                'context' => $validated['context'] ?? 'public'
            ], $clientIp);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'model' => $result['model'],
                    'form' => $result['form'] ?? null,
                    'response' => $result['response'] ?? null,
                    'meta' => $result['meta'] ?? null,
                    'message' => $result['model'] === '3D_SECURE'
                        ? 'Redirecting to 3D Secure authentication'
                        : 'Payment processed successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Payment processing failed'
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Payment processing error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function handle3DResponse(Request $request)
    {
        Log::info('3D Response', $request->all());
        try {
            $result = $this->paymentService->handle3DResponse($request->all());

            // If called inside popup, return a minimal HTML that notifies opener and closes
            $success = (bool)($result['success'] ?? false);
            $response = $result['response'] ?? [];
            $reservationId = $result['reservation_id'] ?? null;
            $reservationUid = $result['reservation_unique_id'] ?? null;
            $ctx = (string)$request->query('ctx', 'public');
            $status = (string)$request->query('status', $success ? 'success' : 'fail');

            return response()->view('payment.3d-callback', [
                'success' => $success,
                'response' => $response,
                'reservationId' => $reservationId,
                'reservationUid' => $reservationUid,
                'message' => $result['message'] ?? null,
                'ctx' => $ctx,
                'status' => $status,
            ]);

        } catch (\Exception $e) {
            Log::error('3D Response handling error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->view('payment.3d-callback', [
                'success' => false,
                'response' => ['error' => $e->getMessage()],
                'reservationId' => null,
                'reservationUid' => null,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
