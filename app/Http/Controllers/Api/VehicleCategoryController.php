<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class VehicleCategoryController extends Controller
{
    /**
     * Get all active vehicle categories
     */
    public function getCategories(): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'categories' => [
                    ['id' => 1, 'name' => 'Economy', 'slug' => 'economy'],
                    ['id' => 2, 'name' => 'Premium', 'slug' => 'premium'],
                    ['id' => 3, 'name' => 'Luxury', 'slug' => 'luxury']
                ],
                'total' => 3,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kategoriler yüklenirken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
