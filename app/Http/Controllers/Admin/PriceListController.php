<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PriceList\PriceListService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PriceListController extends Controller
{
    public function __construct(private readonly PriceListService $priceListService)
    {
    }

    public function index(Request $request): View
    {
        // Reuse new price lists logic to render matrix table
        $vehicleTypes = \App\Models\Vehicles\VehicleType::orderBy('sort_order')->get();
        $filters = [];
        if ($request->filled('q')) { $filters['q'] = $request->input('q'); }
        if ($request->has('is_round_trip') && $request->input('is_round_trip') !== '') { $filters['is_round_trip'] = (bool)$request->input('is_round_trip'); }
        $perPage = (int)$request->input('per_page', 20);

        // Route-level pagination (distinct from,to,is_round_trip)
        $locale = app()->getLocale();
        $routeQuery = \Illuminate\Support\Facades\DB::table('price_lists as pl')
            ->select('pl.from_location_id','pl.to_location_id','pl.is_round_trip')
            ->selectRaw('MAX(pl.id) as id')
            ->join('destinations as df','df.id','=','pl.from_location_id')
            ->join('destinations as dt','dt.id','=','pl.to_location_id')
            ->when(isset($filters['q']), function($q2) use ($filters, $locale){
                $q = $filters['q'];
                $q2->where(function($w) use ($q, $locale){
                    $w->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(df.name, '$.".$locale."')) like ?", ["%{$q}%"])
                      ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(dt.name, '$.".$locale."')) like ?", ["%{$q}%"]);
                });
            })
            ->when(isset($filters['is_round_trip']), function($q2) use ($filters){
                $q2->where('pl.is_round_trip', $filters['is_round_trip']);
            })
            ->groupBy('pl.from_location_id','pl.to_location_id','pl.is_round_trip')
            ->orderByDesc('pl.is_round_trip');

        $routes = $routeQuery->paginate($perPage);

        // Destination names map for current page routes
        $ids = $routes->getCollection()
            ->pluck('from_location_id')
            ->merge($routes->getCollection()->pluck('to_location_id'))
            ->unique()->filter()->values();
        $destNameMap = \App\Models\Destination\Destinations::whereIn('id', $ids)->get()
            ->mapWithKeys(function($d) use ($locale){
                return [$d->id => $d->getDisplayName($locale)];
            });

        return view('admin.price_lists.index', [
            'rows' => $routes, // keep for pagination links
            'vehicleTypes' => $vehicleTypes,
            'routes' => $routes->getCollection(),
            'destNameMap' => $destNameMap,
        ]);
    }

    public function create(): View
    {
        return view('admin.price-lists.create');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('admin.price-list.index');
    }

    public function edit(int $priceList): View
    {
        return view('admin.price-lists.edit');
    }

    public function update(Request $request, int $priceList): RedirectResponse
    {
        return redirect()->route('admin.price-list.edit', $priceList);
    }

    public function destroy(int $priceList): RedirectResponse
    {
        return redirect()->route('admin.price-list.index');
    }
}
