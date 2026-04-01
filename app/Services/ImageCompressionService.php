<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageCompressionService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Compress the image to a maximum dimension of 1024px and store it.
     *
     * @param  UploadedFile  $file
     * @param  string  $path
     * @param  int  $maxDimension
     * @return string  The stored path
     */
    public function compress(UploadedFile $file, string $path, int $maxDimension = 1024): string
    {
        $image = $this->manager->decode($file->getRealPath());

        // Use scaleDown to only scale if it's larger than the max dimension
        $image->scaleDown(
            width: $image->width() > $image->height() ? $maxDimension : null,
            height: $image->height() >= $image->width() ? $maxDimension : null
        );

        $filename = $file->hashName();
        $fullPath = $path . '/' . $filename;

        // Encode as JPEG with 80 quality
        Storage::disk('public')->put($fullPath, (string) $image->encodeUsingMediaType('image/jpeg', 80));

        return $fullPath;
    }

    /**
     * Compress the image data to a maximum dimension and return the binary data.
     */
    public function compressToData(mixed $file, int $maxDimension = 1024): string
    {
        $path = $file instanceof UploadedFile ? $file->getRealPath() : $file;
        $image = $this->manager->decode($path);

        $image->scaleDown(
            width: $image->width() > $image->height() ? $maxDimension : null,
            height: $image->height() >= $image->width() ? $maxDimension : null
        );

        return (string) $image->encodeUsingMediaType('image/jpeg', 70); // Quality 70 for AI processing
    }
}
