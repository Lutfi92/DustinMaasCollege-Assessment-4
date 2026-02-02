<?php
// Create app/DTO/UploadData.php
namespace App\DTO;

class UploadData
{
    public function __construct(
        public readonly string $uuid,
        public readonly string $filePath,
        public readonly string $originalName,
        public readonly string $mimeType,
        public readonly int $fileSize,
    ) {}

    public function toArray(): array
    {
        return [
            'uuid' => $this->uuid,
            'file_path' => $this->filePath,
            'original_name' => $this->originalName,
            'mime_type' => $this->mimeType,
            'file_size' => $this->fileSize,
        ];
    }
}
