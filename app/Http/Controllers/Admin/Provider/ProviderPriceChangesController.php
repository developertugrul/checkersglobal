<?php

namespace App\Http\Controllers\Admin\Provider;

use App\Http\Controllers\Controller;
use App\Models\Taxi\TaxiProviderPrice;
use App\Models\Destination\PriceLists;
use App\Models\Vehicles\VehicleType;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderPriceChangesController extends Controller
{
    public function index(Request $request): View
    {
        $since = Carbon::now()->subDays(3);
        $vehicleTypes = VehicleType::orderBy('sort_order')->get();

        $filters = [];
        if ($request->filled('q')) { $filters['q'] = $request->input('q'); }
        if ($request->has('is_round_trip') && $request->input('is_round_trip') !== '') { $filters['is_round_trip'] = (bool)$request->input('is_round_trip'); }
        $perPage = (int)$request->input('per_page', 20);

        $baseQuery = TaxiProviderPrice::with('taxiProvider')
            ->where('updated_at', '>=', $since);

        if (isset($filters['q'])) {
            $q = $filters['q'];
            $baseQuery->whereHas('taxiProvider', fn($w) => $w->where('name', 'like', "%{$q}%"));
        }
        if ($request->filled('provider_id')) {
            $baseQuery->where('taxi_provider_id', (int)$request->input('provider_id'));
        }
        if (isset($filters['is_round_trip'])) {
            $baseQuery->where('is_round_trip', $filters['is_round_trip']);
        }

        // Distinct rows by route and round trip for matrix
        $rows = $baseQuery->select('from_location_id','to_location_id','is_round_trip')
            ->groupBy('from_location_id','to_location_id','is_round_trip')
            ->orderByDesc('from_location_id')
            ->paginate($perPage);

        $providers = \App\Models\Taxi\TaxiProvider::orderBy('name')->get(['id','name']);
        return view('admin.provider_prices.changes', compact('rows','vehicleTypes','providers'));
    }

    public function bulkUpdate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'prices' => ['required','array'],
            'prices.*.from_location_id' => ['required','integer'],
            'prices.*.to_location_id' => ['required','integer'],
            'prices.*.vehicle_type_id' => ['required','integer'],
            'prices.*.is_round_trip' => ['required','boolean'],
            'prices.*.tourism_agency_price' => ['nullable','numeric','min:0'],
            'prices.*.taxi_provider_price' => ['nullable','numeric','min:0'],
        ]);
        foreach ($data['prices'] as $p) {
            // Update default admin price list values
            $pl = PriceLists::where('from_location_id', $p['from_location_id'])
                ->where('to_location_id', $p['to_location_id'])
                ->where('vehicle_type_id', $p['vehicle_type_id'])
                ->where('is_round_trip', (bool)$p['is_round_trip'])
                ->latest()->first();
            if ($pl) {
                $update = [];
                if (isset($p['tourism_agency_price'])) { $update['tourism_agency_price'] = (float)$p['tourism_agency_price']; }
                if (isset($p['taxi_provider_price'])) { $update['taxi_provider_price'] = (float)$p['taxi_provider_price']; }
                if ($update) { $pl->update($update); }
            }
        }
        return back()->with('success', __('Updated'));
    }

    public function details(Request $request, int $combo): View
    {
        return view('admin.provider_prices.partials.details');
    }
}


