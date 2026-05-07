<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertMenuRequest;
use App\Http\Resources\MenuResource;
use App\Models\Menu;
use App\Repositories\MenuRepository;
use App\Services\MenuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __construct(
        private readonly MenuRepository $menus,
        private readonly MenuService $service,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Menu::class);
        $menus = $this->menus->paginateForAdmin($request->only(['location', 'per_page']));

        return response()->json($menus->through(fn ($menu) => MenuResource::make($menu)->resolve()));
    }

    public function store(UpsertMenuRequest $request): JsonResponse
    {
        $this->authorize('create', Menu::class);
        $menu = $this->service->store($request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'Menu berhasil dibuat.',
            'data' => new MenuResource($menu),
        ], 201);
    }

    public function show(Menu $menu): JsonResponse
    {
        $this->authorize('view', $menu);

        return response()->json([
            'data' => new MenuResource($menu->load(['page', 'children', 'parent'])),
        ]);
    }

    public function update(UpsertMenuRequest $request, Menu $menu): JsonResponse
    {
        $this->authorize('update', $menu);
        $menu = $this->service->update($menu, $request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'Menu berhasil diperbarui.',
            'data' => new MenuResource($menu),
        ]);
    }

    public function destroy(Request $request, Menu $menu): JsonResponse
    {
        $this->authorize('delete', $menu);
        $this->service->destroy($menu, $request->user(), $request);

        return response()->json(['message' => 'Menu dipindahkan ke trash.']);
    }
}
