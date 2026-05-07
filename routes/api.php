<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Api\V1\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Api\V1\Admin\MediaController as AdminMediaController;
use App\Http\Controllers\Api\V1\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Api\V1\Admin\MentionController;
use App\Http\Controllers\Api\V1\Admin\PageController as AdminPageController;
use App\Http\Controllers\Api\V1\Admin\PostController as AdminPostController;
use App\Http\Controllers\Api\V1\Admin\SettingController;
use App\Http\Controllers\Api\V1\Admin\TrashController;
use App\Http\Controllers\Api\V1\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Public\CategoryController as PublicCategoryController;
use App\Http\Controllers\Api\V1\Public\DocumentController as PublicDocumentController;
use App\Http\Controllers\Api\V1\Public\HomeController;
use App\Http\Controllers\Api\V1\Public\NavigationController;
use App\Http\Controllers\Api\V1\Public\PageController as PublicPageController;
use App\Http\Controllers\Api\V1\Public\PostController as PublicPostController;
use App\Http\Controllers\Api\V1\Public\SearchController;
use App\Http\Controllers\Api\V1\Public\SettingController as PublicSettingController;

Route::prefix('v1')->group(function (): void {
    Route::prefix('auth')->group(function (): void {
        Route::post('login', [AuthController::class, 'store'])->middleware('guest');
        Route::post('logout', [AuthController::class, 'destroy'])->middleware('auth:sanctum');
        Route::get('me', [AuthController::class, 'show'])->middleware('auth:sanctum');
    });

    Route::prefix('public')->group(function (): void {
        Route::get('home', HomeController::class);
        Route::get('settings', PublicSettingController::class);
        Route::get('navigation', NavigationController::class);
        Route::get('search', SearchController::class);

        Route::get('categories', [PublicCategoryController::class, 'index']);
        Route::get('posts', [PublicPostController::class, 'index']);
        Route::get('posts/{slug}', [PublicPostController::class, 'show']);
        Route::get('pages/{slug}', [PublicPageController::class, 'show']);
        Route::get('documents', [PublicDocumentController::class, 'index']);
        Route::get('documents/{slug}', [PublicDocumentController::class, 'show']);
    });

    Route::middleware(['auth:sanctum'])->prefix('admin')->group(function (): void {
        Route::get('dashboard', DashboardController::class);
        Route::get('mentions', MentionController::class);
        Route::get('activity-logs', AdminActivityLogController::class);
        Route::get('trash', [TrashController::class, 'index']);
        Route::post('trash/{type}/{id}/restore', [TrashController::class, 'restore']);
        Route::delete('trash/{type}/{id}/force', [TrashController::class, 'destroy']);

        Route::post('posts/{post}/autosave', [AdminPostController::class, 'autosave']);
        Route::post('media/upload', [AdminMediaController::class, 'store']);
        Route::post('media/editor-upload', [AdminMediaController::class, 'editorUpload']);

        Route::apiResource('posts', AdminPostController::class);
        Route::apiResource('categories', AdminCategoryController::class);
        Route::apiResource('pages', AdminPageController::class);
        Route::apiResource('documents', AdminDocumentController::class);
        Route::apiResource('menus', AdminMenuController::class);
        Route::apiResource('users', AdminUserController::class);
        Route::apiResource('media', AdminMediaController::class)->only(['index', 'show', 'destroy']);
        Route::get('settings', [SettingController::class, 'show']);
        Route::put('settings', [SettingController::class, 'update']);
    });
});
