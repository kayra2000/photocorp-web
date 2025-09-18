@extends('api.layout.app')
@section('content')


<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">

            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    
                    <li class="breadcrumb-item"><a href="">Expense/Income</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                </ul>
            </div>
            @include('api.layout.alerts')

            <div class="row align-items-center">
                <div class="col-md-4">
                    <h5 class="card-title m-0 text-primary"> Expense/Income Entry</h5>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <div class="card-body">

                    <form id="expenseIncomeForm" enctype="multipart/form-data">
                        @csrf
                        <meta name="csrf-token" content="{{ csrf_token() }}">

                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-lg-12">
                                <div class="container-design">
                                    <input type="text" name="company_id" class="form-control input-design"
                                        placeholder="Company Id" value="{{ $expense['company_id'] ?? $company_id }}" hidden>
                                    <input type="text" name="id" class="form-control input-design"
                                        placeholder="Event Id" value="{{ $expense['id'] ?? '' }}" hidden>

                                    <div class="row">
                                        <label class="col-md-2 col-form-label fontweight">Type*</label>
                                        <div class="col-md-2 mb-3">
                                            <select name="type" class="form-control input-design" required>
                                                <option value="Income" {{ old('type', $expense['type'] ?? '') == 'Income' ? 'selected' : '' }}>Income</option>
                                                <option value="Expense" {{ old('type', $expense['type'] ?? '') == 'Expense' ? 'selected' : '' }}>Expense</option>
                                            </select>

                                        </div>

                                        <label class="col-md-2 col-form-label fontweight">Amount*</label>
                                        <div class="col-md-2 mb-3">
                                            <input type="text" name="amount"
                                                class="form-control input-design validate-numeric" placeholder="Amount"
                                                value="{{ $expense['amount'] ?? '' }}" required>
                                        </div>

                                        <label class="col-md-2 col-form-label fontweight">Payment Mode*</label>
                                        <div class="col-md-2 mb-3">
                                            <input type="text" name="mode_of_payment"
                                                class="form-control input-design" placeholder="Payment Mode"
                                                value="{{ $expense['mode_of_payment'] ?? '' }}">
                                        </div>

                                        <label class="col-md-2 col-form-label fontweight">Event Id</label>
                                        <div class="col-md-2 mb-3">

                                           <select name="event_id" class="form-control input-design">
                                                <option value="" disabled selected>Select Event</option>
                                                @if(isset($eventName[0]))
                                                @foreach ($eventName as $event)
                                                <option value="{{ $event['id'] }}"
                                                    {{ old('event_id', $expense['event_id'] ?? '') == $event['id'] ? 'selected' : '' }}>
                                                    {{ ($event['event_id'] ?? '') . ' - ' . ($event['customer']['customer_name'] ?? '') . ' - ' . ($event['event_name']['name'] ?? '') }}
                                                </option>
                                                @endforeach
                                                @else
                                                <option disabled>No active events available</option>
                                                @endif
                                            </select>

                                        </div>

                                        


                                        @php
                                        $today = date('Y-m-d');
                                        @endphp

                                        <label class="col-md-2 col-form-label fontweight">Transaction Date*</label>
                                        <div class="col-md-2 mb-3">
                                            <input type="date" name="payment_date" class="form-control input-design"
                                                value="{{ $expense['payment_date'] ?? $today }}" required>
                                        </div>



                                        <label class="col-md-2 col-form-label fontweight">Remarks</label>
                                        <div class="col-md-2 mb-3">
                                            <textarea class="form-control input-design" name="remarks" rows="1"
                                                placeholder="Enter Remarks">{{ $expense['remarks'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center mt-2">
                                    <button type="button" class="btn btn-outline-dark btn-sm me-2"
                                        style="border-radius: 10px;">Cancel</button>
                                    <button type="submit" class="btn btn-primary btn-sm btn-style">Save</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div id="responseMessage"></div>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
    const expenseIncome = @json($expense['id'] ?? null);
</script>

<script>
    document.getElementById('expenseIncomeForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const isEdit = expenseIncome !== null;

        // First show confirmation dialog
        const confirmation = await Swal.fire({
            title: isEdit ? 'Update Record' : 'Create Record',
            text: isEdit ? 'Are you sure you want to update this record?' : 'Are you sure you want to create this new record?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, proceed',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        });

        if (!confirmation.isConfirmed) {
            return; // Exit if user cancels
        }
        // Get and disable submit button
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            ${isEdit ? 'Updating...' : 'Saving...'}
        `;
        }

        const jwtToken = await fetchJwtToken();
        if (!jwtToken) {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
            return;
        }

        if (isEdit) {
            formData.append('_method', 'PUT');
        }

        const url = isEdit ?
            `${API_BASE_URL}/expenseUpdate/${expenseIncome}` :
            `${API_BASE_URL}/expenseIncome`;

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
                await Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: result.message || (isEdit ? 'Record updated successfully!' : 'Record created successfully!'),
                    showConfirmButton: false,
                    timer: 1500,
                    willClose: () => {
                        form.reset();
                        window.location.href = "{{ route('api.expenseIncome.show') }}";
                    }
                });
            } else if (response.status === 422) {
                // let errorHtml = '<ul class="mb-0 ps-3 small">';
                // for (let field in result.errors) {
                //     result.errors[field].forEach(msg => {
                //         errorHtml += `<li>${msg}</li>`;
                //     });
                // }
                // errorHtml += '</ul>';
                // showAlert('warning', `<strong class="d-block">Validation errors:</strong>${errorHtml}`);

                let errorMessages = '';
                for (const field in result.errors) {
                    errorMessages += `• ${result.errors[field][0]}\n`;
                }
                await Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: `<div class="text-start">${errorMessages}</div>`,
                    confirmButtonText: 'OK'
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
                    await Swal.fire({
                        icon: 'error',
                        title: 'Unauthorized',
                        text: errorMsg || 'Please log in to continue.',
                        confirmButtonText: 'OK'
                    });
                }
            } else {
                await Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: result.message || 'An unexpected error occurred',
                    confirmButtonText: 'OK'
                });
            }
        } catch (error) {
            await Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'Something went wrong. Please try again.',
                confirmButtonText: 'OK'
            });
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = isEdit ? 'Update' : 'Save';
            }
        }
    });
</script>



@endsection