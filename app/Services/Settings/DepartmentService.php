<?php

namespace App\Services\Settings;

use App\Models\Settings\Departments;
use App\Repositories\Settings\DepartmentRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class DepartmentService
{
    public function __construct(
        private DepartmentRepository $departmentRepository
    ) {}

    /**
     * Get all departments with filters
     */
    public function getDepartments(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->departmentRepository->getDepartments($filters, $perPage);
    }

    /**
     * Get department by ID
     */
    public function getDepartmentById(int $id): ?Departments
    {
        return $this->departmentRepository->findById($id);
    }

    /**
     * Create a new department
     */
    public function createDepartment(array $data): Departments
    {
        return $this->departmentRepository->create($data);
    }

    /**
     * Update department
     */
    public function updateDepartment(int $id, array $data): bool
    {
        return $this->departmentRepository->update($id, $data);
    }

    /**
     * Delete department
     */
    public function deleteDepartment(int $id): bool
    {
        return $this->departmentRepository->delete($id);
    }

    /**
     * Toggle department status
     */
    public function toggleDepartmentStatus(int $id): bool
    {
        $department = $this->departmentRepository->findById($id);
        if (!$department) {
            return false;
        }

        $department->is_active = !$department->is_active;
        return $department->save();
    }

    /**
     * Get department statistics
     */
    public function getDepartmentStats(): array
    {
        return $this->departmentRepository->getDepartmentStats();
    }

    /**
     * Search departments
     */
    public function searchDepartments(string $query, array $filters = []): LengthAwarePaginator
    {
        return $this->departmentRepository->searchDepartments($query, $filters);
    }

    /**
     * Get active departments
     */
    public function getActiveDepartments(): Collection
    {
        return $this->departmentRepository->getActiveDepartments();
    }

    /**
     * Get department by slug
     */
    public function getDepartmentBySlug(string $slug): ?Departments
    {
        return $this->departmentRepository->getDepartmentBySlug($slug);
    }

    /**
     * Get departments with relations
     */
    public function getDepartmentWithRelations(int $id): ?Departments
    {
        return $this->departmentRepository->getDepartmentWithRelations($id);
    }

    /**
     * Get recent departments
     */
    public function getRecentDepartments(int $limit = 10): Collection
    {
        return $this->departmentRepository->getRecentDepartments($limit);
    }

    /**
     * Get departments with most users
     */
    public function getDepartmentsWithMostUsers(int $limit = 10): Collection
    {
        return $this->departmentRepository->getDepartmentsWithMostUsers($limit);
    }

    /**
     * Get departments by user count range
     */
    public function getDepartmentsByUserCountRange(int $minCount, int $maxCount): Collection
    {
        return $this->departmentRepository->getDepartmentsByUserCountRange($minCount, $maxCount);
    }

    /**
     * Get empty departments (no users)
     */
    public function getEmptyDepartments(): Collection
    {
        return $this->departmentRepository->getEmptyDepartments();
    }

    /**
     * Get departments with users
     */
    public function getDepartmentsWithUsers(): Collection
    {
        return $this->departmentRepository->getDepartmentsWithUsers();
    }

    /**
     * Count departments
     */
    public function count(): int
    {
        return $this->departmentRepository->count();
    }

    /**
     * Get all departments for dropdown
     */
    public function getDepartmentsForDropdown(): Collection
    {
        return $this->departmentRepository->getDepartmentsForDropdown();
    }
}
