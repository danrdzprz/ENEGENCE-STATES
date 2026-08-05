<?php

namespace Src\Contexts\States\Infrastructure;

use Illuminate\Support\ServiceProvider;
use Src\Contexts\States\Domain\Contracts\StatesRepositoryContract;
use Src\Contexts\States\Infrastructure\Persistence\Repositories\Eloquent\StatesRepository;

class StatesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            StatesRepositoryContract::class,
            StatesRepository::class
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/Http/Routes/States.php');
    }
}