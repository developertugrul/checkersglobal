<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicles\VehicleTypeCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class VehicleTypeCategoriesController extends Controller
{
    public function index(): View
    {
        $categories = VehicleTypeCategory::withCount(['vehicleTypes'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20);
        return view('admin.vehicle_type_categories.index', compact('categories'));
    }

    public function create(): View
    {
        $locales = ['tr','en','ru'];
        $parents = VehicleTypeCategory::orderBy('name')->get();
        return view('admin.vehicle_type_categories.create', compact('locales','parents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $locales = ['tr','en','ru'];
        $rules = [
            'parent_id' => ['nullable','integer','exists:vehicle_type_categories,id'],
            'sort_order' => ['nullable','integer','min:0'],
            'is_active' => ['sometimes','boolean'],
        ];
        foreach ($locales as $loc) { $rules["name.$loc"] = ['required','string','max:255']; }
        $data = $request->validate($rules);

        $cat = new VehicleTypeCategory();
        $cat->parent_id = $data['parent_id'] ?? null;
        $cat->sort_order = (int)($data['sort_order'] ?? 0);
        $cat->is_active = $request->boolean('is_active');
        $cat->setTranslations('name', $data['name']);
        $cat->slug = Str::slug($data['name']['tr'] ?? ($data['name']['en'] ?? reset($data['name'])));
        $cat->save();

        return redirect()->route('admin.vehicle-type-categories.index')->with('status', __('Saved'));
    }

    public function edit(int $id): View
    {
        $category = VehicleTypeCategory::findOrFail($id);
        $locales = ['tr','en','ru'];
        $parents = VehicleTypeCategory::where('id','!=',$id)->orderBy('name')->get();
        return view('admin.vehicle_type_categories.edit', compact('category','locales','parents'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $category = VehicleTypeCategory::findOrFail($id);
        $locales = ['tr','en','ru'];
        $rules = [
            'parent_id' => ['nullable','integer','exists:vehicle_type_categories,id'],
            'sort_order' => ['nullable','integer','min:0'],
            'is_active' => ['sometimes','boolean'],
        ];
        foreach ($locales as $loc) { $rules["name.$loc"] = ['required','string','max:255']; }
        $data = $request->validate($rules);

        $category->parent_id = $data['parent_id'] ?? null;
        $category->sort_order = (int)($data['sort_order'] ?? 0);
        $category->is_active = $request->boolean('is_active');
        $category->setTranslations('name', $data['name']);
        $category->slug = Str::slug($data['name']['tr'] ?? ($data['name']['en'] ?? reset($data['name'])));
        $category->save();

        return redirect()->route('admin.vehicle-type-categories.edit', $category->id)->with('status', __('Updated'));
    }

    public function destroy(int $id): RedirectResponse
    {
        $category = VehicleTypeCategory::findOrFail($id);
        $category->delete();
        return redirect()->route('admin.vehicle-type-categories.index')->with('status', __('Deleted'));
    }
}


