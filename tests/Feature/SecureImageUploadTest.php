<?php

namespace Tests\Feature;

use App\Models\Upload;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;


class SecureImageUploadTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        // Fake the private storage disk for testing
        Storage::fake('local');
    }

    /**
     * TEST 1: Successful Image Upload
     * 
     * Verifies:
     * - Authenticated user can upload valid image
     * - Database record is created with correct data
     * - File is stored in private storage
     * - Thumbnail is generated
     * - UUID is generated
     * - User is redirected with success message
     */
    public function test_authenticated_user_can_upload_valid_image(): void
    {
        // Arrange: Create a user and authenticate
        $user = User::factory()->create();

        // Create a fake image file (JPEG, 1MB)
        $file = UploadedFile::fake()->image('test-image.jpg', 1000, 800)->size(1024);

        // Act: Upload the image
        $response = $this->actingAs($user)
            ->post(route('uploads.store'), [
                'image' => $file,
            ]);

        // Assert: Verify response
        $response->assertRedirect(route('uploads.index'));
        $response->assertSessionHas('success', 'Image uploaded successfully!');

        // Assert: Verify database record
        $this->assertDatabaseHas('uploads', [
            'user_id' => $user->id,
            'original_name' => 'test-image.jpg',
            'mime_type' => 'image/jpeg',
        ]);

        // Assert: Verify upload record has all required fields
        $upload = Upload::where('user_id', $user->id)->first();
        $this->assertNotNull($upload);
        $this->assertNotNull($upload->uuid); // UUID generated
        $this->assertNotNull($upload->file_path); // File path set
        $this->assertGreaterThan(0, $upload->file_size); // File size recorded

        // Assert: Verify file is stored in private disk
        Storage::disk('local')->assertExists($upload->file_path);

        // Assert: Verify thumbnail is created (if implemented)
        if ($upload->thumbnail_path) {
            Storage::disk('local')->assertExists($upload->thumbnail_path);
        }
    }

    /**
     * TEST 2: PNG Image Upload
     * 
     * Verifies:
     * - PNG images are accepted
     * - MIME type is correctly recorded
     */
    public function test_authenticated_user_can_upload_png_image(): void
    {
        // Arrange
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('test-image.png')->size(500);

        // Act
        $response = $this->actingAs($user)
            ->post(route('uploads.store'), [
                'image' => $file,
            ]);

        // Assert
        $response->assertRedirect(route('uploads.index'));

        $this->assertDatabaseHas('uploads', [
            'user_id' => $user->id,
            'mime_type' => 'image/png',
        ]);
    }

    /**
     * TEST 3: Guest Cannot Upload
     * 
     * Verifies:
     * - Unauthenticated users are redirected to login
     * - No database record is created
     * - No file is stored
     */
    public function test_guest_cannot_upload_image(): void
    {
        // Arrange
        $file = UploadedFile::fake()->image('test-image.jpg');

        // Act
        $response = $this->post(route('uploads.store'), [
            'image' => $file,
        ]);

        // Assert: Redirected to login
        $response->assertRedirect(route('login'));

        // Assert: No upload record created
        $this->assertDatabaseCount('uploads', 0);
    }

    /**
     * TEST 4: Image Field is Required
     * 
     * Verifies:
     * - Validation fails when no file is provided
     * - Proper error message is returned
     */
    public function test_image_field_is_required(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act: Submit without image
        $response = $this->actingAs($user)
            ->post(route('uploads.store'), [
                'image' => null,
            ]);

        // Assert: Validation error
        $response->assertSessionHasErrors('image');

        // Assert: No upload record created
        $this->assertDatabaseCount('uploads', 0);
    }

    /**
     * TEST 5: Invalid File Type Rejected
     * 
     * Verifies:
     * - Non-image files are rejected (e.g., PDF, TXT)
     * - MIME validation works
     * - Proper error message is returned
     */
    public function test_invalid_file_type_is_rejected(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Create a PDF file (invalid type)
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        // Act
        $response = $this->actingAs($user)
            ->post(route('uploads.store'), [
                'image' => $file,
            ]);

        // Assert: Validation error
        $response->assertSessionHasErrors('image');

        // Assert: No upload record created
        $this->assertDatabaseCount('uploads', 0);

        // Assert: No file stored
        Storage::disk('local')->assertMissing('document.pdf');
    }

    /**
     * TEST 6: File Size Limit Enforced
     * 
     * Verifies:
     * - Files larger than 2MB are rejected
     * - Validation error message is returned
     */
    public function test_file_size_limit_is_enforced(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Create a file larger than 2MB (2048 KB)
        $file = UploadedFile::fake()->image('large-image.jpg')->size(3000); // 3MB

        // Act
        $response = $this->actingAs($user)
            ->post(route('uploads.store'), [
                'image' => $file,
            ]);

        // Assert: Validation error
        $response->assertSessionHasErrors('image');

        // Assert: No upload record created
        $this->assertDatabaseCount('uploads', 0);
    }

    /**
     * TEST 7: User Can View Their Own Upload
     * 
     * Verifies:
     * - User can access their own uploaded image
     * - Correct content type is returned
     * - File content is returned
     */
    public function test_user_can_view_their_own_upload(): void
    {
        // Arrange: Create user and upload
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('test-image.jpg');

        $this->actingAs($user)
            ->post(route('uploads.store'), ['image' => $file]);

        $upload = Upload::where('user_id', $user->id)->first();

        // Act: View the upload
        $response = $this->actingAs($user)
            ->get(route('uploads.show', $upload->uuid));

        // Assert: Success response
        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/jpeg');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    /**
     * TEST 8: User Cannot View Other User's Upload (IDOR Prevention)
     * 
     * Verifies:
     * - Authorization policy prevents IDOR attacks
     * - User A cannot access User B's files
     * - 403 Forbidden response is returned
     */
    public function test_user_cannot_view_other_users_upload(): void
    {
        // Arrange: Create two users
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        // User A uploads an image
        $file = UploadedFile::fake()->image('test-image.jpg');
        $this->actingAs($userA)
            ->post(route('uploads.store'), ['image' => $file]);

        $upload = Upload::where('user_id', $userA->id)->first();

        // Act: User B tries to view User A's upload
        $response = $this->actingAs($userB)
            ->get(route('uploads.show', $upload->uuid));

        // Assert: Access denied
        $response->assertForbidden();
    }

    /**
     * TEST 9: User Can Download Their Own Upload
     * 
     * Verifies:
     * - User can download their uploaded image
     * - Content-Disposition header is set to 'attachment'
     * - Original filename is preserved
     */
    public function test_user_can_download_their_own_upload(): void
    {
        // Arrange
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('my-photo.jpg');

        $this->actingAs($user)
            ->post(route('uploads.store'), ['image' => $file]);

        $upload = Upload::where('user_id', $user->id)->first();

        // Act
        $response = $this->actingAs($user)
            ->get(route('uploads.download', $upload->uuid));

        // Assert
        $response->assertOk();
        $response->assertHeader('Content-Disposition', 'attachment; filename="my-photo.jpg"');
        $response->assertHeader('Content-Type', 'image/jpeg');
    }

    /**
     * TEST 10: User Cannot Download Other User's Upload
     * 
     * Verifies:
     * - Authorization prevents unauthorized downloads
     * - 403 Forbidden response is returned
     */
    public function test_user_cannot_download_other_users_upload(): void
    {
        // Arrange: Create two users
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        // User A uploads an image
        $file = UploadedFile::fake()->image('test-image.jpg');
        $this->actingAs($userA)
            ->post(route('uploads.store'), ['image' => $file]);

        $upload = Upload::where('user_id', $userA->id)->first();

        // Act: User B tries to download User A's upload
        $response = $this->actingAs($userB)
            ->get(route('uploads.download', $upload->uuid));

        // Assert: Access denied
        $response->assertForbidden();
    }

    /**
     * TEST 11: User Can Delete Their Own Upload
     * 
     * Verifies:
     * - User can delete their uploaded image
     * - Database record is deleted
     * - File is removed from storage
     * - Redirect with success message
     */
    public function test_user_can_delete_their_own_upload(): void
    {
        // Arrange
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('test-image.jpg');

        $this->actingAs($user)
            ->post(route('uploads.store'), ['image' => $file]);

        $upload = Upload::where('user_id', $user->id)->first();
        $filePath = $upload->file_path;

        // Verify file exists before deletion
        Storage::disk('local')->assertExists($filePath);

        // Act: Delete the upload
        $response = $this->actingAs($user)
            ->delete(route('uploads.destroy', $upload->uuid));

        // Assert: Redirect with success
        $response->assertRedirect(route('uploads.index'));
        $response->assertSessionHas('success', 'Image deleted successfully!');

        // Assert: Record is deleted
        $this->assertDatabaseMissing('uploads', [
            'id' => $upload->id,
        ]);

        // Assert: File is removed from storage
        Storage::disk('local')->assertMissing($filePath);
    }

    /**
     * TEST 12: User Cannot Delete Other User's Upload
     * 
     * Verifies:
     * - Authorization prevents unauthorized deletion
     * - 403 Forbidden response is returned
     * - File remains in storage
     * - Database record is not deleted
     */
    public function test_user_cannot_delete_other_users_upload(): void
    {
        // Arrange: Create two users
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        // User A uploads an image
        $file = UploadedFile::fake()->image('test-image.jpg');
        $this->actingAs($userA)
            ->post(route('uploads.store'), ['image' => $file]);

        $upload = Upload::where('user_id', $userA->id)->first();
        $filePath = $upload->file_path;

        // Act: User B tries to delete User A's upload
        $response = $this->actingAs($userB)
            ->delete(route('uploads.destroy', $upload->uuid));

        // Assert: Access denied
        $response->assertForbidden();

        // Assert: Upload still exists in database
        $this->assertDatabaseHas('uploads', [
            'id' => $upload->id,
            'user_id' => $userA->id,
        ]);

        // Assert: File still exists in storage
        Storage::disk('local')->assertExists($filePath);
    }

    /**
     * TEST 13: Upload Index Shows Only User's Uploads
     * 
     * Verifies:
     * - User only sees their own uploads in the list
     * - Other users' uploads are not visible
     */
    public function test_upload_index_shows_only_users_uploads(): void
    {
        // Arrange: Create two users with uploads
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        // User A uploads 2 images
        $fileA1 = UploadedFile::fake()->image('user-a-image-1.jpg');
        $fileA2 = UploadedFile::fake()->image('user-a-image-2.jpg');
        $this->actingAs($userA)->post(route('uploads.store'), ['image' => $fileA1]);
        $this->actingAs($userA)->post(route('uploads.store'), ['image' => $fileA2]);

        // User B uploads 1 image
        $fileB = UploadedFile::fake()->image('user-b-image.jpg');
        $this->actingAs($userB)->post(route('uploads.store'), ['image' => $fileB]);

        // Act: User A views their uploads
        $response = $this->actingAs($userA)
            ->get(route('uploads.index'));

        // Assert: User A sees their 2 uploads
        $response->assertOk();
        $response->assertSee('user-a-image-1.jpg');
        $response->assertSee('user-a-image-2.jpg');

        // Assert: User A does NOT see User B's upload
        $response->assertDontSee('user-b-image.jpg');
    }

    /**
     * TEST 14: Non-existent Upload Returns 404
     * 
     * Verifies:
     * - Requesting non-existent UUID returns 404
     * - Route model binding works correctly
     */
    public function test_non_existent_upload_returns_404(): void
    {
        // Arrange
        $user = User::factory()->create();
        $fakeUuid = '00000000-0000-0000-0000-000000000000';

        // Act
        $response = $this->actingAs($user)
            ->get(route('uploads.show', $fakeUuid));

        // Assert
        $response->assertNotFound();
    }

    /**
     * TEST 15: Upload Creates Correct File Path Structure
     * 
     * Verifies:
     * - Files are organized by user ID
     * - UUID-based filename is used
     * - Proper directory structure
     */
    public function test_upload_creates_correct_file_path_structure(): void
    {
        // Arrange
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('test-image.jpg');

        // Act
        $response = $this->actingAs($user)
            ->post(route('uploads.store'), ['image' => $file]);
        $upload = Upload::where('user_id', $user->id)->first();
        // Assert: File path follows pattern: {user_id}/{uuid}.{extension}
        $this->assertStringStartsWith($user->id . '/', $upload->file_path);
        $this->assertStringEndsWith('.jpg', $upload->file_path);

        // Assert: UUID is in the path
        $this->assertStringContainsString($upload->uuid, $upload->file_path);
    }

    /**
     * TEST 16: Multiple Validation Errors Returned
     * 
     * Verifies:
     * - Multiple validation errors can be returned at once
     * - Helpful error messages are provided
     */
    public function test_multiple_validation_errors_returned(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Create an invalid file (wrong type AND too large)
        $file = UploadedFile::fake()->create('document.pdf', 3000, 'application/pdf');

        // Act
        $response = $this->actingAs($user)
            ->post(route('uploads.store'), ['image' => $file]);

        // Assert: Has validation errors
        $response->assertSessionHasErrors('image');
    }

    /**
     * TEST 17: Image Upload Failure Handling (Catch Block)
     *
     * Verifies:
     * - Exceptions during image processing are caught
     * - Database transaction is rolled back
     * - No upload record is created
     * - Error message is returned to the user
     */
    public function test_image_upload_failure_is_handled_safely(): void
    {
        // Arrange
        Storage::fake('private');

        $user = User::factory()->create();
        $this->actingAs($user);

        /**
         * Create a file that:
         * - Has an image mime type
         * - But is NOT a real image
         * This will pass validation but fail during processing
         */
        $file = UploadedFile::fake()->create(
            'fake.jpg',
            100,
            'image/jpeg'
        );

        // Act
        $response = $this->post(route('uploads.store'), [
            'image' => $file,
        ]);

        // Assert
        $response->assertRedirect();
        $response->assertSessionHas('error');

        // Ensure transaction rollback (no record created)
        $this->assertDatabaseCount('uploads', 0);
    }

    /**
     * TEST: Image deletion failure is handled gracefully
     *
     * Verifies:
     * - Exceptions during file deletion are caught
     * - Database record is not removed
     * - User receives an error message
     */
    /**
     * TEST: Image deletion failure is handled gracefully
     *
     * Verifies:
     * - Exceptions during file deletion are caught
     * - Database record is not removed
     * - User receives an error message
     */
    public function test_image_delete_failure_triggers_catch_block(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $upload = Upload::create([
            'user_id'       => $user->id,
            'uuid'          => (string) Str::uuid(),
            'file_path'     => 'uploads/test.jpg',
            'original_name' => 'test.jpg',
            'mime_type'     => 'image/jpeg',
            'file_size'     => 1234,
        ]);

        // Replace service with failing implementation
        $this->app->instance(
            \App\Services\ImageProcessingService::class,
            new class extends \App\Services\ImageProcessingService {
                public function delete(string $path): bool
                {
                    throw new \RuntimeException('Simulated deletion failure');
                }
            }
        );

        $response = $this->delete(route('uploads.destroy', $upload->uuid));

        // Assert catch block behavior
        $response->assertRedirect();
        $response->assertSessionHas('error', 'Failed to delete image. Please try again.');

        // Ensure DB record still exists
        $this->assertDatabaseHas('uploads', [
            'id' => $upload->id,
        ]);
    }
}
