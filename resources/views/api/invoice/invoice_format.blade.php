<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- [ Header ] end -->

<!-- Content Wrapper. Contains page content -->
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

    /* page[size="A4"] {
        width: 100%;
        height: auto;
        margin: 0 auto;
    } */
    :root {
        --primary-color: #3498db;
        --secondary-color: #2980b9;
        --dark-color: #2c3e50;
        --light-color: #ecf0f1;
        --border-color: #bdc3c7;
        --success-color: #27ae60;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: #333;
        background-color: #f9f9f9;
    }

    .invoice-container {
        max-width: 800px;
        margin: 30px auto;
        padding: 20px;
        background: white;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }

    .invoice-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        border-bottom: 2px solid var(--border-color);
    }

    .company-logo {
        max-height: 50px;
        /* width: auto; */
    }

    .invoice-title {
        text-align: center;
        margin-bottom: 30px;
    }

    .invoice-title h2 {
        color: var(--primary-color);
        margin-bottom: 5px;
    }

    .invoice-title .underline {
        height: 3px;
        width: 100px;
        background: var(--primary-color);
        margin: 0 auto;
    }

    .details-section {
        display: flex;
        margin-bottom: 30px;
        font-size: 13px;
    }

    .company-details,
    .invoice-info {
        flex: 1;
        padding: 15px;
    }

    .company-details {
        border-right: 1px solid var(--border-color);
    }

    .detail-item {
        margin-bottom: 10px;
    }

    .detail-item i {
        color: var(--primary-color);
        width: 20px;
        text-align: center;
        margin-right: 8px;
    }

    .invoice-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid var(--border-color);
    }

    .invoice-table th {
        background-color: var(--primary-color);
        color: white;
        padding: 12px;
        text-align: left;
        border: 1px solid var(--border-color);
    }

    .invoice-table td {
        padding: 8px;
        border: 1px solid var(--border-color);
    }

    .invoice-table tr:nth-child(even) {
        background-color: #f8f9fa;
    }

    .totals-section {
        display: flex;
        justify-content: flex-end;
    }

    .totals-table {
        width: 300px;
        border-collapse: collapse;
    }

    .totals-table td {
        padding: 10px;
        border-bottom: 1px solid var(--border-color);
    }

    .totals-table tr:last-child td {
        border-bottom: none;

    }

    .amount-in-words {
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 5px;
        margin-bottom: 15px;
        margin-top: 15px;
        border-left: 4px solid var(--primary-color);
    }

    .footer-section {
        display: flex;
        justify-content: space-between;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }

    .signature-box {
        text-align: center;
        /* margin-top: 50px; */
    }

    .signature-line {
        width: 200px;
        border-top: 1px solid #000;
        margin: 0 auto;
        padding-top: 5px;
    }

    .action-buttons {
        text-align: center;
        margin-top: 30px;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        margin: 0 5px;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: var(--primary-color);
        color: white;
    }

    .btn-primary:hover {
        background-color: var(--secondary-color);
    }

    .btn-success {
        background-color: var(--success-color);
        color: white;
    }

    .btn-success:hover {
        background-color: #219653;
    }

    /* Print styles */
    @media print {
        body * {
            visibility: hidden;
        }

        .invoice-container,
        .invoice-container * {
            visibility: visible;
        }

        .invoice-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 20px;
            box-shadow: none;
        }

        .action-buttons {
            display: none;
        }

        @page {
            size: A4;
            margin: 0;
        }

        .invoice-table {
            border: 1px solid #bdc3c7 !important;
            /* Stronger border for printing */
        }

        .invoice-table th {
            border: 1px solid #bdc3c7 !important;
            -webkit-print-color-adjust: exact;
            /* Ensure background colors print */
            print-color-adjust: exact;
        }

        .invoice-table td {
            border: 1px solid #bdc3c7 !important;
        }
    }
</style>



