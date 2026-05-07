<?php

namespace App\Services;

use App\Jobs\OptimizeMediaJob;
use App\Models\Media;
use App\Models\User;
use App\Repositories\MediaRepository;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public function __construct(
        private readonly MediaRepository $mediaRepository,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function upload(array $files, User $user, array $context = [], ?Request $request = null): Collection
    {
        $folder = trim($context['folder'] ?? 'uploads', '/');
        $collectionName = $context['collection_name'] ?? 'default';

        $items = collect($files)->map(function (UploadedFile $file) use ($folder, $collectionName, $user, $request) {
            $directory = "{$folder}/".now()->format('Y/m');
            $fileName = Str::uuid().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs($directory, $fileName, 'public');
            $mimeType = $file->getMimeType() ?? $file->getClientMimeType() ?? '';

            [$width, $height] = str_starts_with($mimeType, 'image/')
                ? (getimagesize($file->getPathname()) ?: [null, null])
                : [null, null];

            $media = $this->mediaRepository->create([
                'name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'folder' => $folder,
                'disk' => 'public',
                'path' => $path,
                'thumbnail_path' => null,
                'mime_type' => $mimeType,
                'extension' => $file->getClientOriginalExtension(),
                'size' => $file->getSize(),
                'width' => $width,
                'height' => $height,
                'alt_text' => null,
                'caption' => null,
                'collection_name' => $collectionName,
                'uploaded_by' => $user->getKey(),
                'metadata' => [
                    'original_name' => $file->getClientOriginalName(),
                ],
                'is_public' => true,
            ]);

            OptimizeMediaJob::dispatch($media->getKey());
            $this->activityLog->log($user, 'media.uploaded', "Media {$media->name} uploaded.", $media, ['path' => $path], $request);

            return $media->load('uploader');
        });

        return $items->values();
    }

    public function destroy(Media $media, User $user, ?Request $request = null): void
    {
        $media->delete();
        $this->activityLog->log($user, 'media.deleted', "Media {$media->name} moved to trash.", $media, [], $request);
    }

    public function purge(Media $media): void
    {
        Storage::disk($media->disk)->delete([$media->path, $media->thumbnail_path]);
        $media->forceDelete();
    }
}
