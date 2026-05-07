<?php

namespace App\Jobs;

use App\Models\Media;
use App\Services\ImageOptimizationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class OptimizeMediaJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public int $mediaId)
    {
    }

    public function handle(ImageOptimizationService $service): void
    {
        $media = Media::query()->find($this->mediaId);

        if (! $media) {
            return;
        }

        $service->optimize($media);
    }
}
