<?php

namespace App\Repositories;

use App\Enums\PublicationStatus;
use App\Models\Post;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PostRepository
{
    public function paginateForAdmin(array $filters = []): LengthAwarePaginator
    {
        return Post::query()
            ->with(['author', 'category', 'featuredImage', 'seoMeta'])
            ->when(
                filled($filters['search'] ?? null),
                fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('title', 'like', '%'.$filters['search'].'%')
                    ->orWhere('excerpt', 'like', '%'.$filters['search'].'%'))
            )
            ->when(filled($filters['status'] ?? null), fn ($query) => $query->where('status', $filters['status']))
            ->when(filled($filters['category_id'] ?? null), fn ($query) => $query->where('category_id', $filters['category_id']))
            ->latest()
            ->paginate($filters['per_page'] ?? 10);
    }

    public function paginateForPublic(array $filters = []): LengthAwarePaginator
    {
        return Post::query()
            ->with(['author', 'category', 'featuredImage', 'seoMeta'])
            ->where('status', PublicationStatus::Published->value)
            ->whereNotNull('published_at')
            ->when(
                filled($filters['search'] ?? null),
                fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('title', 'like', '%'.$filters['search'].'%')
                    ->orWhere('excerpt', 'like', '%'.$filters['search'].'%')
                    ->orWhere('content_html', 'like', '%'.$filters['search'].'%'))
            )
            ->when(filled($filters['category'] ?? null), fn ($query) => $query->whereHas('category', fn ($inner) => $inner->where('slug', $filters['category'])))
            ->latest('published_at')
            ->paginate($filters['per_page'] ?? 9);
    }

    public function latestPublished(int $limit = 6): Collection
    {
        return Post::query()
            ->with(['author', 'category', 'featuredImage'])
            ->where('status', PublicationStatus::Published->value)
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    public function related(Post $post, int $limit = 3): Collection
    {
        return Post::query()
            ->with(['category', 'featuredImage'])
            ->whereKeyNot($post->getKey())
            ->where('status', PublicationStatus::Published->value)
            ->where('category_id', $post->category_id)
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    public function create(array $data): Post
    {
        return Post::query()->create($data);
    }

    public function update(Post $post, array $data): Post
    {
        $post->update($data);

        return $post->refresh();
    }

    public function findPublishedBySlug(string $slug): Post
    {
        return Post::query()
            ->with(['author', 'category', 'featuredImage', 'seoMeta.ogImage'])
            ->where('status', PublicationStatus::Published->value)
            ->where('slug', $slug)
            ->firstOrFail();
    }
}
