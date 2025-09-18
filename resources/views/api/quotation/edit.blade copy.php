<!-- header Start -->
@extends('api.layout.app')
@section('content')
<style>
    .drop-zone {
        position: relative;
        cursor: pointer;
        padding: 4px 12px;
        border: 1px dashed #ccc;
        border-radius: 5px;
        background-color: #f8f9fa;
    }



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

    .font-family-select {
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
                <div class="total-quotationEdit-badge bg-light p-2 rounded">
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
                            <form id="quotationForm" enctype="multipart/form-data" data-qid="{{ $quotationEdit['id'] ?? null }}">
                                @csrf
                                <div class="row">
                                    <input type="hidden" name="header_text" id="headerTextInput">
                                    <input type="hidden" name="footer_text" id="footerTextInput">

                                    <!-- <pre>{{ print_r($quotationEdit,true) }}</pre> -->

                                    <div class="col-12 ">
                                        <div class="container-design">
                                            <div class="row align-items-center px-3 pb-3">
                                                <!-- Customer ID -->
                                                <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                                                    <label for="customer_id" class="col-form-label fontweight">Customer ID</label>
                                                    <!-- Display field -->

                                                    <input type="text" id="customer_display_id" class="form-control input-design" placeholder="Customer ID" value="{{ $quotationEdit['customer']['customer_id']  ?? '' }}">
                                                    <!-- Hidden actual DB ID -->

                                                    <input type="hidden" name="customer_id" id="customer_id" value="{{ $quotationEdit['customer']['id']  ??  '' }}">
                                                    <input type="hidden" name="company_id " id="company_id " value="{{ $quotationEdit['company_id'] ??  '' }}">

                                                    <!-- if it is with enquire id -->
                                                    <input type="hidden" name="quotationEdit_id" id="quotationEdit_id" value="{{ $quotationEdit['id'] ?? '' }}">
                                                </div>
                                                <small id="customerNotFoundMsg" class="text-danger" style="display: none;">
                                                    Customer not found.
                                                </small>
                                                <!-- Customer Name -->
                                                <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                                                    <label for="customer_name" class="col-form-label fontweight">Customer Name*</label>
                                                    <input type="text" name="customer_name" class="form-control input-design" id="customer_name"
                                                        placeholder="Name" autocomplete="off" required value="{{ $quotationEdit['customer']['customer_name'] ?? '' }}">
                                                </div>


                                                <!-- Mobile Number -->
                                                <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                                                    <label for="customer_phone" class="col-form-label fontweight">Mobile No.*</label>
                                                    <input type="text" name="customer_phone" class="form-control input-design validate-numeric" id="customer_phone" maxlength="10"
                                                        placeholder="Mobile No." autocomplete="off" required value="{{ $quotationEdit['customer']['mobile_no'] ?? '' }}">
                                                </div>




                                                <!-- Email ID -->
                                                <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                                                    <label for="customer_email" class="col-form-label fontweight">Email ID</label>
                                                    <input type="text" name="customer_email" class="form-control input-design" id="customer_email"
                                                        placeholder="Email ID" autocomplete="off" value="{{ $quotationEdit['customer']['customer_email'] ?? '' }}">
                                                </div>


                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="container-design p-3">
                                            <div class="row gx-3 gy-3">

                                                <!-- Quotation Valid Upto -->
                                                <div class="col-md-3 col-sm-12 d-flex flex-column">
                                                    <label for="quotation_valid_date" class="col-form-label fontweight mb-1">
                                                        Quotation Valid Upto*
                                                    </label>
                                                    <input type="date" name="quotation_valid_date" id="quotation_valid_date"
                                                        class="form-control input-design"
                                                        placeholder="Quotation Valid Upto" autocomplete="off" required
                                                        value="{{ $quotationEdit['quotation_valid_date'] ?? \Carbon\Carbon::now()->addDays(30)->format('Y-m-d') }}">
                                                </div>

                                                <!-- Function Start Date -->
                                                <div class="col-md-3 col-sm-12 d-flex flex-column">
                                                    <label for="event_tentative_date" class="col-form-label fontweight mb-1">
                                                        Function Start Date
                                                    </label>
                                                    <input type="date" name="function_start_date" id="function_start_date"
                                                        class="form-control input-design"
                                                        placeholder="Function Start Date"
                                                        value="{{ old('function_start_date', $quotationEdit['function_start_date'] ?? '') }}">
                                                </div>

                                                <!-- Function End Date -->
                                                <div class="col-md-3 col-sm-12 d-flex flex-column">
                                                    <label for="function_end_date" class="col-form-label fontweight mb-1">
                                                        Function End Date
                                                    </label>
                                                    <input type="date" name="function_end_date" id="function_end_date"
                                                        class="form-control input-design"
                                                        placeholder="Function End Date"
                                                        value="{{ old('function_end_date', $quotationEdit['function_end_date'] ?? '') }}">
                                                </div>

                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-md-12">
                                        <div class="container-design p-3">
                                            <!-- Quotation Format & Studio Billing Address -->
                                            <div class="row align-items-center mb-3">
                                                <!-- Quotation Format Label + Dropdown -->
                                                <div class="col-md-6 col-12 d-flex align-items-center">
                                                    <!-- Label with fixed width to keep in line -->
                                                    <label class="col-form-label me-3 fontweight" style="min-width: 150px;">Quotation Template Title*</label>

                                                    <!-- Select box with controlled width -->
                                                    <select class="form-control input-design" style="width: 250px;" name="title" id="quotationTitleSelect" required>
                                                        <option value="" disabled {{ empty($quotationEdit['title']) ? 'selected' : '' }}>Select</option>
                                                        @foreach($quotationFormat as $qt)
                                                        <option value="{{ $qt['id'] }}"
                                                            {{ isset($quotationEdit['title']) && $quotationEdit['title'] == $qt['id'] ? 'selected' : '' }}>
                                                            {{ $qt['title'] }}
                                                        </option>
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
                                                            {{ (isset($quotationEdit['ComBusinessAddress']['id']) && $quotationEdit['ComBusinessAddress']['id'] == $address['id']) ? 'checked' : '' }}
                                                            {{ (!isset($quotationEdit['ComBusinessAddress']['id']) && $index === 0) ? 'checked' : '' }}>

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


                                            <div class="row align-items-center mb-3">

                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <label for="pre_pro_image" class="col-sm-6 col-form-label fontweight">Pre Quotation Image/File</label>
                                                        <div class="col-sm-6">
                                                            <div class="drop-zone d-flex align-items-center gap-2 position-relative" id="dropZonePreProduction">
                                                                <i class="fa fa-upload"></i>
                                                                <span>Upload</span>
                                                                <input type="file" id="pre_pro_image" name="pre_pro_image" accept="image/*,application/pdf">
                                                                <input type="hidden" id="pre_pro_image_hidden" name="pre_pro_image">
                                                                <input type="hidden" id="post_pro_images_hidden" name="post_pro_images">
                                                            </div>

                                                            <div class="mt-2">
                                                                @if (!empty($crew['pre_pro_image']))
                                                                @php
                                                                $ext = pathinfo($crew['pre_pro_image'], PATHINFO_EXTENSION);
                                                                $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                                @endphp
                                                                @if ($isImage)
                                                                <a id="preProductionPreviewLink" href="{{ $baseUrl . '/storage/' . $crew['pre_pro_image'] }}" target="_blank">
                                                                    <img id="preProductionPreview" src="{{ $baseUrl . '/storage/' . $crew['pre_pro_image'] }}" class="img-thumbnail doc-preview" style="max-height: 40px;">
                                                                </a>
                                                                @else
                                                                <a id="preProductionPreviewLink" href="{{ $baseUrl . '/storage/' . $crew['pre_pro_image'] }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                    <i class="fa fa-file-alt"></i> View Document
                                                                </a>
                                                                <img id="preProductionPreview" class="d-none" />
                                                                @endif
                                                                @else
                                                                <a id="preProductionPreviewLink" href="#" class="d-none" target="_blank">
                                                                    <img id="preProductionPreview" src="#" class="img-thumbnail d-none" width="40">
                                                                </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Post Quotation Image -->
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <label for="post_pro_images" class="col-sm-6 col-form-label fontweight">Post Quotation Image/File</label>
                                                        <div class="col-sm-6">
                                                            <div class="drop-zone d-flex align-items-center gap-2" id="dropZonePostProduction">
                                                                <i class="fa fa-upload"></i>
                                                                <span>Upload</span>
                                                                <input type="file" id="post_pro_images" name="post_pro_images" accept="image/*,application/pdf">
                                                            </div>
                                                            <div class="mt-2">
                                                                @if (!empty($crew['post_pro_images']))
                                                                @php
                                                                $ext = pathinfo($crew['post_pro_images'], PATHINFO_EXTENSION);
                                                                $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                                @endphp
                                                                @if ($isImage)
                                                                <a id="postProductionPreviewLink" href="{{ $baseUrl . '/storage/' . $crew['post_pro_images'] }}" target="_blank">
                                                                    <img id="postProductionPreview" src="{{ $baseUrl . '/storage/' . $crew['post_pro_images'] }}" class="img-thumbnail doc-preview" style="max-height: 40px;">
                                                                </a>
                                                                @else
                                                                <a id="postProductionPreviewLink" href="{{ $baseUrl . '/storage/' . $crew['post_pro_images'] }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                    <i class="fa fa-file-alt"></i> View Document
                                                                </a>
                                                                <img id="postProductionPreview" class="d-none" />
                                                                @endif
                                                                @else
                                                                <a id="postProductionPreviewLink" href="#" class="d-none" target="_blank">
                                                                    <img id="postProductionPreview" src="#" class="img-thumbnail d-none" width="40">
                                                                </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            <!-- Header Editor -->
                                            <div class="row">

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
                                                            <!-- Font Family Dropdown -->
                                                            <select class="font-family-select" data-editor="header" data-command="fontName" id="fontFamilySelect">
                                                                <optgroup label="System Fonts">
                                                                    <option value="Arial" selected style="font-family: Arial;">Arial</option>
                                                                    <option value="Times New Roman" style="font-family: 'Times New Roman';">Times New Roman</option>
                                                                    <option value="Verdana" style="font-family: Verdana;">Verdana</option>
                                                                    <option value="Tahoma" style="font-family: Tahoma;">Tahoma</option>
                                                                    <option value="Courier New" style="font-family: 'Courier New';">Courier New</option>
                                                                    <option value="Georgia" style="font-family: Georgia;">Georgia</option>
                                                                </optgroup>

                                                                <optgroup label="Google Fonts - Professional">
                                                                    <option value="Roboto" style="font-family: Roboto;">Roboto</option>
                                                                    <option value="Open Sans" style="font-family: 'Open Sans';">Open Sans</option>
                                                                    <option value="Lato" style="font-family: Lato;">Lato</option>
                                                                    <option value="Poppins" style="font-family: Poppins;">Poppins</option>
                                                                    <option value="Montserrat" style="font-family: Montserrat;">Montserrat</option>
                                                                    <option value="Nunito" style="font-family: Nunito;">Nunito</option>
                                                                    <option value="Raleway" style="font-family: Raleway;">Raleway</option>
                                                                    <option value="Ubuntu" style="font-family: Ubuntu;">Ubuntu</option>
                                                                    <option value="Inter" style="font-family: Inter;">Inter</option>
                                                                    <option value="Work Sans" style="font-family: 'Work Sans';">Work Sans</option>
                                                                    <option value="Source Sans Pro" style="font-family: 'Source Sans Pro';">Source Sans Pro</option>
                                                                    <option value="IBM Plex Sans" style="font-family: 'IBM Plex Sans';">IBM Plex Sans</option>
                                                                    <option value="Fira Sans" style="font-family: 'Fira Sans';">Fira Sans</option>
                                                                    <option value="Rubik" style="font-family: Rubik;">Rubik</option>
                                                                    <option value="DM Sans" style="font-family: 'DM Sans';">DM Sans</option>
                                                                </optgroup>

                                                                <optgroup label="Google Fonts - Elegant">
                                                                    <option value="Merriweather" style="font-family: Merriweather;">Merriweather</option>
                                                                    <option value="Playfair Display" style="font-family: 'Playfair Display';">Playfair Display</option>
                                                                    <option value="Roboto Slab" style="font-family: 'Roboto Slab';">Roboto Slab</option>
                                                                    <option value="Cormorant Garamond" style="font-family: 'Cormorant Garamond';">Cormorant Garamond</option>
                                                                    <option value="Bitter" style="font-family: Bitter;">Bitter</option>
                                                                    <option value="Spectral" style="font-family: Spectral;">Spectral</option>
                                                                    <option value="Crimson Text" style="font-family: 'Crimson Text';">Crimson Text</option>
                                                                    <option value="Libre Baskerville" style="font-family: 'Libre Baskerville';">Libre Baskerville</option>
                                                                    <option value="PT Serif" style="font-family: 'PT Serif';">PT Serif</option>
                                                                </optgroup>

                                                                <optgroup label="Google Fonts - Creative / Handwriting">
                                                                    <option value="Pacifico" style="font-family: Pacifico;">Pacifico</option>
                                                                    <option value="Dancing Script" style="font-family: 'Dancing Script';">Dancing Script</option>
                                                                    <option value="Great Vibes" style="font-family: 'Great Vibes';">Great Vibes</option>
                                                                    <option value="Satisfy" style="font-family: Satisfy;">Satisfy</option>
                                                                    <option value="Shadows Into Light" style="font-family: 'Shadows Into Light';">Shadows Into Light</option>
                                                                    <option value="Amatic SC" style="font-family: 'Amatic SC';">Amatic SC</option>
                                                                    <option value="Kaushan Script" style="font-family: 'Kaushan Script';">Kaushan Script</option>
                                                                    <option value="Caveat" style="font-family: Caveat;">Caveat</option>
                                                                    <option value="Patrick Hand" style="font-family: 'Patrick Hand';">Patrick Hand</option>
                                                                    <option value="Indie Flower" style="font-family: 'Indie Flower';">Indie Flower</option>
                                                                </optgroup>

                                                                <optgroup label="Google Fonts - Fun / Display">
                                                                    <option value="Oswald" style="font-family: Oswald;">Oswald</option>
                                                                    <option value="Anton" style="font-family: Anton;">Anton</option>
                                                                    <option value="Bebas Neue" style="font-family: 'Bebas Neue';">Bebas Neue</option>
                                                                    <option value="Lobster" style="font-family: Lobster;">Lobster</option>
                                                                    <option value="Fredoka" style="font-family: Fredoka;">Fredoka</option>
                                                                    <option value="Baloo 2" style="font-family: 'Baloo 2';">Baloo 2</option>
                                                                    <option value="Chewy" style="font-family: Chewy;">Chewy</option>
                                                                    <option value="Luckiest Guy" style="font-family: 'Luckiest Guy';">Luckiest Guy</option>

                                                                </optgroup>
                                                            </select>

                                                            <!-- Font Size -->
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

                                                            <!-- Font Family Dropdown -->
                                                            <select class="font-family-select" data-editor="header" data-command="fontName" id="fontFamilySelect">
                                                                <optgroup label="System Fonts">
                                                                    <option value="Arial" selected style="font-family: Arial;">Arial</option>
                                                                    <option value="Times New Roman" style="font-family: 'Times New Roman';">Times New Roman</option>
                                                                    <option value="Verdana" style="font-family: Verdana;">Verdana</option>
                                                                    <option value="Tahoma" style="font-family: Tahoma;">Tahoma</option>
                                                                    <option value="Courier New" style="font-family: 'Courier New';">Courier New</option>
                                                                    <option value="Georgia" style="font-family: Georgia;">Georgia</option>
                                                                </optgroup>

                                                                <optgroup label="Google Fonts - Professional">
                                                                    <option value="Roboto" style="font-family: Roboto;">Roboto</option>
                                                                    <option value="Open Sans" style="font-family: 'Open Sans';">Open Sans</option>
                                                                    <option value="Lato" style="font-family: Lato;">Lato</option>
                                                                    <option value="Poppins" style="font-family: Poppins;">Poppins</option>
                                                                    <option value="Montserrat" style="font-family: Montserrat;">Montserrat</option>
                                                                    <option value="Nunito" style="font-family: Nunito;">Nunito</option>
                                                                    <option value="Raleway" style="font-family: Raleway;">Raleway</option>
                                                                    <option value="Ubuntu" style="font-family: Ubuntu;">Ubuntu</option>
                                                                    <option value="Inter" style="font-family: Inter;">Inter</option>
                                                                    <option value="Work Sans" style="font-family: 'Work Sans';">Work Sans</option>
                                                                    <option value="Source Sans Pro" style="font-family: 'Source Sans Pro';">Source Sans Pro</option>
                                                                    <option value="IBM Plex Sans" style="font-family: 'IBM Plex Sans';">IBM Plex Sans</option>
                                                                    <option value="Fira Sans" style="font-family: 'Fira Sans';">Fira Sans</option>
                                                                    <option value="Rubik" style="font-family: Rubik;">Rubik</option>
                                                                    <option value="DM Sans" style="font-family: 'DM Sans';">DM Sans</option>
                                                                </optgroup>

                                                                <optgroup label="Google Fonts - Elegant">
                                                                    <option value="Merriweather" style="font-family: Merriweather;">Merriweather</option>
                                                                    <option value="Playfair Display" style="font-family: 'Playfair Display';">Playfair Display</option>
                                                                    <option value="Roboto Slab" style="font-family: 'Roboto Slab';">Roboto Slab</option>
                                                                    <option value="Cormorant Garamond" style="font-family: 'Cormorant Garamond';">Cormorant Garamond</option>
                                                                    <option value="Bitter" style="font-family: Bitter;">Bitter</option>
                                                                    <option value="Spectral" style="font-family: Spectral;">Spectral</option>
                                                                    <option value="Crimson Text" style="font-family: 'Crimson Text';">Crimson Text</option>
                                                                    <option value="Libre Baskerville" style="font-family: 'Libre Baskerville';">Libre Baskerville</option>
                                                                    <option value="PT Serif" style="font-family: 'PT Serif';">PT Serif</option>
                                                                </optgroup>

                                                                <optgroup label="Google Fonts - Creative / Handwriting">
                                                                    <option value="Pacifico" style="font-family: Pacifico;">Pacifico</option>
                                                                    <option value="Dancing Script" style="font-family: 'Dancing Script';">Dancing Script</option>
                                                                    <option value="Great Vibes" style="font-family: 'Great Vibes';">Great Vibes</option>
                                                                    <option value="Satisfy" style="font-family: Satisfy;">Satisfy</option>
                                                                    <option value="Shadows Into Light" style="font-family: 'Shadows Into Light';">Shadows Into Light</option>
                                                                    <option value="Amatic SC" style="font-family: 'Amatic SC';">Amatic SC</option>
                                                                    <option value="Kaushan Script" style="font-family: 'Kaushan Script';">Kaushan Script</option>
                                                                    <option value="Caveat" style="font-family: Caveat;">Caveat</option>
                                                                    <option value="Patrick Hand" style="font-family: 'Patrick Hand';">Patrick Hand</option>
                                                                    <option value="Indie Flower" style="font-family: 'Indie Flower';">Indie Flower</option>
                                                                </optgroup>

                                                                <optgroup label="Google Fonts - Fun / Display">
                                                                    <option value="Oswald" style="font-family: Oswald;">Oswald</option>
                                                                    <option value="Anton" style="font-family: Anton;">Anton</option>
                                                                    <option value="Bebas Neue" style="font-family: 'Bebas Neue';">Bebas Neue</option>
                                                                    <option value="Lobster" style="font-family: Lobster;">Lobster</option>
                                                                    <option value="Fredoka" style="font-family: Fredoka;">Fredoka</option>
                                                                    <option value="Baloo 2" style="font-family: 'Baloo 2';">Baloo 2</option>
                                                                    <option value="Chewy" style="font-family: Chewy;">Chewy</option>
                                                                    <option value="Luckiest Guy" style="font-family: 'Luckiest Guy';">Luckiest Guy</option>

                                                                </optgroup>
                                                            </select>

                                                            <!-- Font Size -->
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
                                            <!-- Radio Buttons -->
                                            <div class="row d-flex align-items-center m-2">
                                                <div class="col-md-4 col-sm-4 col-lg-2">
                                                    <div class="form-check">

                                                        <input class="form-check-input event_type" type="radio" name="quotation_type" id="event" value="Event" {{ ($quotationEdit['quotation_type'] ?? 'Event') === 'Event' ? 'checked' : '' }}>
                                                        <label class="fontweight" for="event">Event</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4 col-lg-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input event_type" type="radio" name="quotation_type" id="ceremony" value="Ceremony" {{ ($quotationEdit['quotation_type'] ?? 'Event') === 'Ceremony' ? 'checked' : '' }}>
                                                        <label class="fontweight" for="ceremony">Ceremony</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4 col-lg-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input event_type" type="radio" name="quotation_type" id="package" value="Package" {{ ($quotationEdit['quotation_type'] ?? 'Event') === 'Package' ? 'checked' : '' }}>
                                                        <label class="fontweight" for="package">Package</label>
                                                    </div>
                                                </div>

                                                <!-- Package Section -->

                                                <div class="col-md-4 col-sm-4 col-lg-4" id="packageRadio" style="display: none;">
                                                    <!-- Package Name -->
                                                    <select class="form-control input-design" name="packageName" id="packageNameDropdown">
                                                        <option value="" disabled selected>Select Package</option>
                                                        @foreach($allPackages as $pkg)
                                                        <option value="{{ $pkg['package_name'] }}"
                                                            data-type="{{ $pkg['package_type'] }}"
                                                            {{ isset($quotationEdit['package_name']) && $quotationEdit['package_name'] == $pkg['package_name'] ? 'selected' : '' }}>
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

                                            <!-- Event and Charges Section -->
                                            @if($quotationEdit['quotation_type'] !== 'Ceremony')
                                            <div class="row" id="eventRadio" style="display: none;">
                                                <!-- Headings Section -->
                                                <div class="col-12">

                                                    <div class="table-responsive">
                                                        <!-- Event and Charges Section -->
                                                        <div class="col-12">
                                                            <div class="row d-flex align-items-center m-3">
                                                                <input type="hidden" name="company_id" id="company_id" value="{{$company_id}}">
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
                                                                            {{ isset($quotationEdit['eventName']['id']) && $quotationEdit['eventName']['id'] == $event['id'] ? 'selected' : '' }}>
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
                                                                        id="charges" value="{{ $quotationEdit['charges'] ?? '' }}" name="charges" placeholder="Charges">
                                                                </div>
                                                                <div class="col-md-2 col-12 col-form-label">
                                                                    <label class="fontweight" for="remarks">Remarks</label>
                                                                </div>
                                                                <div class="col-md-2 col-12">
                                                                    <input type="text" class="form-control input-design" value="{{ $quotationEdit['remarks'] ?? '' }}" id="remarks" name="remarks" placeholder="Remarks">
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
$processedCeremonies = [];
@endphp
@foreach($quotationEdit['getQuotationCeremony'] ?? [] as $index => $ceremonyService)
@php
$ceremonyId = $ceremonyService['ceremony']['id'] ?? null;
$showDropdown = !in_array($ceremonyId, $processedCeremonies);
if($ceremonyId) {
    $processedCeremonies[] = $ceremonyId;
}
@endphp
<tr class="ceremony-row" data-ceremony-id="ceremony-{{ $index }}">
    <td>
        @if($showDropdown)
            <select class="form-control input-design" name="ceremony_name[]">
                <option value="" disabled>Select Ceremony</option>
                @foreach($ceremoniesData as $ceremony)
                <option value="{{ $ceremony['id'] }}"
                    {{ isset($ceremonyService['ceremony']['id']) && $ceremonyService['ceremony']['id'] == $ceremony['id'] ? 'selected' : '' }}>
                    {{ $ceremony['name'] }}
                </option>
                @endforeach
            </select>
        @else
            <input type="hidden" name="ceremony_name[]" value="{{ $ceremonyId }}">
            <span class="text-muted">{{ $ceremonyService['ceremony']['name'] ?? 'Same as above' }}</span>
        @endif
    </td>
    <td>
        <select class="form-control input-design" name="services[]">
            <option value="" disabled>Select Service</option>
            @foreach($services as $service)
            <option value="{{ $service['id'] }}"
                {{ isset($ceremonyService['servicesData']['id']) && $ceremonyService['servicesData']['id'] == $service['id'] ? 'selected' : '' }}>
                {{ $service['name'] }}
            </option>
            @endforeach
        </select>
    </td>
    <td>
        <input type="text" name="qty[]"
            value="{{ $ceremonyService['qty'] ?? '' }}"
            class="form-control input-design validate-numeric"
            placeholder="Enter Team Members">
    </td>
    <td>
        <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
        <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
    </td>
</tr>
@endforeach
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
                                            @endif

                                            <div class="row mt-4" id="ceremonyRadio" style="display: none;">
                                                <div class="col-12">
                                                    <div class="table-responsive">
                                                        <table class="table" id="ceremonyTable">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col">Ceremony Name</th>
                                                                    <th scope="col">Service Name</th>
                                                                    <th scope="col">Price</th>
                                                                    <th scope="col">Quantity</th>
                                                                    <th scope="col">Total</th>
                                                                    <th scope="col" class="text-center">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="ceremonyTableBody">
                                                                @if(isset($quotationEdit['getQuotationCeremony']) && !empty($quotationEdit['getQuotationCeremony']))
                                                                    @php
                                                                    $processedCeremonies = [];
                                                                    @endphp
                                                                    @foreach($quotationEdit['getQuotationCeremony'] as $index => $item)
                                                                    @php
                                                                    $ceremonyId = $item['ceremony']['id'] ?? null;
                                                                    $showDropdown = !in_array($ceremonyId, $processedCeremonies);
                                                                    if($ceremonyId) {
                                                                        $processedCeremonies[] = $ceremonyId;
                                                                    }
                                                                    @endphp
                                                                        <tr class="ceremony-row" data-ceremony-id="ceremony-{{ $index }}">
                                                                            <td>
                                                                                @if($showDropdown)
                                                                                    <select class="form-control input-design" name="ceremony_name[]">
                                                                                        <option value="" disabled>Select Ceremony</option>
                                                                                        @foreach($ceremoniesData as $ceremony)
                                                                                            <option value="{{ $ceremony['id'] }}" {{ isset($item['ceremony']['id']) && $item['ceremony']['id'] == $ceremony['id'] ? 'selected' : '' }}>
                                                                                                {{ $ceremony['name'] }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                @else
                                                                                    <input type="hidden" name="ceremony_name[]" value="{{ $ceremonyId }}">
                                                                                    <span class="text-muted">{{ $item['ceremony']['name'] ?? 'Same as above' }}</span>
                                                                                @endif
                                                                            </td>
                                                                            <td>
                                                                                <select class="form-control input-design service-select" name="services[]">
                                                                                    <option value="" disabled>Select Service</option>
                                                                                    @foreach($services as $service)
                                                                                        <option value="{{ $service['id'] }}" data-prices="{{ $service['charges'] ?? '' }}" {{ isset($item['servicesData']['id']) && $item['servicesData']['id'] == $service['id'] ? 'selected' : '' }}>
                                                                                            {{ $service['name'] }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="price[]" class="form-control input-design validate-numeric price-input" placeholder="Enter Price" value="{{ $item['price'] ?? '' }}">
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="qty[]" class="form-control input-design validate-numeric qty-input" placeholder="Enter Quantity" value="{{ $item['qty'] ?? '' }}">
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="total[]" class="form-control input-design total-input validate-numeric" placeholder="Enter Total" value="{{ $item['total'] ?? '' }}">
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                                                                <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @else
                                                                <tr class="ceremony-row" data-ceremony-id="ceremony-0">
                                                                    <td>
                                                                        <select class="form-control input-design" name="ceremony_name[]">
                                                                            <option value="" disabled selected>Select Ceremony</option>
                                                                            @foreach($ceremoniesData as $ceremony)
                                                                            <option value="{{ $ceremony['id'] }}">{{ $ceremony['name'] }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <select class="form-control input-design service-select" name="services[]">
                                                                            <option value="" disabled selected>Select Service</option>
                                                                            @foreach($services as $service)
                                                                            <option value="{{ $service['id'] }}" data-prices="{{ $service['charges'] ?? '' }}">{{ $service['name'] }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="price[]" class="form-control input-design validate-numeric price-input" placeholder="Enter Price">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="qty[]" class="form-control input-design validate-numeric qty-input" placeholder="Enter Quantity">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="total[]" class="form-control input-design total-input validate-numeric" placeholder="Enter Total">
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                                                        <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
                                                                    </td>
                                                                </tr>
                                                                @endif
                                                            </tbody>
                                                            <tfoot>
                                                                <tr>
                                                                    <td colspan="3"></td>
                                                                    <th scope="col" class="fs-5 text-end">Grand Total:</th>
                                                                    <td>
                                                                        <input type="text" name="grand_total" id="grandTotal" class="form-control input-design validate-numeric" readonly value="{{ $quotationEdit['grand_total'] ?? '' }}">
                                                                    </td>
                                                                    <td></td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="text-left">
                                                    <button type="button" id="addMoreBtn2" class="btn btn-outline-primary add-more-btn add-more-btn-style btn-sm">Add Ceremony</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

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
                                                <label for="album_type" class="mt-3 col-md-2 col-form-label fontweight">Album Type</label>
                                                <div class="mt-3 col-md-2">
                                                    <select class="form-control input-design" name="album_type" id="albumType">
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach($albumtypesData as $album)
                                                        <option value="{{ $album['id'] }}" {{ isset($quotationEdit['album_type']) && $quotationEdit['album_type'] == $album['id'] ? 'selected' : '' }}>{{ $album['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>


                                                <!-- Cover Type -->
                                                <label for="cover_type" class="mt-3 col-md-2 col-form-label fontweight">Cover Type</label>
                                                <div class="mt-3 col-md-2">
                                                    <select class="form-control input-design" name="cover_type" id="coverType">
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach($covertypesData as $cover)
                                                        <option value="{{ $cover['id'] }}" {{ isset($quotationEdit['cover_type']) && $quotationEdit['cover_type'] == $cover['id'] ? 'selected' : '' }}>{{ $cover['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>


                                                <!-- Media Print -->
                                                <label for="media_print" class="mb-2 col-md-2 col-form-label fontweight">Media Print</label>
                                                <div class="mb-2 col-md-2">
                                                    <select class="form-control input-design" name="media_print" id="mediaPrint">
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach($mediaprintsData as $media)
                                                        <option value="{{ $media['id'] }}" {{ isset($quotationEdit['media_print']) && $quotationEdit['media_print'] == $media['id'] ? 'selected' : '' }}>{{ $media['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>


                                                <!-- No. of Sheets -->
                                                <label for="no_of_sheets" class="mb-2 mt-2 col-md-2 col-form-label fontweight">No. of Sheets</label>
                                                <div class="mb-2 mt-2 col-md-2">
                                                    <input type="text" name="no_of_sheets" value="{{ $quotationEdit['no_of_sheets'] ?? '' }}" class="form-control input-design validate-numeric" id="no_of_sheets" placeholder="No. of Sheets">
                                                </div>

                                                <!-- Photo Per Sheet. -->
                                                <label for="photo_print_no" class="mb-2 col-md-2 col-form-label fontweight">Photo Per Sheet</label>
                                                <div class="mb-2 mt-2 col-md-2">
                                                    <input type="text" name="photo_print_no" value="{{ $quotationEdit['photo_print_no'] ?? '' }}" class="form-control input-design validate-numeric" id="photo_print_no" placeholder="Photo Per Sheet">
                                                </div>

                                                <!-- No. of Photos -->
                                                <label for="no_of_photos" class="mb-2 col-md-2 col-form-label fontweight">No. of Photos</label>
                                                <div class="mb-2 col-md-2">
                                                    <input type="text" name="no_of_photos" value="{{ $quotationEdit['no_of_photos'] ?? '' }}" class="form-control input-design validate-numeric" id="no_of_photos" placeholder="No. of Photos">
                                                </div>



                                                <!-- Photo Print Size -->
                                                <label for="photo_print_size" class="col-md-2 col-form-label fontweight">Photo Print Size</label>
                                                <div class="col-md-2">
                                                    <select class="form-control input-design" name="photo_print_size" id="photo_print_size">
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach($photoprint_sizeData as $photo)
                                                        <option value="{{ $photo['id'] }}" {{ isset($quotationEdit['photo_print_size']) && $quotationEdit['photo_print_size'] == $photo['id'] ? 'selected' : '' }}>{{ $photo['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Remarks -->
                                                <label for="post_production_remarks" class="mb-2 col-md-2 col-form-label fontweight">Remarks</label>
                                                <div class="mb-2 col-md-2">
                                                    <input type="text" name="post_production_remarks" value="{{ $quotationEdit['post_production_remarks'] ?? '' }}" class="form-control input-design" id="post_production_remarks" placeholder="Remarks">
                                                </div>

                                                <label class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3"></label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3"></div>

                                                <label for="highlight"
                                                    class="mt-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Highlight</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="highlight" class="form-control input-design" id="highlight"
                                                        placeholder="Highlight" value="{{ $quotationEdit['highlight'] ?? '' }}">
                                                </div>

                                                <label for="teaser"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Teaser</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="teaser" class="form-control input-design" id="teaser"
                                                        placeholder="Teaser" value="{{ $quotationEdit['teaser'] ?? '' }}">
                                                </div>

                                                <label for="full_movie"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Full Movie</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="full_movie" class="form-control input-design" id="full_movie"
                                                        placeholder="Full Movie" value="{{ $quotationEdit['full_movie'] ?? '' }}">
                                                </div>

                                                <label for="reel"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Reel</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="reel" class="form-control input-design" id="reel"
                                                        placeholder="Reel" value="{{ $quotationEdit['reel'] ?? '' }}">
                                                </div>

                                                <label for="e_invitation_card"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">E Invitation Card</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="e_invitation_card" class="form-control input-design" id="e_invitation_card"
                                                        placeholder="E Invitation Card" value="{{ $quotationEdit['e_invitation_card'] ?? '' }}">
                                                </div>

                                                <label for="pen_drive"
                                                    class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Pen Drive</label>
                                                <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                    <input type="text" name="pen_drive" class="form-control input-design validate-numeric" id="pen_drive"
                                                        placeholder="Pen Drive" value="{{ $quotationEdit['pen_drive'] ?? '' }}">
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    <button type="button" class="btn btn-outline-dark btn-sm me-2"
                                        style="border-radius: 10px;">Cancel</button>
                                    <button type="submit" class="btn btn-primary btn-sm btn-style">Update</button>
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
    async function fetchQuotationData(selectedId) {
        const jwtToken = await fetchJwtToken();

        if (!jwtToken) {
            console.warn('JWT Token missing');
            return;
        }

        // PREPOST PRODUCTION IMAGES Reset image previews
        resetImagePreview('preProduction');
        resetImagePreview('postProduction');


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
                // Handle pre-production image
                if (data.pre_pro_image) {
                    updateImagePreview('preProduction', data.pre_pro_image, '{{ $baseUrl }}/storage/');
                }

                // Handle post-production image
                if (data.post_pro_images) {
                    updateImagePreview('postProduction', data.post_pro_images, '{{ $baseUrl }}/storage/');
                }
            } else {
                editorInstance.setEditorContents('', '');
            }
        } catch (error) {
            console.error('Error fetching quotation data:', error);
            editorInstance.setEditorContents('', '');
            resetImagePreview('preProduction');
            resetImagePreview('postProduction');
        }
    }

    const selectElement = document.querySelector('select[name="title"]');

    // onchange handler
    selectElement.addEventListener('change', function() {
        const selectedId = this.value;
        if (selectedId) {
            fetchQuotationData(selectedId);
        } else {
            editorInstance.setEditorContents('', '');
        }
    });

    // page load par already selected option ka data fetch karna
    document.addEventListener('DOMContentLoaded', function() {
        if (selectElement.value) {
            fetchQuotationData(selectElement.value);
        }
    });

    function updateImagePreview(type, filePath, baseUrl) {
        if (!filePath) {
            console.warn(`No file path provided for ${type}`);
            return;
        }
        const previewLink = document.getElementById(`${type}PreviewLink`);
        const previewImg = document.getElementById(`${type}Preview`);
        const ext = filePath.split('.').pop().toLowerCase();
        const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);

        if (isImage) {
            const fullPath = baseUrl + filePath;
            previewLink.href = fullPath;
            previewImg.src = fullPath;
            previewImg.classList.remove('d-none');
            previewLink.classList.remove('d-none');
            previewLink.innerHTML = `<img id="${type}Preview" src="${fullPath}" class="img-thumbnail doc-preview" style="max-height: 40px;">`;

            // Set the relative path in the hidden input
            const hiddenInput = document.getElementById(`${type === 'preProduction' ? 'pre_pro_image_hidden' : 'post_pro_images_hidden'}`);
            if (hiddenInput) {
                hiddenInput.value = filePath; // Store only the relative path
            }
        } else {
            previewLink.href = baseUrl + filePath;
            previewLink.classList.remove('d-none');
            previewLink.innerHTML = '<i class="fa fa-file-alt"></i> View Document';
            previewImg.classList.add('d-none');

            // Set the relative path in the hidden input for non-image files
            const hiddenInput = document.getElementById(`${type === 'preProduction' ? 'pre_pro_image_hidden' : 'post_pro_images_hidden'}`);
            if (hiddenInput) {
                hiddenInput.value = filePath;
            }
        }
    }

    // Helper function to reset image preview
    function resetImagePreview(type) {
        const previewLink = document.getElementById(`${type}PreviewLink`);
        const previewImg = document.getElementById(`${type}Preview`);

        if (previewLink) {
            previewLink.href = '#';
            previewLink.classList.add('d-none');
            previewLink.innerHTML = `<img id="${type}Preview" src="#" class="img-thumbnail d-none" width="40">`;
        }

        if (previewImg) {
            previewImg.src = '#';
            previewImg.classList.add('d-none');
        }
    }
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
            const selectedCeremonyId = ceremonySelect ? ceremonySelect.value : null;

            addServiceRow(selectedCeremonyId); // Pass the selected ceremony ID to the new row

            const newRow = document.createElement('tr');
            newRow.classList.add('service-row');
            newRow.setAttribute('data-ceremony-id', ceremonyRow.dataset.ceremonyId);

            let optionsHtml = `<option value="" disabled selected>Select Service</option>`;
            services.forEach(service => {
                optionsHtml += `<option value="${service.id}">${service.name}</option>`;
            });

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
        const packageRadio = document.getElementById('package');
        const eventSection = document.getElementById('eventRadio');
        const ceremonySection = document.getElementById('ceremonyRadio');
        const packageSection = document.getElementById('packageRadio');
        const servicesTableBody = document.getElementById('servicesTableBody');
        const ceremonyTableBody = document.getElementById('ceremonyTableBody');
        const packageNameDropdown = document.getElementById('packageNameDropdown');
        const packageDetailsDiv = document.getElementById('packageDetails');
        const packageContent = document.getElementById('packageContent');
        const addMoreBtn1 = document.getElementById('addMoreBtn1');
        const addMoreBtn2 = document.getElementById('addMoreBtn2');
        const grandTotalDisplay = document.getElementById('grandTotal');

        let ceremonyCounter1 = 1;
        let ceremonyCounter2 = 1;
        let lastSelectedRadio = document.querySelector('input[name="quotation_type"]:checked');
        let lastCeremonyId = null;


        if (ceremonyTableBody.lastElementChild) {
            const lastCeremonySelect = ceremonyTableBody.lastElementChild.querySelector('select[name="ceremony_name[]"]');
            if (lastCeremonySelect) {
                lastCeremonyId = lastCeremonySelect.value;
            }
        }

        // Log initial state for debugging
        console.log('Initial elements:', {
            eventRadio,
            ceremonyRadio,
            packageRadio,
            eventSection,
            ceremonySection,
            packageSection,
            servicesTableBody,
            ceremonyTableBody
        });

        // Check if a section has filled fields
        function hasFilledFields(container) {
            if (!container) return false;
            const fields = container.querySelectorAll('input, select');
            for (let field of fields) {
                if (field.value && field.value.trim() !== '') {
                    return true;
                }
            }
            return false;
        }

        // Update visibility based on selected radio
        function updateVisibility(selectedType) {
            console.log('updateVisibility called with:', selectedType);
            const isEvent = selectedType === 'Event';
            const isCeremony = selectedType === 'Ceremony';
            const isPackage = selectedType === 'Package';
            console.log('isCeremony:', isCeremony);

            // Show/hide sections (handle null gracefully)
            if (eventSection) {
                eventSection.style.display = isEvent ? 'block' : 'none';
            }
            if (ceremonySection) {
                ceremonySection.style.display = isCeremony ? 'block' : 'none';
                console.log('ceremonySection display:', ceremonySection.style.display);
            }
            if (packageSection) {
                packageSection.style.display = isPackage ? 'block' : 'none';
            }

            // Show/hide tables
            const servicesTable = servicesTableBody?.closest('table');
            const ceremonyTable = ceremonyTableBody?.closest('table');
            if (servicesTable) {
                servicesTable.style.display = isEvent ? 'table' : 'none';
            }
            if (ceremonyTable) {
                ceremonyTable.style.display = isCeremony ? 'table' : 'none';
                console.log('ceremonyTable display:', ceremonyTable.style.display);
            }

            // Disable/enable inputs in sections
            if (eventSection) {
                document.querySelectorAll('#eventRadio input:not([type=radio]), #eventRadio select').forEach(el => {
                    el.disabled = !isEvent;
                    if (!isEvent) el.value = '';
                });
            }
            if (ceremonySection) {
                document.querySelectorAll('#ceremonyRadio input:not([type=radio]), #ceremonyRadio select').forEach(el => {
                    el.disabled = !isCeremony;
                    if (!isCeremony) el.value = '';
                });
            }

            // Clear opposite table and reset fields if switching
            if (isEvent && ceremonyTableBody) {
                ceremonyTableBody.innerHTML = '';
                if (packageNameDropdown) packageNameDropdown.value = '';
                if (packageDetailsDiv) packageDetailsDiv.style.display = 'none';
                if (packageContent) packageContent.innerHTML = '';
            } else if (isCeremony && servicesTableBody && ceremonyTableBody) {
                servicesTableBody.innerHTML = '';
                if (packageNameDropdown) packageNameDropdown.value = '';
                if (packageDetailsDiv) packageDetailsDiv.style.display = 'none';
                if (packageContent) packageContent.innerHTML = '';
                if (ceremonyTableBody.innerHTML === '' && Array.isArray(ceremonies)) {
                    console.log('Adding ceremony row');
                    addCeremonyRow();
                } else if (!Array.isArray(ceremonies)) {
                    console.warn('ceremonies is not an array:', ceremonies);
                }
            } else if (isPackage && servicesTableBody && ceremonyTableBody) {
                servicesTableBody.innerHTML = '';
                ceremonyTableBody.innerHTML = '';
            }

            // Update grand total for Ceremony mode
            if (isCeremony && grandTotalDisplay) {
                updateGrandTotal();
            }
        }

        // Confirm switching between radio buttons
        async function confirmSwitch(currentRadio, checkTableBody) {
            if (hasFilledFields(checkTableBody)) {
                const result = await Swal.fire({
                    title: 'Are you sure?',
                    text: 'You will lose your filled data. Do you want to switch?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, switch it!',
                    cancelButtonText: 'No, keep it',
                    reverseButtons: true
                });

                if (!result.isConfirmed) {
                    if (lastSelectedRadio) {
                        lastSelectedRadio.checked = true;
                    }
                    currentRadio.checked = false;
                    return false;
                }
            }

            lastSelectedRadio = currentRadio;
            updateVisibility(currentRadio.value);
            return true;
        }

        // Event listeners for radio buttons
        if (eventRadio) {
            eventRadio.addEventListener('change', function() {
                console.log('Event radio clicked, value:', this.value);
                confirmSwitch(this, ceremonyTableBody);
            });
        }
        if (ceremonyRadio) {
            ceremonyRadio.addEventListener('change', function() {
                console.log('Ceremony radio clicked, value:', this.value);
                confirmSwitch(this, servicesTableBody);
            });
        }
        if (packageRadio) {
            packageRadio.addEventListener('change', function() {
                console.log('Package radio clicked, value:', this.value);
                updateVisibility('Package');
            });
        }

        // Initialize visibility on page load
        let initialType = document.querySelector('input[name="quotation_type"]:checked')?.value || 'Event';
        if (!['Event', 'Ceremony', 'Package'].includes(initialType)) {
            console.warn(`Invalid initial type: ${initialType}, defaulting to Event`);
            if (eventRadio) {
                eventRadio.checked = true;
                initialType = 'Event';
            }
        }
        console.log('Initial type:', initialType);
        updateVisibility(initialType);

        // Handle service select change
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('service-select')) {
                const row = e.target.closest('tr');
                const priceInput = row.querySelector('.price-input');
                const selectedOption = e.target.options[e.target.selectedIndex];
                const price = selectedOption.getAttribute('data-prices') || '';

                if (priceInput) {
                    priceInput.value = price;
                    const event = new Event('input');
                    priceInput.dispatchEvent(event);
                    updateGrandTotal();
                }
            }
        });

        // Handle price and quantity input changes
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

        // Get ceremony options
    function getCeremonyOptions(selectedId = null) {
    let options = `<option value="" disabled ${selectedId === null ? 'selected' : ''}>Select Ceremony</option>`;
    if (Array.isArray(ceremonies)) {
        options += ceremonies.map(c => {
            const selected = selectedId == c.id ? 'selected' : '';
            return `<option value="${c.id}" ${selected}>${c.name}</option>`;
        }).join('');
    } else {
        console.warn('ceremonies is not an array:', ceremonies);
        options += `<option disabled>No ceremonies available</option>`;
    }
    return options;
}
        // Get service options
       function getServiceOptions(selectedId = null) {
    let options = `<option value="" disabled ${selectedId === null ? 'selected' : ''}>Select Service</option>`;
    if (Array.isArray(services)) {
        options += services.map(s => {
            const selected = selectedId == s.id ? 'selected' : '';
            return `<option value="${s.id}" data-prices="${s.charges ?? ''}" ${selected}>${s.name}</option>`;
        }).join('');
    } else {
        console.warn('services is not an array:', services);
        options += `<option disabled>No services available</option>`;
    }
    return options;
}

        // Add a new service row (for Event mode)
 function addServiceRow(ceremonyIdToUse = null) {
    const ceremonyId = `ceremony-${ceremonyCounter1++}`;
    const newRow = document.createElement('tr');
    newRow.classList.add('ceremony-row');
    newRow.setAttribute('data-ceremony-id', ceremonyId);

    // Check if we should use the same ceremony as the last row
    let ceremonyCell;
    
    if (ceremonyIdToUse && lastCeremonyId === ceremonyIdToUse) {
        // Use hidden input for duplicate ceremony
        ceremonyCell = `<input type="hidden" name="ceremony_name[]" value="${ceremonyIdToUse}">
                       <span class="text-muted">Same as above</span>`;
    } else {
        // Use dropdown for new ceremony or first occurrence - pass the ceremonyIdToUse to select it
        ceremonyCell = `<select class="form-control input-design ceremonyDropdown" name="ceremony_name[]" id="${ceremonyId}" data-ceremony-id="${ceremonyId}">
                           ${getCeremonyOptions(ceremonyIdToUse)}
                       </select>`;
        if (ceremonyIdToUse) {
            lastCeremonyId = ceremonyIdToUse;
        }
    }

    newRow.innerHTML = `
        <td>${ceremonyCell}</td>
        <td>
            <select class="form-control input-design service-select" name="services[]">
                ${getServiceOptions()} 
            </select>
        </td>
        <td>
            <input type="text" class="form-control input-design validate-numeric qty-input" name="qty[]" placeholder="Enter Quantity">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-success add-service-btn" data-ceremony-id="${ceremonyId}">+</button>
            <button type="button" class="btn btn-sm btn-outline-danger remove-btn" data-ceremony-id="${ceremonyId}">×</button>
        </td>
    `;

    if (servicesTableBody) {
        servicesTableBody.appendChild(newRow);
        const eventId = document.getElementById('event_name')?.value;
        const dropdown = document.getElementById(ceremonyId);
        if (eventId && dropdown) {
            fetchCeremoniesByEventId(eventId, dropdown);
        }
        addRemoveEvent(newRow);
    }
}
        // Add a new ceremony row (for Ceremony mode)
      function addCeremonyRow(selectedCeremonyId = null, selectedServiceId = null) {
    console.log('addCeremonyRow called');
    const ceremonyId = `ceremony-${ceremonyCounter2++}`;
    const newRow = document.createElement('tr');
    newRow.classList.add('ceremony-row');
    newRow.setAttribute('data-ceremony-id', ceremonyId);

    // Check if we should use the same ceremony as the last row
    let ceremonyCell;
    
    if (selectedCeremonyId && lastCeremonyId === selectedCeremonyId) {
        // Use hidden input for duplicate ceremony
        ceremonyCell = `<input type="hidden" name="ceremony_name[]" value="${selectedCeremonyId}">
                       <span class="text-muted">Same as above</span>`;
    } else {
        // Use dropdown for new ceremony or first occurrence
        ceremonyCell = `<select class="form-control input-design ceremonyDropdown" name="ceremony_name[]" id="${ceremonyId}" data-ceremony-id="${ceremonyId}">
                           ${getCeremonyOptions(selectedCeremonyId)}
                       </select>`;
        if (selectedCeremonyId) {
            lastCeremonyId = selectedCeremonyId;
        }
    }

    newRow.innerHTML = `
        <td>${ceremonyCell}</td>
        <td>
            <select class="form-control input-design service-select" name="services[]">
                ${getServiceOptions(selectedServiceId)}
            </select>
        </td>
        <td>
            <input type="text" name="price[]" class="form-control input-design validate-numeric price-input" placeholder="Enter Price">
        </td>
        <td>
            <input type="text" name="qty[]" class="form-control input-design validate-numeric qty-input" placeholder="Enter Quantity">
        </td>
        <td>
            <input type="text" name="total[]" class="form-control input-design total-input validate-numeric" placeholder="Enter Total">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
            <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
        </td>
    `;

    if (ceremonyTableBody) {
        console.log('Appending row to ceremonyTableBody');
        ceremonyTableBody.appendChild(newRow);

        // Update lastCeremonyId if a dropdown was used
        const ceremonySelect = newRow.querySelector('select[name="ceremony_name[]"]');
        if (ceremonySelect) {
            ceremonySelect.addEventListener('change', function() {
                lastCeremonyId = this.value;
            });
        }

        addCeremonyTotalEvent(newRow);
        addRemoveEvent(newRow);
        updateGrandTotal();
    }
}

        // Add remove event to a row
        function addRemoveEvent(row) {
            const removeBtn = row.querySelector('.remove-btn');
            if (removeBtn) {
                removeBtn.addEventListener('click', function() {
                    row.remove();
                    updateGrandTotal();
                });
            }
        }

        // Update grand total
        function updateGrandTotal() {
            if (!grandTotalDisplay || !ceremonyTableBody) return;
            let grandTotal = 0;
            const totalInputs = ceremonyTableBody.querySelectorAll('input[name="total[]"]');
            totalInputs.forEach(input => {
                grandTotal += parseFloat(input.value) || 0;
            });
            grandTotalDisplay.value = grandTotal.toFixed(2);
        }

        // Add total calculation event for ceremony row
        function addCeremonyTotalEvent(row) {
            const priceInput = row.querySelector('.price-input');
            const qtyInput = row.querySelector('.qty-input');
            const totalInput = row.querySelector('.total-input');

            if (priceInput && qtyInput && totalInput) {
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
        }

        // Add more buttons event listeners
        if (addMoreBtn1) {
            addMoreBtn1.addEventListener('click', function(event) {
                event.preventDefault();
                addServiceRow();
            });
        }
        if (addMoreBtn2) {
            addMoreBtn2.addEventListener('click', function(event) {
                event.preventDefault();
                addCeremonyRow();
            });
        }

        // Initialize remove and total events for existing rows
        if (servicesTableBody) {
            servicesTableBody.querySelectorAll('.remove-btn').forEach(btn => {
                addRemoveEvent(btn.closest('tr'));
            });
        }
        if (ceremonyTableBody) {
            ceremonyTableBody.querySelectorAll('.remove-btn').forEach(btn => {
                addRemoveEvent(btn.closest('tr'));
                addCeremonyTotalEvent(btn.closest('tr'));
            });
        }

        // Fetch ceremonies by event ID
        async function fetchCeremoniesByEventId(eventId, dropdown) {
            if (!eventId || !dropdown) {
                console.warn('fetchCeremoniesByEventId: Missing eventId or dropdown');
                return;
            }
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) {
                console.warn('fetchCeremoniesByEventId: No JWT token');
                return;
            }

            fetch(`${API_BASE_URL}/ceremonies/getCeremonyByEventId/${eventId}`, {
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem('company_id') ?? ''
                    },
                })
                .then(response => response.json())
                .then(data => {
                    dropdown.innerHTML = '';
                    if (!data || data.length === 0) {
                        dropdown.innerHTML = `<option disabled selected>No ceremonies available</option>`;
                        return;
                    }

                    dropdown.innerHTML = `<option value="" disabled selected>Select</option>` + data.map(ceremony => {
                        const selected = dropdown.closest('tr').dataset.ceremonyValue == ceremony.id ? 'selected' : '';
                        return `<option value="${ceremony.id}" ${selected}>${ceremony.name}</option>`;
                    }).join('');
                })
                .catch(error => {
                    console.error('Error fetching ceremonies:', error);
                    dropdown.outerHTML = `<span class="text-danger">Error loading ceremonies</span>`;
                });
        }

        // Force update visibility after initialization
        setTimeout(() => {
            updateVisibility(initialType);
        }, 0);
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const eventSelect = document.getElementById('event_name');
        const chargesInput = document.getElementById('charges');

        function updateCharges() {
            const selectedOption = eventSelect.options[eventSelect.selectedIndex];
            const charges = selectedOption ? selectedOption.getAttribute('data-charges') : '';
            chargesInput.value = charges || '';
        }

        // Set initial charges based on quotationEdit if it exists, otherwise use the selected option's data-charges
        const initialCharges = '{{ $quotationEdit['charges'] ?? '' }}';

        if (initialCharges) {
            chargesInput.value = initialCharges;
        } else {
            updateCharges();
        }
        eventSelect.addEventListener('change', updateCharges);
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('service-select')) {
                const selectedOption = e.target.options[e.target.selectedIndex];
                const price = selectedOption ? selectedOption.getAttribute('data-prices') : '';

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
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize ceremonies safely
        let ceremonies = [];
        try {
            const ceremonyDataElement = document.getElementById('ceremony-data');
            if (ceremonyDataElement && ceremonyDataElement.textContent) {
                ceremonies = JSON.parse(ceremonyDataElement.textContent);
                if (!Array.isArray(ceremonies)) {
                    console.warn('ceremony-data is not an array:', ceremonies);
                    ceremonies = [];
                }
            } else {
                console.warn('ceremony-data element not found or empty');
            }
        } catch (error) {
            console.error('Error parsing ceremony-data:', error);
            ceremonies = [];
        }

        const packageNameDropdown = document.getElementById("packageNameDropdown");
        const packageDetailsDiv = document.getElementById("packageDetails");
        const packageContent = document.getElementById("packageContent");

        const fields = {
            album_type: document.getElementById("albumType"),
            no_of_sheets: document.getElementById("no_of_sheets"),
            photo_print_no: document.getElementById("photo_print_no"),
            media_print: document.getElementById("mediaPrint"),
            no_of_photos: document.getElementById("no_of_photos"),
            post_production_remarks: document.getElementById("post_production_remarks"),
            cover_type: document.getElementById("coverType"),
            photo_print_size: document.getElementById("photo_print_size"),
            pen_drive: document.getElementById("pen_drive"),
            e_invitation_card: document.getElementById("e_invitation_card"),
            reel: document.getElementById("reel"),
            full_movie: document.getElementById("full_movie"),
            teaser: document.getElementById("teaser"),
            highlight: document.getElementById("highlight"),
        };

        packageNameDropdown.addEventListener("change", async function() {
            const selectedPackageName = this.value;

            // If no package is selected, clear fields and hide details
            if (!selectedPackageName) {
                Object.values(fields).forEach(field => (field.value = ""));
                packageDetailsDiv.style.display = "none";
                packageContent.innerHTML = "";
                resetEventNameSelect();
                return;
            }

            const jwtToken = await fetchJwtToken();
            if (!jwtToken) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Authentication token missing. Please log in again.',
                });
                return;
            }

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
                    Object.values(fields).forEach(field => (field.value = ""));
                    return;
                }

                const pkg = data.package[0];
                packageDetailsDiv.style.display = "block";

                // Update post-production fields
                fields.album_type.value = pkg.album_type?.id ? String(pkg.album_type.id) : "";
                fields.media_print.value = pkg.media_print?.id ? String(pkg.media_print.id) : "";
                fields.cover_type.value = pkg.cover_type?.id ? String(pkg.cover_type.id) : "";
                fields.photo_print_size.value = pkg.photo_print_size?.id ? String(pkg.photo_print_size.id) : "";
                fields.no_of_sheets.value = pkg.no_of_sheets || "";
                fields.photo_print_no.value = pkg.photo_print_no || "";
                fields.no_of_photos.value = pkg.no_of_photos || "";
                fields.post_production_remarks.value = pkg.post_production_remarks || "";
                fields.pen_drive.value = pkg.pen_drive || "";
                fields.e_invitation_card.value = pkg.e_invitation_card || "";
                fields.reel.value = pkg.reel || "";
                fields.full_movie.value = pkg.full_movie || "";
                fields.teaser.value = pkg.teaser || "";
                fields.highlight.value = pkg.highlight || "";

                // Update charges if applicable
                if (document.getElementById("charges")) {
                    document.getElementById("charges").value = pkg.charges || "";
                }

                // Add hidden inputs for package name and type
                document.getElementById("selected_package_name")?.remove();
                document.getElementById("hidden_package_type")?.remove();
                packageContent.insertAdjacentHTML("beforeend", `
                <input type="hidden" name="package_name" id="selected_package_name" value="${pkg.package_name || ''}">
                <input type="hidden" name="package_type" id="hidden_package_type" value="${pkg.package_type || ''}">
            `);

                // Handle Event or Ceremony type
                if (pkg.package_type === "Event") {
                    document.querySelector('input[value="Event"]').checked = true;
                    toggleSections();
                    document.getElementById("eventRadio").style.display = "block";
                    document.getElementById("ceremonyRadio").style.display = "none";

                    const eventSelect = document.getElementById("event_name");
                    eventSelect.value = pkg.event_name || "";
                    Array.from(eventSelect.options).forEach(option => {
                        option.disabled = option.value !== pkg.event_name;
                    });
                    eventSelect.disabled = false;

                    const tbody = document.getElementById("servicesTableBody");
                    tbody.innerHTML = "";
                    let lastCeremony = null;

                    for (let index = 0; index < pkg.get_package_services.length; index++) {
                        const service = pkg.get_package_services[index];
                        const ceremonySelectId = `ceremony-${index}`;
                        const ceremonyOptions = await getCeremonyOptionsHTML(pkg.event_name, service.ceremony_name);

                        const ceremonyCell = lastCeremony !== service.ceremony_name ?
                            `<select class="form-control input-design ceremonyDropdown" name="ceremony_name[]" id="${ceremonySelectId}">${ceremonyOptions}</select>` :
                            `<input type="hidden" name="ceremony_name[]" value="${service.ceremony_name || ''}">`;

                        const row = `
                        <tr class="ceremony-row" data-ceremony-id="${ceremonySelectId}">
                            <td>${ceremonyCell}</td>
                            <td>
                                <select class="form-control input-design" name="services[]">
                                    ${getServiceName(service.services)}
                                </select>
                            </td>
                            <td>
                                <input type="text" name="qty[]" class="form-control input-design validate-numeric" value="${service.qty || 1}" placeholder="Enter Team Members">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
                            </td>
                        </tr>
                    `;
                        tbody.insertAdjacentHTML("beforeend", row);
                        lastCeremony = service.ceremony_name;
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

                    for (let index = 0; index < pkg.get_package_services.length; index++) {
                        const service = pkg.get_package_services[index];
                        const ceremonySelectId = `ceremony-${index}`;
                        const ceremonyOptions = await getCeremonyOptionsHTML(pkg.event_name, service.ceremony_name);

                        const ceremonyCell = lastCeremony !== service.ceremony_name ?
                            `<select class="form-control input-design ceremonyDropdown" name="ceremony_name[]" id="${ceremonySelectId}">${ceremonyOptions}</select>` :
                            `<input type="hidden" name="ceremony_name[]" value="${service.ceremony_name || ''}">`;

                        const row = `
                        <tr class="ceremony-row" data-ceremony-id="${ceremonySelectId}">
                            <td>${ceremonyCell}</td>
                            <td>
                                <select class="form-control input-design service-select" name="services[]">
                                    ${getServiceName(service.services)}
                                </select>
                            </td>
                            <td>
                                <input type="text" name="price[]" class="form-control input-design validate-numeric price-input" value="${service.price || ''}" placeholder="Enter Price">
                            </td>
                            <td>
                                <input type="text" name="qty[]" class="form-control input-design validate-numeric qty-input" value="${service.qty || ''}" placeholder="Enter Quantity">
                            </td>
                            <td>
                                <input type="text" name="total[]" class="form-control input-design validate-numeric total-input" value="${service.total || ''}" placeholder="Enter Total">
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
                    }

                    document.getElementById("grandTotal").value = grandTotal.toFixed(2);
                }

                // Trigger toggleSections to ensure correct visibility
                toggleSections();
            } catch (error) {
                console.error('Error fetching package:', error);
                packageContent.innerHTML = `<p>Error fetching package details.</p>`;
                packageDetailsDiv.style.display = 'block';
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load package details. Please try again.',
                });
            }
        });

        function getCeremonyName(selectedId = null) {
            if (!ceremonies || !Array.isArray(ceremonies) || ceremonies.length === 0) {
                return `<option value="" disabled selected>No ceremonies available</option>`;
            }
            return ceremonies.map(c => {
                const selected = selectedId == c.id ? 'selected' : '';
                return `<option value="${c.id}" ${selected}>${c.name}</option>`;
            }).join('');
        }

        function getServiceName(selectedId = null) {
            return services.map(s => {
                const selected = selectedId == s.id ? 'selected' : '';
                return `<option value="${s.id}" data-prices="${s.charges ?? ''}" ${selected}>${s.name}</option>`;
            }).join('');
        }

        // Ensure toggleSections is defined globally
        function toggleSections() {
            const selectedOption = document.getElementById("packageNameDropdown").selectedOptions[0];
            const selectedType = selectedOption?.getAttribute("data-type") || "";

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
    // Cache for ceremony data by eventId
    const ceremonyCache = new Map();
    const eventIdSelect = document.getElementById('event_name');
    const ceremonyDropdown = document.getElementById('ceremony-0');
    let jwtToken = null;

    // Fetch JWT token once and cache it
    async function fetchJwtToken() {
        if (jwtToken) return jwtToken; // reuse cached token
        try {
            const tokenRes = await fetch('/get-token');
            const tokenJson = await tokenRes.json();

            if (tokenJson.token) {
                jwtToken = tokenJson.token; // cache it
                return jwtToken;
            } else {
                throw new Error("Token not found");
            }
        } catch (err) {
            handleSessionExpiry(); // make sure this function exists
            return null;
        }
    }

    // Fetch ceremonies and cache the result
    async function fetchCeremoniesByEventId(eventId) {
        if (!eventId) return [];
        if (ceremonyCache.has(eventId)) {
            return ceremonyCache.get(eventId);
        }

        const token = await fetchJwtToken();
        if (!token) return [];

        try {
            const response = await fetch(`${API_BASE_URL}/ceremonies/getCeremonyByEventId/${eventId}`, {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                }
            });
            const data = await response.json();
            ceremonyCache.set(eventId, data || []);
            return data;
        } catch (error) {
            console.error('Error fetching ceremonies:', error);
            return [];
        }
    }

    // Populate a single dropdown with ceremony options
    function populateCeremonyDropdown(dropdown, ceremonies, selectedCeremonies = []) {
        if (!dropdown) return;

        const fragment = document.createDocumentFragment();

        if (!ceremonies || ceremonies.length === 0) {
            const option = document.createElement('option');
            option.textContent = 'No ceremonies available for this event';
            option.disabled = true;
            option.selected = true;
            fragment.appendChild(option);
        } else {
            ceremonies.forEach((ceremony, index) => {
                const option = document.createElement('option');
                option.value = ceremony.id;
                option.textContent = ceremony.name;

                // select if in selectedCeremonies OR if it's the first one
                if (
                    selectedCeremonies.includes(String(ceremony.id)) ||
                    selectedCeremonies.includes(Number(ceremony.id)) ||
                    (selectedCeremonies.length === 0 && index === 0)
                ) {
                    option.selected = true;
                }

                fragment.appendChild(option);
            });
        }

        dropdown.innerHTML = '';
        dropdown.appendChild(fragment);
    }

    // Update all ceremony dropdowns
    async function updateAllCeremonyDropdowns(eventId, selectedCeremonies = []) {
        const ceremonies = await fetchCeremoniesByEventId(eventId);
        const dropdowns = document.querySelectorAll('.ceremony-row select[name="ceremony_name[]"]');
        dropdowns.forEach(dropdown =>
            populateCeremonyDropdown(dropdown, ceremonies, selectedCeremonies)
        );
    }

    // Event listener for event selection change
    eventIdSelect.addEventListener('change', async function() {
        const selectedEventId = this.value;
        await updateAllCeremonyDropdowns(selectedEventId, selectedCeremonies);
    });

    // Initialize on page load
    window.addEventListener('DOMContentLoaded', async function() {
        const selectedEventId = eventIdSelect.value;
        if (selectedEventId) {
            await updateAllCeremonyDropdowns(selectedEventId, selectedCeremonies);
        }
    });

    // Optimized getCeremonyOptionsHTML for dynamic row addition
    async function getCeremonyOptionsHTML(eventId, selectedId = null) {
        const ceremonies = await fetchCeremoniesByEventId(eventId);
        if (!ceremonies || ceremonies.length === 0) {
            return '<option value="" disabled selected>No ceremonies available</option>';
        }
        return ceremonies
            .map((c, index) => {
                const selected =
                    selectedId == c.id || (selectedId == null && index === 0) ?
                    'selected' :
                    '';
                return `<option value="${c.id}" ${selected}>${c.name}</option>`;
            })
            .join('');
    }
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
    const selectedCeremonies = @json($selectedCeremonies ?? []);
</script>

<script>
    const qId = @json($quotationEdit['id'] ?? null);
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
    //font family
    function loadGoogleFont(fontName) {
        const linkId = "google-font-" + fontName.replace(/\s+/g, '-');
        if (!document.getElementById(linkId)) {
            const link = document.createElement("link");
            link.id = linkId;
            link.rel = "stylesheet";
            link.href = "https://fonts.googleapis.com/css2?family=" + fontName.replace(/\s+/g, '+') + ":wght@400;700&display=swap";
            document.head.appendChild(link);
        }
    }

    document.querySelectorAll('.font-family-select').forEach(select => {
        select.addEventListener('change', function() {
            const fontName = this.value;
            loadGoogleFont(fontName);
            document.execCommand("fontName", false, fontName);
        });

        Array.from(select.options).forEach(option => {
            loadGoogleFont(option.value);
        });
    });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->