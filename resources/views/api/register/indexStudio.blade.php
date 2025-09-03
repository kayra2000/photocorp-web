@extends('api.layout.app')
@section('content')

<div class="page-header">
    <div class="page-block">
        <div class="row d-flex align-items-center">
            <div class="col-md-12 col-lg-12  col-sm-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    
                    <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
            @include('api.layout.alerts')

        </div>
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Add Studio Entry</h5>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card">
                <div class="card-body">
                    <form id="companyMasterForm" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 col-lg-12  col-sm-12">
                                <div class="container-design">
                                    <div class="row">
                                        <!-- companyName -->
                                        <div class="col-md-4">
                                            <div class="mb-3 row align-items-center">
                                                <label for="companyName"
                                                    class="col-sm-6 col-form-label fontweight">Studio Name*</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="company_name"
                                                        class="form-control input-design" id="companyNameInput"
                                                        value="{{ $companyMaster['studio_name'] ?? '' }}"
                                                        placeholder="Company Name" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <!-- Mobile No -->
                                            <div class="mb-3 row align-items-center">
                                                <label for="companyContactInput"
                                                    class="col-sm-6 col-form-label fontweight"
                                                    id="companyContactLabel">Contact No*</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="mobile_no"
                                                        class="form-control input-design validate-numeric"
                                                        id="companyContactInput" placeholder="Mobile No." maxlength="10"
                                                        value="{{ $companyMaster['mobile'] ?? '' }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-4">
                                            <div class="mb-3 row align-items-center">
                                                <label for="companyEmailInput"
                                                    class="col-sm-6 col-form-label fontweight"
                                                    id="companyEmailLabel">Email*</label>
                                                <div class="col-sm-6">
                                                    <input type="email" name="email_id"
                                                        class="form-control input-design" id="emailIdInput"
                                                        placeholder="Email ID"
                                                        value="{{ $companyMaster['email'] ?? '' }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <!-- contact_person -->
                                            <div class="mb-3 row align-items-center">
                                                <label for="companyContactPersonInput"
                                                    class="col-sm-6 col-form-label fontweight"
                                                    id="companyContactPersonLabel">Contact Person*</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="contact_person"
                                                        class="form-control input-design" id="contactPersonInput"
                                                        value="{{ $companyMaster['contact_person'] ?? '' }}"
                                                        placeholder="Contact Person" required>
                                                </div>
                                            </div>
                                        </div>



                                        <!-- AlternateMobile no -->

                                        <div class="col-md-4">
                                            <div class="mb-3 row align-items-center">
                                                <label for="emailInput" class="col-sm-6 col-form-label fontweight"
                                                    id="emailLabel">Alternate
                                                    Mobile</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="alt_mobile_no"
                                                        class="form-control input-design validate-numeric"
                                                        id="altMobileNoInput" maxlength="10"
                                                        placeholder="Alternate Mobile"
                                                        value="{{ $companyMaster['alt_mobile_no'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- AlternateEmail -->
                                        <div class="col-md-4">
                                            <div class="mb-3 row align-items-center">
                                                <label for="name1" class="col-sm-6 col-form-label fontweight">Alternate
                                                    Email</label>
                                                <div class="col-sm-6">
                                                    <input type="email" name="alt_email"
                                                        class="form-control input-design" id="alt_email"
                                                        placeholder="Alternate Email"
                                                        value="{{ $companyMaster['alt_email'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>



                                        <div class="col-md-4">
                                            <div class="mb-3 row align-items-center">
                                                <label for="logoImage" class="col-sm-6 col-form-label fontweight">Logo*</label>
                                                <div class="col-sm-6">
                                                    <div class="drop-zone d-flex align-items-center gap-2" id="dropZoneImage">
                                                        <i class="fa fa-upload"></i>
                                                        <span>Upload</span>
                                                        <span class="file-name text-muted small">
                                                            @if(!empty($companyMaster['logo_image']))
                                                            {{ $companyMaster['logo_image'] }}
                                                            @endif
                                                        </span>
                                                        <input type="file" id="logoImage" name="logo_image" accept="image/*"
                                                            class="d-none" {{ empty($companyMaster['logo_image']) ? 'required' : '' }}>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="mb-3 row align-items-center">
                                                <label for="customerType" class="col-sm-6 col-form-label fontweight">Status*</label>
                                                <div class="col-sm-6">


                                                    <select class="form-control input-design" name="status" id="status" required>
                                                        <option value="" disabled {{ old('status', isset($companyMaster) ? $companyMaster['status'] : '') == '' ? 'selected' : '' }}>
                                                            Select Status
                                                        </option>
                                                        @php
                                                        $company_status = isset($companyMaster) ? $companyMaster['status'] : '';
                                                        @endphp

                                                        <option value="1" {{ old('status', $company_status) == '1' ? 'selected' : 'selected' }}>Active</option>
                                                        <option value="0" {{ old('status', $company_status) == '0' ? 'selected' : '' }}>Inactive</option>
                                                    </select>


                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="shipping" class="row">
                            <div class="header-bg mb-3">
                                <div class="fs-5 fw-bold">Registered address :-</div>
                            </div>
                            <div class="col-md-4">
                                <!-- Pin code -->
                                <div class="mb-3 row align-items-center">
                                    <label for="commentsInput" class="col-sm-6 col-form-label fontweight">Pincode*</label>
                                    <div class="col-sm-6">
                                        <input type="text" name="pincode" id="pincode" class="form-control input-design validate-numeric"
                                            placeholder="Pincode" value="{{ $companyMaster['pincode'] ?? '' }}" required maxlength="6">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <!-- bank address -->
                                <div class="mb-3 row align-items-center">
                                    <label for="name2" class="col-sm-6 col-form-label fontweight">State*</label>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control input-design" name="state" id="state" placeholder="State"
                                            value="{{ old('state', $customer['state'] ?? '') }}" required readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- bank address -->
                                <div class="mb-3 row align-items-center">
                                    <label for="name2" class="col-sm-6 col-form-label fontweight">City*</label>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control input-design" name="city" id="city" placeholder="City"
                                            value="{{ old('city', $customer['city'] ?? '') }}" required readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- bank address -->
                                <div class="mb-3 row align-items-center">
                                    <label for="name2" class="col-sm-6 col-form-label fontweight">Country*</label>
                                    <div class="col-sm-6">
                                        <select class="form-control input-design" name="country" id="country" required>
                                            <option value="{{ old('country', $companyMaster['country'] ?? 'India') }}" selected>
                                                {{ old('country', $companyMaster['country'] ?? 'India') }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Comments -->
                                <div class="mb-3 row align-items-center">
                                    <label for="commentsInput" class="col-sm-6 col-form-label fontweight">Address*</label>
                                    <div class="col-sm-6">
                                        <textarea class="form-control input-design" name="address" id="addressInput" placeholder="Address"
                                            rows="1" required>{{ $companyMaster['address'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <label class="custom-checkbox-label">
                            <input type="checkbox" onclick="copyShippingToBilling()" {{ $companyMaster['business_pincode'] ?? '' ? 'checked' : '' }}>
                            Same as Registered Address
                        </label>
                        @php
                        $businessAddresses = $companyMaster['get_company_business_address'] ?? [0 => []];
                        @endphp


                        <div class="row" id="billing-wrapper">
                            @foreach($businessAddresses as $key => $address)
                            <div id="billing" class="row business-address-group">
                                <div class="header-bg mt-3">
                                    <div class="fs-5 fw-bold">Business Address :-</div>
                                </div>
                                <div class=" row align-items-center my-3">
                                    <div class="col-md-3 d-flex align-items-center">
                                        <label for="gstCheckbox" class="col-form-label fontweight mb-0">Registered with GST?</label>
                                        <input type="checkbox" id="gstCheckbox" class="form-check-input mx-2" />
                                    </div>

                                    <div class="col-md-2">
                                        <label for="address_title" class="col-form-label fontweight mb-0">Address Title*</label>
                                    </div>
                                    <div class="col-md-3 ">
                                        <input type="text" name="address_title[]" id="address_title"
                                            class="address_title form-control input-design"
                                            placeholder="Address Title"
                                            value="{{ $address['address_title'] ?? '' }}" required maxlength="10" />
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <!-- Pin code -->
                                    <div class="mb-3 row align-items-center">
                                        <label for="commentsInput" class="col-sm-6 col-form-label fontweight">Pincode*</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="business_pincode[]" id="business_pincode"
                                                class="business_pincode form-control input-design validate-numeric" placeholder="Pincode"
                                                value="{{ $address['business_pincode'] ?? '' }}" required maxlength="6">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <!-- bank address -->
                                    <div class="mb-3 row align-items-center">
                                        <label for="name2" class="col-sm-6 col-form-label fontweight">State*</label>
                                        <div class="col-sm-6">

                                            <input type="text" class="business_state form-control input-design" name="business_state[]" id="business_state" placeholder="State"
                                                value="{{ $address['business_state'] ?? '' }}" readonly>


                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <!-- bank address -->
                                    <div class="mb-3 row align-items-center">
                                        <label for="name2" class="col-sm-6 col-form-label fontweight">City*</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="business_city form-control input-design" name="business_city[]" id="business_city" placeholder="City"
                                                value="{{ $address['business_city'] ?? '' }}" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- <input type="text" name="address_id[]" value="{{ $address['id'] ?? '' }}"> -->


                                <div class="col-md-4">
                                    <!-- bank address -->
                                    <div class="mb-3 row align-items-center">
                                        <label for="name2" class="col-sm-6 col-form-label fontweight">Country*</label>
                                        <div class="col-sm-6">
                                            <select class="business_country form-control input-design" name="business_country[]" id="business_country">
                                                <option value="{{ $address['business_country'] ?? 'India' }}" selected>
                                                    India
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <!-- Comments -->
                                    <div class="mb-3 row align-items-center">
                                        <label for="commentsInput" class="col-sm-6 col-form-label fontweight">Address*</label>
                                        <div class="col-sm-6">
                                            <textarea class="business_address form-control input-design" name="business_address[]" id="business_addressInput"
                                                placeholder="Address" rows="1" required>{{ $address['business_address'] ?? '' }} </textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" id="gstField" style="{{ !empty($address['gst_no']) ? '' : 'display: none;' }}">
                                    <!-- GST -->
                                    <div class="mb-3 row align-items-center">
                                        <label for="customerIdInput" class="col-sm-6 col-form-label fontweight" id="customerIdLabel">GST
                                            No</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="gst_no[]" class="form-control input-design" placeholder="GST No"
                                                value="{{ $address['gst_no'] ?? '' }}">
                                        </div>
                                    </div>
                                </div>



                                <!-- Bank name -->

                                <div class="col-md-4">
                                    <div class="mb-3 row align-items-center">
                                        <label for="commentsInput" class="col-sm-6 col-form-label fontweight">Bank Name</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="bank_name[]" class="form-control input-design" placeholder="Bank Name"
                                                value="{{ $address['bank_name'] ?? '' }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Account No -->
                                <div class="col-md-4">
                                    <div class="mb-3 row align-items-center">
                                        <label for="commentsInput" class="col-sm-6 col-form-label fontweight">Account No</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="account_no[]" class="form-control input-design validate-numeric"
                                                placeholder="Account No" value="{{ $address['account_no'] ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                                <!-- ifsc -->
                                <div class="col-md-4">
                                    <div class="mb-3 row align-items-center">
                                        <label for="commentsInput" class="col-sm-6 col-form-label fontweight">IFSC Code</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="ifsc_code[]" class="form-control input-design" placeholder="IFSC Code"
                                                value="{{ $address['ifsc_code'] ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                                <!-- bank address -->
                                <div class="col-md-4">
                                    <div class="mb-3 row align-items-center">
                                        <label for="commentsInput" class="col-sm-6 col-form-label fontweight">Bank Address</label>
                                        <div class="col-sm-6">
                                            <textarea name="bank_address[]" class="form-control input-design" rows="1" placeholder="Bank Address">{{ $address['bank_address'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>
                        <!-- Add Address Button -->
                        <!-- <div class="text-end my-3">
                            <button type="button" id="addAddressBtn" class="btn btn-sm btn-primary" title="Add Multiple Business Address"><i class="fa fa-add"></i> </button>
                        </div> -->


                        <div class="text-end my-3 d-flex justify-content-end gap-2">
                            <button type="button" id="addAddressBtn" class="btn btn-sm btn-primary" title="Add Business Address">
                                <i class="fa fa-plus"></i>
                            </button>
                            <button type="button" id="removeAddressBtn" class="btn btn-sm btn-danger" title="Remove Business Address">
                                <i class="fa fa-trash"></i> </button>
                        </div>

                        <div id="master_prefix" class="row">
                            <div class="header-bg mt-3">
                                <div class="fs-5 fw-bold">Master Id's Prefix :-</div>
                            </div>

                            <!-- First Row -->
                            <div class="row g-3 mt-0">
                                <!-- Crew Master -->
                                <div class="col-md-4">
                                    <div class="card h-100 crew-row">
                                        <div class="card-body">
                                            <h5 class="card-title card-title-weight">Crew Master</h5>
                                            <div class="row g-3 align-items-center">
                                                <div class="col-md-6">
                                                    <label for="crew_prefix" class="form-label fw-semibold">Prefix</label>
                                                    <input type="text" name="crew_prefix" id="crew_prefix"
                                                        class="form-control "
                                                        placeholder="Enter prefix"
                                                        value="">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="crew_start_value" class="form-label fw-semibold">Value</label>
                                                    <input type="text" class="form-control validate-numeric"
                                                        name="crew_start_value" id="crew_start_value"
                                                        placeholder="Enter value"
                                                        value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Customer Master -->
                                <div class="col-md-4">
                                    <div class="card h-100 crew-row">
                                        <div class="card-body">
                                            <h5 class="card-title card-title-weight">Customer Master</h5>
                                            <div class="row g-3 align-items-center">
                                                <div class="col-md-6">
                                                    <label for="customer_prefix" class="form-label fw-semibold">Prefix</label>
                                                    <input type="text" name="customer_prefix" id="customer_prefix"
                                                        class="form-control "
                                                        placeholder="Enter prefix"
                                                        value="">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="customer_start_value" class="form-label fw-semibold">Value</label>
                                                    <input type="text" class="form-control validate-numeric"
                                                        name="customer_start_value" id="customer_start_value"
                                                        placeholder="Enter value"
                                                        value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Enquiry Master -->
                                <div class="col-md-4">
                                    <div class="card h-100 crew-row">
                                        <div class="card-body">
                                            <h5 class="card-title card-title-weight">Enquiry Master</h5>
                                            <div class="row g-3 align-items-center">
                                                <div class="col-md-6">
                                                    <label for="enquiry_prefix" class="form-label fw-semibold">Prefix</label>
                                                    <input type="text" name="enquiry_prefix" id="enquiry_prefix"
                                                        class="form-control "
                                                        placeholder="Enter prefix"
                                                        value="">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="enquiry_start_value" class="form-label fw-semibold">Value</label>
                                                    <input type="text" class="form-control validate-numeric"
                                                        name="enquiry_start_value" id="enquiry_start_value"
                                                        placeholder="Enter value"
                                                        value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3 ">
                                <!-- Quotation Master -->
                                <div class="col-md-4">
                                    <div class="card h-100 crew-row">
                                        <div class="card-body">
                                            <h5 class="card-title card-title-weight">Quotation Master</h5>
                                            <div class="row g-3 align-items-center">
                                                <div class="col-md-6">
                                                    <label for="quotation_prefix" class="form-label fw-semibold">Prefix</label>
                                                    <input type="text" name="quotation_prefix" id="quotation_prefix"
                                                        class="form-control "
                                                        placeholder="Enter prefix"
                                                        value="">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="quotation_start_value" class="form-label fw-semibold">Value</label>
                                                    <input type="text" class="form-control validate-numeric"
                                                        name="quotation_start_value" id="quotation_start_value"
                                                        placeholder="Enter value"
                                                        value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Invoice Master (with GST) -->
                                <div class="col-md-4">
                                    <div class="card h-100 crew-row">
                                        <div class="card-body">
                                            <h5 class="card-title card-title-weight">Invoice Master (with GST)</h5>
                                            <div class="row g-3 align-items-center">
                                                <div class="col-md-6">
                                                    <label for="invoice_gst_prefix" class="form-label fw-semibold">Prefix</label>
                                                    <input type="text" name="invgst_prefix" id="invoice_gst_prefix"
                                                        class="form-control"
                                                        placeholder="Enter prefix"
                                                        value="">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="invoice_gst_start_value" class="form-label fw-semibold">Value</label>
                                                    <input type="text" class="form-control validate-numeric"
                                                        name="invgst_start_value" id="invoice_gst_start_value"
                                                        placeholder="Enter value"
                                                        value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Invoice Master (without GST) -->
                                <div class="col-md-4">
                                    <div class="card h-100 crew-row">
                                        <div class="card-body">
                                            <h5 class="card-title card-title-weight">Invoice Master (without GST)</h5>
                                            <div class="row g-3 align-items-center">
                                                <div class="col-md-6">
                                                    <label for="invoice_wo_gst_prefix" class="form-label fw-semibold">Prefix</label>
                                                    <input type="text" name="invwithoutgst_prefix" id="invoice_wo_gst_prefix"
                                                        class="form-control "
                                                        placeholder="Enter prefix"
                                                        value="">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="invoice_wo_gst_start_value" class="form-label fw-semibold">Value</label>
                                                    <input type="text" class="form-control validate-numeric"
                                                        name="invwithoutgst_start_value" id="invoice_wo_gst_start_value"
                                                        placeholder="Enter value"
                                                        value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Third Row (for the duplicate Quotation Master) -->
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="card h-100 crew-row">
                                        <div class="card-body">
                                            <h5 class="card-title card-title-weight">Event Booking Master</h5>
                                            <div class="row g-3 align-items-center">
                                                <div class="col-md-6">
                                                    <label for="event_prefix" class="form-label fw-semibold">Prefix</label>
                                                    <input type="text" name="tbl_event_prefix" id="event_prefix"
                                                        class="form-control "
                                                        placeholder="Enter prefix"
                                                        value="">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="event_value_start" class="form-label fw-semibold">Value</label>
                                                    <input type="text" class="form-control validate-numeric"
                                                        name="tbl_event_start_value" id="event_value_start"
                                                        placeholder="Enter value"
                                                        value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="social_medias" class="row">
                            <div class="header-bg my-3">
                                <div class="fs-5 fw-bold">Social Media's :-</div>
                            </div>
                            <div class="col-md-4">
                                <!-- Pin code -->
                                <div class="mb-3 row align-items-center">
                                    <label for="commentsInput" class="col-sm-6 col-form-label fontweight">Website</label>
                                    <div class="col-sm-6">
                                        <input type="url" name="website_link" id="website_link" class="form-control input-design "
                                            placeholder="Website Link" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <!-- bank address -->
                                <div class="mb-3 row align-items-center">
                                    <label for="name2" class="col-sm-6 col-form-label fontweight">Instagram</label>
                                    <div class="col-sm-6">
                                        <input type="url" class="form-control input-design" name="insta_link" id="instagram" placeholder="Instagram"
                                            value="">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- bank address -->
                                <div class="mb-3 row align-items-center">
                                    <label for="name2" class="col-sm-6 col-form-label fontweight">Youtube</label>
                                    <div class="col-sm-6">
                                        <input type="url" class="form-control input-design" name="youtube_link" id="youtube" placeholder="Youtube"
                                            value="">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- bank address -->
                                <div class="mb-3 row align-items-center">
                                    <label for="name2" class="col-sm-6 col-form-label fontweight">Facebook</label>
                                    <div class="col-sm-6">
                                        <input type="url" class="form-control input-design" name="facebook_link" id="facebook" placeholder="Facebook"
                                            value="">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Comments -->
                                <div class="mb-3 row align-items-center">
                                    <label for="commentsInput" class="col-sm-6 col-form-label fontweight">Linkedin</label>
                                    <div class="col-sm-6">
                                        <input type="url" class="form-control input-design" name="linkedin_link" id="linkedin" placeholder="Linkedin"
                                            value="">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-center mt-3">
                            <button type="button" class="btn btn-outline-dark btn-sm me-2"
                                style="border-radius: 10px;">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm btn-style" onclick="return confirm('Are you sure you want to submit this data?')">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<style>
    .custom-checkbox-label {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        font-size: 1.1rem;
        color: #333;
        margin-bottom: 0;
    }

    .custom-checkbox-label input[type="checkbox"] {
        width: 20px;
        height: 20px;
        accent-color: rgb(2, 75, 153);
        cursor: pointer;
    }

    .drop-zone {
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

<script>
    document.getElementById('companyMasterForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const url = `${API_BASE_URL}/companyMaster`;

        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;


        fetch(url, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                },
                body: formData
            })
            .then(async response => {
                const result = await response.json();

                if (response.ok) {
                    showAlert('success', result.message);
                    setTimeout(() => {
                        window.location.href = "{{ route('api.getCompanyMaster.show') }}";
                    }, 500);
                } else if (response.status === 422) {
                    let errorHtml = '<ul class="mb-0 ps-3 small">';
                    for (let field in result.errors) {
                        result.errors[field].forEach(msg => {
                            errorHtml += `<li>${msg}</li>`;
                        });
                    }
                    errorHtml += '</ul>';
                    showAlert('warning', `<strong class="d-block">Validation errors:</strong>${errorHtml}`);
                } else {
                    showAlert('error', result.message || 'Something went wrong.');
                }
            })
            .catch(error => {
                showAlert('error', error.message || 'Network error occurred.');
            });
    });
</script>

<!-- pincode script-->
<!-- <script>
    function fetchPincodeDetails(pincode, stateId, cityId) {
        if (pincode.length === 6 && /^[0-9]+$/.test(pincode)) {
            fetch(`https://api.postalpincode.in/pincode/${pincode}`)
                .then(response => response.json())
                .then(data => {
                    if (data[0].Status === "Success" && data[0].PostOffice.length > 0) {
                        const postOffices = data[0].PostOffice;

                        // Set State
                        const state = postOffices[0].State;
                        const stateSelect = document.getElementById(stateId);
                        stateSelect.innerHTML = `<option selected value="${state}">${state}</option>`;

                        // Set City
                        const citySelect = document.getElementById(cityId);
                        const uniqueCities = [...new Set(postOffices.map(p => p.District))];
                        citySelect.innerHTML = '<option value="" disabled>Select City</option>';
                        uniqueCities.forEach(city => {
                            citySelect.innerHTML += `<option value="${city}">${city}</option>`;
                        });
                    } else {
                        resetDropdowns(stateId, cityId);
                    }
                })
                .catch(error => {
                    console.error("API Error:", error);
                    resetDropdowns(stateId, cityId);
                });
        } else {
            resetDropdowns(stateId, cityId);
        }
    }

    function resetDropdowns(stateId, cityId) {
        document.getElementById(stateId).innerHTML = '<option value="" disabled selected>Select State</option>';
        document.getElementById(cityId).innerHTML = '<option value="" disabled selected>Select City</option>';
    }

    document.addEventListener('DOMContentLoaded', function() {
        const billingPincode = document.getElementById('bill_pincode');

        if (billingPincode.value.trim().length === 6) {
            fetchPincodeDetails(billingPincode.value.trim(), 'bill_state', 'bill_city');
        }

        billingPincode.addEventListener('blur', function() {
            fetchPincodeDetails(this.value.trim(), 'bill_state', 'bill_city');
        });
    });
</script> -->

<script>
    function fetchPincodeDetails(pincodeInput) {
        const container = pincodeInput.closest('.business-address-group');

        const stateInput = container.querySelector('.business_state');
        const cityInput = container.querySelector('.business_city');

        const pincode = pincodeInput.value.trim();

        if (pincode.length === 6 && /^[0-9]+$/.test(pincode)) {
            fetch(`https://api.postalpincode.in/pincode/${pincode}`)
                .then(response => response.json())
                .then(data => {
                    if (data[0].Status === "Success" && data[0].PostOffice.length > 0) {
                        const postOffice = data[0].PostOffice[0];

                        if (stateInput) stateInput.value = postOffice.State || '';
                        if (cityInput) cityInput.value = postOffice.District || '';
                    } else {
                        resetInputs(stateInput, cityInput);
                    }
                })
                .catch(error => {
                    console.error("API Error:", error);
                    resetInputs(stateInput, cityInput);
                });
        } else {
            resetInputs(stateInput, cityInput);
        }
    }

    function resetInputs(stateInput, cityInput) {
        if (stateInput) stateInput.value = '';
        if (cityInput) cityInput.value = '';
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('blur', function(e) {
            if (e.target && e.target.classList.contains('business_pincode')) {
                fetchPincodeDetails(e.target);
            }
        }, true);

        document.querySelectorAll('.business_pincode').forEach(pincodeInput => {
            if (pincodeInput.value.trim().length === 6) {
                fetchPincodeDetails(pincodeInput);
            }
        });
    });
</script>


<script>
    function copyShippingToBilling() {
        const checkbox = event.target;
        const billPincode = document.getElementById('business_pincode');
        const billState = document.getElementById('business_state');
        const billCity = document.getElementById('business_city');
        const billCountry = document.getElementById('business_country');
        const billAddress = document.getElementById('business_addressInput');

        if (checkbox.checked) {
            const shipPincode = document.getElementById('pincode').value;
            const shipState = document.getElementById('state').value;
            const shipCity = document.getElementById('city').value;
            const shipCountry = document.getElementById('country').value;
            const shipAddress = document.getElementById('addressInput').value;

            billPincode.value = shipPincode;
            billState.value = shipState;
            billCity.value = shipCity;
            billCountry.value = shipCountry;
            billAddress.value = shipAddress;
        } else {
            billPincode.value = '';
            billState.value = '';
            billCity.value = '';
            billCountry.value = 'India';
            billAddress.value = '';
        }
    }
</script>

<script>
    window.loginUrl = "{{ route('api.login') }}";
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->