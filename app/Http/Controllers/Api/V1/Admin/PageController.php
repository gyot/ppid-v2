<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertPageRequest;
use App\Http\Resources\PageResource;
use App\Models\Page;
use App\Repositories\PageRepository;
use App\Services\PageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(
        private readonly PageRepository $pages,
        private readonly PageService $service,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Page::class);
        $pages = $this->pages->paginateForAdmin($request->only(['search', 'status', 'per_page']));

        return response()->json($pages->through(fn ($page) => PageResource::make($page)->resolve()));
    }

    public function store(UpsertPageRequest $request): JsonResponse
    {
        $this->authorize('create', Page::class);
        $page = $this->service->store($request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'Halaman berhasil dibuat.',
            'data' => new PageResource($page),
        ], 201);
    }

    public function show(Page $page): JsonResponse
    {
        $this->authorize('view', $page);

        return response()->json([
            'data' => new PageResource($page->load(['author', 'seoMeta.ogImage'])),
        ]);
    }

    public function update(UpsertPageRequest $request, Page $page): JsonResponse
    {
        $this->authorize('update', $page);
        $page = $this->service->update($page, $request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'Halaman berhasil diperbarui.',
            'data' => new PageResource($page),
        ]);
    }

    public function destroy(Request $request, Page $page): JsonResponse
    {
        $this->authorize('delete', $page);
        $this->service->destroy($page, $request->user(), $request);

        return response()->json(['message' => 'Halaman dipindahkan ke trash.']);
    }
}
