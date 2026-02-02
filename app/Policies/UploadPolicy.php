<?php

namespace App\Policies;

use App\Models\Upload;
use App\Models\User;

class UploadPolicy
{
    /**
     * Determine whether the user can view any uploads.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * SECURITY: Prevent IDOR - only owner can view
     */
    public function view(User $user, Upload $upload): bool
    {
        return $user->id === $upload->user_id;
    }

    /**
     * Determine whether the user can create uploads.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * SECURITY: Prevent unauthorized deletion
     */
    public function delete(User $user, Upload $upload): bool
    {
        return $user->id === $upload->user_id;
    }

    /**
     * SECURITY: Prevent unauthorized downloads
     */
    public function download(User $user, Upload $upload): bool
    {
        return $user->id === $upload->user_id;
    }
}
