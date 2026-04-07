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

                    <li class="breadcrumb-item" aria-current="page">Account Statement</li>
                </ul>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Account Statement</h5>
            </div>
            <!-- <div class="col-md-8 text-end">
               
                <button type="button" class="btn btn-primary btn-sm" onclick="printContent()">
                    <i class="fas fa-print"></i> Print
                </button>
            </div> -->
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
                                        <!-- Action column removed for customer -->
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
                </div>
            </div>
        </div>
    </div>
</div>



<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");

    document.addEventListener('DOMContentLoaded', function() {
        loadCustomerAccountData();
    });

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

            const actualEventId = "{{ $customerAccountPay['event_id'] }}";
            const Id = "{{ $customerAccountPay['id'] }}";

            const [paymentDetailsResponse, summaryResponse] = await Promise.all([
                fetch(`${API_BASE_URL}/event-payment-details/${Id}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    }
                }),
                fetch(`${API_BASE_URL}/bookingReceiptData/get-event-details/${actualEventId}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    }
                })
            ]);

            const paymentDetails = await paymentDetailsResponse.json();
            const summaryData = await summaryResponse.json();

            if (!paymentDetailsResponse.ok) throw new Error(paymentDetails.message || 'Failed to load details');
            
            renderCustomerAccountData(paymentDetails);

            if (summaryData && summaryResponse.ok) {
                advancedTakenSpan.textContent = summaryData.advanced_taken || '0';
                balanceAmountSpan.textContent = summaryData.balance_amount || '0';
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
            tbody.innerHTML = `<tr><td colspan="6" class="text-center">—</td></tr>`;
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
                    <td class="remarks-cell" style="word-wrap: break-word; white-space: normal; max-width: 200px;">${customerAccount.remarks ?? '—'}</td>               
                </tr>`;
            tbody.insertAdjacentHTML('beforeend', row);
        });
    }

    function printContent() {
        var printContent = document.getElementById('printableContent').innerHTML;
        var originalContent = document.body.innerHTML;
        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
        location.reload();
    }
</script>

@endsection
