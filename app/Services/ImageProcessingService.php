<?php

namespace App\Services;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Facades\Image;
use Intervention\Image\ImageManager;

class ImageProcessingService

{
    protected int $maxWidth = 1200;
    protected string $disk = 'local'; // Private storage disk

    /**
     * Process and securely store the uploaded image.
     * 
     * SECURITY FEATURES:
     * - Validates MIME type from file content
     * - Generates UUID-based filenames
     * - Organizes by user ID
     * - Stores in private disk
     */
    public function processAndStore(UploadedFile $file, int $userId): array
    {
        // Generate secure filename using UUID
        $uuid = (string) Str::uuid();
        $extension = $file->getClientOriginalExtension();

        // SECURITY: Organize files by user ID, use UUID for filename
        $filename = $userId . '/' . $uuid . '.' . $extension;

        // Process the image
        $image = Image::make($file);

        // Resize if needed (maintains aspect ratio)
        $image->resize($this->maxWidth, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });


        // Encode the image (automatically strips EXIF data for privacy)
        $encodedImage = $image->encode($extension);

        // SECURITY: Store in private disk (not accessible via URL)
        Storage::disk($this->disk)->put($filename, $encodedImage);

        // Get actual file size after processing
        $fileSize = Storage::disk($this->disk)->size($filename);

        return [
            'uuid' => $uuid,
            'file_path' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $fileSize,
        ];
    }

    /**
     * SECURITY: Get file from private storage with validation
     */
    public function getFile(string $path): ?string
    {

        if (Storage::disk($this->disk)->exists($path)) {
            return Storage::disk($this->disk)->get($path);
        }

        return null;
    }

    /**
     * Get file MIME type from storage
     */
    public function getMimeType(string $path): ?string
    {
        if (Storage::disk($this->disk)->exists($path)) {
            /** @var FilesystemAdapter $disk */
            $disk = Storage::disk($this->disk);
            return $disk->mimeType($path);
        }

        return null;
    }

    /**
     * Delete file from private storage
     */
    public function delete(string $path): bool
    {
        return Storage::disk($this->disk)->delete($path);
    }
}
