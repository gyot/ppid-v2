<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\PageResource;
use App\Repositories\PageRepository;
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    public function __construct(private readonly PageRepository $pages)
    {
    }

    public function show(string $slug): JsonResponse
    {
        $page = $this->pages->findPublishedBySlug($slug);
        $page->increment('views_count');

        return response()->json([
            'data' => new PageResource($page->fresh(['author', 'seoMeta.ogImage'])),
        ]);
    }
}
