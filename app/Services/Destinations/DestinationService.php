<?php

namespace App\Services\Destinations;

use App\Models\Destination\Destinations;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class DestinationService
{
    /**
     * Get all destinations with formatted geometry data
     */
    public function getFormattedDestinations()
    {
        return DB::table('destinations')
            ->select(
                'id', 'osm_id', 'osm_type', 'slug',
                'name', 'description', 'latitude', 'longitude',
                DB::raw('ST_AsGeoJSON(boundary) as boundary')
            )
            ->get()
            ->map(function ($destination) {
                // Decode 'boundary' from JSON string to array/object
                if (is_string($destination->boundary)) {
                    $destination->boundary = json_decode($destination->boundary, true, 512, JSON_THROW_ON_ERROR);
                }
                // Also decode 'name' as it's a translatable JSON field
                if (is_string($destination->name)) {
                    $destination->name = json_decode($destination->name, true, 512, JSON_THROW_ON_ERROR);
                }
                return $destination;
            });
    }

    /**
     * Fetch boundary data from Nominatim API
     */
    public function fetchBoundaryFromNominatim(string $query): array
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'CheckersTransferApp/1.0 (info@checkers.com)'
            ])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q'               => $query,
                    'format'          => 'json',
                    'polygon_geojson' => 1,
                    'limit'           => 1,
                    'addressdetails'  => 1
                ])
                ->throw();

            $data = $response->json();

            if (empty($data) || !isset($data[0]['geojson'])) {
                throw new \Exception('Belirtilen konum için sınır bilgisi bulunamadı.');
            }

            $place = $data[0];
            $geometry = $place['geojson'];

            // Check if the geometry is a polygon
            if ($geometry['type'] !== 'Polygon' && $geometry['type'] !== 'MultiPolygon') {
                throw new \Exception('Bu konum için bir bölge sınırı bulunamadı, sadece merkezi bir nokta mevcut. Lütfen daha genel bir alan deneyin.');
            }

            return [
                'success' => true,
                'data' => [
                    'place' => $place,
                    'geometry' => $geometry,
                    'display_name' => $place['display_name'],
                    'lat' => $place['lat'],
                    'lon' => $place['lon'],
                    'osm_id' => $place['osm_id'],
                    'osm_type' => $place['osm_type']
                ]
            ];

        } catch (Throwable $e) {
            Log::error('Nominatim API error', ['error' => $e->getMessage(), 'query' => $query]);
            return [
                'success' => false,
                'message' => 'Harici API ile iletişimde bir hata oluştu: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Store destination from Nominatim data
     */
    public function storeFromNominatim(array $placeData, string $name): array
    {
        try {
            // Create translatable name for all supported languages
            $translatableName = [];
            foreach (config('app.supported_languages', ['en', 'tr']) as $locale) {
                $translatableName[$locale] = $name;
            }

            $geoJsonString = json_encode($placeData['geometry'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $escapedGeoJsonString = DB::connection()->getPdo()->quote($geoJsonString);
            $geometryForDb = DB::raw("ST_GeomFromGeoJSON(" . $escapedGeoJsonString . ")");

            $destination = Destinations::create([
                'osm_id' => $placeData['osm_id'] ?? null,
                'osm_type' => $placeData['osm_type'] ?? 'relation',
                'slug' => Str::slug($name),
                'name' => $translatableName,
                'description' => null,
                'latitude' => $placeData['lat'] ?? 0.0,
                'longitude' => $placeData['lon'] ?? 0.0,
                'boundary' => $geometryForDb,
                'raw_data' => $placeData,
                'employee_id' => Auth::id(),
            ]);

            return [
                'success' => true,
                'destination' => $destination,
                'message' => 'Destinasyon başarıyla oluşturuldu!'
            ];

        } catch (\Exception $e) {
            Log::error("Failed to save destination", ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Destinasyon kaydedilirken bir sunucu hatası oluştu. Lütfen tekrar deneyin.'
            ];
        }
    }

    /**
     * Store destination from manual GeoJSON input
     */
    public function storeFromManualGeoJson(string $geojsonString, string $name): array
    {
        try {
            $geoJsonData = json_decode($geojsonString, true, 512, JSON_THROW_ON_ERROR);

            if (!isset($geoJsonData['type']) || $geoJsonData['type'] !== 'FeatureCollection' ||
                empty($geoJsonData['features']) || !isset($geoJsonData['features'][0]['geometry'])) {
                return [
                    'success' => false,
                    'message' => 'Geçersiz GeoJSON formatı.'
                ];
            }

            $geometry = $geoJsonData['features'][0]['geometry'];

            // Create translatable name
            $translatableName = [];
            foreach (config('app.supported_languages', ['en', 'tr']) as $locale) {
                $translatableName[$locale] = $name;
            }

            // Calculate centroid manually
            $coords = $geometry['coordinates'][0];
            $lat = 0;
            $lon = 0;
            $count = count($coords);

            foreach ($coords as $coord) {
                $lon += $coord[0];
                $lat += $coord[1];
            }

            $centroidLat = $lat / $count;
            $centroidLon = $lon / $count;

            // Save geometry to database
            $geometryJson = json_encode($geometry, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $escapedGeometryJson = DB::connection()->getPdo()->quote($geometryJson);
            $geometryForDb = DB::raw("ST_GeomFromGeoJSON(" . $escapedGeometryJson . ")");

            $destination = Destinations::create([
                'osm_id'      => null,
                'osm_type'    => 'manual',
                'slug'        => Str::slug($name),
                'name'        => $translatableName,
                'latitude'    => $centroidLat,
                'longitude'   => $centroidLon,
                'boundary'    => $geometryForDb,
                'raw_data'    => $geoJsonData,
                'employee_id' => Auth::id(),
            ]);

            return [
                'success' => true,
                'destination' => $destination,
                'message' => 'Manuel destinasyon başarıyla oluşturuldu!'
            ];

        } catch (\Exception $e) {
            Log::error("Manual destination save failed", ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Destinasyon kaydedilemedi. Bir hata oluştu.'
            ];
        }
    }

    /**
     * Find destination containing a specific point
     */
    public function findDestinationContainingPoint(float $latitude, float $longitude): ?Destinations
    {
        try {
            $point = "ST_SetSRID(ST_MakePoint({$longitude}, {$latitude}), 4326)";

            return Destinations::whereNotNull('boundary')
                ->whereRaw("ST_Contains(boundary, {$point})")
                ->first();

        } catch (Throwable $e) {
            Log::error('Destination search error', ['error' => $e->getMessage(), 'lat' => $latitude, 'lon' => $longitude]);
            return null;
        }
    }

    /**
     * Update destination
     */
    public function updateDestination(int $id, array $data): array
    {
        try {
            $destination = Destinations::findOrFail($id);

            if (isset($data['name'])) {
                $translatableName = [];
                foreach (config('app.supported_languages', ['en', 'tr']) as $locale) {
                    $translatableName[$locale] = $data['name'];
                }
                $data['name'] = $translatableName;
            }

            if (isset($data['boundary'])) {
                $geometryJson = json_encode($data['boundary'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
                $escapedGeometryJson = DB::connection()->getPdo()->quote($geometryJson);
                $data['boundary'] = DB::raw("ST_GeomFromGeoJSON(" . $escapedGeometryJson . ")");
            }

            $destination->update($data);

            return [
                'success' => true,
                'destination' => $destination,
                'message' => 'Destinasyon başarıyla güncellendi!'
            ];

        } catch (\Exception $e) {
            Log::error("Destination update failed", ['error' => $e->getMessage(), 'id' => $id]);
            return [
                'success' => false,
                'message' => 'Destinasyon güncellenirken bir hata oluştu.'
            ];
        }
    }

    /**
     * Delete destination
     */
    public function deleteDestination(int $id): array
    {
        try {
            $destination = Destinations::findOrFail($id);
            $destination->delete();

            return [
                'success' => true,
                'message' => 'Destinasyon başarıyla silindi!'
            ];

        } catch (\Exception $e) {
            Log::error("Destination delete failed", ['error' => $e->getMessage(), 'id' => $id]);
            return [
                'success' => false,
                'message' => 'Destinasyon silinirken bir hata oluştu.'
            ];
        }
    }
}
