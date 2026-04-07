@extends('api.layout.app')
@section('content')


<style>
    /* Modal itself */
    .modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        text-align: center;
    }

    /* Close button (top-right corner) */
    .modal .close {
        position: absolute;
        top: 15px;
        right: 25px;
        color: #fff;
        font-size: 35px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .modal .close:hover {
        color: #ff4d4d;
    }

    /* Centered content */
    .modal-caption {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
    }

    /* Image container */
    .modal-image-container {
        position: relative;
        display: inline-block;
    }

    .modal-image-container img {
        max-width: 80vw;
        max-height: 80vh;
        border-radius: 10px;
    }
</style>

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
                    <h5 class="card-title m-0 text-primary">Image Upload</h5>
                </div>
            </div>

            @if (!empty($multiple_image['eventImages']))
            <div class="text-center my-3">
                <div class="p-2 d-inline-block rounded shadow" style="background: #e0f7fa; color: #00796b; font-weight: bold; font-size: 1.25rem;">
                    ✅ Total Selected: <span id="checkedCount">0</span>
                </div>
                <div class="form-check d-inline-block ms-3">
                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox">
                    <label for="selectAllCheckbox" class="form-check-label fw-semibold">Select All</label>
                </div>
            </div>
            @endif





        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card">
                <div class="card-body">
                    <form id="imageUploadForm" enctype="multipart/form-data" action="javascript:void(0)">
                        @csrf
                        <div class="row">
                              <div class="col text-end">
                                <button type="button" class="btn btn-primary btn-sm btn-style mx-2" id="toggleSelectedImages" data-filter="all">
                                    Customer Selected Images
                                </button>
                                <a href="{{ route('api.faceRecImageByEventId', ['id' => $event_id]) }}">
                                    <button type="button" class="btn btn-primary btn-sm btn-style">
                                        Face Recognition
                                    </button>
                                </a>
                            </div>
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">{{ $breadcrumbTitle }}</h5>

                                    <div class="d-flex gap-3">
                                        <p class="mb-0">
                                            <strong>Event:</strong> {{ $service_details['event_name'] ?? ($multiple_image['event_name'] ?? '') }}
                                        </p>
                                        <p class="mb-0">
                                            <strong>Ceremony:</strong> {{ $service_details['ceremony_name'] ?? ($multiple_image['ceremony_name'] ?? '') }}
                                        </p>
                                        <p class="mb-0">
                                            <strong>Service:</strong> {{$service_details['service_id'] ?? $multiple_image['service_id'] ?? '' }}
                                        </p>
                                    </div>

                                </div>

                                <input type="hidden" name="company_id" value="{{ $company_id }}" readonly>
                                <input type="hidden" name="customer_id" value="{{ $customer_id ?? ($service_details['customer_id'] ?? ($multiple_image['customer_id'] ?? '')) }}" readonly>
                                <input type="hidden" name="event_id" value="{{ $event_id ?? ($service_details['event_id'] ?? ($multiple_image['event_id'] ?? '')) }}" readonly>
                                <input type="hidden" name="ceremony_id" value="{{ $ceremony_id ?? ($service_details['ceremony_id'] ?? ($multiple_image['ceremony_id'] ?? '')) }}" readonly>
                                <input type="hidden" name="service_id" value="{{ $booking_for_name ?? '' }}" readonly>
                                <input type="hidden" name="crew_id" value="{{ $crew_id ?? ($service_details['crew_id'] ?? ($multiple_image['crew_id'] ?? '')) }}" readonly>
                                <input type="hidden" name="upload_date" value="{{ date('Y-m-d') }}" readonly>



                                @if (!empty($multiple_image['eventImages']))
                                <div class="gallery row" id="imageGallery">
                                    @foreach ($multiple_image['eventImages'] as $idx => $imgObj)
                                    <div class="col-md-3 mb-4 image-col" data-approved="{{ $imgObj['customer_approved'] }}">
                                        <div class="image-container">
                                            <img src="{{ $baseUrl . '/storage/' . $imgObj['image'] }}"
                                                alt="Uploaded #{{ $idx + 1 }}" class="img-fluid rounded">

                                            <input type="checkbox" class="circle-checkbox"
                                                id="check{{ $imgObj['id'] }}" name="customer_approved[]"
                                                value="{{ $imgObj['id'] }}"
                                                {{ $imgObj['customer_approved'] == 1 ? 'checked' : '' }}>
                                            <label for="check{{ $imgObj['id'] }}"
                                                class="circle-checkbox-label"></label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="image-upload-container">
                                    <!-- Drag and Drop Area -->
                                    <div id="drop-area" class="drop-zone border rounded p-5 text-center">
                                        <!-- PREVIEW SECTION (Newly uploaded images) -->
                                        <div id="preview-section" class="mt-4 d-none">
                                            <div class="row" id="image-preview-container">
                                            </div>
                                        </div>

                                    
                                        <svg id="upload-icon" xmlns="http://www.w3.org/2000/svg"
                                            style="display: inline;" width="48" height="48" fill="#6c757d"
                                            class="bi bi-cloud-arrow-up mb-2" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M7.646 5.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708l2-2z" />
                                            <path
                                                d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z" />
                                        </svg>
                                        <p class="text-muted">Drag & drop your images here or click to browse</p>
                                        <input type="file" id="fileInput" name="image[]" accept="image/*"
                                            multiple class="d-none">
                                        <button type="button" class="btn btn-primary mt-2"
                                            onclick="document.getElementById('fileInput').click()">Select
                                            Images</button>
                                    </div>
                                </div>
                                @else
                                <div class="image-upload-container">
                                    <!-- Drag and Drop Area -->
                                    <div id="drop-area" class="drop-zone border rounded p-5 text-center">
                                        <div id="preview-section" class="mt-4 d-none">
                                            <div class="row" id="image-preview-container">
                                            </div>
                                        </div>
                                        <svg id="upload-icon" xmlns="http://www.w3.org/2000/svg"
                                            style="display: inline;" width="48" height="48" fill="#6c757d"
                                            class="bi bi-cloud-arrow-up mb-2" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M7.646 5.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708l2-2z" />
                                            <path
                                                d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z" />
                                        </svg>
                                        <p class="text-muted">Drag & drop your images here or click to browse</p>
                                        <input type="file" id="fileInput" name="image[]" accept="image/*"
                                            multiple class="d-none">
                                        <button type="button" class="btn btn-primary mt-2"
                                            onclick="document.getElementById('fileInput').click()">Select
                                            Images</button>
                                    </div>
                                </div>
                                @endif
                                <div id="imageModal" class="modal">
                                    <span class="close" id="closeModal">&times;</span>
                                    <div class="modal-caption">
                                        <button id="prevBtn" class="nav-button me-5"><i
                                                class="fa-solid fa-backward"></i></button>
                                        <div class="modal-image-container">
                                            <img class="modal-text" id="modalImage">
                                            <input type="checkbox" class="circle-checkbox modal-checkbox"
                                                id="modalCheck">
                                            <label for="modalCheck" class="circle-checkbox-label"></label>
                                        </div>
                                       

                                        <button id="nextBtn" class="nav-button ms-5"><i
                                                class="fa-solid fa-forward"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-center">
                            <button type="button" class="btn btn-outline-dark btn-sm me-2"
                                style="border-radius: 10px;">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm btn-style">{{ isset($multiple_image) ? 'Upload' : 'Upload' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const gallery = document.getElementById('imageGallery');
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const modalCheckbox = document.getElementById('modalCheck');
        const closeModal = document.getElementById('closeModal');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const checkboxes = document.querySelectorAll('.circle-checkbox');
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        const checkedCountSpan = document.getElementById('checkedCount');
        const imageContainers = gallery ? gallery.querySelectorAll('.image-container') : [];
        const images = gallery ? gallery.querySelectorAll('.image-container img') : [];

        let currentIndex = 0;

        // ✅ Update count display
        function updateCheckedCount() {
            const gallery = document.getElementById('imageGallery');
            const visibleChecked = gallery ?
                gallery.querySelectorAll('.image-container .circle-checkbox:checked').length :
                0;

            document.getElementById('checkedCount').innerText = visibleChecked;

            if (selectAllCheckbox) {
                const totalVisible = gallery ? gallery.querySelectorAll('.image-container .circle-checkbox').length : 0;
                selectAllCheckbox.checked = (visibleChecked === totalVisible);
            }
        }

        // ✅ Toggle all checkboxes with Select All
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateCheckedCount();
            });
        }

        // ✅ Count updates on individual checkbox change
        checkboxes.forEach((cb, index) => {
            cb.addEventListener('change', updateCheckedCount);
        });

        // ✅ Modal handling
        if (gallery) {
            gallery.addEventListener('click', function(e) {
                if (e.target.tagName === 'IMG') {
                    currentIndex = Array.from(images).indexOf(e.target);
                    updateModal(currentIndex);
                    modal.style.display = 'flex';
                }
            });
        }

        function updateModal(index) {
            modalImage.src = images[index].src;
            modalCheckbox.checked = checkboxes[index].checked;
            modalImage.setAttribute('data-id', imageContainers[index].getAttribute('data-id'));
        }

        modalCheckbox.addEventListener('change', function() {
            checkboxes[currentIndex].checked = this.checked;
            updateCheckedCount();
        });

        closeModal.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });

        // ✅ Drag-and-drop upload preview
        const imageInput = document.getElementById('imageInput');
        const preview = document.getElementById('preview');
        const dropArea = document.getElementById('drop-area');

        if (imageInput && dropArea) {
            imageInput.addEventListener('change', handleFileSelect);

            dropArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                dropArea.classList.add('highlight');
            });

            dropArea.addEventListener('dragleave', function() {
                dropArea.classList.remove('highlight');
            });

            dropArea.addEventListener('drop', function(e) {
                e.preventDefault();
                dropArea.classList.remove('highlight');

                if (e.dataTransfer.files.length) {
                    imageInput.files = e.dataTransfer.files;
                    handleFileSelect(e);
                }
            });

            function handleFileSelect(e) {
                const files = e.target.files || e.dataTransfer.files;
                if (files.length) {
                    const file = files[0];
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (preview) {
                            preview.src = e.target.result;
                            preview.style.display = 'block';
                        }
                    };
                    reader.readAsDataURL(file);
                }
            }
        }

        updateCheckedCount();

        // ✅ Toggle Selected Images Filter
        const toggleSelectedBtn = document.getElementById('toggleSelectedImages');
        const uploadContainers = document.querySelectorAll('.image-upload-container');
        const submitBtn = document.querySelector('button[type="submit"]');

        function findVisibleIndex(index, direction) {
            let nextIndex = index;
            const total = images.length;
            for (let i = 0; i < total; i++) {
                nextIndex = (nextIndex + direction + total) % total;
                const col = images[nextIndex].closest('.image-col');
                if (col && col.style.display !== 'none') {
                    return nextIndex;
                }
            }
            return index;
        }

        if (toggleSelectedBtn) {
            toggleSelectedBtn.addEventListener('click', function() {
                const imageCols = document.querySelectorAll('.image-col');
                const currentFilter = this.getAttribute('data-filter');
                
                if (currentFilter === 'all') {
                    // Show only selected
                    let found = false;
                    imageCols.forEach(col => {
                        const checkbox = col.querySelector('.circle-checkbox');
                        if (checkbox && checkbox.checked) {
                            col.style.display = 'block';
                            found = true;
                        } else {
                            col.style.display = 'none';
                        }
                    });

                    if (!found) {
                        Swal.fire({
                            icon: 'info',
                            title: 'No Selection',
                            text: 'No images are currently selected/approved by the customer.',
                            confirmButtonColor: '#3085d6'
                        });
                        // Don't change filter state if nothing found
                        imageCols.forEach(col => col.style.display = 'block');
                        return;
                    }

                    this.innerText = 'Show All Images';
                    this.setAttribute('data-filter', 'selected');
                    this.classList.remove('btn-info');
                    this.classList.add('btn-warning');

                    // Hide upload features
                    uploadContainers.forEach(container => container.style.display = 'none');
                    if (submitBtn) submitBtn.style.display = 'none';
                } else {
                    // Show all
                    imageCols.forEach(col => col.style.display = 'block');
                    this.innerText = 'Customer Selected Images';
                    this.setAttribute('data-filter', 'all');
                    this.classList.remove('btn-warning');
                    this.classList.add('btn-info');

                    // Show upload features
                    uploadContainers.forEach(container => container.style.display = 'block');
                    if (submitBtn) submitBtn.style.display = 'block';
                }
            });
        }

        // Updated modal navigation to respect filters
        prevBtn.addEventListener('click', function(e) {
            e.preventDefault();
            currentIndex = findVisibleIndex(currentIndex, -1);
            updateModal(currentIndex);
        });

        nextBtn.addEventListener('click', function(e) {
            e.preventDefault();
            currentIndex = findVisibleIndex(currentIndex, 1);
            updateModal(currentIndex);
        });
    });
