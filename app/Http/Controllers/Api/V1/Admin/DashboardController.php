<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityLogResource;
use App\Http\Resources\PostResource;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $this->authorize('viewAny', \App\Models\Post::class);

        $summary = $this->dashboard->summary();

        return response()->json([
            'stats' => $summary['stats'],
            'recent_posts' => PostResource::collection($summary['recent_posts']),
            'recent_activity' => ActivityLogResource::collection($summary['recent_activity']),
        ]);
    }
}
