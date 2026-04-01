<?php

namespace App\Services;

use App\Contracts\AIServiceInterface;
use App\DTOs\AIProductContent;
use Exception;
use Gemini\Contracts\ClientContract;
use Gemini\Data\Blob;
use Gemini\Data\Content;
use Gemini\Data\Part;
use Gemini\Enums\MimeType;

class GeminiAIService implements AIServiceInterface
{
    public function __construct(
        protected ClientContract $client
    ) {}

    /**
     * 分析圖片並生成商品 DTO
     */
    public function analyzeImage(string $imageData, string $mimeType): AIProductContent
    {
        $model = $this->client->generativeModel('gemini-2.0-flash-lite');

        try {
            $response = $model->generateContent(
                $this->getPrompt(),
                new Blob(
                    mimeType: MimeType::from($mimeType),
                    data: base64_encode($imageData)
                ),
            );
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'Quota exceeded')) {
                throw new Exception('AI 服務配額已達上限（Free Tier 限制）。請稍候再試，或檢查 Google AI Studio 的帳單設定。');
            }

            if (str_contains($e->getMessage(), 'not found')) {
                throw new Exception('找不到指定的 AI 模型 (gemini-2.0-flash-lite)。請確認您的 API 金鑰權限。');
            }

            throw new Exception('AI 生成過程中發生錯誤：' . $e->getMessage());
        }


        $text = $response->text();
        $text = (string) preg_replace('/^```json\s*|\s*```$/i', '', trim($text));

        $result = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($result)) {
            throw new Exception('無法解析 AI 回傳內容: '.json_last_error_msg());
        }

        return AIProductContent::fromArray($result);
    }

    /**
     * 定義 AI 提示詞
     */
    protected function getPrompt(): string
    {
        return <<<'PROMPT'
你是一位專業的電子商務 SEO 文案撰寫員。請分析提供的商品圖片並生成：
1. 一個吸引人的商品標題。
2. 一段符合 SEO 的商品描述。

請嚴格以 JSON 格式輸出結果，格式如下：
{
    "zh_TW": {
        "title": "繁體中文標題",
        "description": "繁體中文 SEO 描述"
    },
    "en": {
        "title": "English Title",
        "description": "English SEO Description"
    }
}
PROMPT;
    }
}
