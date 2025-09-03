<!-- header Start -->
@extends('api.layout.app')
@section('content')
<style>
    .fontweight {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 15px;
        font-size: 1.1rem;
    }

    .editor-container {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        overflow: hidden;
        background: white;
        transition: all 0.3s ease;
    }

    .editor-container:focus-within {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .editor-toolbar {
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        padding: 10px 15px;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .toolbar-btn {
        background: none;
        border: 1px solid #dee2e6;
        padding: 6px 10px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 14px;
        color: #495057;
    }

    .toolbar-btn:hover {
        background: #e9ecef;
        border-color: #adb5bd;
    }

    .toolbar-btn.active {
        background: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }

    .toolbar-divider {
        width: 1px;
        background: #dee2e6;
        margin: 0 5px;
    }

    .editor-content {
        min-height: 320px;
        padding: 15px;
        outline: none;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        line-height: 1.5;
        color: #212529;
    }

    .editor-content:empty:before {
        content: attr(data-placeholder);
        color: #6c757d;
        font-style: italic;
    }




    .form-section {
        margin-bottom: 25px;
    }

    .font-size-select {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 6px 8px;
        font-size: 14px;
        width: 60px;
    }

    /* Enhanced Color Picker Styles */
    .color-picker-container {
        position: relative;
        display: inline-block;
    }

    .color-picker-btn {
        width: 30px;
        height: 30px;
        border: 2px solid #dee2e6;
        border-radius: 6px;
        cursor: pointer;
        background: #000000;
        /* position: relative; */
        transition: all 0.2s ease;
        z-index: 9999;
    }

    .color-picker-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .color-picker-btn::after {
        content: '';
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-bottom: 6px solid #666;
    }

    .color-palette {
        position: absolute;
        /* top: 40px; */
        left: -70px;
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        min-width: 200px;
        display: none;
    }

    .color-palette.show {
        display: block !important;
    }

    .color-palette-header {
        font-size: 12px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .color-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 6px;
        margin-bottom: 12px;
        min-height: 60px;

    }

    .color-swatch {
        width: 24px;
        height: 24px;
        border-radius: 4px;
        cursor: pointer;
        border: 2px solid transparent;
        position: relative;
        transition: all 0.2s ease;
    }

    .color-swatch:hover {
        transform: scale(1.1);
        border-color: #0d6efd;
    }

    .color-swatch.selected {
        border-color: #0d6efd;
        box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25);
    }

    .color-swatch.transparent {
        background: linear-gradient(45deg, #ccc 25%, white 25%, white 75%, #ccc 75%, #ccc),
            linear-gradient(45deg, #ccc 25%, white 25%, white 75%, #ccc 75%, #ccc);
        background-size: 8px 8px;
        background-position: 0 0, 4px 4px;
    }

    .color-swatch.transparent::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 2px;
        height: 16px;
        background: #dc3545;
        transform: translate(-50%, -50%) rotate(45deg);
    }

    .custom-color-section {
        border-top: 1px solid #dee2e6;
        padding-top: 0px;
        margin-top: 12px;
    }

    .custom-color-input {
        width: 100%;
        height: 30px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        cursor: pointer;
    }

    .color-preview {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
        font-size: 12px;
        color: #6c757d;
    }

    .color-preview-box {
        width: 16px;
        height: 16px;
        border: 1px solid #dee2e6;
        border-radius: 3px;
    }

    .reference-label {
        margin-left: 20rem;
    }

    @media (max-width: 400px) {
        .reference-label {
            margin-left: 6rem;
        }
    }

    @media (max-width: 768px) {
        .reference-label {
            margin-left: 0rem;
        }
    }
</style>

<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Quotation</li>
                    <li class="breadcrumb-item" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-2 text-primary">Quotation {{ $breadcrumbTitle }}</h5>

            </div>

            <div class="col-md-4  d-flex justify-content-center">
                <div class="total-enquiry-badge bg-light p-2 rounded">
                    <span class="fw-medium"></span>
                    <span class="badge bg-primary ms-2" id="totalCount"></span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex justify-content-end align-items-center gap-2">

                </div>

            </div>
        </div>
        @include('api.layout.alerts')

        <div class="row">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <div class="card first-card">
                    <div class="card second-card">
                        <div class="card-body">
                            <form id="quotationForm" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <input type="hidden" name="header_text" id="headerTextInput">
                                    <input type="hidden" name="footer_text" id="footerTextInput">

                                    <div class="col-12 ">
                                        <div class="container-design">
                                            <div class="row align-items-center px-3 pb-3">
                                                <!-- Customer ID -->
                                                <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                                                    <label for="customer_id" class="col-form-label fontweight">Customer ID</label>
                                                    <!-- Display field -->

                                                    <input type="text" id="customer_display_id" class="form-control input-design" placeholder="Customer ID" value="{{ $enquiry['customer']['customer_id']  ?? '' }}">
                                                    <!-- Hidden actual DB ID -->

                                                    <input type="hidden" name="customer_id" id="customer_id" value="{{ $enquiry['customer']['id']  ??  '' }}">

                                                    <!-- if it is with enquire id -->
                                                    <input type="hidden" name="enquiry_id" id="enquiry_id" value="{{ $enquiry['id'] ?? '' }}">
                                                </div>
                                                <small id="customerNotFoundMsg" class="text-danger" style="display: none;">
                                                    Customer not found.
                                                </small>
                                                <!-- Customer Name -->
                                                <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                                                    <label for="customer_name" class="col-form-label fontweight">Customer Name*</label>
                                                    <input type="text" name="customer_name" class="form-control input-design" id="customer_name"
                                                        placeholder="Name" autocomplete="off" required value="{{ $enquiry['customer']['customer_name'] ?? ($enquiry['lead']['name'] ?? '') }}">
                                                </div>


                                                <!-- Mobile Number -->
                                                <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                                                    <label for="customer_phone" class="col-form-label fontweight">Mobile No.*</label>
                                                    <input type="text" name="customer_phone" class="form-control input-design validate-numeric" id="customer_phone" maxlength="10"
                                                        placeholder="Mobile No." autocomplete="off" required value="{{ $enquiry['customer']['mobile_no'] ?? ($enquiry['lead']['mobile_no'] ?? '') }}">
                                                </div>




                                                <!-- Email ID -->
                                                <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                                                    <label for="customer_email" class="col-form-label fontweight">Email ID</label>
                                                    <input type="text" name="customer_email" class="form-control input-design" id="customer_email"
                                                        placeholder="Email ID" autocomplete="off" value="{{ $enquiry['customer']['customer_email'] ?? ($enquiry['lead']['email_id'] ?? '') }}">
                                                </div>


                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="container-design">
                                            <div class="row align-items-center px-3 pb-3">
                                                <!-- Quotation Format Label + Dropdown -->
                                                <div class="col-md-6 col-12 d-flex align-items-center">
                                                    <!-- Label with fixed width to keep in line -->
                                                    <label class="col-form-label me-3 fontweight"
                                                        style="min-width: 150px;">Quotation Valid Date*</label>
                                                    <input type="date" name="quotation_valid_date"
                                                        class="form-control input-design" style="width: 250px;"
                                                        id="quotation_valid_date" placeholder="Quotation Valid Date"
                                                        autocomplete="off" required
                                                        value="{{ $enquiry['quotation_valid_date']?? \Carbon\Carbon::now()->addDays(30)->format('Y-m-d') }}">
                                                </div>


                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="container-design">
                                            <!-- Quotation Format & Studio Billing Address -->
                                            <div class="row align-items-center mb-3">
                                                <!-- Quotation Format Label + Dropdown -->
                                                <div class="col-md-6 col-12 d-flex align-items-center">
                                                    <!-- Label with fixed width to keep in line -->
                                                    <label class="col-form-label me-3 fontweight" style="min-width: 150px;">Quotation Title*</label>

                                                    <!-- Select box with controlled width -->
                                                    <select class="form-control input-design" style="width: 250px;" name="title" id="quotationTitleSelect" required>
                                                        <option value="" selected>Select </option>
                                                        @foreach($quotationFormat as $qt)
                                                        <option value="{{ $qt['id'] }}">{{ $qt['title'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>


                                                <!-- Studio Billing Address + Radios -->
                                                <div class="col-md-6 col-12 d-flex align-items-center flex-wrap gap-3 mt-2 mt-md-0">
                                                    <!-- Label aligned with radios -->
                                                    <label class="col-form-label me-3 mb-0 fontweight" style="min-width: 160px;">Studio Billing Address*</label>

                                                    @foreach($quotationAddressResponse as $index => $address)
                                                    @php
                                                    $fullAddress = ($address['business_address'] ?? '') .
                                                    (!empty($address['business_city']) ? ", {$address['business_city']}" : '') .
                                                    (!empty($address['business_state']) ? ", {$address['business_state']}" : '') .
                                                    (!empty($address['business_pincode']) ? " - {$address['business_pincode']}" : '');

                                                    $gstInfo = !empty($address['gst_no']) ? "GST - {$address['gst_no']}" : "Without GST";
                                                    $tooltipHtml = $fullAddress . "<br>" . $gstInfo;
                                                    @endphp

                                                    <div class="form-check position-relative"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-placement="top"
                                                        data-bs-html="true"
                                                        title="{!! $tooltipHtml !!}">

                                                        <input class="form-check-input address-radio"
                                                            type="radio"
                                                            name="com_business_address_id"
                                                            id="quotationAddressRadio{{ $index }}"
                                                            value="{{ $address['id'] ?? '' }}"
                                                            {{ $index === 0 ? 'checked' : '' }}>

                                                        <label class="form-check-label fw-semibold" for="quotationAddressRadio{{ $index }}">
                                                            {{ $address['address_title'] ?? '' }}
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
                                                });
                                            </script>


                                            <div class="row">

                                                <!-- Header Editor -->
                                                <div class="col-md-6 form-section">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <label class="col-form-label fontweight mb-0 d-flex align-items-center">
                                                            <i class="fas fa-align-left me-2"></i> Body
                                                        </label>
                                                        <label class="col-form-label fontweight reference-label mb-0 d-flex align-items-center"
                                                            data-bs-toggle="modal" data-bs-target="#referenceModal"
                                                            style="cursor: pointer; white-space: nowrap;margin-left:3px;">
                                                            <i class="fas fa-link me-1 text-dark"></i> Reference Code
                                                        </label>
                                                    </div>
                                                    <div class="editor-container">
                                                        <div class="editor-toolbar">
                                                            <button type="button" class="toolbar-btn" data-command="bold"
                                                                data-editor="header">
                                                                <i class="fas fa-bold"></i>
                                                            </button>
                                                            <button type="button" class="toolbar-btn" data-command="italic"
                                                                data-editor="header">
                                                                <i class="fas fa-italic"></i>
                                                            </button>
                                                            <button type="button" class="toolbar-btn" data-command="underline"
                                                                data-editor="header">
                                                                <i class="fas fa-underline"></i>
                                                            </button>
                                                            <div class="toolbar-divider"></div>
                                                            <button type="button" class="toolbar-btn" data-command="justifyLeft"
                                                                data-editor="header">
                                                                <i class="fas fa-align-left"></i>
                                                            </button>
                                                            <button type="button" class="toolbar-btn"
                                                                data-command="justifyCenter" data-editor="header">
                                                                <i class="fas fa-align-center"></i>
                                                            </button>
                                                            <button type="button" class="toolbar-btn"
                                                                data-command="justifyRight" data-editor="header">
                                                                <i class="fas fa-align-right"></i>
                                                            </button>
                                                            <div class="toolbar-divider"></div>
                                                            <select class="font-size-select" data-editor="header"
                                                                data-command="fontSize">
                                                                <option value="1">10px</option>
                                                                <option value="2">13px</option>
                                                                <option value="3" selected>16px</option>
                                                                <option value="4">18px</option>
                                                                <option value="5">24px</option>
                                                                <option value="6">32px</option>
                                                                <option value="7">48px</option>
                                                            </select>



                                                            <div class="color-picker-container">
                                                                <div class="color-picker-btn" id="headerColorBtn"></div>
                                                                <div class="color-palette" id="headerColorPalette">
                                                                    <div class="color-palette-header">Theme Colors</div>
                                                                    <div class="color-grid" id="headerThemeColors"></div>

                                                                    <div class="color-palette-header">Standard Colors</div>
                                                                    <div class="color-grid" id="headerStandardColors"></div>

                                                                    <div class="custom-color-section">
                                                                        <div class="color-palette-header">Custom Color</div>
                                                                        <input type="color" class="custom-color-input" id="headerCustomColor" value="#000000">
                                                                        <div class="color-preview">
                                                                            <div class="color-preview-box" id="headerColorPreview"></div>
                                                                            <span id="headerColorValue">#000000</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                        </div>
                                                        <div class="editor-content" contenteditable="true"
                                                            data-placeholder="Enter Body content..." id="headerEditor"></div>
                                                    </div>
                                                </div>

                                                <!-- Footer Editor -->
                                                <div class="col-md-6 form-section">
                                                    <label class="col-form-label fontweight">
                                                        <i class="fas fa-file-contract me-2"></i> Terms & Conditions
                                                    </label>
                                                    <div class="editor-container">
                                                        <div class="editor-toolbar">
                                                            <button type="button" class="toolbar-btn" data-command="bold"
                                                                data-editor="footer">
                                                                <i class="fas fa-bold"></i>
                                                            </button>
                                                            <button type="button" class="toolbar-btn" data-command="italic"
                                                                data-editor="footer">
                                                                <i class="fas fa-italic"></i>
                                                            </button>
                                                            <button type="button" class="toolbar-btn" data-command="underline"
                                                                data-editor="footer">
                                                                <i class="fas fa-underline"></i>
                                                            </button>
                                                            <div class="toolbar-divider"></div>
                                                            <button type="button" class="toolbar-btn" data-command="justifyLeft"
                                                                data-editor="footer">
                                                                <i class="fas fa-align-left"></i>
                                                            </button>
                                                            <button type="button" class="toolbar-btn"
                                                                data-command="justifyCenter" data-editor="footer">
                                                                <i class="fas fa-align-center"></i>
                                                            </button>
                                                            <button type="button" class="toolbar-btn"
                                                                data-command="justifyRight" data-editor="footer">
                                                                <i class="fas fa-align-right"></i>
                                                            </button>
                                                            <div class="toolbar-divider"></div>
                                                            <select class="font-size-select" data-editor="footer"
                                                                data-command="fontSize">
                                                                <option value="1">10px</option>
                                                                <option value="2">13px</option>
                                                                <option value="3" selected>16px</option>
                                                                <option value="4">18px</option>
                                                                <option value="5">24px</option>
                                                                <option value="6">32px</option>
                                                                <option value="7">48px</option>
                                                            </select>




                                                            <div class="color-picker-container">
                                                                <div class="color-picker-btn" id="footerColorBtn"></div>
                                                                <div class="color-palette" id="footerColorPalette">
                                                                    <div class="color-palette-header">Theme Colors</div>
                                                                    <div class="color-grid" id="footerThemeColors"></div>

                                                                    <div class="color-palette-header">Standard Colors</div>
                                                                    <div class="color-grid" id="footerStandardColors"></div>

                                                                    <div class="custom-color-section">
                                                                        <div class="color-palette-header">Custom Color</div>
                                                                        <input type="color" class="custom-color-input" id="footerCustomColor" value="#000000">
                                                                        <div class="color-preview">
                                                                            <div class="color-preview-box" id="footerColorPreview"></div>
                                                                            <span id="footerColorValue">#000000</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="editor-content" contenteditable="true"
                                                            data-placeholder="Enter Terms & Conditions content..." id="footerEditor"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>

                                <div class="row">
                                    <div class="col-md-12 mb-3 col-sm-12 col-lg-12">
                                        <div class="container-design ">
                                            <div class="row d-flex align-items-center m-2">
                                                <div class="col-md-4 col-sm-4 col-lg-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input event_type" type="radio"
                                                            name="quotation_type" id="event" value="Event" checked>
                                                        <label class="fontweight" for="event">Event</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4 col-lg-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input event_type" type="radio"
                                                            name="quotation_type" id="ceremony" value="Ceremony">
                                                        <label class="fontweight"
                                                            for="ceremony">Ceremony</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4 col-lg-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input event_type" type="radio"
                                                            name="quotation_type" id="package" value="Package">
                                                        <label class="fontweight"
                                                            for="package">Package</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4 col-lg-4" id="packageRadio">
                                                    <!-- Package Name -->
                                                    <select class="form-control input-design" name="packageName" id="packageNameDropdown">
                                                        <option value="" disabled selected>Select Package</option>
                                                        @foreach($allPackages as $pkg)
                                                        <option value="{{ $pkg['package_name'] }}" data-type="{{ $pkg['package_type'] }}">
                                                            {{ $pkg['package_name'] }} - {{ ucfirst($pkg['package_type']) }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Package Radio Section Start-->
                                            <!-- <div class="row align-items-center px-3 mt-4" id="packageRadio"> -->
                                            <input type="hidden" name="company_id" value="{{ $company_id }}">
                                            <input type="hidden" name="q_id" id="q_id" value="{{$max_quotation_id}}">

                                            <div class="row mt-4" id="packageDetails"
                                                style="display:none;">
                                                <div class="col-12">
                                                    <!-- <h5>Package Details</h5> -->
                                                    <div id="packageContent" class="mt-4">
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- </div> -->
                                            <!-- Event and Charges Section -->
                                            <div class="row" id="eventRadio">
                                                <!-- Headings Section -->
                                                <div class="col-12">
                                                    <div class="table-responsive">
                                                        <!-- Event and Charges Section -->
                                                        <div class="col-12">
                                                            <div class="row d-flex align-items-center m-3">
                                                                <input type="hidden" name="company_id" id="company_id" value="1">
                                                                <input type="hidden" name="q_id" id="company_id" value="{{$max_quotation_id}}">
                                                                <div class="col-md-2 col-12 col-form-label">
                                                                    <label class="fontweight"
                                                                        for="event_name">Event Name</label>
                                                                </div>
                                                                <div class="col-md-2 col-12">
                                                                    <select class="form-control input-design" id="event_name" name="event_name">
                                                                        <option value="">Select Event</option>

                                                                        @foreach($events as $event)
                                                                        <option value="{{ $event['id'] }}"
                                                                            data-charges="{{ $event['charges'] ?? '' }}"
                                                                            {{ isset($enquiry['event_id']) && $enquiry['event_id'] == $event['id'] ? 'selected' : '' }}>
                                                                            {{ $event['name'] }}
                                                                        </option>
                                                                        @endforeach
                                                                    </select>

                                                                </div>
                                                                <div class="col-md-2 col-12 col-form-label">
                                                                    <label class="fontweight"
                                                                        for="Charges">Charges</label>
                                                                </div>
                                                                <div class="col-md-2 col-12">
                                                                    <input type="text"
                                                                        class="form-control input-design validate-numeric"
                                                                        id="charges" name="charges" placeholder="Charges">
                                                                </div>
                                                                <div class="col-md-2 col-12 col-form-label">
                                                                    <label class="fontweight" for="remarks">Remarks</label>
                                                                </div>
                                                                <div class="col-md-2 col-12">
                                                                    <input type="text" class="form-control input-design" id="remarks" name="remarks" placeholder="Remarks">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <table class="table mt-4">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">Ceremony Name</th>
                                                                <th scope="col">Service Name</th>
                                                                <th scope="col">Team Members</th>
                                                                <th scope="col" class="text-center">
                                                                    Action
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="servicesTableBody">
                                                            @php
                                                            $selectedCeremonies = $selectedCeremonies ?? [];
                                                            @endphp
                                                            <tr class="ceremony-row" data-ceremony-id="ceremony-0">
                                                                <td>
                                                                    <select class="form-control input-design" id="ceremony-0" name="ceremony_name[]">
                                                                        <option value="" disabled selected>Select Ceremony</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control input-design" name="services[]">
                                                                        <option value="" disabled selected>Select Service</option>
                                                                        @foreach($services as $service)
                                                                        <option value="{{ $service['id']}}">
                                                                            {{ $service['name']}}
                                                                        </option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="qty[]" class="form-control input-design validate-numeric" placeholder="Enter Team Members">
                                                                </td>
                                                                <td>
                                                                    <!-- Add Service Button -->
                                                                    <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                                                    <!-- Remove Service Button -->
                                                                    <button type="button" class="btn btn-sm btn-outline-danger  remove-btn">×</button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                        <!-- JSON DATA FOR JAVASCRIPT -->
                                                        <span id="services-data" style="display:none;">@json($services)</span>
                                                        <span id="ceremony-data" style="display:none;">@json($ceremoniesData)</span>
                                                    </table>
                                                </div>
                                                <div class="text-left">
                                                    <button type="button" id="addMoreBtn1"
                                                        class="btn btn-outline-primary add-more-btn add-more-btn-style btn-sm">Add Ceremony
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row mt-4" id="ceremonyRadio" style="display: none;">
                                                <div class="col-12">
                                                    <div class="table-responsive">
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col">Ceremony Name</th>
                                                                    <th scope="col">Service Name</th>
                                                                    <th scope="col">Price</th>
                                                                    <th scope="col">Quantity</th>
                                                                    <th scope="col">Total</th>
                                                                    <th scope="col" class="text-center">
                                                                        Action
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="ceremonyTableBody">
                                                                <tr class="ceremony-row" data-ceremony-id="ceremony-0">
                                                                    <td>
                                                                        <select class="form-control input-design" name="ceremony_name[]">
                                                                            <option value="" disabled selected>Select Ceremony</option>
                                                                            @foreach($ceremoniesData as $ceremony)
                                                                            <option value="{{ $ceremony['id']}}">
                                                                                {{ $ceremony['name']}}
                                                                            </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <select class="form-control input-design service-select" name="services[]">
                                                                            <option value="" disabled selected>Select Service</option>
                                                                            @foreach($services as $service)
                                                                            <option value="{{ $service['id']}}" data-prices="{{ $service['charges'] ?? '' }}">
                                                                                {{ $service['name']}}
                                                                            </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="price[]"
                                                                            class="form-control input-design validate-numeric price-input"
                                                                            placeholder="Enter Price">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="qty[]"
                                                                            class="form-control input-design validate-numeric qty-input"
                                                                            placeholder="Enter Quantity">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="total[]"
                                                                            class="form-control input-design total-input validate-numeric"
                                                                            placeholder="Enter Total">
                                                                    </td>
                                                                    <td>
                                                                        <button class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                                                        <button class="btn btn-sm btn-outline-danger remove-btn">×</button>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <th scope="col" class="fs-5 text-end"> Grand
                                                                    Total :
                                                                </th>
                                                                <td><input type="text" name="grand_total"
                                                                        id="grandTotal"
                                                                        class="form-control input-design validate-numeric"
                                                                        readonly></td>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="text-left">
                                                    <button type="button" id="addMoreBtn2"
                                                        class="btn btn-outline-primary add-more-btn add-more-btn-style btn-sm">Add Ceremony</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- post producntion section  -->
                                <!-- Post Production Preferences Section -->
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="container-design">
                                            <div class="p-3 pb-0">
                                                <label class="form-check-label fs-5 mx-2 fw-bold fontweight">
                                                    Post Production Preferences
                                                </label>
                                            </div>
                                            <div class="row align-items-center px-3" id="postProductionPrefer">

                                                <!-- Album Type -->
                                                <label for="album_type" class="mb-2 mt-3 col-md-2 col-form-label fontweight">Album Type</label>
                                                <div class="mb-2 mt-3 col-md-2">
                                                    <select class="form-control input-design" name="album_type" id="albumType">
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach($albumtypesData as $album)
                                                        <option value="{{ $album['id'] }}">{{ $album['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- No. of Sheets -->
                                                <label for="no_of_sheets" class="mb-2 mt-3 col-md-2 col-form-label fontweight">No. of Sheets</label>
                                                <div class="mb-2 mt-3 col-md-2">
                                                    <input type="text" name="no_of_sheets" class="form-control input-design validate-numeric" id="no_of_sheets" placeholder="No. of Sheets">
                                                </div>

                                                <!-- Photo Per Sheet. -->
                                                <label for="photo_print_no" class="mb-2 mt-3 col-md-2 col-form-label fontweight">Photo Per Sheet</label>
                                                <div class="mb-2 mt-3 col-md-2">
                                                    <input type="text" name="photo_print_no" class="form-control input-design validate-numeric" id="photo_print_no" placeholder="Photo Per Sheet">
                                                </div>

                                                <!-- Media Print -->
                                                <label for="media_print" class="mb-2 col-md-2 col-form-label fontweight">Media Print</label>
                                                <div class="mb-2 col-md-2">
                                                    <select class="form-control input-design" name="media_print" id="mediaPrint">
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach($mediaprintsData as $media)
                                                        <option value="{{ $media['id'] }}">{{ $media['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- No. of Photos -->
                                                <label for="no_of_photos" class="mb-2 col-md-2 col-form-label fontweight">No. of Photos</label>
                                                <div class="mb-2 col-md-2">
                                                    <input type="text" name="no_of_photos" class="form-control input-design validate-numeric" id="no_of_photos" placeholder="No. of Photos">
                                                </div>



                                                <!-- Cover Type -->
                                                <label for="cover_type" class="col-md-2 col-form-label fontweight">Cover Type</label>
                                                <div class="col-md-2">
                                                    <select class="form-control input-design" name="cover_type" id="coverType">
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach($covertypesData as $cover)
                                                        <option value="{{ $cover['id'] }}">{{ $cover['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Photo Print Size -->
                                                <label for="photo_print_size" class="col-md-2 col-form-label fontweight">Photo Print Size</label>
                                                <div class="col-md-2">
                                                    <select class="form-control input-design" name="photo_print_size" id="photo_print_size">
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach($photoprint_sizeData as $photo)
                                                        <option value="{{ $photo['id'] }}">{{ $photo['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Remarks -->
                                                <label for="post_production_remarks" class="mb-2 col-md-2 col-form-label fontweight">Remarks</label>
                                                <div class="mb-2 col-md-2">
                                                    <input type="text" name="post_production_remarks" class="form-control input-design" id="post_production_remarks" placeholder="Remarks">
                                                </div>

                                                <label class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3"></label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3"></div>

                                                <label for="highlight"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Highlight</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="highlight" class="form-control input-design" id="highlight"
                                                        placeholder="Highlight" value="{{ $eventName['highlight'] ?? '' }}">
                                                </div>

                                                <label for="teaser"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Teaser</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="teaser" class="form-control input-design" id="teaser"
                                                        placeholder="Teaser" value="{{ $eventName['teaser'] ?? '' }}">
                                                </div>

                                                <label for="full_movie"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Full Movie</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="full_movie" class="form-control input-design" id="full_movie"
                                                        placeholder="Full Movie" value="{{ $eventName['full_movie'] ?? '' }}">
                                                </div>

                                                <label for="reel"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Reel</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="reel" class="form-control input-design" id="reel"
                                                        placeholder="Reel" value="{{ $eventName['reel'] ?? '' }}">
                                                </div>

                                                <label for="e_invitation_card"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">E Invitation Card</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="e_invitation_card" class="form-control input-design" id="e_invitation_card"
                                                        placeholder="E Invitation Card" value="{{ $eventName['e_invitation_card'] ?? '' }}">
                                                </div>

                                                <label for="pen_drive"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Pen Drive</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="pen_drive" class="form-control input-design validate-numeric" id="pen_drive"
                                                        placeholder="Pen Drive" value="{{ $eventName['pen_drive'] ?? '' }}">
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    <button type="button" class="btn btn-outline-dark btn-sm me-2"
                                        style="border-radius: 10px;">Cancel</button>
                                    <button type="submit" class="btn btn-primary btn-sm btn-style">Submit</button>
                                    <!-- <button type="submit" class="btn btn-primary btn-sm btn-style" id="saveBtn">
                                            <i class="fas fa-save me-2"></i>Save
                                        </button> -->
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!--model-->

<div class="modal fade" id="referenceModal" tabindex="-1" aria-labelledby="referenceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="referenceModalLabel">Reference Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Reference Code</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr data-bs-toggle="modal" data-bs-target="#referenceModal" data-ref="[Customer name]"
                            data-desc="Customer Name">
                            <td>[customer name]</td>
                            <td>Customer Name</td>
                        </tr>
                        <tr data-bs-toggle="modal" data-bs-target="#referenceModal" data-ref="[Event name]"
                            data-desc="Company Name">
                            <td>[event name]</td>
                            <td>Event Name</td>
                        </tr>
                        <tr data-bs-toggle="modal" data-bs-target="#referenceModal" data-ref="[Studio name]"
                            data-desc="Studio Name">
                            <td>[studio name]</td>
                            <td>Studio Name</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>

<script>
    let editorInstance;

    class TextEditor {
        constructor() {
            this.headerEditor = document.getElementById('headerEditor');
            this.footerEditor = document.getElementById('footerEditor');
            this.headerColorBtn = document.getElementById('headerColorBtn');
            this.footerColorBtn = document.getElementById('footerColorBtn');
            this.headerPalette = document.getElementById('headerColorPalette');
            this.footerPalette = document.getElementById('footerColorPalette');

            this.themeColors = [{
                    name: 'Transparent',
                    value: 'transparent',
                    class: 'transparent'
                },
                {
                    name: 'White',
                    value: '#FFFFFF'
                },
                {
                    name: 'Black',
                    value: '#000000'
                },
                {
                    name: 'Light Gray',
                    value: '#F8F9FA'
                },
                {
                    name: 'Gray',
                    value: '#6C757D'
                },
                {
                    name: 'Dark Gray',
                    value: '#343A40'
                }
            ];

            this.standardColors = [
                '#FF0000', '#FF4500', '#FFA500', '#FFD700', '#FFFF00', '#ADFF2F',
                '#00FF00', '#00FA9A', '#00FFFF', '#1E90FF', '#0000FF', '#8A2BE2',
                '#FF1493', '#FF69B4', '#FFB6C1', '#FFC0CB', '#DDA0DD', '#DA70D6'
            ];

            this.init();
        }

        init() {
            this.setupColorPickers();
            this.initializeColorPalettes();
            this.bindFormattingButtons();
        }

        saveSelection(editor) {
            const editorElement = editor === 'header' ? this.headerEditor : this.footerEditor;
            const selection = window.getSelection();
            const range = selection.rangeCount > 0 ? selection.getRangeAt(0) : null;
            if (range && editorElement.contains(range.commonAncestorContainer)) {
                this[`${editor}Selection`] = range;
            }
        }

        restoreSelection(editor) {
            const savedRange = this[`${editor}Selection`];
            if (savedRange) {
                const selection = window.getSelection();
                selection.removeAllRanges();
                selection.addRange(savedRange);
                (editor === 'header' ? this.headerEditor : this.footerEditor).focus();
            }
        }

        setupColorPickers() {
            this.headerColorBtn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                this.saveSelection('header');
            });
            this.footerColorBtn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                this.saveSelection('footer');
            });

            this.headerColorBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleColorPalette('header');
            });
            this.footerColorBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleColorPalette('footer');
            });

            // Close palettes on outside click
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.color-picker-container')) {
                    this.hideAllPalettes();
                }
            });

            document.getElementById('headerCustomColor').addEventListener('change', (e) => {
                this.applyColor('header', e.target.value);
            });

            document.getElementById('footerCustomColor').addEventListener('change', (e) => {
                this.applyColor('footer', e.target.value);
            });
        }

        initializeColorPalettes() {
            this.createColorGrid('header', 'Theme', this.themeColors);
            this.createColorGrid('header', 'Standard', this.standardColors);
            this.createColorGrid('footer', 'Theme', this.themeColors);
            this.createColorGrid('footer', 'Standard', this.standardColors);
        }

        bindFormattingButtons() {
            const buttons = document.querySelectorAll('.toolbar-btn');

            buttons.forEach(button => {
                button.addEventListener('click', (e) => {
                    const command = button.dataset.command;
                    const editor = button.dataset.editor;
                    const editorElement = editor === 'header' ? this.headerEditor : this.footerEditor;

                    editorElement.focus();
                    document.execCommand(command, false, null);
                });
            });

            // +++++++++++++++++++++++++

            // Font size dropdowns (fix to use px properly)
            const fontSizeSelects = document.querySelectorAll('.font-size-select');
            fontSizeSelects.forEach(select => {
                select.addEventListener('change', (e) => {
                    const valueToPx = {
                        '1': '10px',
                        '2': '13px',
                        '3': '16px',
                        '4': '18px',
                        '5': '24px',
                        '6': '32px',
                        '7': '48px'
                    };

                    const commandValue = select.value;
                    const pxValue = valueToPx[commandValue];

                    const editor = select.dataset.editor;
                    const editorElement = editor === 'header' ? this.headerEditor : this.footerEditor;

                    editorElement.focus();

                    // Enable styling with CSS
                    document.execCommand('styleWithCSS', false, true);
                    document.execCommand('fontSize', false, commandValue);

                    // Replace <font> with <span style="font-size:XXpx">
                    const fonts = editorElement.querySelectorAll("font[size]");
                    fonts.forEach(font => {
                        const span = document.createElement("span");
                        span.innerHTML = font.innerHTML;
                        span.style.fontSize = pxValue;
                        font.replaceWith(span);
                    });
                });
            });

        }



        createColorGrid(editor, type, colors) {
            const grid = document.getElementById(`${editor}${type}Colors`);
            if (!grid) return;

            colors.forEach(color => {
                const swatch = document.createElement('div');
                swatch.className = 'color-swatch';

                if (typeof color === 'object') {
                    swatch.style.backgroundColor = color.value === 'transparent' ? '' : color.value;
                    swatch.dataset.color = color.value;
                    swatch.title = color.name;
                    if (color.class) swatch.classList.add(color.class);
                } else {
                    swatch.style.backgroundColor = color;
                    swatch.dataset.color = color;
                    swatch.title = color;
                }

                swatch.addEventListener('click', () => {
                    this.applyColor(editor, swatch.dataset.color);
                    this.selectSwatch(swatch, editor);
                });

                grid.appendChild(swatch);
            });
        }

        toggleColorPalette(editor) {
            const palette = document.getElementById(`${editor}ColorPalette`);
            const isVisible = palette.classList.contains('show');
            this.hideAllPalettes();
            if (!isVisible) {
                this.restoreSelection(editor);
                palette.classList.add('show');
            }
        }

        hideAllPalettes() {
            document.querySelectorAll('.color-palette').forEach(p => p.classList.remove('show'));
        }

        applyColor(editor, color) {
            this.restoreSelection(editor);
            const editorEl = editor === 'header' ? this.headerEditor : this.footerEditor;

            if (color === 'transparent') {
                document.execCommand('removeFormat', false, null);
            } else {
                document.execCommand('foreColor', false, color);
            }

            this.updateColorButton(editor, color);
            this.updateColorPreview(editor, color);
            this.hideAllPalettes();
        }

        updateColorButton(editor, color) {
            const btn = document.getElementById(`${editor}ColorBtn`);
            btn.style.background = color === 'transparent' ?
                'linear-gradient(45deg, #ccc 25%, white 25%, white 75%, #ccc 75%, #ccc), linear-gradient(45deg, #ccc 25%, white 25%, white 75%, #ccc 75%, #ccc)' :
                color;
        }

        updateColorPreview(editor, color) {
            const preview = document.getElementById(`${editor}ColorPreview`);
            const value = document.getElementById(`${editor}ColorValue`);
            preview.style.background = color === 'transparent' ?
                'linear-gradient(45deg, #ccc 25%, white 25%, white 75%, #ccc 75%, #ccc), linear-gradient(45deg, #ccc 25%, white 25%, white 75%, #ccc 75%, #ccc)' :
                color;
            value.textContent = color;
            if (color !== 'transparent') {
                document.getElementById(`${editor}CustomColor`).value = color;
            }
        }

        selectSwatch(swatch, editor) {
            const palette = document.getElementById(`${editor}ColorPalette`);
            palette.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('selected'));
            swatch.classList.add('selected');
        }

        setEditorContents(header, footer) {
            this.headerEditor.innerHTML = header || '';
            this.footerEditor.innerHTML = footer || '';
        }

        getEditorContents() {
            return {
                header: this.headerEditor.innerHTML,
                footer: this.footerEditor.innerHTML
            };
        }

        getHeader() {
            return this.headerEditor.innerHTML;
        }

        getFooter() {
            return this.footerEditor.innerHTML;
        }

    }

    document.addEventListener('DOMContentLoaded', () => {
        editorInstance = new TextEditor();

        if (typeof headerContent !== 'undefined' && typeof footerContent !== 'undefined') {
            editorInstance.setEditorContents(headerContent, footerContent);
        }
    });
</script>

<script>
    document.querySelector('select[name="title"]').addEventListener('change', async function() {
        const selectedId = this.value;
        const jwtToken = await fetchJwtToken();

        if (!jwtToken) {
            console.warn('JWT Token missing');
            return;
        }

        if (selectedId) {
            try {
                const response = await fetch(`${API_BASE_URL}/getOneQuotationFormat/${selectedId}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    },
                });

                const data = await response.json();

                if (data.header_text !== undefined && data.footer_text !== undefined) {
                    editorInstance.setEditorContents(data.header_text, data.footer_text);
                } else {
                    editorInstance.setEditorContents('', '');
                }
            } catch (error) {
                console.error('Error fetching quotation data:', error);
                editorInstance.setEditorContents('', '');
            }
        } else {
            editorInstance.setEditorContents('', '');
        }
    });
</script>


<script>
    const services = JSON.parse(document.getElementById('services-data').textContent);
    const ceremonies = JSON.parse(document.getElementById('ceremony-data').textContent);
</script>
<script>
    document.getElementById('servicesTableBody').addEventListener('click', function(e) {
        const target = e.target;
        if (target.tagName === 'BUTTON') {
            e.preventDefault();
        }
        if (target.classList.contains('add-service-btn')) {
            const ceremonyRow = target.closest('tr');

            const ceremonySelect = ceremonyRow.querySelector('select[name="ceremony_name[]"]');
            const selectedCeremonyId = ceremonySelect?.value || '';

            const newRow = document.createElement('tr');
            newRow.classList.add('service-row');
            newRow.setAttribute('data-ceremony-id', ceremonyRow.dataset.ceremonyId);

            let optionsHtml = `<option value="" disabled selected>Select Service</option>`;
            services.forEach(service => {
                optionsHtml += `<option value="${service.id}">${service.name}</option>`;
            });

            newRow.innerHTML = `
   <td>
    <input type="hidden" name="ceremony_name[]" value="${selectedCeremonyId}">
   </td>
   <td>
       <select class="form-control input-design" name="services[]">
          ${optionsHtml}
       </select>
   </td>
   <td>
      <input type="text" name="qty[]" class="form-control input-design validate-numeric" placeholder="Enter Team Members">
   </td>
   <td>
      <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
   </td>
   `;

            ceremonyRow.parentNode.insertBefore(newRow, ceremonyRow.nextSibling);
        }

        if (target.classList.contains('remove-btn')) {
            const row = target.closest('tr');

            if (row.classList.contains('ceremony-row')) {
                const ceremonyId = row.dataset.ceremonyId;
                row.remove();
                const rows = document.querySelectorAll(`tr[data-ceremony-id="${ceremonyId}"]`);
                rows.forEach(r => r.remove());
            } else {
                row.remove();
            }
        }
    });
</script>
<script>
    document.getElementById('ceremonyTableBody').addEventListener('click', function(e) {
        const target = e.target;
        if (target.tagName === 'BUTTON') {
            e.preventDefault();
        }

        if (target.classList.contains('add-service-btn')) {
            const ceremonyRow = target.closest('tr');

            const ceremonySelect = ceremonyRow.querySelector('select[name="ceremony_name[]"]');
            const selectedCeremonyId = ceremonySelect?.value || '';

            const newRow = document.createElement('tr');
            newRow.classList.add('service-row');
            newRow.setAttribute('data-ceremony-id', ceremonyRow.dataset.ceremonyId);

            let optionsHtml = `<option value="" disabled selected>Select Service</option>`;
            services.forEach(service => {
                optionsHtml += `<option value="${service.id}"data-prices="${service.charges ?? ''}">${service.name}</option>`;
            });

            newRow.innerHTML = `
   <td>
    <input type="hidden" name="ceremony_name[]" value="${selectedCeremonyId}">
    </td>
   <td>
       <select class="form-control input-design service-select" name="services[]">
           ${optionsHtml}
       </select>
   </td>
   <td>
       <input type="text" name="price[]" 
              class="form-control input-design validate-numeric price-input"
              placeholder="Enter Price">
   </td>
   <td>
       <input type="text" name="qty[]" 
              class="form-control input-design validate-numeric qty-input"
              placeholder="Enter Quantity">
   </td>
   <td>
       <input type="text" name="total[]" 
              class="form-control input-design total-input validate-numeric"
              placeholder="Enter Total">
   </td>
   <td>
       <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
       <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
   </td>
`;
            ceremonyRow.parentNode.insertBefore(newRow, ceremonyRow.nextSibling);

            // ✅ Add total calculation for the new row
            addCeremonyTotalEvent(newRow);
            addRemoveEvent(newRow);

        }

        if (target.classList.contains('remove-btn')) {
            const row = target.closest('tr');

            if (row.classList.contains('ceremony-row')) {
                const ceremonyId = row.dataset.ceremonyId;
                row.remove();
                const rows = document.querySelectorAll(`tr[data-ceremony-id="${ceremonyId}"]`);
                rows.forEach(r => r.remove());
            } else {
                row.remove();
            }
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const eventRadio = document.getElementById('event');
        const ceremonyRadio = document.getElementById('ceremony');


        document.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('service-select')) {
                const row = e.target.closest('tr');
                const priceInput = row.querySelector('.price-input');
                const selectedOption = e.target.options[e.target.selectedIndex];
                const price = selectedOption.getAttribute('data-prices') || '';

                if (priceInput) {
                    priceInput.value = price;
                    const event = new Event('input');
                    priceInput.dispatchEvent(event);
                }
            }
        });

        document.addEventListener('input', function(e) {
            const row = e.target.closest('tr');
            if (!row) return;

            if (e.target.classList.contains('price-input') || e.target.classList.contains('qty-input')) {
                const priceInput = row.querySelector('.price-input');
                const qtyInput = row.querySelector('.qty-input');
                const totalInput = row.querySelector('.total-input');

                if (priceInput && qtyInput && totalInput) {
                    const price = parseFloat(priceInput.value) || 0;
                    const qty = parseFloat(qtyInput.value) || 0;
                    totalInput.value = (price * qty).toFixed(2);
                    updateGrandTotal();
                }
            }
        });

        let lastSelectedRadio = null;

        function hasFilledFields(container) {
            const fields = container.querySelectorAll('input, select');
            for (let field of fields) {
                if (field.value && field.value.trim() !== '') {
                    return true;
                }
            }
            return false;
        }

        async function confirmSwitch(currentRadio, checkTableBody) {
            if (hasFilledFields(checkTableBody)) {
                const result = await Swal.fire({
                    title: 'Are you sure?',
                    text: "You will lose your filled data. Do you want to switch?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, switch it!',
                    cancelButtonText: 'No, keep it',
                    reverseButtons: true
                });

                if (result.isConfirmed) {
                    checkTableBody.innerHTML = '';
                } else {
                    lastSelectedRadio.checked = true;
                    currentRadio.checked = false;
                }
            }
        }

        eventRadio.addEventListener('change', function() {
            confirmSwitch(this, ceremonyTableBody);
        });

        ceremonyRadio.addEventListener('change', function() {
            confirmSwitch(this, servicesTableBody);
        });

        const addMoreBtn1 = document.getElementById('addMoreBtn1');
        const addMoreBtn2 = document.getElementById('addMoreBtn2');
        const servicesTableBody = document.getElementById('servicesTableBody');
        const ceremonyTableBody = document.getElementById('ceremonyTableBody');
        const grandTotalDisplay = document.getElementById('grandTotal');

        let ceremonyCounter1 = 1;
        let ceremonyCounter2 = 1;

        function getCeremonyOptions(selectedId = null) {
            let options = `<option value="" disabled ${selectedId === null ? 'selected' : ''}>Select Ceremony</option>`;

            options += ceremonies.map(c => {
                const selected = selectedId == c.id ? 'selected' : '';
                return `<option value="${c.id}" ${selected}>${c.name}</option>`;
            }).join('');

            return options;
        }


        function getServiceOptions(selectedId = null) {
            let options = `<option value="" disabled ${selectedId === null ? 'selected' : ''}>Select Service</option>`;

            options += services.map(s => {
                const selected = selectedId == s.id ? 'selected' : '';
                return `<option value="${s.id}" data-prices="${s.charges ?? ''}" ${selected}>${s.name}</option>`;
            }).join('');

            return options;
        }

        function addServiceRow() {
            const ceremonyId = `ceremony-${ceremonyCounter1++}`;
            const newRow = document.createElement('tr');
            newRow.classList.add('ceremony-row');
            newRow.setAttribute('data-ceremony-id', ceremonyId);

            newRow.innerHTML = `
   <td>
      <select class="form-control input-design" name="ceremony_name[]" id="${ceremonyId}" data-ceremony-id="${ceremonyId}">
          ${getCeremonyOptions()}
      </select>
   </td>
   <td>
      <select class="form-control input-design" name="services[]">
          ${getServiceOptions()}
      </select>
   </td>
   <td>
      <input type="text" class="form-control input-design validate-numeric" name="qty[]" placeholder="Enter Team Members">
   </td>
   <td>
      <button type="button" class="btn btn-sm btn-outline-success add-service-btn" data-ceremony-id="${ceremonyId}">+</button>
      <button type="button" class="btn btn-sm btn-outline-danger remove-btn" data-ceremony-id="${ceremonyId}">×</button>
   </td>
   `;

            servicesTableBody.appendChild(newRow);

            const eventId = document.getElementById('event_name').value;

            const dropdown = document.getElementById(ceremonyId);
            fetchCeremoniesByEventId(eventId, dropdown);

            addRemoveEvent(newRow);
        }

        addMoreBtn1.addEventListener('click', function(event) {
            event.preventDefault();
            addServiceRow();
        });

        function addCeremonyRow() {
            const ceremonyId = `ceremony-${ceremonyCounter2++}`;
            const newRow = document.createElement('tr');
            newRow.classList.add('ceremony-row');
            newRow.setAttribute('data-ceremony-id', ceremonyId);


            newRow.innerHTML = `
   <td>
      <select class="form-control input-design" name="ceremony_name[]">
          ${getCeremonyOptions()}
      </select>
   </td>
   <td>
      <select class="form-control input-design service-select" name="services[]">
          ${getServiceOptions()}
      </select>
   </td>
   <td>
      <input type="text" name="price[]" class="form-control input-design validate-numeric price-input" placeholder="Enter Price">
   </td>
   <td>
      <input type="text" name="qty[]" class="form-control input-design validate-numeric  qty-input" placeholder="Enter Quantity">
   </td>
   <td>
      <input type="text" name="total[]" class="form-control input-design total-input validate-numeric" placeholder="Enter Total">
   </td>
   <td>
      <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
      <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
   </td>
   `;

            ceremonyTableBody.appendChild(newRow);
            addCeremonyTotalEvent(newRow);
            addRemoveEvent(newRow);
        }

        function addRemoveEvent(row) {
            const removeBtn = row.querySelector('.remove-btn');
            removeBtn.addEventListener('click', function() {
                row.remove();
            });
        }

        function updateGrandTotal() {
            let grandTotal = 0;
            const totalInputs = ceremonyTableBody.querySelectorAll('input[name="total[]"]');

            totalInputs.forEach(input => {
                grandTotal += parseFloat(input.value) || 0;
            });

            const grandTotalInput = document.getElementById('grandTotal');
            grandTotalInput.value = grandTotal.toFixed(2);
        }

        function addCeremonyTotalEvent(row) {
            const priceInput = row.querySelector('.price-input');
            const qtyInput = row.querySelector('.qty-input');
            const totalInput = row.querySelector('.total-input');

            function calculateTotal() {
                const price = parseFloat(priceInput.value) || 0;
                const quantity = parseFloat(qtyInput.value) || 0;
                totalInput.value = (price * quantity).toFixed(2);
                updateGrandTotal();
            }
            priceInput.removeEventListener('input', calculateTotal);
            qtyInput.removeEventListener('input', calculateTotal);

            priceInput.addEventListener('input', calculateTotal);
            qtyInput.addEventListener('input', calculateTotal);

            if (priceInput.value || qtyInput.value) {
                calculateTotal();
            }
        }

        addMoreBtn2.addEventListener('click', function(event) {
            event.preventDefault();
            addCeremonyRow();
        });

        const initialServiceRemoveBtn = servicesTableBody.querySelector('.remove-btn');
        if (initialServiceRemoveBtn) {
            addRemoveEvent(initialServiceRemoveBtn.closest('tr'));
        }

        const initialCeremonyRemoveBtn = ceremonyTableBody.querySelector('.remove-btn');
        if (initialCeremonyRemoveBtn) {
            addRemoveEvent(initialCeremonyRemoveBtn.closest('tr'));
            addCeremonyTotalEvent(initialCeremonyRemoveBtn.closest('tr'));
        }
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const eventSelect = document.getElementById('event_name');
        const chargesInput = document.getElementById('charges');

        function updateCharges() {
            const selectedOption = eventSelect.options[eventSelect.selectedIndex];
            const charges = selectedOption.getAttribute('data-charges');
            chargesInput.value = charges || '';
        }

        updateCharges();
        eventSelect.addEventListener('change', updateCharges);
    });
</script>




<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('service-select')) {
                const selectedOption = e.target.options[e.target.selectedIndex];
                const price = selectedOption.getAttribute('data-prices') || '';

                const row = e.target.closest('tr');
                const priceInput = row.querySelector('.price-input');

                if (priceInput) {
                    priceInput.value = price;
                }
            }
        });
    });
</script>

<script>
    const selectedCeremonies = @json($selectedCeremonies ?? []);
</script>

<script>
    const eventIdSelect = document.getElementById('event_name');
    const ceremonyDropdown = document.getElementById('ceremony-0');

    async function fetchCeremoniesByEventId(eventId, dropdown = ceremonyDropdown) {
        if (!eventId || !dropdown) return;
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        dropdown.innerHTML = '';
        const placeholderOption = document.createElement('option');
        placeholderOption.textContent = 'Select';
        placeholderOption.disabled = true;
        placeholderOption.selected = true;
        dropdown.appendChild(placeholderOption);

        fetch(`${API_BASE_URL}/ceremonies/getCeremonyByEventId/${eventId}`, {
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
            })

            .then(response => response.json())
            .then(data => {
                dropdown.innerHTML = '';

                if (!data || data.length === 0) {
                    const option = document.createElement('option');
                    option.textContent = 'No ceremonies available for this event';
                    option.disabled = true;
                    option.selected = true;
                    dropdown.appendChild(option);
                    return;
                }
                data.forEach(ceremony => {
                    const option = document.createElement('option');
                    option.value = ceremony.id;
                    option.textContent = ceremony.name;

                    if (selectedCeremonies.includes(String(ceremony.id)) || selectedCeremonies.includes(Number(ceremony.id))) {
                        option.selected = true;
                    }

                    dropdown.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error fetching ceremonies:', error);
            });
    }



    eventIdSelect.addEventListener('change', function() {
        const selectedEventId = this.value;
        fetchCeremoniesByEventId(selectedEventId, document.getElementById('ceremony-0'));
        document.querySelectorAll('.ceremony-row select[name="ceremony_name[]"]').forEach((dropdown) => {
            if (dropdown.id !== 'ceremony-0') {
                fetchCeremoniesByEventId(selectedEventId, dropdown);
            }
        });
    });


    window.addEventListener('DOMContentLoaded', function() {
        const selectedEventId = eventIdSelect.value;
        if (selectedEventId) {
            fetchCeremoniesByEventId(selectedEventId, document.getElementById('ceremony-0'));
        }
    });


    async function getCeremonyOptionsHTML(eventId, selectedId = null) {
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return '';

        try {
            const response = await fetch(`${API_BASE_URL}/ceremonies/getCeremonyByEventId/${eventId}`, {
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                }
            });

            const data = await response.json();

            return data.map(c => {
                const selected = selectedId == c.id ? 'selected' : '';
                return `<option value="${c.id}" ${selected}>${c.name}</option>`;
            }).join('');
        } catch (err) {
            console.error('Error loading ceremonies:', err);
            return '';
        }
    }
</script>

<script>
    const qId = @json($quotation['id'] ?? null);
</script>
<script>
    document.getElementById('quotationForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const type = form.querySelector('input[name="quotation_type"]:checked').value;
        // First confirm with Swal
        const willSave = await Swal.fire({
            title: 'Are you sure?',
            text: "Do you want to save this quotation?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, save it!',
            cancelButtonText: 'Cancel'
        });

        if (!willSave.isConfirmed) return;


        if (type === "Event") {
            document.querySelectorAll('#servicesTableBody tr').forEach(row => {
                const qtyInput = row.querySelector('input[name="qty[]"]');
                if (!qtyInput || qtyInput.value.trim() === "") {
                    row.remove();
                }
            });

            document.querySelector('#ceremonyTableBody').innerHTML = '';
        } else if (type === "Ceremony") {
            document.querySelectorAll('#ceremonyTableBody tr').forEach(row => {
                const qtyInput = row.querySelector('input[name="qty[]"]');
                if (!qtyInput || qtyInput.value.trim() === "") {
                    row.remove();
                }
            });

            document.querySelector('#servicesTableBody').innerHTML = '';
        }

        const formData = new FormData(form);
        for (let [key, val] of formData.entries()) {
            console.log(`${key}:`, val);
        }

        if (type === "Ceremony" && !formData.has('ceremony_name[]')) {
            alert("No Ceremony data found! Please fill at least one row.");
            return;
        }
        const qId = form.getAttribute('data-qid') || null;
        const isEdit = qId !== null;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) {
                alert("JWT token missing");
                return;
            }

            // console.log("Form Data:");
            // for (let [key, value] of formData.entries()) {
            //     console.log(`${key}:`, value);
            // }

            if (isEdit) {
                formData.append('_method', 'PUT');
            }

            formData.append('header_text', editorInstance.getHeader());
            formData.append('footer_text', editorInstance.getFooter());

            const url = isEdit ?
                `${API_BASE_URL}/quotationsData/${qId}` :
                `${API_BASE_URL}/quotationsData`;

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: formData,
            });

            const result = await response.json();

            if (response.ok) {
                const qIdGenerated = formData.get('q_id');

                // Final success message after save
                await Swal.fire({
                    icon: 'success',
                    title: 'Quotation Saved',
                    html: `Quotation No. <strong>${qIdGenerated}</strong> ${isEdit ? 'updated' : 'created'} successfully.`,
                    confirmButtonText: 'OK'
                });

                if (!isEdit) {
                    form.reset();
                    window.location.href = "/api/quotation-report";
                } else {
                    setTimeout(() => {
                        window.location.href = "/api/quotation-report";
                    }, 500);
                }
            } else if (response.status === 422) {
                let errorHtml = '<ul class="mb-0 ps-3 small">';
                for (let field in result.errors) {
                    result.errors[field].forEach(msg => {
                        errorHtml += `<li>${msg}</li>`;
                    });
                }
                errorHtml += '</ul>';
                await Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error!',
                    html: `<div style="text-align: left;"><strong class="d-block">Please fix the following issues:</strong>${errorHtml}</div>`,
                });

            } else if (response.status === 401) {
                const errorMsg = result.error || result.message || '';
                if (errorMsg.toLowerCase().includes("token has expired")) {
                    alert("Token expired. Redirecting to login...");
                    await fetch('/clear-session', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                    window.location.href = "/";
                } else {
                    showAlert('error', errorMsg || 'Unauthorized. Please log in.');
                }
            } else {
                await Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: result.message || 'An error occurred while saving the quotation.',
                });

            }
        } catch (error) {
            console.error("Fetch error:", error);
            await Swal.fire({
                icon: 'error',
                title: 'Unexpected Error',
                text: error.message || 'Something went wrong while submitting the form.',
            });

        }
    });
</script>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        const packageNameDropdown = document.getElementById("packageNameDropdown");
        const packageDetailsDiv = document.getElementById("packageDetails");
        const packageContent = document.getElementById("packageContent");
        const allPackages = @json($allPackages);

        const fields = {
            album_type: document.getElementById("albumType"),
            no_of_sheets: document.getElementById("no_of_sheets"),
            photo_print_no: document.getElementById("photo_print_no"),
            media_print: document.getElementById("mediaPrint"),
            no_of_photos: document.getElementById("no_of_photos"),
            post_production_remarks: document.getElementById("post_production_remarks"),
            cover_type: document.getElementById("coverType"),
            photo_print_size: document.getElementById("photo_print_size"),
        };

        packageNameDropdown.addEventListener("change", async function() {
            const selectedPackageName = this.value;
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) return;

            try {
                const response = await fetch(`${API_BASE_URL}/packages/get-package-details/${selectedPackageName}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    }
                });

                const data = await response.json();

                if (!data.success || !Array.isArray(data.package) || data.package.length === 0) {
                    packageContent.innerHTML = `<p>No package details found.</p>`;
                    packageDetailsDiv.style.display = 'block';
                    return;
                }

                const pkg = data.package[0];
                packageDetailsDiv.style.display = 'block';
                document.getElementById("charges").value = pkg.charges;

                const htmlInput = `
                <input type="hidden" name="package_name" id="selected_package_name" value="${pkg.package_name || ''}">
                <input type="hidden" name="package_type" value="${pkg.package_type || ''}">
            `;

                // Fill fields
                for (const key in fields) {
                    fields[key].value = pkg[key] || "";
                }

                if (pkg.package_type === "Event") {
                    document.querySelector('input[value="Event"]').checked = true;
                    toggleSections();
                    document.getElementById("eventRadio").style.display = "block";
                    document.getElementById("ceremonyRadio").style.display = "none";

                    const eventSelect = document.getElementById("event_name");
                    const selectedEvent = pkg.event_name;
                    eventSelect.value = selectedEvent;

                    Array.from(eventSelect.options).forEach(option => {
                        option.disabled = option.value !== selectedEvent;
                    });

                    eventSelect.disabled = false;

                    const tbody = document.getElementById("servicesTableBody");
                    tbody.innerHTML = "";

                    let lastCeremony = null; // track last ceremony

                    for (let index = 0; index < pkg.get_package_services.length; index++) {
                        const service = pkg.get_package_services[index];
                        const ceremonySelectId = `ceremony-${index}`;

                        const ceremonyOptions = await getCeremonyOptionsHTML(pkg.event_name, service.ceremony_name);

                        // ✅ Only show ceremony dropdown if it's a new ceremony
                        const ceremonyCell = (lastCeremony !== service.ceremony_name) ?
                            `<select class="form-control input-design ceremonyDropdown" name="ceremony_name[]" id="${ceremonySelectId}">
                ${ceremonyOptions}
           </select>` :
                            ""; // leave blank for duplicate ceremonies

                        const row = `
                        <tr class="ceremony-row">
                            ${htmlInput}
                            <td>
                    ${ceremonyCell}
                            </td>
                            <td>
                                <select class="form-control input-design" name="services[]">
                                    ${getServiceName(service.services)}
                                </select>
                            </td>
                            <td>
                                <input type="text" name="qty[]" class="form-control input-design" value="${service.qty !== undefined ? service.qty : 1}" placeholder="Enter Team Members">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
                            </td>
                        </tr>
                    `;

                        tbody.insertAdjacentHTML("beforeend", row);
                        lastCeremony = service.ceremony_name; // update tracker

                    }

                } else if (pkg.package_type === "Ceremony") {
                    document.querySelector('input[value="Ceremony"]').checked = true;
                    toggleSections();
                    document.getElementById("eventRadio").style.display = "none";
                    document.getElementById("ceremonyRadio").style.display = "block";

                    const tbody = document.getElementById("ceremonyTableBody");
                    tbody.innerHTML = "";

                    let grandTotal = 0;
                    let lastCeremony = null;
                    pkg.get_package_services.forEach(service => {
                        console.log(service.ceremony_name);
                        const ceremonyCell = (lastCeremony !== service.ceremony_name) ?
                            `<select class="form-control input-design" name="ceremony_name[]">
                ${getCeremonyName(service.ceremony_name)}
           </select>` :
                            "";


                        const row = `
                        <tr class="ceremony-row">
                            ${htmlInput}
                           <td>${ceremonyCell}</td>
                            <td>
                                <select class="form-control input-design" name="services[]">
                                    ${getServiceName(service.services)}
                                </select>
                            </td>
                            <td>
                                <input type="text" name="price[]" class="form-control input-design validate-numeric" value="${service.price || ''}" placeholder="Enter Price" >
                            </td>
                            <td>
                                <input type="text" name="qty[]" class="form-control input-design validate-numeric" value="${service.qty || ''}" placeholder="Enter Quantity" >
                            </td>
                            <td>
                                <input type="text" name="total[]" class="form-control input-design validate-numeric" value="${service.total || ''}" placeholder="Enter Total">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
                            </td>
                        </tr>
                    `;
                        tbody.insertAdjacentHTML("beforeend", row);
                        lastCeremony = service.ceremony_name;
                        grandTotal += parseFloat(service.total) || 0;
                    });

                    document.getElementById("grandTotal").value = grandTotal.toFixed(2);
                }

            } catch (error) {
                console.error('Error fetching package:', error);
                packageContent.innerHTML = `<p>Error fetching package details.</p>`;
                packageDetailsDiv.style.display = 'block';
            }
        });

        function getCeremonyName(selectedId = null) {
            return ceremonies.map(c => {
                const selected = selectedId == c.id ? 'selected' : '';
                return `<option value="${c.id}" ${selected}>${c.name}</option>`;
            }).join('');
        }

        function getServiceName(selectedId = null) {
            return services.map(s => {
                const selected = selectedId == s.id ? 'selected' : '';
                return `<option value="${s.id}" ${selected}>${s.name}</option>`;
            }).join('');
        }
    });
</script>


<script>
    document.getElementById("packageNameDropdown").addEventListener("change", function() {

        toggleSections();
    });

    function toggleSections() {
        const selectedOption = document.getElementById("packageNameDropdown").selectedOptions[0];
        const selectedType = selectedOption.getAttribute("data-type");

        const isEvent = selectedType === "Event";
        if (selectedType && selectedType.trim() !== "") {
            document.getElementById("package").checked = true;
        }
        document.getElementById("eventRadio").style.display = isEvent ? "block" : "none";
        document.getElementById("ceremonyRadio").style.display = isEvent ? "none" : "block";

        document.querySelectorAll("#eventRadio input, #eventRadio select").forEach(el => {
            el.disabled = !isEvent;
            if (!isEvent) el.value = '';
        });

        document.querySelectorAll("#ceremonyRadio input, #ceremonyRadio select").forEach(el => {
            el.disabled = isEvent;
            if (isEvent) el.value = '';
        });
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const typeDropdown = document.getElementById("packageTypeDropdown");
        const nameDropdown = document.getElementById("packageNameDropdown");

        const postProductionSection = document.getElementById("postProductionPrefer");
        const packageDetailsWrapper = document.getElementById("packageDetails");

        const allPackages = @json($allPackages);

        const fields = {
            album_type: document.getElementById("albumType"),
            no_of_sheets: document.getElementById("no_of_sheets"),
            photo_print_no: document.getElementById("photo_print_no"),
            media_print: document.getElementById("mediaPrint"),
            no_of_photos: document.getElementById("no_of_photos"),
            post_production_remarks: document.getElementById("post_production_remarks"),
            cover_type: document.getElementById("coverType"),
            photo_print_size: document.getElementById("photo_print_size"),
        }

        typeDropdown.addEventListener("change", function() {
            const selectedType = this.value;

            nameDropdown.innerHTML = '<option value="" disabled selected>Select Package</option>';

            if (selectedType) {
                const filteredPackages = allPackages.filter(pkg => pkg.package_type === selectedType);

                filteredPackages.forEach(pkg => {
                    const option = document.createElement("option");
                    option.value = pkg.package_name;
                    option.textContent = pkg.package_name;
                    nameDropdown.appendChild(option);
                });

                nameDropdown.disabled = false;
            } else {
                nameDropdown.disabled = true;
            }
        });

        nameDropdown.addEventListener("changes", function() {
            const selectedPackage = allPackages.find(pkg => pkg.package_name === this.value);
            if (selectedPackage) {
                packageDetailsWrapper.style.display = "block";

                Object.keys(fields).forEach(key => {
                    if (selectedPackage[field]) {
                        fields[field].value = selectedPackage[field];
                    } else {
                        fields[field].value = "";
                    }
                });
            }
        });

    });
