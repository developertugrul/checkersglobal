<?php
declare(strict_types=1);

namespace App\Filters\Contracts;

use Illuminate\Database\Eloquent\Builder;

/**
 * Tüm filtre nesneleri bu sözleşmeyi uygular.
 */
interface Filter
{
    /**
     * Verilen sorguya filtre uygular ve aynı Builder'ı döndürür.
     */
    public function apply(Builder $query): Builder;
}
