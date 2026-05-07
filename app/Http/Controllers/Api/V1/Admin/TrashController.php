<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\TrashService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    public function __construct(private readonly TrashService $trash)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Post::class);

        return response()->json([
            'data' => $this->trash->index(),
        ]);
    }

    public function restore(Request $request, string $type, int $id): JsonResponse
    {
        $this->authorize('update', Post::class);
        $this->trash->restore($type, $id, $request->user(), $request);

        return response()->json(['message' => 'Item berhasil direstore.']);
    }

    public function destroy(Request $request, string $type, int $id): JsonResponse
    {
        $this->authorize('forceDelete', Post::class);
        $this->trash->forceDelete($type, $id, $request->user(), $request);

        return response()->json(['message' => 'Item dihapus permanen.']);
    }
}
