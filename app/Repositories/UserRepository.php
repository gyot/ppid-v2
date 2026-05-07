<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserRepository
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return User::query()
            ->with(['roles', 'avatar'])
            ->when(
                filled($filters['search'] ?? null),
                fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('name', 'like', '%'.$filters['search'].'%')
                    ->orWhere('email', 'like', '%'.$filters['search'].'%')
                    ->orWhere('position', 'like', '%'.$filters['search'].'%'))
            )
            ->latest()
            ->paginate($filters['per_page'] ?? 10);
    }

    public function create(array $data): User
    {
        return User::query()->create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);

        return $user->refresh();
    }
}
