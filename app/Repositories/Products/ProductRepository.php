<?php

namespace App\Repositories\Products;

use App\Models\Extras\Products;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductRepository
{
    /**
     * Get all products with filters
     */
    public function getProducts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Products::with(['category', 'parent', 'children', 'createdBy', 'updatedBy']);

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['is_featured'])) {
            $query->where('is_featured', $filters['is_featured']);
        }

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['parent_id'])) {
            $query->where('parent_id', $filters['parent_id']);
        }

        if (isset($filters['created_by'])) {
            $query->where('created_by', $filters['created_by']);
        }

        if (isset($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }

        if (isset($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }

        if (isset($filters['has_discount'])) {
            $query->where('discount', '>', 0);
        }

        // Apply sorting
        $sortField = $filters['sort_field'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Find product by ID
     */
    public function findById(int $id): ?Products
    {
        return Products::with(['category', 'parent', 'children', 'createdBy', 'updatedBy'])->find($id);
    }

    /**
     * Create new product
     */
    public function create(array $data): Products
    {
        return Products::create($data);
    }

    /**
     * Update product
     */
    public function update(int $id, array $data): bool
    {
        $product = Products::find($id);
        if (!$product) {
            return false;
        }

        return $product->update($data);
    }

    /**
     * Delete product
     */
    public function delete(int $id): bool
    {
        $product = Products::find($id);
        if (!$product) {
            return false;
        }

        return $product->delete();
    }

    /**
     * Get product statistics
     */
    public function getProductStats(): array
    {
        $totalProducts = Products::count();
        $activeProducts = Products::where('is_active', true)->count();
        $featuredProducts = Products::where('is_featured', true)->count();
        $productsWithDiscount = Products::where('discount', '>', 0)->count();
        $totalCategories = \App\Models\Extras\ProductCategories::count();

        return [
            'total_products' => $totalProducts,
            'active_products' => $activeProducts,
            'featured_products' => $featuredProducts,
            'products_with_discount' => $productsWithDiscount,
            'total_categories' => $totalCategories,
        ];
    }

    /**
     * Search products
     */
    public function searchProducts(string $query, array $filters = []): LengthAwarePaginator
    {
        $searchQuery = Products::with(['category', 'parent'])
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%')
                  ->orWhere('slug', 'like', '%' . $query . '%');
            });

        // Apply additional filters
        if (isset($filters['is_active'])) {
            $searchQuery->where('is_active', $filters['is_active']);
        }

        if (isset($filters['category_id'])) {
            $searchQuery->where('category_id', $filters['category_id']);
        }

        return $searchQuery->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get active products
     */
    public function getActiveProducts()
    {
        return Products::with(['category', 'parent'])
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get featured products
     */
    public function getFeaturedProducts(): Collection
    {
        return Products::with(['category', 'parent'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get products by category
     */
    public function getProductsByCategory(int $categoryId): Collection
    {
        return Products::with(['parent', 'children'])
            ->where('category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get products by parent
     */
    public function getProductsByParent(int $parentId): Collection
    {
        return Products::with(['category', 'children'])
            ->where('parent_id', $parentId)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get products with discount
     */
    public function getProductsWithDiscount(): Collection
    {
        return Products::with(['category', 'parent'])
            ->where('is_active', true)
            ->where('discount', '>', 0)
            ->orderBy('discount', 'desc')
            ->get();
    }

    /**
     * Get products by price range
     */
    public function getProductsByPriceRange(float $minPrice, float $maxPrice): Collection
    {
        return Products::with(['category', 'parent'])
            ->where('is_active', true)
            ->whereBetween('price', [$minPrice, $maxPrice])
            ->orderBy('price', 'asc')
            ->get();
    }

    /**
     * Get recent products
     */
    public function getRecentProducts(int $limit = 10): Collection
    {
        return Products::with(['category', 'parent'])
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get product with relations
     */
    public function getProductWithRelations(int $id): ?Products
    {
        return Products::with(['category', 'parent', 'children', 'createdBy', 'updatedBy', 'orderedProducts'])
            ->find($id);
    }

    /**
     * Get products by creator
     */
    public function getProductsByCreator(int $userId): Collection
    {
        return Products::with(['category', 'parent'])
            ->where('created_by', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get products by updater
     */
    public function getProductsByUpdater(int $userId): Collection
    {
        return Products::with(['category', 'parent'])
            ->where('updated_by', $userId)
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    /**
     * Get products with low stock (if applicable)
     */
    public function getProductsWithLowStock(int $threshold = 10): Collection
    {
        // This would need a stock field in the products table
        // For now, returning empty collection
        return collect();
    }

    /**
     * Get product by slug
     */
    public function getProductBySlug(string $slug): ?Products
    {
        return Products::with(['category', 'parent'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get products with highest sales
     */
    public function getProductsWithHighestSales(int $limit = 10): Collection
    {
        return Products::with(['category', 'parent'])
            ->withCount('orderedProducts')
            ->where('is_active', true)
            ->orderBy('ordered_products_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Count products
     */
    public function count(): int
    {
        return Products::count();
    }

    /**
     * Get products by price
     */
    public function getProductsByPrice(float $price): Collection
    {
        return Products::with(['category', 'parent'])
            ->where('price', $price)
            ->where('is_active', true)
            ->get();
    }

    /**
     * Get products by discount percentage
     */
    public function getProductsByDiscountPercentage(float $percentage): Collection
    {
        return Products::with(['category', 'parent'])
            ->where('discount', $percentage)
            ->where('is_active', true)
            ->get();
    }
}
