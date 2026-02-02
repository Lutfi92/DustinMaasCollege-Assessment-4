<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageUploadRequest;
use App\Models\Upload;
use App\Services\ImageProcessingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UploadController extends Controller
{
    public function __construct(
        protected ImageProcessingService $imageProcessingService
    ) {}

    /**
     * Display the upload form.
     */
    public function create(): View
    {
        $uploads = auth()->user()->uploads()->latest()->get();

        return view('uploads.create', compact('uploads'));
    }

    /**
     * Handle the image upload.
     */
    public function store(ImageUploadRequest $request): RedirectResponse
    {
        try {
            // Process and store the image
            $imageData = $this->imageProcessingService->processAndStore(
                $request->file('image')
            );

            // Save to database
            auth()->user()->uploads()->create([
                'file_path' => $imageData['path'],
                'original_name' => $imageData['original_name'],
                'file_size' => $imageData['size'],
            ]);

            return redirect()
                ->route('uploads.create')
                ->with('success', 'Afbeelding succesvol geüpload!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Het uploaden van de afbeelding is mislukt. Probeer het opnieuw.');
        }
    }

    /**
     * Delete an upload.
     */
    public function destroy(Upload $upload): RedirectResponse
    {
        // Ensure user owns the upload
        if ($upload->user_id !== auth()->id()) {
            abort(403);
        }

        try {
            // Delete the file from storage
            $this->imageProcessingService->delete($upload->file_path);

            // Delete the database record
            $upload->delete();

            return redirect()
                ->route('uploads.create')
                ->with('success', 'Afbeelding succesvol verwijderd!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Het verwijderen van de afbeelding is mislukt. Probeer het opnieuw.');
        }
    }
}
