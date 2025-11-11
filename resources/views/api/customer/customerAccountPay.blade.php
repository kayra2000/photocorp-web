@extends('api.layout.app')
@section('content')
<style>
    /* Print-specific Styles */
    @media print {
        body * {
            visibility: hidden;
            margin: 0;
            padding: 0;
        }

        #printableContent,
        #printableContent * {
            visibility: visible;
        }

        #printableContent {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            background: white;
            padding: 40px 50px !important;
            /* Increased margins */
            margin: 0;
            font-family: 'Arial', sans-serif;
            font-size: 14px;
            line-height: 1.4;
        }

        .print-header,
        .print-footer {
            display: block !important;
        }

        .print-header {
            margin-bottom: 40px !important;
        }

        .print-footer {
            margin-top: 40px !important;
        }

        .customer-summary {
            margin: 30px 0 !important;
            padding: 20px !important;
            background: #f8f9fa !important;
            border-radius: 8px !important;
        }

        .printable-cards .info-card {
            background: #f8f9fa !important;
            border: 1px solid #dee2e6 !important;
            break-inside: avoid;
            margin-bottom: 15px !important;
            padding: 15px !important;
        }

        .btn-print {
            display: none !important;
        }

        .table-responsive {
            overflow: visible !important;
            margin: 30px 0 !important;
        }

        .printable-table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        .printable-table th,
        .printable-table td {
            padding: 12px 8px !important;
            border: 1px solid #dee2e6 !important;
            font-size: 12px !important;
            line-height: 1.3 !important;
        }

        .printable-table th {
            background: #f8f9fa !important;
            font-weight: bold !important;
            text-align: left !important;
        }

        /* Remark column specific styling */
        .printable-table td:nth-child(6) {
            max-width: 150px !important;
            min-width: 100px !important;
            word-wrap: break-word !important;
            white-space: normal !important;
        }

        /* Force table to use full width */
        .printable-table {
            table-layout: fixed !important;
            width: 100% !important;
        }

        /* Column widths for better remark handling */
        .printable-table th:nth-child(1),
        .printable-table td:nth-child(1) {
            width: 12% !important;
            /* TYPE */
        }

        .printable-table th:nth-child(2),
        .printable-table td:nth-child(2) {
            width: 12% !important;
            /* AMOUNT */
        }

        .printable-table th:nth-child(3),
        .printable-table td:nth-child(3) {
            width: 12% !important;
            /* BALANCE */
        }

        .printable-table th:nth-child(4),
        .printable-table td:nth-child(4) {
            width: 15% !important;
            /* PAYMENT MODE */
        }

        .printable-table th:nth-child(5),
        .printable-table td:nth-child(5) {
            width: 15% !important;
            /* PAYMENT DATE */
        }

        .printable-table th:nth-child(6),
        .printable-table td:nth-child(6) {
            width: 34% !important;
            /* REMARKS - More space */
        }
    }

    /* Additional screen styles for remark handling */
    .printable-table td.remarks-cell {
        max-width: 200px;
        word-wrap: break-word;
        white-space: normal;
        line-height: 1.3;
    }

    /* Customer summary layout */
    .customer-summary {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
    }

    .summary-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 15px;
    }

    .summary-item {
        flex: 1;
        min-width: 200px;
    }

    .summary-item strong {
        display: block;
        color: #495057;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    .summary-item .value {
        color: #212529;
        font-size: 1.1rem;
        font-weight: 600;
    }

    /* Page breaks for better printing */
    @media print {
        .customer-summary {
            page-break-inside: avoid;
        }

        .printable-table {
            page-break-inside: avoid;
        }

        .summary-row {
            display: flex !important;
            justify-content: space-between !important;
        }

        /* Ensure proper spacing in print */
        h4,
        h5,
        h6 {
            margin-top: 20px !important;
            margin-bottom: 15px !important;
        }
    }


    .actionMenu {
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        min-width: 120px;
    }

    .actionMenu ul {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .actionMenu li {
        border-bottom: 1px solid #f0f0f0;
    }

    .actionMenu li:last-child {
        border-bottom: none;
    }

    .actionMenu a {
        display: block;
        padding: 8px 12px;
        text-decoration: none;
        color: #333;
        font-size: 14px;
    }

    .actionMenu a:hover {
        background-color: #f8f9fa;
    }
</style>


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
            <div class="col-md-8 text-end">
                  <!-- Email Button -->
                <button type="button" class="btn btn-success btn-sm" onclick="sendPaymentReminderEmail()">
                    <i class="fas fa-envelope"></i> Email
                </button>

                <!-- WhatsApp Button -->
                <button type="button" class="btn btn-success btn-sm" onclick="sendPaymentReminderWhatsApp()">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </button>
                <!-- Print Button -->
                <button type="button" class="btn btn-primary btn-sm" onclick="printContent()">
                    <i class="fas fa-print"></i> Print
                </button>

              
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
                    <div id="printableContent" class="printable-section">
                        <!-- Print Header -->
                        <div class="print-header d-none d-print-block">
                            <div class="row">
                                <div class="col-6">
                                    <h4 class="text-primary mb-0">Customer Account Report</h4>
                                </div>

                            </div>
                            <hr class="my-3">
                        </div>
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
                                        <th scope="col">Action</th>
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
        const id = document.getElementById('customerAccountId')?.value || null; // For edit mode
        const amount = parseFloat(formData.get('amount'));

        // Validation
        if (!formData.get('type')) {
            return Swal.fire({
                icon: 'warning',
                title: 'Missing Type',
                text: 'Please select a valid Type (Event or Ceremony).',
            });
        }


        if (!amount || amount <= 0) {
            await Swal.fire({
                icon: 'warning',
                title: 'Invalid Amount',
                text: 'Please enter a valid invoice amount greater than 0.',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Confirmation
        const confirmation = await Swal.fire({
            title: id ? 'Confirm Update' : 'Confirm Creation',
            text: id ? `Update Customer Account for ₹${amount}?` : `Create Customer Account for ₹${amount}?`,
            icon: 'question',
            showCancelButton: true,
        });

        if (!confirmation.isConfirmed) return;

        submitBtn.disabled = true;
        submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm"></span> ${id ? 'Updating...' : 'Saving...'}`;

        try {
            // Define API URL and Method
            const url = id ?
                `${API_BASE_URL}/customer-account/${id}` :
                `${API_BASE_URL}/customer-account`;

            const method = id ? 'POST' : 'POST';
            if (id) formData.append('_method', 'PUT');

            const response = await fetch(url, {
                method,
                headers: {
                    'Authorization': `Bearer ${jwtToken}`,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: formData
            });

            const result = await response.json();

            if (response.ok) {
                Swal.fire({
                    icon: 'success',
                    title: result.message || (id ? 'Updated successfully!' : 'Created successfully!'),
                    timer: 1500,
                    showConfirmButton: false
                });

                form.reset();
                setDefaultPaymentDate();
                await loadCustomerAccountData();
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
                <td class="remarks-cell" style="word-wrap: break-word; white-space: normal; max-width: 200px;">${account.remarks}</td>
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
                <td colspan="7" class="text-center">
                    No Customer Account found
                </td>
            </tr>`;
            return;
        }
        filteredData.forEach((customerAccount) => {
            const row = `
                <tr>
                 <td>                    
                                    <a href="#" class="" onclick="editCustomerAccount(${customerAccount.id})">
                                        <i class="fa fa-edit me-1 text-warning"></i> 
                                    </a>
                  
                    </td>
                    <td>${customerAccount.type ?? '—'}</td>
                    <td>${customerAccount.amount ?? '—'}</td>                  
                    <td>${customerAccount.balance ?? '—'}</td>                  
                    <td>${customerAccount.payment_type ?? '—'}</td>                  
                    <td>${customerAccount.payment_date ?? '—'}</td>                  
                    <td class="remarks-cell" style="word-wrap: break-word; white-space: normal; max-width: 200px;">${customerAccount.remarks}</td>               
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

<script>
    function printContent() {
        var printContent = document.getElementById('printableContent').innerHTML;
        var originalContent = document.body.innerHTML;

        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
        location.reload();
    }
</script>


<script>
    async function editCustomerAccount(id) {
        console.log("✏️ Edit clicked for ID:", id);

        const confirm = await Swal.fire({
            title: 'Edit Customer Account',
            text: "Are you sure you want to edit this record?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: "Yes, Edit",
            cancelButtonText: 'Cancel'
        });

        if (!confirm.isConfirmed) return;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('JWT token not found');

            const response = await fetch(`${API_BASE_URL}/customer-account/${id}`, {
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Failed to fetch customer account data');
            }

            if (!result.success) {
                throw new Error(result.message || 'Failed to load record');
            }

            const data = result.data;
            console.log("🎯 Data to populate form:", data);

            // Populate form fields - ONLY fields that exist in your form
            document.getElementById('enquiryType').value = data.type || '';

            // Handle ceremony field visibility and value
            if (data.type === 'Ceremony') {
                document.getElementById('ceremonyField').style.display = 'block';
                document.getElementById('ceremonyType').value = data.ceremony_name || '';
            } else {
                document.getElementById('ceremonyField').style.display = 'none';
                document.getElementById('ceremonyType').value = '';
            }

            document.getElementById('amountDecimal').value = data.amount || '';
            document.getElementById('balance').value = data.balance || '';
            document.getElementById('paymentMode').value = data.payment_type || '';
            document.getElementById('payment_date').value = data.payment_date || '';
            document.getElementById('remark').value = data.remarks || '';

            // Add hidden input for edit mode
            let hiddenId = document.getElementById('customerAccountId');
            if (!hiddenId) {
                hiddenId = document.createElement('input');
                hiddenId.type = 'hidden';
                hiddenId.id = 'customerAccountId';
                hiddenId.name = 'id';
                document.getElementById('customerAccountForm').appendChild(hiddenId);
            }
            hiddenId.value = id;

            // Scroll to form
            document.getElementById('customerAccountForm').scrollIntoView({
                behavior: 'smooth'
            });



        } catch (error) {
            console.error('❌ Error fetching edit data:', error);
            await Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'Failed to load record for editing'
            });
        }
    }
</script>


<script>
    /**
     * Send Payment Reminder via Email
     */
    function sendPaymentReminderEmail() {
        // Get dynamic data from the page
        const customerName = "{{ $customerAccountPay['customer']['customer_name'] ?? '' }}";
        const customerEmail = "{{ $customerAccountPay['customer']['customer_email'] ?? '' }}";
        const eventName = "{{ $customerAccountPay['eventName']['name'] ?? '' }}";
        const billAmount = "{{ $customerAccountPay['bill_amount'] ?? '0' }}";
        const studioName = "{{ $customerAccountPay['company']['company_name'] ?? '' }}";
        const advancedTaken = document.getElementById('advancedTaken')?.textContent || "{{ $customerAccountPay['advanced_taken'] ?? '0' }}";
        const balanceAmount = document.getElementById('balanceAmount')?.textContent || "{{ $customerAccountPay['balance_amount'] ?? '0' }}";
     
        

        // Construct email subject
        const subject = encodeURIComponent(`Payment Reminder - ${eventName}`);

        // Construct email body with the template
        const body = encodeURIComponent(`🌟 Warm Greetings from ${studioName} — Your Memory Partner! 🌟

Dear ${customerName},

We hope you loved the experience and the memories we've created for you.
This is a gentle reminder that your payment for the ${eventName} is still pending.

💰 Payment Summary:

Event Name: ${eventName}
Total Charges: ₹${billAmount}
Advance Paid: ₹${advancedTaken}
Balance Due: ₹${balanceAmount}

Kindly take a moment to complete the balance payment at your earliest convenience so we can close your project smoothly and keep everything on record.

We truly value your trust and look forward to serving you again with even more creativity and excellence!


For any assistance, feel free to contact us — we're always happy to help.

Warm regards,
Team ${studioName}
`);

        // Validate customer email
        if (!customerEmail) {
            Swal.fire({
                icon: 'warning',
                title: 'Email Not Available',
                text: 'Customer email address is not available. Please add it first.',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Check if balance is zero
        if (parseFloat(balanceAmount) <= 0) {
            Swal.fire({
                icon: 'info',
                title: 'No Pending Balance',
                text: 'There is no pending balance for this customer.',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Open Gmail with pre-filled content
        const gmailUrl = `https://mail.google.com/mail/?view=cm&to=${customerEmail}&su=${subject}&body=${body}`;
        window.open(gmailUrl, '_blank');
    }

    /**
     * Send Payment Reminder via WhatsApp
     */
    function sendPaymentReminderWhatsApp() {
        // Get dynamic data from the page
        const customerName = "{{ $customerAccountPay['customer']['customer_name'] ?? '' }}";
        const customerPhone = "{{ $customerAccountPay['customer']['mobile_no'] ?? '' }}";
        const eventName = "{{ $customerAccountPay['eventName']['name'] ?? '' }}";
        const billAmount = "{{ $customerAccountPay['bill_amount'] ?? '0' }}";
         const studioName = "{{ $customerAccountPay['company']['company_name'] ?? '' }}";
        const advancedTaken = document.getElementById('advancedTaken')?.textContent || "{{ $customerAccountPay['advanced_taken'] ?? '0' }}";
        const balanceAmount = document.getElementById('balanceAmount')?.textContent || "{{ $customerAccountPay['balance_amount'] ?? '0' }}";
     
        // Bank/UPI details
        const paymentDetails = `
*Bank Name:* [Your Bank Name]
*Account Number:* [Your Account Number]
*IFSC Code:* [Your IFSC Code]
*UPI ID:* [Your UPI ID]
    `.trim();

        // Construct WhatsApp message with emojis and formatting
        const message = encodeURIComponent(`🌟 *Warm Greetings from ${studioName} — Your Memory Partner!* 🌟

Dear ${customerName},

We hope you loved the experience and the memories we've created for you.
This is a gentle reminder that your payment for the *${eventName}* is still pending.

💰 *Payment Summary:*

*Event Name:* ${eventName}
*Total Charges:* ₹${billAmount}
*Advance Paid:* ₹${advancedTaken}
*Balance Due:* ₹${balanceAmount}

Kindly take a moment to complete the balance payment at your earliest convenience so we can close your project smoothly and keep everything on record.

We truly value your trust and look forward to serving you again with even more creativity and excellence!


For any assistance, feel free to contact us — we're always happy to help.

Warm regards,
*Team ${studioName}*
`);

        // Check if balance is zero
        if (parseFloat(balanceAmount) <= 0) {
            Swal.fire({
                icon: 'info',
                title: 'No Pending Balance',
                text: 'There is no pending balance for this customer.',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Open WhatsApp
        if (customerPhone) {
            // Remove any non-numeric characters and ensure proper format
            const cleanPhone = customerPhone.replace(/[^0-9]/g, '');
            
            window.open(`https://wa.me/${cleanPhone}?text=${message}`, '_blank');
        } else {
            // Fallback: open WhatsApp without specific number
            Swal.fire({
                icon: 'warning',
                title: 'Phone Number Not Available',
                text: 'Customer phone number is not available. You can still send the message by selecting the contact manually.',
                confirmButtonText: 'Continue',
                showCancelButton: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(`https://wa.me/?text=${message}`, '_blank');
                }
            });
        }
    }
</script>

@endsection

<!-- Footer End -->