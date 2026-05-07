<?php

namespace App\Services;

use App\Enums\PublicationStatus;
use App\Models\Post;
use App\Models\User;
use App\Repositories\PostRepository;
use App\Support\RichTextSanitizer;
use App\Support\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostService
{
    public function __construct(
        private readonly PostRepository $posts,
        private readonly SlugService $slugService,
        private readonly RichTextSanitizer $sanitizer,
        private readonly SeoService $seoService,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function store(array $data, User $user, ?Request $request = null): Post
    {
        return DB::transaction(function () use ($data, $user, $request) {
            $payload = $this->preparePayload($data, $user);
            $post = $this->posts->create($payload);
            $this->seoService->sync($post, $payload);
            $this->activityLog->log($user, 'post.created', "Post {$post->title} created.", $post, Arr::except($payload, ['content_html']), $request);

            return $post->load(['author', 'category', 'featuredImage', 'seoMeta.ogImage']);
        });
    }

    public function update(Post $post, array $data, User $user, ?Request $request = null): Post
    {
        return DB::transaction(function () use ($post, $data, $user, $request) {
            $payload = $this->preparePayload($data, $user, $post);
            $post = $this->posts->update($post, $payload);
            $this->seoService->sync($post, $payload);
            $this->activityLog->log($user, 'post.updated', "Post {$post->title} updated.", $post, Arr::except($payload, ['content_html']), $request);

            return $post->load(['author', 'category', 'featuredImage', 'seoMeta.ogImage']);
        });
    }

    public function autosave(Post $post, array $data, User $user, ?Request $request = null): Post
    {
        $payload = $this->preparePayload(array_merge($post->toArray(), $data, ['status' => PublicationStatus::Draft->value]), $user, $post);
        $post = $this->posts->update($post, $payload);

        $this->activityLog->log($user, 'post.autosaved', "Post {$post->title} autosaved.", $post, ['status' => 'draft'], $request);

        return $post->load(['author', 'category', 'featuredImage', 'seoMeta.ogImage']);
    }

    public function destroy(Post $post, User $user, ?Request $request = null): void
    {
        $post->delete();
        $this->activityLog->log($user, 'post.deleted', "Post {$post->title} moved to trash.", $post, [], $request);
    }

    private function preparePayload(array $data, User $user, ?Post $post = null): array
    {
        $contentHtml = $this->sanitizer->sanitize($data['content_html'] ?? null);
        $status = $data['status'] ?? PublicationStatus::Draft->value;
        $publishedAt = $data['published_at'] ?? null;

        if ($status === PublicationStatus::Published->value && blank($publishedAt)) {
            $publishedAt = now();
        }

        return [
            'title' => $data['title'],
            'slug' => $this->slugService->uniqueSlug($data['slug'] ?? $data['title'], Post::class, $post?->getKey()),
            'excerpt' => $data['excerpt'] ?? Str::limit(strip_tags($contentHtml), 180),
            'content_html' => $contentHtml,
            'content_json' => $data['content_json'] ?? [],
            'category_id' => $data['category_id'] ?? null,
            'author_id' => $post?->author_id ?? $user->getKey(),
            'featured_image_id' => $data['featured_image_id'] ?? null,
            'status' => $status,
            'published_at' => $publishedAt,
            'scheduled_for' => $data['scheduled_for'] ?? null,
            'meta_title' => $data['meta_title'] ?? $data['title'],
            'meta_description' => $data['meta_description'] ?? Str::limit(strip_tags($contentHtml), 150),
            'canonical_url' => $data['canonical_url'] ?? null,
            'schema_json' => $data['schema_json'] ?? null,
            'tags' => $data['tags'] ?? [],
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'reading_time' => max(1, (int) ceil(str_word_count(strip_tags($contentHtml)) / 200)),
        ];
    }
}
