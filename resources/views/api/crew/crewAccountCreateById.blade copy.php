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
                    
                    <li class="breadcrumb-item" aria-current="page">Account Entry</li>
                    <li class="breadcrumb-item" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="head-tab">
    <div class="text-center fs-4 fw-bold heading-color">{{ $breadcrumbTitle }}</div>
    @php
    $currentRoute = Route::currentRouteName();
    @endphp
    <div>
        <a href="{{ route('api.crew.crewAccountCreate', $crewAccount['id']) }}">
            <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountCreate' ? 'active' : '' }}">Entry</button>
        </a>

        <a href="{{ route('api.crew.crewAccountListById', $crewAccount['id']) }}">
            <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountListById' ? 'active' : '' }}">Report</button>
        </a>

        <a href="{{ route('api.crew.crewAccountDetails', $crewAccount['id']) }}">
            <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountDetails' ? 'active' : '' }}">Detail</button>
        </a>

         @if(strtolower($crewAccount['creweditor_type']) ==  'both')
         <a href="{{ route('api.crew.crewAccountEditorDetailsById', $crewAccount['id']) }}">
            <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountEditorDetailsById' ? 'active' : '' }}">Editor Details</button>
        </a>
        @endif

        <a href="{{ route('api.crew.crewAccountBookingReport', $crewAccount['id']) }}">
          <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountBookingReport' ? 'active' : '' }}">Feedback</button>
        </a>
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
                            <span>{{ $crewAccount['crew_id'] ?? '—' }}</span>
                        </div>

                        <div class="d-flex col-sm-4 col-md-6 col-lg-3 mb-3">
                            <strong>Crew Name :</strong>
                            <span>{{ $crewAccount['crew_name'] ?? '—' }}</span>
                        </div>

                        <div class="d-flex  col-sm-4 col-md-6 col-lg-3 ">
                            <strong>Crew Phone :</strong>
                            <span>{{ $crewAccount['crew_phone'] ?? '—' }}</span>
                        </div>

                        <div class="d-flex  col-md-6 col-lg-3 ">
                            <strong>Crew Type :</strong>
                            <span>{{ $crewAccount['crew_type'] ?? '—' }}</span>
                        </div>

                    </div>

                </div>
            </div>
            <div class="card second-card mb-0">
                <div class="card-body">
                    <form id="crewAccountForm">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-lg-12">
                                <div class="container-design">
                                    <div class="row">
                                        <input type="text" name="crew_id" class="form-control input-design" id=""
                                            placeholder="Enter Crew ID" value="{{ $crewAccount['id'] ?? '' }}" hidden>
                                        <input type="hidden" name="company_id" value="{{ $crewAccount['company_id'] ?? '' }}">


                                        <label for="name1"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">
                                            Charges</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <input type="text" name="charges" id="charges"
                                                class="form-control input-design" placeholder="Enter Charges">
                                        </div>
                                        <label for="name1"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Advance</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <input type="text" name="advance" id="advance"
                                                class="form-control input-design" placeholder="Enter Advance">
                                        </div>


                                        <label for="name1"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Balance</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <input type="text" name="balance" id="balance"
                                                class="form-control input-design" placeholder="Enter Balance" readonly>
                                        </div>
                                        <label for="name1"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Event
                                            Id</label>
                                        <div class="col-md-2 col-sm-3 col-lg-2 mb-3">
                                            <input type="text" name="event_id" class="form-control input-design"
                                                id="name1" placeholder="Enter Event Id">
                                        </div>

                                        <label for="name1"
                                            class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Remarks</label>
                                        <div class="col-md-4 col-sm-3 col-lg-2 mb-3">
                                            <textarea class="form-control input-design" name="remarks" id="name3"
                                                placeholder="Enter Remarks" rows="1"></textarea>
                                        </div>
                                        <label for="name1"
                                            class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight"> Date
                                        </label>
                                        <div class="col-md-2 col-lg-2 col-sm-3">
                                            <input type="date" name="payment_date" class="form-control input-design" id="payment_date"
                                                placeholder="Enter Date">
                                        </div>
                                    </div>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const today = new Date().toISOString().split('T')[0];
                                            document.getElementById('payment_date').value = today;
                                        });
                                    </script>
                                </div>

                                <div class="d-flex align-items-center justify-content-center">

                                    <button type="submit" class="btn btn-primary btn-sm btn-style">Add Payment</button>
                                </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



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
    document.getElementById('crewAccountForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);

        // ✅ Convert FormData to plain object for console display
        const formValues = {};
        formData.forEach((value, key) => {
            formValues[key] = value;
        });

        // ✅ Log form data to console
        console.log('Form data submitted:', formValues);

        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;
        const url = `${API_BASE_URL}/crewaccount`;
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
                });


                form.reset();
                window.location.reload();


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
<!-- Footer Start -->
@endsection
<!-- Footer End -->