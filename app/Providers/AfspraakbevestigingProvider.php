<?php

namespace App\Providers;

use App\Services\AfspraakbevestigingService;
use Illuminate\Support\ServiceProvider;

class AfspraakbevestigingProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Registreert de service voor afspraakbevestigingen.
        $this->app->singleton(
            AfspraakbevestigingService::class,
            fn() => new AfspraakbevestigingService()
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