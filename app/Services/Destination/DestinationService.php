<?php
declare(strict_types=1);

namespace App\Services\Destination;

use App\Repositories\Destinations\DestinationRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use JsonException;

/**
 * Destinasyon servis katmanı:
 * - Listeleme (GeoJSON dâhil)
 * - GeoJSON ile kayıt oluşturma (Nominatim / manuel)
 * - SRID/centroid/slug/translatable name işlemleri
 */
final readonly class DestinationService
{
    public function __construct(
        private DestinationRepository $destRepo,
    ) {}

    /**
     * Inertia/JSON için formatlı destinasyon listesi.
     * boundary: array (GeoJSON decode edilmiş)
     * name:     array (translatable)
     */
    public function listForFrontend(): Collection
    {
        return $this->destRepo->listAsGeoJson();
    }

    /**
     * Dış kaynaktan (Nominatim vb.) gelen "placeData" + düz "name" ile kayıt oluşturur.
     * $placeData, geometry bilgisi GeoJSON olarak içermelidir.
     *
     * Örn: ['type' => 'relation', 'osm_id' => 123, 'lat' => 41.0, 'lon' => 29.0, 'geometry' => {...}]
     * @throws JsonException
     */
    public function createFromPlaceData(array $placeData, string $name, ?int $destinationTypeId = null): Model
    {
        $translatableName = $this->makeTranslatableName($name);

        // Geometry: doğrudan "geometry" varsa kullan, yoksa "geojson" / "features[0].geometry" kontrol et
        $geometry = $placeData['geometry']
            ?? $placeData['geojson']['features'][0]['geometry']
            ?? null;

        if (!$geometry) {
            throw new \InvalidArgumentException('GeoJSON geometry not found in placeData.');
        }

        [$centroidLat, $centroidLon] = $this->computeCentroidFromPolygon($geometry);

        $geometryJson         = json_encode($geometry, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $escapedGeometryJson  = DB::connection()->getPdo()->quote($geometryJson);
        $geometryForDb        = DB::raw("ST_GeomFromGeoJSON({$escapedGeometryJson})");

        $payload = [
            'osm_id'               => $placeData['osm_id'] ?? null,
            'osm_type'             => $placeData['type'] ?? 'relation',
            'slug'                 => $this->uniqueSlug($name),
            'name'                 => $translatableName,
            'description'          => null,
            'latitude'             => (float)($placeData['lat'] ?? $centroidLat),
            'longitude'            => (float)($placeData['lon'] ?? $centroidLon),
            'boundary'             => $geometryForDb,
            'raw_data'             => $placeData,
            'employee_id'          => Auth::id(),
        ];

        // (opsiyonel) destination_types bağlı ise:
        if ($this->columnExists('destinations', 'destination_type_id') && $destinationTypeId) {
            $payload['destination_type_id'] = $destinationTypeId;
        }

        // Eloquent create, DB::raw ifadeleriyle boundary’i kabul eder
        /** @var Model $created */
        $created = $this->destRepo->query()->create($payload);

        return $created->refresh();
    }

    /**
     * Manuel FeatureCollection (string JSON) ile kayıt oluşturur.
     * FeatureCollection içindeki ilk feature’ın geometry’si kullanılır.
     * @throws JsonException
     */
    public function createFromManualGeoJson(string $name, string $featureCollectionJson, ?int $destinationTypeId = null): Model
    {
        $data = json_decode($featureCollectionJson, true, 512, JSON_THROW_ON_ERROR);

        if (
            !isset($data['type']) || $data['type'] !== 'FeatureCollection' ||
            empty($data['features']) ||
            !isset($data['features'][0]['geometry'])
        ) {
            throw new \InvalidArgumentException('Invalid GeoJSON FeatureCollection.');
        }

        $geometry = $data['features'][0]['geometry'];

        [$centroidLat, $centroidLon] = $this->computeCentroidFromPolygon($geometry);

        $translatableName  = $this->makeTranslatableName($name);
        $geometryJson      = json_encode($geometry, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $escapedGeometry   = DB::connection()->getPdo()->quote($geometryJson);
        $geometryForDb     = DB::raw("ST_GeomFromGeoJSON({$escapedGeometry})");

        $payload = [
            'osm_id'      => null,
            'osm_type'    => 'manual',
            'slug'        => $this->uniqueSlug($name),
            'name'        => $translatableName,
            'latitude'    => $centroidLat,
            'longitude'   => $centroidLon,
            'boundary'    => $geometryForDb,
            'raw_data'    => $data,
            'employee_id' => Auth::id(),
        ];

        if ($this->columnExists('destinations', 'destination_type_id') && $destinationTypeId) {
            $payload['destination_type_id'] = $destinationTypeId;
        }

        /** @var Model $created */
        $created = $this->destRepo->query()->create($payload);

        return $created->refresh();
    }

    /* ======================
     * Yardımcılar
     * ====================== */

    /**
     * Poligon centroid (PHP tarafında basit ortalama).
     * Gerektiğinde ST_Centroid kullanmak için SRID set edilerek DB tarafına taşınabilir.
     *
     * @return array{0: float, 1: float} [lat, lon]
     */
    private function computeCentroidFromPolygon(array $geometry): array
    {
        // Polygon bekleniyor (MultiPolygon desteği gerekiyorsa genişletin)
        if (($geometry['type'] ?? '') !== 'Polygon') {
            // MultiPolygon vs. ise en büyük yüzeyi seçip centroid almayı tercih edebilirsiniz.
            // Burada basit fallback: (0,0)
            return [0.0, 0.0];
        }

        $coords = $geometry['coordinates'][0] ?? [];
        $lat = 0.0;
        $lon = 0.0;
        $count = count($coords);

        if ($count === 0) {
            return [0.0, 0.0];
        }

        foreach ($coords as $pair) {
            // GeoJSON: [lon, lat]
            $lon += (float)($pair[0] ?? 0);
            $lat += (float)($pair[1] ?? 0);
        }

        return [$lat / $count, $lon / $count];
    }

    /**
     * Config’deki supported_languages’e göre translatable name üretir.
     */
    private function makeTranslatableName(string $name): array
    {
        $langs = config('app.supported_languages', ['en']);
        $arr = [];
        foreach ($langs as $locale) {
            // config formatınız ['en','tr'] veya ['en' => 'English'] olabilir
            $key = is_numeric($locale) ? (string) $langs[$locale] : (string) $locale;
            $arr[$key] = $name;
        }
        return $arr;
    }

    /**
     * slug tekilliği (basit yaklaşım).
     */
    private function uniqueSlug(string $name): string
    {
        $base  = Str::slug($name) ?: Str::random(8);
        $slug  = $base;
        $i     = 1;

        while ($this->destRepo->query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }

    private function columnExists(string $table, string $column): bool
    {
        static $cache = [];
        $key = $table.'.'.$column;
        if (!array_key_exists($key, $cache)) {
            $cache[$key] = \Schema::hasColumn($table, $column);
        }
        return $cache[$key];
    }
}