</script>

<script>
    function resetEventNameSelect() {
        const eventSelect = document.getElementById("event_name");
        Array.from(eventSelect.options).forEach(option => {
            option.disabled = false;
        });
        eventSelect.disabled = false;
    }
</script>

<script>
    $(function() {
        const customersList = @json($customers ?? []);

        function autofillCustomerFields(data) {
            $('#customer_id').val(data.id || '');
            $('#customer_display_id').val(data.customer_id || '');
            $('#customer_name').val(data.customer_name || '');
            $('#customer_phone').val(data.mobile_no || '');
            $('#customer_email').val(data.customer_email || '');
            $('#customerNotFoundMsg').hide();
        }

        function bindAutocomplete(selector, field, labelBuilder) {
            $(selector).autocomplete({
                minLength: 1,
                source: function(request, response) {
                    const term = request.term.toLowerCase();
                    const matches = customersList.filter(c =>
                        c[field] && c[field].toLowerCase().includes(term)
                    ).map(c => ({
                        label: labelBuilder(c),
                        value: c[field],
                        data: c
                    }));

                    response(matches);

                    if (matches.length === 0 && selector === '#customer_display_id') {
                        $('#customerNotFoundMsg').show();
                    } else {
                        $('#customerNotFoundMsg').hide();
                    }
                },
                select: function(event, ui) {
                    autofillCustomerFields(ui.item.data);
                    return false;
                }
            });
        }

        bindAutocomplete('#customer_display_id', 'customer_id', c => `${c.customer_id} - ${c.customer_name}`);
        bindAutocomplete('#customer_name', 'customer_name', c => `${c.customer_name} (${c.customer_id})`);
        bindAutocomplete('#customer_phone', 'mobile_no', c => `${c.mobile_no} - ${c.customer_name}`);
        bindAutocomplete('#customer_email', 'customer_email', c => `${c.customer_email} - ${c.customer_name}`);
    });
</script>


<script>
    document.querySelectorAll('input[name="quotation_type"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value !== "Package") {
                resetEventNameSelect(); // Enable all event names
            }
        });
    });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->