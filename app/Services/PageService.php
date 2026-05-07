<?php

namespace App\Services;

use App\Enums\PublicationStatus;
use App\Models\Page;
use App\Models\User;
use App\Repositories\PageRepository;
use App\Support\RichTextSanitizer;
use App\Support\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PageService
{
    public function __construct(
        private readonly PageRepository $pages,
        private readonly SlugService $slugService,
        private readonly RichTextSanitizer $sanitizer,
        private readonly SeoService $seoService,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function store(array $data, User $user, ?Request $request = null): Page
    {
        return DB::transaction(function () use ($data, $user, $request) {
            $payload = $this->preparePayload($data, $user);
            $page = $this->pages->create($payload);
            $this->seoService->sync($page, $payload);
            $this->activityLog->log($user, 'page.created', "Page {$page->title} created.", $page, Arr::except($payload, ['content_html']), $request);

            return $page->load(['author', 'seoMeta.ogImage']);
        });
    }

    public function update(Page $page, array $data, User $user, ?Request $request = null): Page
    {
        return DB::transaction(function () use ($page, $data, $user, $request) {
            $payload = $this->preparePayload($data, $user, $page);
            $page = $this->pages->update($page, $payload);
            $this->seoService->sync($page, $payload);
            $this->activityLog->log($user, 'page.updated', "Page {$page->title} updated.", $page, Arr::except($payload, ['content_html']), $request);

            return $page->load(['author', 'seoMeta.ogImage']);
        });
    }

    public function destroy(Page $page, User $user, ?Request $request = null): void
    {
        $page->delete();
        $this->activityLog->log($user, 'page.deleted', "Page {$page->title} moved to trash.", $page, [], $request);
    }

    private function preparePayload(array $data, User $user, ?Page $page = null): array
    {
        $contentHtml = $this->sanitizer->sanitize($data['content_html'] ?? null);
        $status = $data['status'] ?? PublicationStatus::Draft->value;
        $publishedAt = $data['published_at'] ?? null;

        if ($status === PublicationStatus::Published->value && blank($publishedAt)) {
            $publishedAt = now();
        }

        return [
            'title' => $data['title'],
            'slug' => $this->slugService->uniqueSlug($data['slug'] ?? $data['title'], Page::class, $page?->getKey()),
            'summary' => $data['summary'] ?? Str::limit(strip_tags($contentHtml), 160),
            'content_html' => $contentHtml,
            'content_json' => $data['content_json'] ?? [],
            'template' => $data['template'] ?? 'default',
            'author_id' => $page?->author_id ?? $user->getKey(),
            'status' => $status,
            'published_at' => $publishedAt,
            'meta_title' => $data['meta_title'] ?? $data['title'],
            'meta_description' => $data['meta_description'] ?? Str::limit(strip_tags($contentHtml), 150),
            'canonical_url' => $data['canonical_url'] ?? null,
            'schema_json' => $data['schema_json'] ?? null,
            'hero_payload' => $data['hero_payload'] ?? [],
            'is_highlighted' => (bool) ($data['is_highlighted'] ?? false),
        ];
    }
}
