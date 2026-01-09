<!-- header Start -->
@php
$eventData = $bookingReport;
//album_name info
$album_name = $eventData['album_name'];

// Customer Info
$customer = $eventData['customer'];
$customerName = $customer['customer_name'] ?? '';
$customerPhone = $customer['mobile_no'] ?? '';
$customerAddress = $customer['address'] ?? '';
$customerCity = $customer['city'] ?? '';
$customerState = $customer['state'] ?? '';
$customerPincode = $customer['pincode'] ?? '';
$customerEmail = $customer['customer_email'] ?? '';

// Event Info
$tudioname = $eventData['company']['company_name'] ?? '';
$eventId = $eventData['id'];
$eventName = $eventData['event_name']['name'] ?? '';
$eventCharge = $eventData['event_name']['charges'] ?? 0;
$eventStatus = $eventData['event_status'] ?? '';
$eventCreatedAt = \Carbon\Carbon::parse($eventData['created_at'])->format('d-M-Y');
$eventDueDate = \Carbon\Carbon::parse($eventData['created_at'])->addDays(7)->format('d-M-Y');

// Financials
$billAmount = $eventData['bill_amount'] ?? 0;
$advancedTaken = $eventData['advanced_taken'] ?? 0;
$discount = $eventData['discount'] ?? 0;
// Explicitly calculate balance to ensure accuracy
$balanceAmount = $billAmount - $discount - $advancedTaken;


// Ceremony List
$ceremonies = $eventData['get_ceremony_data'];
@endphp

@php
$enc1 = \App\Helpers\EncryptHelper::encryptId($eventData['company_id']);
$enc2 = \App\Helpers\EncryptHelper::encryptId($eventData['id']);
$fullUrl = url('bookingRecPrint/' . $enc1 . '/' . $enc2);
$InvoiceLink = '<a href="' . $fullUrl . '" target="_blank">' . $fullUrl . '</a>';

@endphp


@extends('api.layout.app')
@section('content')

<!-- Your dashboard content goes here -->

