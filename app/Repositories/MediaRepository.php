<?php

namespace App\Repositories;

use App\Models\Media;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MediaRepository
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return Media::query()
            ->with('uploader')
            ->when(
                filled($filters['search'] ?? null),
                fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('name', 'like', '%'.$filters['search'].'%')
                    ->orWhere('folder', 'like', '%'.$filters['search'].'%'))
            )
            ->when(filled($filters['folder'] ?? null), fn ($query) => $query->where('folder', $filters['folder']))
            ->latest()
            ->paginate($filters['per_page'] ?? 20);
    }

    public function create(array $data): Media
    {
        return Media::query()->create($data);
    }
}
