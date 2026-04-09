<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\CategoryRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use App\Traits\ApiResponse;

class CategoryController extends Controller
{
    use ApiResponse;

    protected CategoryService $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $categories = $this->service->getPaginated(20);

        return $this->successResponse(CategoryResource::collection($categories));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request): JsonResponse
    {
        $category = $this->service->create($request->validated());

        return $this->successResponse(
            new CategoryResource($category),
            'Categoría creada correctamente',
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): JsonResponse
    {
        return $this->successResponse(new CategoryResource($category));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        $this->service->update($category->id, $request->validated());
        $category->refresh();

        return $this->successResponse(new CategoryResource($category), 'Categoría actualizada correctamente');
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Category $category): JsonResponse
    {
        $this->service->delete($category->id);

        return $this->successResponse(null, 'Categoría eliminada correctamente');
    }

    /**
     * List all categories without pagination.
     */
    public function listAll(): JsonResponse
    {
        $categories = $this->service->getAll();
        return $this->successResponse(CategoryResource::collection($categories));
    }
}
