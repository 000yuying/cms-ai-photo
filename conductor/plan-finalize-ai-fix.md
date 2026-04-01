# Plan: Finalize AI Product Content Generation Fix

## Objective
Finalize the fix for AI content generation in the Product resource, ensuring it works for both new and existing images, and that the API connection is stable with the correct model.

## Context
Initial attempts failed due to:
1.  **Image state mismatch**: Filament passed `TemporaryUploadedFile` for new uploads, which wasn't handled.
2.  **API Version Conflicts**: `v1` (Stable) and `v1beta` had different field support (e.g., `systemInstruction`).
3.  **Model Availability**: `gemini-1.5-flash` was not available for the specific API key in certain versions.

## Current Fix (Completed)
1.  **Refactored GeminiAIService**:
    - Switched to **v1** stable API.
    - Used **gemini-2.0-flash** (verified via `ListModels`).
    - Merged system prompt into content parts for maximum compatibility.
2.  **Patched SDK**:
    - Added `array_filter` to `GenerateContentRequest` to prevent sending empty optional fields that `v1` rejects.
3.  **Enhanced ProductResource**:
    - Added logic to handle `TemporaryUploadedFile` (reading binary data) and existing file paths.
    - Improved action argument types to avoid `TypeError`.

## Implementation Steps (Remaining)
1.  **Cleanup**: Remove debugging logs from `ProductResource.php`.
2.  **Testing**: Verify unit tests one last time.
3.  **Validation**: Manual check in Filament UI (requested from user).

## Verification
- Run `php artisan test --compact tests/Unit` to ensure all logic is sound.
- Confirm no more "Unknown name" or "Model not found" errors in `storage/logs/laravel.log`.
