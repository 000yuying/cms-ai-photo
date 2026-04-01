<?php

namespace App\Contracts;

use App\DTOs\AIProductContent;

interface AIServiceInterface
{
    /**
     * 分析圖片並生成商品 DTO
     */
    public function analyzeImage(string $imageData, string $mimeType): AIProductContent;
}
