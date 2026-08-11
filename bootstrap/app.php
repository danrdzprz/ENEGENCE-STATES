<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Exceptions\ApiExceptionHandler;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->render(function (Throwable $e, $request) {

            if(!$request->expectsJson()) {
                return null; // Let the default exception handler handle non-JSON requests
            }
            $handler = new ApiExceptionHandler();
            $exceptionClass = get_class($e);

            if (array_key_exists($exceptionClass, ApiExceptionHandler::$handlers)) {
                $method = ApiExceptionHandler::$handlers[$exceptionClass];
                return $handler->$method($e, $request);
            }

            return response()->json([
                'type' => 'Server Error',
                'status' => 500,
                'message' => 'An unexpected error occurred. Please try again later.',
                'timestamp' => now()->toISOString(),
            ], 500);
        })  ;
    })->create();
