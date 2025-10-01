<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extras\ProductCategories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductCategoriesController extends Controller
{
    public function index()
    {
        $categories = ProductCategories::with('parent')
            ->orderBy('id', 'desc')
            ->paginate(20);
        return view('admin.product_categories.index', compact('categories'));
    }

    public function create()
    {
        $parents = ProductCategories::orderBy('id', 'desc')->get();
        $locales = ['tr','en','ru'];
        return view('admin.product_categories.create', compact('parents','locales'));
    }

    public function store(Request $request)
    {
        $locales = ['tr','en','ru'];
        $rules = [
            'parent_id' => ['nullable','integer','exists:product_categories,id'],
            'is_active' => ['sometimes','boolean'],
            'image'     => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ];
        foreach ($locales as $loc) {
            $rules["name.$loc"] = ['required','string','max:255'];
            $rules["description.$loc"] = ['nullable','string'];
        }

        $data = $request->validate($rules);

        $cat = new ProductCategories();
        $cat->parent_id = $data['parent_id'] ?? null;
        $cat->is_active = $request->boolean('is_active');
        $cat->setTranslations('name', $data['name']);
        $cat->setTranslations('description', $data['description'] ?? []);
        $cat->slug = Str::slug($data['name']['tr'] ?? ($data['name']['en'] ?? reset($data['name'])));

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('product-categories');
            if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $cat->image = 'product-categories/' . $filename;
        }

        $cat->save();

        return redirect()->route('admin.product-categories.index')->with('status', __('Saved'));
    }

    public function edit($id)
    {
        $category = ProductCategories::findOrFail($id);
        $parents = ProductCategories::where('id','!=',$id)->orderBy('id', 'desc')->get();
        $locales = ['tr','en','ru'];
        return view('admin.product_categories.edit', compact('category','parents','locales'));
    }

    public function update(Request $request, $id)
    {
        $cat = ProductCategories::findOrFail($id);
        $locales = ['tr','en','ru'];
        $rules = [
            'parent_id' => ['nullable','integer','exists:product_categories,id'],
            'is_active' => ['sometimes','boolean'],
            'image'     => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ];
        foreach ($locales as $loc) {
            $rules["name.$loc"] = ['required','string','max:255'];
            $rules["description.$loc"] = ['nullable','string'];
        }

        $data = $request->validate($rules);

        $cat->parent_id = $data['parent_id'] ?? null;
        $cat->is_active = $request->boolean('is_active');
        $cat->setTranslations('name', $data['name']);
        $cat->setTranslations('description', $data['description'] ?? []);
        $cat->slug = Str::slug($data['name']['tr'] ?? ($data['name']['en'] ?? reset($data['name'])));

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('product-categories');
            if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $cat->image = 'product-categories/' . $filename;
        }

        $cat->save();

        return redirect()->route('admin.product-categories.edit', $cat->id)->with('status', __('Updated'));
    }

    public function destroy($id)
    {
        $cat = ProductCategories::findOrFail($id);
        $cat->delete();
        return redirect()->route('admin.product-categories.index')->with('status', __('Deleted'));
    }
}


