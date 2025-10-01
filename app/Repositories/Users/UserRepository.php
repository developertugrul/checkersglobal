<?php

namespace App\Repositories\Users;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository
{
    protected $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    /**
     * Get all users with pagination and filters
     */
    public function getUsers($filters = [], $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['agency', 'taxiProvider', 'permissions']);

        // Apply filters
        if (isset($filters['search']) && !empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if (isset($filters['user_type']) && !empty($filters['user_type'])) {
            $query->where('user_type', $filters['user_type']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['is_admin'])) {
            $query->where('is_admin', $filters['is_admin']);
        }

        if (isset($filters['agency_id']) && !empty($filters['agency_id'])) {
            $query->where('agency_id', $filters['agency_id']);
        }

        if (isset($filters['taxi_provider_id']) && !empty($filters['taxi_provider_id'])) {
            $query->where('taxi_provider_id', $filters['taxi_provider_id']);
        }

        // Apply sorting
        $sortField = $filters['sort_field'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Find user by ID
     */
    public function findById($id): ?User
    {
        return $this->model->with(['agency', 'taxiProvider', 'permissions'])->find($id);
    }

    /**
     * Find user by email
     */
    public function findByEmail($email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Find user by username
     */
    public function findByUsername($username): ?User
    {
        return $this->model->where('username', $username)->first();
    }

    /**
     * Create new user
     */
    public function create($data): User
    {
        return $this->model->create($data);
    }

    /**
     * Update user
     */
    public function update($id, $data): User
    {
        $user = $this->findById($id);
        $user->update($data);
        return $user->fresh();
    }

    /**
     * Delete user
     */
    public function delete($id): bool
    {
        $user = $this->findById($id);
        return $user->delete();
    }

    /**
     * Get user statistics
     */
    public function getUserStats(): array
    {
        return [
            'total' => $this->model->count(),
            'active' => $this->model->where('is_active', true)->count(),
            'inactive' => $this->model->where('is_active', false)->count(),
            'admin' => $this->model->where('is_admin', true)->count(),
            'agency' => $this->model->where('user_type', 'agency')->count(),
            'provider' => $this->model->where('user_type', 'provider')->count(),
            'customer' => $this->model->where('user_type', 'customer')->count(),
            'verified' => $this->model->whereNotNull('email_verified_at')->count(),
            'unverified' => $this->model->whereNull('email_verified_at')->count(),
        ];
    }

    /**
     * Search users
     */
    public function searchUsers($query, $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['agency', 'taxiProvider'])
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('username', 'like', "%{$query}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get users by type
     */
    public function getUsersByType($type, $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['agency', 'taxiProvider'])
            ->where('user_type', $type)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get active users
     */
    public function getActiveUsers($perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['agency', 'taxiProvider'])
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get users by agency
     */
    public function getUsersByAgency($agencyId, $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['agency', 'taxiProvider'])
            ->where('agency_id', $agencyId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get users by taxi provider
     */
    public function getUsersByTaxiProvider($providerId, $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['agency', 'taxiProvider'])
            ->where('taxi_provider_id', $providerId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get recent users
     */
    public function getRecentUsers($limit = 10): Collection
    {
        return $this->model->with(['agency', 'taxiProvider'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Check if email exists
     */
    public function emailExists($email, $excludeId = null): bool
    {
        $query = $this->model->where('email', $email);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Check if username exists
     */
    public function usernameExists($username, $excludeId = null): bool
    {
        $query = $this->model->where('username', $username);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
