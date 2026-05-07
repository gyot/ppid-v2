<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Models\Concerns\HasSeoMeta;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory;
    use HasSeoMeta;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'category_id',
        'author_id',
        'file_id',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
        'canonical_url',
        'schema_json',
        'downloads_count',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'status' => PublicationStatus::class,
            'published_at' => 'datetime',
            'schema_json' => 'array',
            'downloads_count' => 'integer',
            'views_count' => 'integer',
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

    public function file(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'file_id');
    }
}
