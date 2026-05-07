<?php

namespace App\Repositories;

use App\Enums\PublicationStatus;
use App\Models\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PageRepository
{
    public function paginateForAdmin(array $filters = []): LengthAwarePaginator
    {
        return Page::query()
            ->with(['author', 'seoMeta'])
            ->when(
                filled($filters['search'] ?? null),
                fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('title', 'like', '%'.$filters['search'].'%')
                    ->orWhere('summary', 'like', '%'.$filters['search'].'%'))
            )
            ->when(filled($filters['status'] ?? null), fn ($query) => $query->where('status', $filters['status']))
            ->latest()
            ->paginate($filters['per_page'] ?? 10);
    }

    public function create(array $data): Page
    {
        return Page::query()->create($data);
    }

    public function update(Page $page, array $data): Page
    {
        $page->update($data);

        return $page->refresh();
    }

    public function findPublishedBySlug(string $slug): Page
    {
        return Page::query()
            ->with(['author', 'seoMeta.ogImage'])
            ->where('status', PublicationStatus::Published->value)
            ->where('slug', $slug)
            ->firstOrFail();
    }
}
