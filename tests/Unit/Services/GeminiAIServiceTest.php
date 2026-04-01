<?php

namespace Tests\Unit\Services;

use App\DTOs\AIProductContent;
use App\Services\GeminiAIService;
use Gemini\Contracts\ClientContract;
use Gemini\Contracts\Resources\GenerativeModelContract;
use Gemini\Data\Content;
use Gemini\Responses\GenerativeModel\GenerateContentResponse;
use Mockery;
use Tests\TestCase;

class GeminiAIServiceTest extends TestCase
{
    public function test_it_generates_seo_content_from_image()
    {
        $mockClient = Mockery::mock(ClientContract::class);
        $mockModel = Mockery::mock(GenerativeModelContract::class);

        $jsonResponse = json_encode([
            'zh_TW' => [
                'title' => '測試商品',
                'description' => '這是一個測試商品的描述。',
            ],
            'en' => [
                'title' => 'Test Product',
                'description' => 'This is a description of the test product.',
            ],
        ]);

        $mockResponse = GenerateContentResponse::fake([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => $jsonResponse,
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $mockModel->shouldReceive('generateContent')
            ->once()
            ->withAnyArgs()
            ->andReturn($mockResponse);

        $mockClient->shouldReceive('generativeModel')->with('gemini-2.0-flash-lite')->andReturn($mockModel);
        $service = new GeminiAIService($mockClient);
        $result = $service->analyzeImage('fake-image-data', 'image/jpeg');

        $this->assertInstanceOf(AIProductContent::class, $result);
        $this->assertEquals('測試商品', $result->titles['zh_TW']);
        $this->assertEquals('Test Product', $result->titles['en']);
    }

    public function test_it_handles_invalid_json_response()
    {
        $mockClient = Mockery::mock(ClientContract::class);
        $mockModel = Mockery::mock(GenerativeModelContract::class);

        $mockResponse = GenerateContentResponse::fake([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => 'Invalid JSON',
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $mockModel->shouldReceive('generateContent')->andReturn($mockResponse);
        $mockClient->shouldReceive('generativeModel')->andReturn($mockModel);

        $service = new GeminiAIService($mockClient);

        $this->expectException(\Exception::class);
        $service->analyzeImage('fake-image-data', 'image/jpeg');
    }
}
