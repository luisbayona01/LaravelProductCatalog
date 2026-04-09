<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use App\Traits\ApiResponse;

class ProductController extends Controller
{
    use ApiResponse;

    protected ProductService $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $products = $this->service->getPaginated(20, ['category', 'user', 'productImages']);
        return $this->successResponse(ProductResource::collection($products));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request): JsonResponse
    {
        $product = $this->service->createProduct($request->validated());

        return $this->successResponse(
            new ProductResource($product),
            'Producto creado correctamente',
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): JsonResponse
    {
        return $this->successResponse(new ProductResource($product->load(['category', 'user', 'productImages'])));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product): JsonResponse
    {
        $product = $this->service->updateProduct($product->id, $request->validated());

        return $this->successResponse(new ProductResource($product), 'Producto actualizado correctamente');
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Product $product): JsonResponse
    {
        $this->service->delete($product->id);

        return $this->successResponse(null, 'Producto eliminado correctamente', Response::HTTP_OK);
    }
}
