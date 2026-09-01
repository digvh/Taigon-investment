<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageService
{
    protected ImageManager $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Upload and optimize an image.
     */
    public function upload(UploadedFile $file, string $path = 'products', int $width = 800, int $height = 600): string
    {
        $image = $this->imageManager->read($file);
        $image->cover($width, $height);
        $encoded = $image->toWebp(80);

        $filename = Str::random(40) . '.webp';
        $fullPath = $path . '/' . $filename;

        Storage::disk('public')->put($fullPath, (string) $encoded);

        return $fullPath;
    }

    /**
     * Delete an image from storage.
     */
    public function delete(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return false;
    }

    /**
     * Get the public URL for an image (local storage).
     * No Storage::url() calls – uses simple asset().
     */
    public function url(string $path): string
    {
        return asset('storage/' . $path);
    }
}
