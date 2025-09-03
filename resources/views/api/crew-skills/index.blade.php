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
                    
                    <li class="breadcrumb-item" aria-current="page">Crew Skills</li>
                    <li class="breadcrumb-item" aria-current="page">Create</li>
                </ul>
            </div>
        </div>
       <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center">
                <h5 class="card-title m-0 text-primary">Crew Skills Master Entry</h5>
            </div>
            <div class="col-md-6 d-flex justify-content-end gap-2">
                <a href="{{ route('api.serviceMaster') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
                    Back
                </a>
            </div>

        </div>
        @include('api.layout.alerts')
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <div class="card-body">
                    <form id="crewSkillForm" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <input type="hidden" name="company_id" value="{{$company_id}}">
                            <div class="col-md-12 col-sm-12 col-lg-12">
                                <div class="container-design">
                                    <div class="row">
                                        <label for="name"
                                            class="col-md-2 col-lg-2 col-sm-3 col-form-label fontweight">
                                            Crew Type*</label>
                                        <div class="col-md-2 col-lg-2 col-sm-3">
                                            <select class="form-control input-design" name="crew_type"
                                                id="crew_type" required>
                                                <option value="" disabled selected>Select</option>
                                                <option value="Crew">Crew</option>
                                                <option value="Editor">Editor</option>

                                            </select>
                                        </div>
                                        <label for="skill_name"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Skill*</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2">
                                            <input type="text" name="skill_name" class="form-control input-design" id="skill_name"
                                                placeholder="Skill Name" required>
                                        </div>
                                        <label for="status"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Status</label>
                                        <div class="col-md-2 col-lg-2 col-sm-3">
                                            <select class="form-control input-design" name="status" id="status"
                                                onchange="toggleCustomerRows()">
                                                <option value="1" selected>Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-center mt-3">
                                            <button type="button" class="btn btn-outline-dark btn-sm me-2"
                                                style="border-radius: 10px;">Cancel</button>
                                            <button type="submit" id="submitBtn"
                                                class="btn btn-primary btn-sm btn-style">Save</button>
                                        </div>

                                    </div>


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
    <div class="card first-card">
        <div class="card second-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover responsive">
                        <thead class="thead-red">
                            <tr>
                                <th scope="col">Action</th>
                                <th scope="col">SN</th>
                                <th scope="col">Crew Type</th>
                                <th scope="col">Skills</th>
                                <th scope="col">Status</th>

                            </tr>
                        </thead>
                        <tbody id="crewSkillTableBody">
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




<script>
    document.addEventListener("DOMContentLoaded", function() {
        const waitForHandleFormSubmit = setInterval(() => {
            if (typeof handleFormSubmit === 'function') {
                clearInterval(waitForHandleFormSubmit);

                const config = {
                    api: API_BASE_URL + '/crew-skills',
                    tableBodyId: 'crewSkillTableBody',
                    fields: ['crew_type', 'skill_name', 'status'],
                    isAdmin: true
                };

                handleFormSubmit({
                    formId: 'crewSkillForm',
                    apiEndpoint: 'crew-skills',
                    reloadCallback: () => loadData(config),
                });

                setupModuleHandler({
                    tableBodyId: 'crewSkillTableBody',
                    formFields: ['crew_type', 'skill_name', 'status'],
                    apiEndpoint: 'crew-skills',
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