<style>
    :root {
        --primary-color: #0a2463;
        --primary-light: #1e4b8f;
        --accent-color: #cda434;
        --accent-light: #daa520;
        --secondary-color: #64748b;
        --dark-color: #1e293b;
        --light-bg: #f8fafc;
        --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --border-radius: 12px;
    }


    .invoice-container {
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    /* =============================
           HEADER BANNER WITH GEOMETRIC DESIGN
        ============================== */
    .header-banner {
        position: relative;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 50%, var(--primary-color) 100%);
        padding: 20px 30px;
        overflow: hidden;
        margin-bottom: 10px;
    }

    /* Decorative geometric shapes */
    .header-banner::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -100px;
        width: 600px;
        height: 300px;
        background: linear-gradient(135deg, rgba(205, 164, 52, 0.3) 0%, rgba(218, 165, 32, 0.5) 100%);
        clip-path: polygon(30% 0%, 100% 0%, 100% 100%, 0% 100%);
        transform: skewY(-3deg);
    }

    /* Golden accent line at bottom */
    .header-accent {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 8px;
        background: linear-gradient(90deg, var(--accent-color) 0%, var(--accent-light) 50%, var(--accent-color) 100%);
    }

    .header-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo-section {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .logo-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        width: auto;
        height: auto;
    }

    .logo-icon img {
        max-height: 60px;
        width: auto;
    }

    .brand-text h1 {
        font-weight: 700;
        color: var(--accent-color);
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 5px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .brand-text p {
        font-size: 16px;
        color: white;
        font-style: italic;
        letter-spacing: 1px;
        margin: 0;
    }

    .company-details {
        text-align: right;
        color: white;
    }

    .company-details p {
        margin: 5px 0;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    .company-details strong {
        color: var(--accent-color);
        font-weight: 600;
    }

    /* =============================
           FOOTER STYLING WITH GEOMETRIC DESIGN
        ============================== */
    .footer-banner {
        position: relative;
        background: linear-gradient(90deg, var(--primary-color) 0%, var(--primary-light) 50%, var(--primary-color) 100%);
        color: white;
        padding: 20px 22px;
        border-bottom-left-radius: 10px;
        border-bottom-right-radius: 10px;
        margin-top: 20px;
        overflow: hidden;
    }

    /* Left geometric arrow */
    .footer-banner::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 200px;
        background: linear-gradient(135deg, rgba(205, 164, 52, 0.4) 0%, rgba(218, 165, 32, 0.6) 100%);
        clip-path: polygon(0 0, 100% 0, 60% 100%, 0 100%);
        z-index: 1;
    }

    /* Right geometric section */
    .footer-banner::after {
        content: '';
        position: absolute;
        right: 0;
        top: 0;
        bottom: 0;
        width: 300px;
        background: var(--primary-color);
        clip-path: polygon(25% 0, 100% 0, 100% 100%, 0 100%);
        z-index: 1;
    }

    /* Golden accent line at top */
    .footer-accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--accent-color) 0%, var(--accent-light) 50%, var(--accent-color) 100%);
        z-index: 2;
    }

    .footer-content {
        position: relative;
        z-index: 3;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }



    .footer-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .footer-icon {
        width: 26px;
        height: 26px;
        background: rgba(205, 164, 52, 0.2);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .footer-icon svg {
        width: 20px;
        height: 20px;
        fill: var(--accent-color);
    }

    .footer-text {
        font-size: 15px;
        font-weight: 500;
        color: white;
    }

    .footer-website {
        font-size: 16px;
        font-weight: 600;
        color: white;
    }

    .footer-address {
        font-size: 14px;
        font-style: italic;
        color: rgba(255, 255, 255, 0.9);
    }

    /* =============================
           CONTENT SECTION
        ============================== */
    .content-section {
        padding: 30px 60px;
    }

    .invoice-title {
        text-align: center;
        color: var(--primary-color);
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 3px solid var(--accent-color);
    }

    /* =============================
           CARD STYLING
        ============================== */
    .card {
        border: 1px solid #e2e8f0;
        border-radius: var(--border-radius);
        margin-bottom: 20px;
    }

    .card-body {
        padding: 0;
    }

    .card h6 {
        font-size: 16px;
        font-weight: 600;
        color: #daa520;
    }

    .text-primary {
        color: #daa520 !important;
    }

    .border-primary {
        border-color: #daa520 !important;
    }

    /* =============================
           TABLE STYLING
        ============================== */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        table-layout: fixed;
    }

    table thead th,
    table tbody td {
        padding: 10px 8px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
        vertical-align: top;
        overflow-wrap: break-word;
        word-wrap: break-word;
        white-space: normal !important;
    }

    table thead th {
        background-color: #f1f1f0 !important;
        color: var(--dark-color);
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid var(--accent-color);
    }

    .total-row {
        font-weight: bold;
        background-color: #f8f9fa;
    }

    .table-active {
        background-color: #f1f5f9 !important;
    }

    .description-cell {
        text-align: justify;
        line-height: 1.5;
    }

    /* Column Widths to prevent overlapping and cutting */
    table thead th:nth-child(1), table tbody td:nth-child(1) { width: 18% !important; } /* Date */
    table thead th:nth-child(2), table tbody td:nth-child(2) { width: 17% !important; } /* Ceremony */
    table thead th:nth-child(3), table tbody td:nth-child(3) { width: 10% !important; } /* Start Time */
    table thead th:nth-child(4), table tbody td:nth-child(4) { width: 40% !important; } /* Description */
    table thead th:nth-child(5), table tbody td:nth-child(5) { width: 15% !important; } /* Amount */

    /* =============================
           BUTTON STYLES
        ============================== */
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 30px;
        margin-bottom: 30px;
    }

    .card-btn {
        padding: 12px 20px;
        border: none;
        border-radius: var(--border-radius);
        background: white;
        color: #374151;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        min-width: 140px;
        justify-content: center;
        box-shadow: var(--card-shadow);
        border-left: 4px solid;
        font-size: 14px;
    }

    .card-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .card-back {
        border-left-color: #8b5cf6;
    }

    .card-print {
        border-left-color: #ec4899;
    }

    .card-download {
        border-left-color: #06b6d4;
    }

    .card-email {
        border-left-color: #10b981;
    }

    .card-whatsapp {
        border-left-color: #f59e0b;
    }

    /* =============================
           SIGNATURE SECTION
        ============================== */
    .signature-line {
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    /* =============================
           RESPONSIVE DESIGN
        ============================== */
    @media (max-width: 768px) {
        .header-banner {
            padding: 30px 20px;
            min-height: auto;
        }

        .header-content {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        .logo-section {
            flex-direction: column;
        }

        .brand-text h1 {
            font-size: 32px;
        }

        .company-details {
            text-align: center;
        }

        .content-section {
            padding: 20px;
        }

        .action-buttons {
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .action-buttons .card-btn {
            width: 200px;
            max-width: 90%;
        }

        table {
            font-size: 12px;
        }

        table thead th,
        table tbody td {
            padding: 8px 4px;
        }

        /* Footer responsive */
        .footer-banner {
            overflow-x: auto;
        }

        .footer-content,
        .footer-contact {
            flex-wrap: nowrap !important;
            white-space: nowrap;
        }




        .footer-banner::before {
            width: 100px;
        }

        .footer-banner::after {
            width: 150px;
        }
    }

    /* =============================
           PRINT OPTIMIZATION
        ============================== */
    @media print {
        .no-print {
            display: none !important;
        }

        body {
            background: white !important;
            padding: 0;
        }

        .invoice-container {
            box-shadow: none;
        }

        .container {
            margin: 0 !important;
            box-shadow: none !important;
            border: none;
        }

        .header-banner,
        .footer-banner {
            -webkit-print-color-adjust: exact;
            color-adjust: exact;
            print-color-adjust: exact;
        }

        .card {
            border: 1px solid #ddd;
            page-break-inside: avoid;
        }

        table {
            page-break-inside: auto;
        }

        table tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
    }
</style>

<!-- [ Main Content ] start -->

<!-- [ breadcrumb ] start -->
<div class="page-header no-print">
    <div class="page-block no-print">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12 no-print">
                <ul class="breadcrumb mt-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Booking Slip</li>
                </ul>
            </div>
        </div>

        <div class="row align-items-center mt-2">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Booking Slip</h5>
            </div>
        </div>
    </div>
</div>
<div class="content">
    <!-- <pre>{{ print_r($bookingReport, true) }}</pre> -->

    <div class="container">
        <div class="header-banner">
            <div class="header-content">
                <div class="logo-section">
                    <div class="logo-icon">
                        <img src="{{ $baseUrl . '/storage/' . ($eventData['company']['logo_image'] ?? '') }}" alt="" height="50">

                        <!-- <img src="{{ $baseUrl . '/storage/' . ($eventData['company']['logo_image'] ?? '') }}"
                                    alt="{{ $eventData['company']['company_name'] ?? '' }}"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" /> -->
                    </div>
                    <div class="brand-text">
                        <h1>{{ $eventData['company']['company_name'] ?? '' }}</h1>
                        @if($eventData['company']['company_name'] == 'Sankha Studio')
                        <p>Your Memory Partner</p>
                        @endif
                    </div>
                </div>
                <div class="company-details">
                    @if(!empty($eventData['company']['gst_no']))
                    <p><strong>GSTIN:</strong> {{ $eventData['company']['gst_no'] }}</p>
                    @endif
                    <!-- <p><strong>Reg. No.:</strong> BR-37-0007243</p> -->
                </div>
            </div>

            <div class="header-accent"></div>
        </div>


        <!-- <div class="header-section">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="company-name">{{ $eventData['company']['company_name'] ?? '' }}</h2>

                            <div class="company-details">
                                <div class="">
                                    @php
                                    $address = collect([
                                    data_get($eventData, 'business_address.business_address'),
                                    data_get($eventData, 'business_address.business_city'),
                                    data_get($eventData, 'business_address.business_state'),
                                    data_get($eventData, 'business_address.business_country'),
                                    data_get($eventData, 'business_address.business_pincode'),
                                    ])->filter()->implode(', ');
                                    @endphp

                                    @if ($address !== '')
                                    <div class="detail-item">
                                        <i class="fas fa-map-marker-alt detail-icon"></i>
                                        <span>{{ $address }}</span>
                                    </div>
                                    @endif
                                </div>

                                {{-- Email --}}
                                @if(!empty($eventData['company']['email_id']))
                                <div class="detail-item">
                                    <i class="fas fa-envelope detail-icon"></i>
                                    <span>{{ $eventData['company']['email_id'] }}</span>
                                </div>
                                @endif

                                {{-- Mobile No --}}
                                @if(!empty($eventData['company']['mobile_no']))
                                <div class="detail-item">
                                    <i class="fas fa-phone detail-icon"></i>
                                    <span>+91 {{ $eventData['company']['mobile_no'] }}</span>
                                </div>
                                @endif

                                @if(!empty($eventData['company']['gst_no']))
                                <div class="detail-item">
                                    <i class="fas fa-file-invoice detail-icon"></i>
                                    <span>{{ $eventData['company']['gst_no'] }}</span>
                                </div>
                                @endif

                                <div class="col-sm-6"></div>
                            </div>
                        </div>
                        <div class="col-md-4 company-details">
                            <div class="company-logo">
                                <img src="{{ $baseUrl . '/storage/' . ($eventData['company']['logo_image'] ?? '') }}"
                                    alt="{{ $eventData['company']['company_name'] ?? '' }}"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />

                            </div>
                            @if(!empty($eventData['created_at']))
                            <div class="detail-item mt-4">
                                <b> Booking Date : </b>
                                <span>{{ \Carbon\Carbon::parse($eventData['created_at'])->format('D, d-M-Y') }}</span>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="card border-primary">
            <div class="card-body p-0"> <!-- Remove padding from card-body -->
                <div class="row g-0"> <!-- Remove gutters from row -->
                    <!-- Customer Information Column -->
                    <div class="col-md-4 d-flex flex-column"> <!-- Added flex-column -->
                        <div class="p-3 h-100 border-end"> <!-- Added h-100 and border -->
                            <h6 class="text-primary mb-3 border-bottom pb-2">
                                <i class="fas fa-user-circle me-2"></i>Customer Information
                            </h6>
                            <div class="mb-3">
                                <strong class="d-block text-muted small">Customer Name</strong>
                                <p class="mb-0 ps-3">{{ $customerName ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <strong class=" text-muted small">Billing Address</strong>
                                <p class="mb-0 ps-3">
                                    {{ $customerName ?? '' }}
                                    {{ $customerAddress ?? 'N/A' }},
                                    {{ $customerCity ?? '' }}, {{ $customerState ?? '' }},
                                    {{ $customerPincode ?? '' }}
                                </p>
                                <strong class="text-muted small">Place of Supply</strong>
                                <p class="mb-0 ps-3">
                                    {{ collect([      
                                $eventData['business_address']['business_address'] ?? null,
                                $eventData['business_address']['business_city'] ?? null,
                                $eventData['business_address']['business_state'] ?? null,
                                $eventData['business_address']['business_country'] ?? null,
                                $eventData['business_address']['business_pincode'] ?? null,
                            ])->filter()->implode(', ') ?: 'N/A' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Post Production Column 1 -->
                    <div class="col-md-4 d-flex flex-column">
                        <div class="p-3 h-100 border-end">
                            <h6 class="text-primary mb-3 border-bottom pb-2">
                                <i class="fas fa-tasks me-2"></i>Post Production Defaults
                            </h6>
                            <div class="additional-items">
                                <ul class="list-unstyled mb-0 ps-3">
                                    @if(!empty($eventData['album_name']['name']))
                                    <li><strong class="text-muted small">Album Type:</strong> {{ $eventData['album_name']['name'] }}</li>
                                    @endif
                                    @if(!empty($eventData['cover_type_name']['name']))
                                    <li><strong class="text-muted small">Cover Type:</strong> {{ $eventData['cover_type_name']['name'] }}</li>
                                    @endif
                                    @if(!empty($eventData['media_print_name']['name']))
                                    <li><strong class="text-muted small">Media Print:</strong> {{ $eventData['media_print_name']['name'] }}</li>
                                    @endif
                                    @if(!empty($eventData['no_of_sheets']))
                                    <li><strong class="text-muted small">No. of Sheets:</strong> {{ $eventData['no_of_sheets'] }}</li>
                                    @endif
                                    @if(!empty($eventData['photo_print_no']))
                                    <li><strong class="text-muted small">Photo Per Sheet:</strong> {{ $eventData['photo_print_no'] }}</li>
                                    @endif
                                    @if(!empty($eventData['no_of_photos']))
                                    <li><strong class="text-muted small">No. of Photos:</strong> {{ $eventData['no_of_photos'] }}</li>
                                    @endif
                                    @if(!empty($eventData['photo_print_size_name']['name']))
                                    <li><strong class="text-muted small">Photo Print Size:</strong> {{ $eventData['photo_print_size_name']['name'] }}</li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Post Production Column 2 -->
                    <div class="col-md-4 d-flex flex-column">
                        <div class="p-3 h-100">
                            <h6 class="text-primary mb-3 border-bottom pb-2">
                                <i class="fas fa-video me-2"></i>Post Production Video/Digital
                            </h6>
                            <div class="additional-items">
                                <ul class="list-unstyled mb-0 ps-3">
                                    @if(!empty($eventData['highlight']))
                                    <li><strong class="text-muted small">Highlight:</strong> {{ $eventData['highlight'] }}</li>
                                    @endif
                                    @if(!empty($eventData['teaser']))
                                    <li><strong class="text-muted small">Teaser:</strong> {{ $eventData['teaser'] }}</li>
                                    @endif
                                    @if(!empty($eventData['full_movie']))
                                    <li><strong class="text-muted small">Full Movie:</strong> {{ $eventData['full_movie'] }}</li>
                                    @endif
                                    @if(!empty($eventData['reel']))
                                    <li><strong class="text-muted small">Reel:</strong> {{ $eventData['reel'] }}</li>
                                    @endif
                                    @if(!empty($eventData['e_invitation_card']))
                                    <li><strong class="text-muted small">E Invitation Card:</strong> {{ $eventData['e_invitation_card'] }}</li>
                                    @endif
                                    @if(!empty($eventData['pen_drive']))
                                    <li><strong class="text-muted small">Pen Drive:</strong> {{ $eventData['pen_drive'] }}</li>
                                    @endif
                                    @if(!empty($eventData['post_prodction_remarks']))
                                    <li><strong class="text-muted small">Remarks:</strong> {{ $eventData['post_prodction_remarks'] }}</li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-light border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-md-4">
                                <strong class="text-muted small d-block">Event ID</strong>
                                <span class="h6 mb-0">{{ $eventData['event_id'] ?? 'N/A' }}</span>
                            </div>
                            <div class="col-md-4 border-start">
                                <strong class="text-muted small d-block">Event Name</strong>
                                <span class="h6 mb-0">{{ $eventData['event_name']['name'] ?? 'N/A' }}</span>
                            </div>
                            <div class="col-md-4 border-start text-end">
                                <strong class="text-muted small d-block">Total Bill Amount</strong>
                                <span class="h5 mb-0 text-primary">₹ {{ number_format($billAmount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <table class="table mb-4">
                <thead>
                    <tr style="background-color:#f1f1f0 !important">
                        <th scope="col">Date</th>
                        <th scope="col">Ceremony</th>
                        <th scope="col">Start Time</th>
                        <th scope="col">Description</th>
                        <th scope="col" class="text-end">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ceremonies as $ceremony)

                    <!--@php-->
                    <!--$bookingNames = collect($ceremony['services'] ?? [])-->
                    <!--pluck('booking_for_name')-->
                    <!--filter()-->
                    <!---unique()-->
                    <!---implode(', ');-->


                    <!--// Build service details with qty-->
                    <!--$output = [];-->
                    <!--if (!empty($ceremony['service_booking_for_names']) || !empty($ceremony['service_qty'])) {-->
                    <!--$serviceIds = explode(',', $ceremony['service_booking_for'] ?? '');-->
                    <!--$serviceNames = explode(',', $ceremony['service_booking_for_names'] ?? '');-->
                    <!--$quantitiesRaw = $ceremony['service_qty'] ?? [];-->

                    <!--$quantities = is_string($quantitiesRaw) ? json_decode($quantitiesRaw, true) : $quantitiesRaw;-->

                    <!--$serviceNames = array_map('trim', $serviceNames);-->
                    <!--$serviceNames = array_reverse($serviceNames);-->
                    <!--$serviceMap = [];-->
                    <!--foreach ($serviceIds as $index => $id) {-->
                    <!--$id = trim($id);-->
                    <!--$serviceMap[$id] = $serviceNames[$index] ?? '-';-->
                    <!--}-->

                    <!--foreach ($quantities as $serviceId => $qty) {-->
                    <!--$name = $serviceMap[$serviceId] ?? '-';-->
                    <!--$output[] = $name . " ($qty)";-->
                    <!--}-->
                    <!--}-->
                    <!--@endphp-->


                    @php
                    $output = [];

                    // 1️⃣ If service + qty exist → show with qty
                    $serviceIds = explode(',', $ceremony['service_booking_for'] ?? '');
                    $serviceNames = explode(',', $ceremony['service_booking_for_names'] ?? '');
                    $quantitiesRaw = $ceremony['service_qty'] ?? [];

                    $quantities = is_string($quantitiesRaw) ? json_decode($quantitiesRaw, true) : $quantitiesRaw;

                    if (!empty($serviceIds) && !empty($quantities)) {
                    $serviceNames = array_map('trim', $serviceNames);
                    $serviceMap = array_combine($serviceIds, $serviceNames);

                    foreach ($quantities as $serviceId => $qty) {
                    $name = $serviceMap[$serviceId] ?? null;
                    if ($name) {
                    $output[] = "{$name} ({$qty})";
                    }
                    }
                    }

                    // 2️⃣ If no service qty but service_booking_for_names exists → show name(s)
                    if (empty($output) && !empty($ceremony['service_booking_for_names'])) {
                    $output[] = $ceremony['service_booking_for_names'];
                    }
                    @endphp

                    <tr style="text-align: justify;">
                        <td>
                            {{ isset($ceremony['ceremony_start_date']) && $ceremony['ceremony_start_date'] 
                                ? \Carbon\Carbon::parse($ceremony['ceremony_start_date'])->format('D, d-M-Y') 
                                : '-' 
                            }}
                        </td>
                        <td>
                            {{ $ceremony['ceremony']['name'] ?? '' }}
                        </td>
                        <td>
                            {{ !empty($ceremony['ceremony_start_time']) ? date('h:i A', strtotime($ceremony['ceremony_start_time'])) : '-' }}
                        </td>
                        <td class="description-cell">
                            @if (!empty($output))
                            <div class="">{{ implode(', ', $output) }}</div>
                            @else
                            <div class="text-muted">-</div>
                            @endif
                        </td>
                        <td class="text-end">-</td>
                    </tr>
                    @endforeach

                    <tr class="total-row">
                        <td colspan="4" class="text-end"><strong>Total</strong></td>
                        <td class="text-end">{{ number_format($billAmount, 2) ?? '' }}</td>
                    </tr>
                    @if(($discount > 0))
                    <tr>
                        <td colspan="4" class="text-end"><strong>Discount</strong></td>
                        <td class="text-end">{{ number_format($discount, 2) ?? '' }}</td>
                    </tr>
                    @endif

                    @if(is_numeric($advancedTaken) && $advancedTaken > 0)
                    <tr>
                        <td colspan="4" class="text-end"><strong>Advance Paid</strong></td>
                        <td class="text-end">{{ number_format($advancedTaken, 2) }}</td>
                    </tr>
                    @endif

                    <tr class="table-active">
                        <td colspan="4" class="text-end"><strong>Balance Due</strong></td>
                        <td class="text-end"><strong>{{ number_format($balanceAmount, 2) ?? '' }}</strong></td>
                    </tr>
                </tbody>
            </table>

        </div>
        <div class="payment-summary">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">

                        @php
                        if (!function_exists('convertToIndianCurrency')) {
                        function convertToIndianCurrency($number)
                        {
                        $no = floor($number);
                        $point = round($number - $no, 2) * 100;
                        $hundred = null;
                        $digits_1 = strlen($no);
                        $i = 0;
                        $str = array();
                        $words = array(
                        0 => '',
                        1 => 'One',
                        2 => 'Two',
                        3 => 'Three',
                        4 => 'Four',
                        5 => 'Five',
                        6 => 'Six',
                        7 => 'Seven',
                        8 => 'Eight',
                        9 => 'Nine',
                        10 => 'Ten',
                        11 => 'Eleven',
                        12 => 'Twelve',
                        13 => 'Thirteen',
                        14 => 'Fourteen',
                        15 => 'Fifteen',
                        16 => 'Sixteen',
                        17 => 'Seventeen',
                        18 => 'Eighteen',
                        19 => 'Nineteen',
                        20 => 'Twenty',
                        30 => 'Thirty',
                        40 => 'Forty',
                        50 => 'Fifty',
                        60 => 'Sixty',
                        70 => 'Seventy',
                        80 => 'Eighty',
                        90 => 'Ninety'
                        );
                        $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
                        while ($i < $digits_1) {
                            $divider=($i==2) ? 10 : 100;
                            $number_part=floor($no % $divider);
                            $no=floor($no / $divider);
                            $i +=($divider==10) ? 1 : 2;
                            if ($number_part) {
                            $plural=(count($str) && $number_part> 9) ? '' : null;
                            $str[] = ($number_part < 21) ? $words[$number_part] . ' ' . $digits[count($str)] . $plural :
                                $words[floor($number_part / 10) * 10] . ' ' . $words[$number_part % 10] . ' ' . $digits[count($str)] . $plural;
                                } else {
                                $str[]=null;
                                }
                                }
                                $str=array_reverse($str);
                                $result=implode(' ', array_filter($str));
                                            $points = ($point) ? "And " . $words[floor($point / 10) * 10] . ' ' . $words[$point % 10] . ' Paise' : '' ;
                                return $result . ' Only' . ($points ? ' ' . $points : '' );
                                }
                                }
                                @endphp

                                <p> <strong>Amount in words:</strong> {{ convertToIndianCurrency($billAmount) ?? ''}}</p>
                    </div>
                </div>

            </div>
        </div>
        <div class="row signature-line">
            <div class="col-md-6">
                <div class="mt-3">Signature </div>
                <div class="mt-2">Customer Name ________________________ </div>
                <div class="mt-2">Date ________________________ </div>

            </div>
            <div class="col-md-6 text-start" style="padding-left: 100px;">
                <div class="mt-3">Authorized Signature </div>
                <div class="mt-2">For {{ $eventData['company']['company_name'] ?? '' }}</div>
                <div class="mt-2">Date ________________________ </div>
            </div>
        </div>

        <div class="footer-banner">
            <div class="footer-accent"></div>
            <div class="footer-content">
                <div class="footer-contact">
                    <div class="footer-item">
                        <div class="footer-icon">
                            <i class="fa-solid fa-phone" style="color: #cda434;"></i>
                        </div>
                        @if(!empty($eventData['company']['mobile_no']))
                        <span class="footer-text">+91 {{ $eventData['company']['mobile_no'] }}</span>
                        @endif

                        <div class="footer-icon">
                            <i class="fa-solid fa-envelope" style="color: #cda434;"></i>
                        </div>
                        <span class="footer-email">{{ $eventData['company']['email_id'] }}</span>
                    </div>
                    @if(!empty($eventData['company']['website_link']))
                    <div class="footer-item mt-2">
                        <div class="footer-icon">
                            <i class="fa-solid fa-globe" style="color: #cda434;"></i>
                        </div>
                        <a href="{{ $eventData['company']['website_link'] }}"
                            target="_blank"
                            class="footer-website"
                            style="text-decoration: none; color: inherit;">
                            {{ $eventData['company']['website_link'] }}
                        </a>
                    </div>
                    @endif

                </div>

                <div class="footer-item">
                    <div class="footer-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C7.589 2 4 5.589 4 9.995 3.971 16.44 11.696 21.784 12 22c0 0 8.029-5.56 8-12 0-4.411-3.589-8-8-8zm0 12c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4z" />
                        </svg>
                    </div>
                    @php
                    $address = collect([
                    data_get($eventData, 'business_address.business_address'),
                    data_get($eventData, 'business_address.business_city'),
                    data_get($eventData, 'business_address.business_state'),
                    data_get($eventData, 'business_address.business_country'),
                    data_get($eventData, 'business_address.business_pincode'),
                    ])->filter()->implode(', ');
                    @endphp

                    @if ($address !== '')
                    <span class="footer-address">{{ $address }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="action-buttons no-print text-center mt-5">
            <div class="d-flex flex-wrap justify-content-center gap-2">

                <!-- Back Button -->
                <button onclick="window.history.back();" class="card-btn card-back">
                    <i class="fas fa-arrow-left"></i> Back
                </button>

                <!-- Print With Header -->
                <button onclick="printWithHeader()" class="card-btn card-print">
                    <i class="fas fa-print"></i> Print With Header
                </button>

                <!-- Print Without Header -->
                <button onclick="printWithoutHeader()" class="card-btn card-print">
                    <i class="fas fa-print"></i> Print Without Header
                </button>



                <button class="card-btn card-email" onclick="shareEmailWeb()">
                    <i class="fas fa-envelope"></i> Email
                </button>

                <!-- WhatsApp -->
                <button onclick="shareWhatsApp()" class="card-btn card-whatsapp">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </button>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Set current date as invoice date
    const today = document.getElementById('invoice-date').innerHTML;
    const dueDate = new Date();
    dueDate.setDate(today.getDate() + 7);

    document.getElementById("invoice-date").textContent = formatDate(today);
    document.getElementById("due-date").textContent = formatDate(dueDate);

    function formatDate(date) {
        const days = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
        const months = [
            "Jan",
            "Feb",
            "Mar",
            "Apr",
            "May",
            "Jun",
            "Jul",
            "Aug",
            "Sep",
            "Oct",
            "Nov",
            "Dec",
        ];

        const dayName = days[date.getDay()];
        const day = date.getDate();
        const month = months[date.getMonth()];
        const year = date.getFullYear();

        return `${dayName}, ${day}-${month}-${year}`;
    }


    // Add watermark when printing
    window.addEventListener("beforeprint", () => {
        document.querySelector(".watermark").style.display = "block";
    });

    window.addEventListener("afterprint", () => {
        document.querySelector(".watermark").style.display = "none";
    });
</script>
<script>
    function printWithHeader() {
        window.print(); // just print normally
    }
    function shareWhatsApp() {
        const customerName = "<?php echo addslashes($customerName); ?>";
        const studioname = "<?php echo addslashes($tudioname); ?>";
        const customermobileno = "<?php echo addslashes($customerPhone); ?>";
        const InvoiceLink = "<?php echo addslashes(url('bookingRecPrint/' . $enc1 . '/' . $enc2)); ?>"; // make sure this is a full https:// link
        const text = encodeURIComponent(
            `Hi ${customerName},\n\nThank you for choosing ${studioname}! Please find your invoice attached. We are always delighted to help you preserve life’s precious memories.\n Invoice Link - ${InvoiceLink} \n\nBest wishes,\nTeam ${studioname}`
        );

        if (customermobileno) {
            // Open WhatsApp with a predefined recipient number
            window.open(`https://wa.me/${customermobileno}?text=${text}`, "_blank");
        } else {
            // Fallback if no number is provided
            window.open(`https://wa.me/?text=${text}`, "_blank");
        }
    }

    function shareEmailWeb() {
        const customerName = "<?php echo addslashes($customerName); ?>";
        const studioname = "<?php echo addslashes($tudioname); ?>";
        const customerEmail = "<?php echo addslashes($customerEmail); ?>";
        const InvoiceLink = "<?php echo addslashes(url('bookingRecPrint/' . $enc1 . '/' . $enc2)); ?>"; // make sure this is a full https:// link

        const subject = encodeURIComponent(`Thank You for Your Recent Service`);
        const body = encodeURIComponent(
            `Hi ${customerName},\n\nWe’re grateful you chose ${studioname}! Your invoice is attached for your reference.\nIt’s always a pleasure helping you preserve life’s precious moments.\n\n Invoice Link - ${InvoiceLink} \n\nBest wishes,\nTeam ${studioname}`
        );

        if (customerEmail) {
            // Gmail prefilled link
            const gmailUrl = `https://mail.google.com/mail/?view=cm&to=${customerEmail}&su=${subject}&body=${body}`;
            window.open(gmailUrl, "_blank");
        } else {
            alert("Customer email not available.");
        }
    }


    function printWithoutHeader() {
        const headerBanner = document.querySelector('.header-banner');
        const footerBanner = document.querySelector('.footer-banner');

        if (headerBanner) {
            headerBanner.style.display = 'none';
        }

        if (footerBanner) {
            footerBanner.style.display = 'none';
        }

        window.print();

        // Reset styles after print
        if (headerBanner) {
            headerBanner.style.display = '';
        }

        if (footerBanner) {
            footerBanner.style.display = '';
        }
    }
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->