<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Repositories\DocumentRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function __construct(private readonly DocumentRepository $documents)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $documents = $this->documents->paginateForPublic($request->only(['search', 'category', 'per_page']));

        return response()->json($documents->through(fn ($document) => DocumentResource::make($document)->resolve()));
    }

    public function show(string $slug): JsonResponse
    {
        $document = $this->documents->findPublishedBySlug($slug);
        $document->increment('views_count');

        return response()->json([
            'data' => new DocumentResource($document->fresh(['author', 'category', 'file', 'seoMeta.ogImage'])),
        ]);
    }
}
