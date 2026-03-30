<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\ImageCompressionService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageCompressionServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_it_compresses_image_to_1024px()
    {
        // Create a large dummy image (2000x1500)
        $file = UploadedFile::fake()->image('test.jpg', 2000, 1500);
        
        $service = new ImageCompressionService();
        $compressedPath = $service->compress($file, 'images');

        Storage::disk('public')->assertExists($compressedPath);
        
        // Load the compressed image and check dimensions
        $manager = new ImageManager(new Driver());
        $image = $manager->decode(Storage::disk('public')->get($compressedPath));
        
        $this->assertEquals(1024, $image->width());
        $this->assertEquals(768, $image->height()); // 1500 * (1024/2000) = 768
    }

    public function test_it_does_not_upscale_small_images()
    {
        // Create a small dummy image (500x375)
        $file = UploadedFile::fake()->image('small.jpg', 500, 375);
        
        $service = new ImageCompressionService();
        $compressedPath = $service->compress($file, 'images');

        Storage::disk('public')->assertExists($compressedPath);
        
        $manager = new ImageManager(new Driver());
        $image = $manager->decode(Storage::disk('public')->get($compressedPath));
        
        $this->assertEquals(500, $image->width());
        $this->assertEquals(375, $image->height());
    }
}
