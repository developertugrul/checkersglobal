<?php
declare(strict_types=1);

namespace App\Repositories\Vehicles;

use App\Models\Vehicles\VehicleType;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

final class VehicleTypeRepository extends BaseRepository
{
    protected array $allowedSorts = ['id','created_at','name'];
    protected ?int  $cacheTtlSeconds = 300;
    protected string $cachePrefix = 'vehicle_type_repo';

    protected function model(): string
    {
        return VehicleType::class;
    }

    /**
     * Sadece temel kolonlarla (id, name, description) tüm tipler.
     */
    public function allBasic(): Collection
    {
        // Spatie translatable: name/description array döner
        return $this->getAll(columns: ['id','name','description']);
    }
}
