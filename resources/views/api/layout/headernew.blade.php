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
    <!--     
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->
    <!-- Bootstrap and jQuery (Ensure this is included) -->
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js')}}"></script>
    <script src="{{ asset('assets/js/jquery.min.js')}}"></script>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js')}}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css')}}">

    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->

    <!-- For autocomplete -->
    <script src="{{ asset('assets/js/jquery-ui.min.js')}}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css')}}">

    <!-- <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script> -->
    <!-- <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css"> -->
    <!--  -->
    <!-- Include SheetJS and jsPDF libraries -->
    <script src="{{ asset('assets/js/xlsx.full.min.js')}}"></script>
    <script src="{{ asset('assets/js/jspdf.umd.min.js')}}"></script>
    <script src="{{ asset('assets/js/jspdf.plugin.autotable.min.js')}}"></script>

    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script> -->
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-14K1GBX9FG"></script>
    <script src="{{ asset('assets/js/chart.js')}}"></script>

    <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script> -->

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
        #abc {
            display: none;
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

        /* .heading-color {
            color: #c97d4b;

        } */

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



        .table {
            width: 100%;
            margin-bottom: 1rem;
            background-color: transparent;
            border-collapse: collapse;
            border-radius: 15px;
            overflow: hidden;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #deb7aa;
        }

        .table {
            border-top-left-radius: 15px;
            border-bottom-left-radius: 0;
            border-top-right-radius: 15px;
            border-bottom-right-radius: 0;
            font-size: 11px;
        }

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
            /* margin: 0px 10px; */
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
    </style>
</head>

<body data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme_contrast="" data-pc-theme="light">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>