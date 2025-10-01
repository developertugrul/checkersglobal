<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination\PriceLists;
use App\Models\Destination\Destinations;
use App\Models\Vehicles\VehicleType;
use Illuminate\Http\Request;

class PriceListsController extends Controller
{
    public function index(Request $request)
    {
        $vehicleTypes = VehicleType::orderBy('sort_order')->get();
        $filters = [];
        if ($request->filled('q')) { $filters['q'] = $request->input('q'); }
        if ($request->has('is_round_trip') && $request->input('is_round_trip') !== '') { $filters['is_round_trip'] = (bool)$request->input('is_round_trip'); }
        $perPage = (int)$request->input('per_page', 20);

        $query = PriceLists::with(['fromLocation','toLocation','vehicleType'])->latestPerCombo();
        if (isset($filters['q'])) {
            $q = $filters['q'];
            $query->where(function($qq) use ($q){
                $qq->whereHas('fromLocation', fn($w) => $w->where('name->'.app()->getLocale(), 'like', "%{$q}%"))
                   ->orWhereHas('toLocation', fn($w) => $w->where('name->'.app()->getLocale(), 'like', "%{$q}%"));
            });
        }
        if (isset($filters['is_round_trip'])) {
            $query->where('is_round_trip', $filters['is_round_trip']);
        }

        $rows = $query->orderByDesc('id')->paginate($perPage);

        // Build unique route rows (from, to, is_round_trip) for matrix header rows
        $routes = $rows->getCollection()
            ->unique(function($item){
                return $item->from_location_id.'-'.$item->to_location_id.'-'.((int)$item->is_round_trip);
            })
            ->values();

        return view('admin.price_lists.index', [
            'rows' => $rows,
            'vehicleTypes' => $vehicleTypes,
            'routes' => $routes,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'from_location_id' => ['required','integer','exists:destinations,id'],
            'to_location_id' => ['required','integer','exists:destinations,id'],
            'is_round_trip' => ['sometimes','boolean'],
            'waiting_minutes' => ['nullable','integer','min:0'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
            'voucher_note' => ['nullable','string'],
        ]);
        $pl = new PriceLists($data);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('price-lists');
            if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
            $filename = uniqid('', true).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $pl->image = 'price-lists/'.$filename;
        }
        $pl->save();
        return back()->with('status', __('Saved'));
    }

    public function bulkUpdate(Request $request)
    {
        $payload = $request->validate([
            'prices' => ['required','array'],
            'prices.*.from_location_id' => ['required','integer','exists:destinations,id'],
            'prices.*.to_location_id' => ['required','integer','exists:destinations,id'],
            'prices.*.vehicle_type_id' => ['required','integer','exists:vehicle_types,id'],
            'prices.*.tourism_agency_price' => ['nullable','numeric','min:0'],
            'prices.*.taxi_provider_price' => ['nullable','numeric','min:0'],
            'prices.*.is_round_trip' => ['sometimes','boolean'],
        ]);

        foreach ($payload['prices'] as $row) {
            $pl = PriceLists::updateOrCreate(
                [
                    'from_location_id' => $row['from_location_id'],
                    'to_location_id' => $row['to_location_id'],
                    'vehicle_type_id' => $row['vehicle_type_id'],
                    'is_round_trip' => (bool)($row['is_round_trip'] ?? false),
                ],
                [
                    'tourism_agency_price' => $row['tourism_agency_price'] ?? 0,
                    'taxi_provider_price' => $row['taxi_provider_price'] ?? 0,
                ]
            );
        }

        return back()->with('status', __('Updated'));
    }

    public function details(int $id)
    {
        $pl = PriceLists::with(['fromLocation','toLocation','vehicleType'])->findOrFail($id);
        return view('admin.price_lists.partials.details', compact('pl'));
    }

    public function updateMeta(Request $request, int $id)
    {
        $pl = PriceLists::findOrFail($id);
        $data = $request->validate([
            'is_round_trip' => ['sometimes','boolean'],
            'waiting_minutes' => ['nullable','integer','min:0'],
            'voucher_note' => ['nullable','string'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);
        $pl->fill($data);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('price-lists');
            if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
            $filename = uniqid('', true).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $pl->image = 'price-lists/'.$filename;
        }
        $pl->save();
        return back()->with('status', __('Updated'));
    }
}


