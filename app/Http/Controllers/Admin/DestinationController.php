<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Destination\DestinationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class DestinationController extends Controller
{
    public function __construct(private readonly DestinationService $destinationService)
    {
    }

    public function index(Request $request): View
    {
        $perPage = (int) $request->integer('per_page', 15);
        $query = DB::table('destinations')
            ->select(
                'id','osm_id','osm_type','slug','name','description','latitude','longitude','created_at',
                DB::raw('ST_AsGeoJSON(boundary) as boundary')
            )
            ->orderByDesc('id');

        $destinations = $query->paginate($perPage)->through(function ($row) {
            if (is_string($row->name)) { $row->name = json_decode($row->name, true); }
            if (is_string($row->description) && $row->description !== '') { $row->description = json_decode($row->description, true); }
            if (is_string($row->boundary) && $row->boundary !== '') { $row->boundary = json_decode($row->boundary, true); }
            return $row;
        });

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create(): View
    {
        return view('admin.destinations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'search_query' => ['nullable','string'],
            'geojson' => ['nullable','string'],
            'place_data' => ['nullable','string'],
        ]);

        try {
            if (!empty($validated['place_data'])) {
                $pd = json_decode($validated['place_data'], true);
                $data = $pd['data'] ?? $pd;
                if (isset($data['osm_type']) && !isset($data['type'])) { $data['type'] = $data['osm_type']; }
                $this->destinationService->createFromPlaceData($data, $validated['name']);
            } elseif (!empty($validated['geojson'])) {
                // Manuel GeoJSON akışı
                $this->destinationService->createFromManualGeoJson(
                    name: $validated['name'],
                    featureCollectionJson: $validated['geojson']
                );
            } else {
                // Nominatim place data server-side normalde alınır; basitlik için validation ile engelliyoruz
                throw new \InvalidArgumentException('Please provide valid GeoJSON.');
            }

            return redirect()->route('admin.destinations.index')->with('success', __('destinations.Destination created successfully!'));
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', __('destinations.Failed to save destination. Please try again.'));
        }
    }

    public function show(int $destination): View
    {
            $dest = \App\Models\Destination\Destinations::findOrFail($destination);
            $boundary = DB::table('destinations')->where('id', $destination)->select(DB::raw('ST_AsGeoJSON(boundary) as boundary'))->first()?->boundary;
            $boundaryGeoJson = $boundary ? json_decode($boundary, true) : null;

            // Related price lists for this destination either as from or to (simple table)
            $prices = \App\Models\Destination\PriceLists::with(['fromLocation','toLocation','vehicleType'])
                ->where(function($q) use ($destination){
                    $q->where('from_location_id', $destination)->orWhere('to_location_id', $destination);
                })
                ->orderByDesc('id')
                ->limit(200)
                ->get();

            $priceItems = $prices->map(function($p){
                $from = $p->fromLocation?->getNameInLanguage(app()->getLocale()) ?? $p->fromLocation?->slug ?? '#';
                $to   = $p->toLocation?->getNameInLanguage(app()->getLocale()) ?? $p->toLocation?->slug ?? '#';
                $vehicleName = null;
                if ($p->vehicleType) {
                    $vtName = $p->vehicleType->getAttribute('name');
                    if (is_array($vtName)) {
                        $vehicleName = $vtName[app()->getLocale()] ?? ($vtName['tr'] ?? ($vtName['en'] ?? reset($vtName)));
                    } else {
                        $vehicleName = (string) $vtName;
                    }
                }
                return [
                    'from_name' => $from,
                    'to_name'   => $to,
                    'vehicle'   => $vehicleName ?: (string)($p->vehicle_type_id),
                    'price'     => $p->price,
                    'currency'  => $p->currency,
                ];
            })->all();

            // Matrix-style price list restricted to this destination (any direction)
            $vehicleTypes = \Illuminate\Support\Facades\DB::table('vehicle_types')->select('id','name')->orderBy('id')->get();
            // Unique routes involving this destination
            $routeRows = \Illuminate\Support\Facades\DB::table('price_lists')
                ->select('from_location_id','to_location_id','is_round_trip')
                ->where(function($q) use ($destination){
                    $q->where('from_location_id', $destination)->orWhere('to_location_id', $destination);
                })
                ->groupBy('from_location_id','to_location_id','is_round_trip')
                ->orderByDesc('is_round_trip')
                ->limit(300)
                ->get();

            // Preload destination names (translated)
            $ids = collect($routeRows)->pluck('from_location_id')->merge(collect($routeRows)->pluck('to_location_id'))->unique()->filter()->values();
            $destNameMap = \App\Models\Destination\Destinations::whereIn('id', $ids)->get()
                ->mapWithKeys(function($d){
                    return [$d->id => $d->getTranslation('name', app()->getLocale())];
                });

            return view('admin.destinations.show', [
                'destination'    => $dest,
                'boundaryGeoJson'=> $boundaryGeoJson,
                'priceItems'     => $priceItems,
                'vehicleTypes'   => $vehicleTypes,
                'routeRows'      => $routeRows,
                'destNameMap'    => $destNameMap,
            ]);
    }

    public function edit(int $destination): View
    {
        $dest = \App\Models\Destination\Destinations::findOrFail($destination);
        $boundary = DB::table('destinations')->where('id', $destination)->select(DB::raw('ST_AsGeoJSON(boundary) as boundary'))->first()?->boundary;
        $boundaryGeoJson = $boundary ? json_decode($boundary, true) : null;
        $featureCollectionJson = $boundaryGeoJson ? json_encode(['type'=>'FeatureCollection','features' => [['type'=>'Feature','geometry'=>$boundaryGeoJson]]], JSON_UNESCAPED_UNICODE) : '';
        return view('admin.destinations.edit', [
            'destination' => $dest,
            'boundaryGeoJson' => $boundaryGeoJson,
            'featureCollectionJson' => $featureCollectionJson,
        ]);
    }

    public function update(Request $request, int $destination): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'geojson' => ['nullable','string'],
        ]);

        try {
            /** @var \App\Services\Destinations\DestinationService $svc */
            $svc = app(\App\Services\Destinations\DestinationService::class);

            $payload = ['name' => $validated['name']];
            if (!empty($validated['geojson'])) {
                // Extract geometry from FeatureCollection
                $fc = json_decode($validated['geojson'], true);
                if (isset($fc['type']) && $fc['type'] === 'FeatureCollection' && !empty($fc['features'][0]['geometry'])) {
                    $payload['boundary'] = $fc['features'][0]['geometry'];
                }
            }

            $svc->updateDestination($destination, $payload);

            return redirect()->route('admin.destinations.edit', $destination)->with('success', __('destinations.Destination updated successfully!'));
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', __('destinations.Destination update failed'));
        }
    }

    public function destroy(int $destination): RedirectResponse
    {
        try {
            \App\Models\Destination\Destinations::whereKey($destination)->delete();
            return redirect()->route('admin.destinations.index')->with('success', __('destinations.Destination deleted successfully!'));
        } catch (\Throwable $e) {
            return back()->with('error', __('destinations.Destination delete failed'));
        }
    }

    /**
     * Nominatim autocomplete / service-assisted endpoint
     */
    public function nominatim(Request $request): JsonResponse
    {
        $q = trim((string) $request->get('q'));
        if (mb_strlen($q) < 3) return response()->json([]);

        // If 'use_service' -> run our service single-result validator
        if ($request->boolean('use_service')) {
            /** @var \App\Services\Destinations\DestinationService $svc */
            $svc = app(\App\Services\Destinations\DestinationService::class);
            $res = $svc->fetchBoundaryFromNominatim($q);
            return response()->json($res);
        }

        $resp = Http::withHeaders(['User-Agent' => 'CheckersTransferApp/1.0 (info@checkers.com)'])
            ->get('https://nominatim.openstreetmap.org/search', [
                'q' => $q,
                'format' => 'json',
                'polygon_geojson' => 1,
                'limit' => 5,
                'addressdetails' => 1,
            ]);
        return response()->json($resp->json());
    }
}
