<?php

namespace App\Providers;

use App\Services\Comments\CommentService;
use App\Services\Comments\Interfaces\CommentServiceInterface;
use App\Services\News\Interfaces\NewsServiceInterface;
use App\Services\News\NewsService;
use App\Services\Posts\Interfaces\PostServiceInterface;
use App\Services\Posts\PostService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(NewsServiceInterface::class, NewsService::class);
        $this->app->bind(PostServiceInterface::class, PostService::class);
        $this->app->bind(CommentServiceInterface::class, CommentService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
