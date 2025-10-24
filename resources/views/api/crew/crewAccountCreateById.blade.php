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
                                            placeholder="Enter Crew ID" value="{{ $crewAccount['id'] ?? $crewAccountData['edit_data']['crew_id'] ?? '' }}">
                                        <input type="hidden" name="company_id"
                                            value="{{ $crewAccount['company_id'] ?? $crewAccountData['edit_data']['company_id'] ?? '' }}">



                                        <!-- Add this hidden input to access in JS -->
                                        <input type="hidden" id="creweditor_type"
                                            value="{{ $crewAccount['creweditor_type'] ?? '' }}">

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
                                                <option value="">
                                                    Select Event ID
                                                </option>
                                                @foreach ($crewAccountEventId ?? $crewAccountData['event_list'] as $crewAccountEventIds)
                                                @php

                                                $value = $crewAccountEventIds['service_booking_for']['id'] ?? '';
                                                $label =
                                                ($crewAccountEventIds['event']['event_id'] ?? '') . ' - ' .
                                                ($crewAccountEventIds['event']['name'] ?? '') . ' - ' .
                                                ($crewAccountEventIds['event']['customer_name'] ?? '');
                                                @endphp
                                                <option value="{{ $value }}" {{ old('event_id', $crewAccountData['edit_data']['event_id'] ?? '') == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>


                                        <!-- Ceremony Dropdown -->
                                        <label for="ceremony_id" class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Ceremony</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <select name="ceremony_id" id="ceremony_id" class="form-control form-select input-design" disabled>
                                                <option value="">Select Ceremony</option>
                                                <!-- Will be populated dynamically via JavaScript -->
                                            </select>
                                        </div>

                                        <!-- Service Dropdown -->
                                        <label for="service_id" class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Service</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <select name="service_id" id="service_id" class="form-control form-select input-design" disabled>
                                                <option value="">Select Service</option>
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
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""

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
        const crewId = "{{ $crewAccount['id'] ?? $crewAccountData['edit_data']['crew_id'] ?? '' }}";

        // Event ID change handler
        eventIdSelect.addEventListener('change', async function() {
            const selectedEventId = this.value;

            // Reset dependent fields
            resetCeremonyAndService();

            if (!selectedEventId || !crewId) {
                return;
            }

            try {
                const jwtToken = await fetchJwtToken();
                if (!jwtToken) {
                    showError('Authentication token missing. Please log in again.');
                    return;
                }

                // Fetch ceremony details based on event_id and crew_id
                const response = await fetch(`${API_BASE_URL}/crew-event-ceremony-details/${selectedEventId}?crew_id=${crewId}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    }
                });

                const data = await response.json();
                console.log('Ceremony API Response:', data);

                if (data.success && data.event && data.event.length > 0) {
                    populateCeremonyDropdown(data.event);
                } else {
                    ceremonySelect.innerHTML = '<option value="">No ceremonies found</option>';
                    ceremonySelect.disabled = true;
                }
            } catch (error) {
                console.error('Error fetching ceremonies:', error);
                showError('Failed to load ceremonies. Please try again.');
            }
        });

        // Ceremony change handler
        ceremonySelect.addEventListener('change', async function() {
            const selectedCeremonyId = this.value;
            const selectedCeremonyNo = this.options[this.selectedIndex].getAttribute('data-ceremony-no');

            // Reset service and charges
            resetServiceAndCharges();

            if (!selectedCeremonyId || !crewId) {
                return;
            }

            try {
                const jwtToken = await fetchJwtToken();
                if (!jwtToken) {
                    showError('Authentication token missing. Please log in again.');
                    return;
                }

                // Fetch service charges based on ceremony_id and crew_id
                const response = await fetch(`${API_BASE_URL}/crew-ceremony-service-charges/${selectedCeremonyId}/${crewId}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    }
                });

                const data = await response.json();
                console.log('Service API Response:', data);
                if (data.success && data.services && data.services.length > 0) {
                    populateServiceDropdown(data);
                } else {
                    // Show message when no services found
                    serviceSelect.innerHTML = '<option value="">No services available</option>';
                    serviceSelect.disabled = false;

                    // Optional: Show info message to user
                    if (data.message) {
                        showInfo(data.message);
                    }
                }

            } catch (error) {
                console.error('Error fetching services:', error);
                showError('Failed to load services. Please try again.');
            }
        });

        // Service change handler - populate charges
        serviceSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const charges = selectedOption.getAttribute('data-charges') || '0';
            chargesInput.value = charges;
            calculateBalance();
        });

        // Helper functions
        function resetCeremonyAndService() {
            ceremonySelect.innerHTML = '<option value="">Select Ceremony</option>';
            serviceSelect.innerHTML = '<option value="">Select Service</option>';
            chargesInput.value = '';
            ceremonySelect.disabled = true;
            serviceSelect.disabled = true;
        }

        function resetServiceAndCharges() {
            serviceSelect.innerHTML = '<option value="">Select Service</option>';
            chargesInput.value = '';
            serviceSelect.disabled = true;
        }

        function populateCeremonyDropdown(eventData) {
            ceremonySelect.innerHTML = '<option value="">Select Ceremony</option>';
            let hasCeremonies = false;

            // Create a map to store unique ceremonies
            const ceremonyMap = new Map();

            eventData.forEach(item => {
                if (item.service_booking && item.service_booking.ceremony_no) {
                    const ceremonyNo = item.service_booking.ceremony_no;
                    const ceremonyName = item.ceremony_name || `Ceremony ${ceremonyNo}`;
                    const ceremonyId = item.ceremonyDetails[0]?.id || ceremonyNo;

                    if (!ceremonyMap.has(ceremonyId)) {
                        // Get service names for this ceremony
                        let serviceNames = [];
                        if (item.services_data && item.services_data.length > 0) {
                            serviceNames = item.services_data.map(service => service.service_name);
                        }

                        ceremonyMap.set(ceremonyId, {
                            ceremony_no: ceremonyNo,
                            ceremony_name: ceremonyName,
                            ceremony_id: ceremonyId,
                            service_names: serviceNames,
                            payment_count: item.payment_count || 0,
                            total_payments: item.total_payments || 0
                        });
                    }
                }
            });

            // Populate dropdown with unique ceremonies
            ceremonyMap.forEach((data, ceremonyId) => {
                const option = document.createElement('option');
                option.value = data.ceremony_id;

                // Add service names to display if available
                let serviceInfo = '';
                if (data.service_names.length > 0) {
                    serviceInfo = ` - Services: ${data.service_names.join(', ')}`;
                }

                // Add payment information to display if available
                const paymentInfo = data.payment_count > 0 ?
                    ` (${data.payment_count} payments - Total: ${data.total_payments || 0})` :
                    '';

                option.textContent = `${data.ceremony_name}${serviceInfo}${paymentInfo}`;
                option.setAttribute('data-ceremony-no', data.ceremony_no);
                ceremonySelect.appendChild(option);
                hasCeremonies = true;
            });

            if (hasCeremonies) {
                ceremonySelect.disabled = false;
            } else {
                ceremonySelect.innerHTML = '<option value="">No ceremonies found</option>';
                ceremonySelect.disabled = true;
            }
        }

        function populateServiceDropdown(data) {
            serviceSelect.innerHTML = '<option value="">Select Service</option>';

            if (data.success && data.services && data.services.length > 0) {
                data.services.forEach(service => {
                    const option = document.createElement('option');
                    option.value = service.id || service.service_id;
                    option.textContent = service.service_name; // Use actual service name from Service model
                    option.setAttribute('data-charges', service.charges || service.payment_amount || '0');
                    serviceSelect.appendChild(option);
                });
                serviceSelect.disabled = false;

                // Auto-populate charges if only one service
                if (data.services.length === 1) {
                    serviceSelect.value = data.services[0].id || data.services[0].service_id;
                    const charges = data.services[0].charges || data.services[0].payment_amount || '0';
                    chargesInput.value = charges;
                    calculateBalance();
                }
            }
        }

        // Add this helper function for info messages
        function showInfo(message) {
            Swal.fire({
                icon: 'info',
                title: 'Information',
                text: message,
                timer: 3000,
                showConfirmButton: false
            });
        }

        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
            });
        }

        // Balance calculation function
        function calculateBalance() {
            const charges = parseFloat(chargesInput.value) || 0;
            const advance = parseFloat(document.getElementById('advance').value) || 0;
            const balance = charges - advance;
            document.getElementById('balance').value = isNaN(balance) ? '' : balance.toFixed(2);
        }

        // Initialize balance calculation listeners
        document.getElementById('advance').addEventListener('input', calculateBalance);
        document.getElementById('charges').addEventListener('input', calculateBalance);
    });
</script>


<!-- Footer Start -->
@endsection
<!-- Footer End -->