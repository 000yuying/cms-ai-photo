<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\GeminiAIService;
use Gemini;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(GeminiAIService::class, function ($app) {
            $apiKey = config('services.gemini.key');
            return new GeminiAIService(Gemini::client($apiKey));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
