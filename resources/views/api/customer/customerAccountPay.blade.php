@extends('api.layout.app')
@section('content')


<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Customer Account </li>
                </ul>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Customer Account</h5>
            </div>
        </div>
        @include('api.layout.alerts')
    </div>
</div>
<div class="row">
    <div class="col-md-12 ">
        <div class="card first-card">
            <div class="card second-card">
                <div class="card-body">
                    <div class="row  g-3 card-view ">
                        <div class=" col-sm-4 col-md-6 col-lg-3 ">
                            <strong>Event ID:</strong>
                            <span>{{ $customerAccountPay['event_id'] ?? '—'}}</span>
                        </div>
                        <div class=" col-sm-4 col-md-6 col-lg-3 ">
                            <strong>Event Name :</strong>
                            <span>{{ $customerAccountPay['eventName']['name'] ?? '—'}}</span>
                        </div>

                        <div class="col-sm-4 col-md-6 col-lg-3 ">
                            <strong>Customer ID :</strong>
                            <span>{{ $customerAccountPay['customer']['customer_id'] ?? '—'}}</span>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-3 ">
                            <strong>Customer Name :</strong>
                            <span>{{ $customerAccountPay['customer']['customer_name'] ?? '—'}}</span>

                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-3 ">
                            <strong>Bill Amount :</strong>
                            <span>{{ $customerAccountPay['bill_amount'] ?? '—'}}</span>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-3 ">
                            <strong>Amount :</strong>
                            <span id="advancedTaken">{{ $customerAccountPay['advanced_taken'] ?? '—'}}</span>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-3 ">
                            <strong>Discount :</strong>
                            <span>{{ $customerAccountPay['discount'] ?? '—'}}</span>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-3 ">
                            <strong>Balance :</strong>
                            <span id="balanceAmount">{{ $customerAccountPay['balance_amount'] ?? '—'}}</span>
                        </div>
                    </div>
                    <div class="row table-responsive mt-3">
                        <table class="table table-bordered table-hover responsive">
                            <thead class="thead-red">
                                <tr>
                                    <th scope="col">Type</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Balance</th>
                                    <th scope="col">Payment Mode</th>
                                    <th scope="col">Payment Date</th>
                                    <th scope="col">Remarks</th>
                                </tr>
                            </thead>
                            <tbody id="customerAccountTableBody">
                                <!-- Customer Account will be loaded dynamically here -->
                            </tbody>

                        </table>
                    </div>
                    <div style="border-top: 1px solid lightgray; margin-bottom: 15px;"></div>
                    <form id="customerAccountForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="company_id" value="{{ $customerAccountPay['customer']['company_id'] ?? '—'}}">
                        <input type="hidden" name="event_id" id="eventId" value="{{ $customerAccountPay['id'] ?? '—'}}">
                        <input type="hidden" name="customer_id" value="{{ $customerAccountPay['customer_id'] ?? '—'}}">
                        <div class="row">
                            <!-- Type -->
                            <div class="col-md-4">
                                <div class="row align-items-center mb-3">
                                    <label for="enquiryType" class="col-sm-6 col-form-label fontweight">Type*</label>
                                    <div class="col-sm-6">
                                        <select class="form-control input-design" name="type" id="enquiryType" onchange="handleTypeChange()" required>
                                            <option value="">Select</option>
                                            <option value="Event">Event</option>
                                            <option value="Ceremony">Ceremony</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Ceremony -->
                            <div class="col-md-4" id="ceremonyField" style="display: none;">
                                <div class="row align-items-center mb-3">
                                    <label for="ceremonyType" class="col-sm-6 col-form-label fontweight">Ceremony*</label>
                                    <div class="col-sm-6">
                                        <select class="form-control input-design" name="ceremony_name" id="ceremonyType">
                                            <option value="">Select</option>
                                            @foreach($ceremonyDetails as $ceremony)
                                            <option value="{{ $ceremony['id'] }}">{{ $ceremony['ceremony_type_name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Amount (Decimal Only) -->
                            <div class="col-md-4">
                                <div class="row align-items-center mb-3">
                                    <label class="col-sm-6 col-form-label fontweight">Amount</label>
                                    <div class="col-sm-6">
                                        <input type="number" step="0.01" name="amount" class="form-control input-design validate-numeric" id="amountDecimal" placeholder="Amount">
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
                                        <textarea rows="1" name="remarks" class="form-control input-design" id="remark" placeholder="Remark"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex align-items-center justify-content-center p-3 gap-2">
                            <button type="submit" class="btn btn-primary btn-sm btn-style">Save</button>
                            <button type="button" class="btn btn-outline-dark btn-sm me-2" style="border-radius: 10px;">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>

<script>
    function handleTypeChange() {
        const type = document.getElementById("enquiryType").value;
        const ceremonyField = document.getElementById("ceremonyField");
        const ceremonySelect = document.getElementById("ceremonyType");



        if (type === "Ceremony") {
            ceremonyField.style.display = "block";
            ceremonySelect.setAttribute("required", "required");
        } else {
            ceremonyField.style.display = "none";
            ceremonySelect.removeAttribute("required");
            ceremonySelect.value = "";
        }
    }

    // Function to set default payment date
    function setDefaultPaymentDate() {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('payment_date').value = today;
    }


    document.addEventListener('DOMContentLoaded', function() {
        setDefaultPaymentDate()
        loadCustomerAccountData();

        const today = new Date().toISOString().split('T')[0];
        document.getElementById('payment_date').value = today;

        const billAmount = parseFloat(`{{ $customerAccountPay['balance_amount'] }}`);
        const amountInput = document.getElementById('amountDecimal');
        const balanceInput = document.getElementById('balance');

        // Set balance to full bill amount by default
        balanceInput.value = billAmount.toFixed(2);

        amountInput.addEventListener('input', function() {
            const enteredAmount = parseFloat(this.value) || 0;
            if (isNaN(enteredAmount) || enteredAmount > billAmount) {
                // SweetAlert instead of alert
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Amount',
                    text: 'Entered amount cannot be greater than Bill Amount!',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                this.value = '';
                balanceInput.value = billAmount.toFixed(2);
            }
            const remainingBalance = billAmount - enteredAmount;
            balanceInput.value = remainingBalance.toFixed(2);

        });


    });
</script>


<script>
    document.getElementById('customerAccountForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;


        const form = e.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');


        const type = formData.get('type');
        if (!type) {
            await Swal.fire({
                icon: 'warning',
                title: 'Missing Type',
                text: 'Please select a valid Type (Event or Ceremony).',
                confirmButtonText: 'OK'
            });
            return;
        }


        // Debug log form data
        const formValues = {};
        formData.forEach((value, key) => {
            formValues[key] = value;
        });

        const amount = parseFloat(formData.get('amount'));

        if (!amount || amount <= 0) {
            await Swal.fire({
                icon: 'warning',
                title: 'Invalid Amount',
                text: 'Please enter a valid invoice amount greater than 0.',
                confirmButtonText: 'OK'
            });
            return;
        }



        // Confirmation dialog
        const confirmation = await Swal.fire({
            title: 'Confirm Customer Account',
            text: `Create Customer Account for ₹${amount}?`,
            icon: 'question',
            showCancelButton: true
        });

        if (!confirmation.isConfirmed) return;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Creating...';



        try {
            const jwtToken = await fetchJwtToken();

            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }

            const response = await fetch(`${API_BASE_URL}/customer-account`, {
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
                // await Swal.fire({
                //     icon: 'success',
                //     title: result.message,
                //     showConfirmButton: false,
                //     timer: 1500
                // });

                form.reset();
                setDefaultPaymentDate();

                if (result.data) {
                    appendCustomerAccountRow(result.data);
                }

                loadCustomerAccountData();

                // await loadCustomerAccountData(); 

            } else if (response.status === 422) {
                showValidationErrors(result.errors);
            } else {
                throw new Error(result.message || 'Something went wrong');
            }
        } catch (error) {
            console.error('Submission error:', error);
            showAlert('error', error.message || 'An unexpected error occurred');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Save';
        }

    });


    function appendCustomerAccountRow(account) {
        if (parseFloat(account.amount ?? 0) > 0) {
            const tbody = document.getElementById('customerAccountTableBody');
            const row = `
            <tr>
                <td>${account.type ?? '—'}</td>
                <td>${account.amount ?? '—'}</td>
                <td>${account.balance ?? '—'}</td>
                <td>${account.payment_type ?? '—'}</td>
                <td>${account.payment_date ?? '—'}</td>
                <td>${account.remarks ?? '—'}</td>
            </tr>`;
            tbody.insertAdjacentHTML('afterbegin', row);
        }
    }




    async function loadCustomerAccountData() {
        const tbody = document.getElementById('customerAccountTableBody');
        const advancedTakenSpan = document.getElementById('advancedTaken');
        const balanceAmountSpan = document.getElementById('balanceAmount');

        tbody.innerHTML = `
        <tr>
            <td colspan="6" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </td>
        </tr>`;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('No JWT token available');

            const companyId = document.querySelector('input[name="company_id"]').value;
            const eventId = document.getElementById('eventId')?.value;
            const Id = "{{ $customerAccountPay['id'] }}";


            if (!eventId) throw new Error("Event ID is missing");
            const [paymentDetailsResponse, summaryResponse] = await Promise.all([
                fetch(`${API_BASE_URL}/event-payment-details/${Id}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""

                    }
                }),
                fetch(`${API_BASE_URL}/bookingReceiptData/get-event-details/${eventId}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""

                    }
                })
            ]);

            const paymentDetails = await paymentDetailsResponse.json();
            const summaryData = await summaryResponse.json();

            if (!paymentDetailsResponse.ok) throw new Error(paymentDetails.message || 'Failed to load payment details');
            if (!summaryResponse.ok) throw new Error(summaryData.message || 'Failed to load summary data');

            renderCustomerAccountData(paymentDetails);

            if (summaryData) {
                advancedTakenSpan.textContent = summaryData.advanced_taken || '0';
                balanceAmountSpan.textContent = summaryData.balance_amount || '0';
                document.getElementById('balance').value = summaryData.balance_amount || '0';
            }

        } catch (error) {
            console.error('Load error:', error);
            tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-danger">
                    ${error.message}
                </td>
            </tr>`;
        }
    }


    function renderCustomerAccountData(data) {
        const tbody = document.getElementById('customerAccountTableBody');
        tbody.innerHTML = '';

        const filteredData = data.filter(acc => parseFloat(acc.amount ?? 0) > 0);

        if (filteredData.length === 0) {
            tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center">
                    No Customer Account found
                </td>
            </tr>`;
            return;
        }
        filteredData.forEach((customerAccount) => {
            const row = `
                <tr>
                    <td>${customerAccount.type ?? '—'}</td>
                    <td>${customerAccount.amount ?? '—'}</td>                  
                    <td>${customerAccount.balance ?? '—'}</td>                  
                    <td>${customerAccount.payment_type ?? '—'}</td>                  
                    <td>${customerAccount.payment_date ?? '—'}</td>                  
                    <td>${customerAccount.remarks ?? '—'}</td>                  
                </tr>`;

            tbody.insertAdjacentHTML('beforeend', row);


        });
    }


    function showAlert(type, message) {
        return Swal.fire({
            position: 'top-end',
            icon: type,
            title: message,
            showConfirmButton: false,
            timer: 3000,
            toast: true
        });
    };
</script>

@endsection

<!-- Footer End -->