<!-- header Start -->
@extends('api.layout.app')
@section('content')

<style>
    .package-sidebar {
        position: fixed;
        top: 0;
        right: -350px;
        /* Hidden */
        width: 350px;
        height: 100%;
        background: #fff;
        box-shadow: -2px 0 8px rgba(0, 0, 0, 0.2);
        transition: right 0.3s ease-in-out;
        z-index: 1050;
    }

    .package-sidebar.active {
        right: 0;
        /* Slide in */
    }
</style>
<!-- header End -->
<!-- [ Header ] end -->
<!-- [ Main Content ] start -->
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

            <div class="row align-items-center mb-2">
                <div class="col-md-6 d-flex align-items-center">
                    <h5 class="card-title m-0 text-primary">Packages Entry</h5>
                </div>
                <div class="col-md-6 d-flex justify-content-end gap-2">
                    <a href="{{ route('api.serviceMaster') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
                        Back
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 col-sm-12 col-lg-12">
                    <div class="card first-card">
                        <div class="card second-card">
                            <div class="card-body">

                                <form id="packageForm" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row d-flex">
                                        <input type="hidden" name="company_id" value="{{ $company_id }}">
                                        <div class="col-12 mb-3">
                                            <div class="container-design">
                                                <div class="row align-items-center px-3 pb-3">
                                                    <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                                                        <label for="package_id" class="col-form-label fontweight">Package Name*</label>

                                                        <!-- Flex container to keep input + button in same row -->
                                                        <div class="d-flex align-items-center">
                                                            <input type="text"
                                                                class="form-control input-design me-2"
                                                                name="package_name"
                                                                id="package_id"
                                                                placeholder="Package Name*"
                                                                required>

                                                            <!-- Button to open sidebar -->
                                                            <button type="button"
                                                                class="btn btn-outline-primary"
                                                                onclick="togglePackageSidebar()"
                                                                title="See All Packages">
                                                                <i class="fa fa-list"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <!-- Sidebar (Hidden by default) -->
                                    <div id="packageSidebar" class="package-sidebar">
                                        <div class="sidebar-header bg-primary text-white d-flex justify-content-between align-items-center p-2">
                                            <h5 class="m-0">Available Packages</h5>
                                            <button class="btn btn-sm btn-light" onclick="togglePackageSidebar()">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </div>
                                        <div class="p-3">
                                            <ul class="list-group">
                                                @foreach($packages as $package)
                                                <li class="list-group-item list-group-item-action package-item"
                                                    style="cursor:pointer;"
                                                    onclick="selectPackage('{{ $package['package_name'] }}')">
                                                    <i class="fa fa-box text-primary me-2"></i> {{ $package['package_name'] }}
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>



                                    <div class="row">
                                        <div class="col-md-12 mb-3 col-sm-12 col-lg-12">
                                            <div class="container-design ">
                                                <div class="row d-flex align-items-center m-2">
                                                    <div class="col-md-4 col-sm-4 col-lg-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input event_type" type="radio"
                                                                name="package_type" id="event" value="Event" checked>
                                                            <label class="fontweight" for="event">Event</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 col-sm-4 col-lg-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input event_type" type="radio"
                                                                name="package_type" id="ceremony" value="Ceremony">
                                                            <label class="fontweight"
                                                                for="ceremony">Ceremony</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Event Radio Section Start-->
                                                <!-- Event and Charges Section -->
                                                <div class="row" id="eventRadio">
                                                    <!-- Headings Section -->
                                                    <div class="col-12">
                                                        <div class="table-responsive">
                                                            <!-- Event and Charges Section -->
                                                            <div class="col-12">
                                                                <div class="row d-flex align-items-center m-3">
                                                                    <input type="hidden" name="company_id" id="company_id" value="{{$company_id}}">


                                                                    <div class="col-md-2 col-12 col-form-label">
                                                                        <label class="fontweight"
                                                                            for="event_name">Event Name*</label>
                                                                    </div>
                                                                    <div class="col-md-2 col-12">
                                                                        <select
                                                                            class="form-control input-design"
                                                                            id="event_name" name="event_name">
                                                                            <option value="" disabled
                                                                                selected>Select Event
                                                                            </option>

                                                                            @foreach($events as $event)
                                                                            <option value="{{ $event['id']}}" data-charges="{{ $event['charges'] ?? ''}}">
                                                                                {{ $event['name']}}
                                                                            </option>

                                                                            @endforeach
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-md-2 col-12 col-form-label">
                                                                        <label class="fontweight"
                                                                            for="Charges">Charges*</label>
                                                                    </div>
                                                                    <div class="col-md-2 col-12">
                                                                        <input type="text"
                                                                            class="form-control input-design"
                                                                            id="charges" name="charges" placeholder="Charges">
                                                                    </div>


                                                                </div>
                                                            </div>

                                                        </div>
                                                        <table class="table mt-4">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col">Ceremony Name</th>
                                                                    <th scope="col">Service Name</th>
                                                                    <th scope="col">Team Members</th>
                                                                    <th scope="col" class="text-center">
                                                                        Action</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody id="servicesTableBody">
                                                                @php
                                                                $selectedCeremonies = $selectedCeremonies ?? [];
                                                                @endphp
                                                                <tr class="ceremony-row" data-ceremony-id="ceremony-0">
                                                                    <td>
                                                                        <select class="form-control input-design" name="ceremony_name[]" id="ceremony-0" required>
                                                                            <option value="" disabled selected>Select Ceremony</option>

                                                                        </select>
                                                                    </td>



                                                                    <td>
                                                                        <select class="form-control input-design" name="services[]" required>
                                                                            <option value="" disabled selected>Select Service</option>
                                                                            @foreach($services as $service)
                                                                            <option value="{{ $service['id']}}">
                                                                                {{ $service['name']}}
                                                                            </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="qty[]" class="form-control input-design validate-numeric" placeholder="Enter Team Members" required>
                                                                    </td>
                                                                    <td>
                                                                        <!-- Add Service Button -->
                                                                        <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                                                        <!-- Remove Service Button -->
                                                                        <button type="button" class="btn btn-sm btn-outline-danger  remove-btn">×</button>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                            <!-- JSON DATA FOR JAVASCRIPT -->
                                                            <span id="services-data" style="display:none;">@json($services)</span>
                                                            <span id="ceremony-data" style="display:none;">@json($ceremoniesData)</span>

                                                        </table>
                                                    </div>
                                                    <div class="text-left">
                                                        <button type="button" id="addMoreBtn1"
                                                            class="btn btn-outline-primary add-more-btn add-more-btn-style btn-sm"> Add Ceremony
                                                        </button>

                                                    </div>
                                                </div>



                                                <div class="row mt-4" id="ceremonyRadio" style="display: none;">
                                                    <div class="col-12">
                                                        <div class="table-responsive">
                                                            <table class="table">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope="col">Ceremony Name</th>
                                                                        <th scope="col">Service Name</th>
                                                                        <th scope="col">Price</th>
                                                                        <th scope="col">Team Members</th>
                                                                        <th scope="col">Total</th>
                                                                        <th scope="col" class="text-center">
                                                                            Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="ceremonyTableBody">
                                                                    <tr class="ceremony-row" data-ceremony-id="ceremony-0">
                                                                        <td>
                                                                            <select
                                                                                class="form-control input-design"
                                                                                name="ceremony_name[]" required>
                                                                                <option value="" disabled
                                                                                    selected>Select Ceremony
                                                                                </option>
                                                                                @foreach($ceremoniesData as $ceremony)
                                                                                <option value="{{ $ceremony['id']}}">
                                                                                    {{ $ceremony['name']}}
                                                                                </option>
                                                                                @endforeach
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <select class="form-control input-design service-select" id="services[]" name="services[]" required>
                                                                                <option value="" disabled selected>Select Service</option>
                                                                                @foreach($services as $service)
                                                                                <option value="{{ $service['id']}}" data-prices="{{ $service['charges'] ?? ''}}">
                                                                                    {{ $service['name']}}
                                                                                </option>
                                                                                @endforeach
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" name="price[]" id="price[]"
                                                                                class="form-control input-design validate-numeric price-input"
                                                                                placeholder="Enter Price" required>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" name="qty[]"
                                                                                class="form-control input-design validate-numeric"
                                                                                placeholder="Enter Team Members" required>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" name="total[]"
                                                                                class="form-control input-design"
                                                                                placeholder="Enter Total" readonly>
                                                                        </td>
                                                                        <td>
                                                                            <button
                                                                                class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                                                            <button class="btn btn-sm btn-outline-danger  remove-btn">×</button>
                                                                        </td>
                                                                    </tr>

                                                                </tbody>
                                                                <tfoot>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <th scope="col" class="fs-5 text-end"> Grand
                                                                        Total :</th>
                                                                    <td><input type="text" name="grand_total"
                                                                            id="grandTotal"
                                                                            class="form-control input-design"
                                                                            readonly></td>
                                                                </tfoot>
                                                            </table>

                                                        </div>
                                                    </div>
                                                    <div class="text-left">
                                                        <button type="button" id="addMoreBtn2"
                                                            class="btn btn-outline-primary add-more-btn add-more-btn-style btn-sm">Add Ceremony</button>


                                                        </button>


                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                            </div>

                            @php
                            $showPostProduction = isset($eventName['album_type']) && !empty($eventName['album_type']);
                            @endphp

                            <!-- post producntion section  -->
                            <div class="row">
                                <div class="col-md-12 col-lg-12  col-sm-12 mb-3 ">
                                    <div class="container-design ">
                                        <div class="p-3 pb-0">

                                            <label class="form-check-label fs-5 mx-2 fw-bold fontweight">
                                                Post Production Preferences
                                            </label>
                                        </div>
                                        <div class="row align-items-center px-3" id="postProductionPrefer">
                                            <label for="album_type"
                                                class="mb-2 mt-3 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Album
                                                Type</label>
                                            <div class="mb-2  mt-3 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <select class="form-control input-design" name="album_type" id="albumType">
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach($albumtypesData as $album)
                                                    <option value="{{ $album['id'] }}">{{ $album['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <label for="no_of_sheets"
                                                class="mb-2 col-md-2 mt-3 col-lg-2  col-sm-2 col-form-label fontweight mb-3">No.
                                                of
                                                Sheets
                                            </label>
                                            <div class="mb-2 col-md-2 mt-3 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="no_of_sheets" class="form-control input-design validate-numeric" id="no_of_sheets"
                                                    placeholder="No. of Sheets" value="">
                                            </div>
                                            <label for="photo_print_no"
                                                class="mb-2 col-md-2 mt-3 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Photo
                                                Per Sheet</label>
                                            <div class="mb-2 col-md-2 mt-3 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="photo_print_no" class="form-control input-design validate-numeric" id="photo_print_no"
                                                    placeholder="Photo Per Sheet" value="">
                                            </div>
                                            <label for="media_print"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Media
                                                Print</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <select class="form-control input-design" name="media_print" id="mediaPrint">
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach($mediaprintsData as $media)
                                                    <option value="{{ $media['id'] }}">{{ $media['name'] }}</option>
                                                    @endforeach


                                                </select>
                                            </div>
                                            <label for="no_of_photos"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">No.
                                                of
                                                Photos</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="no_of_photos" class="form-control input-design validate-numeric" id="no_of_photos"
                                                    placeholder="No. of Photos" value="">
                                            </div>

                                            <label for="cover_type"
                                                class="col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Cover
                                                Type</label>
                                            <div class="col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <select class="form-control input-design" name="cover_type" id="coverType">
                                                    <option value="" disabled selected>Select</option>

                                                    @foreach($covertypesData as $cover)
                                                    <option value="{{ $cover['id'] }}">{{ $cover['name'] }}</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                            <label for="photo_print_size"
                                                class="col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Photo
                                                Print Size</label>
                                            <div class="col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <select class="form-control input-design" name="photo_print_size" id="photo_print_size">
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach($photoprint_sizeData as $photo)
                                                    <option value="{{ $photo['id'] }}">{{ $photo['name'] }}</option>
                                                    @endforeach


                                                </select>
                                            </div>

                                            <label for="post_production_remarks"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Remarks</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="post_production_remarks" class="form-control input-design" id="post_production_remarks"
                                                    placeholder="Remarks" value="">
                                            </div>

                                            <label class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3"></label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3"></div>

                                            <label for="highlight"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Highlight</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="highlight" class="form-control input-design" id="highlight"
                                                    placeholder="Highlight" value="">
                                            </div>

                                            <label for="teaser"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Teaser</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="teaser" class="form-control input-design" id="teaser"
                                                    placeholder="Teaser" value="">
                                            </div>

                                            <label for="full_movie"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Full Movie</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="full_movie" class="form-control input-design" id="full_movie"
                                                    placeholder="Full Movie" value="">
                                            </div>

                                            <label for="reel"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Reel</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="reel" class="form-control input-design" id="reel"
                                                    placeholder="Reel" value="">
                                            </div>

                                            <label for="e_invitation_card"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">E Invitation Card</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="e_invitation_card" class="form-control input-design" id="e_invitation_card"
                                                    placeholder="E Invitation Card" value="">
                                            </div>

                                            <label for="pen_drive"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Pen Drive</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="pen_drive" class="form-control input-design validate-numeric" id="pen_drive"
                                                    placeholder="Pen Drive" value="">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <button type="button" class="btn btn-outline-dark btn-sm me-2"
                                    style="border-radius: 10px;">Cancel</button>
                                <button type="submit" class="btn btn-primary btn-sm btn-style" id="submitBtn">Save</button>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Package Modal -->
<div class="modal fade" id="packageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl"> <!-- 👈 full width -->
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Package Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body" id="packageDetailsContent">
                <!-- Dynamic content will be injected here -->
            </div>

        </div>
    </div>
</div>



<script>
    const services = JSON.parse(document.getElementById('services-data').textContent);
    const ceremonies = JSON.parse(document.getElementById('ceremony-data').textContent);
</script>

<script>
    document.getElementById('servicesTableBody').addEventListener('click', function(e) {
        const target = e.target;
        if (target.tagName === 'BUTTON') {
            e.preventDefault();
        }
        if (target.classList.contains('add-service-btn')) {
            const ceremonyRow = target.closest('tr');

            const ceremonySelect = ceremonyRow.querySelector('select[name="ceremony_name[]"]');
            const selectedCeremonyId = ceremonySelect?.value || '';

            const newRow = document.createElement('tr');
            newRow.classList.add('service-row');
            newRow.setAttribute('data-ceremony-id', ceremonyRow.dataset.ceremonyId);

            let optionsHtml = `<option value="" disabled selected>Select Service</option>`;
            services.forEach(service => {
                optionsHtml += `<option value="${service.id}">${service.name}</option>`;
            });



            newRow.innerHTML = `
            <td>
            <input type="hidden" name="ceremony_name[]" value="${selectedCeremonyId}">
            </td>
            <td>
                 <select class="form-control input-design" name="services[]">
            ${optionsHtml}
                </select>
            </td>
            
            <td>
                <input type="text" name="qty[]" class="form-control input-design validate-numeric" placeholder="Enter Team Members">
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
            </td>
        `;

            ceremonyRow.parentNode.insertBefore(newRow, ceremonyRow.nextSibling);
        }

        if (target.classList.contains('remove-btn')) {
            const row = target.closest('tr');

            if (row.classList.contains('ceremony-row')) {
                const ceremonyId = row.dataset.ceremonyId;
                row.remove();

                const rows = document.querySelectorAll(`tr[data-ceremony-id="${ceremonyId}"]`);
                rows.forEach(r => r.remove());
            } else {
                row.remove();
            }
        }
    });
</script>
<script>
    document.getElementById('ceremonyTableBody').addEventListener('click', function(e) {
        const target = e.target;

        if (target.tagName === 'BUTTON') {
            e.preventDefault();
        }


        if (target.classList.contains('add-service-btn')) {
            const ceremonyRow = target.closest('tr');

            const ceremonySelect = ceremonyRow.querySelector('select[name="ceremony_name[]"]');
            const selectedCeremonyId = ceremonySelect?.value || '';


            const newRow = document.createElement('tr');
            newRow.classList.add('service-row');
            newRow.setAttribute('data-ceremony-id', ceremonyRow.dataset.ceremonyId);

            let optionsHtml = `<option value="" disabled selected>Select Service</option>`;
            services.forEach(service => {
                optionsHtml += `<option value="${service.id}" data-prices="${service.charges ?? ''}">${service.name}</option>`;
            });


            newRow.innerHTML = `
        <td>
           <input type="hidden" name="ceremony_name[]" value="${selectedCeremonyId}"></td>
       
         <td>
                                                                               <select class="form-control input-design service-select" name="services[]" id="services[]">
            ${optionsHtml}
                </select>
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="price[]" id="price[]"
                                                                                    class="form-control input-design validate-numeric price-input"
                                                                                    placeholder="Enter Price">
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="qty[]"
                                                                                    class="form-control input-design validate-numeric"
                                                                                    placeholder="Enter Team Members">
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="total[]"
                                                                                    class="form-control input-design"
                                                                                    placeholder="Enter Total" readonly>
                                                                            </td>
                                                                            <td>
                                                                                <button
                                                                                    type="button"  class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                                                                <button type="button" class="btn btn-sm btn-outline-danger  remove-btn">×</button>
                                                                            </td>
                                                                        </tr>
    `;


            ceremonyRow.parentNode.insertBefore(newRow, ceremonyRow.nextSibling);

            // ✅ Add total calculation for the new row
            addCeremonyTotalEvent(newRow);
            addRemoveEvent(newRow);


        }

        if (target.classList.contains('remove-btn')) {
            const row = target.closest('tr');

            if (row.classList.contains('ceremony-row')) {
                const ceremonyId = row.dataset.ceremonyId;
                row.remove();
                const rows = document.querySelectorAll(`tr[data-ceremony-id="${ceremonyId}"]`);
                rows.forEach(r => r.remove());
            } else {
                row.remove();
            }
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const eventRadio = document.getElementById('event');
        const ceremonyRadio = document.getElementById('ceremony');

        document.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('service-select')) {
                const row = e.target.closest('tr');
                const priceInput = row.querySelector('.price-input');
                const selectedOption = e.target.options[e.target.selectedIndex];
                const price = selectedOption.getAttribute('data-prices') || '';

                if (priceInput) {
                    priceInput.value = price;
                    const event = new Event('input');
                    priceInput.dispatchEvent(event);
                }
            }
        });


        document.addEventListener('input', function(e) {
            if (e.target && (e.target.classList.contains('price-input') ||
                    e.target.classList.contains('validate-numeric'))) {
                const row = e.target.closest('tr');
                if (row) {
                    const priceInput = row.querySelector('.price-input');
                    const qtyInput = row.querySelector('input[name="qty[]"]');
                    const totalInput = row.querySelector('input[name="total[]"]');

                    if (priceInput && qtyInput && totalInput) {
                        const price = parseFloat(priceInput.value) || 0;
                        const qty = parseFloat(qtyInput.value) || 0;
                        totalInput.value = (price * qty).toFixed(2);
                        updateGrandTotal();
                    }
                }
            }
        });

        let lastSelectedRadio = null;

        function hasFilledFields(container) {
            const fields = container.querySelectorAll('input, select');
            for (let field of fields) {
                if (field.value && field.value.trim() !== '') {
                    return true;
                }
            }
            return false;
        }

        async function confirmSwitch(currentRadio, checkTableBody) {
            if (hasFilledFields(checkTableBody)) {
                const result = await Swal.fire({
                    title: 'Are you sure?',
                    text: "You will lose your filled data. Do you want to switch?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, switch it!',
                    cancelButtonText: 'No, keep it',
                    reverseButtons: true
                });

                if (!result.isConfirmed) {
                    // User clicked cancel
                    if (lastSelectedRadio) {
                        lastSelectedRadio.checked = true;
                    }
                    currentRadio.checked = false;
                    return false;
                } else {
                    // User confirmed
                    checkTableBody.innerHTML = '';
                }
            }
            lastSelectedRadio = currentRadio;
            return true;
        }


        eventRadio.addEventListener('change', function() {
            confirmSwitch(this, ceremonyTableBody);
        });

        ceremonyRadio.addEventListener('change', function() {
            confirmSwitch(this, servicesTableBody);
        });

        const addMoreBtn1 = document.getElementById('addMoreBtn1');
        const addMoreBtn2 = document.getElementById('addMoreBtn2');


        const servicesTableBody = document.getElementById('servicesTableBody');
        const ceremonyTableBody = document.getElementById('ceremonyTableBody');
        const grandTotalDisplay = document.getElementById('grandTotal');

        let ceremonyCounter1 = 1;
        let ceremonyCounter2 = 1;

        function getServiceOptions() {
            let options = `<option value="" disabled selected>Select Service</option>`;
            services.forEach(service => {
                options += `<option value="${service.id}" data-prices="${service.charges ?? ''}">${service.name}</option>`;
            });
            return options;
        }

        function getCeremonyOptions() {
            let options = `<option value="" disabled selected>Select Ceremony</option>`;
            ceremonies.forEach(ceremony => {
                options += `<option value="${ceremony.id}">${ceremony.name}</option>`;
            });
            return options;
        }




        function addServiceRow() {
            const ceremonyId = `ceremony-${ceremonyCounter1++}`;
            const newRow = document.createElement('tr');
            newRow.classList.add('ceremony-row');
            newRow.setAttribute('data-ceremony-id', ceremonyId);

            newRow.innerHTML = `
        <td>
            <select class="form-control input-design" name="ceremony_name[]" id="${ceremonyId}" data-ceremony-id="${ceremonyId}">
                <option value="" disabled selected>Loading...</option>
            </select>
        </td>
        <td>
            <select class="form-control input-design" name="services[]">
                ${getServiceOptions()} 
            </select>
        </td>
        <td>
            <input type="text" class="form-control input-design validate-numeric" name="qty[]" placeholder="Enter Team Members">
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-outline-success add-service-btn" data-ceremony-id="${ceremonyId}">+</button>
            <button type="button" class="btn btn-sm btn-outline-danger remove-btn" data-ceremony-id="${ceremonyId}">×</button>
        </td>
    `;

            document.getElementById('servicesTableBody').appendChild(newRow);

            const eventId = document.getElementById('event_name').value;
            const dropdown = document.getElementById(ceremonyId);

            fetchCeremoniesByEventId(eventId, dropdown);

            addRemoveEvent(newRow);
        }

        addMoreBtn1.addEventListener('click', function(event) {
            event.preventDefault();
            addServiceRow();
        });

        function addCeremonyRow() {
            const ceremonyId = `ceremony-${ceremonyCounter2++}`;
            const newRow = document.createElement('tr');
            newRow.classList.add('ceremony-row');
            newRow.setAttribute('data-ceremony-id', ceremonyId);
            newRow.innerHTML = `
            <td>
                <select class="form-control input-design" name="ceremony_name[]">
                    ${getCeremonyOptions()}
                </select>
            </td>
            <td>
               <select class="form-control input-design service-select" name="services[]">
                ${getServiceOptions()}
            </select>
            </td>
            <td>
                <input type="text" name="price[]" class="form-control input-design validate-numeric price-input" placeholder="Enter Price">
            </td>
            <td>
                <input type="text" name="qty[]" class="form-control input-design validate-numeric" placeholder="Enter Team Members">
            </td>
            <td>
                <input type="text" name="total[]" class="form-control input-design" placeholder="Enter Total" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
                <button type="button" class="btn btn-sm btn-outline-danger  remove-btn">×</button>
            </td>
        `;
            ceremonyTableBody.appendChild(newRow);
            addCeremonyTotalEvent(newRow);
            addRemoveEvent(newRow);
        }

        function addRemoveEvent(row) {
            const removeBtn = row.querySelector('.remove-btn');
            removeBtn.addEventListener('click', function() {
                row.remove();
            });
        }

        function updateGrandTotal() {
            let grandTotal = 0;
            const totalInputs = ceremonyTableBody.querySelectorAll('input[name="total[]"]');

            totalInputs.forEach(input => {
                grandTotal += parseFloat(input.value) || 0;
            });

            const grandTotalInput = document.getElementById('grandTotal');
            grandTotalInput.value = grandTotal.toFixed(2);
        }

        function addCeremonyTotalEvent(row) {

            const priceInput = row.querySelector('input[name="price[]"]');
            const quantityInput = row.querySelector('input[name="qty[]"]');
            const totalInput = row.querySelector('input[name="total[]"]');

            function calculateTotal() {
                const price = parseFloat(priceInput.value) || 0;
                const quantity = parseFloat(quantityInput.value) || 0;
                totalInput.value = (price * quantity).toFixed(2);
                updateGrandTotal();
            }


            priceInput.removeEventListener('input', calculateTotal);
            quantityInput.removeEventListener('input', calculateTotal);

            priceInput.addEventListener('input', calculateTotal);
            quantityInput.addEventListener('input', calculateTotal);

            if (priceInput.value || quantityInput.value) {
                calculateTotal();
            }
        }

        addMoreBtn2.addEventListener('click', function(event) {
            event.preventDefault();
            addCeremonyRow();
        });


        const initialServiceRemoveBtn = servicesTableBody.querySelector('.remove-btn');
        if (initialServiceRemoveBtn) {
            addRemoveEvent(initialServiceRemoveBtn.closest('tr'));
        }

        const initialCeremonyRemoveBtn = ceremonyTableBody.querySelector('.remove-btn');
        if (initialCeremonyRemoveBtn) {
            addRemoveEvent(initialCeremonyRemoveBtn.closest('tr'));
            addCeremonyTotalEvent(initialCeremonyRemoveBtn.closest('tr')); // Add this line
        }
    });
</script>
<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const eventSelect = document.getElementById('event_name');
        const chargesInput = document.getElementById('charges');

        eventSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const charges = selectedOption.getAttribute('data-charges');

            chargesInput.value = charges || '';
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('service-select')) {
                const selectedOption = e.target.options[e.target.selectedIndex];
                const price = selectedOption.getAttribute('data-prices') || '';

                const row = e.target.closest('tr');
                const priceInput = row.querySelector('.price-input');

                if (priceInput) {
                    priceInput.value = price;
                }
            }
        });
    });
