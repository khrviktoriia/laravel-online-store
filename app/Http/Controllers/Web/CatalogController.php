<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Contracts\View\View;

class CatalogController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    public function index(): View
    {
        $products = $this->productService->getPaginatedProducts(12);

        return view('welcome', compact('products'));
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'brand']);

        return view('welcome', compact('product'));
    }
}
