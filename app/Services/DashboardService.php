<?php

namespace App\Services;

use App\Enums\PublicationStatus;
use App\Models\ActivityLog;
use App\Models\Document;
use App\Models\Media;
use App\Models\Post;
use App\Models\User;

class DashboardService
{
    public function summary(): array
    {
        return [
            'stats' => [
                'posts' => Post::query()->count(),
                'published_posts' => Post::query()->where('status', PublicationStatus::Published->value)->count(),
                'documents' => Document::query()->count(),
                'media' => Media::query()->count(),
                'users' => User::query()->count(),
                'views' => Post::query()->sum('views_count') + Document::query()->sum('views_count'),
            ],
            'recent_posts' => Post::query()
                ->with(['category', 'author', 'featuredImage'])
                ->latest()
                ->take(5)
                ->get(),
            'recent_activity' => ActivityLog::query()
                ->with('causer')
                ->latest()
                ->take(8)
                ->get(),
        ];
    }
}
