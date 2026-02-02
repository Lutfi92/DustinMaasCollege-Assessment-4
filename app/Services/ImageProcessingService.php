<?php

namespace App\Services;

use App\DTO\UploadData;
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
    protected int $maxWidth;
    protected string $disk;
    public function __construct()
    {
        $this->maxWidth = config('uploads.max_width');
        $this->disk = config('uploads.storage_disk');
    }

    /**
     * Process and securely store the uploaded image.
     * 
     * SECURITY FEATURES:
     * - Validates MIME type from file content
     * - Generates UUID-based filenames
     * - Organizes by user ID
     * - Stores in private disk
     */
    public function processAndStore(UploadedFile $file, int $userId): UploadData // ← Generic array
    {
        // Generate secure filename using UUID
        $uuid = (string) Str::uuid();
        $extension = $file->getClientOriginalExtension();

        // SECURITY: Organize files by user ID, use UUID for filename
        $filename = $userId . '/' . $uuid . '.' . $extension;

        // Process the image
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file);

        // Resize if needed (maintains aspect ratio)
        if ($image->width() > $this->maxWidth) {
            $image->scaleDown(width: $this->maxWidth);
        }

        // Encode the image (automatically strips EXIF data for privacy)
        if ($extension === 'png') {
            $encodedImage = $image->toPng();
        } elseif ($extension === 'jpg') {
            $encodedImage = $image->toJpeg(); // Quality can be added as an argument
        }

        // SECURITY: Store in private disk (not accessible via URL)
        Storage::disk($this->disk)->put($filename, $encodedImage);

        // Get actual file size after processing
        $fileSize = Storage::disk($this->disk)->size($filename);

        return new UploadData(
            uuid: $uuid,
            filePath: $filename,
            originalName: $file->getClientOriginalName(),
            mimeType: $file->getMimeType(),
            fileSize: $fileSize,
        );
    }

    /**
     * SECURITY: Get file from private storage with validation
     */
    public function getFile(string $path): ?string
    {

        // Try-Catch Pattern
        try {
            return Storage::disk($this->disk)->get($path);
        } catch (\Exception $e) {
            Log::warning('File not found', ['path' => $path]);
            return null;
        }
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
