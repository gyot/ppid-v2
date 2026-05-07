<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'author' => new UserResource($this->whenLoaded('author')),
            'file' => new MediaResource($this->whenLoaded('file')),
            'status' => $this->status?->value ?? $this->status,
            'published_at' => $this->published_at?->toIso8601String(),
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'canonical_url' => $this->canonical_url,
            'schema_json' => $this->schema_json,
            'downloads_count' => $this->downloads_count,
            'views_count' => $this->views_count,
            'seo' => new SeoMetaResource($this->whenLoaded('seoMeta')),
            'download_url' => route('documents.download', $this->slug),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
