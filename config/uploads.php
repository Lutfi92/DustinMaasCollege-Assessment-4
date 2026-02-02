<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Upload Configuration
    |--------------------------------------------------------------------------
    */

    'max_width' => env('UPLOAD_MAX_WIDTH', 1200),
    'max_file_size' => env('UPLOAD_MAX_SIZE_KB', 2048), // 2MB
    'allowed_mimes' => ['image/jpeg', 'image/png'],
    'allowed_extensions' => ['jpg', 'jpeg', 'png'],
    'storage_disk' => env('UPLOAD_STORAGE_DISK', 'local'),
    'image_quality' => env('UPLOAD_IMAGE_QUALITY', 85),
];
