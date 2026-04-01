<?php

namespace App\Services;

use App\Contracts\AIServiceInterface;
use App\DTOs\AIProductContent;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenRouterAIService implements AIServiceInterface
{
    public function __construct(
        protected string $apiKey,
        protected string $model
    ) {}

    /**
     * 分析圖片並生成商品 DTO
     */
    public function analyzeImage(string $imageData, string $mimeType): AIProductContent
    {
        $base64Image = base64_encode($imageData);
        $dataUrl = "data:image/jpeg;base64,{$base64Image}";

        $referer = config('app.url');
        if (str_contains($referer, 'localhost')) {
            $referer = 'https://ai-photo-generator.com';
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'HTTP-Referer' => $referer,
                'X-Title' => config('app.name', 'AI Photo App'),
            ])->timeout(60)->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => $this->getPrompt(),
                            ],
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => $dataUrl,
                                ],
                            ],
                        ],
                    ],
                ],
                'max_tokens' => 1024,
                'temperature' => 0.0,
            ]);

            if ($response->failed()) {
                $errorData = $response->json();
                $errorMessage = $errorData['error']['message'] ?? $response->body();
                throw new Exception('OpenRouter API 請求失敗：' . $errorMessage);
            }

            $content = $response->json()['choices'][0]['message']['content'] ?? '';
            
            if (empty($content)) {
                throw new Exception('AI 回傳內容為空。');
            }

            $text = trim($content);
            if (preg_match('/```json\s*(.*?)\s*```/is', $text, $matches)) {
                $text = $matches[1];
            } else {
                $text = (string) preg_replace('/^```json\s*|\s*```$/i', '', $text);
            }
            
            $result = json_decode($text, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($result)) {
                Log::error('AI Invalid JSON raw content: ' . $content);
                throw new Exception('AI 回傳的 JSON 格式無效。');
            }

            return new AIProductContent(
                titles: [
                    'zh_TW' => $result['zh_TW']['title'] ?? $result['title_zh'] ?? '',
                    'en' => $result['en']['title'] ?? $result['title_en'] ?? '',
                ],
                descriptions: [
                    'zh_TW' => $result['zh_TW']['description'] ?? $result['description_zh'] ?? '',
                    'en' => $result['en']['description'] ?? $result['description_en'] ?? '',
                ]
            );

        } catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    protected function getPrompt(): string
    {
        return <<<PROMPT
你是一位專業的電子商務 SEO 文案撰寫員。請分析提供的商品圖片並**僅以 JSON 格式**回傳結果。
請確保輸出是一個有效的 JSON 物件，不要包含額外的說明文字。

格式要求如下：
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
