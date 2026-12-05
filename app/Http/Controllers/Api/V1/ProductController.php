<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $products = $this->productService->getPaginatedProducts();

        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request): ProductResource
    {
        Gate::authorize('create', Product::class);
        $product = $this->productService->createProduct($request->validated());

        return new ProductResource($product);
    }

    public function show(Product $product): ProductResource
    {
        Gate::authorize('view', $product);
        $product->load(['category', 'brand']);

        return new ProductResource($product);
    }

    public function update(StoreProductRequest $request, Product $product): ProductResource
    {
        Gate::authorize('update', $product);
        $updated = $this->productService->updateProduct($product, $request->validated());

        return new ProductResource($updated);
    }

    public function destroy(Product $product): JsonResponse
    {
        Gate::authorize('delete', $product);
        $this->productService->deleteProduct($product);

        return response()->json(['message' => 'Товар успішно видалено'], 200);
    }
}
