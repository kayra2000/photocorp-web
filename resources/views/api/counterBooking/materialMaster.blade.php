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
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Counter Booking</li>
                    <li class="breadcrumb-item" aria-current="page">{{ $breadcrumbTitle}}</li>
                </ul>
            </div>
            @include('api.layout.alerts')

            <div class="row align-items-center">
                <div class="col-md-6 d-flex align-items-center">
                    <h5 class="card-title m-0 text-primary">{{ $breadcrumbTitle }} </h5>
                </div>
                <!-- <div class="col-md-6 d-flex justify-content-end gap-2">
                    <a href="{{ route('api.serviceMaster') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
                        Back
                    </a>
                </div> -->
            </div>

        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <div class="card-body">
                    <form id="materialForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="company_id" id="company_id" value="{{ $company_id }}">
                        <input type="hidden" name="id" id="id">

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="material_name" class="form-label fontweight">Material Name*</label>
                                <input type="text" name="material_name" id="material_name"
                                    class="form-control input-design" placeholder="Material Name" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="price" class="form-label fontweight">Purchase Price (Per Piece)*</label>
                                <input type="text" name="price" id="price"
                                    class="form-control input-design validate-numeric" placeholder="Price Per Piece" required>
                            </div>

                           
                            <div class="col-md-3 mb-3">
                                <label for="remark" class="form-label fontweight">Remark</label>
                                <textarea name="remark" id="remark"
                                    class="form-control input-design" rows="1" placeholder="Enter remark"></textarea>
                            </div>

                             <div class="col-md-3 mb-3">
                                <label for="status" class="form-label fontweight">Status</label>
                                <select class="form-control input-design" name="status" id="status">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>


                            <div class="col-12 d-flex align-items-center justify-content-center mt-2 gap-2">
                                <button type="button" class="btn btn-outline-dark btn-sm" style="border-radius: 10px;">Cancel</button>
                                <button type="submit" id="submitBtn" class="btn btn-primary btn-sm btn-style">Save</button>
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
                        <!-- 🔽 Add the loader here -->
                        <div id="tableLoader" class="text-center my-3" style="display: none;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <table class="table table-bordered table-hover responsive">
                            <thead class="thead-red">
                                <tr>
                                    <th scope="col">Action</th>
                                    <th scope="col">SN</th>
                                    <th scope="col">Material Name</th>
                                    <th scope="col">Purchase Price(Per Piece)</th>
                                    <th scope="col">Remark</th>
                                    <th scope="col">Status</th>

                                </tr>
                            </thead>
                            <tbody id="materialTableBody">
                                <!-- Table rows will be populated here by JavaScript -->

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="pct-c-btn">
    <a href="#" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_pc_layout">
        <i class="ph-duotone ph-gear-six"></i>
    </a>
