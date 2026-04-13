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


    .drop-zone input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 2;
        pointer-events: auto;
    }

    .drop-zone.dragover {
        background-color: #f0f8ff;
        border-color: #007bff;
    }

    .file-name {
        margin-left: 10px;
        font-size: 0.85rem;
        color: #666;
    }
</style>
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
        display: block;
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

    @media (max-width: 768px) {
        .reference-label {
            margin-left: 1rem;
        }
    }
</style>
<!-- header End -->
<!-- [ Header ] end -->
<!-- [ Main Content ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Quotation Template</li>
                    <li class="breadcrumb-item" aria-current="page">Create</li>
                </ul>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center">
                <h5 class="card-title m-0 text-primary">Quotation Template</h5>
            </div>
            <div class="col-md-6 d-flex justify-content-end gap-2">
                <a href="{{ route('api.serviceMaster') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
                    Back
                </a>
            </div>
        </div>
        @include('api.layout.alerts')
    </div>

<!-- <pre>{{ print_r($quotations, true) }}</pre> -->
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <div class="card-body">
                    <form id="editorForm" enctype="multipart/form-data">
                        @csrf
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        <input type="hidden" name="company_id" value="{{$company_id}}">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="container-design">
                                    <div class="row">
                                        <label class="col-md-2 col-form-label fontweight">Title*</label>
                                        <div class="col-md-2">
                                            <input type="text" name="title" class="form-control input-design"
                                                placeholder="Enter Title" value="{{ $quotationsGetOne['title'] ?? '' }}"
                                                required>
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <!-- Pre Quotation Image/File -->

                                        <div class="col-md-3">
                                            <label class="form-label fontweight">Pre Quotation Image/File</label>
                                        </div>
                                            <div class="drop-zone d-flex align-items-center gap-2 position-relative" id="dropZonePreProImage">
                                                <i class="fa fa-upload"></i>
                                                <span>Upload</span>
                                                <input type="file" name="pre_pro_image_file" id="pre_pro_image_file" accept="image/jpg,image/jpeg,image/png,application/pdf">
                                                <input type="hidden" id="pre_pro_image_hidden" name="pre_pro_image" value="{{ $quotationsGetOne['pre_pro_image'] ?? '' }}">
                                            </div>
                                            <div class="mt-2">
                                                <img id="previewPrePro" data-initial-src="{{ !empty($quotationsGetOne['pre_pro_image']) ? $baseUrl.'/storage/'.urlencode($quotationsGetOne['pre_pro_image']) : '#' }}" class="img-thumbnail" style="max-height: 50px;">
                                                <a id="PreProPreviewLink" href="#" target="_blank" class="d-none"></a>
                                            </div>
                                        </div>


                                        <!-- Post Quotation Image/File -->
                                        <!-- Post Quotation Image/File -->
                                        <div class="col-md-3">
                                            <label class="form-label fontweight">Post Quotation Image/File</label>
                                        </div>
                                            <div class="drop-zone d-flex align-items-center gap-2 position-relative" id="dropZonePostProImage">
                                                <i class="fa fa-upload"></i>
                                                <span>Upload</span>
                                                <input type="file" id="post_pro_images_file" name="post_pro_images_file" accept="image/jpg,image/jpeg,image/png,application/pdf">
                                                <input type="hidden" id="post_pro_images_hidden" name="post_pro_images" value="{{ $quotationsGetOne['post_pro_images'] ?? '' }}">
                                            </div>
                                            <div class="mt-2">
                                                <img id="previewPostPro" data-initial-src="{{ !empty($quotationsGetOne['post_pro_images']) ? $baseUrl.'/storage/'.urlencode($quotationsGetOne['post_pro_images']) : '#' }}" class="img-thumbnail" style="max-height: 50px;">
                                                <a id="PostProPreviewLink" href="#" target="_blank" class="d-none"></a>
                                            </div>
                                        </div>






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
                                                        <!-- Font Family Dropdown -->
                                                        <select class="font-family-select" data-editor="header" data-command="fontName" id="fontFamilySelectHeader">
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
                                                            <div class="color-picker-btn" data-editor="header"
                                                                id="headerColorBtn"></div>
                                                            <div class="color-palette" id="headerColorPalette">
                                                                <div class="color-palette-header">Theme Colors</div>
                                                                <div class="color-grid" id="headerThemeColors"></div>
                                                                <div class="color-palette-header">Standard Colors</div>
                                                                <div class="color-grid" id="headerStandardColors"></div>
                                                                <div class="custom-color-section">
                                                                    <div class="color-palette-header">Custom Color</div>
                                                                    <input type="color" class="custom-color-input"
                                                                        id="headerCustomColor" value="#000000">
                                                                    <div class="color-preview">
                                                                        <div class="color-preview-box"
                                                                            id="headerColorPreview"></div>
                                                                        <span id="headerColorValue">#000000</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="editor-content" contenteditable="true"
                                                        data-placeholder="Enter body content..." id="headerEditor"></div>
                                                </div>
                                            </div>

                                            <!-- Footer Editor -->
                                            <div class="col-md-6 form-section">
                                                <label class="col-form-label fontweight">
                                                    <i class="fas fa-file-contract me-2"></i>Terms & Conditions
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
                                                        <select class="font-family-select" data-editor="footer" data-command="fontName" id="fontFamilySelectFooter">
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
                                                            <div class="color-picker-btn" data-editor="footer"
                                                                id="footerColorBtn"></div>
                                                            <div class="color-palette" id="footerColorPalette">
                                                                <div class="color-palette-header">Theme Colors</div>
                                                                <div class="color-grid" id="footerThemeColors"></div>
                                                                <div class="color-palette-header">Standard Colors</div>
                                                                <div class="color-grid" id="footerStandardColors"></div>
                                                                <div class="custom-color-section">
                                                                    <div class="color-palette-header">Custom Color</div>
                                                                    <input type="color" class="custom-color-input"
                                                                        id="footerCustomColor" value="#000000">
                                                                    <div class="color-preview">
                                                                        <div class="color-preview-box"
                                                                            id="footerColorPreview"></div>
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
                            <div class="d-flex align-items-center justify-content-center mt-4">
                                <button type="button" class="btn btn-outline-dark btn-sm me-2" id="cancelBtn">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </button>
                                <button type="submit" class="btn btn-primary btn-sm btn-style" id="saveBtn">
                                    <i class="fas fa-save me-2"></i>Save
                                </button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<div class="card card border-0 shadow p-0  bg-body-tertiary mt-2">
    <div class="card-body p-0">
        <div class="card table-responsive">
            <table class="table table-striped table-hover responsive">
                <thead>
                    <tr>
                        <th scope="col">Action</th>
                        <th scope="col">Title</th>
                        <th scope="col">Pre Quotation Image/File</th>
                        <th scope="col">Post Quotation Image/File</th>
                        <th scope="col">Body</th>
                        <th scope="col">Terms & Conditions</th>

                    </tr>
                </thead>
                <tbody>

                    @foreach($quotations as $quotation)
                    <tr>
                        <td>
                            <a href="#" class="view-option" data-id="{{ $quotation['id'] }}"><i
                                    class="fa fa-edit text-warning"></i></a>

                            <!-- <i class="fa-solid fa-ellipsis-vertical actionButton"></i>
                            <div class="actionMenu" style="display: none;">
                                <ul class="m-0 p-2">
                                    <li>
                                        <a href="#" class="view-option" data-id="{{ $quotation['id'] }}"><i
                                                class="fa fa-eye text-primary"></i></a>
                                            </li>
                                </ul>
                            </div> -->
                        </td>

                        <td>{{ $quotation['title'] }}</td>
                        <td>
                            @if($quotation['pre_pro_image'])
                            @php
                            $preProExtension = strtolower(pathinfo($quotation['pre_pro_image'], PATHINFO_EXTENSION));
                            $isPreProImage = in_array($preProExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
                            $isPreProPdf = $preProExtension === 'pdf';
                            @endphp

                            @if($isPreProImage)
                            <a href="{{ $baseUrl . '/storage/' . $quotation['pre_pro_image'] }}" target="_blank">
                                <img src="{{ $baseUrl . '/storage/' . $quotation['pre_pro_image'] }}"
                                    alt="Pre Quotation Image/File" width="60" height="60"
                                    style="object-fit: cover; border-radius: 4px;" />
                            </a>
                            @elseif($isPreProPdf)
                            <a href="{{ $baseUrl . '/storage/' . $quotation['pre_pro_image'] }}" target="_blank" class="btn btn-sm btn-danger">
                                <i class="fa fa-file-pdf"></i> PDF
                            </a>
                            @else
                            <a href="{{ $baseUrl . '/storage/' . $quotation['pre_pro_image'] }}" target="_blank" class="btn btn-sm btn-secondary">
                                <i class="fa fa-file"></i> File
                            </a>
                            @endif
                            @else
                            <span class="text-muted">No file</span>
                            @endif
                        </td>

                        <td>
                            @if($quotation['post_pro_images'] ?? '')
                            @php
                            $postProExtension = strtolower(pathinfo($quotation['post_pro_images'], PATHINFO_EXTENSION));
                            $isPostProImage = in_array($postProExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
                            $isPostProPdf = $postProExtension === 'pdf';
                            @endphp

                            @if($isPostProImage)
                            <a href="{{ $baseUrl . '/storage/' . $quotation['post_pro_images'] }}" target="_blank">
                                <img src="{{ $baseUrl . '/storage/' . $quotation['post_pro_images'] }}"
                                    alt="Post Quotation Image/File" width="60" height="60"
                                    style="object-fit: cover; border-radius: 4px;" />
                            </a>
                            @elseif($isPostProPdf)
                            <a href="{{ $baseUrl . '/storage/' . $quotation['post_pro_images'] }}" target="_blank" class="btn btn-sm btn-danger">
                                <i class="fa fa-file-pdf"></i> PDF
                            </a>
                            @else
                            <a href="{{ $baseUrl . '/storage/' . $quotation['post_pro_images'] }}" target="_blank" class="btn btn-sm btn-secondary">
                                <i class="fa fa-file"></i> File
                            </a>
                            @endif
                            @else
                            <span class="text-muted">No file</span>
                            @endif
                        </td>
                        <td>{!! $quotation['header_text'] !!}</td>
                        <td>{!! $quotation['footer_text'] !!}</td>

                    </tr>
                    @endforeach

                </tbody>
            </table>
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
                        <tr data-bs-toggle="modal" data-bs-target="#referenceModal" data-ref="[Company name]"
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
    class TextEditor {
        constructor() {
            this.headerEditor = document.getElementById('headerEditor');
            this.footerEditor = document.getElementById('footerEditor');
            this.form = document.getElementById('editorForm');
            // Color picker elements
            this.headerColorBtn = document.getElementById('headerColorBtn');
            this.footerColorBtn = document.getElementById('footerColorBtn');
            this.headerPalette = document.getElementById('headerColorPalette');
            this.footerPalette = document.getElementById('footerColorPalette');

            // Color collections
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
            this.setupToolbarEvents();
            this.setupContentEvents();
            this.setupFormEvents();
            this.setupColorPickers();
            this.initializeColorPalettes();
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
            const editorElement = editor === 'header' ? this.headerEditor : this.footerEditor;
            const savedRange = this[`${editor}Selection`];

            if (savedRange) {
                const selection = window.getSelection();
                selection.removeAllRanges();
                selection.addRange(savedRange);
                editorElement.focus();
            }
        }





        setupToolbarEvents() {
            document.querySelectorAll('.toolbar-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const command = btn.dataset.command;
                    const editor = btn.dataset.editor;
                    this.executeCommand(command, editor);
                    this.updateButtonState(btn);
                });
            });

            document.querySelectorAll('.font-size-select').forEach(select => {
                select.addEventListener('change', (e) => {
                    const editor = select.dataset.editor;
                    this.focusEditor(editor);
                    document.execCommand('fontSize', false, e.target.value);
                });
            });
        }

        setupContentEvents() {
            [this.headerEditor, this.footerEditor].forEach(editor => {
                editor.addEventListener('keyup', () => this.updateToolbarState());
                editor.addEventListener('mouseup', () => this.updateToolbarState());
            });
        }

        setupFormEvents() {
            // Handle form submission
            this.form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.prepareFormData();
                // this.showMessage('Form data prepared successfully!', 'success');
                // window.location.reload();
            });

            document.getElementById('cancelBtn').addEventListener('click', () => {
                this.clearContent();
            });
        }

        prepareFormData() {
            const headerContent = this.headerEditor.innerHTML;
            const footerContent = this.footerEditor.innerHTML;

            // Assuming you're submitting to hidden input fields or sending via AJAX
            const headerInput = document.getElementById('headerInput');
            const footerInput = document.getElementById('footerInput');

            if (headerInput && footerInput) {
                headerInput.value = headerContent;
                footerInput.value = footerContent;
            }

            console.log("Header:", headerContent);
            console.log("Footer:", footerContent);
        }


        setupColorPickers() {

            this.headerColorBtn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                this.saveSelection('header');
            });

            this.headerColorBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleColorPalette('header');
            });

            // Footer color picker
            this.footerColorBtn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                this.saveSelection('footer');
            });

            this.footerColorBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleColorPalette('footer');
            });


            // // Header color picker
            // this.headerColorBtn.addEventListener('click', (e) => {
            //     e.preventDefault();
            //     this.toggleColorPalette('header');
            // });

            // // Footer color picker
            // this.footerColorBtn.addEventListener('click', (e) => {
            //     e.preventDefault();
            //     this.toggleColorPalette('footer');
            // });

            // Close palettes when clicking outside
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.color-picker-container')) {
                    this.hideAllPalettes();
                }
            });

            // Custom color inputs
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

        createColorGrid(editor, type, colors) {
            const gridId = `${editor}${type}Colors`;
            const grid = document.getElementById(gridId);

            colors.forEach(color => {
                const swatch = document.createElement('div');
                swatch.className = 'color-swatch';

                if (typeof color === 'object') {
                    swatch.style.backgroundColor = color.value === 'transparent' ? '' : color.value;
                    swatch.dataset.color = color.value;
                    swatch.title = color.name;
                    if (color.class) {
                        swatch.classList.add(color.class);
                    }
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
            document.querySelectorAll('.color-palette').forEach(palette => {
                palette.classList.remove('show');
            });
        }
        applyColor(editor, color) {
            this.restoreSelection(editor);

            const editorElement = editor === 'header' ? this.headerEditor : this.footerEditor;
            const selection = window.getSelection();

            // If no text is selected, apply to the entire editor
            if (selection.toString().length === 0) {
                const range = document.createRange();
                range.selectNodeContents(editorElement);
                selection.removeAllRanges();
                selection.addRange(range);
            }

            if (color === 'transparent') {
                document.execCommand('removeFormat', false, null);
                document.execCommand('foreColor', false, 'inherit');
            } else {
                document.execCommand('foreColor', false, color);
            }

            this.updateColorButton(editor, color);
            this.updateColorPreview(editor, color);
            this.hideAllPalettes();
            editorElement.focus();
        }

        updateColorButton(editor, color) {
            const btn = document.getElementById(`${editor}ColorBtn`);
            if (color === 'transparent') {
                btn.style.background = 'linear-gradient(45deg, #ccc 25%, white 25%, white 75%, #ccc 75%, #ccc), linear-gradient(45deg, #ccc 25%, white 25%, white 75%, #ccc 75%, #ccc)';
                btn.style.backgroundSize = '8px 8px';
                btn.style.backgroundPosition = '0 0, 4px 4px';
            } else {
                btn.style.background = color;
                btn.style.backgroundSize = 'auto';
                btn.style.backgroundPosition = 'auto';
            }
        }

        updateColorPreview(editor, color) {
            const preview = document.getElementById(`${editor}ColorPreview`);
            const value = document.getElementById(`${editor}ColorValue`);

            if (color === 'transparent') {
                preview.style.background = 'linear-gradient(45deg, #ccc 25%, white 25%, white 75%, #ccc 75%, #ccc), linear-gradient(45deg, #ccc 25%, white 25%, white 75%, #ccc 75%, #ccc)';
                preview.style.backgroundSize = '4px 4px';
                preview.style.backgroundPosition = '0 0, 2px 2px';
                value.textContent = 'transparent';
            } else {
                preview.style.background = color;
                preview.style.backgroundSize = 'auto';
                preview.style.backgroundPosition = 'auto';
                value.textContent = color;
            }

            // Update custom color input
            if (color !== 'transparent') {
                document.getElementById(`${editor}CustomColor`).value = color;
            }
        }

        selectSwatch(swatch, editor) {
            // Remove selection from all swatches in this editor
            const palette = document.getElementById(`${editor}ColorPalette`);
            palette.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('selected'));

            // Add selection to clicked swatch
            swatch.classList.add('selected');
        }

        executeCommand(command, editor) {
            this.focusEditor(editor);
            document.execCommand(command, false, null);
        }


        focusEditor(editorType) {
            const editor = editorType === 'header' ? this.headerEditor : this.footerEditor;
            editor.focus();
        }

        updateButtonState(button) {
            const command = button.dataset.command;
            const isActive = document.queryCommandState(command);
            button.classList.toggle('active', isActive);
        }

        updateToolbarState() {
            document.querySelectorAll('.toolbar-btn').forEach(btn => {
                const command = btn.dataset.command;
                const isActive = document.queryCommandState(command);
                btn.classList.toggle('active', isActive);
            });
        }

        getEditorContents() {
            return {
                header: this.headerEditor.innerHTML,
                footer: this.footerEditor.innerHTML
            };
        }

        clearContent() {
            if (confirm('Are you sure you want to clear all content?')) {
                this.headerEditor.innerHTML = '';
                this.footerEditor.innerHTML = '';
                alert('Content cleared!');
            }
        }

        showMessage(message, type) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;

            document.querySelector('.container').insertBefore(alertDiv, document.querySelector('.container').firstChild);

            // Auto-dismiss after 3 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 3000);
        }

    }

    document.addEventListener('DOMContentLoaded', () => {

        editorInstance = new TextEditor();
        editorInstance.setEditorContents(headerContent, footerContent);

        document.getElementById('cancelBtn').addEventListener('click', () => {
            editorInstance.clearContent();
        });
    });
