<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use App\Helpers\ApiResponse;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService
    ) {
    }

    /**
     * GET /api/products
     */
    public function index(): JsonResponse
    {
        
		$products = Product::latest()->paginate(10);
		return ApiResponse::paginated(
			ProductResource::collection($products)->resource,
			'Products retrieved successfully.'
		);

    }

    /**
     * POST /api/products
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->productService->create(
			$request->validated()
		);

		return ApiResponse::success(
			new ProductResource($product),
			'Product created successfully.',
			201
		);
    }

    /**
     * GET /api/products/{id}
     */
    public function show(Product $product): JsonResponse
    {
        return ApiResponse::success(
			new ProductResource($product),
			'Product retrieved successfully.'
		);
    }

    /**
     * PUT /api/products/{id}
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ): JsonResponse {

        $product = $this->productService->update(
			$product,
			$request->validated()
		);

		return ApiResponse::success(
			new ProductResource($product),
			'Product updated successfully.'
		);
    }

    /**
     * DELETE /api/products/{id}
     */
    public function destroy(Product $product): JsonResponse
    {
        $this->productService->delete($product);

		return ApiResponse::success(
			null,
			'Product deleted successfully.'
		);
    }
}