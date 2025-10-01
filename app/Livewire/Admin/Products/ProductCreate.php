<?php

namespace App\Livewire\Admin\Products;

use App\Services\Products\ProductService;
use App\Services\Products\ProductCategoryService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProductCreate extends Component
{
    public $categoryId = '';
    public $parentId = '';
    public $name = '';
    public $description = '';
    public $slug = '';
    public $image = '';
    public $price = '';
    public $discount = '';
    public $isActive = true;
    public $isFeatured = false;

    public $categories = [];
    public $parentProducts = [];

    protected $rules = [
        'categoryId' => 'required|exists:product_categories,id',
        'parentId' => 'nullable|exists:products,id',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'slug' => 'required|string|max:255|unique:products,slug',
        'image' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'discount' => 'nullable|numeric|min:0|max:100',
        'isActive' => 'boolean',
        'isFeatured' => 'boolean',
    ];

    protected $messages = [
        'categoryId.required' => 'Category is required.',
        'categoryId.exists' => 'The selected category does not exist.',
        'parentId.exists' => 'The selected parent product does not exist.',
        'name.required' => 'Product name is required.',
        'slug.required' => 'Slug is required.',
        'slug.unique' => 'This slug is already in use.',
        'price.required' => 'Price is required.',
        'price.numeric' => 'Price must be a number.',
        'price.min' => 'Price cannot be negative.',
        'discount.numeric' => 'Discount must be a number.',
        'discount.min' => 'Discount cannot be negative.',
        'discount.max' => 'Discount cannot exceed 100%.',
    ];

    public function mount()
    {
        $this->loadRelatedData();
    }

    public function loadRelatedData()
    {
        $productCategoryService = app(ProductCategoryService::class);
        $productService = app(ProductService::class);

        $this->categories = $productCategoryService->getActiveCategories();
        $this->parentProducts = $productService->getActiveProducts();
    }

    public function saveProduct()
    {
        $this->validate();

        $productService = app(ProductService::class);

        $data = [
            'category_id' => $this->categoryId,
            'parent_id' => $this->parentId ?: null,
            'name' => $this->name,
            'description' => $this->description ?: null,
            'slug' => $this->slug,
            'image' => $this->image ?: null,
            'price' => $this->price,
            'discount' => $this->discount ?: 0,
            'is_active' => $this->isActive,
            'is_featured' => $this->isFeatured,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ];

        $productService->createProduct($data);

        session()->flash('message', __('products.Product created successfully.'));

        return redirect()->route('admin.products.index');
    }

    public function resetForm()
    {
        $this->reset([
            'categoryId', 'parentId', 'name', 'description', 'slug',
            'image', 'price', 'discount', 'isActive', 'isFeatured'
        ]);
    }

    public function render()
    {
        return view('livewire.admin.products.product-create');
    }
}
