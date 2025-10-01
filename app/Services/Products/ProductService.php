<?php

namespace App\Services\Products;

use App\Models\Extras\Products;
use App\Models\Extras\ProductCategories;
use App\Repositories\Products\ProductRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductService
{
    public function __construct(
        private ProductRepository $productRepository
    ) {}

    /**
     * Get all products with filters
     */
    public function getProducts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->getProducts($filters, $perPage);
    }

    /**
     * Get product by ID
     */
    public function getProductById(int $id): ?Products
    {
        return $this->productRepository->findById($id);
    }

    /**
     * Create a new product
     */
    public function createProduct(array $data): Products
    {
        return $this->productRepository->create($data);
    }

    /**
     * Update product
     */
    public function updateProduct(int $id, array $data): bool
    {
        return $this->productRepository->update($id, $data);
    }

    /**
     * Delete product
     */
    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }

    /**
     * Toggle product status
     */
    public function toggleProductStatus(int $id): bool
    {
        $product = $this->productRepository->findById($id);
        if (!$product) {
            return false;
        }

        $product->is_active = !$product->is_active;
        return $product->save();
    }

    /**
     * Toggle product featured status
     */
    public function toggleProductFeatured(int $id): bool
    {
        $product = $this->productRepository->findById($id);
        if (!$product) {
            return false;
        }

        $product->is_featured = !$product->is_featured;
        return $product->save();
    }

    /**
     * Get product statistics
     */
    public function getProductStats(): array
    {
        return $this->productRepository->getProductStats();
    }

    /**
     * Search products
     */
    public function searchProducts(string $query, array $filters = []): LengthAwarePaginator
    {
        return $this->productRepository->searchProducts($query, $filters);
    }

    /**
     * Get active products
     */
    public function getActiveProducts(): Collection
    {
        return $this->productRepository->getActiveProducts();
    }

    /**
     * Get featured products
     */
    public function getFeaturedProducts(): Collection
    {
        return $this->productRepository->getFeaturedProducts();
    }

    /**
     * Get products by category
     */
    public function getProductsByCategory(int $categoryId): Collection
    {
        return $this->productRepository->getProductsByCategory($categoryId);
    }

    /**
     * Get products by parent
     */
    public function getProductsByParent(int $parentId): Collection
    {
        return $this->productRepository->getProductsByParent($parentId);
    }

    /**
     * Get products with discount
     */
    public function getProductsWithDiscount(): Collection
    {
        return $this->productRepository->getProductsWithDiscount();
    }

    /**
     * Get products by price range
     */
    public function getProductsByPriceRange(float $minPrice, float $maxPrice): Collection
    {
        return $this->productRepository->getProductsByPriceRange($minPrice, $maxPrice);
    }

    /**
     * Get recent products
     */
    public function getRecentProducts(int $limit = 10): Collection
    {
        return $this->productRepository->getRecentProducts($limit);
    }

    /**
     * Get product with relations
     */
    public function getProductWithRelations(int $id): ?Products
    {
        return $this->productRepository->getProductWithRelations($id);
    }

    /**
     * Get products by creator
     */
    public function getProductsByCreator(int $userId): Collection
    {
        return $this->productRepository->getProductsByCreator($userId);
    }

    /**
     * Get products by updater
     */
    public function getProductsByUpdater(int $userId): Collection
    {
        return $this->productRepository->getProductsByUpdater($userId);
    }

    /**
     * Get products with low stock (if applicable)
     */
    public function getProductsWithLowStock(int $threshold = 10): Collection
    {
        return $this->productRepository->getProductsWithLowStock($threshold);
    }

    /**
     * Get products by slug
     */
    public function getProductBySlug(string $slug): ?Products
    {
        return $this->productRepository->getProductBySlug($slug);
    }

    /**
     * Get products with highest sales
     */
    public function getProductsWithHighestSales(int $limit = 10): Collection
    {
        return $this->productRepository->getProductsWithHighestSales($limit);
    }

    /**
     * Home page dependencies: Active categories with their active products
     */
    public function getCategoriesWithProducts()
    {
        return ProductCategories::with([
            'products' => static function ($query) {
                $query->where('is_active', true)
                    ->orderBy('created_at', 'desc');
            }
        ])->where('is_active', true)
          ->orderBy('name')
          ->get();
    }

    /**
     * Home page dependencies: All active products
     */
    public function getAllActiveProducts()
    {
        return $this->productRepository->getActiveProducts();
    }
}