</script>



<script>
    const imageUpload = @json($event_upload_id ?? null);
</script>
<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>

<script>
    const dropZone = document.getElementById("drop-area");
    const fileInput = document.getElementById("fileInput");
    const previewSection = document.getElementById("preview-section");
    const previewContainer = document.getElementById("image-preview-container");
    const uploadIcon = document.getElementById("upload-icon");
    let selectedFiles = [];

    // ========= DRAG & DROP HANDLING =========
    ["dragenter", "dragover", "dragleave", "drop"].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
        });
    });

    ["dragenter", "dragover"].forEach(() => dropZone.classList.add("border-primary"));
    ["dragleave", "drop"].forEach(() => dropZone.classList.remove("border-primary"));

    dropZone.addEventListener("drop", (e) => {
        const files = Array.from(e.dataTransfer.files);
        handleFiles(files);
    });

    // ========= FILE INPUT HANDLING =========
    fileInput.addEventListener("change", function() {
        const files = Array.from(fileInput.files);
        handleFiles(files);
        fileInput.value = ''; // reset input
    });

    // ========= HANDLE FILES =========
    function handleFiles(files) {
        files.forEach((file) => {
            if (!file.type.startsWith('image/')) return;

            selectedFiles.push(file);

            const index = selectedFiles.length - 1;
            const reader = new FileReader();
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-md-3 position-relative mb-3';
                col.innerHTML = `
                    <div class="border rounded p-2">
                        <img src="${e.target.result}" class="img-fluid rounded" style="max-height:150px;" />
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" 
                                data-index="${index}" title="Remove">&times;</button>
                    </div>`;
                previewContainer.appendChild(col);
            };
            reader.readAsDataURL(file);
        });

        previewSection.classList.remove("d-none");
        if (selectedFiles.length > 0) {
            uploadIcon.style.display = 'none';
        }
    }

    // ========= REMOVE IMAGE =========
    previewContainer.addEventListener('click', function(e) {
        if (e.target.tagName === 'BUTTON') {
            const index = parseInt(e.target.getAttribute('data-index'));
            selectedFiles.splice(index, 1);

            // Clear previews
            previewContainer.innerHTML = '';

            // Re-render previews
            selectedFiles.forEach((file, newIndex) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-md-3 position-relative mb-3';
                    col.innerHTML = `
                        <div class="border rounded p-2">
                            <img src="${e.target.result}" class="img-fluid rounded" style="max-height: 150px;" />
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" 
                                    data-index="${newIndex}" title="Remove">&times;</button>
                        </div>`;
                    previewContainer.appendChild(col);
                };
                reader.readAsDataURL(file);
            });

            // Reset UI if no files left
            if (selectedFiles.length === 0) {
                uploadIcon.style.display = 'inline';
                previewSection.classList.add('d-none');
            }
        }
    });
