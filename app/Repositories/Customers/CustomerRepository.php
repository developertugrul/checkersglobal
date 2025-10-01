<?php

namespace App\Repositories\Customers;

use App\Models\Customers\Customers;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerRepository
{
    protected $model;

    public function __construct(Customers $model)
    {
        $this->model = $model;
    }

    public function getCustomers($filters = [], $search = '', $sortField = 'created_at', $sortDirection = 'desc', $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['user', 'agency']);

        // Apply filters
        if (!empty($filters['active'])) {
            $query->where('active', $filters['active']);
        }

        if (!empty($filters['customer_type'])) {
            $query->where('customer_type', $filters['customer_type']);
        }

        if (!empty($filters['agency_id'])) {
            $query->where('agency_id', $filters['agency_id']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        // Apply search
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('passport_number', 'like', "%{$search}%")
                  ->orWhere('tax_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('agency', function ($agencyQuery) use ($search) {
                      $agencyQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Apply sorting
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    public function findById($id)
    {
        return $this->model->with(['user', 'agency', 'reservations'])->find($id);
    }

    public function create($data)
    {
        return $this->model->create($data);
    }

    public function update($id, $data)
    {
        $customer = $this->findById($id);

        if ($customer) {
            $customer->update($data);
            return $customer->fresh();
        }

        return null;
    }

    public function delete($id)
    {
        $customer = $this->findById($id);

        if ($customer) {
            return $customer->delete();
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

    public function searchCustomers($query): Collection
    {
        return $this->model->where('name', 'like', "%{$query}%")
                          ->orWhere('email', 'like', "%{$query}%")
                          ->orWhere('phone', 'like', "%{$query}%")
                          ->with(['user', 'agency'])
                          ->limit(10)
                          ->get();
    }

    public function getCustomersByAgency($agencyId): Collection
    {
        return $this->model->where('agency_id', $agencyId)
                          ->with(['user', 'reservations'])
                          ->get();
    }

    public function getActiveCustomers(): Collection
    {
        return $this->model->where('active', true)
                          ->with(['user', 'agency'])
                          ->get();
    }

    public function getRecentCustomers($limit = 10): Collection
    {
        return $this->model->with(['user', 'agency'])
                          ->orderBy('created_at', 'desc')
                          ->limit($limit)
                          ->get();
    }

    public function getCustomerWithRelations($id)
    {
        return $this->model->with([
            'user',
            'agency',
            'reservations',
            'reservationCustomerDetails',
            'reservationRejects'
        ])->find($id);
    }

    public function getCustomersByType($type): Collection
    {
        return $this->model->where('customer_type', $type)
                          ->with(['user', 'agency'])
                          ->get();
    }

    public function getCustomersWithExpiringDocuments(): Collection
    {
        $thirtyDaysFromNow = now()->addDays(30);

        return $this->model->where(function ($query) use ($thirtyDaysFromNow) {
            $query->where('passport_expiry_date', '<=', $thirtyDaysFromNow)
                  ->orWhere('visa_expiry_date', '<=', $thirtyDaysFromNow);
        })
        ->with(['user', 'agency'])
        ->orderBy('passport_expiry_date', 'asc')
        ->get();
    }

    public function getCustomerStats(): array
    {
        return [
            'total' => $this->model->count(),
            'active' => $this->model->where('active', true)->count(),
            'inactive' => $this->model->where('active', false)->count(),
            'individual' => $this->model->where('customer_type', 'individual')->count(),
            'corporate' => $this->model->where('customer_type', 'corporate')->count(),
            'with_expiring_docs' => $this->getCustomersWithExpiringDocuments()->count(),
        ];
    }
}
