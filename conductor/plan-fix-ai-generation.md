# Plan: Fix AI Generation failure for unsaved images

## Objective
Fix the "Image file does not exist in storage" error when generating AI content for a newly uploaded image that hasn't been saved to the database yet.

## Context
In Filament, `FileUpload` state can be a `TemporaryUploadedFile` before the form is submitted. The current `GenerateProductContentAction` expects a stored file path in the `public` disk.

## Proposed Changes

### 1. Update `GenerateProductContentAction`
Modify the action to handle image data directly instead of just a file path.
- Add `executeWithData(string $imageData, string $mimeType)` method.
- Update `execute(string $storagePath)` to use `executeWithData`.

### 2. Update `ProductResource.php`
Modify the `hintAction` to handle both stored paths and `TemporaryUploadedFile` objects.
- Detect the type of `$state`.
- If it's a `TemporaryUploadedFile`, read its contents and mime type.
- Call the updated action.

## Implementation Steps

1. **Modify `app/Actions/GenerateProductContentAction.php`**:
    - Update `execute` to accept a path and read it, then delegate to a new `executeWithData` method.
    - Add `executeWithData` that takes binary data and mime type.

2. **Modify `app/Filament/Resources/ProductResource.php`**:
    - Update the `hintAction` logic.
    - Import `Livewire\Features\SupportFileUploads\TemporaryUploadedFile`.
    - Handle the case where `$state` is a string (existing path) or an object (temporary file).

## Verification & Testing
1. Upload a new image in the Product resource.
2. Click "AI 自動生成文案" BEFORE saving the product.
3. Verify that AI content is generated and filled into the form.
4. Try with an already saved product and verify it still works.
