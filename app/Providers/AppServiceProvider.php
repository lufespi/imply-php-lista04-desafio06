<?php

namespace App\Providers;

use App\Domain\Comment\CommentRepositoryInterface;
use App\Domain\Post\PostRepositoryInterface;
use App\Domain\User\UserRepositoryInterface;
use App\Infrastructure\Eloquent\EloquentCommentRepository;
use App\Infrastructure\Eloquent\EloquentPostRepository;
use App\Infrastructure\Eloquent\EloquentUserRepository;
use App\Models\Comment;
use App\Models\Post;
use App\Policies\CommentPolicy;
use App\Policies\PostPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register repository bindings
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(PostRepositoryInterface::class, EloquentPostRepository::class);
        $this->app->bind(CommentRepositoryInterface::class, EloquentCommentRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register policies for Domain DTOs
        Gate::policy(\App\Domain\Post\PostData::class, PostPolicy::class);
        Gate::policy(\App\Domain\Comment\CommentData::class, CommentPolicy::class);
    }
}
