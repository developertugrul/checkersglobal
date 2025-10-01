<?php

namespace App\Services\Products;

use App\Models\Extras\ProductCategories;
use Illuminate\Support\Collection;

class ProductCategoryService
{
    /**
     * Get all active categories
     */
    public function getActiveCategories(): Collection
    {
        return ProductCategories::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get all categories
     */
    public function getAllCategories(): Collection
    {
        return ProductCategories::orderBy('name')->get();
    }

    /**
     * Get category by ID
     */
    public function getCategoryById(int $id): ?ProductCategories
    {
        return ProductCategories::find($id);
    }

    /**
     * Get categories by parent
     */
    public function getCategoriesByParent(int $parentId): Collection
    {
        return ProductCategories::where('parent_id', $parentId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get root categories (no parent)
     */
    public function getRootCategories(): Collection
    {
        return ProductCategories::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }
}
