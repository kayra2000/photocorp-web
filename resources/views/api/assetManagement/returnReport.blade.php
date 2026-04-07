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
        </div>
    </div>
</div>

 <div class="content">
    <div class="card ">
        <div class="card-body ">
            <div class="row mb-3">
                <div class="col-md-4 ms-auto">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                        <input type="text" id="commonSearch" class="form-control" placeholder="Search returns...">
                    </div>
                </div>
            </div>
            <div class="card card border-0 shadow p-0  bg-body-tertiary">
                <div class="card-body p-0">
                    <div class="card table-responsive">
                        <table class="table table-bordered table-hover responsive">
                            <thead class="thead-red">
                                <tr>
                                    <th scope="col">SN.</th>
                                    <th scope="col">Asset Category</th>
                                    <th scope="col">Asset Description</th>
                                    <th scope="col">Issued Qty</th>
                                    <th scope="col">Returned Qty</th>
                                    <th scope="col">Returned By</th>
                                    <th scope="col">Return Date</th>
                                </tr>
                            </thead>
                            <tbody id="assetreturnTableBody" style="font-size: 14px;">
                                <!-- data populate through javascript  -->
                                <tr id="tableLoader" style="display: none;">
                                    <td colspan="7" class="text-center">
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
    document.addEventListener("DOMContentLoaded", function() {
        const waitForHandleFormSubmit = setInterval(() => {
            if (typeof handleFormSubmit === 'function') {
                clearInterval(waitForHandleFormSubmit);
                const config = {
                    api: API_BASE_URL + '/asset-returns',
                    tableBodyId: 'assetreturnTableBody',
                    fields: ['asset_category', 'asset_description', 'issued_quantity', 'return_qty', 'returned_by', 'return_date'],
                    isAdmin: true,
                    hideAction: true
                };

                const formFields = [
                    'asset_id', 'return_qty', 'return_date', 'returned_by', 'received_by', 'remark', 'status'
                ];

                 setupModuleHandler({
                    tableBodyId: 'assetreturnTableBody',
                    formFields: formFields,
                    apiEndpoint: 'asset-returns',
                    reloadFunction: () => loadData(config),
                    isAdmin: config.isAdmin
                });

                // Common Search Logic
                let searchTimer;
                $('#commonSearch').on('input', function() {
                    clearTimeout(searchTimer);
                    const searchValue = $(this).val();
                    searchTimer = setTimeout(() => {
                        config.api = API_BASE_URL + '/asset-returns?search=' + encodeURIComponent(searchValue);
                        config.colspan = 7;
                        loadData(config);
                    }, 500);
                });

                config.colspan = 7;
                loadData(config);
            }
        }, 50);
    });
</script>

@endsection
