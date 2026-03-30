<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_created_with_translatable_fields()
    {
        $product = Product::create([
            'title' => [
                'zh_TW' => '測試標題',
                'en' => 'Test Title',
            ],
            'seo_description' => [
                'zh_TW' => '測試描述',
                'en' => 'Test Description',
            ],
            'image_path' => 'products/test.jpg',
        ]);

        $this->assertEquals('測試標題', $product->getTranslation('title', 'zh_TW'));
        $this->assertEquals('Test Title', $product->getTranslation('title', 'en'));
        $this->assertEquals('測試描述', $product->getTranslation('seo_description', 'zh_TW'));
        $this->assertEquals('Test Description', $product->getTranslation('seo_description', 'en'));
    }

    public function test_it_falls_back_to_en_if_translation_missing()
    {
        $product = Product::create([
            'title' => [
                'en' => 'Fallback Title',
            ],
            'seo_description' => [
                'en' => 'Fallback Description',
            ],
        ]);

        // Laravel app locale is zh_TW by default in our .env
        $this->assertEquals('Fallback Title', $product->getTranslation('title', 'zh_TW'));
    }
}
