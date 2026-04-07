@extends('api.layout.app')
@section('content')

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
              
                <a href="{{ route('api.assetManagement.index') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
                     <i class="fas fa-plus mr-1" style="margin-right: 5px;"></i> Create Asset
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Return History Modal -->
<div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="historyModalLabel"><i class="fas fa-history me-2"></i> Return History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">Date</th>
                                <th>Qty</th>
                                <th>Returned By</th>
                                <th>Received By</th>
                                <th class="pe-3">Remark</th>
                            </tr>
                        </thead>
                        <tbody id="historyTableBody">
                            <!-- Populated via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

 <div class="content">
    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4 ms-auto">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                        <input type="text" id="commonSearch" class="form-control" placeholder="Search assets...">
                    </div>
                </div>
            </div>
            <div class="card card border-0 shadow p-0 bg-body-tertiary">
                <div class="card-body p-0">
                    <div class="card table-responsive">
                        <table class="table table-bordered table-hover responsive">
                            <thead class="thead-red">
                                <tr>
                                    <th scope="col" style="width: 150px; text-align: center;">Action</th>
                                    <th scope="col">SN.</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Cost</th>
                                    <th scope="col">Issued To</th>
                                    <th scope="col">Issued Qty</th>
                                    <th scope="col">Returned Qty</th>
                                    <th scope="col">Balance</th>
                                </tr>
                            </thead>
                            <tbody id="assetmasterTableBody" style="font-size: 14px;">
                                <!-- data populate through javascript  -->
                                <tr id="tableLoader" style="display: none;">
                                    <td colspan="10" class="text-center"> <!-- Adjusted colspan to 10 -->
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Synchronize session to sessionStorage for API headers
    sessionStorage.setItem('company_id', '{{ $company_id }}');
    sessionStorage.setItem('jwt_token', '{{ session("jwt_token") }}');

    function showReturnHistory(assetId) {
        const company_id = '{{ $company_id }}';
        $.ajax({
            url: API_BASE_URL + '/asset-masters/' + assetId + '?admin=true',
            type: 'GET',
            headers: { 
                'Authorization': `Bearer ${sessionStorage.getItem('jwt_token') || '{{ session("jwt_token") }}'}`,
                'X-Company-ID': company_id
            },
            success: function(asset) {
                let html = '';
                if (asset.returns && asset.returns.length > 0) {
                    asset.returns.forEach(ret => {
                        html += `
                            <tr>
                                <td class="ps-3">${ret.return_date}</td>
                                <td class="fw-bold">${ret.return_qty}</td>
                                <td>${ret.returned_by}</td>
                                <td>${ret.received_by}</td>
                                <td class="pe-3 small">${ret.remark || '-'}</td>
                            </tr>
                        `;
                    });
                } else {
                    html = '<tr><td colspan="5" class="text-center p-4 text-muted">No return history found for this asset.</td></tr>';
                }
                $('#historyTableBody').html(html);
                $('#historyModal').modal('show');
            },
            error: function(err) {
                alert("Could not fetch history.");
            }
        });
    }



    document.getElementById('returnAssetForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = {
            asset_id: document.getElementById('asset_id').value,
            return_qty: document.getElementById('return_qty').value,
            return_date: document.getElementById('return_date').value,
            returned_by: document.getElementById('returned_by').value,
            received_by: document.getElementById('received_by').value,
            remark: document.getElementById('remark').value
        };

        $.ajax({
            url: API_BASE_URL + '/asset-returns',
            type: 'POST',
            data: JSON.stringify(formData),
            contentType: "application/json",
            headers: {
                'X-Company-ID': '{{ $company_id }}',
                'Authorization': `Bearer ${sessionStorage.getItem('jwt_token') || '{{ session("jwt_token") }}'}`
            },
            success: function(response) {
                alert("Asset returned successfully!");
                $('#returnAssetModal').modal('hide');
                location.reload();
            },
            error: function(err) {
                alert("Error processing return.");
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        const waitForHandleFormSubmit = setInterval(() => {
            if (typeof handleFormSubmit === 'function') {
                clearInterval(waitForHandleFormSubmit);
                
                const config = {
                    api: API_BASE_URL + '/asset-masters',
                    tableBodyId: 'assetmasterTableBody',
                    fields: ['asset_category_name', 'asset_type_name', 'asset_description', 'value', 'issued_to_name', 'issued_quantity', 'returns_sum_return_qty', 'balance_qty'],
                    isAdmin: true,
                    customAction: (item) => {
                        const isFullyReturned = (item.balance_qty <= 0);
                        return `
                            <div class="d-flex gap-1 justify-content-center">
                                <button type="button" class="btn btn-warning btn-sm border-0 shadow-sm" style="padding: 4px 8px; font-size: 11px; border-radius: 4px;" 
                                    onclick="fetchAssetForReturn(${item.id})" ${isFullyReturned ? 'disabled title="All items returned"' : 'title="Process Return"'}>
                                    <i class="fas fa-undo"></i>
                                </button>
                                <button type="button" class="btn btn-info btn-sm border-0 shadow-sm text-white" style="padding: 4px 8px; font-size: 11px; border-radius: 4px;" 
                                    onclick="showReturnHistory(${item.id})" title="View History">
                                    <i class="fas fa-history"></i>
                                </button>
                                <button type="button" class="btn btn-primary btn-sm border-0 shadow-sm" style="padding: 4px 8px; font-size: 11px; border-radius: 4px;" 
                                    onclick="location.href='{{ route('api.assetManagement.index') }}?id=${item.id}'" ${isFullyReturned ? 'disabled' : 'title="Edit Asset"'}>
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        `;
                    }
                };

                // Add balance validation logic to form submit
                $('#returnAssetForm').off('submit').on('submit', function(e) {
                    e.preventDefault();
                    const assetId = $('#asset_id_return').val(); // Corrected ID
                    const returnQty = parseInt($('#return_qty').val());
                    
                    // Fetch balance for validation
                    const selectedAsset = window.lastLoadedData ? window.lastLoadedData.find(a => a.id == assetId) : null;
                    if (selectedAsset && returnQty > selectedAsset.balance_qty) {
                        alert("Validation Error: Return Quantity cannot be greater than Balance Quantity (" + selectedAsset.balance_qty + ").");
                        return false;
                    }

                    let formData = {
                        asset_id: assetId,
                        return_qty: returnQty,
                        return_date: document.getElementById('return_date').value,
                        returned_by: document.getElementById('returned_by').value,
                        received_by: document.getElementById('received_by').value,
                        remark: document.getElementById('remark').value
                    };

                    $.ajax({
                        url: API_BASE_URL + '/asset-returns',
                        type: 'POST',
                        data: JSON.stringify(formData),
                        contentType: "application/json",
                        headers: {
                            'X-Company-ID': '{{ $company_id }}',
                            'Authorization': `Bearer ${sessionStorage.getItem('jwt_token') || '{{ session("jwt_token") }}'}`
                        },
                        success: function(response) {
                            alert("Asset returned successfully!");
                            $('#returnAssetModal').modal('hide');
                            location.reload();
                        },
                        error: function(err) {
                            const msg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : "Error processing return.";
                            alert(msg);
                        }
                    });
                });

                // Wrap loadData to store data for validation
                const originalLoadData = loadData;
                loadData = function(conf) {
                    const originalSuccess = conf.success;
                    conf.success = function(data) {
                        window.lastLoadedData = data;
                        if (originalSuccess) originalSuccess(data);
                    };
                    return originalLoadData(conf);
                };

                // Initialize standard handling
                setupModuleHandler({
                    tableBodyId: config.tableBodyId,
                    formFields: [], 
                    apiEndpoint: 'asset-masters',
                    reloadFunction: () => loadData(config),
                    isAdmin: config.isAdmin
                });

                // Common Search Logic
                let searchTimer;
                $('#commonSearch').on('input', function() {
                    clearTimeout(searchTimer);
                    const searchValue = $(this).val();
                    searchTimer = setTimeout(() => {
                        config.api = API_BASE_URL + '/asset-masters?search=' + encodeURIComponent(searchValue);
                        config.colspan = 10;
                        loadData(config);
                    }, 500);
                });

                config.colspan = 10;
                loadData(config);
            }
        }, 100);
    });
</script>

@endsection


<!-- Re-add Return Asset Modal (Needs to be present after history modal addition) -->
<div class="modal fade" id="returnAssetModal" tabindex="-1" aria-labelledby="returnAssetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="returnAssetModalLabel">Process Asset Return</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="returnAssetForm">
                <div class="modal-body">
                    <div class="row">
                    <div class="row mx-0 mb-4 p-3 align-items-center" style="background: #fdfdfe; border-radius: 12px; border: 1px solid #e9ecef; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                        <input type="hidden" id="asset_id_return" name="asset_id">
                        <div class="col-md-4 border-end">
                            <label class="d-block small text-uppercase fw-bold text-muted mb-1" style="letter-spacing: 0.5px;">Category</label>
                            <span id="display_category" class="h6 mb-0 text-dark fw-bold">-</span>
                        </div>
                        <div class="col-md-4 border-end">
                            <label class="d-block small text-uppercase fw-bold text-muted mb-1" style="letter-spacing: 0.5px;">Asset Type</label>
                            <span id="display_type" class="h6 mb-0 text-dark fw-bold">-</span>
                        </div>
                        <div class="col-md-4 text-center">
                            <label class="d-block small text-uppercase fw-bold text-muted mb-1" style="letter-spacing: 0.5px;">Pending for Return</label>
                            <span id="display_balance" class="h5 mb-0 text-primary fw-bolder">-</span>
                        </div>
                    </div>
                        <div class="col-md-6 mb-3">
                            <label for="return_qty" class="form-label">Return Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="return_qty" name="return_qty" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="return_date" class="form-label">Return Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="return_date" name="return_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="returned_by" class="form-label">Returned By <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="returned_by" name="returned_by" placeholder="e.g. Employee Name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="received_by" class="form-label">Received By <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="received_by" name="received_by" placeholder="e.g. Storage Manager" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="remark" class="form-label">Remarks / Condition</label>
                            <textarea class="form-control" id="remark" name="remark" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning">Submit Return</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Functions for Return Modal (re-declared because of location shift)
    function fetchAssetForReturn(assetId) {
        const company_id = '{{ $company_id }}';
        let asset = window.lastLoadedData ? window.lastLoadedData.find(a => a.id == assetId) : null;
        if (asset) {
            populateReturnModal(asset);
        } else {
            $.ajax({
                url: API_BASE_URL + '/asset-masters/' + assetId + '?admin=true',
                type: 'GET',
                headers: { 
                    'Authorization': `Bearer ${sessionStorage.getItem('jwt_token') || '{{ session("jwt_token") }}'}`,
                    'X-Company-ID': company_id
                },
                success: function(assetData) {
                    populateReturnModal(assetData);
                },
                error: function(err) { alert("Could not fetch asset details."); }
            });
        }
    }

    function populateReturnModal(asset) {
        $('#asset_id_return').val(asset.id);
        $('#display_category').text(asset.asset_category_name || '-');
        $('#display_type').text(asset.asset_type_name || '-');
        const balance = asset.balance_qty !== undefined ? asset.balance_qty : (parseInt(asset.issued_quantity) - (parseInt(asset.returns_sum_return_qty) || 0));
        $('#display_balance').text(balance);
        $('#return_qty').attr('max', balance).val('');
        $('#returnAssetModal').modal('show');
    }
</script>