</script>

<script>
    const redirectId = "{{ $crew_id ?? '' }}";
    const redirectEditId = "{{ $event_id ?? '' }}";

    document.getElementById('imageUploadForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);

        if (typeof selectedFiles !== 'undefined' && selectedFiles.length > 0) {
            selectedFiles.forEach(file => {
                if (file.size > 0) {
                    formData.append('image[]', file);
                }
            });
        }

        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        const isEdit = typeof imageUpload !== 'undefined' && imageUpload !== null;
        const url = isEdit ?
            `${API_BASE_URL}/event-upload-image/${imageUpload}` :
            `${API_BASE_URL}/event-upload-image`;

        try {
            // First confirmation BEFORE sending to server
            const confirmBeforeSubmit = await Swal.fire({
                title: isEdit ? 'Confirm Edit' : 'Confirm Upload',
                text: isEdit ?
                    'Are you sure you want to approve these images?' : 'Are you sure you want to upload these images?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'Cancel'
            });

            if (!confirmBeforeSubmit.isConfirmed) return;

            if (isEdit) {
                formData.append('_method', 'PUT');
            }

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: formData
            });

            const result = await response.json();

            if (response.ok) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Images Saved',
                    html: `Your images have been successfully ${isEdit ? 'updated' : 'uploaded'}.`,
                    confirmButtonText: 'OK'
                });

                if (!isEdit) {
                    form.reset();
                    selectedFiles = [];
                    previewContainer.innerHTML = '';
                    previewSection.classList.add('d-none');
                }
                // 👇 Redirect logic
                if (isEdit) {
                    window.location.href = "{{ url('api/post-production-data') }}/" + redirectEditId;
                } else {
                    window.location.href = "{{ url('api/crew-account-details') }}/" + redirectId;
                }
            } else {
                showAlert('error', result.message || 'Something went wrong');
            }
        } catch (err) {
            showAlert('error', err.message);
        }
    });
</script>




<!-- Footer Start -->
@endsection
<!-- Footer End -->