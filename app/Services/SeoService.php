<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class SeoService
{
    public function sync(Model $model, array $attributes): void
    {
        $model->seoMeta()->updateOrCreate([], [
            'meta_title' => $attributes['meta_title'] ?? null,
            'meta_description' => $attributes['meta_description'] ?? null,
            'canonical_url' => $attributes['canonical_url'] ?? null,
            'robots' => $attributes['robots'] ?? config('ppid.default_meta.robots'),
            'og_title' => $attributes['og_title'] ?? ($attributes['meta_title'] ?? null),
            'og_description' => $attributes['og_description'] ?? ($attributes['meta_description'] ?? null),
            'og_image_id' => $attributes['og_image_id'] ?? null,
            'twitter_card' => $attributes['twitter_card'] ?? 'summary_large_image',
            'schema_json' => $attributes['schema_json'] ?? null,
        ]);
    }
}
