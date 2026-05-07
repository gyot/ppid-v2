<?php

namespace App\Services;

use App\Models\Category;
use App\Models\User;
use App\Repositories\CategoryRepository;
use App\Support\SlugService;
use Illuminate\Http\Request;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly SlugService $slugService,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function store(array $data, User $user, ?Request $request = null): Category
    {
        $data['slug'] = $this->slugService->uniqueSlug($data['slug'] ?? $data['name'], Category::class);
        $category = $this->categories->create($data);

        $this->activityLog->log($user, 'category.created', "Category {$category->name} created.", $category, $data, $request);

        return $category;
    }

    public function update(Category $category, array $data, User $user, ?Request $request = null): Category
    {
        $data['slug'] = $this->slugService->uniqueSlug($data['slug'] ?? $data['name'], Category::class, $category->getKey());
        $category = $this->categories->update($category, $data);

        $this->activityLog->log($user, 'category.updated', "Category {$category->name} updated.", $category, $data, $request);

        return $category;
    }

    public function destroy(Category $category, User $user, ?Request $request = null): void
    {
        $category->delete();

        $this->activityLog->log($user, 'category.deleted', "Category {$category->name} moved to trash.", $category, [], $request);
    }
}
