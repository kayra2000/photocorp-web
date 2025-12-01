<!DOCTYPE html>
<html lang="en">

<head>

    <title>Indicorpit - Photography</title>
    <!-- [Meta] -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description"
        content="Able Pro is trending dashboard template made using Bootstrap 5 design framework. Able Pro is available in Bootstrap, React, CodeIgniter, Angular,  and .net Technologies.">
    <meta name="keywords"
        content="Bootstrap admin template, Dashboard UI Kit, Dashboard Template, Backend Panel, react dashboard, angular dashboard">
    <meta name="author" content="Phoenixcoded">
    <!-- <meta name="csrf-token" content="{{ csrf_token() }}"> -->


    <!-- [Favicon] icon -->

    <!-- Assuming assets folder is inside /admin -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link" />
    <link rel="icon" href="{{ asset('assets/images/crop_logo.png')}}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">



    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css')}}">
    <!-- [Feather Icons] https://feathericons.com -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css')}}">

    <!-- [Font Awesome Icons] https://fontawesome.com/icons -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css')}}">
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/material.css')}}">
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css')}}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css')}}">

    <link rel="stylesheet" href="{{ asset('assets/css/style1.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- Bootstrap and jQuery (Ensure this is included) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- For autocomplete -->
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <!--  -->
    <!-- Include SheetJS and jsPDF libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>



    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-14K1GBX9FG"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-14K1GBX9FG');
    </script>
    <!-- WiserNotify -->
    <script>
        !(function() {
            if (window.t4hto4) console.log('WiserNotify pixel installed multiple time in this page');
            else {
                window.t4hto4 = !0;
                var t = document,
                    e = window,
                    n = function() {
                        var e = t.createElement('script');
                        (e.type = 'text/javascript'),
                        (e.async = !0),
                        (e.src = 'https://pt.wisernotify.com/pixel.js?ti=1jclj6jkfc4hhry'),
                        document.body.appendChild(e);
                    };
                'complete' === t.readyState ? n() : window.attachEvent ? e.attachEvent('onload', n) : e.addEventListener('load', n, !1);
            }
        })();
    </script>
    <!-- Microsoft clarity -->
    <script type="text/javascript">
        (function(c, l, a, r, i, t, y) {
            c[a] =
                c[a] ||
                function() {
                    (c[a].q = c[a].q || []).push(arguments);
                };
            t = l.createElement(r);
            t.async = 1;
            t.src = 'https://www.clarity.ms/tag/' + i;
            y = l.getElementsByTagName(r)[0];
            y.parentNode.insertBefore(t, y);
        })(window, document, 'clarity', 'script', 'gkn6wuhrtb');
    </script>
    
    
<style>
  /* Apply styles only to this modal’s table */
  .remarks-table th, .remarks-table td {
    vertical-align: top;
  }

  /* Prevent wrapping for Created On and Created By columns */
  .remarks-table td:nth-child(1),
  .remarks-table th:nth-child(1),
  .remarks-table td:nth-child(2),
  .remarks-table th:nth-child(2) {
    white-space: nowrap;
  }

  /* Allow wrapping only in Remarks column */
  .remarks-table td:nth-child(3),
  .remarks-table th:nth-child(3) {
    word-break: break-word;
    overflow-wrap: break-word;
    white-space: normal;
  }

  /* Optional: prevent horizontal scroll in the modal */
  #remarksModal .table-responsive {
    overflow-x: hidden;
  }
  
  .service-checkbox{
    border: 1px solid black;
  }
