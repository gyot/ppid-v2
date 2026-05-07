<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Models\Concerns\HasSeoMeta;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory;
    use HasSeoMeta;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content_html',
        'content_json',
        'category_id',
        'author_id',
        'featured_image_id',
        'status',
        'published_at',
        'scheduled_for',
        'meta_title',
        'meta_description',
        'canonical_url',
        'schema_json',
        'tags',
        'is_featured',
        'views_count',
        'reading_time',
    ];

    protected function casts(): array
    {
        return [
            'content_json' => 'array',
            'published_at' => 'datetime',
            'scheduled_for' => 'datetime',
            'status' => PublicationStatus::class,
            'schema_json' => 'array',
            'tags' => 'array',
            'is_featured' => 'boolean',
            'views_count' => 'integer',
            'reading_time' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }
}