</script>


<script>
    const selectedCeremonies = @json($selectedCeremonies ?? []);
</script>

<script>
    const eventIdSelect = document.getElementById('event_name');
    const ceremonyDropdown = document.getElementById('ceremony-0');

    async function fetchCeremoniesByEventId(eventId, dropdown = ceremonyDropdown) {
        if (!eventId || !dropdown) return;
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        fetch(`${API_BASE_URL}/ceremonies/getCeremonyByEventId/${eventId}`, {
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
            })
            .then(response => response.json())
            .then(data => {
                dropdown.innerHTML = '';

                if (!data || data.length === 0) {
                    const option = document.createElement('option');
                    option.textContent = 'No ceremonies available for this event';
                    option.disabled = true;
                    option.selected = true;
                    dropdown.appendChild(option);
                    return;
                }



                // ✅ Add placeholder
                const placeholderOption = document.createElement('option');
                placeholderOption.textContent = 'Select';
                placeholderOption.disabled = true;
                placeholderOption.selected = true;
                dropdown.appendChild(placeholderOption);

                // ✅ Populate ceremonies
                data.forEach(ceremony => {
                    const option = document.createElement('option');
                    option.value = ceremony.id;
                    option.textContent = ceremony.name;

                    if (selectedCeremonies.includes(String(ceremony.id)) || selectedCeremonies.includes(Number(ceremony.id))) {
                        option.selected = true;
                    }

                    dropdown.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error fetching ceremonies:', error);
                dropdown.outerHTML = `<span class="text-danger">Error loading ceremonies</span>`;
            });
    }


    eventIdSelect.addEventListener('change', function() {
        const selectedEventId = this.value;
        fetchCeremoniesByEventId(selectedEventId, document.getElementById('ceremony-0'));
        document.querySelectorAll('.ceremony-row select[name="ceremony_name[]"]').forEach((dropdown) => {
            if (dropdown.id !== 'ceremony-0') {
                fetchCeremoniesByEventId(selectedEventId, dropdown);
            }
        });
    });


    window.addEventListener('DOMContentLoaded', function() {
        const selectedEventId = eventIdSelect.value;
        if (selectedEventId) {
            fetchCeremoniesByEventId(selectedEventId, document.getElementById('ceremony-0'));
        }
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        function toggleSections() {
            const isEvent = document.querySelector('input[name="package_type"]:checked').value === "Event";
            document.getElementById("eventRadio").style.display = isEvent ? "block" : "none";
            document.getElementById("ceremonyRadio").style.display = isEvent ? "none" : "block";

            document.querySelectorAll("#eventRadio input, #eventRadio select").forEach(el => {
                el.disabled = !isEvent;
                if (!isEvent) el.value = '';
            });
            document.querySelectorAll("#ceremonyRadio input, #ceremonyRadio select").forEach(el => {
                el.disabled = isEvent;
                if (isEvent) el.value = '';
            });
        }

        document.querySelectorAll('input[name="package_type"]').forEach(el => {
            el.addEventListener('change', toggleSections);
        });

        toggleSections();
    });
</script>


<script>
    const pkgId = @json($packageId['id'] ?? null);
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('packageForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);
            const isEdit = typeof pkgId !== 'undefined' && pkgId !== null;

            // Confirmation dialog
            const confirmation = await Swal.fire({
                title: isEdit ? 'Update Package' : 'Create Package',
                text: isEdit ? 'Are you sure you want to update this package?' : 'Are you sure you want to create a new package?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: isEdit ? 'Update' : 'Create',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                focusCancel: true
            });

            if (!confirmation.isConfirmed) return;


            const jwtToken = await fetchJwtToken();
            if (!jwtToken) return;

            if (isEdit) {
                formData.append('_method', 'PUT');
            }

            // console.log('--- Form Data Submitted ---');
            // for (let [key, value] of formData.entries()) {
            //     console.log(`${key}:`, value);
            // }

            const url = isEdit ?
                `${API_BASE_URL}/packages/${pkgId}` :
                `${API_BASE_URL}/packages`;

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    },
                    body: formData
                })
                .then(async response => {
                    const result = await response.json();

                    if (response.ok) {
                        await Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: result.message || (isEdit ? 'Package updated successfully!' : 'Package created successfully!'),
                            showConfirmButton: false,
                            timer: 1500,
                            willClose: () => {
                                if (!isEdit) {
                                    form.reset();
                                }
                                window.location.href = "{{ route('api.servicesMaster.packages.index') }}";
                            }
                        });
                    } else if (response.status === 422) {

                        let errorMessages = '';
                        for (const field in result.errors) {
                            errorMessages += `• ${field}: ${result.errors[field][0]}\n`;
                        }
                        await Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            html: `<div class="text-start" style="white-space: pre-line">${errorMessages}</div>`,
                            confirmButtonText: 'OK'
                        });
                    } else {
                        await Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'An unexpected error occurred',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An unexpected error occurred while processing your request.',
                        confirmButtonText: 'OK'
                    });
                });
        });
    });
