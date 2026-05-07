<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Http\Resources\PageResource;
use App\Http\Resources\PostResource;
use App\Models\Document;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = $request->string('q')->toString();

        return response()->json([
            'posts' => PostResource::collection(
                Post::query()->where('status', 'published')->where('title', 'like', "%{$query}%")->take(5)->get()
            ),
            'pages' => PageResource::collection(
                Page::query()->where('status', 'published')->where('title', 'like', "%{$query}%")->take(5)->get()
            ),
            'documents' => DocumentResource::collection(
                Document::query()->where('status', 'published')->where('title', 'like', "%{$query}%")->take(5)->get()
            ),
        ]);
    }
}
