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
$balanceAmount = $eventData['balance_amount'] ?? 0;


// Ceremony List
$ceremonies = $eventData['get_ceremony_data'];
@endphp


@extends('api.layout.app')
@section('content')

<!-- Your dashboard content goes here -->
<style>
    /* Responsive */
    @media (max-width: 768px) {
        .action-buttons {
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .action-buttons>* {
            width: 200px;
            max-width: 90%;
        }
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* Style 5: Floating Cards */
    .card-btn {
        padding: 9px 15px;
        border: none;
        border-radius: 12px;
        background: white;
        color: #374151;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        min-width: 120px;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border-left: 4px solid;
    }

    .card-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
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



    :root {
        --primary-color: #2563eb;
        --secondary-color: #64748b;
        --accent-color: #0ea5e9;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --dark-color: #1e293b;
        --light-bg: #f8fafc;
        --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1),
            0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --border-radius: 12px;
    }

    .page-header {
        margin-left: auto !important;
        margin-right: auto !important;
        padding: 0px 0px !important;
    }



    .company-name {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 15px;
    }

    .company-details {
        color: var(--secondary-color);
        line-height: 1.6;
    }

    .company-details .detail-item {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
    }

    .company-details .detail-icon {
        width: 20px;
        color: var(--primary-color);
        margin-right: 10px;
    }

    .company-logo {

        /*display: flex;*/
        align-items: center;
        justify-content: center;
        /* box-shadow: var(--card-shadow); */
        position: relative;
        overflow: hidden;
    }

    .company-logo img {
        width: 50%;
    }

    .additional-items {
        max-height: 100%;
        overflow-y: auto;
    }

    /* Ensure all columns have equal height */
    .card-body>.row {
        display: flex;
        flex-wrap: wrap;
    }

    .card-body>.row>[class*="col-"] {
        display: flex;
        flex-direction: column;
    }

    .container {
        background-color: white;
        padding: 20px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        margin-top: 30px;
        margin-bottom: 30px;
        border-radius: 10px;
    }

    .header-section {
        border-bottom: 2px solid #dee2e6;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .details-line-height p {
        margin-bottom: 5px;
        line-height: 1.4;
    }

    .card {
        border: none;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th {
        /* background-color: #343a40; */
        color: white;
        padding: 5px;
        text-align: left;
    }

    table td {
        padding: 5px;
        border-bottom: 1px solid #dee2e6;
    }

    .total-row {
        font-weight: bold;
        background-color: #f8f9fa;
    }

    /*.signature-line {*/
    /*    margin-top: 30px;*/
    /*}*/

    .watermark {
        display: none;
    }

    .payment-summary {
        background-color: #f8f9fa;
        padding-left: 10px;
        padding-top: 5px;
        border-radius: 5px;
    }

    .payment-details {
        background-color: #e9ecef;
        padding: 15px;
        border-radius: 5px;
        margin-top: 20px;
    }

    .invoice-title {
        color: #dc3545;
        font-weight: 700;
        text-align: center;
        margin-bottom: 30px;
    }

    .terms-conditions {
        margin-top: 30px;
        font-size: 12px;
        color: #6c757d;
    }

    @media print {
        .no-print {
            display: none !important;
        }

        /* .header-section {
            color: transparent !important;
        }

        .header-section img {
            visibility: hidden !important;
        }

        .header-section * {
            color: transparent !important;
        }

        .header-section {
            min-height: 120px;
        } */

        header,
        .header,
        .page-header {
            display: none !important;
            /* fully remove header from print */
        }

        /* Optional: adjust body top padding/margin if header was pushing down */
        body {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        .container {
            margin-top: 0px !important;
            margin-bottom: 0px !important;
            width: 100%;
            max-width: 100%;
        }

        .watermark {
            position: fixed;
            opacity: 0.1;
            font-size: 80px;
            width: 100%;
            text-align: center;
            z-index: 1000;
            transform: rotate(-45deg);
            transform-origin: 50% 50%;
            top: 40%;
            left: 0;
        }
    }

    .description-cell {
        white-space: normal !important;
        word-break: break-word;
        overflow-wrap: break-word;
        text-align: justify;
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
        <div class="header-section">
            <div class="row">
                <!-- First column - full width with nested 3:9 columns -->
                <div class="col-12">
                    <!-- Changed from col-md-6 to col-12 for full width -->
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Added col-8 for mobile -->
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

                                <!--<div>-->
                                <!--    <strong class="me-2">Due Date:</strong> <span id="due-date"></span>-->
                                <!--</div>-->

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
                            <!--@if(!empty($eventData['event_id']))-->
                            <!--  <div class="detail-item">-->
                            <!--     <b> Event ID : </b>-->
                            <!--      <span>{{ $eventData['event_id'] }}</span>-->
                            <!--  </div>-->
                            <!--  @endif-->
                            <!--  @if(!empty($eventData['event_name']['name']))-->
                            <!--<div class="detail-item">-->
                            <!--<i class="fas fa-hashtag detail-icon"></i>-->
                            <!--   <b> Event Name : </b>-->
                            <!--    <span>{{ $eventData['event_name']['name'] }}</span>-->
                            <!--</div>-->
                            <!--@endif-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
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

                    <!-- Order Details Column -->
                    <div class="col-md-4 d-flex flex-column"> <!-- Added flex-column -->
                        <div class="p-3 h-100"> <!-- Added h-100 -->
                            <h6 class="text-primary mb-3 border-bottom pb-2">
                                <i class="fas fa-tags me-2"></i>Post Production Preferences
                            </h6>
                            <div class="additional-items">
                                <ul class="list-unstyled mb-0 ps-3">
                                    @if(!empty($eventData['album_name']['name']))
                                    <li><strong class="text-muted small">Album Type:</strong> {{ $eventData['album_name']['name'] }}</li>
                                    @endif
                                    @if(!empty($eventData['cover_type_name']['name']))
                                    <li><strong class=" text-muted small">Cover Type:</strong> {{ $eventData['cover_type_name']['name'] }}</li>
                                    @endif
                                    @if(!empty($eventData['media_print_name']['name']))
                                    <li><strong class=" text-muted small">Media Print:</strong> {{ $eventData['media_print_name']['name'] }}</li>
                                    @endif
                                    @if(!empty($eventData['no_of_sheets']))
                                    <li><strong class=" text-muted small">No. of Sheets:</strong> {{ $eventData['no_of_sheets'] }}</li>
                                    @endif
                                    @if(!empty($eventData['photo_print_no']))
                                    <li><strong class=" text-muted small">Photo Per Sheet:</strong> {{ $eventData['photo_print_no'] }}</li>
                                    @endif

                                    @if(!empty($eventData['no_of_photos']))
                                    <li><strong class=" text-muted small">No. of Photos:</strong> {{ $eventData['no_of_photos'] }}</li>
                                    @endif

                                    @if(!empty($eventData['photo_print_size_name']['name']))
                                    <li><strong class=" text-muted small">Photo Print Size:</strong> {{ $eventData['photo_print_size_name']['name'] }}</li>
                                    @endif

                                </ul>

                            </div>
                        </div>
                    </div>

                    <!-- Additional Items Column -->
                    <div class="col-md-4 d-flex flex-column"> <!-- Added flex-column -->
                        <div class="p-3 h-100"> <!-- Added h-100 -->
                            <h6 class="text-primary mb-3 border-bottom pb-2">
                                <i class="fas fa-tags me-2"></i> Post Production Preferences
                            </h6>
                            <div class="additional-items">
                                <ul class="list-unstyled mb-0 ps-3">
                                    @if(!empty($eventData['highlight']))
                                    <li> <strong class=" text-muted small">Highlight:</strong> {{ $eventData['highlight'] }}</li>
                                    @endif
                                    @if(!empty($eventData['teaser']))
                                    <li> <strong class=" text-muted small">Teaser:</strong> {{ $eventData['teaser'] }}</li>
                                    @endif
                                    @if(!empty($eventData['full_movie']))
                                    <li><strong class=" text-muted small">Full Movie:</strong> {{ $eventData['full_movie'] }}</li>
                                    @endif
                                    @if(!empty($eventData['reel']))
                                    <li> <strong class=" text-muted small">Reel:</strong> {{ $eventData['reel'] }}</li>
                                    @endif
                                    @if(!empty($eventData['e_invitation_card']))
                                    <li> <strong class=" text-muted small">E Invitation Card:</strong> {{ $eventData['e_invitation_card'] }}</li>
                                    @endif
                                    @if(!empty($eventData['Pen Drive']))
                                    <li><strong class=" text-muted small">Pen Drive:</strong> {{ $eventData['pen_drive'] }}</li>
                                    @endif
                                    @if(!empty($eventData['Pen Drive']))
                                    <li> {{ $eventData['post_prodction_remarks'] }}</li>
                                    @endif
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <table class="table mb-4">
                <thead class="">
                    <tr>
                        <th scope="col" style="background-color:#f1f1f0 !important">
                            <h6>Event Id</h6>
                        </th>
                        <th scope="col" style="background-color:#f1f1f0 !important"></th>
                        <th scope="col" style="background-color:#f1f1f0 !important">
                            <h6>Event Name</h6>
                        </th>
                        <th scope="col" style="background-color:#f1f1f0 !important"></th>
                        <th scope="col" class="text-end" style="background-color:#f1f1f0 !important">
                            <h6>AMOUNT (₹)</h6>
                        </th>
                    </tr>
                    <tr>
                        <td>{{ $eventData['event_id'] ?? ''}}</td>
                        <td></td>
                        <td>{{ $eventData['event_name']['name'] ??'' }}</td>
                        <td></td>
                        <td class="text-end">{{ number_format($billAmount, 2) ?? '' }}</td>
                    </tr>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Ceremony</th>
                        <th scope="col">Ceremony Start Time</th>
                        <th scope="col">Description</th>
                        <td scope="col" class="text-end">
                            </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ceremonies as $ceremony)
                    @php
                    $bookingNames = collect($ceremony['services'] ?? [])
                    ->pluck('booking_for_name')
                    ->filter()
                    ->unique()
                    ->implode(', ');


                    // Build service details with qty
                    $output = [];
                    if (!empty($ceremony['service_booking_for_names']) || !empty($ceremony['service_qty'])) {
                    $serviceIds = explode(',', $ceremony['service_booking_for'] ?? '');
                    $serviceNames = explode(',', $ceremony['service_booking_for_names'] ?? '');
                    $quantitiesRaw = $ceremony['service_qty'] ?? [];

                    $quantities = is_string($quantitiesRaw) ? json_decode($quantitiesRaw, true) : $quantitiesRaw;

                    $serviceNames = array_map('trim', $serviceNames);
                    $serviceNames = array_reverse($serviceNames);
                    $serviceMap = [];
                    foreach ($serviceIds as $index => $id) {
                    $id = trim($id);
                    $serviceMap[$id] = $serviceNames[$index] ?? '-';
                    }

                    foreach ($quantities as $serviceId => $qty) {
                    $name = $serviceMap[$serviceId] ?? '-';
                    $output[] = $name . " ($qty)";
                    }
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
                            <div class="ms-3">{{ implode(', ', $output) }}</div>
                            @else
                            <div class="ms-3 text-muted">-</div>
                            @endif
                        </td>

                        <td class="text-end"></td>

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



                <!-- Download PDF -->
                <!--<button onclick="downloadPDF()" class="card-btn card-download">-->
                <!--    <i class="fas fa-download"></i> Download PDF-->
                <!--</button>-->

                <!-- Email -->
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
        const text = encodeURIComponent(
            `Hi ${customerName},\n\nThank you for choosing ${studioname}! Please find your invoice attached. We are always delighted to help you preserve life’s precious memories.\n\nBest wishes,\nTeam ${studioname}`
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
        const bookingId = "<?php echo $bookingReport['id']; ?>";

        // Laravel route for invoice view
        const invoiceLink = `{{ route('bookingRecPrint', ['id' => '__ID__']) }}`.replace('__ID__', bookingId);

        const subject = encodeURIComponent(`Thank You for Your Recent Service`);

        // Plain text version - most email clients will auto-detect and make URLs clickable
        const body = encodeURIComponent(
            `Hi ${customerName},\n\n` +
            `We're grateful you chose ${studioname}! Your invoice is attached for your reference.\n\n` +
            `View Invoice: ${invoiceLink}\n\n` +
            `It's always a pleasure helping you preserve life's precious moments.\n\n` +
            `Best wishes,\nTeam ${studioname}`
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
        const header = document.querySelector('.header-section');

        // Hide text & images but keep block space
        header.querySelectorAll('*').forEach(el => {
            el.style.color = 'transparent';
            el.style.borderColor = 'transparent';
            if (el.tagName === 'IMG') {
                el.style.visibility = 'hidden';
            }
        });

        window.print();

        // Reset styles after print
        header.querySelectorAll('*').forEach(el => {
            el.style.color = '';
            el.style.borderColor = '';
            if (el.tagName === 'IMG') {
                el.style.visibility = '';
            }
        });
    }
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->