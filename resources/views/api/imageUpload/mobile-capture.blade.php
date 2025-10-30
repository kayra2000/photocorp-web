<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>📸 Event Photo Search</title>
    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .upload-btn { font-size: 1.1rem; }
        #cameraVideo, #preview { max-height: 400px; object-fit: contain; }
        
        .image-container {
            position: relative; display: inline-block; margin: 0.5rem;
            border: 2px solid transparent; border-radius: 8px; overflow: hidden;
            transition: all .3s; cursor: pointer;
        }
        .image-container:hover { transform: scale(1.05); box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .image-container.selected { border-color: #28a745; box-shadow: 0 0 0 3px rgba(40,167,69,.25); }

        .image-checkbox {
            width: 25px; height: 25px; position: absolute; top: 4px; right: 4px;
            background: white; border: 1px solid #ccc; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            pointer-events: none;
        }
        .image-checkbox.bg-success .bi { color: #fff; }

        .download-hint {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            background: rgba(0,0,0,0.7); color: white; padding: 4px 8px; border-radius: 4px;
            font-size: 0.7rem; opacity: 0; transition: opacity 0.2s; pointer-events: none; z-index: 1;
        }
        .image-container:hover .download-hint { opacity: 1; }

        @media (max-width: 768px) { 
            .image-container { margin: 0.4rem !important; } 
            .selection-controls .btn { margin-bottom: 0.5rem; }
        }
        
        .toast {
            z-index: 9999;
        }
        
        .download-progress-text {
            font-size: 0.8rem;
            margin-top: 5px;
            text-align: center;
        }
        
        .selection-controls {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="text-center mb-4">
        <h3>📸 Event Photo Search</h3>
        <p class="text-muted">Take a photo or upload from gallery</p>
    </div>

    <!-- START -->
    <div id="startSection" class="text-center">
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <button id="startCameraBtn" class="btn btn-primary btn-lg upload-btn">
                <i class="fas fa-camera me-2"></i>Open Camera
            </button>
            <label class="btn btn-outline-primary btn-lg upload-btn">
                <i class="fas fa-upload me-2"></i>Upload Photo
                <input type="file" id="uploadInput" accept="image/*" class="d-none">
            </label>
        </div>
    </div>

    <!-- CAMERA -->
    <div id="cameraSection" class="card d-none">
        <div class="card-body text-center">
            <video id="cameraVideo" autoplay playsinline class="w-100 rounded mb-3"></video>
            <button id="captureBtn" class="btn btn-primary btn-lg">
                <i class="fas fa-camera me-2"></i>Capture Photo
            </button>
        </div>
    </div>

    <!-- PREVIEW -->
    <div id="previewSection" class="card mt-3 d-none">
        <div class="card-body text-center">
            <img id="preview" src="" class="img-fluid rounded mb-3" alt="Preview">
            <div class="d-flex gap-2 justify-content-center">
                <button id="retakeBtn" class="btn btn-outline-secondary">
                    <i class="fas fa-redo me-1"></i>Retake
                </button>
                <button id="searchBtn" class="btn btn-success">
                    <i class="fas fa-search me-1"></i>Search Similar
                </button>
            </div>
        </div>
    </div>

    <!-- RESULTS -->
    <div id="results" class="mt-4"></div>

    <input type="hidden" id="event_id" value="{{ $event_id ?? 123 }}">
    <input type="hidden" id="company_id" value="{{ $company_id ?? 456 }}">
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const startBtn = document.getElementById('startCameraBtn');
    const uploadInput = document.getElementById('uploadInput');
    const startSection = document.getElementById('startSection');
    const cameraSection = document.getElementById('cameraSection');
    const video = document.getElementById('cameraVideo');
    const captureBtn = document.getElementById('captureBtn');
    const preview = document.getElementById('preview');
    const previewSection = document.getElementById('previewSection');
    const retakeBtn = document.getElementById('retakeBtn');
    const searchBtn = document.getElementById('searchBtn');
    const results = document.getElementById('results');
    const eventId = document.getElementById('event_id').value;
    const companyId = document.getElementById('company_id').value;

    let stream = null;
    let capturedBlob = null;
    const selectedImages = new Set();
    const isMobile = /Mobi|Android|iPhone/i.test(navigator.userAgent);

    // ———————— CAMERA & UPLOAD ————————
    startBtn.addEventListener('click', async () => {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
            video.srcObject = stream;
            startSection.classList.add('d-none');
            cameraSection.classList.remove('d-none');
        } catch (e) { 
            console.error('Camera error:', e);
            alert('Camera not available. Use upload.'); 
        }
    });

    uploadInput.addEventListener('change', e => {
        const file = e.target.files[0];
        if (!file || !file.type.startsWith('image/')) return alert('Select an image');
        const reader = new FileReader();
        reader.onload = () => {
            preview.src = reader.result;
            previewSection.classList.remove('d-none');
            startSection.classList.add('d-none');
            cameraSection.classList.add('d-none');
            stopCamera();
        };
        reader.readAsDataURL(file);
        capturedBlob = file;
    });

    captureBtn.addEventListener('click', () => {
        const canvas = document.createElement('canvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        canvas.toBlob(blob => {
            capturedBlob = blob;
            preview.src = URL.createObjectURL(blob);
            previewSection.classList.remove('d-none');
            cameraSection.classList.add('d-none');
            stopCamera();
        }, 'image/jpeg', 0.9);
    });

    retakeBtn.addEventListener('click', () => {
        previewSection.classList.add('d-none');
        startSection.classList.remove('d-none');
        uploadInput.value = '';
        capturedBlob = null;
        results.innerHTML = '';
        selectedImages.clear();
        stopCamera();
    });

    function stopCamera() {
        if (stream) stream.getTracks().forEach(t => t.stop());
        stream = null;
    }

    // ———————— IMAGE CONTAINER ————————
    function createImageContainer(img, idx) {
        const url = typeof img === 'string' ? img : (img.url || '');
        const fullUrl = url.startsWith('http') ? url : `${window.location.origin}${url.startsWith('/') ? '' : '/'}${url}`;
        const similarity = img.similarity ? `${img.similarity}%` : '';

        return `
            <div class="image-container" data-url="${fullUrl}" data-index="${idx}">
                <img src="${fullUrl}" class="img-thumbnail" 
                     style="width:150px;height:150px;object-fit:cover;" alt="Photo ${idx+1}"
                     onerror="this.style.opacity='0.5';">
                <div class="image-checkbox">
                    <i class="bi bi-check-lg" style="display:none;"></i>
                </div>
                <div class="download-hint">${isMobile ? 'Tap to download' : 'Click to download'}</div>
                ${similarity ? `
                    <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white text-center py-1" 
                         style="font-size:11px;">${similarity}</div>
                ` : ''}
            </div>`;
    }

    // ———————— SINGLE DOWNLOAD (MOBILE & DESKTOP) ————————
   

    // ———————— SELECTION CONTROLS (SHOW ON BOTH MOBILE AND DESKTOP) ————————
   

   

    // ———————— TOAST ————————
    function showToast(msg, type = 'info') {
        // Remove any existing toasts
        document.querySelectorAll('.toast').forEach(toast => toast.remove());
        
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0 position-fixed bottom-0 start-50 translate-middle-x p-3`;
        toast.style.zIndex = 9999;
        toast.innerHTML = `<div class="d-flex"><div class="toast-body">${msg}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
        document.body.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast, { delay: 2500 });
        bsToast.show();
        setTimeout(() => toast.remove(), 3500);
    }

    // ———————— SEARCH ————————
    searchBtn.addEventListener('click', async () => {
        if (!capturedBlob) return alert('Take or upload a photo first');

        results.innerHTML = `<div class="text-center py-4"><div class="spinner-border text-primary"></div><span class="text-info ms-2">Searching...</span></div>`;

        const formData = new FormData();
        formData.append('image', capturedBlob, 'photo.jpg');

        try {
            const res = await fetch(`/search-similar/${eventId}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: formData
            });

            const data = await res.json();

            if (!data.matched_files?.length) {
                results.innerHTML = `<div class="alert alert-info">No matches found. Try a clearer photo.</div>`;
                return;
            }

            selectedImages.clear();
            const gallery = data.matched_files.map((f, i) => createImageContainer(f, i)).join('');

            results.innerHTML = `
                <div class="alert alert-success py-2"><small>Found ${data.total_matches} similar photos!</small></div>
                
                <div class="d-flex flex-wrap justify-content-center" id="imageGallery">${gallery}</div>
            `;

           

            // === IMAGE CLICK → DOWNLOAD (MOBILE & DESKTOP) ===
            document.querySelectorAll('.image-container img').forEach(img => {
                img.onclick = (e) => {
                    e.stopPropagation();
                    const container = img.closest('.image-container');
                };
            });

            // === CHECKBOX → TOGGLE SELECTION ===
            document.querySelectorAll('.image-checkbox').forEach(cb => {
                cb.style.pointerEvents = 'auto';
                cb.onclick = (e) => {
                    e.stopPropagation();
                    const container = cb.closest('.image-container');
                    const url = container.dataset.url;
                    if (selectedImages.has(url)) {
                        selectedImages.delete(url);
                        container.classList.remove('selected');
                        cb.classList.remove('bg-success');
                        cb.querySelector('.bi').style.display = 'none';
                    } else {
                        selectedImages.add(url);
                        container.classList.add('selected');
                        cb.classList.add('bg-success');
                        cb.querySelector('.bi').style.display = 'block';
                    }
                    updateSelectionUI();
                };
            });

        } catch (err) {
            console.error('Search error:', err);
            results.innerHTML = `<div class="alert alert-danger">Error: ${err.message}</div>`;
        }
    });
});
</script>
</body>
</html>