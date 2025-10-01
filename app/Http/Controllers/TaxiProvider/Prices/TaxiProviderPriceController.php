<?php

namespace App\Http\Controllers\TaxiProvider\Prices;

use App\Http\Controllers\Controller;
use App\Models\Taxi\TaxiProviderPrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaxiProviderPriceController extends Controller
{
    public function index(Request $request): View
    {
        $provider = $request->user()?->taxiProvider;
        // Mirror admin view: show unique combos and render vehicle types as columns, but with a single provider price field
        $vehicleTypes = \App\Models\Vehicles\VehicleType::orderBy('sort_order')->get();

        $filters = [];
        if ($request->filled('q')) { $filters['q'] = $request->input('q'); }
        if ($request->has('is_round_trip') && $request->input('is_round_trip') !== '') { $filters['is_round_trip'] = (bool)$request->input('is_round_trip'); }
        $perPage = (int)$request->input('per_page', 20);

        $baseQuery = \App\Models\Destination\PriceLists::with(['fromLocation','toLocation'])
            ->select('from_location_id','to_location_id','is_round_trip')
            ->groupBy('from_location_id','to_location_id','is_round_trip');

        if (isset($filters['q'])) {
            $q = $filters['q'];
            $baseQuery->where(function($qq) use ($q){
                $qq->whereHas('fromLocation', fn($w) => $w->where('name->'.app()->getLocale(), 'like', "%{$q}%"))
                   ->orWhereHas('toLocation', fn($w) => $w->where('name->'.app()->getLocale(), 'like', "%{$q}%"));
            });
        }
        if (isset($filters['is_round_trip'])) {
            $baseQuery->where('is_round_trip', $filters['is_round_trip']);
        }

        $rows = $baseQuery->orderByDesc('from_location_id')->paginate($perPage);

        return view('taxi_provider.prices.matrix', compact('rows','vehicleTypes'));
    }

    public function details(Request $request, int $comboId): View
    {
        // Placeholder: could load meta/details per combo if needed
        return view('taxi_provider.prices.details');
    }

    public function bulkUpdate(Request $request): RedirectResponse
    {
        $provider = $request->user()?->taxiProvider;
        $payload = $request->validate([
            'prices' => ['required','array'],
            'prices.*.from_location_id' => ['required','integer'],
            'prices.*.to_location_id' => ['required','integer'],
            'prices.*.vehicle_type_id' => ['required','integer'],
            'prices.*.is_round_trip' => ['required','boolean'],
            'prices.*.price' => ['required','numeric','min:0'],
            'prices.*.currency' => ['nullable','string','size:3'],
        ]);
        foreach ($payload['prices'] as $p) {
            TaxiProviderPrice::updateOrCreate([
                'taxi_provider_id' => $provider->id,
                'from_location_id' => $p['from_location_id'],
                'to_location_id' => $p['to_location_id'],
                'vehicle_type_id' => $p['vehicle_type_id'],
                'is_round_trip' => (bool)$p['is_round_trip'],
            ], [
                'price' => (float)$p['price'],
                'currency' => $p['currency'] ?? 'EUR',
            ]);
        }
        return back()->with('success', __('Updated'));
    }
}


