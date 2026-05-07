<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function log(
        ?User $causer,
        string $event,
        string $description,
        ?Model $subject = null,
        array $properties = [],
        ?Request $request = null,
    ): ActivityLog {
        return ActivityLog::query()->create([
            'causer_id' => $causer?->getKey(),
            'event' => $event,
            'description' => $description,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'properties' => $properties,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
