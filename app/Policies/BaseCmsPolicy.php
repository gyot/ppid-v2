<?php

namespace App\Policies;

use App\Models\User;

abstract class BaseCmsPolicy
{
    protected string $resource;

    public function viewAny(User $user): bool
    {
        return $user->can("{$this->resource}.view");
    }

    public function view(User $user, mixed $resource = null): bool
    {
        return $user->can("{$this->resource}.view");
    }

    public function create(User $user): bool
    {
        return $user->can("{$this->resource}.create");
    }

    public function update(User $user, mixed $resource = null): bool
    {
        return $user->can("{$this->resource}.update");
    }

    public function delete(User $user, mixed $resource = null): bool
    {
        return $user->can("{$this->resource}.delete");
    }

    public function restore(User $user, mixed $resource = null): bool
    {
        return $user->can("{$this->resource}.restore");
    }

    public function forceDelete(User $user, mixed $resource = null): bool
    {
        return $user->can("{$this->resource}.force-delete");
    }
}
