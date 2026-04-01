<?php

namespace Tests\Unit\Services;

use App\DTOs\AIProductContent;
use App\Services\OpenRouterAIService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OpenRouterAIServiceTest extends TestCase
{
    public function test_it_generates_content_successfully()
    {
        Http::fake([
            'openrouter.ai/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => json_encode([
                                'zh_TW' => ['title' => '中文標題', 'description' => '中文描述'],
                                'en' => ['title' => 'English Title', 'description' => 'English Description'],
                            ])
                        ]
                    ]
                ]
            ], 200)
        ]);

        $service = new OpenRouterAIService('fake-key', 'fake-model');
        $result = $service->analyzeImage('fake-image', 'image/jpeg');

        $this->assertInstanceOf(AIProductContent::class, $result);
        $this->assertEquals('中文標題', $result->titles['zh_TW']);
        $this->assertEquals('English Title', $result->titles['en']);
    }

    public function test_it_handles_api_errors()
    {
        Http::fake([
            'openrouter.ai/*' => Http::response([
                'error' => ['message' => 'Invalid API Key']
            ], 401)
        ]);

        $service = new OpenRouterAIService('invalid-key', 'fake-model');

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('OpenRouter API 請求失敗');

        $service->analyzeImage('fake-image', 'image/jpeg');
    }

    public function test_it_handles_invalid_json_response()
    {
        Http::fake([
            'openrouter.ai/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Not a JSON string'
                        ]
                    ]
                ]
            ], 200)
        ]);

        $service = new OpenRouterAIService('fake-key', 'fake-model');

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('AI 回傳的 JSON 格式無效');

        $service->analyzeImage('fake-image', 'image/jpeg');
    }
}
