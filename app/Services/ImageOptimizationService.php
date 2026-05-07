<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ImageOptimizationService
{
    public function optimize(Media $media): void
    {
        if (! str_starts_with($media->mime_type, 'image/')) {
            return;
        }

        $disk = Storage::disk($media->disk);

        if (! $disk->exists($media->path)) {
            return;
        }

        $originalPath = $disk->path($media->path);
        $image = $this->openImage($originalPath, $media->mime_type);

        if (! $image) {
            return;
        }

        [$width, $height] = getimagesize($originalPath) ?: [null, null];

        if ($width && $height) {
            $this->saveImage($image, $originalPath, $media->mime_type, 82);
        }

        $thumbnailPath = $this->createThumbnail($media, $image, (int) $width, (int) $height);

        imagedestroy($image);

        $media->update([
            'width' => $width,
            'height' => $height,
            'thumbnail_path' => $thumbnailPath,
        ]);
    }

    private function createThumbnail(Media $media, $image, int $width, int $height): ?string
    {
        if ($width <= 0 || $height <= 0) {
            return null;
        }

        $maxWidth = 480;
        $maxHeight = 320;
        $ratio = min($maxWidth / $width, $maxHeight / $height, 1);
        $thumbWidth = (int) max(1, floor($width * $ratio));
        $thumbHeight = (int) max(1, floor($height * $ratio));

        $thumb = imagecreatetruecolor($thumbWidth, $thumbHeight);

        if (in_array($media->mime_type, ['image/png', 'image/webp', 'image/gif'], true)) {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            $transparent = imagecolorallocatealpha($thumb, 255, 255, 255, 127);
            imagefilledrectangle($thumb, 0, 0, $thumbWidth, $thumbHeight, $transparent);
        }

        imagecopyresampled($thumb, $image, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $width, $height);

        $thumbnailPath = preg_replace('/(\.[^.]+)$/', '_thumb$1', $media->path) ?: "{$media->path}_thumb";
        $absoluteThumbnailPath = Storage::disk($media->disk)->path($thumbnailPath);
        $this->saveImage($thumb, $absoluteThumbnailPath, $media->mime_type, 76);
        imagedestroy($thumb);

        return $thumbnailPath;
    }

    private function openImage(string $path, string $mimeType)
    {
        return match ($mimeType) {
            'image/jpeg', 'image/jpg' => imagecreatefromjpeg($path),
            'image/png' => imagecreatefrompng($path),
            'image/webp' => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($path) : null,
            'image/gif' => imagecreatefromgif($path),
            default => null,
        };
    }

    private function saveImage($image, string $path, string $mimeType, int $quality): void
    {
        $saved = match ($mimeType) {
            'image/jpeg', 'image/jpg' => imagejpeg($image, $path, $quality),
            'image/png' => imagepng($image, $path, 6),
            'image/webp' => function_exists('imagewebp') ? imagewebp($image, $path, $quality) : false,
            'image/gif' => imagegif($image, $path),
            default => false,
        };

        if (! $saved) {
            throw new RuntimeException('Unable to save optimized image.');
        }
    }
}
