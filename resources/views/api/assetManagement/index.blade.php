<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->

<!-- [ Header ] end -->


<!-- [ Main Content ] start -->

<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Asset Management</li>
                    <li class="breadcrumb-item" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
            @include('api.layout.alerts')
        </div>

        <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center">
                <h5 class="card-title m-0 text-primary">{{ $breadcrumbTitle }}</h5>
            </div>

            <div class="col-md-6 d-flex justify-content-end gap-2">
                <a href="{{ route('api.assetManagement.report') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
                    Back
                </a>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <div class="card-body">
                    <form id="assetMasterForm" enctype="multipart/form-data">
                        @csrf
                        <div class="container-design">
                            <input type="hidden" name="company_id" value="{{$company_id}}">
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <label>Asset Category <span class="text-danger">*</span></label>
                                    <select name="asset_category" class="form-control input-design" required>
                                        <option value="">Select Category</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Asset Type <span class="text-danger">*</span></label>
                                    <select name="asset_type" class="form-control input-design" required>
                                        <option value="">Select Type</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Asset Description <span class="text-danger">*</span></label>
                                    <input type="text" name="asset_description" class="form-control input-design" required>
                                </div>
                                <div class="col-md-3">
                                    <label>Cost</label>
                                    <input type="text" name="value" class="form-control input-design">
                                </div>
                                <div class="col-md-3">
                                    <label>Make</label>
                                    <input type="text" name="make" class="form-control input-design">
                                </div>
                                <div class="col-md-3">
                                    <label>Model</label>
                                    <input type="text" name="asset_model" class="form-control input-design">
                                </div>
                                <div class="col-md-3">
                                    <label>Serial No</label>
                                    <input type="text" name="serial_no" class="form-control input-design">
                                </div>
                                <div class="col-md-3">
                                    <label>Issued To (ID)</label>
                                    <input type="text" name="issued_to_id" class="form-control input-design">
                                </div>
                                <div class="col-md-3">
                                    <label>Issued To (Name) <span class="text-danger">*</span></label>
                                    <input type="text" name="issued_to_name" class="form-control input-design" required>
                                </div>
                                <div class="col-md-3">
                                    <label>Issued Date <span class="text-danger">*</span></label>
                                    <input type="date" name="issued_date" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label>Issued Quantity <span class="text-danger">*</span></label>
                                    <input type="number" name="issued_quantity" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label>Issued By <span class="text-danger">*</span></label>
                                    <input type="text" name="issued_by" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label>Attachment</label>
                                    <input type="file" name="attachment" class="form-control" style="border: 1px solid #ced4da !important; display: block !important;">
                                </div>
                                <div class="col-md-8">
                                    <label>Remark</label>
                                    <input type="text" name="remark" class="form-control" required>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-center mt-3 gap-2">
                                <button type="button" class="btn btn-outline-dark btn-sm" onclick="document.getElementById('assetMasterForm').reset()" style="border-radius: 10px;">Cancel</button>
                                <button type="submit" id="submitBtn" class="btn btn-primary btn-sm btn-style">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Load Masters
        loadMasterData();

        // Check for edit ID in URL
        const urlParams = new URLSearchParams(window.location.search);
        const editId = urlParams.get('id');

        if (editId) {
            window.currentEditId = editId;
            // Wait a bit for masters to load before fetching details
            setTimeout(() => fetchAssetDetails(editId), 500);
        }

        async function loadMasterData() {
            const jwtToken = await fetchJwtToken();
            const headers = {
                'Authorization': 'Bearer ' + jwtToken,
                'X-Company-Id': '{{ $company_id }}'
            };

            // Load Categories
            $.ajax({
                url: API_BASE_URL + '/asset-categories',
                type: 'GET',
                headers: headers,
                success: function(data) {
                    let options = '<option value="">Select Category</option>';
                    data.forEach(item => {
                        options += `<option value="${item.id}">${item.name}</option>`;
                    });
                    document.querySelector('select[name="asset_category"]').innerHTML = options;
                }
            });

            // Load Types
            $.ajax({
                url: API_BASE_URL + '/asset-types',
                type: 'GET',
                headers: headers,
                success: function(data) {
                    let options = '<option value="">Select Type</option>';
                    data.forEach(item => {
                        options += `<option value="${item.id}">${item.name}</option>`;
                    });
                    document.querySelector('select[name="asset_type"]').innerHTML = options;
                }
            });
        }

        async function fetchAssetDetails(id) {
            const jwtToken = await fetchJwtToken();
            $.ajax({
                url: API_BASE_URL + '/asset-masters/' + id,
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'X-Company-Id': '{{ $company_id }}'
                },
                success: function(asset) {
                    // Populate form
                    const form = document.getElementById('assetMasterForm');
                    for (let key in asset) {
                        const input = form.querySelector(`[name="${key}"]`);
                        if (input && input.type !== 'file') {
                            input.value = asset[key];
                        }
                    }
                    document.getElementById('submitBtn').textContent = 'Update';
                }
            });
        }

        const waitForHandleFormSubmit = setInterval(() => {
            if (typeof handleFormSubmit === 'function') {
                clearInterval(waitForHandleFormSubmit);

                handleFormSubmit({
                    formId: 'assetMasterForm',
                    apiEndpoint: 'asset-masters',
                    beforeSubmit: (formData) => {
                        if (window.currentEditId) {
                            return {
                                url: `${API_BASE_URL}/asset-masters/${window.currentEditId}`,
                                method: 'POST', // We use POST + _method PUT for multipart compatibility
                                data: (function() {
                                    formData.append('_method', 'PUT');
                                    return formData;
                                })()
                            };
                        }
                    },
                    reloadCallback: () => {
                        alert(window.currentEditId ? "Asset updated successfully!" : "Asset created successfully!");
                        window.location.href = "{{ route('api.assetManagement.report') }}";
                    }
                });
            }
        }, 50);
    });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->