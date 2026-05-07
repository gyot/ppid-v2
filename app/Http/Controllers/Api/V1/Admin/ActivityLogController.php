<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityLogResource;
use App\Models\ActivityLog;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Post::class);

        $logs = ActivityLog::query()
            ->with('causer')
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return response()->json($logs->through(fn ($log) => ActivityLogResource::make($log)->resolve()));
    }
}
