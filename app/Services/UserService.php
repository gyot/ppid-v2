<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class UserService
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function store(array $data, User $causer, ?Request $request = null): User
    {
        $roles = Arr::pull($data, 'roles', ['Editor']);
        $user = $this->users->create($data);
        $user->syncRoles($roles);

        $this->activityLog->log($causer, 'user.created', "User {$user->name} created.", $user, ['roles' => $roles], $request);

        return $user->load(['roles', 'avatar']);
    }

    public function update(User $user, array $data, User $causer, ?Request $request = null): User
    {
        $roles = Arr::pull($data, 'roles', null);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user = $this->users->update($user, $data);

        if (is_array($roles)) {
            $user->syncRoles($roles);
        }

        $this->activityLog->log($causer, 'user.updated', "User {$user->name} updated.", $user, ['roles' => $roles], $request);

        return $user->load(['roles', 'avatar']);
    }

    public function destroy(User $user, User $causer, ?Request $request = null): void
    {
        $user->delete();
        $this->activityLog->log($causer, 'user.deleted', "User {$user->name} deleted.", $user, [], $request);
    }
}
