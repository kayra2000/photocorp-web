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

                    <li class="breadcrumb-item" aria-current="page">Account</li>
                    <li class="breadcrumb-item" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">{{ $breadcrumbTitle }}</h5>
            </div>
        </div>
        @include('api.layout.alerts')
    </div>
</div>
<div class="head-tab">
    @php
    $currentRoute = Route::currentRouteName();
    @endphp
    <div>
        @php
        $crewId = $crewAccount['id'] ?? $crewAccountData['crew_list']['id'] ?? null;
        $crewEditorType = $crewAccount['creweditor_type'] ?? $crewAccountData['crew_list']['creweditor_type'] ?? null;
        @endphp

        <a href="{{ route('api.crew.crewAccountCreate', $crewId) }}">
            <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountCreate' ? 'active' : '' }}">Entry</button>
        </a>

        <a href="{{ route('api.crew.crewAccountListById', $crewId) }}">
            <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountListById' ? 'active' : '' }}">Report</button>
        </a>



        <a href="{{ route('api.crew.crewAccountDetails', $crewId) }}">
            <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountDetails' ? 'active' : '' }}">Detail</button>
        </a>



        @if(strtolower($crewEditorType) == 'both')
        <a href="{{ route('api.crew.crewAccountEditorDetailsById', $crewId) }}">
            <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountEditorDetailsById' ? 'active' : '' }}">
                Editor Details
            </button>
        </a>
        @endif


        <!--<a href="{{ route('api.crew.crewAccountBookingReport', $crewId) }}">-->
        <!--    <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountBookingReport' ? 'active' : '' }}">Feedback</button>-->
        <!--</a>-->
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">

        <div class="card first-card">
            <div class="row rounded py-2">
                <div class="col-md-12">
                    <div class="row py-2">
                        <div class="d-flex col-sm-4 col-md-6 col-lg-3">
                            <strong>Crew ID :</strong>
                            <span>{{ $crewAccount['crew_id'] ?? $crewAccountData['crew_list']['crew_id'] ?? '—' }}</span>
                        </div>

                        <div class="d-flex col-sm-4 col-md-6 col-lg-3 mb-3">
                            <strong>Crew Name :</strong>
                            <span>{{ $crewAccount['crew_name'] ?? $crewAccountData['crew_list']['crew_name'] ?? '—' }}</span>
                        </div>

                        <div class="d-flex  col-sm-4 col-md-6 col-lg-3 ">
                            <strong>Crew Phone :</strong>
                            <span>{{ $crewAccount['crew_phone'] ?? $crewAccountData['crew_list']['crew_phone'] ?? '—' }}</span>
                        </div>

                        <div class="d-flex  col-md-6 col-lg-3 ">
                            <strong>Crew Type :</strong>
                            <span>{{ $crewAccount['crew_type'] ?? $crewAccountData['crew_list']['crew_type'] ?? '—' }}</span>
                        </div>

                    </div>

                </div>
            </div>
            <div class="card second-card mb-0">
                <div class="card-body">
                    <form id="crewAccountForm" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-lg-12">
                                <div class="container-design">
                                    <div class="row">
                                        <input type="hidden" name="crew_id" class="form-control input-design" id=""
                                            placeholder="Enter Crew ID" value="{{ $crewId }}">
                                        <input type="hidden" name="company_id"
                                            value="{{ $crewAccount['company_id'] ?? $crewAccountData['edit_data']['company_id'] ?? $crewAccountData['crew_list']['company_id'] ?? '' }}">



                                        <!-- Add this hidden input to access in JS -->
                                        <input type="hidden" id="creweditor_type"
                                            value="{{ $crewEditorType }}">

                                        <!-- Crew Type Selection (Visible only if creweditor_type == both) -->
                                        <label for="crew_type"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight"
                                            id="crew_type_container_label" style="display: none;">
                                            Crew Type
                                        </label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3" id="crew_type_container"
                                            style="display: none;">
                                            <select name="crew_type" id="crew_type"
                                                class="form-control form-select input-design">
                                                <option value="" disabled {{ !in_array($crewAccountData['edit_data']['crew_type'] ?? '', ['Crew', 'Editor']) ? 'selected' : '' }}>
                                                    Select Crew Type
                                                </option>
                                                <option value="Crew" {{ ($crewAccountData['edit_data']['crew_type'] ?? '') == 'Crew' ? 'selected' : '' }}>Crew</option>
                                                <option value="Editor" {{ ($crewAccountData['edit_data']['crew_type'] ?? '') == 'Editor' ? 'selected' : '' }}>Editor</option>
                                            </select>

                                        </div>


                                        <label for="event_id" class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Event Id</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <select name="event_id" id="event_id" class="form-control form-select input-design">
                                                <option value="">Select Event ID</option>

                                                @foreach ($crewAccountEventId ?? $crewAccountData['event_list'] as $crewAccountEventIds)
                                                @php
                                                $eventId = $crewAccountEventIds['event']['id'] ?? $crewAccountEventIds['service_booking_for']['id'] ?? ''; // main event table id
                                                $tblEventId = $crewAccountEventIds['service_booking_for']['id'] ?? ''; // tbl_event_id
                                                $bookingId = $crewAccountEventIds['service_booking_for']['id'] ?? '';

                                                $label =
                                                ($crewAccountEventIds['event']['event_id'] ?? '') . ' - ' .
                                                ($crewAccountEventIds['event']['name'] ?? '') . ' - ' .
                                                ($crewAccountEventIds['event']['customer_name'] ?? '');
                                                @endphp

                                                <option
                                                    value="{{ $eventId }}"
                                                    data-tbl-event-id="{{ $tblEventId }}"
                                                    data-booking-id="{{ $bookingId }}"
                                                    {{ ($crewAccountData['edit_data']['event_id'] ?? '') == $eventId ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>


                                        <!-- Ceremony Dropdown -->
                                        <label for="ceremony_id" class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Ceremony</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <select name="ceremony_id" id="ceremony_id" class="form-control form-select input-design" @if(!isset($crewAccountData['edit_data']['ceremony_id'])) disabled @endif>
                                                <option value="">Select Ceremony</option>
                                                @if(isset($crewAccountData['edit_data']['ceremony_id']) && $crewAccountData['edit_data']['ceremony_id'] != "")
                                                    <option value="{{ $crewAccountData['edit_data']['ceremony_id'] }}" selected>
                                                        {{ $crewAccountData['edit_data']['ceremony_name_text'] ?? '' }}
                                                    </option>
                                                @endif
                                                <!-- Will be populated dynamically via JavaScript -->
                                            </select>
                                        </div>

                                        <!-- Service Dropdown -->
                                        <label for="service_id" class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Service</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <select name="service_id" id="service_id" class="form-control form-select input-design" @if(!isset($crewAccountData['edit_data']['service_id'])) disabled @endif>
                                                <option value="">Select Service</option>
                                                @if(isset($crewAccountData['edit_data']['service_id']) && $crewAccountData['edit_data']['service_id'] != "")
                                                    <option value="{{ $crewAccountData['edit_data']['service_id'] }}" selected>
                                                        {{ $crewAccountData['edit_data']['service_name_text'] ?? '' }}
                                                    </option>
                                                @endif
                                                <!-- Will be populated dynamically via JavaScript -->
                                            </select>
                                        </div>

                                        <!-- Charges Field -->
                                        <label for="charges" class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">
                                            Charges</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <input type="text" name="charges" id="charges"
                                                value="{{ $crewAccountData['edit_data']['charges'] ?? '' }}"
                                                class="form-control input-design validate-numeric"
                                                placeholder="Enter Charges">
                                        </div>


                                        <label for="name1"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Advance</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <input type="text" name="advance" id="advance"
                                                value="{{ $crewAccountData['edit_data']['advance'] ?? '' }}"
                                                class="form-control input-design validate-numeric"
                                                placeholder="Enter Advance">
                                        </div>


                                        <label for="name1"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Balance</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <input type="text" name="balance" id="balance"
                                                value="{{ $crewAccountData['edit_data']['balance'] ?? '' }}"
                                                class="form-control input-design" placeholder="Enter Balance" readonly>
                                        </div>


                                        <label for="name1"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Payment Mode</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <input type="text" name="payment_mode" id="payment_mode"
                                                value="{{ $crewAccountData['edit_data']['payment_mode'] ?? '' }}"
                                                class="form-control input-design"
                                                placeholder="Enter Payment Mode">
                                        </div>

                                        <label for="name1"
                                            class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight"> Date
                                        </label>
                                        <div class="col-md-2 col-lg-2 col-sm-3">
                                            <input type="date" name="payment_date" class="form-control input-design"
                                                id="payment_date"
                                                value="{{ $crewAccountData['edit_data']['payment_date'] ?? '' }}"
                                                placeholder="Enter Date">
                                        </div>
                                        <label for="name1"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Remarks</label>
                                        <div class="col-md-4 col-sm-3 col-lg-2 mb-3">
                                            <textarea class="form-control input-design" name="remarks" id="name3"
                                                placeholder="Enter Remarks"
                                                rows="1">{{ $crewAccountData['edit_data']['remarks'] ?? '' }}</textarea>
                                        </div>

                                    </div>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const paymentDateInput = document.getElementById('payment_date');
                                            if (!paymentDateInput.value) {
                                                const today = new Date().toISOString().split('T')[0];
                                                paymentDateInput.value = today;
                                            }
                                        });
                                    </script>

                                </div>

                                <div class="d-flex align-items-center justify-content-center">
                                    <button type="submit" class="btn btn-primary btn-sm btn-style">
                                        {{ isset($crewAccountData['edit_data']['id']) ? 'Update Payment' : 'Add Payment' }}
                                    </button>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const crewEditorType = document.getElementById('creweditor_type')?.value;
        const crewTypeContainer = document.getElementById('crew_type_container');
        const crewTypeContainerLabel = document.getElementById('crew_type_container_label');
        const crewTypeSelect = document.getElementById('crew_type');

        if (crewEditorType.toLowerCase() === 'both') {
            crewTypeContainer.style.display = 'block';
            crewTypeContainerLabel.style.display = 'block';
        } else {
            // Hide select and auto-set value
            crewTypeContainer.style.display = 'none'; // ✅ Hide the container
            crewTypeContainerLabel.style.display = 'none'; // ✅ Hide the label

            // ✅ Fix: Set value on the <select>, not the container
            if (crewEditorType?.toLowerCase() === 'crew') {
                crewTypeSelect.value = 'Crew';
            } else if (crewEditorType?.toLowerCase() === 'editor') {
                crewTypeSelect.value = 'Editor';
            }

        }

    })