</script>

<script>
    const expenseIncome = @json($quotationsGetOne['id'] ?? null);

    const editorInstance = {
        getHeader: () => document.getElementById('headerEditor').innerHTML,
        getFooter: () => document.getElementById('footerEditor').innerHTML,
        setContent: (header, footer) => {
            document.getElementById('headerEditor').innerHTML = header || '';
            document.getElementById('footerEditor').innerHTML = footer || '';
        }
    };

    // Load existing content


    document.addEventListener('DOMContentLoaded', () => {
        const header = {!!json_encode($quotationsGetOne['header_text'] ?? '') !!};
        const footer = {!!json_encode($quotationsGetOne['footer_text'] ?? '') !!};

        // Ensure `editorInstance` is defined and has setContent method
        editorInstance.setContent(header, footer);
    });


   function initializePreview(imgEl, linkEl, defaultSrc, inputId) {
    if (!imgEl || !linkEl) return;

    // Reset image element
    imgEl.src = '';
    imgEl.style.display = 'none';
    imgEl.removeAttribute('hidden');

    // Reset link element  
    linkEl.href = '#';
    linkEl.classList.add('d-none');
    linkEl.innerHTML = '';

    // Reset file input
    const input = document.getElementById(inputId);
    if (input) {
        input.value = ''; // Clear the file input
    }
}



    document.getElementById('editorForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    if (!validateFileInputs()) return;

    const form = e.target;
    const formData = new FormData(form);

    // Add editor content to formData
    formData.append('header_text', editorInstance.getHeader());
    formData.append('footer_text', editorInstance.getFooter());

    // Handle Image/File inputs properly
    const preProHidden = document.getElementById('pre_pro_image_hidden').value;
    const postProHidden = document.getElementById('post_pro_images_hidden').value;

    if (preProHidden) {
        formData.set('pre_pro_image', preProHidden);
    }
    const preFileInput = document.getElementById('pre_pro_image_file');
    if (preFileInput && preFileInput.files.length > 0) {
        formData.set('pre_pro_image', preFileInput.files[0]);
    }

    if (postProHidden) {
        formData.set('post_pro_images', postProHidden);
    }
    const postFileInput = document.getElementById('post_pro_images_file');
    if (postFileInput && postFileInput.files.length > 0) {
        formData.set('post_pro_images', postFileInput.files[0]);
    }

    const isEdit = typeof expenseIncome !== 'undefined' && expenseIncome !== null;
    const jwtToken = await fetchJwtToken();
    if (!jwtToken) return;

    if (isEdit) {
        formData.append('_method', 'PUT');
    }

    const url = isEdit ?
        `${API_BASE_URL}/quotationFormatUpdate/${expenseIncome}` :
        `${API_BASE_URL}/quotationFormat`;

    // SweetAlert confirmation
    const confirm = await Swal.fire({
        title: isEdit ? 'Update Format?' : 'Save Format?',
        text: "Are you sure you want to proceed?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, confirm it!'
    });

    if (!confirm.isConfirmed) return;

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + jwtToken,
                'Accept': 'application/json',
                'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
            },
            body: formData
        });

        const result = await response.json();

        if (response.ok) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                html: `Quotation format has been ${isEdit ? 'updated' : 'created'} successfully`,
                showConfirmButton: false,
                timer: 1500
            });
            form.reset();
            
            // FIXED: Reset previews correctly for each section
            resetPreProPreview();
            resetPostProPreview();
            
            window.location.href = '/api/service-master/quotationFormat/';
        } else if (response.status === 422) {
            let errorHtml = '';
            for (let field in result.errors) {
                result.errors[field].forEach(msg => {
                    errorHtml += `${msg}\n`;
                });
            }
            Swal.fire({
                icon: 'warning',
                title: 'Validation Error',
                text: errorHtml.trim()
            });
        } else if (response.status === 401) {
            const errorMsg = result.error || result.message || '';
            if (errorMsg.toLowerCase().includes("token has expired")) {
                alert("Token expired. Redirecting to login...");
                await fetch('/clear-session', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    }
                });
                window.location.href = "{{ route('api.login') }}";
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Unauthorized',
                    text: errorMsg || 'Please log in.'
                });
            }
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: result.message || 'An unexpected error occurred.'
            });
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'Something went wrong.'
        });
    }
});

    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
                                                                                        ${message}
                                                                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                                                                    `;
        document.querySelector('.container').insertBefore(alertDiv, document.querySelector('.container').firstChild);

        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 3000);
    }

    $(document).on('click', '.view-option', function(e) {
        e.preventDefault();
        let customerId = $(this).data('id');
        window.location.href = '/api/service-master/quotationFormat/' + customerId;
    });

    function resetPreProPreview() {
    const imgEl = document.getElementById('previewPrePro');
    const linkEl = document.getElementById('PreProPreviewLink');
    const input = document.getElementById('pre_pro_image_file');
    
    if (imgEl) {
        imgEl.src = '';
        imgEl.style.display = 'none';
    }
    
    if (linkEl) {
        linkEl.href = '#';
        linkEl.classList.add('d-none');
        linkEl.innerHTML = '';
    }
    
    if (input) {
        input.value = '';
    }
    const hidden = document.getElementById('pre_pro_image_hidden');
    if (hidden) hidden.value = '';
}

function resetPostProPreview() {
    const imgEl = document.getElementById('previewPostPro');
    const linkEl = document.getElementById('PostProPreviewLink');
    const input = document.getElementById('post_pro_images_file');
    
    if (imgEl) {
        imgEl.src = '';
        imgEl.style.display = 'none';
    }
    
    if (linkEl) {
        linkEl.href = '#';
        linkEl.classList.add('d-none');
        linkEl.innerHTML = '';
    }
    
    if (input) {
        input.value = '';
    }
    const hidden = document.getElementById('post_pro_images_hidden');
    if (hidden) hidden.value = '';
}

// Also fix the validation function to be more specific:
function validateFileInputs() {
    const preInput = document.getElementById('pre_pro_image_file');
    const postInput = document.getElementById('post_pro_images_file');

    // Check if both inputs have files and if they're the same
    if (preInput.files.length > 0 && postInput.files.length > 0) {
        const preFile = preInput.files[0];
        const postFile = postInput.files[0];
        
        // Compare file names and sizes to detect duplicates
        if (preFile.name === postFile.name && preFile.size === postFile.size) {
            Swal.fire({
                icon: 'warning',
                title: 'Duplicate Files',
                text: 'The Pre and Post Quotation Image/Files cannot be the same file.'
            });
            return false;
        }
    }
    return true;
}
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


<script>
document.addEventListener('DOMContentLoaded', () => {
    // Define baseUrl from Blade template
    window.$baseUrl = "{{ $baseUrl }}";
    
    // Initialize both file upload sections with proper separation
    enablePreProDragDrop();
    enablePostProDragDrop();

    initFontFamilyDropdown('header');
    initFontFamilyDropdown('footer');
    
    // Initialize previews for existing content
    initializePreProPreview();
    initializePostProPreview();
});

function initFontFamilyDropdown(editorType) {
    const dropdown = document.getElementById(`fontFamilySelect${editorType.charAt(0).toUpperCase() + editorType.slice(1)}`);
    if (!dropdown) return;

    dropdown.addEventListener('change', function() {
        const editor = document.getElementById(`${editorType}Editor`);
        if (editor) {
            document.execCommand('fontName', false, this.value);
            editor.focus();
        }
    });
}

// Pre Quotation section functions
function showPreProPreview(file) {
    const imgEl = document.getElementById('previewPrePro');
    const linkEl = document.getElementById('PreProPreviewLink');
    
    if (!file || !imgEl || !linkEl) return;

    const ext = file.name.split('.').pop().toLowerCase();
    const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
    const isPdf = ext === 'pdf';
    const blobUrl = URL.createObjectURL(file);

    // Reset elements
    imgEl.src = '';
    imgEl.style.display = 'none';
    linkEl.href = '#';
    linkEl.classList.add('d-none');
    linkEl.innerHTML = '';

    if (isImage) {
        imgEl.src = blobUrl;
        imgEl.style.display = 'block';
        linkEl.href = blobUrl;
        linkEl.innerHTML = `<i class="fa fa-external-link-alt me-1"></i> View Full Image`;
        linkEl.classList.remove('d-none');
    } else if (isPdf) {
        imgEl.style.display = 'none';
        linkEl.href = blobUrl;
        linkEl.innerHTML = `<i class="fa fa-file-pdf text-primary me-1"></i> View PDF`;
        linkEl.classList.remove('d-none');
    } else {
        imgEl.style.display = 'none';
        linkEl.href = blobUrl;
        linkEl.innerHTML = `<i class="fa fa-file-alt text-primary me-1"></i> View Document`;
        linkEl.classList.remove('d-none');
    }
}

function initializePreProPreview() {
    const imgEl = document.getElementById('previewPrePro');
    const linkEl = document.getElementById('PreProPreviewLink');
    
    if (!imgEl || !linkEl) return;

    // Reset elements
    imgEl.src = '';
    imgEl.style.display = 'none';
    linkEl.href = '#';
    linkEl.classList.add('d-none');
    linkEl.innerHTML = '';

    const initialSrc = imgEl.getAttribute('data-initial-src') || '#';
    const decodedSrc = decodeURIComponent(initialSrc);
    
    if (decodedSrc && decodedSrc !== '#' && decodedSrc.trim() !== '') {
        const baseUrl = window.$baseUrl || window.location.origin;
        const isValidStorageUrl = decodedSrc.startsWith(baseUrl + '/storage/');
        
        if (isValidStorageUrl) {
            const fileName = decodedSrc.split('/').pop();
            const ext = fileName.split('.').pop().toLowerCase();
            const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
            const isPdf = ext === 'pdf';

            if (isImage) {
                imgEl.src = decodedSrc;
                imgEl.style.display = 'block';
                imgEl.removeAttribute('hidden');
                linkEl.href = decodedSrc;
                linkEl.innerHTML = `<i class="fa fa-external-link-alt me-1"></i> View Full Image`;
                linkEl.classList.remove('d-none');
            } else if (isPdf) {
                imgEl.style.display = 'none';
                linkEl.href = decodedSrc;
                linkEl.innerHTML = `<i class="fa fa-file-pdf text-primary me-1"></i> View PDF`;
                linkEl.classList.remove('d-none');
            } else {
                imgEl.style.display = 'none';
                linkEl.href = decodedSrc;
                linkEl.innerHTML = `<i class="fa fa-file-alt text-primary me-1"></i> View Document`;
                linkEl.classList.remove('d-none');
            }
        }
    }
}

// Post Quotation section functions
function showPostProPreview(file) {
    const imgEl = document.getElementById('previewPostPro');
    const linkEl = document.getElementById('PostProPreviewLink');
    
    if (!file || !imgEl || !linkEl) return;

    const ext = file.name.split('.').pop().toLowerCase();
    const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
    const isPdf = ext === 'pdf';
    const blobUrl = URL.createObjectURL(file);

    // Reset elements
    imgEl.src = '';
    imgEl.style.display = 'none';
    linkEl.href = '#';
    linkEl.classList.add('d-none');
    linkEl.innerHTML = '';

    if (isImage) {
        imgEl.src = blobUrl;
        imgEl.style.display = 'block';
        linkEl.href = blobUrl;
        linkEl.innerHTML = `<i class="fa fa-external-link-alt me-1"></i> View Full Image`;
        linkEl.classList.remove('d-none');
    } else if (isPdf) {
        imgEl.style.display = 'none';
        linkEl.href = blobUrl;
        linkEl.innerHTML = `<i class="fa fa-file-pdf text-primary me-1"></i> View PDF`;
        linkEl.classList.remove('d-none');
    } else {
        imgEl.style.display = 'none';
        linkEl.href = blobUrl;
        linkEl.innerHTML = `<i class="fa fa-file-alt text-primary me-1"></i> View Document`;
        linkEl.classList.remove('d-none');
    }
}

function initializePostProPreview() {
    const imgEl = document.getElementById('previewPostPro');
    const linkEl = document.getElementById('PostProPreviewLink');
    
    if (!imgEl || !linkEl) return;

    // Reset elements
    imgEl.src = '';
    imgEl.style.display = 'none';
    linkEl.href = '#';
    linkEl.classList.add('d-none');
    linkEl.innerHTML = '';

    const initialSrc = imgEl.getAttribute('data-initial-src') || '#';
    const decodedSrc = decodeURIComponent(initialSrc);
    
    if (decodedSrc && decodedSrc !== '#' && decodedSrc.trim() !== '') {
        const baseUrl = window.$baseUrl || window.location.origin;
        const isValidStorageUrl = decodedSrc.startsWith(baseUrl + '/storage/');
        
        if (isValidStorageUrl) {
            const fileName = decodedSrc.split('/').pop();
            const ext = fileName.split('.').pop().toLowerCase();
            const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
            const isPdf = ext === 'pdf';

            if (isImage) {
                imgEl.src = decodedSrc;
                imgEl.style.display = 'block';
                imgEl.removeAttribute('hidden');
                linkEl.href = decodedSrc;
                linkEl.innerHTML = `<i class="fa fa-external-link-alt me-1"></i> View Full Image`;
                linkEl.classList.remove('d-none');
            } else if (isPdf) {
                imgEl.style.display = 'none';
                linkEl.href = decodedSrc;
                linkEl.innerHTML = `<i class="fa fa-file-pdf text-primary me-1"></i> View PDF`;
                linkEl.classList.remove('d-none');
            } else {
                imgEl.style.display = 'none';
                linkEl.href = decodedSrc;
                linkEl.innerHTML = `<i class="fa fa-file-alt text-primary me-1"></i> View Document`;
                linkEl.classList.remove('d-none');
            }
        }
    }
}

function enablePreProDragDrop() {
    const dropZone = document.getElementById('dropZonePreProImage');
    const input = document.getElementById('pre_pro_image_file');
    
    if (!dropZone || !input) return;

    dropZone.addEventListener('click', () => input.click());

    input.addEventListener('change', () => {
        if (input.files.length > 0) {
            showPreProPreview(input.files[0]);
        }
    });

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            input.files = e.dataTransfer.files;
            showPreProPreview(input.files[0]);
        }
    });
}

function enablePostProDragDrop() {
    const dropZone = document.getElementById('dropZonePostProImage');
    const input = document.getElementById('post_pro_images_file');
    
    if (!dropZone || !input) return;

    dropZone.addEventListener('click', () => input.click());

    input.addEventListener('change', () => {
        if (input.files.length > 0) {
            showPostProPreview(input.files[0]);
        }
    });

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            input.files = e.dataTransfer.files;
            showPostProPreview(input.files[0]);
        }
    });
}
</script>




<!-- Footer Start -->
@endsection
<!-- Footer End -->