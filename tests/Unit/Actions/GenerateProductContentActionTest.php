<?php

namespace Tests\Unit\Actions;

use App\Actions\GenerateProductContentAction;
use App\Contracts\AIServiceInterface;
use App\DTOs\AIProductContent;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class GenerateProductContentActionTest extends TestCase
{
    public function test_execute_with_data_success()
    {
        $mockAI = Mockery::mock(AIServiceInterface::class);
        $mockAI->shouldReceive('analyzeImage')
            ->once()
            ->with('binary-data', 'image/jpeg')
            ->andReturn(new AIProductContent(
                titles: ['zh_TW' => '標題', 'en' => 'Title'],
                descriptions: ['zh_TW' => '描述', 'en' => 'Description']
            ));

        $action = new GenerateProductContentAction($mockAI);
        $result = $action->executeWithData('binary-data', 'image/jpeg');

        $this->assertEquals('標題', $result->titles['zh_TW']);
    }

    public function test_execute_with_data_fails_on_non_image_mime()
    {
        $mockAI = Mockery::mock(AIServiceInterface::class);
        $action = new GenerateProductContentAction($mockAI);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('所選檔案不是有效的圖片格式。');

        $action->executeWithData('data', 'text/plain');
    }

    public function test_execute_with_path_success()
    {
        Storage::fake('public');
        Storage::disk('public')->put('test.jpg', 'binary-content');

        $mockAI = Mockery::mock(AIServiceInterface::class);
        $mockAI->shouldReceive('analyzeImage')
            ->once()
            ->andReturn(new AIProductContent(
                titles: ['zh_TW' => '標題', 'en' => 'Title'],
                descriptions: ['zh_TW' => '描述', 'en' => 'Description']
            ));

        $action = new GenerateProductContentAction($mockAI);
        $result = $action->execute('test.jpg');

        $this->assertEquals('標題', $result->titles['zh_TW']);
    }
}
