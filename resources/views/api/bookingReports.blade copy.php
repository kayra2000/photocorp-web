<!-- header Start -->
@php
$eventData = $bookingReport['EventData'];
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
$eventId = $eventData['id'];
$eventName = $eventData['event_name']['name'] ?? '';
$eventCharge = $eventData['event_name']['charges'] ?? 0;
$eventStatus = $eventData['event_status'] ?? '';
$eventCreatedAt = \Carbon\Carbon::parse($eventData['created_at'])->format('d-M-Y');
$eventDueDate = \Carbon\Carbon::parse($eventData['created_at'])->addDays(7)->format('d-M-Y');

// Financials
$billAmount = $eventData['bill_amount'] ?? 0;
$advancedTaken = $eventData['advanced_taken'] ?? 0;
$discount = $eventData['discount'] ?? 0;`
$balanceAmount = $eventData['balance_amount'] ?? 0;


// Ceremony List
$ceremonies = $eventData['get_ceremony_data'];

@endphp


@extends('api.layout.app')
@section('content')

<!-- Your dashboard content goes here -->
<style>
    .page-header {
        margin-left: auto !important;
        margin-right: auto !important;
        padding: 0px 0px !important;
    }

    @media print {
        .no-print {
            display: none !important;
        }

        body {
            font-size: 11px;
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

    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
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



    .studio-logo {
        border-radius: 0px;
        width: 80%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        /*background: linear-gradient(135deg, #667eea, #764ba2);*/
        /*box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);*/
    }


    .studio-logo::before {
        content: "";
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg,
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent);
        animation: shimmer 3s infinite;
    }

    .studio-logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 0px;
        position: relative;
        z-index: 2;
    }

    .logo-fallback {
        display: none;
        color: white;
        font-size: 2rem;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        z-index: 1;
        position: absolute;
        top: 0;
        left: 0;

    }

    .company-name h2 {
        color: #343a40;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .company-name h5 {
        color: #6c757d;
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
        background-color: #343a40;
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

    .signature-line {
        margin-top: 30px;
    }

    .watermark {
        display: none;
    }

    .payment-summary {
        background-color: #f8f9fa;
        padding: 15px;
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
</style>
<!-- [ Main Content ] start -->

<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block no-print">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb mt-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    
                    <li class="breadcrumb-item" aria-current="page">Booking Report</li>
                </ul>
            </div>
        </div>

        <div class="row align-items-center mt-2">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Booking Report</h5>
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
                        <div class="col-md-9 company-details">
                            <!-- Added col-8 for mobile -->
                            <h2 class="text-uppercase">{{ $eventData['company']['company_name'] ?? '' }}</h2>

                            <div class="row">
                                <div>
                                    <strong class="me-2">Address:</strong>
                                    {{ collect([
                                                $eventData['business_address']['business_address'] ?? null,
                                            $eventData['business_address']['business_city'] ?? null,
                                            $eventData['business_address']['business_state'] ?? null,
                                            $eventData['business_address']['business_country'] ?? null,
                                            $eventData['business_address']['business_pincode'] ?? null,
                               
                                            ])->filter()->implode(', ') }}

                                </div>

                                <div class="d-flex">
                                    <strong class="me-2">Email:</strong>

                                    <div>{{ $eventData['company']['email_id'] ?? '' }}</div>
                                </div>
                                <div><strong>Event No:</strong> {{ $eventData['event_id'] ?? '' }}</div>
                                <div>
                                    <strong class="me-2"> Date:</strong>
                                    <span id="invoice-date">
                                        {{ \Carbon\Carbon::parse($eventData['created_at'])->format('D, d-M-Y') ?? ''}}
                                    </span>
                                </div>
                                <!--<div>-->
                                <!--    <strong class="me-2">Due Date:</strong> <span id="due-date"></span>-->
                                <!--</div>-->

                                <div class="col-sm-6"></div>
                            </div>
                        </div>
                        <div class="col-md-3 text-end">
                            <div class="studio-logo">
                                <img src="{{ $baseUrl . '/storage/' . ($eventData['company']['logo_image'] ?? '') }}"
                                    alt="{{ $eventData['company']['company_name'] ?? '' }}"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
                                <div class="logo-fallback">
                                    <i class="fas fa-camera-retro"></i>
                                </div>
                            </div>

                            <div class="d-flex mt-3">
                                <div class="me-2">
                                    <strong>Phone:</strong>
                                </div>
                                <div>
                                    <div>{{ $eventData['company']['mobile_no'] ?? '' }}</div>
                                </div>
                            </div>
                            @if(!empty($eventData['company']['gst_no']))
                            <div class="d-flex">
                                <div class="me-2">
                                    <strong>GSTIN:</strong>
                                </div>
                                <div>
                                    <div>{{ $eventData['company']['gst_no'] }}</div>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="me-3">
                            <strong><u>Customer Name</u></strong>
                            <p>{{ $customerName ?? '' }}</p>
                        </div>
                        <div class="me-3">
                            <strong><u>Billing Address</u></strong>
                            <p>{{ $customerName ?? '' }}<br />{{ $customerAddress ?? '' }},
                                {{ $customerCity ?? '' }},{{ $customerState ?? '' }},{{ $customerPincode ?? '' }}
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="me-3">
                            <strong><u>Place of Supply</u></strong>
                            <p>
                                {{ collect([
                                      
                                            $eventData['business_address']['business_address'] ?? null,
                                            $eventData['business_address']['business_city'] ?? null,
                                            $eventData['business_address']['business_state'] ?? null,
                                            $eventData['business_address']['business_country'] ?? null,
                                            $eventData['business_address']['business_pincode'] ?? null,
                               


                                        ])->filter()->implode(', ') }}
                            </p>
                        </div>
                        <div class="me-3">
                            <strong><u>Currency</u></strong>
                            <p>Indian Rupee (INR)</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="me-3">
                            <strong><u>Additional Items</u></strong>
                            <p>
                                {{ !empty($eventData['album_name']['name']) ? 'Album Type - ' . $eventData['album_name']['name'] . ', ' : '' }}
                                {{ !empty($eventData['no_of_sheets']) ? 'No. of Sheets - ' . $eventData['no_of_sheets'] . ', ' : '' }}
                                {{ !empty($eventData['photo_print_no']) ? 'Photo Per Sheet - ' . $eventData['photo_print_no'] . ', ' : '' }}
                                {{ !empty($eventData['media_print_name']['name']) ? 'Media Print - ' . $eventData['media_print_name']['name'] . ', ' : '' }}
                                {{ !empty($eventData['no_of_photos']) ? 'No. of Photos - ' . $eventData['no_of_photos'] . ', ' : '' }}
                                {{ !empty($eventData['cover_type_name']['name']) ? 'Cover Type - ' . $eventData['cover_type_name']['name'] . ', ' : '' }}
                                {{ !empty($eventData['photo_print_size_name']['name']) ? 'Photo Print Size - ' . $eventData['photo_print_size_name']['name'] : '' }}
                                <br>
                                {{ !empty($eventData['post_prodction_remarks']) ? 'Remarks - ' . $eventData['post_prodction_remarks'] : '' }}
                            </p>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-4">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Sr. No.</th>
                        <th scope="col">DATE</th>
                        <th scope="col">EVENT</th>
                        <th scope="col">DESCRIPTION</th>
                        <th scope="col" class="text-end">AMOUNT (₹)</th>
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
                    @endphp
                    <tr style="text-align: justify;">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($ceremony['ceremony_start_date'])->format('D, d-M-Y') }}</td>
                        <td>{{ $ceremony['ceremony']['name'] ?? '' }}</td>
                        <td>{{ $bookingNames ?? '' }}</td>
                        <td class="text-end"></td>
                    </tr>
                    @endforeach

                    <tr class="total-row">
                        <td colspan="4" class="text-end"><strong>Total</strong></td>
                        <td class="text-end">{{ number_format($billAmount, 2) ?? '' }}</td>
                    </tr>
                    @if(!empty($discount))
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
                        <strong>Total Value in words:</strong>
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
                                return $result . ' Rupees Only' . ($points ? ' ' . $points : '' );
                                }
                                }
                                @endphp

                                <p>{{ convertToIndianCurrency($billAmount) ?? ''}}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- <div class="d-flex flex-column">
                                                                                          <div class="d-flex justify-content-between">
                                                                                            <div><strong>Taxable Amount:</strong></div>
                                                                                            <div>₹45,000.00</div>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between mb-2">
                                                                                            <div><strong>CGST (9%):</strong></div>
                                                                                            <div>₹4,050.00</div>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between mb-2">
                                                                                            <div><strong>SGST (9%):</strong></div>
                                                                                            <div>₹4,050.00</div>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between">
                                                                                            <div><strong>Grand Total:</strong></div>
                                                                                            <div>₹53,100.00</div>
                                                                                          </div>
                                                                                        </div> -->
                </div>
            </div>
        </div>

        <div class="row signature-line">
            <div class="col-md-6">
                <div class="mt-3">Signature </div>
                <div class="mt-2">Customer Name _______ </div>
                <div class="mt-2">Date _______ </div>

            </div>
            <div class="col-md-6 text-start" style="padding-left: 100px;">
                <div class="mt-3">Authorized Signature </div>
                <div class="mt-2">For  {{ $eventData['company']['company_name'] ?? '' }}</div>
                <div class="mt-2">Date _______ </div>
            </div>
        </div>

        <div class="no-print text-center mt-4">
            <button onclick="window.print()" class="btn btn-primary me-2">
                Print
            </button>
            <button onclick="downloadPDF()" class="btn btn-success">
                Download as PDF
            </button>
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

    function downloadPDF() {
        alert(
            "In a real implementation, this would generate a PDF version of the invoice."
        );
        // In a real implementation, you would use a library like jsPDF or html2pdf.js
        // Example:
        // const element = document.querySelector('.container');
        // html2pdf().from(element).save('Sankha-company-Invoice.pdf');
    }

    // Add watermark when printing
    window.addEventListener("beforeprint", () => {
        document.querySelector(".watermark").style.display = "block";
    });

    window.addEventListener("afterprint", () => {
        document.querySelector(".watermark").style.display = "none";
    });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->