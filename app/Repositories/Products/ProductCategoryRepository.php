<?php

namespace App\Repositories\Products;

use App\Models\Extras\ProductCategories;
use App\Repositories\BaseRepository;

class ProductCategoryRepository extends BaseRepository
{

    protected function model(): string
    {
        return ProductCategories::class;
    }

    /**
     * Get active categories with their products
     */
    public function getActiveCategoriesWithProducts()
    {
        return $this->query()
            ->where('is_active', true)
            ->with(['products' => function($query) {
                $query->where('is_active', true);
            }])
            ->get();
    }
}
