@extends('api.layout.app')
@section('content')

{{-- QR-Code library --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<div class="page-header">
    <div class="page-block">
        <div class="row d-flex align-items-center">
            <div class="col-md-12 col-lg-12 col-sm-12">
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

                        {{-- ==== UPLOAD + QR ROW ==== --}}
                        <h4 class="mb-4">Upload Image</h4>
                        <div class="row align-items-start">

                            {{-- LEFT – Drag & Drop + Camera button --}}
                            <div class="col-md-6 text-end">
                                <button id="openCameraBtn" class="btn btn-outline-primary btn-sm mb-3">
                                     <i class="fas fa-camera"></i>  Open Camera
                                </button>

                                <div id="drop-area" class="drop-zone border border-primary rounded p-5 text-center">
                                    <div style="cursor:pointer;">
                                        <svg id="upload-icon" xmlns="http://www.w3.org/2000/svg" width="64" height="64"
                                             fill="#0d6efd" class="bi bi-cloud-arrow-up mb-3" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                  d="M7.646 5.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708l2-2z" />
                                            <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z" />
                                        </svg>
                                        <p class="text-muted">Drag & drop your image here<br>or click the icon to browse</p>
                                    </div>
                                    <input type="file" id="fileInput" name="image[]" accept="image/*" class="d-none" multiple>
                                </div>
                            </div>

                            {{-- RIGHT – QR Code for Event --}}
                            <div class="col-md-6">
                                <h4 class="mb-2">QR Code for Event</h4>
                                <div id="qrCodeContainer" class="border rounded p-2 text-center bg-light">
                                    <div id="qrcode" class="d-inline-block"></div>
                                    <p class="text-muted small">Scan to open camera & take photo</p>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button id="refreshQRCode" class="btn btn-sm btn-outline-secondary">Refresh</button>
                                        <button id="scanQrBtn" class="btn btn-sm btn-outline-info">Scan QR Code</button>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                        {{-- ==== PREVIEW ROW (below upload+QR) ==== --}}
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div id="preview-section" class="position-relative d-inline-block text-center">
                                    <img id="preview" src="" class="rounded d-none" alt="Preview" style="height:270px;">
                                    <canvas id="capturedCanvas" class="d-none"></canvas>

                                    {{-- Close button (top-right) --}}
                                    <button id="closePreviewBtn"
                                            class="btn btn-sm btn-danger position-absolute top-0 end-0 d-none"
                                            style="border-radius:50%;padding:0.25rem 0.5rem;">X</button>

                                    {{-- Action buttons (appear when preview is visible) --}}
                                    <div id="previewActions" class="mt-3 d-none">
                                        <button id="retakePhotoBtn" class="btn btn-outline-secondary btn-sm me-2">
                                           <i class="fas fa-camera"></i>   Retake Photo
                                        </button>
                                        <button id="searchWithPhotoBtn" class="btn btn-primary btn-sm">
                                            <i class="fas fa-search"></i> Search with this photo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ==== HIDDEN INPUTS ==== --}}
                        <input type="hidden" id="company_id" value="{{ $company_id }}" readonly>
                        <input type="hidden" id="event_id" value="{{ $event_id }}" readonly>

                        {{-- ==== FIND SIMILAR ==== --}}
                        <div class="mt-3">
                            <button id="findSimilarBtn" class="btn btn-primary btn-sm btn-style">Find Similar Images</button>
                        </div>

                        {{-- ==== RESULTS ==== --}}
                        <div id="similarResults" class="mt-4"></div>

                        {{-- ==== CAMERA MODAL (used by both buttons) ==== --}}
                        <div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Take a Photo</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center p-0 bg-dark">
                                        <video id="modalCameraVideo" autoplay playsinline
                                               style="width:100%;max-width:100%;height:auto;border-radius:8px;"></video>
                                    </div>
                                    <div class="modal-footer justify-content-center gap-2">
                                        <button id="modalCaptureBtn" class="btn btn-success">Capture Photo</button>
                                        <button id="modalCloseBtn" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
     
