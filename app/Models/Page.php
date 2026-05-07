<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Models\Concerns\HasSeoMeta;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use HasFactory;
    use HasSeoMeta;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content_html',
        'content_json',
        'template',
        'author_id',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
        'canonical_url',
        'schema_json',
        'hero_payload',
        'is_highlighted',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'content_json' => 'array',
            'hero_payload' => 'array',
            'published_at' => 'datetime',
            'schema_json' => 'array',
            'status' => PublicationStatus::class,
            'is_highlighted' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
