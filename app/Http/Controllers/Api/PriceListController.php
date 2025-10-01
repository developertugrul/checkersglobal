<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Destination\Destinations;
use App\Models\Destination\PriceLists;
use App\Models\Vehicles\VehicleType;
use App\Models\Vehicles\VehicleTypeCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PriceListController extends Controller
{
    /**
     * Get price list for vehicle types based on coordinates
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'from_lat' => 'required|numeric|between:-90,90',
                'from_lon' => 'required|numeric|between:-180,180',
                'to_lat' => 'required|numeric|between:-90,90',
                'to_lon' => 'required|numeric|between:-180,180',
                'date' => 'required|string',
                'round_trip' => 'boolean'
            ]);

            // Find destinations by coordinates using DestinationService (point-in-polygon)
            /** @var \App\Services\Destinations\DestinationService $destService */
            $destService = app(\App\Services\Destinations\DestinationService::class);
            $fromDestination = $destService->findDestinationContainingPoint($validated['from_lat'], $validated['from_lon']);
            $toDestination   = $destService->findDestinationContainingPoint($validated['to_lat'], $validated['to_lon']);

            if (!$fromDestination) {
                return response()->json([
                    'success' => false,
                    'message' => 'Başlangıç konumu için destinasyon bulunamadı.',
                    'from_lat' => $validated['from_lat'],
                    'from_lon' => $validated['from_lon']
                ], 404);
            }

            if (!$toDestination) {
                return response()->json([
                    'success' => false,
                    'message' => 'Varış konumu için destinasyon bulunamadı.',
                    'to_lat' => $validated['to_lat'],
                    'to_lon' => $validated['to_lon']
                ], 404);
            }

            // Get all active vehicle types
            $vehicleTypes = VehicleType::with(['category', 'photos'])
                ->where('is_active', true)
                ->get();

            Log::info('Vehicle types found', ['count' => $vehicleTypes->count()]);

            $prices = [];
            foreach ($vehicleTypes as $vehicleType) {
                $priceList = $this->findPriceList($fromDestination, $toDestination, $vehicleType->id, $validated['round_trip'] ?? false);

                if ($priceList) {
                    $prices[] = [
                        'id' => $vehicleType->id,
                        'name' => $vehicleType->getTranslation('name', app()->getLocale()),
                        'description' => $vehicleType->getTranslation('description', app()->getLocale()),
                        'passenger_capacity' => $vehicleType->passenger_capacity,
                        'price' => $priceList->tourism_agency_price,
                        'currency' => $priceList->currency ?? 'EUR',
                        'category_id' => $vehicleType->category_id,
                        'is_round_trip' => $priceList->is_round_trip,
                        'from_location' => $fromDestination->getTranslation('name', app()->getLocale()),
                        'to_location' => $toDestination->getTranslation('name', app()->getLocale())
                    ];
                }
            }

            Log::info('Prices found', ['count' => count($prices)]);

            return response()->json([
                'success' => true,
                'prices' => $prices,
                'from_destination' => $fromDestination->getTranslation('name', app()->getLocale()),
                'to_destination' => $toDestination->getTranslation('name', app()->getLocale())
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz veri formatı.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Price list error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Fiyat listesi alınırken hata oluştu.'
            ], 500);
        }
    }

    /**
     * En-lem / boy-lam ile destinasyon bulur.
     * MySQL 5.7 ve üstü ile uyumlu hale getirildi.
     * Birebir aynı fonksiyon - örnek koddan alındı
     */
    // Using DestinationService for point-in-polygon; keeping no duplicate finder here.

    /**
     * Find price list for the given route
     * Birebir aynı fonksiyon - örnek koddan alındı
     */
    private function findPriceList($fromDestination, $toDestination, $vehicleTypeId, $roundTrip)
    {
        Log::info('findPriceList called', [
            'from_destination_id' => $fromDestination->id,
            'to_destination_id' => $toDestination->id,
            'vehicle_type_id' => $vehicleTypeId,
            'round_trip' => $roundTrip
        ]);

        // First try to find exact match
        $priceList = PriceLists::where('from_location_id', $fromDestination->id)
            ->where('to_location_id', $toDestination->id)
            ->where('vehicle_type_id', $vehicleTypeId)
            ->where('is_round_trip', $roundTrip)
            ->first();

        if ($priceList) {
            Log::info('Exact price list found', ['price_list_id' => $priceList->id]);
            return $priceList;
        }

        // If not found and it's a round trip, try reverse direction
        if ($roundTrip) {
            $priceList = PriceLists::where('from_location_id', $toDestination->id)
                ->where('to_location_id', $fromDestination->id)
                ->where('vehicle_type_id', $vehicleTypeId)
                ->where('is_round_trip', true)
                ->first();

            if ($priceList) {
                return $priceList;
            }
        }

        // If still not found, try one-way prices for round trips
        if ($roundTrip) {
            $priceList = PriceLists::where('from_location_id', $fromDestination->id)
                ->where('to_location_id', $toDestination->id)
                ->where('vehicle_type_id', $vehicleTypeId)
                ->where('is_round_trip', false)
                ->first();

            if ($priceList) {
                // For round trip, double the one-way price
                $priceList->tourism_agency_price *= 2;
                return $priceList;
            }
        }

        return null;
    }

    /**
     * Test endpoint to check if destinations exist
     */
    public function testDestinations(): JsonResponse
    {
        try {
            $destinations = Destinations::all();
            $vehicleTypes = VehicleType::where('is_active', true)->get();
            $priceLists = PriceLists::all();
            $categories = VehicleTypeCategory::where('is_active', true)->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'destinations_count' => $destinations->count(),
                    'vehicle_types_count' => $vehicleTypes->count(),
                    'price_lists_count' => $priceLists->count(),
                    'categories_count' => $categories->count(),
                    'destinations' => $destinations->take(5)->map(function($d) {
                        return [
                            'id' => $d->id,
                            'name' => $d->name,
                            'boundary' => $d->boundary ? 'Has boundary' : 'No boundary'
                        ];
                    }),
                    'vehicle_types' => $vehicleTypes->take(5)->map(function($vt) {
                        return [
                            'id' => $vt->id,
                            'name' => $vt->name,
                            'category_id' => $vt->category_id
                        ];
                    }),
                    'categories' => $categories->map(function($c) {
                        return [
                            'id' => $c->id,
                            'name' => $c->name,
                            'slug' => $c->slug
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Simple test endpoint for prices
     */
    public function testPrices(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'API is working!',
            'test_data' => [
                'from_lat' => 41.2768187,
                'from_lon' => 28.7301397,
                'to_lat' => 41.0196532,
                'to_lon' => 28.9499187
            ]
        ]);
    }
}
