<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    public function getPaginatedProducts(int $perPage = 15): LengthAwarePaginator
    {
        return Product::query()
            ->with(['category', 'brand'])
            ->where('is_active', true)
            ->latest()
            ->paginate($perPage);
    }

    public function createProduct(array $data): Product
    {
        $product = Product::create($data);

        return $product->load(['category', 'brand']);
    }

    public function updateProduct(Product $product, array $data): Product
    {
        $product->update($data);

        return $product->fresh(['category', 'brand']);
    }

    public function deleteProduct(Product $product): bool
    {
        return (bool) $product->delete();
    }

    public function calculateDiscountedPrice(Product $product, float $discountPercent): float
    {
        return round($product->price * (1 - $discountPercent / 100), 2);
    }
}
