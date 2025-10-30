@extends('api.layout.app')
@section('content')

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<div class="page-header">
    <div class="page-block">
        <div class="row d-flex align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-2">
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
    <div class="col-md-12">
        <div class="card first-card">
            <div class="card second-card">
                <div class="card-body">
                    <div class="container">

                        <!-- TITLE -->
                        <h4 class="mb-2">Capture Photo</h4>

                        <!-- ROW 1: DROPZONE + QR CODE -->
                        <div class="row align-items-start">
                            <!-- LEFT: DROPZONE + CAMERA BUTTON -->
                            <div class="col-md-6">
                                <div class="text-end mb-2">
                                    <button id="openCameraBtn" class="btn btn-outline-primary btn-sm">
                                        Open Camera
                                    </button>
                                </div>

                                <div id="dropArea"
                                    class="drop-zone border border-primary rounded p-5 text-center mb-2"
                                    style="cursor:pointer;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64"
                                        fill="#0d6efd" class="bi bi-cloud-arrow-up mb-2"
                                        viewBox="0 0 16 16">
                                        <path fill-rule="evenodd"
                                            d="M7.646 5.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708l2-2z" />
                                        <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z" />
                                    </svg>
                                    <p class="text-muted">Drag & drop or click to browse</p>
                                </div>
                                <input type="file" id="fileInput" name="image[]" accept="image/*"
                                    class="d-none">
                            </div>

                            <!-- RIGHT: QR CODE -->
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

                        <!-- ROW 2: CAPTURED PHOTO (SHOWS ONLY AFTER CAPTURE) -->
                        <div class="row mt-4">
                            <div class="col-md-6 d-none" id="capturePreviewContainer">
                                <h4 class="mb-2">Captured Photo</h4>
                                <div class="border rounded p-3 text-center bg-light">
                                    <img id="capturePreviewImg" src="" class="img-fluid rounded" style="max-height:180px; width:auto; height:auto; max-width:100%;">
                                    <div class="mt-3 d-flex gap-2 justify-content-center">
                                        <button id="useCapturedBtn" class="btn btn-success btn-sm">Find Similar</button>
                                        <button id="retakeBtn" class="btn btn-outline-secondary btn-sm">Retake</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden Inputs -->
                        <input type="hidden" id="company_id" value="{{ $company_id }}" readonly>
                        <input type="hidden" id="event_id" value="{{ $event_id }}" readonly>

                        <!-- Results -->
                        <div id="similarResults" class="mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CAMERA MODAL -->
