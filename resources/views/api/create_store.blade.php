@extends('api.layout.app')
@section('title', isset($editStore) ? 'Update Store' : 'Create Store')

@section('content')
<!-- Add Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    /* Mobile-first responsive styles */
    @media (max-width: 768px) {
        .card-body {
            padding: 1rem;
        }

        .form-label {
            font-size: 1rem;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-control,
        .form-select {
            font-size: 1rem;
            padding: 0.75rem;
            height: auto;
            min-height: 48px;
        }

        .btn {
            font-size: 1rem;
            padding: 0.75rem 1.5rem;
            min-height: 48px;
        }

        .heading-color {
            font-size: 1.25rem;
            font-weight: 600;
        }

        /* Better spacing for mobile */
        .mb-3 {
            margin-bottom: 1.25rem !important;
        }

        .row {
            margin-left: -0.5rem;
            margin-right: -0.5rem;
        }

        .col-12,
        .col-md-4,
        .col-md-6,
        .col-lg-3,
        .col-lg-6 {
            padding-left: 0.5rem;
            padding-right: 0.5rem;
            margin-bottom: 0.5rem;
        }

        /* Force single column layout on mobile */
        .row.g-2.g-md-3>[class*="col-"] {
            width: 100% !important;
            flex: 0 0 100% !important;
            max-width: 100% !important;
        }

        /* Better radio button alignment */
        .form-check {
            margin-bottom: 0.75rem;
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            margin-top: 0.15rem;
        }

        .form-check-label {
            font-size: 1rem;
            margin-left: 0.5rem;
        }

        /* Input group responsive improvements */
        .input-group {
            flex-wrap: wrap;
        }

        .input-group .form-select {
            max-width: 120px;
            font-size: 1rem;
        }

        .input-group .form-control {
            flex: 1;
            min-width: 150px;
        }

        /* File upload improvements */
        .form-control[type="file"] {
            padding: 0.5rem;
        }

        /* Textarea improvements */
        textarea.form-control {
            min-height: 100px;
            font-size: 1rem;
        }

        /* Better section toggle buttons */
        #toggleAddressBtn,
        #toggleStoreBtn,
        #toggleUploadBtn,
        #toggleVideoBtn {
            min-height: 36px;
            min-width: 36px;
            font-size: 1.1rem;
            font-weight: bold;
        }

        /* Ensure proper touch targets */
        .form-check-input,
        .btn,
        .form-control,
        .form-select {
            min-height: 44px;
            /* Minimum touch target size */
        }

        .form-check {
            min-height: 44px;
            display: flex;
            align-items: center;
        }

        /* Geolocation Styles */
        #getLocationBtn {
            min-height: 48px;
            font-size: 1rem;
        }

        .input-group .btn {
            min-height: 48px;
            min-width: 48px;
        }

        .coordinates-display {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 576px) {
        .card-body {
            padding: 0.75rem;
        }

        .form-control,
        .form-select {
            font-size: 16px;
            /* Prevents zoom on iOS */
            padding: 0.875rem;
        }

        .d-flex.gap-2 {
            gap: 0.75rem !important;
        }

        .btn {
            flex: 1;
            min-width: auto;
            font-size: 1rem;
        }

        /* Better radio button layout */
        .d-flex.flex-wrap.gap-3 {
            gap: 1rem !important;
            flex-direction: column;
        }

        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        /* Section headings */
        .heading-color {
            font-size: 1.1rem;
        }

        /* Upload sections */
        .col-12.col-md-4 .mb-3 {
            margin-bottom: 1.5rem !important;
        }

        /* Submit buttons container */
        .bg-light.rounded {
            padding: 1rem !important;
        }

        .d-flex.justify-content-end.gap-2 {
            flex-direction: column;
            gap: 0.75rem !important;
        }

        .d-flex.justify-content-end.gap-2 .btn {
            width: 100%;
            margin: 0;
        }

        /* Geolocation mobile styles */
        #getLocationBtn .fa {
            margin-right: 0.5rem;
        }

        .input-group {
            flex-wrap: nowrap;
        }

        .input-group .form-control {
            min-width: auto;
        }

        .coordinates-display {
            font-size: 0.75rem;
        }
    }

    /* Additional improvements for very small screens */
    @media (max-width: 360px) {
        .card-body {
            padding: 0.5rem;
        }

        .form-label {
            font-size: 0.95rem;
        }

        .form-control,
        .form-select {
            font-size: 0.95rem;
            padding: 0.7rem;
        }

        .heading-color {
            font-size: 1.05rem;
        }
    }

    /* Fix password field container */
    .mb-3[style*="position: relative"] {
        position: relative;
    }

    .mb-3[style*="position: relative"] .form-control {
        padding-right: 45px;
    }

    /* Geolocation loading animation */
    .location-loading {
        position: relative;
    }

    .location-loading::after {
        content: '';
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #007bff;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: translateY(-50%) rotate(0deg);
        }

        100% {
            transform: translateY(-50%) rotate(360deg);
        }
    }

    #getLocationBtn:disabled {
        cursor: not-allowed;
        opacity: 0.6;
    }

    .location-status {
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .coordinates-container {
        background: #f8f9fa;
        padding: 0.75rem;
        border-radius: 0.375rem;
        margin-top: 0.5rem;
        border: 1px solid #dee2e6;
    }

    /* Select2 adjustments for multiple city */
    .select2-container--default .select2-selection--multiple {
        border-color: #dee2e6;
        min-height: 38px;
    }
    .select2-container .select2-selection--multiple .select2-selection__choice {
        background-color: #007bff;
        border: 1px solid #006fe6;
        color: #fff;
        padding: 0 5px;
        margin-top: 5px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #fff;
        margin-right: 5px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #ddd;
        background: transparent;
    }
</style>
<div class="page-wrapper">
    <div class="home-section">
        <div class="event">
            <div class="card">
                <div class="card-body p-2 p-md-3">
                 
                    <form id="metaForm"
                        action="{{ isset($editStore) ? route('update', $editStore->store_id) : route('storeData') }}"
                        method="POST" enctype="multipart/form-data" class="app-form needs-validation"
                        autocomplete="off">
                        @csrf
                        @if(isset($editStore))
                        @method('PUT')
                        @endif

                        <div class="text-start heading-color mb-2">
                            {{ isset($editStore) ? 'Edit' : 'Create' }} {{ $serviceType ?? ''}} Store
                        </div>

                        <input type="hidden" name="emp_tbl_id"
                            value="{{ isset($editStore) ? $editStore->emp_tbl_id : session('employee_id') }}" readonly>

                        <input type="hidden" name="service_id"
                            value="{{ isset($editStore) ? $editStore->service_id : $max_service_id }}" readonly>

                        {{-- Store Type Section --}}
                        <div class="row g-2 g-md-3 ">
                            {{-- Store Type Dropdown --}}
                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="storeType" >Store Type <span class="required-field">*</span></label>
                                    <select class="form-select" name="store_type" id="storeType" required>
                                        <option value="" disabled {{ old('store_type', isset($editStore) ? $editStore->store_type : '') == '' ? '' : '' }}>
                                            Select Store Type
                                        </option>
                                        @foreach ($storeTypes as $key => $type)
                                        <option value="{{ $type }}"
                                            @if (old('store_type', isset($editStore) ? $editStore->store_type : 'For All') == $type)
                                            selected
                                            @endif
                                            >
                                            {{ $type }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Radio buttons --}}
                            <div class="col-12 col-md-8">
                                <div class="mb-3">
                                    <label class="form-label d-block">Store Mode</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="store_mode" id="singleStore"
                                                value="single" {{ (isset($editStore) && $editStore->store_mode == 'single') ? 'checked' : 'checked' }}>
                                            <label class="form-check-label" for="singleStore">Single Store</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="store_mode" id="multiStore"
                                                value="multi" {{ (isset($editStore) && $editStore->store_mode == 'multi') ? 'checked' : '' }} disabled>
                                            <label class="form-check-label" for="multiStore">Multi Store</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="store_mode" id="masterStore"
                                                value="master" {{ (isset($editStore) && $editStore->store_mode == 'master') ? 'checked' : '' }} disabled>
                                            <label class="form-check-label" for="masterStore">Master Store</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Service and Location Section --}}
                        <div class="row g-2 g-md-3 ">
                            <input type="hidden"
                                class="form-control"
                                id="serviceType"
                                name="service_type"
                                value="{{ old('service_type', isset($editStore) ? $editStore->service_type : $serviceType) }}"
                                readonly>

                            {{-- Store State --}}
                            <div class="col-lg-4 col-sm-12 store-location">
                                <div class="mb-3">
                                    <label for="storeState" >Store State<span class="required-field">*</span></label>
                                    <select class="form-select" name="store_state" id="storeState">
                                        <option value="" disabled {{ old('store_state', isset($editStore) ? $editStore->store_state : '') == '' ? 'selected' : '' }}>
                                            Select Store State
                                        </option>
                                        @foreach ($states as $state)
                                        <option value="{{ $state->state_name }}" {{ old('store_state', isset($editStore) ? $editStore->store_state : '') == $state->state_name ? 'selected' : '' }}>
                                            {{ $state->state_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Store City (MULTIPLE) --}}
                            <input type="hidden" id="getCitiesUrlStore" value="{{ route('getCities') }}">
                            <div class="col-lg-4 col-sm-12 store-location">
                                <div class="mb-3">
                                    <label for="storeCity" >Store City (Multiple Selection)<span class="required-field">*</span></label>
                                    <select class="form-select select2" name="store_city[]" id="storeCity" multiple="multiple">
                                        {{-- Populated via AJAX --}}
                                    </select>
                                </div>
                            </div>

                            {{-- Store Area --}}
                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="storeArea" >Store Area</label>
                                    <input type="text"
                                        class="form-control"
                                        id="storeArea"
                                        name="store_area" placeholder="Enter Store Area"
                                        value="{{ old('store_area', isset($editStore) ? $editStore->store_area : '') }}">
                                </div>
                            </div>
                        </div>

                        {{-- Category and Validity Section --}}
                        <div class="row g-2 g-md-3 ">
                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="storeCategory" >Store Category <span class="required-field">*</span></label>
                                    <select class="form-select" name="store_category" id="storeCategory" required>
                                        <option value="" disabled {{ old('store_category', isset($editStore) ? $editStore->store_category : '') == '' ? 'selected' : '' }}>
                                            Select Store Category
                                        </option>
                                        @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ (isset($editStore) && $editStore->store_category == $category->id) ? 'selected' : '' }}>
                                            {{ $category->category_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Subcategory -->
                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="storeSubCategory" >
                                        Store Subcategory <span class="required-field">*</span>
                                    </label>
                                    <select class="form-select" name="store_subcategory" id="storeSubCategory" required>
                                        <option value="" disabled>Select Store Subcategory</option>

                                        @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}"
                                            {{ old('store_subcategory', $editStore->store_subcategory ?? '') == $subcategory->id ? 'selected' : '' }}>
                                            {{ $subcategory->subcategory_name }}
                                        </option>
                                        @endforeach

                                        <option value="other"
                                            {{ old('store_subcategory', $editStore->store_subcategory ?? '') == 'other' ? 'selected' : 
               (old('store_subcategory', $editStore->store_subcategory ?? null) === null ? 'selected' : '') }}>
                                            Other
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="validityDate" >Validity Date<span class="required-field">*</span></label>
                                    <input type="date" class="form-control" name="validityDate" id="validityDate" required
                                        value="{{ old('validityDate', isset($editStore) ? $editStore->validityDate : date('Y-m-d', strtotime('+1 year'))) }}"
                                        placeholder="Validity Date">
                                </div>
                            </div>
                        </div>

                        {{-- Contact Information --}}
                        <div class="row g-2 g-md-3 ">
                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="storeName" >Store Name <span class="required-field">*</span></label>
                                    <input type="text" class="form-control" name="store_name" id="storeName" required
                                        value="{{ old('store_name', isset($editStore) ? $editStore->store_name : '') }}"
                                        placeholder="Store Name">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="contactNo1" >Contact Number 1 </label>
                                    <input type="tel" class="form-control validate-numeric mobile-validate" name="contact_no1"
                                        id="contactNo1" minlength="10" maxlength="10"
                                        value="{{ old('contact_no1', isset($editStore) ? $editStore->contact_no1 : '') }}"
                                        placeholder="Contact Number 1">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="contactNo2" >Contact Number 2</label>
                                    <input type="tel" class="form-control validate-numeric mobile-validate" name="contact_no2"
                                        id="contactNo2" minlength="10" maxlength="10"
                                        value="{{ old('contact_no2', isset($editStore) ? $editStore->contact_no2 : '') }}"
                                        placeholder="Contact Number 2 (optional)">
                                </div>
                            </div>
                        </div>

                        {{-- Email and Password --}}
                        <div class="row g-2 g-md-3 ">
                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="email" >Email</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                        value="{{ old('email', isset($editStore) ? $editStore->email : '') }}"
                                        placeholder="Email">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3" style="position: relative; width: 100%;">
                                    <label for="password" >Password <span class="required-field">*</span></label>
                                    <input type="{{ isset($editStore) ? 'text' : 'password' }}" class="form-control"
                                        name="password"
                                        value="{{ old('email', isset($editStore) ? $editStore->plan_password : '123456') }}"
                                        id="password" {{ isset($editStore) ? '' : 'required' }}
                                        placeholder="{{ isset($editStore) ? $editStore->plan_password : 'Leave blank to keep current password' }}">
                                    <span>
                                        <i class="fa fa-eye toggle-password" id="togglePassword"></i>
                                    </span>
                                    <small id="passwordMessage" class="form-text"></small>
                                </div>
                            </div>
                        </div>

                        {{-- Owner and Referral --}}
                        <div class="row g-2 g-md-3 ">
                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="storeOwnerName" >Store Owner Name <span class="required-field">*</span></label>
                                    <input type="text" class="form-control" name="store_owner_name" id="storeOwnerName"
                                        required
                                        value="{{ old('store_owner_name', isset($editStore) ? $editStore->store_owner_name : '') }}"
                                        placeholder="Store Owner Name">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="username" >PromoCode / Referral ID</label>
                                    <input type="text" class="form-control" name="username" id="username"
                                        value="{{ old('username', isset($editStore) ? $editStore->username : '') }}"
                                        placeholder="PromoCode / Referral ID">
                                    <small id="emp_referralMessage" class="form-text"></small>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="Referral" >Referred By (PromoCode)<span class="required-field">*</span></label>
                                    <input type="text" class="form-control" name="referral_by" id="referredBy"
                                        value="{{ old('referral_by', isset($editStore) ? $editStore->referral_by : session('referral_code'))}}"
                                        placeholder="Referred By" {{ isset($editStore) ? 'readonly' : '' }} required>
                                </div>
                                <small id="referredMessage"></small>
                            </div>
                        </div>

                        {{-- Pricing and Coins --}}
                        <div class="row g-2 g-md-3 ">
                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="storeSellingUpto" >Store Saving Up To<span class="required-field">*</span></label>
                                    <div class="input-group">
                                        <select class="form-select" id="sellingUptoType" name="selling_upto_type">
                                            <option value="amount"
                                                {{ old('selling_upto_type', isset($editStore) ? $editStore->selling_upto_type : 'amount') == 'amount' ? 'selected' : '' }}>
                                                ₹ Amount
                                            </option>
                                            <option value="percentage"
                                                {{ old('selling_upto_type', isset($editStore) ? $editStore->selling_upto_type : 'amount') == 'percentage' ? 'selected' : '' }}>
                                                % Percentage
                                            </option>
                                        </select>
                                        <input type="tel" class="form-control validate-numeric" id="storeSellingUpto"
                                            name="store_selling_upto" placeholder="Store Saving Up To"
                                            value="{{ old('store_selling_upto', isset($editStore) ? $editStore->store_selling_upto : '') }}" required>
                                    </div>
                                    <div class="invalid-feedback" id="discount_error"></div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="coinUsedMax" >Coin Used Max</label>
                                    <input type="text" class="form-control" name="coin_used_max" id="coinUsedMax"
                                        value="{{ old('coin_used_max', isset($editStore) ? $editStore->coin_used_max : '') }}"
                                        placeholder="Coin Used Max" readonly>
                                </div>
                            </div>
                        </div>

                        {{-- Address Section --}}
                        <div class="d-flex align-items-center justify-content-between heading-color mb-2 px-2 py-1">
                            <div class="text-start">Address Details</div>
                            <button type="button" id="toggleAddressBtn" class="btn btn-sm btn-outline-primary" title="Show/Hide">
                                +
                            </button>
                        </div>

                        <div id="addressSection" class="row align-items-end g-2 g-md-3 " style="display: none;">
                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="storeAddress" >Address 1</label>
                                    <input type="text" class="form-control" name="store_address" id="storeAddress"
                                        placeholder="Store Address"
                                        value="{{ old('store_address', isset($editStore) ? $editStore->store_address : '') }}">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="storeAddress2" >Address 2</label>
                                    <input type="text" class="form-control" name="store_address2" id="storeAddress2"
                                        placeholder="Store Address 2"
                                        value="{{ old('store_address2', isset($editStore) ? $editStore->store_address2 : '') }}">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="landmark" >Landmark</label>
                                    <input type="text" class="form-control" name="landmark" id="landmark"
                                        placeholder="Landmark"
                                        value="{{ old('landmark', isset($editStore) ? $editStore->landmark : '') }}">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="storePincode" >Store Pincode</label>
                                    <input type="text" class="form-control validate-numeric" name="store_pincode" id="storePincode"
                                        minlength="6" maxlength="6"
                                        placeholder="Store Pincode"
                                        value="{{ old('store_pincode', isset($editStore) ? $editStore->store_pincode : '') }}">
                                </div>
                            </div>

                            @if(isset($editStore))
                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="status" >Status</label>
                                    <select class="form-select" name="status" id="status" required>
                                        <option value="" disabled {{ old('status', isset($editStore) ? $editStore->status : '') == '' ? 'selected' : '' }}>
                                            Select Status
                                        </option>

                                        @php
                                        $status = isset($editStore) ? $editStore->status : '';
                                        @endphp

                                        <option value="1" {{ old('status', $status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                            @endif
                        </div>

                        {{-- Store Details Section --}}
                        <div class="d-flex align-items-center justify-content-between heading-color mb-2 px-2 py-1">
                            <div class="text-start">Store Details</div>
                            <button type="button" id="toggleStoreBtn" class="btn btn-sm btn-outline-primary" title="Show/Hide">
                                +
                            </button>
                        </div>

                        <div id="storeSection" class="row align-items-end g-2 g-md-3 " style="display: none;">
                            <div class="col-lg-4 col-sm-12">
                                <h6 class="mb-2">Shop Info</h6>
                                <div class="mb-3">
                                    <textarea class="form-control shop-info-editor" name="shop_info" rows="4"
                                        placeholder="Shop Info">{{ old('shop_info', isset($editStore) ? $editStore->shop_info : '') }}</textarea>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <h6 class="mb-2">About Store</h6>
                                <div class="mb-3">
                                    <textarea class="form-control about-store-editor" name="about_store" rows="4"
                                        placeholder="About Store">{{ old('about_store', isset($editStore) ? $editStore->about_store : '') }}</textarea>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <h6 class="mb-2">Store T&C</h6>
                                <div class="mb-3">
                                    <textarea class="form-control summernote-editor" name="store_terms" rows="4"
                                        placeholder="Store T&C">{{ old('store_terms', isset($editStore) ? $editStore->store_terms : '') }}</textarea>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <h6 class="mb-2">Why Us</h6>
                                <div class="mb-3">
                                    <textarea class="form-control whyUs-editor" name="why_us" rows="4"
                                        placeholder="Why Us">{{ old('why_us', isset($editStore) ? $editStore->why_us : '') }}</textarea>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <h6 class="mb-2">FAQ</h6>
                                <div class="mb-3">
                                    <textarea class="form-control faq-editor" name="faq" rows="4"
                                        placeholder="FAQ">{{ old('FAQ', isset($editStore) ? $editStore->faq : '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Upload Section --}}
                        <div class="d-flex align-items-center justify-content-between px-2 py-1 mt-2 heading-color">
                            <div class="text-start">Upload Store Assets</div>
                            <button type="button" id="toggleUploadBtn" class="btn btn-sm btn-outline-primary" title="Show/Hide">
                                +
                            </button>
                        </div>
                        <div id="UploadSection" class="row mt-2" style="display: none;">
                            <div class="row g-2 g-md-3  mt-1">
                                {{-- Upload Logo --}}
                                <div class="col-lg-4 col-sm-12">
                                    <div class="mb-3 text-center">
                                        <label for="storeLogo" >
                                            <i class="fa fa-cloud-upload" aria-hidden="true"></i> Upload Logo
                                        </label>
                                        <input type="file" name="store_logo" id="storeLogo" class="form-control"
                                            accept=".jpg,.jpeg,.png,.gif,.bmp,.webp">
                                        @if(isset($editStore) && $editStore->store_logo)
                                        <div class="mt-2">
                                            <a href="/storage/{{ $editStore->store_logo }}" target="_blank">
                                                <img src="/storage/{{ $editStore->store_logo }}" class="img-thumbnail mt-2" style="max-width: 60px;">
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Upload Banner --}}
                                <div class="col-lg-4 col-sm-12">
                                    <div class="mb-3 text-center">
                                        <label for="storeBanner" >
                                            <i class="fa fa-cloud-upload" aria-hidden="true"></i> Upload Banner
                                        </label>
                                        <input type="file" name="store_banner[]" id="storeBanner" class="form-control"
                                            accept="image/*" multiple>
                                        @php
                                        $banners = json_decode($editStore->store_banner ?? '[]', true);
                                        @endphp
                                        @if(isset($editStore) && is_array($banners) && count($banners) > 0)
                                        <div class="mt-2">
                                            @foreach($banners as $banner)
                                            <a href="{{ asset('storage/' . $banner) }}" target="_blank" class="d-inline-block me-1 mb-1">
                                                <img src="{{ asset('storage/' . $banner) }}" class="img-thumbnail" style="max-width: 40px;">
                                            </a>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Upload Shop Menu --}}
                                <div class="col-lg-4 col-sm-12">
                                    <div class="mb-3 text-center">
                                        <label for="shopMenu" >
                                            <i class="fa fa-cloud-upload" aria-hidden="true"></i> Upload Shop Menu
                                        </label>
                                        <input type="file" name="shop_menu[]" id="shopMenu" class="form-control"
                                            accept="image/*,application/pdf" multiple>
                                        @php
                                        $menus = json_decode($editStore->shop_menu ?? '[]', true);
                                        @endphp
                                        @if(isset($editStore) && is_array($menus) && count($menus) > 0)
                                        <div class="mt-2">
                                            @foreach($menus as $menu)
                                            @php
                                            $filePath = asset('storage/' . $menu);
                                            $isPdf = Str::endsWith($menu, ['.pdf']);
                                            @endphp
                                            <a href="{{ $filePath }}" target="_blank" class="d-inline-block me-2 mb-1">
                                                @if($isPdf)
                                                <i class="fa fa-file-pdf-o text-danger" style="font-size: 30px;"></i>
                                                <small>PDF</small>
                                                @else
                                                <img src="{{ $filePath }}" class="img-thumbnail" style="max-width: 40px;">
                                                @endif
                                            </a>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Upload Shop Picture --}}
                                <div class="col-lg-4 col-sm-12">
                                    <div class="mb-3 text-center">
                                        <label for="shopPicture" >
                                            <i class="fa fa-cloud-upload" aria-hidden="true"></i> Upload Shop Picture
                                        </label>
                                        <input type="file" name="shop_picture[]" id="shopPicture" class="form-control"
                                            accept="image/*" multiple>
                                        @php
                                        $pictures = json_decode($editStore->shop_picture ?? '[]', true);
                                        @endphp
                                        @if(isset($editStore) && is_array($pictures) && count($pictures) > 0)
                                        <div class="mt-2">
                                            @foreach($pictures as $picture)
                                            <a href="{{ asset('storage/' . $picture) }}" target="_blank" class="d-inline-block me-1 mb-1">
                                                <img src="{{ asset('storage/' . $picture) }}" class="img-thumbnail" style="max-width: 40px;">
                                            </a>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Hidden fields for coordinates --}}
                        <input type="hidden" name="lat" id="latitude" value="{{ old('lat', isset($editStore) ? $editStore->lat : '') }}">
                        <input type="hidden" name="lng" id="longitude" value="{{ old('lng', isset($editStore) ? $editStore->lng : '') }}">

                        <div class="d-flex align-items-center justify-content-between px-2 py-1 mt-2 heading-color">
                            <div class="text-start">Videos</div>
                            <button type="button" id="toggleVideoBtn" class="btn btn-sm btn-outline-primary" title="Show/Hide">
                                +
                            </button>
                        </div>
                        <div id="VideoSection" class="row" style="display: none;">
                            <div class="row g-2 g-md-3 mt-2">
                                <div class="col-lg-4 col-sm-12">
                                    <div class="mb-3">
                                        <label for="description" >Description</label>
                                        <div class="mb-3">
                                            <textarea class="form-control description-editor" name="description" rows="4"
                                                placeholder="Description">{{ old('description', isset($editStore) ? $editStore->description : '') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-12">
                                    <div class="mb-3">
                                        <label for="headerTitle" >Header Title<span class="required-field">*</span></label>
                                        <input type="text" class="form-control" name="header_title" id="headerTitle" required
                                            value="{{ old('header_title', isset($editStore) ? $editStore->header_title : '') }}"
                                            placeholder="Header Title">
                                    </div>
                                </div>

                                @php
                                $videoLinks = json_decode($editStore->video_link ?? '[]', true);
                                @endphp

                                <div class="col-lg-4 col-sm-12">
                                    <label >Youtube Link (URL)</label>

                                    @if(!empty($videoLinks))
                                    @foreach($videoLinks as $link)
                                    <input type="url" class="form-control mb-2" name="video_link[]" value="{{ $link }}" placeholder="Video Link">
                                    @endforeach
                                    @endif

                                    <!-- Empty extra input for adding new link -->
                                    <input type="url" class="form-control" name="video_link[]" placeholder="Video Link">
                                </div>

                                <div class="col-lg-4 col-sm-12">
                                    <div class="mb-3 text-center">
                                        <label for="storeVideo" >
                                            <i class="fa fa-cloud-upload" aria-hidden="true"></i> Upload Video Picture
                                        </label>
                                        <input type="file" name="video_img[]" id="storeVideo" class="form-control"
                                            accept="image/*" multiple>
                                        @php
                                        $videoImgs = json_decode($editStore->video_img ?? '[]', true);
                                        @endphp
                                        @if(isset($editStore) && is_array($videoImgs) && count($videoImgs) > 0)
                                        <div class="mt-2">
                                            @foreach($videoImgs as $videoImg)
                                            <a href="{{ asset('storage/' . $videoImg) }}" target="_blank" class="d-inline-block me-1 mb-1">
                                                <img src="{{ asset('storage/' . $videoImg) }}" class="img-thumbnail" style="max-width: 40px;">
                                            </a>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Submit Buttons --}}
                        <div class="d-flex justify-content-end gap-2 p-2 p-md-3 bg-light rounded mt-3">
                            <button type="submit" class="btn btn-primary" id="saveBtn">
                                {{ isset($editStore) ? 'Update' : 'Create' }} Store
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Select2 and jQuery Scripts -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize Select2 for multiple city selection
        $('#storeCity').select2({
            placeholder: "Select Store Cities",
            allowClear: true,
            width: '100%'
        });

        // Current state and city data from server
        var stateName = "{{ isset($editStore) ? $editStore->store_state : '' }}";
        // city data could be comma separated or array
        var cityName = {!! isset($editStore) ? json_encode(is_array($editStore->store_city) ? $editStore->store_city : explode(',', $editStore->store_city)) : '[]' !!};

        // Load cities on page load if state is present
        if (stateName !== '') {
            loadCities(stateName, cityName);
        }

        // Handle State Change
        $('#storeState').on('change', function() {
            var selectedState = $(this).val();
            if (selectedState) {
                loadCities(selectedState, []);
            } else {
                $("#storeCity").empty().trigger('change');
            }
        });

        function loadCities(state, selectedCities) {
            var getCitiesUrl = "{{ route('getCities') }}";

            $.ajax({
                url: getCitiesUrl,
                type: "POST",
                data: {
                    state_name: state,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $("#storeCity").empty();
                    // No need for "Select City" placeholder as option in multiple select if using Select2 placeholder
                    $.each(response, function(key, city) {
                        var isSelected = (selectedCities && selectedCities.includes(city.city_name)) ? 'selected' : '';
                        $("#storeCity").append('<option value="' + city.city_name + '" ' + isSelected + '>' + city.city_name + '</option>');
                    });
                    $("#storeCity").trigger('change');
                },
                error: function() {
                    console.error("Failed to load cities.");
                }
            });
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        const serviceTypeInput = document.getElementById("serviceType");
        if (serviceTypeInput) {
            const serviceType = serviceTypeInput.value;
            const locationFields = document.querySelectorAll(".store-location");

            if (serviceType === "Global") {
                locationFields.forEach(el => el.style.display = "none");
            } else {
                locationFields.forEach(el => el.style.display = "block");
            }
        }
    });

    // Helper for toggle buttons
    function setupToggle(btnId, sectionId) {
        const btn = document.getElementById(btnId);
        const section = document.getElementById(sectionId);
        if (btn && section) {
            btn.addEventListener('click', function() {
                if (section.style.display === 'none') {
                    section.style.display = 'flex';
                    this.textContent = '-';
                } else {
                    section.style.display = 'none';
                    this.textContent = '+';
                }
            });
        }
    }

    setupToggle('toggleAddressBtn', 'addressSection');
    setupToggle('toggleStoreBtn', 'storeSection');
    setupToggle('toggleUploadBtn', 'UploadSection');
    setupToggle('toggleVideoBtn', 'VideoSection');

    // Preview for Uploads
    function setupPreview(inputId, isMultiple = false) {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('change', function(event) {
                // Remove previous previews added by this script
                const existingPreview = input.parentElement.querySelector('.js-preview-container');
                if (existingPreview) existingPreview.remove();

                const previewContainer = document.createElement('div');
                previewContainer.className = 'mt-2 js-preview-container';
                
                for (let file of event.target.files) {
                    const fileType = file.type;
                    const wrapper = document.createElement('div');
                    wrapper.className = 'd-inline-block me-1 mb-1';

                    if (fileType === 'application/pdf') {
                        wrapper.innerHTML = '<i class="fa fa-file-pdf-o text-danger" style="font-size: 30px;"></i><br><small>PDF</small>';
                    } else if (fileType.startsWith('image/')) {
                        const img = document.createElement('img');
                        img.src = URL.createObjectURL(file);
                        img.className = 'img-thumbnail';
                        img.style.maxWidth = '60px';
                        wrapper.appendChild(img);
                    }
                    previewContainer.appendChild(wrapper);
                }
                input.insertAdjacentElement('afterend', previewContainer);
            });
        }
    }

    setupPreview('storeLogo');
    setupPreview('storeBanner', true);
    setupPreview('shopMenu', true);
    setupPreview('shopPicture', true);
    setupPreview('storeVideo', true);

</script>
@endsection
