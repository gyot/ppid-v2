<?php

namespace App\Providers;

use App\Repositories\CategoryRepository;
use App\Repositories\DocumentRepository;
use App\Repositories\MediaRepository;
use App\Repositories\MenuRepository;
use App\Repositories\PageRepository;
use App\Repositories\PostRepository;
use App\Repositories\SettingRepository;
use App\Repositories\UserRepository;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CategoryRepository::class);
        $this->app->singleton(DocumentRepository::class);
        $this->app->singleton(MediaRepository::class);
        $this->app->singleton(MenuRepository::class);
        $this->app->singleton(PageRepository::class);
        $this->app->singleton(PostRepository::class);
        $this->app->singleton(SettingRepository::class);
        $this->app->singleton(UserRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->user()?->getAuthIdentifier() ?: $request->ip());
        });

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
