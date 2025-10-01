<?php
declare(strict_types=1);

namespace App\Repositories\Destinations;

use App\Models\Destination\Destinations;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
final class DestinationRepository extends BaseRepository
{
    protected array $allowedSorts = ['id', 'created_at', 'name->tr'];
    protected ?int $cacheTtlSeconds = 300;
    protected string $cachePrefix = 'dest_repo';

    protected function model(): string
    {
        return Destinations::class;
    }

    /**
     * Enlem/Boylam verilen noktayı kapsayan destinasyon.
     */
    public function findContainingPoint(float $latitude, float $longitude): object
    {
        $pointWKT = sprintf('POINT(%F %F)', $longitude, $latitude);

        return $this->query()
            ->select(['id','name','slug','latitude','longitude'])
            ->whereRaw("ST_Contains(boundary, ST_GeomFromText(?, 4326))", [$pointWKT])
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Inertia/JSON için GeoJSON alanını array olarak döndüren liste.
     */
    public function listAsGeoJson(): \Illuminate\Support\Collection
    {
        $rows = DB::table('destinations')
            ->select(
                'id', 'osm_id', 'osm_type', 'slug',
                'name', 'description', 'latitude', 'longitude',
                DB::raw('ST_AsGeoJSON(boundary) as boundary'),
                'created_at'
            )
            ->get();

        return $rows->map(function ($row) {
            if (is_string($row->boundary)) {
                $row->boundary = json_decode($row->boundary, true, 512, JSON_THROW_ON_ERROR);
            }
            if (is_string($row->name)) {
                $row->name = json_decode($row->name, true, 512, JSON_THROW_ON_ERROR);
            }
            if (is_string($row->description) && $row->description !== '') {
                $row->description = json_decode($row->description, true, 512, JSON_THROW_ON_ERROR);
            }
            return $row;
        });
    }
}
