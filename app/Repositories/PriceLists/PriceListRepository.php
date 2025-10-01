<?php
declare(strict_types=1);

namespace App\Repositories\PriceLists;

use App\Filters\Contracts\Filter;
use App\Filters\PriceLists\PriceListFilter;
use App\Models\Destination\PriceLists;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

final class PriceListRepository extends BaseRepository
{
    protected array $allowedSorts = ['id', 'created_at'];
    protected ?int $cacheTtlSeconds = 300;
    protected string $cachePrefix = 'price_repo';

    protected function model(): string
    {
        // DİKKAT: doğru namespace
        return PriceLists::class;
    }

    /**
     * Belirli from/to + round_trip (+opsiyonel company) için
     * vehicle_type_id başına EN GÜNCEL (id DESC) tek kaydı getirir.
     *
     * Dönüş: vehicle_type_id => PriceLists modeli
     */
    public function findLatestForAllVehicleTypes(
        int $fromId,
        int $toId,
        bool $isRoundTrip = false,
        ?int $companyId = null,
        array $select = ['id','vehicle_type_id','from_location_id','to_location_id','is_round_trip','currency','price']
    ): Collection {
        $base = $this->query()
            ->where('from_location_id', $fromId)
            ->where('to_location_id',   $toId)
            ->where('is_round_trip',    $isRoundTrip ? 1 : 0)
            ->when($companyId, fn (Builder $q) => $q->where('company_id', $companyId));

        // Subquery: vehicle_type_id bazında MAX(id)
        $sub = $this->query()
            ->selectRaw('vehicle_type_id, MAX(id) AS max_id')
            ->where('from_location_id', $fromId)
            ->where('to_location_id',   $toId)
            ->where('is_round_trip',    $isRoundTrip ? 1 : 0)
            ->when($companyId, fn (Builder $q) => $q->where('company_id', $companyId))
            ->groupBy('vehicle_type_id');

        // Join ile en güncel kayıtları çek
        $rows = $base
            ->joinSub($sub, 't', 't.max_id', '=', $this->model->getTable().'.id')
            ->select($select)
            ->get()
            ->keyBy('vehicle_type_id');

        /** @var \Illuminate\Database\Eloquent\Collection $rows */
        return $rows;
    }

    /**
     * Tekil “en güncel” kayıt (from→to sabit yön).
     */
    public function findLatest(
        int $fromId,
        int $toId,
        int $vehicleTypeId,
        bool $isRoundTrip = false,
        ?int $companyId = null
    ): ?Model {
        return $this->query()
            ->when($companyId, fn(Builder $q) => $q->where('company_id', $companyId))
            ->where('from_location_id', $fromId)
            ->where('to_location_id',   $toId)
            ->where('vehicle_type_id',  $vehicleTypeId)
            ->where('is_round_trip',    $isRoundTrip ? 1 : 0)
            ->orderByDesc('id')
            ->first();
    }

    public function builderWithFilter(Filter $filter): Builder
    {
        $builder = $this->query();
        $filter->apply($builder);
        return $builder;
    }

    public function findLatestByFilter(PriceListFilter $filter): ?Model
    {
        return $this->builderWithFilter($filter)
            ->orderByDesc('id')
            ->first();
    }
}
