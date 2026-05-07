<?php

namespace App\Repositories;

use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingRepository
{
    public function grouped(bool $publicOnly = false): Collection
    {
        return Setting::query()
            ->when($publicOnly, fn ($query) => $query->where('is_public', true))
            ->orderBy('group')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group');
    }

    public function upsertMany(array $rows): void
    {
        foreach ($rows as $row) {
            Setting::query()->updateOrCreate(
                ['key' => $row['key']],
                [
                    'group' => $row['group'],
                    'label' => $row['label'],
                    'type' => $row['type'],
                    'value' => $row['value'],
                    'is_public' => $row['is_public'] ?? false,
                    'sort_order' => $row['sort_order'] ?? 0,
                ]
            );
        }
    }
}
