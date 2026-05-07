<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Document;
use App\Models\Media;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class TrashService
{
    private array $map = [
        'posts' => Post::class,
        'categories' => Category::class,
        'pages' => Page::class,
        'documents' => Document::class,
        'menus' => Menu::class,
        'media' => Media::class,
    ];

    public function __construct(
        private readonly ActivityLogService $activityLog,
        private readonly MediaService $mediaService,
    ) {
    }

    public function index(): Collection
    {
        return collect($this->map)
            ->flatMap(function (string $model, string $type) {
                return $model::onlyTrashed()->latest('deleted_at')->get()->map(function ($item) use ($type) {
                    return [
                        'type' => $type,
                        'id' => $item->getKey(),
                        'title' => $item->title ?? $item->name,
                        'deleted_at' => $item->deleted_at?->toIso8601String(),
                    ];
                });
            })
            ->sortByDesc('deleted_at')
            ->values();
    }

    public function restore(string $type, int $id, User $user, ?Request $request = null): void
    {
        $item = $this->resolve($type)::onlyTrashed()->findOrFail($id);
        $item->restore();
        $this->activityLog->log($user, 'trash.restored', "{$type} restored from trash.", $item, ['type' => $type], $request);
    }

    public function forceDelete(string $type, int $id, User $user, ?Request $request = null): void
    {
        $model = $this->resolve($type);
        $item = $model::onlyTrashed()->findOrFail($id);

        if ($item instanceof Media) {
            $this->mediaService->purge($item);
        } else {
            $item->forceDelete();
        }

        $this->activityLog->log($user, 'trash.purged', "{$type} permanently deleted.", null, ['type' => $type, 'id' => $id], $request);
    }

    private function resolve(string $type): string
    {
        abort_unless(isset($this->map[$type]), 404, 'Unknown trash resource.');

        return $this->map[$type];
    }
}
