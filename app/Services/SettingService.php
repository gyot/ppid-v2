<?php

namespace App\Services;

use App\Repositories\SettingRepository;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SettingService
{
    public function __construct(
        private readonly SettingRepository $settings,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function grouped(bool $publicOnly = false): Collection
    {
        return $this->settings->grouped($publicOnly);
    }

    public function update(array $rows, User $user, ?Request $request = null): void
    {
        $this->settings->upsertMany($rows);
        $this->activityLog->log($user, 'settings.updated', 'Settings updated.', null, ['count' => count($rows)], $request);
    }
}
