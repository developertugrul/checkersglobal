<?php
declare(strict_types=1);

namespace App\Filters\PriceLists;

use App\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

/**
 * PriceLists filtreleri: eşitlik temelli, index-dostu.
 * Gerekirse genişlet: currency, company_id vs.
 */
final class PriceListFilter extends QueryFilter
{
    public function __construct(
        private readonly ?int $from_location_id = null,
        private readonly ?int $to_location_id = null,
        private readonly ?int $vehicle_type_id = null,
        private readonly ?bool $is_round_trip = null,
        private readonly ?int $company_id = null,
    ) {}

    public function apply(Builder $q): Builder
    {
        $this->whereEq($q, 'from_location_id', $this->from_location_id);
        $this->whereEq($q, 'to_location_id',   $this->to_location_id);
        $this->whereEq($q, 'vehicle_type_id',  $this->vehicle_type_id);

        if ($this->is_round_trip !== null) {
            $this->whereEq($q, 'is_round_trip', (int)$this->is_round_trip);
        }
        if ($this->company_id !== null) {
            $this->whereEq($q, 'company_id', $this->company_id);
        }

        return $q;
    }
}
