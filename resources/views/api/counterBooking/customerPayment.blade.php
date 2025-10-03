@extends('api.layout.app')
@section('content')

<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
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

<div class="row">
    <div class="col-md-12">
        <div class="card first-card">
            <div class="card second-card">
                <div class="card-body">

                    <!-- Customer Details -->
                    <div class="row g-3 card-view">
                        <div class="col-sm-4 col-md-6 col-lg-2">
                            <strong>Counter ID:</strong>
                            <span>{{ $customerDetails['counter_id'] ?? '—' }}</span>
                        </div>

                        <div class="col-sm-4 col-md-6 col-lg-3">
                            <strong>Customer Name:</strong>
                            <span>{{ $customerDetails['customerName']['customer_name'] ?? '—' }}</span>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-3">
                            <strong>Customer Mobile No.:</strong>
                            <span>{{ $customerDetails['customerName']['mobile_no'] ?? '—' }}</span>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-4">
                            <strong>Customer Email:</strong>
                            <span>{{ $customerDetails['customerName']['email'] ?? '—' }}</span>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-2">
                            <strong>Bill Amount:</strong>
                            <span>{{ $customerDetails['total_amount'] ?? '—' }}</span>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-3">
                            <strong>Advance:</strong>
                            <span id="advancedTaken">{{ $customerDetails['advance'] ?? '—' }}</span>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-3">
                            <strong>Discount:</strong>
                            <span>{{ $customerDetails['discount'] ?? '—' }}</span>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-3">
                            <strong>Balance:</strong>
                            <span id="balanceAmount">{{ $customerDetails['final_total'] ?? '—' }}</span>
                        </div>
                    </div>

                    <!-- Payment History Table -->
                    <div class="row table-responsive mt-3">
                        <table class="table table-bordered table-hover responsive">
                            <thead class="thead-red">
                                <tr>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Balance</th>
                                    <th scope="col">Payment Mode</th>
                                    <th scope="col">Payment Date</th>
                                    <th scope="col">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($customerPaymentDetails as $customerPaymentDetail)
                                <tr>
                                    <td>{{ $customerPaymentDetail['amount'] ?? '—' }}</td>
                                    <td>{{ $customerPaymentDetail['balance'] ?? '—' }}</td>
                                    <td>{{ $customerPaymentDetail['payment_type'] ?? '—' }}</td>
                                    <td>{{ $customerPaymentDetail['payment_date'] ?? '—' }}</td>
                                    <td>{{ $customerPaymentDetail['remark'] ?? '—' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">No Payment Records Found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div style="border-top: 1px solid lightgray; margin-bottom: 15px;"></div>

                    <!-- Payment Form -->
                    <form id="customerAccountForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="counter_id" value="{{ $customerDetails['id'] ?? '' }}">
                        <input type="hidden" name="customer_id" value="{{ $customerDetails['customer_id'] ?? '' }}">

                        <div class="row">
                            <!-- Amount -->
                            <div class="col-md-4">
                                <div class="row align-items-center mb-3">
                                    <label class="col-sm-6 col-form-label fontweight">Amount</label>
                                    <div class="col-sm-6">
                                        <input type="number" step="0.01" name="amount" class="form-control input-design" id="amountDecimal" placeholder="Amount">
                                    </div>
                                </div>
                            </div>

                            <!-- Balance -->
                            <div class="col-md-4">
                                <div class="row align-items-center mb-3">
                                    <label class="col-sm-6 col-form-label fontweight">Balance</label>
                                    <div class="col-sm-6">
                                        <input type="text" name="balance" class="form-control input-design" id="balance" placeholder="Balance" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Mode -->
                            <div class="col-md-4">
                                <div class="row align-items-center mb-3">
                                    <label class="col-sm-6 col-form-label fontweight">Payment Mode</label>
                                    <div class="col-sm-6">
                                        <input type="text" name="payment_type" class="form-control input-design" id="paymentMode" placeholder="Payment Mode">
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Date -->
                            <div class="col-md-4">
                                <div class="row align-items-center mb-3">
                                    <label class="col-sm-6 col-form-label fontweight">Payment Date</label>
                                    <div class="col-sm-6">
                                        <input type="date" name="payment_date" class="form-control input-design" id="payment_date">
                                    </div>
                                </div>
                            </div>

                            <!-- Remark -->
                            <div class="col-md-4">
                                <div class="row align-items-center mb-3">
                                    <label class="col-sm-6 col-form-label fontweight">Remark</label>
                                    <div class="col-sm-6">
                                        <textarea rows="1" name="remark" class="form-control input-design" id="remark" placeholder="Remark"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex align-items-center justify-content-center p-3 gap-2">
                            <button type="submit" class="btn btn-primary btn-sm btn-style">Save</button>
                            <button type="button" onclick="window.location.reload()" class="btn btn-outline-dark btn-sm me-2" style="border-radius: 10px;">Cancel</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS Section -->
<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");

    // Set default payment date
    function setDefaultPaymentDate() {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('payment_date').value = today;
    }

    document.addEventListener('DOMContentLoaded', function() {
        setDefaultPaymentDate();

        const billAmount = parseFloat(`{{ $customerDetails['final_total'] ?? 0 }}`);
        const amountInput = document.getElementById('amountDecimal');
        const balanceInput = document.getElementById('balance');

        balanceInput.value = billAmount.toFixed(2);

        amountInput.addEventListener('input', function() {
            const enteredAmount = parseFloat(this.value) || 0;
            if (enteredAmount > billAmount) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Amount',
                    text: 'Entered amount cannot be greater than Bill Amount!',
                    confirmButtonText: 'OK'
                });
                this.value = '';
                balanceInput.value = billAmount.toFixed(2);
            } else {
                const remainingBalance = billAmount - enteredAmount;
                balanceInput.value = remainingBalance.toFixed(2);
            }
        });
    });

    // Form Submit
    document.getElementById('customerAccountForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');

        const amount = parseFloat(formData.get('amount'));
        if (!amount || amount <= 0) {
            await Swal.fire({
                icon: 'warning',
                title: 'Invalid Amount',
                text: 'Please enter a valid amount greater than 0.',
                confirmButtonText: 'OK'
            });
            return;
        }

        const confirmation = await Swal.fire({
            title: 'Confirm Payment',
            text: `Save payment of ₹${amount}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Save',
            cancelButtonText: 'Cancel'
        });

        if (!confirmation.isConfirmed) return;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Saving...';

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error("JWT token not found");

            const response = await fetch(`${API_BASE_URL}/counterCustomerPayment`, {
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
                    title: result.message || 'Payment saved successfully',
                    timer: 1500,
                    showConfirmButton: false
                });
                form.reset();
                setDefaultPaymentDate();
                window.location.reload();
            } else if (response.status === 422) {
                let errors = Object.values(result.errors).flat().join("\n");
                Swal.fire({ icon: 'error', title: 'Validation Error', text: errors });
            } else {
                throw new Error(result.message || 'Something went wrong');
            }
        } catch (error) {
            Swal.fire({ icon: 'error', title: 'Error', text: error.message || 'Unexpected error occurred' });
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Save';
        }
    });
</script>

@endsection