<div class="invoice-container">
    <div class="invoice-header">
        <div>
            <img src="{{ $baseUrl . '/storage/' . ($invoicesFormat['studio']['logo_image'] ?? '') }}"
                alt="Company Logo"
                class="company-logo"
                onerror="this.style.display='none'">
        </div>
        <div>
            <h2>TAX INVOICE</h2>
            <div class="">
                <div class="detail-item">
                    <strong>Invoice No:</strong> {{ $invoicesFormat['invoice_no'] ?? '' }}
                </div>
                <div class="detail-item">
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($invoicesFormat['date'] ?? '')->format('d-m-Y') }}
                </div>
            </div>
        </div>
    </div>

    <div class="details-section">
        <div class="company-details">
            <div class="fw-bold fs-5">{{ strtoupper($invoicesFormat['studio']['company_name'] ?? '') }}</div>
            <div class="detail-item">
                <i class="fas fa-map-marker-alt"></i>
                <span>
                    {{ strtoupper($invoicesFormat['companyBillingAddress']['business_address'] ?? '') }},
                    {{ strtoupper($invoicesFormat['companyBillingAddress']['business_city'] ?? '') }},
                    {{ strtoupper($invoicesFormat['companyBillingAddress']['business_state'] ?? '') }},
                    {{ strtoupper($invoicesFormat['companyBillingAddress']['business_pincode'] ?? '') }}
                </span>
            </div>
            @if (($invoicesFormat['invoice_type'] ?? '') != 'Without GST')
            <div class="detail-item">
                <i class="fas fa-id-card"></i>
                <span>GSTIN: {{ strtoupper($invoicesFormat['companyBillingAddress']['gst_no'] ?? '') }}</span>
            </div>
            @endif
            <div class="detail-item">
                <i class="fas fa-phone"></i>
                <span>{{ $invoicesFormat['studio']['mobile_no'] ?? '' }}</span>
            </div>
            <div class="detail-item">
                <i class="fas fa-envelope"></i>
                <span>{{ $invoicesFormat['studio']['email_id'] ?? '' }}</span>
            </div>
        </div>

        <div class="invoice-info">
            <div class="fw-bold fs-5">Bill To</div>
            <div class="detail-item">
                <strong>{{ strtoupper($invoicesFormat['customer']['customer_name'] ?? '') }}</strong>
            </div>
            <div class="detail-item">
                <i class="fas fa-map-marker-alt"></i>
                <span>
                    {{ strtoupper($invoicesFormat['customer']['address'] ?? '') }},
                    {{ strtoupper($invoicesFormat['customer']['city'] ?? '') }},
                    {{ strtoupper($invoicesFormat['customer']['state'] ?? '') }},
                    {{ strtoupper($invoicesFormat['customer']['pincode'] ?? '') }}
                </span>
            </div>
            <div class="detail-item">
                <i class="fas fa-phone"></i>
                <span>{{ $invoicesFormat['customer']['mobile_no'] ?? '' }}</span>
            </div>
            <div class="detail-item">
                <i class="fas fa-envelope"></i>
                <span>{{ $invoicesFormat['customer']['customer_email'] ?? '' }}</span>
            </div>
        </div>
    </div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th>Item Description</th>
                <th>HSN Code</th>
                <th style="text-align: right;">Amount (₹)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding-left: 20px; font-weight: bold;">{{ $invoicesFormat['event']['eventName']['name'] ?? '' }}</td>
                <td></td>
                <td style="text-align: right;">{{ $invoicesFormat['amount'] ?? '' }}</td>
            </tr>

            @foreach ($invoicesService as $ceremony)
            <tr>
                <td colspan="3" style="padding-left: 20px; font-weight: bold;">
                    {{ $ceremony['ceremonyName'] ?? '' }}
                </td>
            </tr>

            @foreach ($ceremony['services'] as $service)
            <tr>
                <td style="padding-left: 40px;">{{ $service['serviceName'] ?? '' }}</td>
                <td>{{ $service['hsn'] ?? '' }}</td>
                <td style="text-align: right;"></td>
            </tr>
            @endforeach
            @endforeach
            @if (($invoicesFormat['invoice_type'] ?? '') != 'Without GST')
            <tr>
                <td></td>
                <td style="text-align: right;"><b>
                        @if ($invoicesFormat['sgst'] !='0.00')
                        SGST 9%<br>
                        CGST 9%
                        @else
                        IGST 18%
                        @endif
                    </b>

                </td>
                <td style="text-align: right;">
                    <b>
                        @if ($invoicesFormat['sgst'] !='0.00')
                        {{ $invoicesFormat['sgst'] }}<br>
                        {{ $invoicesFormat['cgst'] }}
                        @else
                        {{ $invoicesFormat['igst'] }}
                        @endif
                    </b>

                </td>
            </tr>

            <tr>
                <td></td>
                <td style="text-align: right;"><b>Total Tax</b></td>
                <td style="text-align: right;"><b>{{ $invoicesFormat['total_tax'] ?? '' }}</b></td>
            </tr>
            @endif

            <tr>
                <td></td>
                <td style="text-align: right;"><strong>Total Amount</strong></td>
                <td style="text-align: right;"><strong>{{ $invoicesFormat['total_amount'] ?? '' }}</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- <div class="totals-section">
        <table class="totals-table">
        
        </table>
    </div> -->

    <div class="amount-in-words">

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

                <p> <strong>Amount in words : </strong> {{ convertToIndianCurrency($invoicesFormat['total_amount']) ?? ''}}</p>

                {{-- <b>INR - Eleven Thousands
                                                Eight Hundred
                                                Only.
                                            </b> --}}
                @if (!empty($invoicesFormat['remarks']))
                <p><strong>Remarks :</strong> {{ $invoicesFormat['remarks'] ?? '' }}</p>
                @endif
    </div>

    <div class="footer-section">
        <div style="width: 60%;">
            <strong>Declaration:</strong>
            <p>We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.</p>
        </div>
        <div class="signature-box">
            <div class="mb-2">For {{ $invoicesFormat['studio']['company_name'] ?? '' }}</div>
            <p style="margin-bottom: 25px;">Authorized Signatory</p>
            <div class="signature-line"></div>
        </div>
    </div>



    <div class="action-buttons no-print pb-3">
        <button onclick="window.history.back();" class="card-btn card-back">
            <i class="fas fa-arrow-left"></i>Back
        </button>
        <button onclick="window.print()" class="card-btn card-print">
            <i class="fas fa-print"></i>Print
        </button>

        <button class="card-btn card-email">
            <i class="fas fa-envelope"></i>Email
        </button>
        <button onclick="shareWhatsApp()" class="card-btn card-whatsapp">
            <i class="fab fa-whatsapp"></i>WhatsApp
        </button>

    </div>
</div>




<script>
    function shareWhatsApp() {
        const text = encodeURIComponent(
            "Check out our photo studio services quotation! Professional photography at competitive rates."
        );
        window.open(`https://wa.me/?text=${text}`, "_blank");
    }
</script>
<script>
    $('#date').val(new Date().toJSON().slice(0, 10));
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->