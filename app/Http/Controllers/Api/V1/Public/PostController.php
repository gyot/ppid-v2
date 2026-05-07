<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Repositories\PostRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(private readonly PostRepository $posts)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $posts = $this->posts->paginateForPublic($request->only(['search', 'category', 'per_page']));

        return response()->json($posts->through(fn ($post) => PostResource::make($post)->resolve()));
    }

    public function show(string $slug): JsonResponse
    {
        $post = $this->posts->findPublishedBySlug($slug);
        $post->increment('views_count');

        return response()->json([
            'data' => new PostResource($post->fresh(['author', 'category', 'featuredImage', 'seoMeta.ogImage'])),
            'related' => PostResource::collection($this->posts->related($post)),
        ]);
    }
}
