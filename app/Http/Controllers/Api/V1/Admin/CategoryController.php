<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Repositories\CategoryRepository;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly CategoryService $service,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Category::class);
        $categories = $this->categories->paginateForAdmin($request->only(['search', 'per_page']));

        return response()->json($categories->through(fn ($category) => CategoryResource::make($category)->resolve()));
    }

    public function store(UpsertCategoryRequest $request): JsonResponse
    {
        $this->authorize('create', Category::class);
        $category = $this->service->store($request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'Kategori berhasil dibuat.',
            'data' => new CategoryResource($category),
        ], 201);
    }

    public function show(Category $category): JsonResponse
    {
        $this->authorize('view', $category);

        return response()->json([
            'data' => new CategoryResource($category->loadCount(['posts', 'documents'])),
        ]);
    }

    public function update(UpsertCategoryRequest $request, Category $category): JsonResponse
    {
        $this->authorize('update', $category);
        $category = $this->service->update($category, $request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'Kategori berhasil diperbarui.',
            'data' => new CategoryResource($category->loadCount(['posts', 'documents'])),
        ]);
    }

    public function destroy(Request $request, Category $category): JsonResponse
    {
        $this->authorize('delete', $category);
        $this->service->destroy($category, $request->user(), $request);

        return response()->json(['message' => 'Kategori dipindahkan ke trash.']);
    }
}
