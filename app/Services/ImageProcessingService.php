<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ImageProcessingService
{
    protected int $maxWidth = 1200;

    /**
     * Process and store the uploaded image.
     *
     * @param UploadedFile $file
     * @return array{path: string, original_name: string, size: int}
     */
    public function processAndStore(UploadedFile $file): array
    {
        // Get original name and generate unique filename
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . uniqid() . '.' . $extension;

        // Process the image (resize if needed)
        $image = Image::make($file);

        // Resize if width exceeds max width, maintaining aspect ratio
        if ($image->width() > $this->maxWidth) {
            $image->resize($this->maxWidth, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
        }

        // Encode the image
        $encodedImage = $image->encode($extension);

        // Store the processed image
        $path = 'uploads/' . $filename;
        Storage::disk('public')->put($path, $encodedImage);

        // Get the file size
        $fileSize = Storage::disk('public')->size($path);

        return [
            'path' => $path,
            'original_name' => $originalName,
            'size' => $fileSize,
        ];
    }

    /**
     * Delete an image from storage.
     *
     * @param string $path
     * @return bool
     */
    public function delete(string $path): bool
    {
        return Storage::disk('public')->delete($path);
    }
}
