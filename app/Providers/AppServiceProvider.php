<?php

namespace App\Providers;

use App\Contracts\AIServiceInterface;
use App\Services\GeminiAIService;
use Gemini;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Cache bust: 2026-04-01 10:40
        $this->app->singleton(AIServiceInterface::class, function ($app) {
            $driver = config('services.ai_driver', 'gemini');

            if ($driver === 'openrouter') {
                return new \App\Services\OpenRouterAIService(
                    config('services.openrouter.key'),
                    config('services.openrouter.model')
                );
            }

            if ($driver === 'groq') {
                return new \App\Services\GroqAIService(
                    config('services.groq.key'),
                    config('services.groq.model')
                );
            }

            // Default to Gemini
            $apiKey = config('services.gemini.key');

            return new GeminiAIService(
                Gemini::factory()
                    ->withApiKey($apiKey)
                    ->withBaseUrl('https://generativelanguage.googleapis.com/v1/')
                    ->make()
            );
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