</style>


    <style>
        /* Enhanced sticky table header styles */
        .table-container {
            max-height: 500px;
            overflow-y: auto;
            overflow-x: auto;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;

        }

        .customPersistTable {
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 0;

        }

        .customPersistTable thead {
            position: sticky;
            top: 0;
            z-index: 100;
            background-color: #fff;
        }

        .customPersistTable thead th {
            background-color: rgba(248, 249, 250, 0.95) !important;
            border: 1px solid #dee2e6;
            font-size: 13px;
            font-weight: 600;
            color: #262626;
            line-height: 1.2;
            padding: 8px 0.5rem;
            height: auto !important;
            min-height: 40px;
            vertical-align: middle;
            position: sticky;
            top: 0;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .customPersistTable tbody td {
            padding: 8px 0.5rem !important;
            border: 1px solid #e6e6e7;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.2;
            height: auto !important;
            min-height: 30px;
            vertical-align: middle;
        }

        .customPersistTable tbody tr {
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Filter dropdown positioning fix for sticky header */
        .filter-container {
            position: relative;
        }

        .filter-dropdown {
            position: absolute;
            z-index: 1050;
            display: none;
            min-width: 250px;
            padding: 10px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            max-height: 200px;
            overflow-y: auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .filter-dropdown.show {
            display: block;
        }

        /* Column dropdown positioning */
        .column-toggle-wrapper {
            position: relative;
            display: inline-block;
        }

        .column-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 1050;
            display: none;
            min-width: 200px;
            padding: 10px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            max-height: 300px;
            overflow-y: auto;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .column-dropdown.open {
            display: block;
        }

        .column-dropdown label {
            display: block;
            padding: 5px 10px;
            margin-bottom: 0;
            cursor: pointer;
        }

        .column-dropdown label:hover {
            background-color: #f8f9fa;
        }

        /* Filter styles */
        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .filter-icon {
            cursor: pointer;
            padding: 3px;
            margin-left: 5px;
            border-radius: 3px;
            transition: all 0.2s;
        }

        .filter-icon:hover {
            background-color: rgba(0, 0, 0, 0.1);
        }

        .filter-icon.active {
            color: #ffc107;
        }

        .filter-options {
            max-height: 200px;
            overflow-y: auto;
            margin: 10px 0;
        }

        .filter-option {
            padding: 5px 0;
        }

        .filter-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }

        /* Active filters display */
        #activeFilters {
            display: none;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 4px;
        }

        .filter-tag {
            display: inline-block;
            margin-right: 8px;
            margin-bottom: 8px;
            padding: 4px 8px;
            background-color: #e9ecef;
            border-radius: 4px;
            font-size: 0.9em;
        }

        .remove-filter {
            margin-left: 5px;
            cursor: pointer;
            color: #dc3545;
            font-weight: bold;
        }

        .remove-filter:hover {
            color: #a71e2a;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .table-container {
                max-height: 400px;
            }

            .customPersistTable thead th {
                font-size: 11px;
                padding: 6px 0.3rem;
            }

            .customPersistTable tbody td {
                font-size: 11px;
                padding: 6px 0.3rem !important;
            }
        }

        /* Hide columns functionality */
        .hidden {
            display: none !important;
        }

        /* Scroll indicators */
        .table-container::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .table-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        .table-container::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
    <style>
        #abc {
            display: none;
        }

        .remark-button i {
            display: inline !important;
            visibility: visible !important;
        }

        .view-option i {
            display: inline !important;
            visibility: visible !important;
        }

        .view-enquiry-ceremony-details i {
            display: inline !important;
            visibility: visible !important;
        }

        .view-quotation-ceremony-details i {
            display: inline !important;
            visibility: visible !important;
        }

        #crewTypePieChart {
            max-width: 200px;
            max-height: 200px;
        }

        #editorPieChart {
            max-width: 200px;
            max-height: 200px;
        }

        .pc-submenu {
            margin-left: 20px;
            padding-left: 10px;

        }

        .pc-submenu .pc-item {
            margin-top: 5px;
        }

        .pc-submenu .pc-link {
            display: flex;
            align-items: center;
            gap: 8px;
        }



        .card.second-card {
            background-color: white;
        }

        .container {
            width: 100%;
        }


        .container-design {
            /* background-color: #ecf5fe; */
            padding: 5px;
            border-radius: 10px;
        }

        .side-box {
            height: 100%;
        }

        .form-control.input-design {
            padding: 5px;
            border: 1px solid black;
        }

        label.fontweight {
            font-weight: 500;
        }



        .btn-style {
            background-color: #002c85;
            border-color: #002c85;
            border-radius: 10px;

        }


        .btn-style.active,
        .btn-style:hover {
            background-color: #4675d4 !important;
            border-color: #4675d4 !important;
            border-radius: 10px;
        }

        table thead th {
            background-color: #fae3d5 !important;
            color: #1b0b03 !important;
            border-color: #fae3d5;

        }

        table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table-responsive.show {
            display: block;
        }


        /* 
        .table {
            width: 100%;
            margin-bottom: 1rem;
            background-color: transparent;
            border-collapse: collapse;
            border-radius: 15px;
            overflow: hidden;
        } */

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #deb7aa;
        }

        /* .table {
            border-top-left-radius: 15px;
            border-bottom-left-radius: 0;
            border-top-right-radius: 15px;
            border-bottom-right-radius: 0;
            font-size: 11px;
        } */

        th {
            font-size: 12px !important;
        }

        .table tbody tr:hover {
            background-color: #cae1e9 !important;
        }

        .small-select {
            height: 30px;
            width: 45px;
            font-size: 14px;
            padding: 2px 5px;
            display: inline-flex;

        }

        .addBtn {
            margin-bottom: 5px;
            padding: 2px 5px;
        }

        .checkboxClass {
            margin-left: 25px;
        }

        .generated-row {
            padding-left: 32px;
        }

        .custom-checkbox:checked {
            background-color: #d35400;
            border-color: #d35400;
        }

        .crew-skill-btn {
            /* border-color: #d35400 !important; */
            border-radius: 10px;
            /* color: #d35400 !important; */
        }

        .crew-skill-btn.active,
        .crew-skill-btn:hover {
            /* background-color: #d35400 !important; */
            color: white !important;
            /* border-color: #d35400 !important; */
        }

        .add-more-btn-style:hover {
            background-color: #002c85 !important;
            border-color: #002c85 !important;
            color: white !important;
        }

        .add-more-btn-style {
            /* width: 80px; */
            font-size: 14px;
            padding: 5px;
            border-radius: 10px;
            border-color: #4b735e !important;
        }

        .cross-icon {
            width: 35px;
            font-size: 14px;
            padding: 2px;
            border-radius: 10px;
        }

        .actionButton {
            display: inline-block;
            width: 40px;
            text-align: center;
            color: #000;
            border-color: #f9fafb;
            padding: 5px;
            cursor: pointer;
        }

        .payment-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            color: #002c85;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 400px;
        }

        .f-c {
            border-radius: 5px;
            border: 1px solid #002c85;
            transition: border-color 0.3s;
            width: 50%;
        }


        .btn-add-payment {
            border-radius: 5px;
            background-color: #002c85;
            color: #fff;
            transition: background-color 0.3s;
        }

        .btn-add-payment:hover {
            background-color: #0056b3;
        }

        a {
            color: rgba(var(--bs-link-color-rgb), var(--bs-link-opacity, 1));
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }


        @media print {
            .no-print {
                display: none;
            }
        }

        .crew-row {
            background: #f3f5f7;
            margin-bottom: 0 !important;
            font-size: 14px;

        }

        .header-bg {
            background: #F1F1F1;
            background: linear-gradient(348deg, rgba(241, 241, 241, 0.24) 0%, rgba(230, 230, 230, 1) 55%);
            padding: 6px 10px;
            font-size: 10px;
        }

        .card-title-weight {
            font-weight: 500;
            font-size: 20px;
            color: #e58a00;
        }

        #crewImage,
        #crewDocs {
            display: block;
            visibility: visible;
        }

        .topbar-logo {
            max-height: 32px;
            border-radius: 4px;
            object-fit: contain;
        }

        .user-name {
            font-size: 16px;
        }

        .btn-style {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 9px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-style:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-outline-dark {
            border-radius: 10px;
            padding: 7px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline-dark:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<!-- header Start -->
@php
$eventData = $bookingReport ?? '';
//album_name info
$album_name = $eventData['album_name'] ?? '' ;

// Customer Info
$customer = $eventData['customer'] ?? '';
$customerName = $customer['customer_name'] ?? '';
$customerPhone = $customer['mobile_no'] ?? '';
$customerAddress = $customer['address'] ?? '';
$customerCity = $customer['city'] ?? '';
$customerState = $customer['state'] ?? '';
$customerPincode = $customer['pincode'] ?? '';
$customerEmail = $customer['customer_email'] ?? '';

// Event Info
$tudioname = $eventData['company']['company_name'] ?? '';
$eventId = $eventData['id'] ?? '';
$eventName = $eventData['event_name']['name'] ?? '';
$eventCharge = $eventData['event_name']['charges'] ?? 0;
$eventStatus = $eventData['event_status'] ?? '';
//$eventData = json_decode($eventData, true);

$eventCreatedAt = isset($eventData['created_at'])
    ? \Carbon\Carbon::parse($eventData['created_at'])->format('d-M-Y')
    : '';

$eventDueDate = isset($eventData['created_at'])
    ? \Carbon\Carbon::parse($eventData['created_at'])->addDays(7)->format('d-M-Y')
    : '';

// Financials
$billAmount = $eventData['bill_amount'] ?? 0;
$advancedTaken = $eventData['advanced_taken'] ?? 0;
$discount = $eventData['discount'] ?? 0;
$balanceAmount = $eventData['balance_amount'] ?? 0;


// Ceremony List
$ceremonies = $eventData['get_ceremony_data'] ?? []
@endphp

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


                <!-- Print With Header -->
                <button onclick="printWithHeader()" class="card-btn card-print">
                    <i class="fas fa-print"></i> Print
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
</script>
