<?php

namespace App\Http\Controllers\APIs\Reservations;

use App\Http\Controllers\Controller;
use App\Helpers\CurrencyHelper;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use JsonException;

class PricingController extends Controller
{
    /**
     * GET /api/geo/resolve?lat=..&lon=..
     */
    public function resolve(Request $request): JsonResponse
    {
        $data = $request->validate([
            'lat' => ['required','numeric','between:-90,90'],
            'lon' => ['required','numeric','between:-180,180'],
        ]);

        $dest = $this->findDestinationByPoint((float)$data['lat'], (float)$data['lon']);
        if (!$dest) {
            return response()->json(['ok' => false, 'error' => 'Destination not found'], 404);
        }

        return response()->json([
            'ok'          => true,
            'destination' => $this->formatDestinationRow($dest),
        ]);
    }

    /**
     * POST /api/quotes
     */
    public function quote(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'start_lat'     => ['required','numeric','between:-90,90'],
            'start_lon'     => ['required','numeric','between:-180,180'],
            'end_lat'       => ['required','numeric','between:-90,90'],
            'end_lon'       => ['required','numeric','between:-180,180'],
            'datetime'      => ['required','date'],
            'passengers'    => ['required','integer','min:1'],
            'is_round_trip' => ['sometimes','boolean'],
            'company_id'    => ['nullable','integer'],
            'display_currency' => ['nullable','string','max:6'],
        ]);

        $companyId = $payload['company_id'] ?? null;

        // 1) Endpoints
        $from = $this->findDestinationByPoint((float)$payload['start_lat'], (float)$payload['start_lon']);
        $to   = $this->findDestinationByPoint((float)$payload['end_lat'],   (float)$payload['end_lon']);

        if (!$from || !$to) {
            return response()->json([
                'ok' => false,
                'error' => 'Route endpoints are not within any destination boundary.',
                'meta' => ['from_found' => (bool)$from, 'to_found' => (bool)$to],
            ], 422);
        }

        // 2) Zamanlar
        $dtInput = CarbonImmutable::parse($payload['datetime']);
        $dtLocal = $dtInput;
        $dtUtc   = $dtInput->setTimezone('UTC');

        // 3) Base prices
        $baseFetch = $this->fetchBasePricesByRoute((int)$from->id, (int)$to->id);

        if ($baseFetch['rows']->isEmpty()) {
            return response()->json([
                'ok'   => true,
                'from' => $this->formatDestinationRow($from),
                'to'   => $this->formatDestinationRow($to),
                'meta' => [
                    'datetime_input' => $dtInput->toIso8601String(),
                    'datetime_utc'   => $dtUtc->toIso8601String(),
                    'datetime_local' => $dtLocal->toIso8601String(),
                    'passengers'     => (int)$payload['passengers'],
                    'company_id'     => $companyId,
                    'route_direction_used' => 'none',
                ],
                'quotes' => [],
            ]);
        }

        $usedFromId = $baseFetch['used_from_id'];
        $usedToId   = $baseFetch['used_to_id'];
        $routeDir   = $baseFetch['direction'];
        $baseRows   = $baseFetch['rows'];

        // 4) Vehicles (kapasite filtresi yok)
        $vehicleIdsOnRoute = $baseRows->pluck('vehicle_type_id')->unique()->values()->all();
        $vehicles = DB::table('vehicle_types')
            ->select('id','name','description','icon','passenger_capacity','is_active','sort_order','vehicle_types_category_id')
            ->whereIn('id', $vehicleIdsOnRoute)
            ->get()
            ->map(function ($v) {
                $v->name        = $this->tryJsonDecode($v->name);
                $v->description = $this->tryJsonDecode($v->description);
                return $v;
            })
            ->keyBy('id');

        // 5) Peak candidates
        $peakCandidates = DB::table('peak_hour_prices')
            ->where(function ($q) use ($usedFromId) {
                $q->whereNull('from_location_id')->orWhere('from_location_id', $usedFromId);
            })
            ->where(function ($q) use ($usedToId) {
                $q->whereNull('to_location_id')->orWhere('to_location_id', $usedToId);
            })
            ->where(function ($q) use ($vehicleIdsOnRoute) {
                $q->whereNull('vehicle_type_id')->orWhereIn('vehicle_type_id', $vehicleIdsOnRoute);
            })
            ->when(!is_null($companyId), function ($q) use ($companyId) {
                $q->where(function ($q2) use ($companyId) {
                    $q2->whereNull('company_id')->orWhere('company_id', $companyId);
                });
            }, function ($q) {
                $q->whereNull('company_id');
            })
            ->orderByDesc('priority')
            ->get();

        // 6) Quotes
        $quotes = [];
        $displayCurrency = strtoupper((string)($payload['display_currency'] ?? ''));
        if ($displayCurrency === '') {
            $displayCurrency = strtoupper(CurrencyHelper::getCurrentCurrency());
        }

        foreach ($baseRows as $bp) {
            $vehicleTypeId = (int)$bp->vehicle_type_id;
            $isRoundRow    = (bool)$bp->is_round_trip;

            $v = $vehicles->get($vehicleTypeId);
            $override = $this->pickPeakOverride($peakCandidates, $vehicleTypeId, $isRoundRow, $companyId, $dtUtc, $dtLocal);

            $effective = [
                'currency' => $override['currency'] ?? 'EUR',
                'price'    => $override['price']    ?? (float)$bp->tourism_agency_price,
                'source'   => $override ? 'peak_hour_override' : 'base',
            ];

            $basePriceEur = (float)$bp->tourism_agency_price;
            $display = null;
            if ($displayCurrency !== 'EUR') {
                $display = [
                    'currency' => $displayCurrency,
                    'price'    => CurrencyHelper::convertFromEur($effective['price'], $displayCurrency),
                ];
            }

            $quotes[] = [
                'vehicle_type' => [
                    'id' => $vehicleTypeId,
                    'name' => $v ? $this->displayName($v->name) : "Vehicle #{$vehicleTypeId}",
                    'passenger_capacity' => $v ? (int)$v->passenger_capacity : null,
                    'icon' => $v->icon ?? null,
                    'category_id' => $v ? (int)$v->vehicle_types_category_id : null,
                ],
                'base' => [
                    'currency' => 'EUR',
                    'tourism_agency_price' => $basePriceEur,
                    'taxi_provider_price'  => (float)$bp->taxi_provider_price,
                    'is_round_trip'        => $isRoundRow,
                ],
                'effective' => $effective,
                'display'   => $display,
                'meta' => [
                    'route_direction_used' => $routeDir,
                ],
            ];
        }

        usort($quotes, function ($a, $b) use ($vehicles) {
            $va = $vehicles->get($a['vehicle_type']['id']);
            $vb = $vehicles->get($b['vehicle_type']['id']);
            $sa = $va->sort_order ?? 0;
            $sb = $vb->sort_order ?? 0;
            if ($sa === $sb) return $a['vehicle_type']['id'] <=> $b['vehicle_type']['id'];
            return $sa <=> $sb;
        });

        return response()->json([
            'ok'   => true,
            'from' => $this->formatDestinationRow($from),
            'to'   => $this->formatDestinationRow($to),
            'meta' => [
                'datetime_input' => $dtInput->toIso8601String(),
                'datetime_utc'   => $dtUtc->toIso8601String(),
                'datetime_local' => $dtLocal->toIso8601String(),
                'passengers'     => (int)$payload['passengers'],
                'company_id'     => $companyId,
                'route_direction_used' => $routeDir,
                'base_rows' => $baseRows->count(),
            ],
            'quotes' => array_values($quotes),
        ]);
    }

    private function fetchBasePricesByRoute(int $fromId, int $toId): array
    {
        $direct = DB::table('price_lists')
            ->select('id','from_location_id','to_location_id','vehicle_type_id','is_round_trip','tourism_agency_price','taxi_provider_price')
            ->where('from_location_id', $fromId)
            ->where('to_location_id',   $toId)
            ->orderBy('vehicle_type_id')
            ->get();

        if ($direct->isNotEmpty()) {
            return [
                'rows' => $direct,
                'used_from_id' => $fromId,
                'used_to_id'   => $toId,
                'direction'    => 'direct',
            ];
        }

        $reverse = DB::table('price_lists')
            ->select('id','from_location_id','to_location_id','vehicle_type_id','is_round_trip','tourism_agency_price','taxi_provider_price')
            ->where('from_location_id', $toId)
            ->where('to_location_id',   $fromId)
            ->orderBy('vehicle_type_id')
            ->get();

        if ($reverse->isNotEmpty()) {
            return [
                'rows' => $reverse,
                'used_from_id' => $toId,
                'used_to_id'   => $fromId,
                'direction'    => 'reversed',
            ];
        }

        return [
            'rows' => collect(),
            'used_from_id' => $fromId,
            'used_to_id'   => $toId,
            'direction'    => 'none',
        ];
    }

    /**
     * Poligon içinde nokta — SRID setter YOK; doğrudan WKT'yi boundary'nin SRID'i ile üret.
     * Bu, MariaDB/MySQL sürümleri arasında en uyumlu yaklaşımdır.
     */
    private function findDestinationByPoint(float $lat, float $lon): ?object
    {
        // 1) Normal WKT: lon lat
        $wkt1 = sprintf('POINT(%F %F)', $lon, $lat);

        $q = fn(string $wkt) => DB::table('destinations')
            ->select('id','slug','name','latitude','longitude')
            ->whereRaw('MBRContains(`boundary`, ST_GeomFromText(?, ST_SRID(`boundary`)))', [$wkt])
            ->whereRaw('ST_Contains(`boundary`, ST_GeomFromText(?, ST_SRID(`boundary`)))', [$wkt])
            ->orderByRaw('ST_Area(`boundary`) ASC')
            ->limit(1)
            ->get();

        $rows = $q($wkt1);

        // 2) Fallback: bazı veri kümelerinde sınırlar lat/lon sırası ile kaydedilmiş olabilir
        if ($rows->isEmpty()) {
            $wkt2 = sprintf('POINT(%F %F)', $lat, $lon); // lat lon (fallback)
            $rows = $q($wkt2);
        }

        // 3) Son çare: en yakın destinasyonu (lat/lon kolonlarına göre) seç
        if ($rows->isEmpty()) {
            $nearest = DB::table('destinations')
                ->select('id','slug','name','latitude','longitude')
                ->orderByRaw('((`latitude` - ?) * (`latitude` - ?) + (`longitude` - ?) * (`longitude` - ?)) ASC', [$lat, $lat, $lon, $lon])
                ->limit(1)
                ->get();
            if ($nearest->isNotEmpty()) {
                $rows = $nearest;
            }
        }

        if ($rows->isEmpty()) return null;

        $row = $rows->first();
        if (is_string($row->name)) {
            try {
                $decoded = json_decode($row->name, true, 512, JSON_THROW_ON_ERROR);
                if (is_array($decoded)) $row->name = $decoded;
            } catch (\Throwable $e) {}
        }
        return $row;
    }

    private function pickPeakOverride(Collection $candidates, int $vehicleTypeId, bool $isRound, $companyId, CarbonImmutable $dtUtc, CarbonImmutable $dtLocal): ?array
    {
        $weekday   = (int)$dtLocal->dayOfWeek;
        $dateLocal = $dtLocal->toDateString();
        $timeLocal = $dtLocal->format('H:i:s');

        $best = null; $bestScore = -INF;

        foreach ($candidates as $r) {
            if (!is_null($r->vehicle_type_id) && (int)$r->vehicle_type_id !== $vehicleTypeId) continue;
            if (!is_null($r->is_round_trip) && (bool)$r->is_round_trip !== $isRound) continue;
            if (!is_null($companyId) && !is_null($r->company_id) && (int)$r->company_id !== (int)$companyId) continue;

            $matchesTime = false;

            if ($r->window_type === 'absolute') {
                if ($r->start_at && $r->end_at) {
                    $start = CarbonImmutable::parse($r->start_at)->setTimezone('UTC');
                    $end   = CarbonImmutable::parse($r->end_at)->setTimezone('UTC');
                    $matchesTime = $dtUtc->betweenIncluded($start, $end);
                }
            } else { // weekly
                if ($r->weekday === null || (int)$r->weekday === $weekday) {
                    $inDate = true;
                    if ($r->active_from_date && $dateLocal < $r->active_from_date) $inDate = false;
                    if ($r->active_to_date   && $dateLocal > $r->active_to_date)   $inDate = false;

                    $inTime = true;
                    if ($r->time_start && $timeLocal < $r->time_start) $inTime = false;
                    if ($r->time_end   && $timeLocal > $r->time_end)   $inTime = false;

                    $matchesTime = $inDate && $inTime;
                }
            }

            if (!$matchesTime) continue;

            $specificity =
                (is_null($r->from_location_id) ? 0 : 1) +
                (is_null($r->to_location_id)   ? 0 : 1) +
                (is_null($r->vehicle_type_id)  ? 0 : 1) +
                (is_null($r->company_id)       ? 0 : 1);

            $score = ((int)$r->priority * 10) + $specificity;

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = [
                    'currency' => $r->currency ?? 'EUR',
                    'price'    => (float)$r->price,
                    'id'       => (int)$r->id,
                ];
            }
        }

        return $best;
    }

    private function tryJsonDecode($val)
    {
        if (is_string($val)) {
            try {
                $decoded = json_decode($val, true, 512, JSON_THROW_ON_ERROR);
                return is_array($decoded) ? $decoded : $val;
            } catch (JsonException $e) { return $val; }
        }
        return $val;
    }

    private function displayName($name)
    {
        if (is_array($name)) {
            $locale = app()->getLocale();
            return $name[$locale] ?? ($name['tr'] ?? ($name['en'] ?? reset($name)));
        }
        return $name;
    }

    private function absoluteStorageUrl(?string $path): ?string
    {
        if (!$path) return null;
        // If already absolute
        if (preg_match('~^https?://~i', $path)) {
            return $path;
        }
        // Normalize: strip leading storage/
        $clean = ltrim(preg_replace('~^/?storage/~', '', $path), '/');
        return asset('storage/' . $clean);
    }

    private function formatDestinationRow(object $row): array
    {
        return [
            'id'        => (int)$row->id,
            'slug'      => $row->slug ?? null,
            'name'      => $this->displayName($row->name),
            'latitude'  => isset($row->latitude)  ? (float)$row->latitude  : null,
            'longitude' => isset($row->longitude) ? (float)$row->longitude : null,
        ];
    }
}
