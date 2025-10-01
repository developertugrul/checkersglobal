<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Settings\Departments;
use App\Services\Settings\DepartmentService;
use Livewire\Component;

class DepartmentEdit extends Component
{
    public $departmentId;
    public $department;

    public $name = '';
    public $slug = '';
    public $isActive = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255', // Unique rule added in update method
        'isActive' => 'boolean',
    ];

    protected $messages = [
        'name.required' => 'Department name is required.',
        'slug.required' => 'Slug is required.',
        'slug.unique' => 'This slug is already in use.',
    ];

    public function mount($id)
    {
        $this->departmentId = $id;
        $this->loadDepartment();
    }

    public function loadDepartment()
    {
        $departmentService = app(DepartmentService::class);
        $this->department = $departmentService->getDepartmentById($this->departmentId);

        if (!$this->department) {
            return;
        }

        $this->name = $this->department->name['en'] ?? $this->department->name;
        $this->slug = $this->department->slug;
        $this->isActive = $this->department->is_active;
    }

    public function updateDepartment()
    {
        $this->validate();

        // Add unique validation for slug excluding current department
        $this->validate([
            'slug' => 'unique:departments,slug,' . $this->departmentId,
        ], [
            'slug.unique' => 'This slug is already in use.',
        ]);

        $departmentService = app(DepartmentService::class);

        $data = [
            'name' => [
                'en' => $this->name,
                'tr' => $this->name,
            ],
            'slug' => strtolower(str_replace(' ', '-', $this->slug)),
            'is_active' => $this->isActive,
        ];

        $departmentService->updateDepartment($this->departmentId, $data);

        session()->flash('message', __('departments.Department updated successfully.'));

        return redirect()->route('admin.settings.departments.index');
    }

    public function render()
    {
        return view('livewire.admin.settings.department-edit');
    }
}
