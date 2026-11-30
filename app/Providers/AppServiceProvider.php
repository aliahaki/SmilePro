<?php

namespace App\Providers;

use App\Services\HomePaginaService;
use App\Services\PatientGegevensService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Registreert de Service voor de homepagina.
        $this->app->singleton(
            HomePaginaService::class,
            fn() => new HomePaginaService()
        );

        // Registreert de Service voor patiëntgegevens bekijken.
        $this->app->singleton(
            PatientGegevensService::class,
            fn() => new PatientGegevensService()
        );
    }

    public function boot(): void
    {
        //
    }
}