</div>
<div class="offcanvas border-0 pct-offcanvas offcanvas-end" tabindex="-1" id="offcanvas_pc_layout">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Settings</h5>
        <button type="button" class="btn btn-icon btn-link-danger" data-bs-dismiss="offcanvas" aria-label="Close"><i
                class="ti ti-x"></i></button>
    </div>
    <div class="pct-body customizer-body">
        <div class="offcanvas-body py-0">
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <div class="pc-dark">
                        <h6 class="mb-1">Theme Mode</h6>
                        <p class="text-muted text-sm">Choose light or dark mode or Auto</p>
                        <div class="row theme-color theme-layout">
                            <div class="col-4">
                                <div class="d-grid">
                                    <button class="preset-btn btn active" data-value="true"
                                        onclick="layout_change('light');" data-bs-toggle="tooltip" title="Light">
                                        <svg class="pc-icon text-warning">
                                            <use xlink:href="#custom-sun-1"></use>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="d-grid">
                                    <button class="preset-btn btn" data-value="false" onclick="layout_change('dark');"
                                        data-bs-toggle="tooltip" title="Dark">
                                        <svg class="pc-icon">
                                            <use xlink:href="#custom-moon"></use>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="d-grid">
                                    <button class="preset-btn btn" data-value="default"
                                        onclick="layout_change_default();" data-bs-toggle="tooltip"
                                        title="Automatically sets the theme based on user's operating system's color scheme.">
                                        <span class="pc-lay-icon d-flex align-items-center justify-content-center">
                                            <i class="ph-duotone ph-cpu"></i>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="list-group-item">
                    <h6 class="mb-1">Theme Contrast</h6>
                    <p class="text-muted text-sm">Choose theme contrast</p>
                    <div class="row theme-contrast">
                        <div class="col-6">
                            <div class="d-grid">
                                <button class="preset-btn btn" data-value="true"
                                    onclick="layout_theme_contrast_change('true');" data-bs-toggle="tooltip"
                                    title="True">
                                    <svg class="pc-icon">
                                        <use xlink:href="#custom-mask"></use>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-grid">
                                <button class="preset-btn btn active" data-value="false"
                                    onclick="layout_theme_contrast_change('false');" data-bs-toggle="tooltip"
                                    title="False">
                                    <svg class="pc-icon">
                                        <use xlink:href="#custom-mask-1-outline"></use>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="list-group-item">
                    <h6 class="mb-1">Custom Theme</h6>
                    <p class="text-muted text-sm">Choose your primary theme color</p>
                    <!-- Custom theme -->
                    <div id="theme-selector"></div>
                </li>
                <li class="list-group-item">
                    <h6 class="mb-1">Sidebar Caption</h6>
                    <p class="text-muted text-sm">Sidebar Caption Hide/Show</p>
                    <div class="row theme-color theme-nav-caption">
                        <div class="col-6">
                            <div class="d-grid">
                                <button class="preset-btn btn-img btn active" data-value="true"
                                    onclick="layout_caption_change('true');" data-bs-toggle="tooltip"
                                    title="Caption Show">
                                    <img src="../assets/images/customizer/caption-on.svg" alt="img" class="img-fluid">
                                </button>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-grid">
                                <button class="preset-btn btn-img btn" data-value="false"
                                    onclick="layout_caption_change('false');" data-bs-toggle="tooltip"
                                    title="Caption Hide">
                                    <img src="../assets/images/customizer/caption-off.svg" alt="img" class="img-fluid">
                                </button>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="list-group-item">
                    <div class="pc-rtl">
                        <h6 class="mb-1">Theme Layout</h6>
                        <p class="text-muted text-sm">LTR/RTL</p>
                        <div class="row theme-color theme-direction">
                            <div class="col-6">
                                <div class="d-grid">
                                    <button class="preset-btn btn-img btn active" data-value="false"
                                        onclick="layout_rtl_change('false');" data-bs-toggle="tooltip" title="LTR">
                                        <img src="../assets/images/customizer/ltr.svg" alt="img" class="img-fluid">
                                    </button>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-grid">
                                    <button class="preset-btn btn-img btn" data-value="true"
                                        onclick="layout_rtl_change('true');" data-bs-toggle="tooltip" title="RTL">
                                        <img src="../assets/images/customizer/rtl.svg" alt="img" class="img-fluid">
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="list-group-item pc-box-width">
                    <div class="pc-container-width">
                        <h6 class="mb-1">Layout Width</h6>
                        <p class="text-muted text-sm">Choose Full or Container Layout</p>
                        <div class="row theme-color theme-container">
                            <div class="col-6">
                                <div class="d-grid">
                                    <button class="preset-btn btn-img btn active" data-value="false"
                                        onclick="change_box_container('false')" data-bs-toggle="tooltip"
                                        title="Full Width">
                                        <img src="../assets/images/customizer/full.svg" alt="img" class="img-fluid">
                                    </button>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-grid">
                                    <button class="preset-btn btn-img btn" data-value="true"
                                        onclick="change_box_container('true')" data-bs-toggle="tooltip"
                                        title="Fixed Width">
                                        <img src="../assets/images/customizer/fixed.svg" alt="img" class="img-fluid">
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="list-group-item">
                    <div class="d-grid">
                        <button class="btn btn-light-danger" id="layoutreset">Reset Layout</button>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        const waitForHandleFormSubmit = setInterval(() => {
            if (typeof handleFormSubmit === 'function') {
                clearInterval(waitForHandleFormSubmit);
                const config = {
                    api: API_BASE_URL + '/materialShow',
                    tableBodyId: 'materialTableBody',
                    fields: ['material_name', 'price', 'remark', 'status'],
                    isAdmin: true
                };

                handleFormSubmit({
                    formId: 'materialForm',
                    apiEndpoint: 'materialStore',
                    reloadCallback: () => loadData(config),
                    beforeSubmit: (formData) => {
                        const id = document.getElementById('id').value;
                        formData.append('company_id', document.getElementById('company_id').value);
                        if (id) {
                            formData.append('_method', 'PUT');
                            return {
                                method: 'POST', 
                                url: API_BASE_URL + '/materialUpdate/' + id,
                                data: formData
                            };
                        }
                        return {
                            method: 'POST',
                            url: API_BASE_URL + '/materialStore',
                            data: formData
                        };
                    }


                });

                setupModuleHandler({
                    tableBodyId: 'materialTableBody',
                    formFields: ['material_name', 'price', 'remark', 'status', 'id'],
                    apiEndpoint: 'materialEdit',
                    reloadFunction: () => loadData(config),
                    isAdmin: config.isAdmin,
                    onEdit: (rowData) => {
                        document.getElementById('id').value = rowData.id;
                    }
                });

                loadData(config);
            }
        }, 50);
    });
</script>



<!-- Footer Start -->
@endsection
<!-- Footer End -->