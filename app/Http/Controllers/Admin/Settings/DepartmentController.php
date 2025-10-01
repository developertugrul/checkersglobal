<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Services\Settings\DepartmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function __construct(private readonly DepartmentService $departmentService)
    {
    }

    public function index(Request $request): View
    {
        return view('admin.settings.departments.index');
    }

    public function create(): View
    {
        return view('admin.settings.departments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('admin.settings.departments.index');
    }

    public function edit(int $department): View
    {
        return view('admin.settings.departments.edit');
    }

    public function update(Request $request, int $department): RedirectResponse
    {
        return redirect()->route('admin.settings.departments.edit', $department);
    }

    public function destroy(int $department): RedirectResponse
    {
        return redirect()->route('admin.settings.departments.index');
    }
}
