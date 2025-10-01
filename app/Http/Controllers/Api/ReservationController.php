<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservations\Reservations;
use App\Models\Customers\Customers;
use App\Models\Reservations\ReservationCustomerDetail;
use App\Models\Reservations\ReservationOrderedProduct;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'vehicle' => 'required|array',
                'vehicle.id' => 'required|integer',
                'vehicle.name' => 'required|string',
                'vehicle.price' => 'required|numeric',
                'vehicle.currency' => 'required|string',
                'products' => 'array',
                'products.*.id' => 'sometimes|integer',
                'products.*.quantity' => 'sometimes|integer|min:1',
                'products.*.price' => 'sometimes|numeric',
                'pickup_location' => 'required|string',
                'destination_address' => 'required|string',
                'transfer_date' => 'required|string',
                'transfer_time' => 'required|string',
                'is_round_trip' => 'boolean',
                'return_date' => 'nullable|string',
                'return_time' => 'nullable|string',
                'flight_code' => 'nullable|string|max:20',
                'passenger_name' => 'required|string',
                'passenger_email' => 'required|email',
                'passenger_phone' => 'required|string',
                'passenger_count' => 'required|integer|min:1',
                'from_location' => 'required|string',
                'to_location' => 'required|string',
                'from_lat' => 'required|numeric',
                'from_lng' => 'required|numeric',
                'to_lat' => 'required|numeric',
                'to_lng' => 'required|numeric',
                'departure_date' => 'required|string',
                'user_type' => 'required|string|in:guest,registered',
                'card_data' => 'nullable|array'
            ]);

            DB::beginTransaction();

            // Create customer if not exists
            $customer = Customers::firstOrCreate(
                ['email' => $validated['passenger_email']],
                [
                    'name' => $validated['passenger_name'],
                    'phone' => $validated['passenger_phone'],
                    'user_type' => 'customer',
                    'is_active' => true
                ]
            );

            // Calculate amounts
            $products = is_array($validated['products'] ?? null) ? $validated['products'] : [];
            $productsTotal = 0.0;
            foreach ($products as $p) {
                if (is_array($p)) {
                    $lineTotal = null;
                    if (array_key_exists('total', $p)) {
                        $lineTotal = (float) $p['total'];
                    } elseif (isset($p['price'], $p['quantity'])) {
                        $lineTotal = (float)$p['price'] * (int)$p['quantity'];
                    }
                    if ($lineTotal !== null) {
                        $productsTotal += $lineTotal;
                    }
                }
            }
            $basePrice = (float)$validated['vehicle']['price'];
            $totalPrice = $basePrice + $productsTotal;

            // Create reservation (pending until payment success)
            $reservation = Reservations::create([
                'unique_id' => 'RES-' . strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'vehicle_type_id' => $validated['vehicle']['id'],
                // map addresses and coordinates to migration names
                'pickup_address' => $validated['from_location'],
                'dropoff_address' => $validated['to_location'],
                'pickup_latitude' => $validated['from_lat'],
                'pickup_longitude' => $validated['from_lng'],
                'dropoff_latitude' => $validated['to_lat'],
                'dropoff_longitude' => $validated['to_lng'],
                // arrival date/time represent the selected transfer slot
                'date_of_arrival' => $this->parseDate($validated['transfer_date']),
                'time_of_arrival' => $validated['transfer_time'],
                'round_trip' => $validated['is_round_trip'] ?? false,
                'passenger_count' => $validated['passenger_count'],
                'price' => $basePrice,
                'tax' => 0,
                'discount_rate' => 0,
                'discount' => 0,
                'total_price' => $totalPrice,
                'currency' => $validated['vehicle']['currency'],
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => 'credit_card',
                'flight_number' => $validated['flight_code'] ?? null,
            ]);

            // Create customer details (split name)
            [$firstName, $lastName] = $this->splitName($validated['passenger_name']);
            ReservationCustomerDetail::create([
                'reservation_id' => $reservation->id,
                'customer_id' => null,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $validated['passenger_email'],
                'phone' => $validated['passenger_phone'],
            ]);

            // Add products if any
            if (!empty($products)) {
                foreach ($products as $product) {
                    if (!is_array($product) || !isset($product['id'])) {
                        continue; // skip malformed items
                    }
                    ReservationOrderedProduct::create([
                        'reservation_id' => $reservation->id,
                        'product_id' => (int)$product['id'],
                        'quantity' => isset($product['quantity']) ? (int)$product['quantity'] : 1,
                        'price' => isset($product['price']) ? (float)$product['price'] : 0.0,
                    ]);
                }
            }

            // If round-trip with return date/time provided, create a linked child reservation swapping from/to
            if (!empty($validated['is_round_trip']) && !empty($validated['return_date']) && !empty($validated['return_time'])) {
                $child = Reservations::create([
                    'unique_id' => 'RES-' . strtoupper(Str::random(8)),
                    'customer_id' => $customer->id,
                    'vehicle_type_id' => $validated['vehicle']['id'],
                    'pickup_address' => $validated['to_location'],
                    'dropoff_address' => $validated['from_location'],
                    'pickup_latitude' => $validated['to_lat'],
                    'pickup_longitude' => $validated['to_lng'],
                    'dropoff_latitude' => $validated['from_lat'],
                    'dropoff_longitude' => $validated['from_lng'],
                    'date_of_arrival' => $this->parseDate($validated['return_date']),
                    'time_of_arrival' => $validated['return_time'],
                    'round_trip' => true,
                    'passenger_count' => $validated['passenger_count'],
                    'price' => $basePrice,
                    'tax' => 0,
                    'discount_rate' => 0,
                    'discount' => 0,
                    'total_price' => $totalPrice,
                    'currency' => $validated['vehicle']['currency'],
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'payment_method' => 'credit_card',
                    'parent_reservation_id' => $reservation->id,
                    'flight_number' => $validated['flight_code'] ?? null,
                ]);
                ReservationCustomerDetail::create([
                    'reservation_id' => $child->id,
                    'customer_id' => null,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $validated['passenger_email'],
                    'phone' => $validated['passenger_phone'],
                ]);
                if (!empty($products)) {
                    foreach ($products as $product) {
                        if (!is_array($product) || !isset($product['id'])) continue;
                        ReservationOrderedProduct::create([
                            'reservation_id' => $child->id,
                            'product_id' => (int)$product['id'],
                            'quantity' => isset($product['quantity']) ? (int)$product['quantity'] : 1,
                            'price' => isset($product['price']) ? (float)$product['price'] : 0.0,
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Reservation created successfully',
                'reservation' => [
                    'id' => $reservation->id,
                    'unique_id' => $reservation->unique_id,
                    'status' => $reservation->status,
                    'total_amount' => $this->calculateTotalAmount($reservation, $validated['products'] ?? [])
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to create reservation: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $reservation = Reservations::with([
                'customerDetails',
                'productDetails',
                'paymentDetails'
            ])->findOrFail($id);

            return response()->json([
                'success' => true,
                'reservation' => $reservation
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Reservation not found'
            ], 404);
        }
    }

    private function parseDate($date): string
    {
        // Convert DD-MM-YYYY to YYYY-MM-DD
        $dateParts = explode('-', $date);
        if (count($dateParts) === 3) {
            return $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
        }

        return $date;
    }

    private function calculateTotalAmount($reservation, $products = []): float
    {
        $total = (float) ($reservation->price ?? 0);

        foreach ($products as $product) {
            $unit = (float) ($product['price'] ?? 0);
            $qty  = (int) ($product['quantity'] ?? 0);
            $total += $unit * $qty;
        }

        return $total;
    }

    private function splitName(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName));
        if (!$parts || count($parts) === 0) {
            return [$fullName, ''];
        }
        $first = array_shift($parts);
        $last = implode(' ', $parts);
        return [$first, $last];
    }
}
