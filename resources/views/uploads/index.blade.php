@extends('layouts.app')

@section('title', 'Afbeelding uploaden')

@section('content')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Security Info Banner -->
            <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm text-blue-700">
                            <strong>Security Features Active:</strong> IDOR Protection • Private Storage • MIME Validation • File Integrity Checks
                        </p>
                    </div>
                </div>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">
                    <div class="flex">
                        <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="ml-3 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 rounded-lg p-4">
                    <div class="flex">
                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <p class="ml-3 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <!-- Upload Form Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Upload New Image</h3>
                    
                    <form action="{{ route('uploads.store') }}" method="POST" enctype="multipart/form-data" id="upload-form">
                        @csrf
                        
                        <!-- File Input -->
                        <div class="mb-4">
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                                Select Image
                            </label>
                            <div id="image-drop" class="flex items-center justify-center w-full">
                                <label for="image" id="label-image-drop" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors duration-200">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500">
                                            <span class="font-semibold">Click to upload</span> or drag and drop
                                        </p>
                                        <p class="text-xs text-gray-500">JPG or PNG (MAX. 2MB)</p>
                                        <p class="text-xs text-green-600 mt-2 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                            </svg>
                                            Securely encrypted private storage
                                        </p>
                                    </div>
                                    <input id="image" name="image" type="file" class="hidden" accept="image/jpeg,image/png" onchange="handleFileSelect(event)">
                                </label>
                            </div>
                            
                            @error('image')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Image Preview -->
                        <div id="preview-container" class="hidden mb-4">
                            <div class="border border-gray-300 rounded-lg p-4">
                                <img id="preview" class="max-w-full h-auto rounded-lg mb-3" alt="Preview">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p id="file-name" class="text-sm font-medium text-gray-900"></p>
                                        <p id="file-info" class="text-xs text-gray-500"></p>
                                    </div>
                                    <button type="button" onclick="clearPreview()" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Bar (Hidden by default) -->
                        <div id="progress-container" class="hidden mb-4">
                            <div class="bg-gray-200 rounded-full h-4 overflow-hidden">
                                <div id="progress-bar" class="bg-blue-600 h-full rounded-full transition-all duration-300 flex items-center justify-center" style="width: 0%">
                                    <span id="progress-text" class="text-xs font-semibold text-white"></span>
                                </div>
                            </div>
                            <p id="progress-status" class="text-sm text-gray-600 mt-2 text-center"></p>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submit-btn" class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-medium py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <span id="submit-text">Upload Securely</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Uploaded Images List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Your Private Uploads
                    </h3>

                    @if($uploads->count() > 0)
                        <div class="space-y-4">
                            @foreach($uploads as $upload)
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                    <div class="flex items-center space-x-4 flex-1">
                                        <img src="{{ route('uploads.show', $upload->uuid) }}" 
                                             alt="{{ $upload->original_name }}" 
                                             class="w-16 h-16 object-cover rounded border border-gray-200"
                                             loading="lazy">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">
                                                {{ $upload->original_name }}
                                            </p>
                                            <div class="flex items-center space-x-3 mt-1">
                                                <p class="text-sm text-gray-500">
                                                    {{ number_format($upload->file_size / 1024, 2) }} KB
                                                </p>
                                                <span class="text-gray-300">•</span>
                                                <p class="text-xs text-gray-400">
                                                    {{ $upload->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                            <div class="flex items-center mt-1">
                                                <svg class="w-3 h-3 text-green-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                                </svg>
                                                <p class="text-xs text-green-600 font-medium">
                                                    Private • Only you can access
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('uploads.show', $upload->uuid) }}" 
                                           target="_blank" 
                                           class="inline-flex items-center px-3 py-1.5 bg-blue-100 text-blue-700 text-xs font-medium rounded hover:bg-blue-200 transition">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View
                                        </a>
                                        <a href="{{ route('uploads.download', $upload->uuid) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-700 text-xs font-medium rounded hover:bg-green-200 transition">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                            Download
                                        </a>
                                        <form action="{{ route('uploads.destroy', $upload->uuid) }}" 
                                              method="POST" 
                                              class="inline"
                                              onsubmit="return confirm('Are you sure you want to delete this image?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 text-xs font-medium rounded hover:bg-red-200 transition">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        {{-- Pagination --}}
                        @if ($uploads->hasPages())
                            <div class="mt-8 flex justify-center">
                                <div class="px-4">
                                    {{ $uploads->links() }}
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="mt-2 text-gray-500">No uploads yet. Upload your first image above!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // File selection handler with validation
        function handleFileSelect(event) {
            const file = event.target.files[0];
            
            if (!file) {
                return;
            }
            
            // Client-side validation
            const allowedTypes = ['image/jpeg', 'image/png'];
            if (!allowedTypes.includes(file.type)) {
                alert('⚠️ Security Warning: Please select a JPG or PNG image');
                event.target.value = '';
                return;
            }
            
            const maxSize = 2 * 1024 * 1024; // 2MB
            if (file.size > maxSize) {
                alert('⚠️ File size must not exceed 2MB');
                event.target.value = '';
                return;
            }
            
            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('file-name').textContent = '📄 ' + file.name;
                document.getElementById('file-info').textContent = 
                    `Type: ${file.type} • Size: ${(file.size / 1024).toFixed(2)} KB`;
                document.getElementById('preview-container').classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
        
        // Clear preview
        function clearPreview() {
            document.getElementById('image').value = '';
            document.getElementById('preview-container').classList.add('hidden');
        }
        
        // Upload progress handler
        document.getElementById('upload-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('submit-btn');
            const submitText = document.getElementById('submit-text');
            const progressContainer = document.getElementById('progress-container');
            const progressBar = document.getElementById('progress-bar');
            const progressText = document.getElementById('progress-text');
            const progressStatus = document.getElementById('progress-status');
            
            // Disable submit button
            submitBtn.disabled = true;
            submitText.textContent = 'Uploading...';
            
            // Show progress bar
            progressContainer.classList.remove('hidden');
            progressStatus.textContent = 'Preparing upload...';
            
            // Create XMLHttpRequest for progress tracking
            const xhr = new XMLHttpRequest();
            
            // Track upload progress
            xhr.upload.addEventListener('progress', function(e) {
                if (e.lengthComputable) {
                    const percentComplete = Math.round((e.loaded / e.total) * 100);
                    progressBar.style.width = percentComplete + '%';
                    progressText.textContent = percentComplete + '%';
                    
                    if (percentComplete < 100) {
                        progressStatus.textContent = `Uploading... ${percentComplete}%`;
                    } else {
                        progressStatus.textContent = 'Processing image...';
                    }
                }
            });
            
            // Handle completion
            xhr.addEventListener('load', function() {
                if (xhr.status === 200 || xhr.status === 302) {
                    progressBar.style.width = '100%';
                    progressText.textContent = '100%';
                    progressStatus.textContent = '✓ Upload complete! Redirecting...';
                    progressBar.classList.remove('bg-blue-600');
                    progressBar.classList.add('bg-green-600');
                    
                    // Redirect after a short delay
                    setTimeout(function() {
                        window.location.href = '{{ route('uploads.index') }}';
                    }, 500);
                } else {
                    handleUploadError();
                }
            });
            
            // Handle errors
            xhr.addEventListener('error', handleUploadError);
            xhr.addEventListener('abort', handleUploadError);
            
            function handleUploadError() {
                progressBar.classList.remove('bg-blue-600');
                progressBar.classList.add('bg-red-600');
                progressStatus.textContent = '✗ Upload failed. Please try again.';
                submitBtn.disabled = false;
                submitText.textContent = 'Upload Securely';
                
                setTimeout(function() {
                    progressContainer.classList.add('hidden');
                    progressBar.style.width = '0%';
                    progressBar.classList.remove('bg-red-600');
                    progressBar.classList.add('bg-blue-600');
                }, 3000);
            }
            
            // Send the request
            xhr.open('POST', form.action);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
            xhr.send(formData);
        });
        
        // Drag and drop enhancement
        const dropZone = document.getElementById('image-drop');    
        const label = document.getElementById('label-image-drop');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                label.classList.add('!border-blue-500', '!bg-blue-50');
            }, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                label.classList.remove('!border-blue-500', '!bg-blue-50');
            }, false);
        });
        
        dropZone.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            document.getElementById('image').files = files;
            
            if (files.length > 0) {
                handleFileSelect({ target: { files: files } });
            }
        });
    </script>
@endsection