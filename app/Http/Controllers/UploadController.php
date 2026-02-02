<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageUploadRequest;
use App\Models\Upload;
use App\Services\ImageProcessingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class UploadController extends Controller
{
    public function __construct(
        protected ImageProcessingService $imageProcessingService
    ) {}

    /**
     * Display the upload form.
     */
    public function index(): View
    {
        // SECURITY: Only show user's own uploads
        $uploads = auth()->user()
            ->uploads()
            ->latest()
            ->get();

        return view('uploads.index', compact('uploads'));
    }

    /**
     * Handle the image upload.
     */
    public function store(ImageUploadRequest $request): RedirectResponse
    {
        $user_id = auth()->id(); // ✅ Get once
        try {
            DB::beginTransaction();

            $uploadData = $this->imageProcessingService->processAndStore(
                $request->file('image'),
                $user_id
            );

            // SECURITY: Process and store with all security measures
            $imageData = $this->imageProcessingService->processAndStore(
                $request->file('image'),
                $user_id
            );

            // Save to database
            auth()->user()->uploads()->create($uploadData->toArray());

            DB::commit();

            Log::info('Image uploaded successfully', [
                'user_id' => $user_id,
                'uuid' => $imageData->uuid
            ]);

            return redirect()
                ->route('uploads.index')
                ->with('success', 'Image uploaded successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            // Clean up file if DB insert failed
            if (isset($imageData['file_path'])) {
                $this->imageProcessingService->delete($imageData->filePath);
            }

            Log::error('Image upload failed', [
                'user_id' => $user_id,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to upload image. Please try again.');
        }
    }

    /**
     * SECURITY: Serve image through controller (no direct access)
     * 
     * This method:
     * Checks authorization (prevents IDOR)
     * Serves file with proper headers
     */
    public function show(Upload $upload): Response
    {
        $fileContent = $this->getVerifiedFile($upload, 'view');

        // SECURITY: Return with proper headers
        return response($fileContent)
            ->header('Content-Type', $upload->mime_type)
            ->header('Content-Disposition', 'inline; filename="' . addslashes($upload->original_name) . '"')
            ->header('Cache-Control', 'private, max-age=3600') // Private caching only
            ->header('X-Content-Type-Options', 'nosniff'); // Prevent MIME sniffing
    }

    /**
     * Delete an upload.
     */
    public function destroy(Upload $upload): RedirectResponse
    {
        // SECURITY: Authorization check
        Gate::authorize('delete', $upload);

        try {
            // Delete the file from storage
            $this->imageProcessingService->delete($upload->file_path);

            // delete the database record (audit trail)
            $upload->delete();

            Log::info('Image deleted', [
                'upload_id' => $upload->id,
                'user_id' => auth()->id()
            ]);

            return redirect()
                ->route('uploads.index')
                ->with('success', 'Image deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Image deletion failed', [
                'upload_id' => $upload->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Failed to delete image. Please try again.');
        }
    }

    /**
     * SECURITY: Download image with authorization
     */
    public function download(Upload $upload): Response
    {

        $fileContent = $this->getVerifiedFile($upload, 'download');

        Log::info('File downloaded', [
            'upload_id' => $upload->id,
            'user_id' => auth()->id()
        ]);

        // Return as download attachment
        return response($fileContent)
            ->header('Content-Type', $upload->mime_type)
            ->header('Content-Disposition', 'attachment; filename="' . addslashes($upload->original_name) . '"')
            ->header('X-Content-Type-Options', 'nosniff');
    }

    private function getVerifiedFile(Upload $upload, string $action)
    {
        // SECURITY: Authorization check
        Gate::authorize($action, $upload);

        $fileContent = $this->imageProcessingService->getFile($upload->file_path);

        if (!$fileContent) {
            abort(404, 'File not found');
        }
        return $fileContent;
    }
}
