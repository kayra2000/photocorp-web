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
                    
                    <li class="breadcrumb-item" aria-current="page">Services</li>
                    <li class="breadcrumb-item" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
            @include('api.layout.alerts')
        </div>

       <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center">
                <h5 class="card-title m-0 text-primary">Album Type Entry</h5>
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
                    <form id="albumTypeForm" enctype="multipart/form-data">
                        @csrf
                        <div class="container-design">
                            <div class="row">
                                <input type="hidden" name="company_id" value="{{$company_id}}">

                                <label for="name"
                                    class="col-md-2 col-lg-2 col-12 col-form-label fontweight">Album
                                    Name*</label>
                                <div class="col-md-3 col-lg-2 col-12">
                                    <input type="text" name="name" class="form-control input-design" id="name"
                                        placeholder="Album Name" required>
                                </div>
                                <label for="name"
                                    class="col-md-2 col-lg-2 col-12 col-form-label fontweight">Album
                                    Size*</label>
                                <div class="col-md-3 col-lg-2 col-12">
                                    <input type="text" name="size" class="form-control input-design" id="size"
                                        placeholder="Album Size" required>
                                </div>

                                <label for="statusType"
                                    class="col-md-3 col-12 col-lg-2 col-form-label fontweight">Status</label>
                                <div class="col-md-3 col-lg-2 col-12">
                                    <select class="form-control input-design" name="status" id="status">
                                        <option value="1" selected>Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>


                                <div class="d-flex align-items-center justify-content-center mt-3 gap-2">
                                    <button type="button" class="btn btn-outline-dark btn-sm"
                                        style="border-radius: 10px;">Cancel</button>
                                    <button type="submit" id="submitBtn"
                                        class="btn btn-primary btn-sm btn-style">Save</button>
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
    <div class="card ">
        <div class="card-body ">
            <div class="card card border-0 shadow p-0  bg-body-tertiary">
                <div class="card-body p-0">
                    <div class="card table-responsive">
                     
                        <table class="table table-bordered table-hover responsive">
                            <thead class="thead-red">
                                <tr>
                                    <th scope="col">Action</th>
                                    <th scope="col">SN.</th>
                                    <th scope="col">Album Name</th>
                                    <th scope="col">Album Size</th>
                                    <th scope="col">Status</th>

                                </tr>
                            </thead>
                            <tbody id="albumtypeTableBody" style="font-size: 14px;">
                                <!-- data populate through javascript  -->
                                <tr id="tableLoader" style="display: none;">
                                    <td colspan="5" class="text-center">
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
                    api: API_BASE_URL + '/albumtypes',
                    tableBodyId: 'albumtypeTableBody',
                    fields: ['name', 'size', 'status'],
                    isAdmin: true
                };

                handleFormSubmit({
                    formId: 'albumTypeForm',
                    apiEndpoint: 'albumtypes',
                    reloadCallback: () => loadData(config),
                });

                setupModuleHandler({
                    tableBodyId: 'albumtypeTableBody',
                    formFields: ['name', 'size', 'status'],
                    apiEndpoint: 'albumtypes',
                    reloadFunction: () => loadData(config),
                    isAdmin: config.isAdmin
                });

                loadData(config);

            }
        }, 50);
    });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->