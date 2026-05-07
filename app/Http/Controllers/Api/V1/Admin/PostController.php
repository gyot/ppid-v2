<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertPostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Repositories\PostRepository;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(
        private readonly PostRepository $posts,
        private readonly PostService $service,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Post::class);

        $posts = $this->posts->paginateForAdmin($request->only(['search', 'status', 'category_id', 'per_page']));

        return response()->json($posts->through(fn ($post) => PostResource::make($post)->resolve()));
    }

    public function store(UpsertPostRequest $request): JsonResponse
    {
        $this->authorize('create', Post::class);

        $post = $this->service->store($request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'Postingan berhasil dibuat.',
            'data' => new PostResource($post),
        ], 201);
    }

    public function show(Post $post): JsonResponse
    {
        $this->authorize('view', $post);

        return response()->json([
            'data' => new PostResource($post->load(['author', 'category', 'featuredImage', 'seoMeta.ogImage'])),
        ]);
    }

    public function update(UpsertPostRequest $request, Post $post): JsonResponse
    {
        $this->authorize('update', $post);

        $post = $this->service->update($post, $request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'Postingan berhasil diperbarui.',
            'data' => new PostResource($post),
        ]);
    }

    public function destroy(Request $request, Post $post): JsonResponse
    {
        $this->authorize('delete', $post);
        $this->service->destroy($post, $request->user(), $request);

        return response()->json(['message' => 'Postingan dipindahkan ke trash.']);
    }

    public function autosave(Request $request, Post $post): JsonResponse
    {
        $this->authorize('update', $post);
        $post = $this->service->autosave($post, $request->all(), $request->user(), $request);

        return response()->json([
            'message' => 'Draft tersimpan otomatis.',
            'data' => new PostResource($post),
        ]);
    }
}
