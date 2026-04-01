# Plan: Add OpenRouter Support and Multi-driver AI Architecture

## Objective
Provide a backup AI provider (OpenRouter) to ensure system reliability when Gemini direct quotas are exceeded. Implement a switchable driver architecture.

## Context
- **OpenRouter** uses OpenAI-compatible JSON format for vision tasks.
- Current interface `AIServiceInterface` already exists and is implemented by `GeminiAIService`.

## Implementation Steps

### 1. Configuration Changes
- Update `config/services.php` to include:
    - `openrouter.key`
    - `openrouter.model` (default to a free vision model)
- Add `AI_DRIVER` to `.env` (values: `gemini` or `openrouter`).

### 2. Create `OpenRouterAIService`
- Location: `app/Services/OpenRouterAIService.php`.
- Logic:
    - Use Laravel `Http::post()` to call `https://openrouter.ai/api/v1/chat/completions`.
    - Format image as Base64 data URL (`data:image/jpeg;base64,...`).
    - Parse JSON response into `AIProductContent` DTO.

### 3. Update `AppServiceProvider`
- Modify the `AIServiceInterface` singleton binding to use a factory logic based on `config('services.ai_driver')`.

### 4. Verification
- Create a new unit test `OpenRouterAIServiceTest`.
- Verify switching between drivers works without changing controller/action code.

## Verification
- Run `php artisan test` to confirm both services comply with the interface.
- Manual test in Filament with `AI_DRIVER=openrouter`.
