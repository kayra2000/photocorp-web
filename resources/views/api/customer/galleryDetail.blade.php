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
                    <li class="breadcrumb-item"><a href="{{ route('api.customer.galleries') }}">My Galleries</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
            @include('api.layout.alerts')
            <div class="row align-items-center">
                <div class="col-md-4">
                    <h5 class="card-title m-0 text-primary">Gallery Detail</h5>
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
                    <form id="imageSelectionForm" action="javascript:void(0)">
                        @csrf
                        <div class="row">
                             <div class="col text-end">
                                <a href="{{ route('api.customer.faceRec', ['id' => $event_id]) }}">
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
                                            <strong>Event:</strong> {{ $multiple_image['event_name']['name'] ?? '' }}
                                        </p>
                                        <p class="mb-0">
                                            <strong>Ceremony:</strong> {{ $multiple_image['ceremony']['name'] ?? '' }}
                                        </p>
                                        <p class="mb-0">
                                            <strong>Selection:</strong> {{ $multiple_image['id'] ?? '' }}
                                        </p>
                                    </div>
                                </div>

                                <input type="hidden" name="company_id" value="{{ $company_id }}" readonly>
                                <input type="hidden" name="customer_id" value="{{ $customer_id }}" readonly>
                                <input type="hidden" name="event_id" value="{{ $event_id }}" readonly>
                                <input type="hidden" name="ceremony_id" value="{{ $ceremony_id }}" readonly>
                                
                                @if (!empty($multiple_image['eventImages']))
                                <div class="gallery row" id="imageGallery">
                                    @foreach ($multiple_image['eventImages'] as $idx => $imgObj)
                                    <div class="col-md-3 mb-4">
                                        <div class="image-container">
                                            <img src="{{ $baseUrl . '/storage/' . $imgObj['image'] }}"
                                                alt="Gallery Image #{{ $idx + 1 }}" class="img-fluid rounded">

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
                                @else
                                <div class="text-center p-5">
                                    <p class="text-muted">No images found in this gallery.</p>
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
                            <a href="{{ route('api.customer.galleries') }}" class="btn btn-outline-dark btn-sm me-2" style="border-radius: 10px;">Back</a>
                            <button type="submit" class="btn btn-primary btn-sm btn-style">Save Selections</button>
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

        function updateCheckedCount() {
            const gallery = document.getElementById('imageGallery');
            const visibleChecked = gallery ?
                gallery.querySelectorAll('.image-container .circle-checkbox:checked').length :
                0;

            if (checkedCountSpan) checkedCountSpan.innerText = visibleChecked;

            if (selectAllCheckbox) {
                const totalVisible = gallery ? gallery.querySelectorAll('.image-container .circle-checkbox').length : 0;
                selectAllCheckbox.checked = (visibleChecked === totalVisible && totalVisible > 0);
            }
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateCheckedCount();
            });
        }

        checkboxes.forEach((cb) => {
            cb.addEventListener('change', updateCheckedCount);
        });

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
        }

        modalCheckbox.addEventListener('change', function() {
            checkboxes[currentIndex].checked = this.checked;
            updateCheckedCount();
        });

        closeModal.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        prevBtn.addEventListener('click', function(e) {
            e.preventDefault();
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            updateModal(currentIndex);
        });

        nextBtn.addEventListener('click', function(e) {
            e.preventDefault();
            currentIndex = (currentIndex + 1) % images.length;
            updateModal(currentIndex);
        });

        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });

        updateCheckedCount();
    });

    // Save Selection Logic
    document.getElementById('imageSelectionForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        const url = `${API_BASE_URL}/event-upload-image/{{ $multiple_image['id'] }}`;

        try {
            const confirm = await Swal.fire({
                title: 'Save Selections?',
                text: 'Are you sure you want to save your image selections?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'Cancel'
            });

            if (!confirm.isConfirmed) return;

            formData.append('_method', 'PUT');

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
                    title: 'Selections Saved',
                    text: 'Your image selections have been successfully updated.',
                    confirmButtonText: 'OK'
                });
            } else {
                showAlert('error', result.message || 'Something went wrong');
            }
        } catch (err) {
            showAlert('error', err.message);
        }
    });

    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>

@endsection
