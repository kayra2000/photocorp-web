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
                    
                    <li class="breadcrumb-item" aria-current="page">Service Master</li>
                    <li class="breadcrumb-item" aria-current="page">Ceremony</li>
                </ul>
            </div>
            @include('api.layout.alerts')
        </div>
         <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center">
                <h5 class="card-title m-0 text-primary">Ceremony Master Entry</h5>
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
                    <form id="masterCeremonyForm" enctype="multipart/form-data">
                        @csrf
                        <div class="container-design">
                            <div class="row align-items-center">
                                <input type="hidden" name="company_id" value="{{$company_id}}">

                                <!-- Event -->
                                <label for="event_id" class="col-md-2 col-lg-2 col-12 col-form-label fontweight">Event Name*</label>
                                <div class="col-md-2 col-lg-2 col-12">
                                    <select class="form-control input-design" name="event_id" id="event_id" required>
                                        <option value="" selected>Select Events</option>
                                        @foreach($events as $event)
                                        <option value="{{ $event['id'] }}">{{ $event['name'] }}</option>
                                        @endforeach

                                    </select>
                                </div>

                                <!-- Ceremony Name -->
                                <label for="name" class="col-md-2 col-lg-2 col-12 col-form-label fontweight">Ceremony Name*</label>
                                <div class="col-md-2 col-lg-2 col-12">
                                    <input type="text" class="form-control input-design" name="name" id="name" placeholder="Ceremony Name" required>
                                </div>

                                <!-- Status -->
                                <label for="status" class="col-md-1 col-lg-1 col-12 col-form-label fontweight">Status</label>
                                <div class="col-md-2 col-lg-2 col-12">
                                    <select class="form-control input-design" name="status" id="status" required>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-center mt-3 gap-2">
                                <button type="button" class="btn btn-outline-dark btn-sm"
                                    style="border-radius: 10px;">Cancel</button>
                                <button type="submit" id="submitBtn"
                                    class="btn btn-primary btn-sm btn-style">Save</button>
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

                        <table class="table table-bordered table-hover responsive">
                            <thead class="thead-red">
                                <tr>
                                    <th scope="col">Action</th>
                                    <th scope="col"> SN</th>
                                    <th scope="col"> Event Name</th>
                                    <th scope="col">Ceremony Name</th>
                                    <th scope="col">Status</th>

                                </tr>
                            </thead>
                            <tbody id="masterCeremonyTableBody">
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
                    api: API_BASE_URL + '/ceremonies',
                    tableBodyId: 'masterCeremonyTableBody',
                    fields: ['event_id', 'name', 'status'],
                    isAdmin: true
                };

                handleFormSubmit({
                    formId: 'masterCeremonyForm',
                    apiEndpoint: 'ceremonies',
                    reloadCallback: () => loadData(config),
                });

                setupModuleHandler({
                    tableBodyId: 'masterCeremonyTableBody',
                    formFields: ['event_id', 'name', 'status'],
                    apiEndpoint: 'ceremonies',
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