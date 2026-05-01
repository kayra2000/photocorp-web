<!DOCTYPE html>
<html lang="en">

<head>

    <title>PhotoCorp - Photography</title>
    <!-- [Meta] -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description"
        content=".">
    <meta name="keywords"
        content="">
    <meta name="author" content="Phoenixcoded">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @if(!request()->routeIs('api.login') && !request()->routeIs('api.forgotPass'))
    <script>
        // Global Check: Redirect to login if JWT token is missing in session
        if (!"{{ session('jwt_token') }}") {
            window.location.href = "{{ route('api.login') }}";
        }
    </script>
    @endif


    <!-- [Favicon] icon -->

    <!-- Assuming assets folder is inside /admin -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link" />
    <link rel="icon" href="{{ asset('assets/images/logo_photo.png')}}" type="image/x-icon">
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

<body data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme_contrast="" data-pc-theme="light">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
