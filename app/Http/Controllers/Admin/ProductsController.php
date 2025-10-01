<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extras\Products;
use App\Models\Extras\ProductCategories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Products::with('category')->orderByDesc('created_at')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = ProductCategories::orderBy('name')->get();
        $locales = ['tr','en','ru'];
        return view('admin.products.create', compact('categories','locales'));
    }

    public function store(Request $request)
    {
        $locales = ['tr','en','ru'];
        $rules = [
            'category_id' => ['nullable','integer'],
            'price'       => ['required','numeric','min:0'],
            'discount'    => ['nullable','numeric','min:0'],
            'is_active'   => ['sometimes','boolean'],
            'is_featured' => ['sometimes','boolean'],
            'image'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ];
        foreach ($locales as $loc) {
            $rules["name.$loc"] = ['required','string','max:255'];
            $rules["description.$loc"] = ['nullable','string'];
        }

        $data = $request->validate($rules);

        $product = new Products();
        $product->category_id = $data['category_id'] ?? null;
        $product->price = $data['price'];
        $product->discount = $data['discount'] ?? 0;
        $product->is_active = $request->boolean('is_active');
        $product->is_featured = $request->boolean('is_featured');
        $product->slug = Str::slug($data['name']['en'] ?? $data['name']['tr']);
        $product->setTranslations('name', $data['name']);
        $product->setTranslations('description', $data['description'] ?? []);

        // Handle image upload to public/products
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('products');
            if (!is_dir($dir)) {
                if (!mkdir($dir, 0775, true) && !is_dir($dir)) {
                    throw new \RuntimeException(sprintf('Directory "%s" was not created', $dir));
                }
            }
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $product->image = 'products/' . $filename;
        }

        $product->save();

        return redirect()->route('admin.products.index')->with('status', __('Product created'));
    }

    public function edit($id)
    {
        $product = Products::findOrFail($id);
        $categories = ProductCategories::orderBy('name')->get();
        $locales = ['tr','en','ru'];
        return view('admin.products.edit', compact('product','categories','locales'));
    }

    public function update(Request $request, $id)
    {
        $product = Products::findOrFail($id);
        $locales = ['tr','en','ru'];
        $rules = [
            'category_id' => ['nullable','integer'],
            'price'       => ['required','numeric','min:0'],
            'discount'    => ['nullable','numeric','min:0'],
            'is_active'   => ['sometimes','boolean'],
            'is_featured' => ['sometimes','boolean'],
            'image'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ];
        foreach ($locales as $loc) {
            $rules["name.$loc"] = ['required','string','max:255'];
            $rules["description.$loc"] = ['nullable','string'];
        }

        $data = $request->validate($rules);

        $product->category_id = $data['category_id'] ?? null;
        $product->price = $data['price'];
        $product->discount = $data['discount'] ?? 0;
        $product->is_active = $request->boolean('is_active');
        $product->is_featured = $request->boolean('is_featured');
        $product->slug = Str::slug($data['name']['en'] ?? $data['name']['tr']);
        $product->setTranslations('name', $data['name']);
        $product->setTranslations('description', $data['description'] ?? []);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('products');
            if (!is_dir($dir)) {
                if (!mkdir($dir, 0775, true) && !is_dir($dir)) {
                    throw new \RuntimeException(sprintf('Directory "%s" was not created', $dir));
                }
            }
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $product->image = 'products/' . $filename;
        }

        $product->save();

        return redirect()->route('admin.products.index')->with('status', __('Product updated'));
    }

    public function destroy($id): \Illuminate\Http\RedirectResponse
    {
        $product = Products::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.products.index')->with('status', __('Product deleted'));
    }
}


