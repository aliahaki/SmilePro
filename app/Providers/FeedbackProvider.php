<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\FeedbackService;

class FeedbackProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(FeedbackService::class, function () {
            return new FeedbackService();
        });
    }

    public function boot(): void
    {
        //
    }
}
