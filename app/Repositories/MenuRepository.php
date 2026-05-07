<?php

namespace App\Repositories;

use App\Models\Menu;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MenuRepository
{
    public function paginateForAdmin(array $filters = []): LengthAwarePaginator
    {
        return Menu::query()
            ->with(['parent', 'page'])
            ->when(filled($filters['location'] ?? null), fn ($query) => $query->where('location', $filters['location']))
            ->orderBy('location')
            ->orderBy('sort_order')
            ->paginate($filters['per_page'] ?? 25);
    }

    public function treeForLocation(string $location): Collection
    {
        return Menu::query()
            ->with(['children.children', 'page'])
            ->whereNull('parent_id')
            ->where('location', $location)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function create(array $data): Menu
    {
        return Menu::query()->create($data);
    }

    public function update(Menu $menu, array $data): Menu
    {
        $menu->update($data);

        return $menu->refresh();
    }
}
