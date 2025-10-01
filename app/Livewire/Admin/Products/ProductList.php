<?php

namespace App\Livewire\Admin\Products;

use App\Services\Products\ProductService;
use Livewire\Component;
use Livewire\WithPagination;

class ProductList extends Component
{
    use WithPagination;

    public $search = '';
    public $isActive = '';
    public $isFeatured = '';
    public $categoryId = '';
    public $hasDiscount = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public $totalProducts = 0;
    public $activeProducts = 0;
    public $featuredProducts = 0;
    public $productsWithDiscount = 0;
    public $totalCategories = 0;

    protected $queryString = [
        'search' => ['except' => ''],
        'isActive' => ['except' => ''],
        'isFeatured' => ['except' => ''],
        'categoryId' => ['except' => ''],
        'hasDiscount' => ['except' => ''],
    ];

    public function mount()
    {
        $this->loadStats();
    }

    public function loadStats()
    {
        $stats = app(ProductService::class)->getProductStats();
        $this->totalProducts = $stats['total_products'];
        $this->activeProducts = $stats['active_products'];
        $this->featuredProducts = $stats['featured_products'];
        $this->productsWithDiscount = $stats['products_with_discount'];
        $this->totalCategories = $stats['total_categories'];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingIsActive()
    {
        $this->resetPage();
    }

    public function updatingIsFeatured()
    {
        $this->resetPage();
    }

    public function updatingCategoryId()
    {
        $this->resetPage();
    }

    public function updatingHasDiscount()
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

    public function deleteProduct($id)
    {
        $productService = app(ProductService::class);
        $productService->deleteProduct($id);

        $this->loadStats();
        session()->flash('message', __('products.Product deleted successfully.'));
    }

    public function toggleProductStatus($id)
    {
        $productService = app(ProductService::class);
        $productService->toggleProductStatus($id);

        $this->loadStats();
        session()->flash('message', __('products.Product status updated successfully.'));
    }

    public function toggleProductFeatured($id)
    {
        $productService = app(ProductService::class);
        $productService->toggleProductFeatured($id);

        $this->loadStats();
        session()->flash('message', __('products.Product featured status updated successfully.'));
    }

    public function render()
    {
        $productService = app(ProductService::class);

        $filters = [
            'is_active' => $this->isActive !== '' ? (bool) $this->isActive : null,
            'is_featured' => $this->isFeatured !== '' ? (bool) $this->isFeatured : null,
            'category_id' => $this->categoryId ?: null,
            'has_discount' => $this->hasDiscount !== '' ? (bool) $this->hasDiscount : null,
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        $products = $this->search
            ? $productService->searchProducts($this->search, $filters)
            : $productService->getProducts($filters);

        return view('livewire.admin.products.product-list', [
            'products' => $products,
        ]);
    }
}
