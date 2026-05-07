<?php

namespace App\Services;

use App\Enums\PublicationStatus;
use App\Models\Document;
use App\Models\User;
use App\Repositories\DocumentRepository;
use App\Support\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentService
{
    public function __construct(
        private readonly DocumentRepository $documents,
        private readonly SlugService $slugService,
        private readonly SeoService $seoService,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function store(array $data, User $user, ?Request $request = null): Document
    {
        return DB::transaction(function () use ($data, $user, $request) {
            $payload = $this->preparePayload($data, $user);
            $document = $this->documents->create($payload);
            $this->seoService->sync($document, $payload);
            $this->activityLog->log($user, 'document.created', "Document {$document->title} created.", $document, $payload, $request);

            return $document->load(['author', 'category', 'file', 'seoMeta.ogImage']);
        });
    }

    public function update(Document $document, array $data, User $user, ?Request $request = null): Document
    {
        return DB::transaction(function () use ($document, $data, $user, $request) {
            $payload = $this->preparePayload($data, $user, $document);
            $document = $this->documents->update($document, $payload);
            $this->seoService->sync($document, $payload);
            $this->activityLog->log($user, 'document.updated', "Document {$document->title} updated.", $document, $payload, $request);

            return $document->load(['author', 'category', 'file', 'seoMeta.ogImage']);
        });
    }

    public function destroy(Document $document, User $user, ?Request $request = null): void
    {
        $document->delete();
        $this->activityLog->log($user, 'document.deleted', "Document {$document->title} moved to trash.", $document, [], $request);
    }

    private function preparePayload(array $data, User $user, ?Document $document = null): array
    {
        $status = $data['status'] ?? PublicationStatus::Draft->value;
        $publishedAt = $data['published_at'] ?? null;

        if ($status === PublicationStatus::Published->value && blank($publishedAt)) {
            $publishedAt = now();
        }

        return [
            'title' => $data['title'],
            'slug' => $this->slugService->uniqueSlug($data['slug'] ?? $data['title'], Document::class, $document?->getKey()),
            'summary' => $data['summary'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'author_id' => $document?->author_id ?? $user->getKey(),
            'file_id' => $data['file_id'] ?? null,
            'status' => $status,
            'published_at' => $publishedAt,
            'meta_title' => $data['meta_title'] ?? $data['title'],
            'meta_description' => $data['meta_description'] ?? $data['summary'] ?? null,
            'canonical_url' => $data['canonical_url'] ?? null,
            'schema_json' => $data['schema_json'] ?? null,
        ];
    }
}
