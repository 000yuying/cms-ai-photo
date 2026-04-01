<?php

namespace App\Actions;

use App\Contracts\AIServiceInterface;
use App\DTOs\AIProductContent;
use Exception;
use Illuminate\Support\Facades\Storage;

class GenerateProductContentAction
{
    public function __construct(
        protected AIServiceInterface $aiService
    ) {}

    /**
     * 執行生成邏輯 (透過儲存路徑)
     *
     * @param  string  $storagePath  儲存於 public disk 的路徑
     *
     * @throws Exception
     */
    public function execute(string $storagePath): AIProductContent
    {
        if (! Storage::disk('public')->exists($storagePath)) {
            throw new Exception('圖片檔案不存在於儲存空間中。');
        }

        $imageData = Storage::disk('public')->get($storagePath);
        $mimeType = Storage::disk('public')->mimeType($storagePath);

        return $this->executeWithData($imageData, $mimeType);
    }

    /**
     * 執行生成邏輯 (透過原始數據)
     *
     * @throws Exception
     */
    public function executeWithData(string $imageData, string $mimeType): AIProductContent
    {
        if (empty($imageData)) {
            throw new Exception('圖片數據為空。');
        }

        if (! str_starts_with($mimeType, 'image/')) {
            throw new Exception('所選檔案不是有效的圖片格式。');
        }

        return $this->aiService->analyzeImage($imageData, $mimeType);
    }
}