</script>

<script>
    document.getElementById('charges').addEventListener('input', calculateBalance);
    document.getElementById('advance').addEventListener('input', calculateBalance);

    function calculateBalance() {
        const bill = parseFloat(document.getElementById('charges').value) || 0;
        const advance = parseFloat(document.getElementById('advance').value) || 0;

        const balance = bill - advance;
        document.getElementById('balance').value = isNaN(balance) ? '' : balance.toFixed(2);
    }
</script>

<script>
    const crewAccountId = @json($crewAccountData['edit_data']['id'] ?? null);
</script>


<script>
    const crewId = "{{ $crewId }}";
    document.getElementById('crewAccountForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);

        const isEdit = crewAccountId !== null;

        // ✅ Convert FormData to plain object for console display
        const formValues = {};
        formData.forEach((value, key) => {
            formValues[key] = value;
        });

        // ✅ Log form data to console
        console.log('Form data submitted:', formValues);

        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        const url = isEdit ?
            `${API_BASE_URL}/crewAccountUpdate/${crewAccountId}` :
            `${API_BASE_URL}/crewaccount`;

        if (isEdit) {
            formData.append('_method', 'PUT');
        }
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-ID': sessionStorage.getItem("company_id") ?? ""

                },
                body: formData
            });

            const result = await response.json();

            if (response.ok) {
                // ✅ Show success alert using SweetAlert2
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: result.message || 'Data created successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    form.reset();
                    const redirectUrl = isEdit ?
                        "{{ route('api.crew.crewAccountListById', ':id') }}".replace(':id', crewId) :
                        "{{ route('api.crew.crewAccountCreate', ':id') }}".replace(':id', crewId);

                    window.location.href = redirectUrl;
                });
            } else if (response.status === 422) {
                let errorHtml = '<ul class="mb-0 ps-3 small">';
                for (let field in result.errors) {
                    result.errors[field].forEach(msg => {
                        errorHtml += `<li>${msg}</li>`;
                    });
                }
                errorHtml += '</ul>';
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    html: `<strong class="d-block">Please fix the following:</strong>${errorHtml}`
                });
            } else if (response.status === 401) {
                const errorMsg = result.error || result.message || '';
                if (errorMsg.toLowerCase().includes("token has expired")) {
                    alert("Token expired. Redirecting to login...");
                    await fetch('/clear-session', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        }
                    });
                    window.location.href = "{{ route('api.login') }}";
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Validation Error',
                        html: `<strong class="d-block">Please fix the following:</strong>${errorHtml}`
                    });
                }
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: result.message || 'An unexpected error occurred.'
                });
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Request Failed',
                text: error.message || 'Something went wrong while submitting.'
            });

        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const eventIdSelect = document.getElementById('event_id');
        const ceremonySelect = document.getElementById('ceremony_id');
        const serviceSelect = document.getElementById('service_id');
        const chargesInput = document.getElementById('charges');
        const advanceInput = document.getElementById('advance');
        const balanceInput = document.getElementById('balance');

        const localCrewId = "{{ $crewId }}";

        // =========================
        // EVENT CHANGE
        // =========================
        eventIdSelect.addEventListener('change', async function() {

            // const eventId = this.value;
            const selectedOption = this.options[this.selectedIndex];
            const eventId = selectedOption.getAttribute('data-tbl-event-id');

            resetCeremonyAndService();

            if (!eventId || !localCrewId) return;

            try {
                const jwtToken = await fetchJwtToken();
                if (!jwtToken) return;

                const response = await fetch(
                    `${API_BASE_URL}/crew-event-ceremony-details/${eventId}/${localCrewId}`, {
                        headers: {
                            'Authorization': 'Bearer ' + jwtToken,
                            'Accept': 'application/json',
                            'X-Company-ID': sessionStorage.getItem("company_id") ?? ""
                        }
                    }
                );

                const data = await response.json();
                console.log("API DATA:", data);

                if (data.success && data.event.length > 0) {
                    populateCeremonyDropdown(data.event);
                } else {
                    ceremonySelect.innerHTML = '<option>No ceremonies found</option>';
                    ceremonySelect.disabled = true;
                }

            } catch (err) {
                console.error(err);
                alert("Error loading ceremonies");
            }
        });

        // =========================
        // CEREMONY CHANGE
        // =========================
        ceremonySelect.addEventListener('change', function() {

            const selectedOption = this.options[this.selectedIndex];

            let servicesData = [];

            try {
                servicesData = JSON.parse(selectedOption.getAttribute('data-services') || '[]');
            } catch (e) {
                console.error("Service parse error:", e);
            }

            resetService();

            if (Array.isArray(servicesData) && servicesData.length > 0) {
                populateServiceDropdown(servicesData);
            } else {
                serviceSelect.innerHTML = '<option>No services available</option>';
                serviceSelect.disabled = false;
            }
        });

        // =========================
        // SERVICE CHANGE
        // =========================
        serviceSelect.addEventListener('change', function() {

            const selectedOption = this.options[this.selectedIndex];
            const charges = selectedOption.getAttribute('data-charges') || 0;

            chargesInput.value = charges;
            calculateBalance();
        });

        // =========================
        // POPULATE CEREMONY
        // =========================
        function populateCeremonyDropdown(eventData) {

            ceremonySelect.innerHTML = '<option value="">Select Ceremony</option>';

            const ceremonyMap = new Map();

            eventData.forEach(item => {

                const ceremonyId = item.service_booking?.ceremony_no;

                if (!ceremonyId) return;

                // ✅ If already exists → merge services
                if (ceremonyMap.has(ceremonyId)) {

                    const existing = ceremonyMap.get(ceremonyId);

                    // merge old + new services
                    const mergedServices = [
                        ...existing.services,
                        ...(item.services_data || [])
                    ];

                    // remove duplicates
                    const uniqueServices = Array.from(
                        new Map(mergedServices.map(s => [s.id, s])).values()
                    );

                    existing.services = uniqueServices;

                    ceremonyMap.set(ceremonyId, existing);

                } else {
                    ceremonyMap.set(ceremonyId, {
                        name: item.ceremony_name,
                        services: item.services_data || []
                    });
                }
            });

            ceremonyMap.forEach((data, id) => {

                const option = document.createElement('option');

                option.value = id;
                option.textContent = data.name;

                // ✅ store ALL services
                option.setAttribute('data-services', JSON.stringify(data.services));

                ceremonySelect.appendChild(option);
            });

            ceremonySelect.disabled = false;
        }

        // =========================
        // POPULATE SERVICES
        // =========================
        // function populateServiceDropdown(services) {

        //     serviceSelect.innerHTML = '<option value="">Select Service</option>';

        //     services.forEach(service => {

        //         const option = document.createElement('option');

        //         option.value = service.id;
        //         option.textContent = service.service_name;
        //         option.setAttribute('data-charges', service.charges);

        //         serviceSelect.appendChild(option);
        //     });

        //     serviceSelect.disabled = false;

        //     // Auto select if only one service
        //     if (services.length === 1) {
        //         serviceSelect.value = services[0].id;
        //         chargesInput.value = services[0].charges;
        //         calculateBalance();
        //     }
        // }

        function populateServiceDropdown(services) {

            serviceSelect.innerHTML = '<option value="">Select Service</option>';

            services.forEach(service => {

                const option = document.createElement('option');

                // ✅ MUST BE master_service_id
                option.value = service.id;
                option.textContent = service.service_name;
                option.setAttribute('data-charges', service.charges);

                serviceSelect.appendChild(option);
            });

            serviceSelect.disabled = false;
        }

        // =========================
        // RESET FUNCTIONS
        // =========================
        function resetCeremonyAndService() {
            ceremonySelect.innerHTML = '<option>Select Ceremony</option>';
            serviceSelect.innerHTML = '<option>Select Service</option>';
            chargesInput.value = '';
            ceremonySelect.disabled = true;
            serviceSelect.disabled = true;
        }

        function resetService() {
            serviceSelect.innerHTML = '<option>Select Service</option>';
            chargesInput.value = '';
            serviceSelect.disabled = true;
        }

        // =========================
        // BALANCE CALCULATION
        // =========================
        function calculateBalance() {
            const charges = parseFloat(chargesInput.value) || 0;
            const advance = parseFloat(advanceInput.value) || 0;
            const balance = charges - advance;

            balanceInput.value = balance.toFixed(2);
        }

        advanceInput.addEventListener('input', calculateBalance);
        chargesInput.addEventListener('input', calculateBalance);

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', async function() {

        const editData = @json($crewAccountData['edit_data'] ?? null);

        if (!editData) return;

        const eventSelect = document.getElementById('event_id');
        const ceremonySelect = document.getElementById('ceremony_id');
        const serviceSelect = document.getElementById('service_id');

        // ✅ 1. Set EVENT
        if (editData.event_id) {
            // Already set by backend selection. No need to trigger automatic fetch
            // on load which blanks out the selected options. The dropdowns have been
            // populated directly via the controller.
            
            // If we needed to fetch all other options dynamically on load without erasing
            // the user's view, we could run the fetch manually here without dispatching 'change'
            // and overwriting innerHTML, but user mostly will just re-select event if they need to change it.
        }

    });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->