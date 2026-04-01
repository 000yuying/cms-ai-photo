# Plan: Add Groq Vision Support and Auto-Retry Mechanism

## Objective
Provide a highly stable and fast AI provider (Groq) and implement a retry mechanism to handle intermittent failures from any provider.

## Implementation Steps

### 1. Configuration Changes
- Update `config/services.php` to include:
    - `groq.key`
    - `groq.model` (default: `llama-3.2-11b-vision-preview`)
- Update `.env.example` with Groq fields.

### 2. Create `GroqAIService`
- Location: `app/Services/GroqAIService.php`.
- Logic:
    - Call `https://api.groq.com/openai/v1/chat/completions`.
    - Use OpenAI compatible format for vision.
    - Set `temperature: 0` and `max_tokens: 1024`.

### 3. Update `AppServiceProvider`
- Add `groq` driver support to the `AIServiceInterface` binding.

### 4. Enhance `ProductResource` Action
- Implement `retry(2, ...)` logic in the `generateAIContent` action.
- This will automatically handle intermittent "Provider returned error" from OpenRouter or rate limits.

## Verification
- Unit test for `GroqAIService`.
- Manual verification in Filament UI.
