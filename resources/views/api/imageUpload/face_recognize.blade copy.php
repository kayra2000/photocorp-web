@extends('api.layout.app')
@section('content')

<div class="page-header">
    <div class="page-block">
        <div class="row d-flex align-items-center">
            <div class="col-md-12 col-lg-12  col-sm-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
            @include('api.layout.alerts')
            <div class="row align-items-center">
                <div class="col-md-4">
                    <h5 class="card-title m-0 text-primary">{{ $breadcrumbTitle }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card">
                <div class="card-body">
                    <div class="container">
                        <!-- ✅ Upload Box -->
                        <h4 class="mb-4">Upload Image</h4>
                        <div class="row">
                            <div class="col-md-6 text-end">
                                <!-- ✅ Camera Button  -->
                                <button id="openCameraBtn" class="btn btn-outline-primary btn-sm mb-3">
                                    <i class="fas fa-camera"></i> Open Camera
                                </button>
                                <div id="drop-area" class="drop-zone border border-primary rounded p-5 text-center">
                                    <div  style="cursor:pointer;">
                                        <svg id="upload-icon" xmlns="http://www.w3.org/2000/svg" width="64" height="64"
                                            fill="#0d6efd" class="bi bi-cloud-arrow-up mb-3" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M7.646 5.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708l2-2z" />
                                            <path
                                                d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z" />
                                        </svg>
                                        <p class="text-muted">Drag & drop your image here<br>or click the icon to browse</p>
                                    </div>
                                    <input type="file" id="fileInput" name="image[]" accept="image/*" class="d-none" multiple>

                                </div>
                            </div>

                            <!-- ✅ Preview Section -->
                            <div class="col-md-6 d-flex align-items-center justify-content-center">
                                <div id="preview-section" class="position-relative d-inline-block">
                                    <img id="preview" src="" class="rounded d-none" alt="Preview" style="height: 270px;">
                                    <canvas id="capturedCanvas" class="d-none"></canvas>

                                    <!-- Close button -->
                                    <button id="closePreviewBtn"
                                        class="btn btn-sm btn-danger position-absolute top-0 end-0 d-none"
                                        style="border-radius: 50%; padding: 0.25rem 0.5rem;">
                                        ×
                                    </button>
                                </div>

                                <!-- ✅ Camera Stream -->
                                <div id="cameraWrapper" class="mt-3 text-center d-none">
                                    <video id="cameraStream" autoplay playsinline style="width:100%; max-width:350px; border:1px solid #ccc; border-radius:8px;"></video>
                                    <div class="mt-2">
                                        <button id="capturePhotoBtn" class="btn btn-success btn-sm">Capture Photo</button>
                                        <button id="closeCameraBtn" class="btn btn-danger btn-sm">Close</button>
                                    </div>
                                </div>
                            </div>


                        </div>


                    </div>

                    <!-- Hidden Inputs -->
                    <input type="hidden" id="company_id" name="company_id" value="{{ $company_id }}" readonly>
                    <input type="hidden" id="event_id" name="event_id" value="{{ $event_id }}" readonly>

                    <!-- ✅ Find Similar Button -->
                    <div class="mt-3">
                        <button id="findSimilarBtn" class="btn btn-primary btn-sm btn-style">Find Similar Images</button>
                    </div>

                    <!-- ✅ Results Section -->
                    <div id="similarResults" class="mt-4"></div>
                </div>


                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const openCameraBtn = document.getElementById('openCameraBtn');
                        const cameraWrapper = document.getElementById('cameraWrapper');
                        const cameraStream = document.getElementById('cameraStream');
                        const capturePhotoBtn = document.getElementById('capturePhotoBtn');
                        const closeCameraBtn = document.getElementById('closeCameraBtn');
                        const capturedCanvas = document.getElementById('capturedCanvas');
                        const imageInput = document.getElementById('fileInput');
                        const preview = document.getElementById('preview');
                        const closePreviewBtn = document.getElementById('closePreviewBtn');
                        const dropArea = document.getElementById('drop-area');
                        const findSimilarBtn = document.getElementById('findSimilarBtn');
                        const resultsContainer = document.getElementById('similarResults');
                        const companyId = document.getElementById('company_id').value;
                        const eventId = document.getElementById('event_id').value;

                        let mediaStream = null;
                        let selectedImages = new Set();

                        // Show preview helper function
                        function showPreview(src) {
                            preview.src = src;
                            preview.classList.remove("d-none");
                            closePreviewBtn.classList.remove("d-none");
                        }

                        // Close preview
                        closePreviewBtn.addEventListener("click", () => {
                            preview.src = "";
                            preview.classList.add("d-none");
                            closePreviewBtn.classList.add("d-none");
                            imageInput.value = "";
                        });

                        // Camera open
                        openCameraBtn.addEventListener('click', async () => {
                            try {
                                mediaStream = await navigator.mediaDevices.getUserMedia({
                                    video: true
                                });
                                cameraStream.srcObject = mediaStream;
                                cameraWrapper.classList.remove('d-none');
                            } catch (err) {
                                alert("Camera access denied: " + err.message);
                            }
                        });

                        // Capture
                        capturePhotoBtn.addEventListener('click', () => {
                            const ctx = capturedCanvas.getContext('2d');
                            capturedCanvas.width = cameraStream.videoWidth;
                            capturedCanvas.height = cameraStream.videoHeight;
                            ctx.drawImage(cameraStream, 0, 0, capturedCanvas.width, capturedCanvas.height);

                            const dataURL = capturedCanvas.toDataURL("image/png");
                            showPreview(dataURL);

                            // Convert to File
                            fetch(dataURL).then(res => res.blob()).then(blob => {
                                const file = new File([blob], "captured.png", {
                                    type: "image/png"
                                });
                                const dt = new DataTransfer();
                                dt.items.add(file);
                                imageInput.files = dt.files;
                            });

                            if (mediaStream) {
                                mediaStream.getTracks().forEach(track => track.stop());
                                cameraWrapper.classList.add('d-none');
                            }
                        });

                        // Close camera
                        closeCameraBtn.addEventListener('click', () => {
                            if (mediaStream) {
                                mediaStream.getTracks().forEach(track => track.stop());
                                cameraWrapper.classList.add('d-none');
                            }
                        });

                        // ========= DRAG & DROP HANDLING =========
                        function preventDefaults(e) {
                            e.preventDefault();
                            e.stopPropagation();
                        }

                        function highlight() {
                            dropArea.classList.add("highlight", "dragging");
                        }

                        function unhighlight() {
                            dropArea.classList.remove("highlight", "dragging");
                        }

                        function handleDrop(e) {
                            const dt = e.dataTransfer;
                            const files = dt.files;

                            if (files.length) {
                                handleFiles(files);
                            }
                            unhighlight();
                        }

                        function handleFiles(files) {
                            const file = files[0]; // Only use the first file
                            if (file && file.type.match('image.*')) {
                                const reader = new FileReader();
                                reader.onload = function(ev) {
                                    showPreview(ev.target.result);

                                    // Update the file input with the dropped file
                                    const dataTransfer = new DataTransfer();
                                    dataTransfer.items.add(file);
                                    imageInput.files = dataTransfer.files;
                                };
                                reader.readAsDataURL(file);
                            } else {
                                alert('Please select an image file.');
                            }
                        }

                        // Set up drag and drop events
                        ["dragenter", "dragover", "dragleave", "drop"].forEach(eventName => {
                            dropArea.addEventListener(eventName, preventDefaults, false);
                        });

                        ["dragenter", "dragover"].forEach(eventName => {
                            dropArea.addEventListener(eventName, highlight, false);
                        });

                        ["dragleave", "drop"].forEach(eventName => {
                            dropArea.addEventListener(eventName, unhighlight, false);
                        });

                        dropArea.addEventListener("drop", handleDrop, false);

                        // Handle click to open file dialog
                        dropArea.addEventListener('click', () => {
                            imageInput.click();
                        });

                        // Handle file selection from input
                        imageInput.addEventListener('change', function(e) {
                            const files = e.target.files;
                            if (files && files.length) {
                                handleFiles(files);
                            }
                        });

                        // Helper to fetch JWT Token with retry
                        async function fetchJwtToken(retryCount = 3) {
                            for (let attempt = 0; attempt < retryCount; attempt++) {
                                try {
                                    const tokenRes = await fetch('/get-token');

                                    if (!tokenRes.ok) {
                                        throw new Error(`HTTP ${tokenRes.status}: ${tokenRes.statusText}`);
                                    }

                                    const tokenJson = await tokenRes.json();

                                    if (tokenJson.token) {
                                        return tokenJson.token;
                                    } else {
                                        throw new Error("Token not found in response");
                                    }
                                } catch (err) {
                                    console.error(`Token fetch attempt ${attempt + 1} failed:`, err);
                                    if (attempt === retryCount - 1) {
                                        throw err;
                                    }
                                    // Wait before retry
                                    await new Promise(resolve => setTimeout(resolve, 1000));
                                }
                            }
                        }

                        // Create selection controls
                        function createSelectionControls() {
                            return `
            <div class="selection-controls mb-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <button id="selectAllBtn" class="btn btn-outline-primary btn-sm me-2">Select All</button>
                        <button id="deselectAllBtn" class="btn btn-outline-secondary btn-sm me-2">Deselect All</button>
                        <span id="selectedCount" class="text-muted">0 images selected</span>
                    </div>
                    <div class="col-md-6 text-end">
                        <button id="downloadSelectedBtn" class="btn btn-success" disabled>
                            <i class="fas fa-download"></i> Download Selected as ZIP
                        </button>
                    </div>
                </div>
                <div id="downloadProgress" class="progress mt-2" style="display: none;">
                    <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                </div>
                <div id="downloadStatus" class="mt-2"></div>
            </div>
        `;
                        }

                        // Create image container with selection checkbox
                        function createImageContainer(img, index) {
                            const container = document.createElement('div');
                            container.className = 'image-container position-relative d-inline-block m-2';
                            container.dataset.index = index;

                            // Ensure we store the complete URL
                            let imageUrl = img.url || img.src || img;
                            if (typeof imageUrl === 'string') {
                                imageUrl = imageUrl.trim();

                                // Make relative URLs absolute
                                if (!imageUrl.startsWith('http://') && !imageUrl.startsWith('https://')) {
                                    const baseUrl = window.location.protocol + '//' + window.location.host;
                                    imageUrl = imageUrl.startsWith('/') ? baseUrl + imageUrl : baseUrl + '/' + imageUrl;
                                }
                            }

                            container.dataset.url = imageUrl;

                            container.innerHTML = `
            <img src="${imageUrl}" class="img-thumbnail" 
                 style="width: 150px; height: 150px; object-fit: cover; cursor: pointer;" 
                 alt="Similar Image"
                 onerror="this.parentElement.classList.add('image-error'); this.style.opacity='0.5';">
            <div class="image-checkbox position-absolute top-0 end-0 m-1 
                        bg-white border rounded-circle d-flex align-items-center justify-content-center" 
                 data-index="${index}" 
                 style="width: 25px; height: 25px; cursor: pointer;">
                <span class="checkbox-icon text-success fw-bold" style="font-size: 14px;">✓</span>
            </div>
            <div class="image-status position-absolute bottom-0 start-0 end-0 
                        bg-dark bg-opacity-75 text-white text-center py-1" 
                 style="font-size: 12px; display: none;">
                Loading...
            </div>
        `;

                            return container;
                        }

                        // Handle image selection
                        function toggleImageSelection(container, index, url) {
                            const checkbox = container.querySelector('.image-checkbox');

                            if (selectedImages.has(url)) {
                                selectedImages.delete(url);
                                container.classList.remove('selected');
                                checkbox.classList.remove('bg-success');
                                checkbox.classList.add('bg-white');
                            } else {
                                selectedImages.add(url);
                                container.classList.add('selected');
                                checkbox.classList.remove('bg-white');
                                checkbox.classList.add('bg-success');
                            }

                            updateSelectionUI();
                        }

                        // Update selection UI
                        function updateSelectionUI() {
                            const selectedCount = document.getElementById('selectedCount');
                            const downloadBtn = document.getElementById('downloadSelectedBtn');

                            if (selectedCount) {
                                selectedCount.textContent = `${selectedImages.size} images selected`;
                            }

                            if (downloadBtn) {
                                downloadBtn.disabled = selectedImages.size === 0;
                            }
                        }

                        // Select all images
                        function selectAllImages() {
                            const containers = document.querySelectorAll('.image-container');
                            containers.forEach(container => {
                                if (container.classList.contains('image-error')) {
                                    return; // Skip broken images
                                }

                                const url = container.dataset.url;
                                const checkbox = container.querySelector('.image-checkbox');

                                selectedImages.add(url);
                                container.classList.add('selected');
                                checkbox.classList.remove('bg-white');
                                checkbox.classList.add('bg-success');
                            });
                            updateSelectionUI();
                        }

                        // Deselect all images
                        function deselectAllImages() {
                            const containers = document.querySelectorAll('.image-container');
                            containers.forEach(container => {
                                const checkbox = container.querySelector('.image-checkbox');
                                container.classList.remove('selected');
                                checkbox.classList.remove('bg-success');
                                checkbox.classList.add('bg-white');
                            });
                            selectedImages.clear();
                            updateSelectionUI();
                        }

                        // Download selected images as ZIP with progress tracking
                        async function downloadSelectedAsZip() {
                            if (selectedImages.size === 0) {
                                alert('Please select at least one image to download.');
                                return;
                            }

                            const downloadBtn = document.getElementById('downloadSelectedBtn');
                            const progressBar = document.getElementById('downloadProgress');
                            const statusDiv = document.getElementById('downloadStatus');
                            const originalText = downloadBtn.innerHTML;

                            try {
                                // Show progress bar
                                progressBar.style.display = 'block';
                                progressBar.querySelector('.progress-bar').style.width = '10%';

                                downloadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Preparing...';
                                downloadBtn.disabled = true;

                                statusDiv.innerHTML = '<div class="alert alert-info">Preparing download...</div>';

                                // Get JWT token
                                const jwtToken = await fetchJwtToken();
                                if (!jwtToken) {
                                    throw new Error("Could not get authorization token.");
                                }

                                progressBar.querySelector('.progress-bar').style.width = '20%';
                                statusDiv.innerHTML = '<div class="alert alert-info">Validating URLs...</div>';

                                // Clean and validate URLs before sending
                                const cleanUrls = Array.from(selectedImages)
                                    .map(url => {
                                        let cleanUrl = url.trim();

                                        if (!cleanUrl.startsWith('http://') && !cleanUrl.startsWith('https://')) {
                                            const baseUrl = window.location.protocol + '//' + window.location.host;
                                            cleanUrl = cleanUrl.startsWith('/') ? baseUrl + cleanUrl : baseUrl + '/' + cleanUrl;
                                        }

                                        return cleanUrl;
                                    })
                                    .filter(url => {
                                        try {
                                            new URL(url);
                                            return true;
                                        } catch (e) {
                                            console.warn('Invalid URL filtered out:', url);
                                            return false;
                                        }
                                    });

                                if (cleanUrls.length === 0) {
                                    throw new Error('No valid URLs found. Please try again.');
                                }

                                if (cleanUrls.length < selectedImages.size) {
                                    statusDiv.innerHTML = `
                    <div class="alert alert-warning">
                        Warning: ${selectedImages.size - cleanUrls.length} invalid URLs were filtered out. 
                        Proceeding with ${cleanUrls.length} valid URLs.
                    </div>
                `;
                                }

                                progressBar.querySelector('.progress-bar').style.width = '40%';
                                downloadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Creating ZIP...';
                                statusDiv.innerHTML = '<div class="alert alert-info">Creating ZIP file...</div>';

                                const requestData = {
                                    image_urls: cleanUrls,
                                    company_id: companyId,
                                    event_id: eventId,
                                };

                                console.log('Sending request with data:', requestData);

                                const response = await fetch("{{ route('api.downloadImagesZip') }}", {
                                    method: "POST",
                                    headers: {
                                        'Authorization': 'Bearer ' + jwtToken,
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    },
                                    body: JSON.stringify(requestData)
                                });

                                progressBar.querySelector('.progress-bar').style.width = '60%';

                                if (!response.ok) {
                                    const contentType = response.headers.get('content-type');
                                    let errorMessage = `HTTP ${response.status}: ${response.statusText}`;

                                    if (contentType && contentType.includes('application/json')) {
                                        try {
                                            const errorData = await response.json();
                                            console.error('Server error details:', errorData);

                                            if (errorData.message) {
                                                errorMessage = errorData.message;
                                            }

                                            if (errorData.errors) {
                                                errorMessage += '\n\nValidation errors:\n';
                                                Object.keys(errorData.errors).forEach(field => {
                                                    errorMessage += `${field}: ${errorData.errors[field].join(', ')}\n`;
                                                });
                                            }

                                            if (errorData.failed_downloads && errorData.failed_downloads.length > 0) {
                                                errorMessage += '\n\nFailed downloads:\n';
                                                errorData.failed_downloads.forEach(failed => {
                                                    errorMessage += `- ${failed.url}: ${failed.error}\n`;
                                                });
                                            }
                                        } catch (e) {
                                            console.error('Error parsing error response:', e);
                                            errorMessage += '\n\nAdditional error: Could not parse server response.';
                                        }
                                    } else {
                                        // Try to get text response for debugging
                                        try {
                                            const textResponse = await response.text();
                                            console.error('Non-JSON error response:', textResponse.substring(0, 500));
                                            errorMessage += '\n\nServer returned: ' + textResponse.substring(0, 200) + '...';
                                        } catch (e) {
                                            console.error('Could not read error response text:', e);
                                        }
                                    }

                                    throw new Error(errorMessage);
                                }

                                progressBar.querySelector('.progress-bar').style.width = '80%';
                                downloadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Downloading...';
                                statusDiv.innerHTML = '<div class="alert alert-info">Starting download...</div>';

                                // Get filename from Content-Disposition header
                                const contentDisposition = response.headers.get('Content-Disposition');
                                let filename = 'similar_images.zip';
                                if (contentDisposition) {
                                    const filenameMatch = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
                                    if (filenameMatch && filenameMatch[1]) {
                                        filename = filenameMatch[1].replace(/['"]/g, '');
                                    }
                                }

                                // Download the file
                                const blob = await response.blob();

                                if (blob.size === 0) {
                                    throw new Error('Downloaded file is empty. The ZIP creation may have failed.');
                                }

                                progressBar.querySelector('.progress-bar').style.width = '90%';

                                const url = window.URL.createObjectURL(blob);
                                const a = document.createElement('a');
                                a.href = url;
                                a.download = filename;
                                document.body.appendChild(a);
                                a.click();
                                document.body.removeChild(a);
                                window.URL.revokeObjectURL(url);

                                progressBar.querySelector('.progress-bar').style.width = '100%';

                                statusDiv.innerHTML = `
                <div class="alert alert-success">
                    <strong>Success!</strong> Downloaded ${selectedImages.size} images as ${filename}
                    <br><small>File size: ${(blob.size / 1024 / 1024).toFixed(2)} MB</small>
                </div>
            `;

                                // Hide progress bar after a delay
                                setTimeout(() => {
                                    progressBar.style.display = 'none';
                                }, 3000);

                            } catch (error) {
                                console.error('Download error:', error);

                                statusDiv.innerHTML = `
                <div class="alert alert-danger">
                    <strong>Download Failed:</strong><br>
                    ${error.message.replace(/\n/g, '<br>')}
                </div>
            `;

                                progressBar.querySelector('.progress-bar').style.width = '0%';
                                progressBar.style.display = 'none';
                            } finally {
                                downloadBtn.innerHTML = originalText;
                                downloadBtn.disabled = selectedImages.size === 0;
                            }
                        }

                        // UPDATED: Enhanced Find Similar Button functionality with proper response handling
                        if (findSimilarBtn) {
                            findSimilarBtn.addEventListener("click", async function() {
                                if (!imageInput.files.length) {
                                    alert("Please upload an image first!");
                                    return;
                                }

                                selectedImages.clear();
                                resultsContainer.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary me-2" role="status"></div>
                    <span class="text-info">Analyzing face and searching for matches...</span>
                </div>
            `;

                                let formData = new FormData();
                                formData.append("image", imageInput.files[0]);

                                try {
                                    const jwtToken = await fetchJwtToken();
                                    if (!jwtToken) {
                                        throw new Error("Could not get authorization token.");
                                    }

                                    const response = await fetch(`{{ url('api/search-similar') }}/${eventId}`, {
                                        method: "POST",
                                        headers: {
                                            'Authorization': 'Bearer ' + jwtToken,
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                        },
                                        body: formData
                                    });

                                    const contentType = response.headers.get('content-type');

                                    if (!response.ok) {
                                        let errorMessage = `HTTP ${response.status}: ${response.statusText}`;

                                        if (contentType && contentType.includes('application/json')) {
                                            try {
                                                const errorData = await response.json();
                                                if (errorData.message) {
                                                    errorMessage = errorData.message;
                                                }
                                            } catch (e) {
                                                console.error('Error parsing error response:', e);
                                            }
                                        }

                                        throw new Error(errorMessage);
                                    }

                                    if (!contentType || !contentType.includes('application/json')) {
                                        const text = await response.text();
                                        console.error('Expected JSON but got:', text.substring(0, 200));
                                        throw new Error('Server returned invalid response format. Please check your API endpoint.');
                                    }

                                    const data = await response.json();

                                    resultsContainer.innerHTML = "";

                                    // UPDATED: Handle successful response with similar images found
                                    if (data.success && data.similar_images && data.similar_images.length > 0) {
                                        resultsContainer.innerHTML = `
                        <div class="alert alert-success mb-3">
                            <strong>Success!</strong> ${data.message || `Found ${data.similar_images.length} similar image(s)`}
                        </div>
                        <h5 class="mb-3">Similar Images Found (${data.similar_images.length}):</h5>
                        ${createSelectionControls()}
                        <div id="imagesGrid" class="mt-3 text-center"></div>
                    `;

                                        const imagesGrid = document.getElementById('imagesGrid');

                                        data.similar_images.forEach((img, index) => {
                                            const container = createImageContainer(img, index);
                                            imagesGrid.appendChild(container);

                                            const imgElement = container.querySelector('img');

                                            // Disable pointer events on the image itself
                                            imgElement.style.pointerEvents = "none";

                                            // Click only works on container or checkbox
                                            const checkbox = container.querySelector('.image-checkbox');
                                            checkbox.addEventListener('click', function(e) {
                                                e.stopPropagation();
                                                const imageUrl = container.dataset.url;
                                                toggleImageSelection(container, index, imageUrl);
                                            });

                                            // Set image src from Laravel URL
                                            imgElement.src = img.url;

                                            // Error handling
                                            imgElement.addEventListener('error', function() {
                                                container.classList.add('image-error');
                                                const statusElement = container.querySelector('.image-status');
                                                statusElement.textContent = 'Failed to load';
                                                statusElement.style.display = 'block';
                                                statusElement.classList.add('bg-danger');

                                                const imageUrl = container.dataset.url;
                                                selectedImages.delete(imageUrl);
                                                updateSelectionUI();
                                            });

                                            // Hide status on load
                                            imgElement.addEventListener('load', function() {
                                                const statusElement = container.querySelector('.image-status');
                                                statusElement.style.display = 'none';
                                            });
                                        });


                                        // Attach event listeners to control buttons
                                        document.getElementById('selectAllBtn').addEventListener('click', selectAllImages);
                                        document.getElementById('deselectAllBtn').addEventListener('click', deselectAllImages);
                                        document.getElementById('downloadSelectedBtn').addEventListener('click', downloadSelectedAsZip);

                                        updateSelectionUI();

                                    }
                                    // UPDATED: Handle successful response but no matches found
                                    else if (data.success && (!data.similar_images || data.similar_images.length === 0)) {
                                        resultsContainer.innerHTML = `
                        <div class="alert alert-info">
                            <h6>No Similar Faces Found</h6>
                            <p><strong>Result:</strong> ${data.message || 'No matching faces were detected in the images for this event.'}</p>
                            <div class="mt-3">
                                <strong>Tips for better results:</strong>
                                <ul class="mt-2 text-muted">
                                    <li>Make sure the uploaded image contains a clear, front-facing photo of a person</li>
                                    <li>Ensure good lighting and image quality</li>
                                    <li>The person should be present in other images from this event</li>
                                    <li>Try a different photo of the same person</li>
                                </ul>
                            </div>
                        </div>
                    `;
                                    }
                                    // UPDATED: Handle error responses (success = false)
                                    else {
                                        const errorMessage = data.message || 'An unexpected error occurred during the search.';
                                        const isNoFaceError = errorMessage.includes('No face') || errorMessage.includes('face detected');

                                        resultsContainer.innerHTML = `
                        <div class="alert ${isNoFaceError ? 'alert-warning' : 'alert-danger'}">
                            <h6>${isNoFaceError ? 'Face Detection Issue' : 'Search Failed'}</h6>
                            <p><strong>Error:</strong> ${errorMessage}</p>
                            
                            ${isNoFaceError ? `
                                <div class="mt-3">
                                    <strong>Please try:</strong>
                                    <ul class="mt-2">
                                        <li>Upload a clearer image with a visible face</li>
                                        <li>Ensure the person is facing forward</li>
                                        <li>Use better lighting</li>
                                        <li>Try a different photo of the same person</li>
                                    </ul>
                                </div>
                            ` : ''}
                            
                            ${data.debug ? `
                                <details class="mt-3">
                                    <summary class="text-muted">Debug Information</summary>
                                    <pre class="text-muted small mt-2">${data.debug}</pre>
                                </details>
                            ` : ''}
                        </div>
                    `;
                                    }

                                } catch (error) {
                                    console.error("Search error:", error);
                                    resultsContainer.innerHTML = `
                    <div class="alert alert-danger">
                        <h6>Search Failed</h6>
                        <p><strong>Error:</strong> ${error.message}</p>
                        <small>Please check the browser console for more details.</small>
                    </div>
                `;
                                }
                            });
                        }

                        // Add CSS styles for better visual feedback
                        const style = document.createElement('style');
                        style.textContent = `
        .image-container {
            transition: all 0.3s ease;
            border: 2px solid transparent;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .image-container:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .image-container.selected {
            border-color: #28a745;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.25);
        }
        
        .image-container.image-error {
            opacity: 0.6;
            border-color: #dc3545;
        }
        
        .image-checkbox {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .image-checkbox:hover {
            transform: scale(1.1);
        }
        
        .checkbox-icon {
            display: none;
        }
        
        .image-checkbox.bg-success .checkbox-icon {
            display: inline;
            color: white !important;
        }
        
        .loading-spinner {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 0.2em solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spin 0.75s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .selection-controls {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        #drop-area.highlight {
            border-color: #007bff;
            background-color: rgba(0, 123, 255, 0.1);
        }
    `;
                        document.head.appendChild(style);
                    });
                </script>

            </div>
        </div>
    </div>
</div>

<!-- Footer Start -->
@endsection
<!-- Footer End -->