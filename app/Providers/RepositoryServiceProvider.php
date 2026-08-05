<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Shared\Domain\Contracts\INEGIServiceContract;
use Src\Shared\Domain\Contracts\TransactionManagerInterface;
use Src\Shared\Infrastructure\Persistence\Eloquent\LaravelTransactionManager;
use Src\Shared\Infrastructure\Persistence\INEGIService;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(TransactionManagerInterface::class, LaravelTransactionManager::class);
        $this->app->bind(INEGIServiceContract::class, INEGIService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