<div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Take a Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0 bg-dark">
                <video id="cameraVideo" autoplay playsinline
                    style="width:100%;max-width:100%;height:auto;border-radius:8px;"></video>
            </div>
            <div class="modal-footer justify-content-center gap-2">
                <button id="captureBtn" class="btn btn-success">Capture Photo</button>
                <button id="closeCameraModalBtn" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        /* ---------- DOM ELEMENTS ---------- */
        const qrcodeDiv = document.getElementById('qrcode');
        const refreshQRCode = document.getElementById('refreshQRCode');
        const scanQrBtn = document.getElementById('scanQrBtn');
        const openCameraBtn = document.getElementById('openCameraBtn');
        const dropArea = document.getElementById('dropArea');
        const fileInput = document.getElementById('fileInput');
        const resultsContainer = document.getElementById('similarResults');
        const companyId = document.getElementById('company_id').value;
        let eventId = document.getElementById('event_id').value;

        let cameraStream = null;
        const selectedImages = new Set();
        let currentImageBlob = null;
        let currentCaptureDataURL = null;

        const cameraModalEl = document.getElementById('cameraModal');
        const cameraModal = new bootstrap.Modal(cameraModalEl);
        const cameraVideo = document.getElementById('cameraVideo');
        const captureBtn = document.getElementById('captureBtn');
        const capturePreviewContainer = document.getElementById('capturePreviewContainer');
        const capturePreviewImg = document.getElementById('capturePreviewImg');
        const useCapturedBtn = document.getElementById('useCapturedBtn');
        const retakeBtn = document.getElementById('retakeBtn');

        /* ---------- QR CODE ---------- */
        function generateQR() {
            qrcodeDiv.innerHTML = '';

            const origin = location.origin; 
            const publicPath = '/api/search-similar';
            const url = `${origin}${publicPath}/${eventId}?t=${Date.now()}`;
            new QRCode(qrcodeDiv, {
                text: url,
                width: 150,
                height: 150,
                colorDark: '#000000',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H
            });
        }
        refreshQRCode.addEventListener('click', () => {
            generateQR();
            const txt = refreshQRCode.innerHTML;
            refreshQRCode.innerHTML = 'Refreshed!';
            refreshQRCode.disabled = true;
            setTimeout(() => {
                refreshQRCode.innerHTML = txt;
                refreshQRCode.disabled = false;
            }, 1500);
        });

        /* ---------- CAMERA ---------- */
        async function openCameraInModal() {
            try {
                stopCameraStream();
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user'
                    }
                });
                cameraVideo.srcObject = cameraStream;
                cameraModal.show();
            } catch (err) {
                alert('Camera access denied: ' + err.message);
            }
        }

        function stopCameraStream() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(t => t.stop());
                cameraStream = null;
                cameraVideo.srcObject = null;
            }
        }

        function capturePhoto() {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            canvas.width = cameraVideo.videoWidth;
            canvas.height = cameraVideo.videoHeight;
            ctx.drawImage(cameraVideo, 0, 0);
            const dataURL = canvas.toDataURL('image/jpeg', 0.9);
            currentCaptureDataURL = dataURL;
            canvas.toBlob(blob => {
                currentImageBlob = blob;
                const file = new File([blob], `capture_${Date.now()}.jpg`, {
                    type: 'image/jpeg'
                });
                const dt = new DataTransfer();
                dt.items.add(file);
                fileInput.files = dt.files;
            }, 'image/jpeg', 0.9);
            stopCameraStream();
            cameraModal.hide();
            showCapturePreview(dataURL);
        }

        function showCapturePreview(src) {
            capturePreviewImg.src = src;
            capturePreviewContainer.classList.remove('d-none');
        }

        function hideCapturePreview() {
            capturePreviewContainer.classList.add('d-none');
            capturePreviewImg.src = '';
            currentCaptureDataURL = null;
            currentImageBlob = null;
            fileInput.value = '';
            resultsContainer.innerHTML = '';
        }
        captureBtn.addEventListener('click', capturePhoto);
        cameraModalEl.addEventListener('hidden.bs.modal', stopCameraStream);
        openCameraBtn.addEventListener('click', openCameraInModal);
        scanQrBtn.addEventListener('click', openCameraInModal);

        /* ---------- DRAG & DROP + FILE INPUT — FULLY WORKING ---------- */
        ['dragenter', 'dragover'].forEach(ev => dropArea.addEventListener(ev, e => {
            e.preventDefault();
            e.stopPropagation();
            dropArea.classList.add('highlight');
        }));
        ['dragleave', 'drop'].forEach(ev => dropArea.addEventListener(ev, e => {
            e.preventDefault();
            e.stopPropagation();
            dropArea.classList.remove('highlight');
        }));
        dropArea.addEventListener('drop', e => {
            const files = e.dataTransfer.files;
            if (files.length) handleUploadedFile(files[0]);
        });
        dropArea.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', e => {
            if (e.target.files.length) handleUploadedFile(e.target.files[0]);
        });

        function handleUploadedFile(file) {
            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image');
                return;
            }
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
            // DO NOT SHOW PREVIEW — WAIT FOR CAPTURE
            hideCapturePreview();
            resultsContainer.innerHTML = '<div class="alert alert-info">Image selected. Now capture a photo using the camera to search.</div>';
        }

        /* ---------- USE & RETAKE ---------- */
        useCapturedBtn.addEventListener('click', () => {
            if (fileInput.files.length && currentCaptureDataURL) {
                autoFindSimilar();
            } else {
                alert('Please capture a photo first.');
            }
        });
        retakeBtn.addEventListener('click', () => {
            hideCapturePreview();
            openCameraInModal();
        });

        /* ---------- URL PARAMS ---------- */
        const urlParams = new URLSearchParams(location.search);
        if (urlParams.get('event_id')) {
            eventId = urlParams.get('event_id');
            document.getElementById('event_id').value = eventId;
        }

        /* ---------- SEARCH ---------- */
        async function fetchJwtToken() {
            const res = await fetch('/get-token');
            if (!res.ok) throw new Error('Token fetch failed');
            const json = await res.json();
            if (!json.token) throw new Error('No token');
            return json.token;
        }
        async function autoFindSimilar() {
            if (!fileInput.files.length || !currentCaptureDataURL) {
                resultsContainer.innerHTML = `<div class="alert alert-danger">No photo captured.</div>`;
                return;
            }
            resultsContainer.innerHTML = `<div class="text-center py-4">
                <div class="spinner-border text-primary me-2"></div>
                <span class="text-info">Searching for similar faces...</span>
            </div>`;
            const form = new FormData();
            form.append('image', fileInput.files[0]);
            try {
                const token = await fetchJwtToken();
                const resp = await fetch(`{{ url('api/search-similar') }}/${eventId}`, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: form
                });
                if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
                const data = await resp.json();
                renderResults(data);
            } catch (err) {
                resultsContainer.innerHTML = `<div class="alert alert-danger">Search failed: ${err.message}</div>`;
            }
        }

        /* ---------- RESULTS ---------- */
        function renderResults(data) {
            selectedImages.clear();
            resultsContainer.innerHTML = '';
            if (!data.success || !data.similar_images?.length) {
                resultsContainer.innerHTML = `<div class="alert alert-info">
                    <h6>No matches found</h6>
                    <p>${data.message || 'Try a different photo.'}</p>
                </div>`;
                return;
            }
            const ctrlId = `selCtrl_${Date.now()}`;
            resultsContainer.innerHTML = `
                <div class="alert alert-success mb-2">Found ${data.similar_images.length} similar image(s)</div>
                <div id="${ctrlId}" class="selection-controls mb-2 p-3 bg-light border rounded"></div>
                <div id="grid_${ctrlId}" class="text-center mt-3"></div>
            `;
            const ctrl = document.getElementById(ctrlId);
            const grid = document.getElementById(`grid_${ctrlId}`);
            ctrl.innerHTML = `
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <button class="btn btn-sm btn-outline-primary me-2" data-act="all">Select All</button>
                        <button class="btn btn-sm btn-outline-secondary me-2" data-act="none">Deselect All</button>
                        <span class="text-muted">0 selected</span>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-sm btn-success" data-act="zip" disabled>Download ZIP</button>
                    </div>
                </div>
                <div class="progress mt-2" style="display:none;"><div class="progress-bar" style="width:0%"></div></div>
                <div class="mt-2"></div>
            `;
            data.similar_images.forEach(img => {
                const url = img.url || img;
                const div = document.createElement('div');
                div.className = 'image-container position-relative d-inline-block m-2';
                div.dataset.url = url;
                div.innerHTML = `
                    <img src="${url}" class="img-thumbnail" style="width:150px;height:150px;object-fit:cover;">
                    <div class="image-checkbox position-absolute top-0 end-0 m-1 bg-white border rounded-circle d-flex align-items-center justify-content-center"
                         style="width:25px;height:25px;cursor:pointer;">
                        <span class="checkmark" style="display:none;">Check</span>
                    </div>
                `;
                grid.appendChild(div);
                div.querySelector('.image-checkbox').onclick = e => {
                    e.stopPropagation();
                    if (selectedImages.has(url)) {
                        selectedImages.delete(url);
                        div.classList.remove('selected');
                        div.querySelector('.checkmark').style.display = 'none';
                    } else {
                        selectedImages.add(url);
                        div.classList.add('selected');
                        div.querySelector('.checkmark').style.display = 'inline';
                    }
                    updateCtrl(ctrl);
                };
            });
            ctrl.querySelector('[data-act="all"]').onclick = () => {
                grid.querySelectorAll('.image-container').forEach(c => {
                    const u = c.dataset.url;
                    if (!selectedImages.has(u)) {
                        selectedImages.add(u);
                        c.classList.add('selected');
                        c.querySelector('.checkmark').style.display = 'inline';
                    }
                });
                updateCtrl(ctrl);
            };
            ctrl.querySelector('[data-act="none"]').onclick = () => {
                selectedImages.clear();
                grid.querySelectorAll('.image-container').forEach(c => {
                    c.classList.remove('selected');
                    c.querySelector('.checkmark').style.display = 'none';
                });
                updateCtrl(ctrl);
            };
            ctrl.querySelector('[data-act="zip"]').onclick = () => downloadZip(ctrl);

            function updateCtrl(c) {
                c.querySelector('span').textContent = `${selectedImages.size} selected`;
                c.querySelector('[data-act="zip"]').disabled = selectedImages.size === 0;
            }
        }

        async function downloadZip(ctrl) {
            if (selectedImages.size === 0) return;
            const prog = ctrl.querySelector('.progress');
            const bar = prog.querySelector('.progress-bar');
            const btn = ctrl.querySelector('[data-act="zip"]');
            const old = btn.innerHTML;
            prog.style.display = 'block';
            bar.style.width = '10%';
            btn.innerHTML = 'Preparing...';
            btn.disabled = true;
            try {
                const token = await fetchJwtToken();
                const resp = await fetch("{{ route('api.downloadImagesZip') }}", {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        image_urls: Array.from(selectedImages),
                        company_id: companyId,
                        event_id: eventId
                    })
                });
                if (!resp.ok) throw new Error('Download failed');
                bar.style.width = '70%';
                const blob = await resp.blob();
                const a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = 'similar_images.zip';
                a.click();
                URL.revokeObjectURL(a.href);
                bar.style.width = '100%';
                ctrl.querySelector('div.mt-2').innerHTML = `<div class="alert alert-success">Downloaded ${selectedImages.size} images</div>`;
                setTimeout(() => prog.style.display = 'none', 3000);
            } catch (e) {
                ctrl.querySelector('div.mt-2').innerHTML = `<div class="alert alert-danger">Download error: ${e.message}</div>`;
            } finally {
                btn.innerHTML = old;
                btn.disabled = selectedImages.size === 0;
            }
        }

        /* ---------- INIT ---------- */
        generateQR();
        capturePreviewContainer.classList.add('d-none');
    });
</script>

<style>
    .image-container {
        transition: all .3s;
        border: 2px solid transparent;
        border-radius: 8px;
        overflow: hidden;
    }

    .image-container:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
    }

    .image-container.selected {
        border-color: #28a745;
    }

    #dropArea.highlight {
        border-color: #007bff;
        background: rgba(0, 123, 255, .1);
    }

    #qrcode canvas {
        width: 150px !important;
        height: 150px !important;
        margin: 0 auto;
        display: block;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
</style>

@endsection