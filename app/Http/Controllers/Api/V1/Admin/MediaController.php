<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UploadMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Repositories\MediaRepository;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function __construct(
        private readonly MediaRepository $mediaRepository,
        private readonly MediaService $service,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Media::class);
        $media = $this->mediaRepository->paginate($request->only(['search', 'folder', 'per_page']));

        return response()->json($media->through(fn ($item) => MediaResource::make($item)->resolve()));
    }

    public function show(Media $media): JsonResponse
    {
        $this->authorize('view', $media);

        return response()->json([
            'data' => new MediaResource($media->load('uploader')),
        ]);
    }

    public function store(UploadMediaRequest $request): JsonResponse
    {
        $this->authorize('create', Media::class);
        $media = $this->service->upload($request->file('files'), $request->user(), $request->validated(), $request);

        return response()->json([
            'message' => 'Media berhasil diunggah.',
            'data' => MediaResource::collection($media),
        ], 201);
    }

    public function editorUpload(UploadMediaRequest $request): JsonResponse
    {
        $this->authorize('create', Media::class);
        $media = $this->service->upload($request->file('files'), $request->user(), ['folder' => 'editor', 'collection_name' => 'editor'], $request)->first();

        return response()->json([
            'message' => 'Gambar editor berhasil diunggah.',
            'data' => new MediaResource($media),
        ], 201);
    }

    public function destroy(Request $request, Media $media): JsonResponse
    {
        $this->authorize('delete', $media);
        $this->service->destroy($media, $request->user(), $request);

        return response()->json(['message' => 'Media dipindahkan ke trash.']);
    }
}
