<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            \Illuminate\Support\Facades\Broadcast::routes([
                'middleware' => ['auth:api'],
            ]);

            require base_path('routes/channels.php');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (
            \App\Exceptions\SubscriptionLimitException $e,
            $request
        ) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => [
                    'type' => $e->type,
                    'used' => $e->used,
                    'limit' => $e->limit,
                    'remaining' => $e->remaining,
                ],
            ], 429);
        });
    })->create();
