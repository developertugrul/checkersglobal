<?php

namespace App\Livewire\Admin\Settings;

use App\Services\Settings\DepartmentService;
use Livewire\Component;

class DepartmentCreate extends Component
{
    public $name = '';
    public $slug = '';
    public $isActive = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:departments,slug',
        'isActive' => 'boolean',
    ];

    protected $messages = [
        'name.required' => 'Department name is required.',
        'slug.required' => 'Slug is required.',
        'slug.unique' => 'This slug is already in use.',
    ];

    public function saveDepartment()
    {
        $this->validate();

        $departmentService = app(DepartmentService::class);

        $data = [
            'name' => [
                'en' => $this->name,
                'tr' => $this->name,
            ],
            'slug' => strtolower(str_replace(' ', '-', $this->slug)),
            'is_active' => $this->isActive,
        ];

        $departmentService->createDepartment($data);

        session()->flash('message', __('departments.Department created successfully.'));

        return redirect()->route('admin.settings.departments.index');
    }

    public function resetForm()
    {
        $this->reset([
            'name', 'slug', 'isActive'
        ]);
    }

    public function render()
    {
        return view('livewire.admin.settings.department-create');
    }
}
