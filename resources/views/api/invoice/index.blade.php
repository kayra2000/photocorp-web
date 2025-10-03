<!-- header Start -->
@extends('api.layout.app')
@section('content')

<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    
                    <li class="breadcrumb-item" aria-current="page">Invoice </li>
                    <li class="breadcrumb-item" aria-current="page">Create Invoice </li>
                </ul>
                <div id="alertBox" class=""></div>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Event Invoice</h5>
            </div>
        </div>
        @include('api.layout.alerts')
    </div>
</div>
<div class="row">
    <div class="col-md-12 ">
        <div class="card first-card">

            <div class="card-body p-0">
                <div class="row rounded py-2" style="background-color:#dae7f5">
                    <div class="col-md-12 ">
                        <div class="row mb-1 py-2">
                            <div class="d-flex col-sm-4 col-md-6 col-lg-3 ">
                                <strong>Customer ID :</strong>
                                <span>{{ $invoices['customer']['customer_id'] ?? ' ' }}</span>

                            </div>

                            <div class="d-flex col-sm-4 col-md-6 col-lg-3 ">
                                <strong>Customer Name :</strong>
                                <span>{{ $invoices['customer']['customer_name'] ?? ' ' }}</span>
                            </div>

                            <div class="d-flex  col-sm-4 col-md-6 col-lg-3 ">
                                <strong>Event ID :</strong>
                                <span>{{ $invoices['event_id']}}</span>
                            </div>

                            <div class="d-flex  col-md-6 col-lg-3 ">
                                <strong>Event Name :</strong>
                                <span>{{ $invoices['eventName']['name'] ?? '' }}</span>

                            </div>

                        </div>
                        <div class="row mb-1 py-2">
                            <div class="d-flex col-sm-4 col-md-6 col-lg-3">
                                <strong>Total Booked Amt :</strong>
                                <!--<span id="totalBookedAmount">{{ $invoices['bill_amount'] ?? ' ' }}</span>-->
                                  <span id="totalBookedAmount">{{ ($invoices['bill_amount'] ?? 0) - ($invoices['discount'] ?? 0) }}</span>
                            </div>

                            <div class="d-flex col-sm-4 col-md-6 col-lg-3">
                                <strong>Create Invoice Value :</strong>
                                <span id="createdInvoiceValue">0.00</span>
                            </div>

                            <div class="d-flex  col-sm-4 col-md-6 col-lg-3">
                                <strong>Balance Invoice Amt :</strong>
                                <span id="balanceInvoiceAmount">0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="border rounded mb-2">
                        <!-- services -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card table-responsive">
                                    <table class="table table-striped table-hover responsive">
                                        <thead>
                                            <tr>
                                                <th scope="col">Action</th>
                                                <th scope="col">Sr. No.</th>
                                                <th scope="col">Invoice No.</th>
                                                <th scope="col">Invoice Type</th>
                                                <th scope="col">Address</th>
                                                <th scope="col">Invoice Amount</th>
                                                <th scope="col">Invoice Total</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Remarks</th>

                                            </tr>
                                        </thead>
                                        <tbody id="invoiceTableBody" style="font-size:15px;">
                                            <!-- Invoices will be loaded dynamically here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <form id="invoiceForm" enctype="multipart/form-data" class="p-2 ms-3">
                                @csrf
                                <input type="hidden" name="company_id" value="{{ $invoices['company_id'] ?? '' }}">
                                <input type="hidden" name="customer_id" value="{{ $invoices['customer']['id'] ?? '' }}">
                                <input type="hidden" name="event_id" value="{{ $invoices['id'] }}">
                                <div class="row rounded  align-items-center">

                                </div>


                                <!-- want div to open that have company billing address with or without gst in box to click that and then creat -->
                                <div class="row mb-2">
                                    <!-- Invoice Type Label -->
                                    <div class="col-lg-2">
                                        <h5 class="mb-0 fw-bold">Invoice Type:</h5>
                                    </div>

                                    <!-- Hidden Invoice Type Radios (keep logic working) -->
                                    <div class="d-none">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="invoice_type" id="withGST" value="With GST" checked>
                                            <label class="form-check-label fw-semibold" for="withGST">With GST</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="invoice_type" id="withoutGST" value="Without GST">
                                            <label class="form-check-label fw-semibold" for="withoutGST">Without GST</label>
                                        </div>
                                    </div>


                                    <div class="col-lg-10 d-flex flex-wrap gap-3">
                                        @foreach($invoices['company']['getCompanyBusinessAddress'] ?? [] as $index => $address)
                                        @php
                                        $fullAddress = "{$address['business_address']}, {$address['business_city']}, {$address['business_state']} - {$address['business_pincode']}";
                                        $gstInfo = $address['gst_no'] ? "GST - {$address['gst_no']}" : "Without GST";
                                        $tooltipHtml = $fullAddress . "<br>" . $gstInfo;
                                        @endphp

                                        <div class="form-check position-relative"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-html="true"
                                            title="{!! $tooltipHtml !!}">

                                            <input class="form-check-input address-radio" type="radio" name="customer_billing_address_id"
                                                id="addressRadio{{ $index }}" value="{{ $address['id'] }}"
                                                data-gst="{{ $address['gst_no'] ? '1' : '0' }}" {{ $index === 0 ? 'checked' : '' }}>


                                            <label class="form-check-label fw-semibold" for="addressRadio{{ $index }}">
                                                {{ $address['address_title'] }}
                                                <!-- Address {{ $index + 1 }} -->
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>


                                </div>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                                        tooltipTriggerList.map(function(tooltipTriggerEl) {
                                            return new bootstrap.Tooltip(tooltipTriggerEl);
                                        });

                                        const addressRadios = document.querySelectorAll('.address-radio');

                                        function updateInvoiceTypeBasedOnGST(gstPresent) {
                                            const withGST = document.getElementById("withGST");
                                            const withoutGST = document.getElementById("withoutGST");

                                            if (gstPresent) {
                                                withGST.checked = true;
                                            } else {
                                                withoutGST.checked = true;
                                            }

                                            // Trigger the logic that depends on invoice_type change
                                            fetchNextInvoiceNo();
                                        }

                                        addressRadios.forEach(radio => {
                                            radio.addEventListener("change", function() {
                                                const gstFlag = this.getAttribute("data-gst") === "1";
                                                updateInvoiceTypeBasedOnGST(gstFlag);
                                            });
                                        });

                                        // Run once on page load (for default selected address)
                                        const firstSelected = document.querySelector('.address-radio:checked');
                                        if (firstSelected) {
                                            const gstFlag = firstSelected.getAttribute("data-gst") === "1";
                                            updateInvoiceTypeBasedOnGST(gstFlag);
                                        }
                                    });
                                </script>




                                <div class="row mt-2">
                                    <div class="col-12">
                                        <div class="card table-responsive">
                                            <table class="table table-striped table-hover responsive">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">Invoice No.</th>
                                                        <th scope="col">Invoice Amount</th>
                                                        <th scope="col">Date</th>
                                                        <th scope="col">Remarks</th>
                                                        <th scope="col"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <!-- <input type="text" name="invoice_no" class="form-control input-design" placeholder="Enter Invoice no."> -->
                                                            <input type="text" name="invoice_no" id="invoice_no"
                                                                class="form-control input-design"
                                                                placeholder="Auto Generated Invoice No" readonly>

                                                        </td>
                                                        <td>
                                                            <input type="text" name="amount"
                                                                class="form-control input-design" id=""
                                                                placeholder="Enter Invoice Amt.">
                                                        </td>
                                                        <td>
                                                            <input type="date" name="date"
                                                                class="form-control input-design" id="invoiceDate">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="remarks"
                                                                class="form-control input-design" id="">
                                                        </td>
                                                        <td><button type="submit"
                                                                class="btn btn-primary btn-sm btn-style">Create
                                                                Invoice</button></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Set default date to today
        const today = new Date().toISOString().split('T')[0];
        const dateInput = document.getElementById('invoiceDate');
        if (dateInput) {
            dateInput.value = today;
        }
    });



    // Initialize page when DOM is loaded
    document.addEventListener('DOMContentLoaded', async () => {
        await loadInvoices(); // Load existing invoices
        await fetchNextInvoiceNo(); // Generate initial invoice number
    });

    // Handle invoice type changes
    document.querySelectorAll('input[name="invoice_type"]').forEach(radio => {
        radio.addEventListener('change', fetchNextInvoiceNo);
    });

    /**
     * Fetches the next available invoice number from API
     */
    async function fetchNextInvoiceNo() {

        const companyId = document.querySelector('input[name="company_id"]').value;
        const invoiceType = document.querySelector('input[name="invoice_type"]:checked')?.value;

        if (!companyId || !invoiceType) {
            return;
        }

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('No JWT token available');

            const response = await fetch(

                `${API_BASE_URL}/invoicesData/next?company_id=${companyId}&invoice_type=${encodeURIComponent(invoiceType)}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    },
                    cache: 'no-store'
                }
            );

            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

            const data = await response.json();
            if (!data.next_invoice_no) throw new Error('Invalid response format');

            document.getElementById('invoice_no').value = data.next_invoice_no;
        } catch (err) {

            showAlert('error', 'Failed to generate invoice number. Please try again.');
            document.getElementById('invoice_no').value = 'ERROR - Try Again';
        }
    }

    /**
     * Handles invoice form submission
     */
    document.getElementById('invoiceForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();

        // 1. Add confirmation dialog


        const form = e.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');

        // 2. Validate amount doesn't exceed balance
        const amount = parseFloat(formData.get('amount'));
        const balance = parseFloat(document.getElementById('balanceInvoiceAmount').textContent);
        if (!amount || amount <= 0) {
            await Swal.fire({
                icon: 'warning',
                title: 'Invalid Amount',
                text: 'Please enter a valid invoice amount greater than 0.',
                confirmButtonText: 'OK'
            });
            return;
        }
        if (amount > balance) {
            await Swal.fire({
                icon: 'error',
                title: 'Invalid Amount',
                text: 'Invoice amount cannot be greater than the remaining balance.',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Confirmation dialog
        const confirmation = await Swal.fire({
            title: 'Confirm Invoice',
            html: `Create invoice of Amount: <span style="color:blue;">₹${amount}</span>  ?`,
            icon: 'question',
            showCancelButton: true
        });

        if (!confirmation.isConfirmed) return;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Creating...';
        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('No JWT token available');

            // Validate invoice number exists
            if (!formData.get('invoice_no')) {
                throw new Error('Invoice number is required');
            }

            const response = await fetch(`${API_BASE_URL}/invoices`, {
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
                const invoiceNumber = result.invoice?.invoice_no || 'N/A';


                await Swal.fire({
                    icon: 'success',
                    html: `Your invoice has been successfully created.<br><strong>Invoice No:</strong> <span style="color:blue;">${invoiceNumber}</span>`,
                    showConfirmButton: false,
                    timer: 1500
                });

                form.reset(); // Optional: Reset the form if needed
                await loadInvoices(); // ✅ Dynamically reload table and update summary
                await fetchNextInvoiceNo(); // ✅ Generate next invoice number

            } else if (response.status === 422) {
                showValidationErrors(result.errors);
            } else {
                throw new Error(result.message || 'Something went wrong');
            }
        } catch (error) {
            showAlert('error', error.message || 'An unexpected error occurred');
        } finally {
            // Only try to re-enable if we found the button initially
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Create Invoice';
            }
        }
    });

    /**
     * Loads invoices from API and renders them
     */
    async function loadInvoices() {
        const tbody = document.getElementById('invoiceTableBody');

        // Show loading state
        tbody.innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </td>
                    </tr>`;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('No JWT token available');

            const eventId = document.querySelector('input[name="event_id"]').value;
            const customerId = document.querySelector('input[name="customer_id"]').value;
            const companyId = document.querySelector('input[name="company_id"]').value;

            const response = await fetch(
                `${API_BASE_URL}/invoices?event_id=${eventId}&customer_id=${customerId}&company_id=${companyId}&t=${Date.now()}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    }
                }
            );

            if (!response.ok) throw new Error('Failed to load invoices');

            const data = await response.json();
            renderInvoices(data);
            updateInvoiceSummary(data);
        } catch (error) {
            tbody.innerHTML = `
                        <tr>
                            <td colspan="8" class="text-center text-danger">
                                ${error.message}
                            </td>
                        </tr>`;
        }
    }

    /**
     * Renders invoices to the table
     */
    function renderInvoices(data) {
        const tbody = document.getElementById('invoiceTableBody');
        tbody.innerHTML = '';

        if (data.length === 0) {
            tbody.innerHTML = `
                        <tr>
                            <td colspan="9" class="text-center">
                                No invoices found
                            </td>
                        </tr>`;
            return;
        }

        data.forEach((invoice, index) => {
            const row = `
                        <tr>
                            <td style="text-align: center;">
                          
                               <a href="#" class="view-option" data-id="${invoice.id}"><i class="fas fa-print text-primary"></i></a>
                            </td>
                            <td>${index + 1}</td>
                            <td>${invoice.invoice_no}</td>
                            <td>${invoice.invoice_type}</td>
                            <td>${invoice.company_billing_address ? invoice.company_billing_address.business_address +','+ invoice.company_billing_address.business_city  +','+ invoice.company_billing_address.business_country : ''}</td>
                            <td>${invoice.amount}</td>
                            <td>${invoice.total_amount ?? invoice.amount}</td>
                            <td>${new Date(invoice.date).toLocaleDateString()}</td>
                            <td>${invoice.remarks ?? ''}</td>
                        </tr>`;
            tbody.insertAdjacentHTML('beforeend', row);
        });

        // Attach event handlers after rendering
        setTimeout(() => {
            document.querySelectorAll('.actionButton').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();

                    document.querySelectorAll('.actionMenu').forEach(menu => {
                        if (menu !== this.nextElementSibling) menu.style.display = 'none';
                    });

                    const menu = this.nextElementSibling;
                    if (menu) {
                        menu.style.display = (menu.style.display === 'none' || menu.style.display === '') ? 'block' : 'none';
                    }
                });
            });

            document.addEventListener('click', function() {
                document.querySelectorAll('.actionMenu').forEach(menu => {
                    menu.style.display = 'none';
                });
            });
        }, 0);
    }

    /**
     * Helper function to display validation errors
     */
    function showValidationErrors(errors) {
        let errorHtml = '<ul class="mb-0 ps-3 small">';
        for (let field in errors) {
            errors[field].forEach(msg => {
                errorHtml += `<li>${msg}</li>`;
            });
        }
        errorHtml += '</ul>';
        showAlert('warning', `<strong class="d-block">Validation errors:</strong>${errorHtml}`);
    }

    function updateInvoiceSummary(data) {
        const totalBooked = parseFloat(document.getElementById('totalBookedAmount')?.textContent) || 0;

        let totalCreated = 0;

        data.forEach(invoice => {
            totalCreated += parseFloat(invoice.amount || 0);
        });

        const balance = totalBooked - totalCreated;

        // Update DOM
        document.getElementById('createdInvoiceValue').textContent = totalCreated.toFixed(2);
        document.getElementById('balanceInvoiceAmount').textContent = balance.toFixed(2);

        // Highlight negative balance
        if (balance < 0) {
            document.getElementById('balanceInvoiceAmount').classList.add('text-danger');
        } else {
            document.getElementById('balanceInvoiceAmount').classList.remove('text-danger');
        }

        // ✅ Get correct scoped vars
        const eventId = document.querySelector('input[name="event_id"]').value;
        const customerId = document.querySelector('input[name="customer_id"]').value;
        const companyId = document.querySelector('input[name="company_id"]').value;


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
    }

    $(document).on('click', '.view-option', function(e) {
        e.preventDefault();
        let enquiryId = $(this).data('id');

        window.location.href = '/api/invoice_format/' + enquiryId;
    });
</script>




<!-- Footer Start -->
@endsection
<!-- Footer End -->