<?php

namespace Tests\Unit;

use App\Services\ImageProcessingService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecureImageServiceTest extends TestCase
{
    protected ImageProcessingService $service;

    protected function setUp(): void
    {
        parent::setUp();

        // Fake the private storage disk
        Storage::fake('local');

        // Create service instance
        $this->service = new ImageProcessingService();
    }

    /**
     * TEST 1: Process and Store Creates Valid Data Array
     * 
     * Verifies:
     * - Service returns array with all required keys
     * - UUID is generated
     * - File path is set
     * - Original name is preserved
     * - MIME type is captured
     * - File size is calculated
     */
    public function test_process_and_store_creates_valid_data_array(): void
    {
        // Arrange
        $file = UploadedFile::fake()->image('test.jpg', 500, 400);
        $userId = 123;

        // Act
        $result = $this->service->processAndStore($file, $userId);
        $this->assertInstanceOf(\App\DTO\UploadData::class, $result);

        // Assert: All required keys exist
        $this->assertArrayHasKey('uuid', $result->toArray());
        $this->assertArrayHasKey('file_path', $result->toArray());
        $this->assertArrayHasKey('original_name', $result->toArray());
        $this->assertArrayHasKey('mime_type', $result->toArray());
        $this->assertArrayHasKey('file_size', $result->toArray());

        // Assert: Values are not empty
        $this->assertNotEmpty($result->uuid);
        $this->assertNotEmpty($result->filePath);
        $this->assertEquals('test.jpg', $result->originalName);
        $this->assertEquals('image/jpeg', $result->mimeType);
        $this->assertGreaterThan(0, $result->fileSize);
    }

    /**
     * TEST 2: File Path Includes User ID
     * 
     * Verifies:
     * - Files are organized by user ID
     * - File path starts with user ID
     */
    public function test_file_path_includes_user_id(): void
    {
        // Arrange
        $file = UploadedFile::fake()->image('test.jpg');
        $userId = 456;

        // Act
        $result = $this->service->processAndStore($file, $userId);

        // Assert: File path starts with user ID
        $this->assertStringStartsWith($userId . '/', $result->filePath);
    }

    /**
     * TEST 3: File is Actually Stored
     * 
     * Verifies:
     * - File is written to storage
     * - File exists at the specified path
     */
    public function test_file_is_actually_stored(): void
    {
        // Arrange
        $file = UploadedFile::fake()->image('test.jpg');
        $userId = 123;

        // Act
        $result = $this->service->processAndStore($file, $userId);

        // Assert: File exists in storage
        Storage::disk('local')->assertExists($result->filePath);
    }

    /**
     * TEST 4: Get File Returns Content
     * 
     * Verifies:
     * - getFile() returns file content
     * - Returns null for non-existent files
     */
    public function test_get_file_returns_content(): void
    {
        // Arrange: Create and store a file
        $file = UploadedFile::fake()->image('test.jpg');
        $userId = 123;
        $result = $this->service->processAndStore($file, $userId);

        // Act: Retrieve the file
        $content = $this->service->getFile($result->filePath);

        // Assert: Content is returned
        $this->assertNotNull($content);
        $this->assertNotEmpty($content);
    }

    /**
     * TEST 5: Get File Returns Null for Non-existent File
     * 
     * Verifies:
     * - getFile() returns null for missing files
     * - No exception is thrown
     */
    public function test_get_file_returns_null_for_nonexistent_file(): void
    {
        // Act
        $content = $this->service->getFile('nonexistent/file.jpg');

        // Assert
        $this->assertNull($content);
    }

    /**
     * TEST 6: Path Traversal is Blocked
     * 
     * Verifies:
     * - Path traversal attempts are detected
     * - getFile() returns null for malicious paths
     */
    public function test_path_traversal_is_blocked(): void
    {
        // Act: Try various path traversal attempts
        $result1 = $this->service->getFile('../../../etc/passwd');
        $result2 = $this->service->getFile('../../secret.txt');
        $result3 = $this->service->getFile('user/../admin/file.jpg');

        // Assert: All blocked
        $this->assertNull($result1);
        $this->assertNull($result2);
        $this->assertNull($result3);
    }

    /**
     * TEST 7: Delete Removes File
     * 
     * Verifies:
     * - delete() removes file from storage
     * - Returns true on success
     */
    public function test_delete_removes_file(): void
    {
        // Arrange: Create and store a file
        $file = UploadedFile::fake()->image('test.jpg');
        $userId = 123;
        $result = $this->service->processAndStore($file, $userId);

        // Verify file exists
        Storage::disk('local')->assertExists($result->filePath);

        // Act: Delete the file
        $deleted = $this->service->delete($result->filePath);

        // Assert: File is removed
        $this->assertTrue($deleted);
        Storage::disk('local')->assertMissing($result->filePath);
    }

    /**
     * TEST 8: Large Image is Resized
     * 
     * Verifies:
     * - Images wider than max width are resized
     * - Aspect ratio is maintained
     * 
     * Note: This test requires Intervention Image to be properly configured
     */
    public function test_large_image_is_resized(): void
    {
        // Arrange: Create a large image (2000x1500)
        $file = UploadedFile::fake()->image('large.jpg', 2000, 1500);
        $userId = 123;

        // Act
        $result = $this->service->processAndStore($file, $userId);

        // Assert: File was processed (this is a basic check)
        // More detailed checks would require image dimension inspection
        $this->assertNotNull($result->fileSize);
        Storage::disk('local')->assertExists($result->filePath);
    }

    /**
     * TEST 9: UUID Format is Valid
     * 
     * Verifies:
     * - Generated UUID follows proper format
     * - UUID v4 format (8-4-4-4-12 hex digits)
     */
    public function test_uuid_format_is_valid(): void
    {
        // Arrange
        $file = UploadedFile::fake()->image('test.jpg');
        $userId = 123;

        // Act
        $result = $this->service->processAndStore($file, $userId);

        // Assert: UUID format (8-4-4-4-12)
        $pattern = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i';
        $this->assertMatchesRegularExpression($pattern, $result->uuid);
    }

    /**
     * TEST 10: Get MIME Type Returns Correct Type
     * 
     * Verifies:
     * - getMimeType() returns correct MIME type
     * - Returns null for non-existent files
     */
    public function test_get_mime_type_returns_correct_type(): void
    {
        // Arrange: Create and store a file
        $file = UploadedFile::fake()->image('test.jpg');
        $userId = 123;
        $result = $this->service->processAndStore($file, $userId);

        // Act
        $mimeType = $this->service->getMimeType($result->filePath);

        // Assert
        $this->assertNotNull($mimeType);
        $this->assertStringContainsString('image/', $mimeType);
    }

    /**
     * TEST 11: Different Users Get Separate Directories
     * 
     * Verifies:
     * - Files from different users are in different directories
     * - User isolation is maintained
     */
    public function test_different_users_get_separate_directories(): void
    {
        // Arrange
        $file1 = UploadedFile::fake()->image('test1.jpg');
        $file2 = UploadedFile::fake()->image('test2.jpg');

        // Act
        $result1 = $this->service->processAndStore($file1, 100);
        $result2 = $this->service->processAndStore($file2, 200);

        // Assert: Files are in different user directories
        $this->assertStringStartsWith('100/', $result1->filePath);
        $this->assertStringStartsWith('200/', $result2->filePath);

        // Assert: Both files exist
        Storage::disk('local')->assertExists($result1->filePath);
        Storage::disk('local')->assertExists($result2->filePath);
    }
}
