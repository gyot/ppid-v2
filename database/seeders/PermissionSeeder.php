<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $resources = ['posts', 'categories', 'pages', 'documents', 'menus', 'media', 'users'];
        $permissions = collect($resources)
            ->flatMap(fn ($resource) => collect(['view', 'create', 'update', 'delete', 'restore', 'force-delete'])
                ->map(fn ($ability) => "{$resource}.{$ability}"))
            ->merge(['settings.view', 'settings.update'])
            ->values();

        $permissions->each(fn ($permission) => Permission::findOrCreate($permission, 'web'));

        $superAdmin = Role::findOrCreate('Super Admin', 'web');
        $editor = Role::findOrCreate('Editor', 'web');

        $superAdmin->syncPermissions($permissions);
        $editor->syncPermissions([
            'posts.view', 'posts.create', 'posts.update',
            'categories.view',
            'pages.view', 'pages.create', 'pages.update',
            'documents.view', 'documents.create', 'documents.update',
            'menus.view',
            'media.view', 'media.create',
        ]);
    }
}
