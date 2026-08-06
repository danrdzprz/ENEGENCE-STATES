<?php

namespace Src\Contexts\State\Infrastructure;

use Illuminate\Support\ServiceProvider;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Infrastructure\Persistence\Repositories\Eloquent\StateRepository;

class StateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            StateRepositoryContract::class,
            StateRepository::class
        );
    }

    public function boot(): void
    {
        // set api prefix for the routes and middleware for the routes
        $this->app['router']->group([
            'prefix' => 'api',
            'middleware' => ['api'],
        ], function ($router) {
            $this->loadRoutesFrom(__DIR__ . '/Http/Routes/State.php');
        });
    }
}