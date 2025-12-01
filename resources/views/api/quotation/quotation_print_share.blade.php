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
<style>
  /* Ensure image and canvas take full width of container */
  .image-container {
    width: 100%;
    page-break-inside: avoid;
    margin-bottom: 15px;
  }

  .image-container img,
  .image-container canvas {
    width: 100% !important;
    max-width: 100% !important;
    height: auto !important;
    object-fit: contain;
    display: block;
    border-radius: 10px;
  }
.confirm-quotation-container {
  height: auto !important;       /* grow only as much as needed */
  min-height: 0 !important;      /* remove forced minimum height */
  padding-bottom: 0 !important;  /* remove extra space at bottom */
  margin-bottom: 0 !important;   /* avoid big gaps between blocks */
  overflow: visible !important;  /* make sure content is fully shown */
}
  #preProImagePlaceholder,
  #postProImagePlaceholder {
    width: 100%;
    max-width: 100%;
    height: auto;
    overflow: hidden;
    page-break-inside: avoid;
  }

  /* Adjust print media query */
  @media print {
    .image-container,
    #preProImagePlaceholder,
    #postProImagePlaceholder,
    #preProImagePlaceholder canvas,
    #postProImagePlaceholder canvas {
      width: 100% !important;
      max-width: 100% !important;
      height: auto !important;
      page-break-inside: avoid !important;
      display: block !important;
      visibility: visible !important;
    }
    .studio-header {
      page-break-before: auto; /* Changed to auto to allow content flow */
    }
    /*.first-page,*/
    /*.second-page,*/
    /*.third-page {*/
    /*  padding: 20px;*/
    /*  position: relative;*/
    /*  page-break-inside: avoid;*/
    /*}*/
    .post-pro-image-section {
      page-break-before: auto; /* Changed to auto */
    }
    /*.keep-together, .event-highlight, .studio-table, .section-header, .contact-section, .signature-section {*/
    /*  page-break-inside: avoid;*/
    /*}*/
    li {
      page-break-inside: avoid;
    }
    p, div {
      orphans: 3;
      widows: 3;
    }
  }

  /* Remove page-break-before from image containers */
  #preProImageContainer,
  #postProImageContainer {
    page-break-before: auto !important;
  }

  /* Make studio-header full width in print */
  @media print {
    .studio-header {
      flex-direction: row;
      align-items: center;
      text-align: left;
      margin-bottom: 20px;
    }
    .studio-logo {
      width: 20% !important;
      height: auto;
    }
    .studio-logo img {
      width: 100%;
      height: auto;
    }
  }

  /* Responsive */
  @media (max-width: 768px) {
    .action-buttons {
      flex-direction: column;
      align-items: center;
      gap: 10px;
    }

    .action-buttons > * {
      width: 200px;
      max-width: 90%;
    }

    .studio-header {
      flex-direction: column;
      gap: 20px;
      text-align: center;
    }

    .studio-header h1 {
      font-size: 2rem;
    }

    .main-title h2 {
      font-size: 1.8rem;
    }

    .info-cards {
      grid-template-columns: 1fr;
    }

    .equipment-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }

    .equipment-card {
      page-break-inside: avoid;
      border: 1px solid #ccc;
    }

    .action-buttons {
      flex-direction: column;
      align-items: center;
    }

    .action-btn {
      width: 200px;
      justify-content: center;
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
    border-left-color: #441a8f;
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

  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  .quotation-container {
    max-width: 1000px;
    margin: 0 auto;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    position: relative;
  }
  
  .quotation-container {
  height: auto;       /* let it grow with content */
  max-height: none;   /* remove any restriction */
  overflow: visible;  /* ensure text is not hidden */
  white-space: normal; /* wrap long text */
  word-break: break-word; /* prevent overflow from long words */
}

  .quotation-container::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
    z-index: 1;
  }

  .first-page,
  .second-page,
  .third-page {
    padding: 20px;
    position: relative;
  }

  .studio-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    padding-bottom: 15px;
    border-bottom: 3px solid transparent;
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%) bottom/100% 3px no-repeat;
  }

  .studio-header h1 {
    font-size: 1.5rem;
    font-weight: 700;
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: flex;
    align-items: center;
    gap: 15px;
    margin: 0;
  }

  .studio-logo {
    width: 20%;
    border-radius: 0px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
  }

  .studio-logo::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
    animation: shimmer 3s infinite;
  }

  @keyframes shimmer {
    0% {
      transform: translateX(-100%) translateY(-100%) rotate(45deg);
    }
    100% {
      transform: translateX(100%) translateY(100%) rotate(45deg);
    }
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

  .main-title {
    text-align: center;
    margin-bottom: 15px;
    padding: 15px;
    background: linear-gradient(90deg, rgb(6 104 135 / 11%) 0%, rgb(63 142 181 / 20%) 35%, rgb(50 108 120 / 23%) 100%);
    border-radius: 20px;
    border: 2px solid rgba(63, 142, 181, 0.2);
    position: relative;
    overflow: hidden;
  }

  .main-title::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    animation: slide 4s infinite;
  }

  @keyframes slide {
    0% { left: -100%; }
    100% { left: 100%; }
  }

  .main-title h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 10px;
    position: relative;
    z-index: 1;
  }

  .main-title p {
    font-size: 0.95rem;
    color: #7f8c8d;
    font-weight: 500;
    position: relative;
    z-index: 1;
    margin-bottom: 0px !important;
  }

  .info-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 15px;
    font-size: 13px;
  }

  .info-card {
    background: linear-gradient(90deg, rgb(6 104 135 / 11%) 0%, rgb(63 142 181 / 20%) 35%, rgb(50 108 120 / 23%) 100%);
    padding: 15px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .info-card p {
    margin-bottom: 10px;
  }

  .info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
  }

  .info-card:nth-child(2) {
    border-left-color: #4ecdc4;
  }

  .info-card div {
    display: flex;
    margin-bottom: 8px;
  }

  .info-card div span:first-child {
    width: 100px;
    font-weight: bold;
  }

  .info-card div span:last-child {
    flex: 1;
    margin-left: 20px;
  }

  .info-card h5 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 18px;
  }

  .event-highlight {
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
    color: white;
    padding: 15px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    margin-bottom: 15px;
  }

  .event-highlight h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 10px;
  }

  .event-highlight .price {
    font-size: 1.8rem;
    font-weight: 800;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
  }

  .studio-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    font-size: 13px;
  }

  .studio-table th {
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
    color: white !important;
    padding: 10px;
    font-weight: 700;
    text-align: left;
    font-size: 1rem !important;
  }

  .studio-table td {
    padding: 10px 20px;
    border-bottom: 1px solid #e9ecef;
  }

  .studio-table tr:hover {
    background: linear-gradient(90deg, rgba(2, 0, 36, 0.05) 0%, rgba(63, 142, 181, 0.05) 35%, rgba(50, 108, 120, 0.05) 100%);
  }

  .category-row {
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%) !important;
    font-weight: 600;
    color: #2c3e50;
    font-size: 1rem;
  }

  .category-row td {
    padding: 10px 20px;
    border-bottom: 2px solid #dee2e6;
  }

  .total-row {
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%) !important;
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
  }

  .total-row td {
    border: none;
  }

  .section-header {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c3e50;
    padding-bottom: 10px;
    border-bottom: 3px solid transparent;
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%) bottom/100% 3px no-repeat;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .styled-list {
    list-style: none;
    padding: 0;
    margin-bottom: 0;
  }

  .styled-list li {
    padding: 5px 0;
    position: relative;
    padding-left: 36px;
    font-weight: 500;
    font-size: 12px;
    color: #2c3e50;
    display: flex;
    transition: color 0.3s ease;
    align-items: center;
  }

  .styled-list li:hover {
    color: #ff6b6b;
  }

  .styled-list li::before {
    content: "ðŸ“¸";
    position: absolute;
    left: 0;
    font-size: 1.2rem;
  }

  .equipment-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 10px;
    margin-top: 20px;
    align-items: stretch;
  }

  .equipment-card {
    display: flex;
    flex-direction: column;
    background: #f9f9f9;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
    height: 100%;
  }

  .equipment-card:hover {
    transform: translateY(-5px);
  }

  .contact-section {
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
    color: white;
    padding: 15px;
    border-radius: 20px;
    margin-top: 15px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    font-size: 13px;
  }

  .contact-section h4 {
    color: white;
    margin-bottom: 20px;
    font-weight: 700;
    font-size: 25px;
  }

  .contact-section a {
    color: #a8e6cf;
    text-decoration: none;
    transition: color 0.3s ease;
  }

  .contact-section a:hover {
    color: white;
    text-decoration: underline;
  }

  .signature-section {
    margin-top: 20px;
    padding-top: 15px;
    border-top: 2px dashed #c6c7c9;
  }

  .client-signature-box {
    background: linear-gradient(90deg, rgb(6 104 135 / 11%) 0%, rgb(63 142 181 / 20%) 35%, rgb(50 108 120 / 23%) 100%);
    padding: 30px;
    border-radius: 15px;
    text-align: start;
    position: relative;
    overflow: hidden;
  }

  .studio-signature-box {
    background: linear-gradient(90deg, rgb(6 104 135 / 11%) 0%, rgb(63 142 181 / 20%) 35%, rgb(50 108 120 / 23%) 100%);
    padding: 30px;
    border-radius: 15px;
    text-align: end;
    position: relative;
    overflow: hidden;
  }

  .signature-box::before {
    content: "";
    position: absolute;
    bottom: 20px;
    left: 25%;
    transform: translateX(-50%);
    width: 200px;
    height: 2px;
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
  }

  .action-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin: 30px 0;
    flex-wrap: wrap;
  }

  .action-btn {
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
    color: white;
    border: none;
    padding: 15px 25px;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .action-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
  }

  .action-btn:nth-child(2) {
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
  }

  .action-btn:nth-child(3) {
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
  }

  .action-btn:nth-child(4) {
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
  }

  .action-btn:nth-child(5) {
    background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(63, 142, 181, 1) 35%, rgba(50, 108, 120, 1) 100%);
  }

  .page-break {
    page-break-before: always;
  }

  @media print {
    * {
      -webkit-print-color-adjust: exact !important;
      color-adjust: exact !important;
      print-color-adjust: exact !important;
    }
    @page {
      size: A4;
      margin: 15mm; /* Same margin for all sides */
      @top-left { content: none !important; }
      @top-center { content: none !important; }
      @top-right { content: none !important; }
      @bottom-left { content: none !important; }
      @bottom-center { content: none !important; }
      @bottom-right { content: none !important; }
      @left-middle { content: none !important; }
      @right-middle { content: none !important; }
      marks: none;
      padding: 0;
      orphans: 2;
      widows: 2;
    }
    body {
      margin: 0 !important;
    }
    .no-print {
      display: none !important;
    }
    .image-container,
    #preProImagePlaceholder,
    #postProImagePlaceholder,
    #preProImagePlaceholder canvas,
    #postProImagePlaceholder canvas {
      display: block !important;
      visibility: visible !important;
      max-width: 100%;
      height: auto;
      page-break-inside: avoid;
    }
    .studio-header {
      page-break-before: always;
    }
    .post-pro-image-section {
      page-break-before: always;
      flex-direction: column;
      gap: 20px;
      text-align: center;
    }
  }
