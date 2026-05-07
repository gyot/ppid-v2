<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'content_html' => $this->content_html,
            'content_json' => $this->content_json,
            'template' => $this->template,
            'author' => new UserResource($this->whenLoaded('author')),
            'status' => $this->status?->value ?? $this->status,
            'published_at' => $this->published_at?->toIso8601String(),
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'canonical_url' => $this->canonical_url,
            'schema_json' => $this->schema_json,
            'hero_payload' => $this->hero_payload,
            'is_highlighted' => $this->is_highlighted,
            'views_count' => $this->views_count,
            'seo' => new SeoMetaResource($this->whenLoaded('seoMeta')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
