<?php

namespace App\Services;

use Gemini\Contracts\ClientContract;
use Gemini\Data\Blob;
use Gemini\Enums\MimeType;
use Exception;

class GeminiAIService
{
    public function __construct(
        protected ClientContract $client
    ) {}

    /**
     * Analyze an image and generate SEO content in Traditional Chinese and English.
     *
     * @param  string  $imageData  Binary image data
     * @param  string  $mimeType   e.g., 'image/jpeg'
     * @return array<string, array<string, string>>
     * @throws Exception
     */
    public function analyzeImage(string $imageData, string $mimeType): array
    {
        $model = $this->client->generativeModel('gemini-1.5-flash');

        $prompt = <<<PROMPT
You are a professional SEO copywriter. Analyze the provided image of a product and generate:
1. A catchy product title.
2. A SEO-friendly product description.

Output the result STRICTLY as a JSON object in the following format:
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

        $response = $model->generateContent([
            $prompt,
            new Blob(
                mimeType: MimeType::from($mimeType),
                data: base64_encode($imageData)
            )
        ]);

        $text = $response->text();
        
        // Clean the response text (sometimes Gemini adds ```json ... ```)
        $text = (string) preg_replace('/^```json\s*|\s*```$/i', '', trim($text));

        /** @var array<string, array<string, string>>|null $result */
        $result = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($result)) {
            throw new Exception("Failed to parse Gemini AI response: " . json_last_error_msg());
        }

        if (!isset($result['zh_TW']) || !isset($result['en'])) {
            throw new Exception("Gemini AI response missing required language keys.");
        }

        return $result;
    }
}
