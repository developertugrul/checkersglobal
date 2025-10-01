<?php

namespace App\Repositories\Taxi;

use App\Models\Taxi\TaxiProvider;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TaxiProviderRepository
{
    protected $model;

    public function __construct(TaxiProvider $model)
    {
        $this->model = $model;
    }

    public function getTaxiProviders($filters = [], $search = '', $sortField = 'created_at', $sortDirection = 'desc', $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['owner', 'referrerAgency', 'generalInfo']);

        // Apply filters
        if (!empty($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (!empty($filters['is_approved'])) {
            $query->where('is_approved', $filters['is_approved']);
        }

        if (!empty($filters['owner_id'])) {
            $query->where('owner_id', $filters['owner_id']);
        }

        if (!empty($filters['referrer_id'])) {
            $query->where('referrer_id', $filters['referrer_id']);
        }

        // Apply search
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('unique_referrer_code', 'like', "%{$search}%")
                  ->orWhereHas('owner', function ($ownerQuery) use ($search) {
                      $ownerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('generalInfo', function ($infoQuery) use ($search) {
                      $infoQuery->where('email', 'like', "%{$search}%")
                               ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        // Apply sorting
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    public function findById($id)
    {
        return $this->model->with(['owner', 'referrerAgency', 'generalInfo', 'vehicles', 'reservations'])->find($id);
    }

    public function create($data)
    {
        return $this->model->create($data);
    }

    public function update($id, $data)
    {
        $taxiProvider = $this->findById($id);

        if ($taxiProvider) {
            $taxiProvider->update($data);
            return $taxiProvider->fresh();
        }

        return null;
    }

    public function delete($id)
    {
        $taxiProvider = $this->findById($id);

        if ($taxiProvider) {
            return $taxiProvider->delete();
        }

        return false;
    }

    public function count($filters = []): int
    {
        $query = $this->model->query();

        foreach ($filters as $key => $value) {
            $query->where($key, $value);
        }

        return $query->count();
    }

    public function searchTaxiProviders($query): Collection
    {
        return $this->model->where('name', 'like', "%{$query}%")
                          ->orWhere('unique_referrer_code', 'like', "%{$query}%")
                          ->with(['owner', 'generalInfo'])
                          ->limit(10)
                          ->get();
    }

    public function getTaxiProvidersByOwner($ownerId): Collection
    {
        return $this->model->where('owner_id', $ownerId)
                          ->with(['generalInfo', 'vehicles', 'reservations'])
                          ->get();
    }

    public function getActiveTaxiProviders(): Collection
    {
        return $this->model->where('is_active', true)
                          ->where('is_approved', true)
                          ->with(['owner', 'generalInfo'])
                          ->get();
    }

    public function getRecentTaxiProviders($limit = 10): Collection
    {
        return $this->model->with(['owner', 'generalInfo'])
                          ->orderBy('created_at', 'desc')
                          ->limit($limit)
                          ->get();
    }

    public function getTaxiProviderWithRelations($id)
    {
        return $this->model->with([
            'owner',
            'referrerAgency',
            'generalInfo',
            'vehicles',
            'reservations',
            'photoGalleries',
            'reservationRejects'
        ])->find($id);
    }

    public function referrerCodeExists($code): bool
    {
        return $this->model->where('unique_referrer_code', $code)->exists();
    }

    public function getTaxiProvidersByReferrer($referrerId): Collection
    {
        return $this->model->where('referrer_id', $referrerId)
                          ->with(['owner', 'generalInfo'])
                          ->get();
    }

    public function getTaxiProvidersNeedingApproval(): Collection
    {
        return $this->model->where('is_approved', false)
                          ->with(['owner', 'generalInfo'])
                          ->orderBy('created_at', 'asc')
                          ->get();
    }

    public function getTaxiProviderStats(): array
    {
        return [
            'total' => $this->model->count(),
            'active' => $this->model->where('is_active', true)->count(),
            'approved' => $this->model->where('is_approved', true)->count(),
            'pending' => $this->model->where('is_approved', false)->count(),
        ];
    }
}
