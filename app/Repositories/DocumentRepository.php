<?php

namespace App\Repositories;

use App\Enums\PublicationStatus;
use App\Models\Document;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DocumentRepository
{
    public function paginateForAdmin(array $filters = []): LengthAwarePaginator
    {
        return Document::query()
            ->with(['author', 'category', 'file', 'seoMeta'])
            ->when(
                filled($filters['search'] ?? null),
                fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('title', 'like', '%'.$filters['search'].'%')
                    ->orWhere('summary', 'like', '%'.$filters['search'].'%'))
            )
            ->when(filled($filters['status'] ?? null), fn ($query) => $query->where('status', $filters['status']))
            ->when(filled($filters['category_id'] ?? null), fn ($query) => $query->where('category_id', $filters['category_id']))
            ->latest()
            ->paginate($filters['per_page'] ?? 10);
    }

    public function paginateForPublic(array $filters = []): LengthAwarePaginator
    {
        return Document::query()
            ->with(['author', 'category', 'file', 'seoMeta'])
            ->where('status', PublicationStatus::Published->value)
            ->when(
                filled($filters['search'] ?? null),
                fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('title', 'like', '%'.$filters['search'].'%')
                    ->orWhere('summary', 'like', '%'.$filters['search'].'%'))
            )
            ->when(filled($filters['category'] ?? null), fn ($query) => $query->whereHas('category', fn ($inner) => $inner->where('slug', $filters['category'])))
            ->latest('published_at')
            ->paginate($filters['per_page'] ?? 9);
    }

    public function create(array $data): Document
    {
        return Document::query()->create($data);
    }

    public function update(Document $document, array $data): Document
    {
        $document->update($data);

        return $document->refresh();
    }

    public function findPublishedBySlug(string $slug): Document
    {
        return Document::query()
            ->with(['author', 'category', 'file', 'seoMeta.ogImage'])
            ->where('status', PublicationStatus::Published->value)
            ->where('slug', $slug)
            ->firstOrFail();
    }
}
