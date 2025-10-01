<?php

namespace App\Repositories\Settings;

use App\Models\Settings\Departments;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class DepartmentRepository
{
    /**
     * Get all departments with filters
     */
    public function getDepartments(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Departments::with(['users']);

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['has_users'])) {
            if ($filters['has_users']) {
                $query->has('users');
            } else {
                $query->doesntHave('users');
            }
        }

        // Apply sorting
        $sortField = $filters['sort_field'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Find department by ID
     */
    public function findById(int $id): ?Departments
    {
        return Departments::with(['users'])->find($id);
    }

    /**
     * Create new department
     */
    public function create(array $data): Departments
    {
        return Departments::create($data);
    }

    /**
     * Update department
     */
    public function update(int $id, array $data): bool
    {
        $department = Departments::find($id);
        if (!$department) {
            return false;
        }

        return $department->update($data);
    }

    /**
     * Delete department
     */
    public function delete(int $id): bool
    {
        $department = Departments::find($id);
        if (!$department) {
            return false;
        }

        return $department->delete();
    }

    /**
     * Get department statistics
     */
    public function getDepartmentStats(): array
    {
        $totalDepartments = Departments::count();
        $activeDepartments = Departments::where('is_active', true)->count();
        $departmentsWithUsers = Departments::has('users')->count();
        $emptyDepartments = Departments::doesntHave('users')->count();

        return [
            'total_departments' => $totalDepartments,
            'active_departments' => $activeDepartments,
            'departments_with_users' => $departmentsWithUsers,
            'empty_departments' => $emptyDepartments,
        ];
    }

    /**
     * Search departments
     */
    public function searchDepartments(string $query, array $filters = []): LengthAwarePaginator
    {
        $searchQuery = Departments::with(['users'])
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('slug', 'like', '%' . $query . '%');
            });

        // Apply additional filters
        if (isset($filters['is_active'])) {
            $searchQuery->where('is_active', $filters['is_active']);
        }

        return $searchQuery->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get active departments
     */
    public function getActiveDepartments(): Collection
    {
        return Departments::with(['users'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get department by slug
     */
    public function getDepartmentBySlug(string $slug): ?Departments
    {
        return Departments::with(['users'])
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Get department with relations
     */
    public function getDepartmentWithRelations(int $id): ?Departments
    {
        return Departments::with(['users', 'userPermissions'])
            ->find($id);
    }

    /**
     * Get recent departments
     */
    public function getRecentDepartments(int $limit = 10): Collection
    {
        return Departments::with(['users'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get departments with most users
     */
    public function getDepartmentsWithMostUsers(int $limit = 10): Collection
    {
        return Departments::with(['users'])
            ->withCount('users')
            ->orderBy('users_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get departments by user count range
     */
    public function getDepartmentsByUserCountRange(int $minCount, int $maxCount): Collection
    {
        return Departments::with(['users'])
            ->withCount('users')
            ->whereBetween('users_count', [$minCount, $maxCount])
            ->orderBy('users_count', 'desc')
            ->get();
    }

    /**
     * Get empty departments (no users)
     */
    public function getEmptyDepartments(): Collection
    {
        return Departments::doesntHave('users')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get departments with users
     */
    public function getDepartmentsWithUsers(): Collection
    {
        return Departments::with(['users'])
            ->has('users')
            ->orderBy('name')
            ->get();
    }

    /**
     * Count departments
     */
    public function count(): int
    {
        return Departments::count();
    }

    /**
     * Get all departments for dropdown
     */
    public function getDepartmentsForDropdown(): Collection
    {
        return Departments::where('is_active', true)
            ->orderBy('name')
            ->get();
    }
}
