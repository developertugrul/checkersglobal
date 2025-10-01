<?php

namespace App\Livewire\Admin\Settings;

use App\Services\Settings\DepartmentService;
use Livewire\Component;
use Livewire\WithPagination;

class DepartmentList extends Component
{
    use WithPagination;

    public $search = '';
    public $isActive = '';
    public $hasUsers = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public $totalDepartments = 0;
    public $activeDepartments = 0;
    public $departmentsWithUsers = 0;
    public $emptyDepartments = 0;

    protected $queryString = [
        'search' => ['except' => ''],
        'isActive' => ['except' => ''],
        'hasUsers' => ['except' => ''],
    ];

    public function mount()
    {
        $this->loadStats();
    }

    public function loadStats()
    {
        $stats = app(DepartmentService::class)->getDepartmentStats();
        $this->totalDepartments = $stats['total_departments'];
        $this->activeDepartments = $stats['active_departments'];
        $this->departmentsWithUsers = $stats['departments_with_users'];
        $this->emptyDepartments = $stats['empty_departments'];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingIsActive()
    {
        $this->resetPage();
    }

    public function updatingHasUsers()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function deleteDepartment($id)
    {
        $departmentService = app(DepartmentService::class);
        $departmentService->deleteDepartment($id);

        $this->loadStats();
        session()->flash('message', __('departments.Department deleted successfully.'));
    }

    public function toggleDepartmentStatus($id)
    {
        $departmentService = app(DepartmentService::class);
        $departmentService->toggleDepartmentStatus($id);

        $this->loadStats();
        session()->flash('message', __('departments.Department status updated successfully.'));
    }

    public function render()
    {
        $departmentService = app(DepartmentService::class);

        $filters = [
            'is_active' => $this->isActive !== '' ? (bool) $this->isActive : null,
            'has_users' => $this->hasUsers !== '' ? (bool) $this->hasUsers : null,
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        $departments = $this->search
            ? $departmentService->searchDepartments($this->search, $filters)
            : $departmentService->getDepartments($filters);

        return view('livewire.admin.settings.department-list', [
            'departments' => $departments,
        ]);
    }
}
