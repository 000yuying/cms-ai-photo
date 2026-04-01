<?php

namespace Tests\Feature\Filament;

use App\Actions\GenerateProductContentAction;
use App\Contracts\AIServiceInterface;
use App\DTOs\AIProductContent;
use App\Filament\Resources\ProductResource;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class ProductResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $user = User::factory()->create();
        $this->actingAs($user);
        
        Storage::fake('public');
    }

    public function test_ai_content_generation_success()
    {
        $mockAction = Mockery::mock(GenerateProductContentAction::class);
        $mockAction->shouldReceive('executeWithData')
            ->once()
            ->andReturn(new AIProductContent(
                titles: ['zh_TW' => 'AI 商品標題', 'en' => 'AI English Title'],
                descriptions: ['zh_TW' => 'AI 商品描述', 'en' => 'AI English Description']
            ));

        $this->app->instance(GenerateProductContentAction::class, $mockAction);

        $file = UploadedFile::fake()->image('test.jpg');

        // Testing a hint action in Filament is done by triggering the action on the component
        // Since it's a hintAction on the FileUpload component, we use the specific Filament test helper
        Livewire::test(ProductResource\Pages\CreateProduct::class)
            ->fillForm([
                'image_path' => $file,
            ])
            ->callAction('generateAIContent')
            ->assertFormSet([
                'title.zh_TW' => 'AI 商品標題',
                'seo_description.zh_TW' => 'AI 商品描述',
                'title.en' => 'AI English Title',
                'seo_description.en' => 'AI English Description',
            ]);
    }

    public function test_ai_content_generation_fails_when_no_image()
    {
        Livewire::test(ProductResource\Pages\CreateProduct::class)
            ->callAction('generateAIContent')
            ->assertNotified('請先上傳圖片');
    }

    public function test_ai_content_generation_fails_on_api_error()
    {
        $mockAction = Mockery::mock(GenerateProductContentAction::class);
        $mockAction->shouldReceive('executeWithData')
            ->andThrow(new \Exception('API Error'));

        $this->app->instance(GenerateProductContentAction::class, $mockAction);

        $file = UploadedFile::fake()->image('test.jpg');

        Livewire::test(ProductResource\Pages\CreateProduct::class)
            ->fillForm(['image_path' => $file])
            ->callAction('generateAIContent')
            ->assertNotified('生成失敗');
    }
}