document.addEventListener('DOMContentLoaded', function () {
    /* ---------- ELEMENTS ---------- */
    const openCameraBtn      = document.getElementById('openCameraBtn');
    const scanQrBtn          = document.getElementById('scanQrBtn');
    const fileInput          = document.getElementById('fileInput');
    const preview            = document.getElementById('preview');
    const closePreviewBtn    = document.getElementById('closePreviewBtn');
    const retakePhotoBtn     = document.getElementById('retakePhotoBtn');
    const searchWithPhotoBtn = document.getElementById('searchWithPhotoBtn');
    const previewActions     = document.getElementById('previewActions');
    const dropArea           = document.getElementById('drop-area');
    const findSimilarBtn     = document.getElementById('findSimilarBtn');
    const resultsContainer   = document.getElementById('similarResults');
    const companyId          = document.getElementById('company_id').value;
    const eventId            = document.getElementById('event_id').value;
    const qrcodeDiv          = document.getElementById('qrcode');
    const refreshQRCode      = document.getElementById('refreshQRCode');

    const cameraModalEl      = document.getElementById('cameraModal');
    const cameraModal        = new bootstrap.Modal(cameraModalEl);
    const modalTitle         = document.getElementById('modalTitle');
    const modalCameraVideo   = document.getElementById('modalCameraVideo');
    const modalCaptureBtn    = document.getElementById('modalCaptureBtn');
    const modalCloseBtn      = document.getElementById('modalCloseBtn');
    let   modalMediaStream   = null;
    let selectedImages = new Set();

    /* ---------- AUTH / SESSION EXPIRED HANDLING ---------- */
    const loginUrl = "{{ route('api.login') }}";

    function looksLikeExpiredSession(message) {
        const msg = (message || '').toString().toLowerCase();
        return (
            msg.includes('token has expired') ||
            msg.includes('jwt token missing') ||
            msg.includes('unauthenticated') ||
            msg.includes('session expired') ||
            msg.includes('page expired')
        );
    }

    async function clearSessionAndRedirect(message) {
        alert(message || 'Session expired. Redirecting to login...');
        try {
            await fetch('/clear-session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            });
        } catch (e) {
            // ignore
        }
        window.location.href = loginUrl;
    }

    async function handleAuthFailure(response) {
        if (!response || (response.status !== 401 && response.status !== 419)) return false;

        let message = '';
        try {
            const clone = response.clone();
            const contentType = clone.headers.get('content-type') || '';
            if (contentType.includes('application/json')) {
                const data = await clone.json().catch(() => ({}));
                message = data.error || data.message || '';
            } else {
                message = await clone.text().catch(() => '');
            }
        } catch (e) {
            // ignore
        }

        if (response.status === 419 || looksLikeExpiredSession(message)) {
            await clearSessionAndRedirect();
            return true;
        }

        return false;
    }

    /* ---------- QR CODE GENERATION ---------- */
    function generateQR(eventId) {
        qrcodeDiv.innerHTML = '';
        const protocol = window.location.protocol;
        const hostname = window.location.hostname;
        const url = `${protocol}//${hostname}/search-similar/${eventId}?qr=1&mobile=1&t=${Date.now()}`;
        
        console.log('QR URL:', url);
        
        new QRCode(qrcodeDiv, {
            text: url,
            width: 150,
            height: 150,
            colorDark: '#000000',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });
        
        return url;
    }
    
    refreshQRCode.addEventListener('click', () => {
        generateQR(eventId);
        const txt = refreshQRCode.innerHTML;
        refreshQRCode.innerHTML = 'Refreshed!';
        refreshQRCode.disabled = true;
        setTimeout(() => { 
            refreshQRCode.innerHTML = txt; 
            refreshQRCode.disabled = false; 
        }, 1500);
    });
    
    generateQR(eventId);

    /* ---------- MODAL CAMERA ---------- */
    async function openCameraModal(source = 'camera') {
        modalTitle.textContent = source === 'qr' ? 'Take a Photo (QR Scan)' : 'Take a Photo';
        try {
            stopModalCamera();
            modalMediaStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: source === 'qr' ? 'user' : 'environment' }
            });
            modalCameraVideo.srcObject = modalMediaStream;
            cameraModal.show();
        } catch (e) {
            alert('Camera access denied: ' + e.message);
        }
    }

    openCameraBtn.addEventListener('click', () => openCameraModal('camera'));
    scanQrBtn.addEventListener('click', () => openCameraModal('qr'));

    modalCaptureBtn.addEventListener('click', () => {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        canvas.width = modalCameraVideo.videoWidth;
        canvas.height = modalCameraVideo.videoHeight;
        ctx.drawImage(modalCameraVideo, 0, 0);

        const dataURL = canvas.toDataURL('image/png');
        showPreview(dataURL);

        canvas.toBlob(blob => {
            const name = 'captured.png';
            const file = new File([blob], name, { type: 'image/png' });
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
        });

        stopModalCamera();
        cameraModal.hide();
    });

    modalCloseBtn.addEventListener('click', stopModalCamera);
    cameraModalEl.addEventListener('hidden.bs.modal', stopModalCamera);

    function stopModalCamera() {
        if (modalMediaStream) {
            modalMediaStream.getTracks().forEach(t => t.stop());
            modalMediaStream = null;
            modalCameraVideo.srcObject = null;
        }
    }

    /* ---------- PREVIEW ---------- */
    function showPreview(src) {
        preview.src = src;
        preview.classList.remove('d-none');
        closePreviewBtn.classList.remove('d-none');
        previewActions.classList.remove('d-none');
    }
    
    function hidePreview() {
        preview.src = '';
        preview.classList.add('d-none');
        closePreviewBtn.classList.add('d-none');
        previewActions.classList.add('d-none');
        fileInput.value = '';
    }
    
    closePreviewBtn.addEventListener('click', hidePreview);
    retakePhotoBtn.addEventListener('click', () => { 
        hidePreview(); 
        openCameraModal('camera'); 
    });
    
    searchWithPhotoBtn.addEventListener('click', () => {
        if (!fileInput.files.length) {
            alert('No image to search.');
            return;
        }
        findSimilarBtn.click();
    });

    /* ---------- DRAG & DROP ---------- */
    const prevent = e => { e.preventDefault(); e.stopPropagation(); };
    ['dragenter','dragover'].forEach(ev => dropArea.addEventListener(ev, e => {
        prevent(e);
        dropArea.classList.add('highlight');
    }));
    ['dragleave','drop'].forEach(ev => dropArea.addEventListener(ev, e => {
        prevent(e);
        dropArea.classList.remove('highlight');
    }));
    
    dropArea.addEventListener('drop', e => {
        if (e.dataTransfer.files.length) {
            handleFiles(e.dataTransfer.files);
        }
    });
    
    dropArea.addEventListener('click', () => fileInput.click());

    function handleFiles(files) {
        const file = files[0];
        if (!file.type.match('image.*')) {
            alert('Please select an image.');
            return;
        }
        const r = new FileReader();
        r.onload = ev => {
            showPreview(ev.target.result);
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
        };
        r.readAsDataURL(file);
    }
    
    fileInput.addEventListener('change', e => {
        if (e.target.files.length) {
            handleFiles(e.target.files);
        }
    });

    /* ---------- SELECTION CONTROLS ---------- */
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
                            Download Selected as ZIP
                        </button>
                    </div>
                </div>
                <div id="downloadProgress" class="progress mt-2" style="display:none;">
                    <div class="progress-bar" role="progressbar" style="width:0%"></div>
                </div>
                <div id="downloadStatus" class="mt-2"></div>
            </div>`;
    }

    function createImageContainer(img, idx) {
        let url = img.url || img.src || img;
        if (typeof url === 'string') {
            url = url.trim();
            if (!url.startsWith('http')) {
                const base = location.protocol + '//' + location.host;
                url = url.startsWith('/') ? base + url : base + '/' + url;
            }
        }
        return `
            <div class="image-container position-relative d-inline-block m-2" data-index="${idx}" data-url="${url}">
                <img src="${url}" class="img-thumbnail" style="width:150px;height:150px;object-fit:cover;cursor:pointer;" alt="Similar Image"
                     onerror="this.parentElement.classList.add('image-error');this.style.opacity='0.5';">
                <div class="image-checkbox position-absolute top-0 end-0 m-1 bg-white border rounded-circle d-flex align-items-center justify-content-center"
                     style="width:25px;height:25px;cursor:pointer;">
                     <i class="bi bi-check-lg text-success" style="font-size:14px;"></i>
                </div>
                <div class="image-status position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white text-center py-1"
                     style="font-size:12px;display:none;">Loading...</div>
            </div>`;
    }

    function toggleImageSelection(container, index, url) {
        const cb = container.querySelector('.image-checkbox');
        if (selectedImages.has(url)) {
            selectedImages.delete(url);
            container.classList.remove('selected');
            cb.classList.remove('bg-success');
            cb.classList.add('bg-white');
        } else {
            selectedImages.add(url);
            container.classList.add('selected');
            cb.classList.remove('bg-white');
            cb.classList.add('bg-success');
        }
        updateSelectionUI();
    }

    function updateSelectionUI() {
        const cnt = document.getElementById('selectedCount');
        const btn = document.getElementById('downloadSelectedBtn');
        if (cnt) cnt.textContent = `${selectedImages.size} images selected`;
        if (btn) btn.disabled = selectedImages.size === 0;
    }

    function selectAllImages() {
        document.querySelectorAll('.image-container:not(.image-error)').forEach(c => {
            const url = c.dataset.url;
            selectedImages.add(url);
            c.classList.add('selected');
            c.querySelector('.image-checkbox').classList.remove('bg-white');
            c.querySelector('.image-checkbox').classList.add('bg-success');
        });
        updateSelectionUI();
    }

    function deselectAllImages() {
        document.querySelectorAll('.image-container').forEach(c => {
            c.classList.remove('selected');
            c.querySelector('.image-checkbox').classList.remove('bg-success');
            c.querySelector('.image-checkbox').classList.add('bg-white');
        });
        selectedImages.clear();
        updateSelectionUI();
    }

    async function downloadSelectedAsZip() {
        if (!selectedImages.size) {
            alert('Select at least one image.');
            return;
        }
        
        const btn = document.getElementById('downloadSelectedBtn');
        const prog = document.getElementById('downloadProgress');
        const status = document.getElementById('downloadStatus');
        const oldHtml = btn.innerHTML;
        
        try {
            prog.style.display = 'block';
            prog.querySelector('.progress-bar').style.width = '10%';
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Preparing...';
            btn.disabled = true;

            const urls = Array.from(selectedImages).map(u => {
                let v = u.trim();
                if (!v.startsWith('http')) {
                    const base = location.protocol + '//' + location.host;
                    v = v.startsWith('/') ? base + v : base + '/' + v;
                }
                return v;
            }).filter(v => {
                try {
                    new URL(v);
                    return true;
                } catch {
                    return false;
                }
            });

            if (!urls.length) {
                throw new Error('No valid URLs');
            }

            prog.querySelector('.progress-bar').style.width = '40%';
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Creating ZIP...';

            const response = await fetch("{{ route('api.downloadImagesZip') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    image_urls: urls,
                    company_id: companyId,
                    event_id: eventId
                })
            });

            if (!response.ok) {
                if (await handleAuthFailure(response)) return;
                const errorData = await response.json().catch(() => ({}));
                throw new Error(errorData.message || `HTTP ${response.status}`);
            }

            prog.querySelector('.progress-bar').style.width = '80%';
            const blob = await response.blob();
            
            if (blob.size === 0) {
                throw new Error('Downloaded file is empty');
            }

            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = `similar_images_${Date.now()}.zip`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(a.href);

            prog.querySelector('.progress-bar').style.width = '100%';
            status.innerHTML = `<div class="alert alert-success">Downloaded ${selectedImages.size} images</div>`;
            
            setTimeout(() => {
                prog.style.display = 'none';
                status.innerHTML = '';
            }, 3000);
            
        } catch (e) {
            console.error('Download error:', e);
            status.innerHTML = `<div class="alert alert-danger">Error: ${e.message}</div>`;
        } finally {
            btn.innerHTML = oldHtml;
            btn.disabled = selectedImages.size === 0;
        }
    }

    /* ---------- FIND SIMILAR ---------- */
    if (findSimilarBtn) {
        findSimilarBtn.addEventListener("click", async function() {
            if (!fileInput.files.length) {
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
            formData.append("image", fileInput.files[0]);

            try {
                const response = await fetch(`/search-similar/${eventId}`, {
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const contentType = response.headers.get('content-type');

                if (!response.ok) {
                    if (await handleAuthFailure(response)) return;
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
                    throw new Error('Server returned invalid response format.');
                }

                const data = await response.json();

                resultsContainer.innerHTML = "";

                if (data.success && data.matched_files && data.matched_files.length > 0) {
                    resultsContainer.innerHTML = `
                        <div class="alert alert-success mb-3">
                            <strong>Success!</strong> Found ${data.matched_files.length} similar image(s)
                        </div>
                        <h5 class="mb-3">Similar Images Found (${data.matched_files.length}):</h5>
                        ${createSelectionControls()}
                        <div id="imagesGrid" class="mt-3 text-center"></div>
                    `;

                    const imagesGrid = document.getElementById('imagesGrid');

                    data.matched_files.forEach((img, index) => {
                        const container = document.createElement('div');
                        container.innerHTML = createImageContainer(img, index);
                        const el = container.firstElementChild;
                        imagesGrid.appendChild(el);

                        const imgElement = el.querySelector('img');
                        const checkbox = el.querySelector('.image-checkbox');
                        
                        checkbox.addEventListener('click', function(e) {
                            e.stopPropagation();
                            toggleImageSelection(el, index, el.dataset.url);
                        });

                        imgElement.addEventListener('error', function() {
                            el.classList.add('image-error');
                            selectedImages.delete(el.dataset.url);
                            updateSelectionUI();
                        });
                    });

                    document.getElementById('selectAllBtn').addEventListener('click', selectAllImages);
                    document.getElementById('deselectAllBtn').addEventListener('click', deselectAllImages);
                    document.getElementById('downloadSelectedBtn').addEventListener('click', downloadSelectedAsZip);

                    updateSelectionUI();
                } 
                else if (data.success && (!data.matched_files || data.matched_files.length === 0)) {
                    resultsContainer.innerHTML = `
                        <div class="alert alert-info">
                            <h6>No Similar Faces Found</h6>
                            <p>No matching faces were detected in the images for this event.</p>
                        </div>
                    `;
                }
                else {
                    const errorMessage = data.message || 'An unexpected error occurred.';
                    resultsContainer.innerHTML = `
                        <div class="alert alert-danger">
                            <h6>Search Failed</h6>
                            <p><strong>Error:</strong> ${errorMessage}</p>
                        </div>
                    `;
                }

            } catch (error) {
                console.error("Search error:", error);
                resultsContainer.innerHTML = `
                    <div class="alert alert-danger">
                        <h6>Search Failed</h6>
                        <p><strong>Error:</strong> ${error.message}</p>
                    </div>
                `;
            }
        });
    }

    /* ---------- CSS ---------- */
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
        #drop-area.highlight {
            border-color: #007bff;
            background-color: rgba(0, 123, 255, 0.1);
        }
        #qrcode canvas {
            width:150px!important;
            height:150px!important;
            margin:0 auto;
            display:block;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,.1);
        }
    `;
    document.head.appendChild(style);
});
</script>

@endsection
