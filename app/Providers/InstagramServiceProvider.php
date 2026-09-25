<?php

namespace App\Providers;

use App\Services\Instagram\Contracts\InstagramProvider;
use App\Services\Instagram\Providers\BoxApiProvider;
use App\Services\Instagram\Providers\FakeInstagramProvider;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class InstagramServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            InstagramProvider::class,
            function ($app) {
                return match (config('instagram.provider')) {
                    'boxapi' => $app->make(BoxApiProvider::class),
                    'fake' => $app->make(FakeInstagramProvider::class),

                    default => throw new RuntimeException(
                        'Invalid Instagram provider.'
                    ),
                };
            }
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
