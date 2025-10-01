<?php

namespace App\Http\Controllers\APIs\Vehicles;

use App\Http\Controllers\Controller;
use App\Models\Vehicles\VehicleTypeCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiVehicleController extends Controller
{
    public function vehicleTypeCategories(): JsonResponse
    {
        $categories = VehicleTypeCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'sort_order' => $category->sort_order
                ];
            });

        return response()->json([
            'success' => true,
            'categories' => $categories
        ]);
    }
}
