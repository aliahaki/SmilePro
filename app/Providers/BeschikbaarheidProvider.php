<?php

namespace App\Providers;

use App\Services\BeschikbaarheidService;
use Illuminate\Support\ServiceProvider;

class BeschikbaarheidProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Registreert de service voor beschikbaarheid.
        $this->app->singleton(
            BeschikbaarheidService::class,
            fn() => new BeschikbaarheidService()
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