</style>

<div class="container py-4">
  <div class="quotation-container confirm-quotation-container">
    <div class="first-page">
       <!-- Pre-Production Image -->
  
@isset($quotations['pre_pro_image'])
<div class="image-container" id="preProImageContainer">
    @php
        $preExt = pathinfo($quotations['pre_pro_image'], PATHINFO_EXTENSION);
        $preUrl = $baseUrl . '/storage/' . $quotations['pre_pro_image'];
    @endphp
    @if(in_array(strtolower($preExt), ['jpg', 'jpeg', 'png', 'webp', 'gif']))
        <img src="{{ $preUrl }}" alt="Pre Production Image" loading="lazy">
    @elseif(strtolower($preExt) === 'pdf')
        <div id="preProImagePlaceholder" class="pdf-loading">
            <div class="pdf-loading-message">Processing PDF...</div>
        </div>
    @endif
</div>
@endisset

      <div class="studio-header keep-together">
          @php
        $replacements = [
        '[studio name]' => $quotations['studio']['company_name'] ?? '',
        '[event name]' => $quotations['event_name']['name'] ?? '',
        '[customer name]' => $quotations['customer_name'] ?? '',
        ];

        $processedHeaderText = str_replace(
        array_keys($replacements),
        array_values($replacements),
        $quotations['header_text']
        );
        @endphp
        <h1>
          <i class="fas fa-camera"></i>
          Pricing Proposal
        </h1>
        <div class="studio-logo">
          <img src="{{ $baseUrl . '/storage/' . ($quotations['studio']['logo_image'] ?? '') }}"
            alt="Photo Studio Logo"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
          <div class="logo-fallback">
            <i class="fas fa-camera-retro"></i>
          </div>
        </div>
      </div>

      <div class="main-title  keep-together">
        <h2>{{ $quotations['studio']['company_name'] ?? '' }}</h2>
        <p>Premium Photography Solutions for Every Occasion</p>
      </div>

      <div class="info-cards">
        <div class="info-card">
          <h5><i class="fas fa-user-tie"></i> Studio Manager</h5>
          <div>
            <span>
              <div>Prepared by</div>
            </span>
            : <span>{{ $quotations['getUserName']['name'] ?? '' }}</span>
          </div>
          <div>
            <span>
              <div>Submitted by</div>
            </span>
            : <span>{{ $quotations['studio']['company_name'] ?? '' }}</span>
          </div>
        </div>
        <div class="info-card">
          <h5><i class="fas fa-calendar-alt"></i> Quote Details</h5>
          <div>
            <span>
              <div>Quotation Date</div>
            </span>
            : <span> {{ \Carbon\Carbon::parse($quotations['created_at'] ?? '')->format('d-m-Y') }}</span>
          </div>
          <div>
            <span>
              <div>Valid upto</div>
            </span>
            : <span>{{ \Carbon\Carbon::parse($quotations['created_at'] ?? '')->addDays(15)->format('d-m-Y') }}</span>
          </div>
        </div>
      </div>

      <div class="keep-together" style="
              background: linear-gradient(135deg, #7088ac1c, rgba(78, 205, 196, 0.1));
              padding: 15px;
              border-radius: 15px;
              margin-bottom: 15px;
            ">
        <p style="
                margin: 0;
                font-size: 1.1rem;
                font-weight: 500;
                color: #2c3e50;
              ">
        </p>
        <p style="
                margin: 15px 0;
                line-height: 1.6;
                color: #555;
                font-size: 12px;
              ">
          {!! $processedHeaderText ?? '' !!}
        </p>
      </div>

      @if(!empty($quotations['eventName']['name']))
      <div class="event-highlight keep-together">
        <h3><i class="fas fa-star"></i> {{ $quotations['eventName']['name'] ?? '' }}</h3>
        <div class="price">
          <i class="fa fa-inr" aria-hidden="true"></i>{{ number_format($quotations['charges'] ?? 0) }}
        </div> <!-- <p style="margin: 10px 0 0 0; font-size: 1rem; opacity: 0.9">
          Complete Photography Solution
        </p> -->
      </div>
      @endif



      @php $Total = 0; @endphp
      <div class="keep-together">

      <!-- Services Table -->
            @php $Total = 0; @endphp
            <table class="studio-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-church"></i> Ceremony</th>
                        <th><i class="fas fa-concierge-bell"></i> Services</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $groupedQuotations = collect($quotationsServices ?? [])->groupBy('ceremonyName');
                    @endphp
                    @foreach ($groupedQuotations as $ceremonyName => $services)
                        @php
                            $ceremonyTotal = $services->sum(function($service) {
                                return $service->total ?? 0;
                            });
                            $Total += $ceremonyTotal;
                        @endphp
                        <tr>
                            <td><i class="fas fa-star"></i> {{ $ceremonyName ?? 'Ceremony' }}</td>
                            <td>
                                @foreach ($services as $service)
                                    {{ $service->service_name ?? '' }}
                                    @if(!empty($service->qty))
                                        (Team Members: {{ $service->qty }})
                                    @endif
                                    <br>
                                @endforeach
                            </td>
                            <td class="text-end">
                                @foreach ($services as $service)
                                    @if (!empty($service->price))
                                        <i class="fa fa-inr" aria-hidden="true"></i>
                                        {{ number_format($service->total) }} <br>
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="2" class="text-start">
                            <strong><i class="fas fa-calculator"></i> Total Package Value:</strong>
                        </td>
                        <td class="text-end">
                            <strong>
                                <i class="fa fa-inr" aria-hidden="true"></i>
                                {{ number_format($quotations['charges'] ?? $Total) }}
                            </strong>
                        </td>
                    </tr>
                </tbody>
            </table>
      </div>
    </div>
    <div class="second-page">
      <div class="keep-together">
        <h4 class="section-header">
          <i class="fas fa-box"></i>
          Post Production Preferences
        </h4>
        <!-- Details -->
        <p class="mb-3" style="margin: 12px 0 0; font-size: 13px; color: #444; line-height: 1.6;">
          {!!
          (!empty($quotations['albumType']['name']) ? 'Album Type - <strong>' . $quotations['albumType']['name'] . '</strong>, ' : '') .
          (!empty($quotations['coverTypeName']['name']) ? 'Cover Type - <strong>' . $quotations['coverTypeName']['name'] . '</strong>, ' : '') .
          (!empty($quotations['mediaPrintName']['name']) ? 'Media Print - <strong>' . $quotations['mediaPrintName']['name'] . '</strong>, ' : '') .
          (!empty($quotations['no_of_sheets']) ? 'No. of Sheets - <strong>' . $quotations['no_of_sheets'] . '</strong>, ' : '') .
          (!empty($quotations['photo_print_no']) ? 'Photo Per Sheet - <strong>' . $quotations['photo_print_no'] . '</strong>, ' : '') .
          (!empty($quotations['no_of_photos']) ? 'No. of Photos - <strong>' . $quotations['no_of_photos'] . '</strong>, ' : '') .
          (!empty($quotations['photo_print_size_name']['name']) ? 'Photo Print Size - <strong>' . $quotations['photo_print_size_name']['name'] . '</strong>, ' : '').
          (!empty($quotations['highlight']) ? 'Highlight - <strong>' . $quotations['highlight'] . '</strong>, ' : '').
          (!empty($quotations['teaser']) ? 'Teaser - <strong>' . $quotations['teaser'] . '</strong>, ' : '').
          (!empty($quotations['full_movie']) ? 'Full Movie - <strong>' . $quotations['full_movie'] . '</strong>, ' : '').
          (!empty($quotations['reel']) ? 'Reel - <strong>' . $quotations['reel'] . '</strong>, ' : '').
          (!empty($quotations['e_invitation_card']) ? 'E Invitation Card - <strong>' . $quotations['e_invitation_card'] . '</strong>, ' : '').
          (!empty($quotations['pen_drive']) ? 'Pen Drive - <strong>' . $quotations['pen_drive'] . '</strong>' : '')
          !!}
          <br>
          {!! !empty($quotations['post_production_remarks']) ? '<strong>Remarks:</strong> ' . $quotations['post_production_remarks'] : '' !!}
        </p>

      </div>

      <div class="keep-together">
        <h4 class="section-header">
          <i class="fas fa-file-contract"></i>
          Terms & Conditions
        </h4>
        <div style="background: linear-gradient(135deg, rgba(255, 107, 107, 0.05), rgba(78, 205, 196, 0.05)); padding: 15px; border-radius: 15px; margin-bottom: 15px;">
          {!! $quotations['footer_text'] ?? '' !!}
        </div>
      </div>
    </div>
    <div class="third-page">
      <div class="contact-section keep-together">
        <h4>
          <i class="fas fa-phone" style="margin-right: 5px"></i> Get in
          Touch
        </h4>
        <div class="row">
          <div class="col-md-6">
            <p style="
                    margin-bottom: 15px;
                    font-size: 1.1rem;
                    font-weight: 600;
                  ">
              <i class="fas fa-camera" style="margin-right: 10px"></i>
              {{ $quotations['studio']['company_name'] ?? '' }}
            </p>
            <p style="margin-bottom: 10px">
              <i class="fas fa-phone" style="margin-right: 10px"></i>
              {{ $quotations['studio']['mobile_no'] ?? '' }}
            </p>
            @if(!empty($quotations['studio']['alt_mobile_no'] ?? ''))
            <p style="margin-bottom: 10px">
              <i class="fas fa-whatsapp" style="margin-right: 10px"></i>
              {{ $quotations['studio']['alt_mobile_no'] }}
            </p>
            @endif

            <p style="margin-bottom: 10px">
              <i class="fas fa-map-marker-alt" style="margin-right: 10px"></i>
              {{ $quotations['studio']['address'] ?? '' }},
              {{ $quotations['studio']['city'] ?? '' }}, {{ $quotations['studio']['state'] ?? '' }},{{ $quotations['studio']['pincode'] ?? '' }}
            </p>
          </div>
             <div class="col-md-6">
                       @if(!empty($quotations['studio']['email_id']))
                <p style="margin-bottom: 10px">
                    <i class="fas fa-envelope" style="margin-right: 10px"></i>
                    <a href="">
                        {{ $quotations['studio']['email_id'] }}
                    </a>
                </p>
            @endif
            
            @if(!empty($quotations['studio']['insta_link']))
                <p style="margin-bottom: 10px">
                    <i class="fab fa-instagram" style="margin-right: 10px"></i>
                    <a href="{{ $quotations['studio']['insta_link'] }}" target="_blank">
                        {{ $quotations['studio']['insta_link'] }}
                    </a>
                </p>
            @endif
            
            @if(!empty($quotations['studio']['website_link']))
                <p style="margin-bottom: 10px">
                    <i class="fas fa-globe" style="margin-right: 10px"></i>
                    <a href="{{ $quotations['studio']['website_link'] }}" target="_blank">
                        {{ $quotations['studio']['website_link'] }}
                    </a>
                </p>
            @endif
            
            
                        @if(!empty($quotations['studio']['facebook_link'] ?? ''))
                        <p style="margin-bottom: 0">
                          <i class="fab fa-facebook" style="margin-right: 10px"></i>
                          <a href="{{ $quotations['studio']['facebook_link'] ?? '' }}" target="_blank">{{ $quotations['studio']['facebook_link'] ?? '' }}</a>
                        </p>
                        @endif
          </div>
        </div>
      </div>

      <div class="signature-section keep-together">
        <div class="row d-flex">
          <div class="col-md-6 d-flex">
            <div class="client-signature-box flex-fill">
              <div class="mt-2">Signature </div>
              <div class="mt-2">Customer Name _________________ </div>
              <div class="mt-2">Date _________________ </div>
            </div>
          </div>
          <div class="col-md-6 ">
            <div class="studio-signature-box text-start">
              <div class="mt-2">Authorized Signature </div>
              <div class="mt-2">{{ $quotations['studio']['company_name'] ?? '' }}</div>
              <div class="mt-2">Date _________________ </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    
        <!-- Post-Production Images -->
   
@isset($quotations['post_pro_images'])
<div class="image-container" id="postProImageContainer">
    @php
        $postExt = pathinfo($quotations['post_pro_images'], PATHINFO_EXTENSION);
        $postUrl = $baseUrl . '/storage/' . $quotations['post_pro_images'];
    @endphp
    @if(in_array(strtolower($postExt), ['jpg', 'jpeg', 'png', 'webp', 'gif']))
        <img src="{{ $postUrl }}" alt="Post Production Image" loading="lazy">
    @elseif(strtolower($postExt) === 'pdf')
        <div id="postProImagePlaceholder" class="pdf-loading">
            <div class="pdf-loading-message">Processing PDF...</div>
        </div>
    @endif
</div>
@endisset

    <div class="action-buttons no-print pb-3">
      <!--<button onclick="window.history.back();" class="card-btn card-back">-->
      <!--  <i class="fas fa-arrow-left"></i>Back-->
      <!--</button>-->
      <button onclick="printQuotation()" class="card-btn card-print">
        <i class="fas fa-print"></i>Print
      </button>
      <!-- <button onclick="downloadPDF(this)" class="card-btn card-download">
        <i class="fas fa-download"></i>Download PDF
      </button> -->
      <!--<button onclick="emailQuotation()" class="card-btn card-email">-->
      <!--  <i class="fas fa-envelope"></i>Email-->
      <!--</button>-->
      <!--<button onclick="shareWhatsApp()" class="card-btn card-whatsapp">-->
      <!--  <i class="fab fa-whatsapp"></i>WhatsApp-->
      <!--</button>-->
    </div>
  </div>
</div>

<script>
  function printQuotation() {
    // Enhanced print function
    const actionButtons = document.querySelector(".no-print");
    if (actionButtons) {
      actionButtons.style.display = "none";
    }

    // Add print-specific class to body
    document.body.classList.add('printing');

    setTimeout(() => {
      window.print();
    }, 300); // Increased delay for better rendering

    setTimeout(() => {
      if (actionButtons) {
        actionButtons.style.display = "flex";
      }
      document.body.classList.remove('printing');
    }, 2000);
  }

  function downloadPDF() {
    printQuotation();
    alert(
      'Please select "Save as PDF" as your printer destination to download the PDF.'
    );
  }

  function emailQuotation() {
    const subject = encodeURIComponent("Photo Studio Service Quotation");
    const body = encodeURIComponent(
      "Please find attached the quotation for our photo studio services. We look forward to working with you!"
    );
    window.location.href = `mailto:?subject=${subject}&body=${body}`;
  }

  function shareWhatsApp() {
    const text = encodeURIComponent(
      "Check out our photo studio services quotation! Professional photography at competitive rates."
    );
    window.open(`https://wa.me/?text=${text}`, "_blank");
  }
</script>


<script src="{{ asset('assets/js/pdf.min.js') }}"></script>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = '{{ asset("assets/js/pdf.worker.min.js") }}';

 function renderPDFAsImage(pdfUrl, containerId, scale = 1.5) {
  const container = document.getElementById(containerId);
  if (!container) {
    console.error(`Container ${containerId} not found`);
    return;
  }
  container.innerHTML = '<div class="pdf-loading"><div class="pdf-loading-message">Loading PDF images...</div></div>';
  pdfjsLib.getDocument(pdfUrl).promise.then(pdf => {
    const numPages = pdf.numPages;
    container.innerHTML = '';
    const renderPromises = [];
    for (let pageNum = 1; pageNum <= numPages; pageNum++) {
      const pagePromise = pdf.getPage(pageNum).then(page => {
        const viewport = page.getViewport({ scale });
        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');

        // Ensure canvas fits within A4 height (approx 700px)
        const maxHeight = 700;
        const maxWidth = container.offsetWidth;
        const scaleFactor = Math.min(maxWidth / viewport.width, maxHeight / viewport.height);
        const scaledViewport = page.getViewport({ scale: scale * scaleFactor });

        canvas.width = scaledViewport.width;
        canvas.height = scaledViewport.height;
        canvas.style.marginBottom = '20px';
        canvas.style.borderRadius = '10px';
        canvas.style.width = '100%';
        canvas.style.height = 'auto';
        canvas.style.display = 'block';
        container.appendChild(canvas);
        return page.render({
          canvasContext: context,
          viewport: scaledViewport
        }).promise;
      });
      renderPromises.push(pagePromise);
    }
    return Promise.all(renderPromises);
  }).catch(error => {
    console.error('PDF processing error:', error);
    container.innerHTML = `
      <div class="pdf-error">
        <p><strong>Unable to display PDF</strong></p>
        <p>The PDF file could not be processed. Please check the file format.</p>
        <p><a href="${pdfUrl}" target="_blank">Click here to view the original file</a></p>
      </div>
    `;
  });
}
    document.addEventListener('DOMContentLoaded', () => {
         const media = {
    preProImage: JSON.parse('{!! json_encode(["url" => $quotations["pre_pro_image"] ?? null, "ext" => $preExt ?? null]) !!}'),
    postProImages: JSON.parse('{!! json_encode(["url" => $quotations["post_pro_images"] ?? null, "ext" => $postExt ?? null]) !!}')
     };

        // Process pre-production PDF
        if (media.preProImage?.url && media.preProImage.ext?.toLowerCase() === 'pdf') {
            renderPDFAsImage('{{ $baseUrl }}/storage/' + media.preProImage.url, 'preProImagePlaceholder');
        }

        // Process post-production PDF
        if (media.postProImages?.url && media.postProImages.ext?.toLowerCase() === 'pdf') {
            renderPDFAsImage('{{ $baseUrl }}/storage/' + media.postProImages.url, 'postProImagePlaceholder');
        }
    });
</script>

<!-- Footer Start -->
<!-- Footer End -->