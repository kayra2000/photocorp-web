<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->

<!-- [ Main Content ] start -->

<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    
                    <li class="breadcrumb-item" aria-current="page">Services</li>
                    <li class="breadcrumb-item" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
            @include('api.layout.alerts')
        </div>

       <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center">
                <h5 class="card-title m-0 text-primary">Asset Category Entry</h5>
            </div>

            <div class="col-md-6 d-flex justify-content-end gap-2">
                <a href="{{ route('api.serviceMaster') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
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
                    <form id="assetCategoryForm">
                        @csrf
                        <div class="container-design">
                            <div class="row">
                                <input type="hidden" name="company_id" value="{{$company_id}}">

                                <label for="name" class="col-md-2 col-lg-2 col-12 col-form-label fontweight">Category Name*</label>
                                <div class="col-md-4 col-lg-3 col-12">
                                    <input type="text" name="name" class="form-control input-design" id="name" placeholder="Category Name" required>
                                </div>

                                <label for="status" class="col-md-2 col-lg-1 col-12 col-form-label fontweight">Status</label>
                                <div class="col-md-3 col-lg-2 col-12">
                                    <select class="form-control input-design" name="status" id="status">
                                        <option value="Active" selected>Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>

                                <div class="d-flex align-items-center justify-content-center mt-3 gap-2">
                                    <button type="button" class="btn btn-outline-dark btn-sm" onclick="document.getElementById('assetCategoryForm').reset()" style="border-radius: 10px;">Cancel</button>
                                    <button type="submit" id="submitBtn" class="btn btn-primary btn-sm btn-style">Save</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover responsive">
                    <thead class="thead-red">
                        <tr>
                            <th scope="col">Action</th>
                            <th scope="col">SN.</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody id="categoryTableBody" style="font-size: 14px;">
                        <tr id="tableLoader" style="display: none;">
                            <td colspan="4" class="text-center">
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

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const waitForHandleFormSubmit = setInterval(() => {
            if (typeof handleFormSubmit === 'function') {
                clearInterval(waitForHandleFormSubmit);
                const config = {
                    api: API_BASE_URL + '/asset-categories',
                    tableBodyId: 'categoryTableBody',
                    fields: ['name', 'status'],
                    isAdmin: true
                };

                handleFormSubmit({
                    formId: 'assetCategoryForm',
                    apiEndpoint: 'asset-categories',
                    reloadCallback: () => loadData(config),
                });

                setupModuleHandler({
                    tableBodyId: 'categoryTableBody',
                    formFields: ['name', 'status'],
                    apiEndpoint: 'asset-categories',
                    reloadFunction: () => loadData(config),
                    isAdmin: config.isAdmin
                });

                loadData(config);
            }
        }, 50);
    });
</script>

@endsection