</script>

<script>
    function togglePackageSidebar() {
        document.getElementById('packageSidebar').classList.toggle('active');
    }

    async function selectPackage(packageName) {
        togglePackageSidebar();
        await showPackageModal(packageName);
    }

    async function fetchJwtToken() {
        return sessionStorage.getItem("jwt_token") ?? null;
    }

    async function showPackageModal(packageName) {
        const modal = new bootstrap.Modal(document.getElementById('packageModal'));
        modal.show();

        // Show enhanced loading spinner
        document.getElementById('packageDetailsContent').innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5 class="text-muted">Loading package details...</h5>
                <p class="text-muted small">Please wait while we fetch the information</p>
            </div>
        `;

        const jwtToken = await fetchJwtToken();
        if (!jwtToken) {
            document.getElementById('packageDetailsContent').innerHTML = `
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>Authorization token missing. Please login again.</div>
                </div>
            `;
            return;
        }

        try {
            const response = await fetch(
                `${API_BASE_URL}/packages/get-package-details/${encodeURIComponent(packageName)}`, {
                    method: "GET",
                    headers: {
                        "Authorization": "Bearer " + jwtToken,
                        "Accept": "application/json",
                        "X-Company-Id": sessionStorage.getItem("company_id") ?? ""
                    }
                }
            );

            if (!response.ok) throw new Error("Failed to fetch package details");

            const data = await response.json();
            console.log("Package API response:", data);

            if (!data.success || !data.package || data.package.length === 0) {
                document.getElementById('packageDetailsContent').innerHTML = `
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <div>No package details found for the selected package.</div>
                    </div>
                `;
                return;
            }

            const pkg = data.package[0];
            console.log(pkg);
            document.getElementById('packageDetailsContent').innerHTML = renderPackageDetails(pkg);

        } catch (error) {
            document.getElementById('packageDetailsContent').innerHTML = `
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>
                        <strong>Error!</strong> Unable to load package details. Please try again.
                        <br><small class="text-muted">If the problem persists, contact support.</small>
                    </div>
                </div>
            `;
            console.error(error);
        }
    }

    // Enhanced renderer with modern design
    function renderPackageDetails(pkg) {
        let totalAmount = 0;

        const formatCurrency = (val) => Number(val).toLocaleString("en-US", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        const isEventType = pkg.package_type?.toLowerCase() === "event";

        // Group services by ceremony
        const groupedServices = {};
        (pkg.get_package_services || []).forEach(item => {
            const ceremonyName = item.ceremony?.name ?? "General";
            if (!groupedServices[ceremonyName]) {
                groupedServices[ceremonyName] = [];
            }
            groupedServices[ceremonyName].push(item);
        });

        let serviceRows = "";

        if (Object.keys(groupedServices).length > 0) {
            for (const [ceremonyName, services] of Object.entries(groupedServices)) {
                services.forEach((item, index) => {
                    const serviceName = item.service?.name ?? "-";
                    const qty = item.qty ?? 0;
                    const price = Number(item.service?.charges ?? 0);
                    const total = qty * price;

                    if (!isEventType) totalAmount += total;

                    serviceRows += `
                <tr class="service-row">
                    ${index === 0 ? `<td rowspan="${services.length}" class="ceremony-cell bg-light fw-semibold">${ceremonyName}</td>` : ""}
                    <td class="service-name">${serviceName}</td>
                    <td class="text-center"><span class="badge bg-primary">${qty}</span></td>
                    ${!isEventType ? `<td class="text-end">${formatCurrency(price)}</td><td class="text-end fw-semibold">${formatCurrency(total)}</td>` : ""}
                </tr>
                `;
                });
            }
        } else {
            serviceRows = `<tr><td colspan="${isEventType ? 3 : 5}" class="text-center text-muted py-4"><i class="bi bi-inbox me-2"></i>No services found</td></tr>`;
        }

        return `
    <style>
        .package-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .info-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .services-table {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .ceremony-cell {
            border-left: 4px solid #667eea;
            font-weight: 600;
        }
        .service-row:hover {
            background-color: rgba(102, 126, 234, 0.05);
        }
        .total-row {
            background: linear-gradient(90deg, #28a745, #20c997);
            color: white;
            font-weight: bold;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }
        .detail-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
            transition: all 0.3s ease;
        }
        .detail-item:hover {
            border-color: #667eea;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
        }
        .detail-label {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }
        .detail-value {
            font-weight: 600;
            color: #2c3e50;
        }
    </style>

    <!-- Package Header -->
    <div class="package-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-2"><i class="bi bi-box-seam me-2"></i>Package Name: ${pkg.package_name ?? 'Unnamed Package'}</h4>
                <div class="d-flex flex-wrap gap-3">
                    ${pkg.package_type ? `<span class="badge bg-light text-dark px-3 py-2">
                        <i class="bi bi-tag me-1"></i>${pkg.package_type}
                    </span>` : ''}
                    ${pkg.event?.name ? `<span class="badge bg-light text-dark px-3 py-2"><i class="bi bi-calendar-event me-1"></i>${pkg.event.name}</span>` : ''}
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                ${pkg.charges ? `
                    <div class="text-light opacity-75 small">Total Amount</div>
                    <h3 class="mb-0">${formatCurrency(pkg.charges)}</h3>
                ` : ''}
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <div class="mb-4">
        <!--<h5 class="mb-3"><i class="bi bi-list-check me-2 text-primary"></i>Services Included</h5>-->
        <div class="table-responsive">
            <table class="table table-hover services-table mb-0">
                <thead class="table-primary">
                    <tr>
                        <th class="text-uppercase fw-semibold"><i class="bi bi-calendar3 me-1"></i>Ceremony</th>
                        <th class="text-uppercase fw-semibold"><i class="bi bi-gear me-1"></i>Service</th>
                        <th class="text-uppercase fw-semibold text-center"><i class="bi bi-hash me-1"></i>Qty</th>
                        ${!isEventType ? `
                            <th class="text-uppercase fw-semibold text-end">Price</th>
                            <th class="text-uppercase fw-semibold text-end"><i class="bi bi-calculator me-1"></i>Total</th>
                        ` : ""}
                    </tr>
                </thead>
                <tbody>
                    ${serviceRows}
                    <tr class="total-row">
                        <td colspan="${isEventType ? 2 : 4}" class="fw-bold text-center">
                            <i class="bi bi-calculator me-2"></i>GRAND TOTAL
                        </td>
                        <td class="fw-bold text-end fs-5">${formatCurrency(isEventType ? pkg.charges ?? 0 : totalAmount)}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Package Details Grid -->
    ${(() => {
        const details = [
            {icon: 'bi-book', label: 'Album Type', value: pkg.album_type?.name},
            {icon: 'bi-file-earmark', label: 'Number of Sheets', value: pkg.no_of_sheets},
            {icon: 'bi-images', label: 'Photos Per Sheet', value: pkg.photo_print_no},
            {icon: 'bi-printer', label: 'Media Print', value: pkg.media_print?.name},
            {icon: 'bi-camera', label: 'Number of Photos', value: pkg.no_of_photos},
            {icon: 'bi-bookmark', label: 'Cover Type', value: pkg.cover_type?.name},
            {icon: 'bi-aspect-ratio', label: 'Photo Print Size', value: pkg.photo_print_size?.name},
            {icon: 'bi-star', label: 'Highlight', value: pkg.highlight},
            {icon: 'bi-play-circle', label: 'Teaser', value: pkg.teaser},
            {icon: 'bi-film', label: 'Full Movie', value: pkg.full_movie},
            {icon: 'bi-collection-play', label: 'Reel', value: pkg.reel},
            {icon: 'bi-envelope-heart', label: 'E-Invitation Card', value: pkg.e_invitation_card},
            {icon: 'bi-usb-drive', label: 'Pen Drive', value: pkg.pen_drive},
            {icon: 'bi-chat-quote', label: 'Remarks', value: pkg.post_production_remarks}
        ];
        
        const validDetails = details.filter(detail => 
            detail.value && 
            detail.value !== null && 
            detail.value !== undefined && 
            detail.value !== '' && 
            detail.value.toString().trim() !== ''
        );
        
        if (validDetails.length === 0) {
            return '';
        }
        
        return `
        <div class="mb-4">
            <h5 class="mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Post Production Details</h5>
            <div class="detail-grid">
                ${validDetails.map(detail => `
                    <div class="detail-item">
                        <div class="detail-label"><i class="${detail.icon} me-1"></i>${detail.label}</div>
                        <div class="detail-value">${detail.value}</div>
                    </div>
                `).join('')}
            </div>
        </div>`;
    })()}
    `;
    }
</script>
<!-- Footer Start -->
@endsection
<!-- Footer End -->