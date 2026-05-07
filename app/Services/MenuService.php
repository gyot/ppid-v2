<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\User;
use App\Repositories\MenuRepository;
use App\Support\SlugService;
use Illuminate\Http\Request;

class MenuService
{
    public function __construct(
        private readonly MenuRepository $menus,
        private readonly SlugService $slugService,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function store(array $data, User $user, ?Request $request = null): Menu
    {
        $data['slug'] = $this->slugService->uniqueSlug($data['slug'] ?? $data['title'], Menu::class);
        $menu = $this->menus->create($data);
        $this->activityLog->log($user, 'menu.created', "Menu {$menu->title} created.", $menu, $data, $request);

        return $menu->load(['parent', 'page', 'children']);
    }

    public function update(Menu $menu, array $data, User $user, ?Request $request = null): Menu
    {
        $data['slug'] = $this->slugService->uniqueSlug($data['slug'] ?? $data['title'], Menu::class, $menu->getKey());
        $menu = $this->menus->update($menu, $data);
        $this->activityLog->log($user, 'menu.updated', "Menu {$menu->title} updated.", $menu, $data, $request);

        return $menu->load(['parent', 'page', 'children']);
    }

    public function destroy(Menu $menu, User $user, ?Request $request = null): void
    {
        $menu->delete();
        $this->activityLog->log($user, 'menu.deleted', "Menu {$menu->title} moved to trash.", $menu, [], $request);
    }
}
