<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertDocumentRequest;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use App\Repositories\DocumentRepository;
use App\Services\DocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function __construct(
        private readonly DocumentRepository $documents,
        private readonly DocumentService $service,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Document::class);
        $documents = $this->documents->paginateForAdmin($request->only(['search', 'status', 'category_id', 'per_page']));

        return response()->json($documents->through(fn ($document) => DocumentResource::make($document)->resolve()));
    }

    public function store(UpsertDocumentRequest $request): JsonResponse
    {
        $this->authorize('create', Document::class);
        $document = $this->service->store($request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'Dokumen berhasil dibuat.',
            'data' => new DocumentResource($document),
        ], 201);
    }

    public function show(Document $document): JsonResponse
    {
        $this->authorize('view', $document);

        return response()->json([
            'data' => new DocumentResource($document->load(['author', 'category', 'file', 'seoMeta.ogImage'])),
        ]);
    }

    public function update(UpsertDocumentRequest $request, Document $document): JsonResponse
    {
        $this->authorize('update', $document);
        $document = $this->service->update($document, $request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'Dokumen berhasil diperbarui.',
            'data' => new DocumentResource($document),
        ]);
    }

    public function destroy(Request $request, Document $document): JsonResponse
    {
        $this->authorize('delete', $document);
        $this->service->destroy($document, $request->user(), $request);

        return response()->json(['message' => 'Dokumen dipindahkan ke trash.']);
    }
}
