@extends('api.layout.app')
@section('content')
<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb my-2">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Lab Booking</li>
                    <li class="breadcrumb-item" aria-current="page">Create</li>
                </ul>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Lab Booking</h5>
            </div>
        </div>
        @include('api.layout.alerts')
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <div class="card-body">
                    <form id="editorBookingForm" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <input type="hidden" name="company_id" id="" value="{{$company_id}}">
                            <div class="col-12">
                                <div class="container-design">
                                    @if(($showCustomerSection && $isEditMode) || $isAddMode)
                                    <div class="row g-3 mb-3">
                                        <!-- Customer ID -->
                                        <label for="customer_id" class="col-md-2 col-form-label fontweight">Customer ID</label>
                                        <div class="col-md-2 ">
                                            <input type="text" class="form-control input-design" name="customer_display_id" id="customer_display_id" placeholder="Customer ID">
                                            <!-- Hidden field for actual customer ID -->
                                            <input type="hidden" name="customer_id" id="customer_id" value="{{ $orderName['customer_id'] ?? '' }}">
                                        </div>
                                        <small id="customerOrderNotFoundMsg" class="text-danger" style="display: none;">
                                            Customer not found.
                                        </small>
                                        <!-- Customer Name -->
                                        <label for="customer_name" class="col-md-2 col-form-label fontweight">Customer Name*</label>
                                        <div class="col-md-2 ">
                                            <input type="text" name="customer_name" class="form-control input-design" id="customer_name" placeholder="Customer Name" required>
                                        </div>
                                        <!-- Customer Phone No. -->
                                        <label for="customer_phone" class="col-md-2 col-form-label fontweight">Mobile No.*</label>
                                        <div class="col-md-2 ">
                                            <input type="text" name="customer_phone" class="form-control input-design validate-numeric" id="customer_phone" placeholder="Phone Number" required>
                                        </div>

                                        <label for="enquiryType"
                                            class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Customer Type</label>
                                        <div class="col-md-2 col-lg-2 col-sm-3 mt-3">

                                            <select class="form-control input-design" name="enquiry_type" id="enquiryType">
                                                <option value="Individual">Individual</option>
                                                <option value="Corporate">Corporate</option>
                                                <option value="Studio">Studio</option>
                                            </select>
                                        </div>



                                        <!-- Order ID -->
                                        <label for="order_id" class="col-md-2 col-form-label fontweight">Order ID</label>
                                        <div class="col-md-2 ">
                                            <input type="text" name="order_id" class="form-control input-design" id="order_id" value=" {{ $orderName['order_id'] ?? 'EDO1' }}" placeholder="Order ID" readonly>
                                        </div>
                                        <!-- Event Name -->
                                        <label for="event_name" class="col-md-2 col-form-label fontweight">Event Name*</label>
                                        <div class="col-md-2 ">
                                            <select class="form-control input-design" name="event_name" id="eventId" required>
                                                <option value="" disabled selected>Select</option>
                                                @foreach($eventData as $events)
                                                <option value="{{ $events['id'] }}" {{ (isset($orderName['event_name']['id']) && $orderName['event_name']['id'] == $events['id']) ? 'selected' : '' }}>{{ $events['name'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- Event For -->
                                        <label for="event_for" class="col-md-2 col-form-label fontweight">Event For</label>
                                        <div class="col-md-2 ">
                                            <input type="text" name="event_for" class="form-control input-design" id="event_for" placeholder="Event For" value="{{ $orderName['event_for'] ?? '' }}">
                                        </div>
                                        <label class="col-md-4 col-form-label fontweight">Studio Billing Address</label>
                                        @foreach($quotationAddressResponse ?? [] as $index => $address)


                                        @php
                                        $fullAddress = ($address['business_address'] ?? '') .
                                        (!empty($address['business_city']) ? ", {$address['business_city']}" : '') .
                                        (!empty($address['business_state']) ? ", {$address['business_state']}" : '') .
                                        (!empty($address['business_pincode']) ? " - {$address['business_pincode']}" : '');

                                        $gstInfo = !empty($address['gst_no']) ? "GST - {$address['gst_no']}" : "Without GST";
                                        $tooltipHtml = $fullAddress . "<br>" . $gstInfo;
                                        @endphp


                                        <div class="col-md-2 d-flex align-items-center">
                                            <div class="form-check position-relative me-3" data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                data-bs-html="true"
                                                title="{!! $tooltipHtml !!}">
                                                <input class="form-check-input address-radio" type="radio" name="studioAddress" id="quotationAddressRadio{{ $index }}"
                                                    value="{{ $address['id'] ?? '' }}" {{ isset($orderName['business_address']) && $address['id'] == $orderName['business_address']['id'] ? 'checked' : '' }} {{ $index === 0 ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="quotationAddressRadio{{ $index }}">
                                                    {{ $address['address_title'] ?? '' }}
                                                </label>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endif

                                    @if(($showServiceSection && $isEditMode) || $isAddMode)

                                    <div class="row g-3 mb-3">
                                        @if (!empty($orderService))
                                        @php $serviceData = $orderService;
                                        @endphp
                                        <input type="hidden" name="editor_details_id" id="editor_details_id" value="{{ $orderService['id'] ?? '' }}">
                                        <input type="hidden" name="customer_id" id="customer_id" value="{{ $orderService['customer_id'] ?? '' }}">
                                        <input type="hidden" name="order_id" id="order_id" value="{{ $order_id ?? '' }}">
                                        <!-- File No. -->
                                        <label for="file_no" class="col-md-2 col-form-label fontweight">File No.</label>
                                        <div class="col-md-2">
                                            <input type="text" name="file_no" class="form-control input-design" id="file_no" placeholder="File No." value="{{$orderService['file_no']}}">
                                        </div>
                                        <!-- File Type -->
                                        <label for="file_type" class="col-md-2 col-form-label fontweight">File Type</label>
                                        <div class="col-md-2">
                                            <input type="text" name="file_type" class="form-control input-design" id="file_type" placeholder="File Type" value="{{$orderService['file_type']}}">
                                        </div>
                                        <!-- File Received In -->
                                        <label for="file_received_in" class="col-md-2 col-form-label fontweight">File Received In</label>
                                        <div class="col-md-2">
                                            <input type="text" name="file_received_in" class="form-control input-design" id="file_received_in" placeholder="Received In" value="{{$orderService['file_received_in']}}">
                                        </div>
                                        <!-- File Name -->
                                        <label for="file_name" class="col-md-2 col-form-label fontweight">File Name</label>
                                        <div class="col-md-2">
                                            <input type="text" name="file_name" class="form-control input-design" id="file_name" placeholder="File Name" value="{{$orderService['file_name']}}">
                                        </div>
                                        <!-- File Location -->
                                        <label for="file_location" class="col-md-2 col-form-label fontweight">File Location</label>
                                        <div class="col-md-2">
                                            <input type="text" name="file_location" class="form-control input-design" id="file_location" placeholder="Location" value="{{$orderService['file_location']}}">
                                        </div>
                                        <!-- Date of Receiving -->
                                        <label for="receiving_date" class="col-md-2 col-form-label fontweight">Date of Receiving</label>
                                        <div class="col-md-2">
                                            <input type="date" name="file_received_date" class="form-control input-design" id="receiving_date" value="{{$orderService['file_received_date']}}">
                                        </div>
                                        <!-- Remarks -->
                                        <label for="remarks" class="col-md-2 col-form-label fontweight">Remarks</label>
                                        <div class="col-md-2">
                                            <textarea name="remarks" class="form-control input-design" id="remarks" rows="1" placeholder="Remarks">{{$orderService['remarks']}}</textarea>
                                        </div>


                                        <div class="card">
                                            <div class="row p-3">

                                                <input type="hidden" name="company_id" id="" value="{{$company_id}}">
                                                <!-- Type Label -->
                                                <div class="col-12 col-sm-3 col-md-1 mb-2 mb-sm-0">
                                                    <label class="form-label fontweight">Type</label>
                                                </div>
                                                <!-- Radio Options -->
                                                <div class="col-12 col-sm-6 col-md-3 mb-2 mb-sm-0">
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="serviceTypeOption" id="serviceOption" value="Service" {{ isset($orderService['service_type']) && $orderService['service_type'] === 'Service' ? 'checked' : 'checked' }} onclick="togglePackageDropdown()">
                                                            <label class="form-check-label" for="serviceOption">Service</label>
                                                        </div>

                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="serviceTypeOption" id="packageOption" value="Package" {{ isset($orderService['service_type']) && $orderService['service_type'] === 'Package' ? 'checked' : '' }} onclick="togglePackageDropdown()">
                                                            <label class="form-check-label" for="packageOption">Package</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Package Dropdown -->

                                                <div class="col-12 col-sm-6 col-md-3 {{ isset($orderService['service_type']) && $orderService['service_type'] === 'Package' ? '' : 'd-none' }}" id="packageDropdownContainer">
                                                    <select class="form-control input-design" name="package_name" id="package_name">
                                                        <option value="" disabled selected>Select Package</option>
                                                        @foreach($packagesData as $package)
                                                        <option value="{{ $package['id'] }}" {{ isset($orderService['package_name']) && $orderService['package_name'] == $package['id'] ? 'selected' : '' }}>
                                                            {{ $package['title'] }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Table: Services -->
                                            <div class="table-responsive px-2">
                                                <table class="table table-bordered text-center align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Service</th>
                                                            <th>Price</th>
                                                            <th>Qty</th>
                                                            <th>Total</th>
                                                            <th> Assign Editor</th>
                                                            <th>Editor Assign Date</th>
                                                            <th>Requested DD</th>
                                                            <th>Crew Name</th>
                                                            <th>Retention (In Days)</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="serviceRowsContainer">
                                                        @if (!empty($orderService['get_service_data']) && count($orderService['get_service_data']) > 0)
                                                        @foreach ($orderService['get_service_data'] as $index => $service)
                                                        <tr class="service-row">
                                                            <td>
                                                                <select class="form-control input-design service" name="services[]" required onchange="updatePrice(this)">
                                                                    <option value="" disabled selected>Select Service</option>
                                                                    @foreach($labServiceData as $labService)
                                                                    <option value="{{ $labService['id'] }}" data-price="{{ $labService['charges'] ?? '' }}"
                                                                        {{ isset($service['services']) && $service['services'] == $labService['id'] ? 'selected' : '' }}>
                                                                        {{ $labService['name'] }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>

                                                            <td>
                                                                <input type="text" name="price[]" class="form-control price text-end validate-numeric" placeholder="Price" value="{{ $service['price'] ?? '' }}">
                                                            </td>
                                                            <td><input type="text" name="quantity[]" class="form-control qty text-end validate-numeric" placeholder="Qty" value="{{ $service['quantity'] }}"></td>

                                                            <td><input type="number" name="total[]" class="form-control total text-end" placeholder="Total" readonly value="{{ $service['total'] }}"></td>
                                                            <td>
                                                                <select name="editor_name[]" class="form-control">
                                                                    <option value="" disabled>Select</option>
                                                                    @foreach($editors as $editor)
                                                                    <option value="{{ $editor['id'] }}" {{ $editor['id'] == $service['editor_name'] ? 'selected' : '' }}>
                                                                        {{ $editor['crew_name'] }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td><input type="date" name="editor_assign_date[]" class="form-control" value="{{ $service['editor_assign_date'] }}"></td>
                                                            <td><input type="date" name="editor_delivered_date[]" class="form-control" value="{{ $service['editor_delivered_date'] }}"></td>
                                                            <td><input type="text" name="crew_name[]" class="form-control" value="{{ $service['crew_name'] }}"></td>
                                                            <td><input type="text" name="retention[]" class="form-control validate-numeric" value="{{ $service['retention'] }}"></td>
                                                            <td>
                                                                <button type="button" class="btn btn-danger btn-sm removeRow me-2">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-success btn-sm addRow">
                                                                    <i class="fas fa-plus"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                        @else
                                                        <tr class="service-row">
                                                            <td>
                                                                <select class="form-control input-design service" name="services[]" required onchange="updatePrice(this)" style="max-height: 70px; overflow-y: auto;">
                                                                    <option value="" disabled selected>Select Service</option>
                                                                    @foreach($labServiceData as $labService)
                                                                    <option value="{{ $labService['id'] }}" data-price="{{ $labService['charges'] ?? '' }}">
                                                                        {{ $labService['name'] }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="price[]" class="form-control price text-end validate-numeric" placeholder="Price">
                                                            </td>

                                                            <td><input type="text" name="quantity[]" class="form-control qty text-end validate-numeric" placeholder="Qty" value=""></td>

                                                            <td><input type="number" name="total[]" class="form-control total text-end" placeholder="Total" readonly value=""></td>
                                                            <td>
                                                                <select name="editor_name[]" class="form-control">
                                                                    <option value="" selected disabled>Select</option>
                                                                    @foreach($editors as $editor)
                                                                    <option value="{{ $editor['id'] }}">{{ $editor['crew_name'] }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td><input type="date" name="editor_assign_date[]" class="form-control" value=""></td>
                                                            <td><input type="date" name="editor_delivered_date[]" class="form-control" value=""></td>
                                                            <td><input type="text" name="crew_name[]" class="form-control" value=""></td>
                                                            <td><input type="text" name="retention[]" class="form-control validate-numeric" value=""></td>
                                                            <td>
                                                                <button type="button" class="btn btn-danger btn-sm removeRow me-2">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-success btn-sm addRow">
                                                                    <i class="fas fa-plus"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    </tbody>
                                                    <tfoot>

                                                        <tr>
                                                            <td colspan="3" class="text-end fs-5"><strong>Grand Total</strong></td>
                                                            <td colspan="1">
                                                                <input type="number" name="grandTotal" class="form-control text-end" placeholder="Grand Total" readonly>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end fs-5"><strong>Advance</strong></td>
                                                            <td colspan="1">
                                                                <input type="text" name="advance" class="form-control text-end validate-numeric" placeholder="Advance" value="{{ $orderService['advance'] ?? '' }}">

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end fs-5"><strong>Discount</strong></td>
                                                            <td colspan="1">
                                                                <input type="text" name="discount" class="form-control text-end validate-numeric" placeholder="Discount" value="{{ $orderService['discount'] ?? ''}}">
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td colspan="3" class="text-end fs-5"><strong>Final Total</strong></td>
                                                            <td colspan="1">
                                                                <input type="number" name="finalTotal" class="form-control text-end" placeholder="Final Total" readonly>
                                                            </td>
                                                        </tr>

                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>

                                        @else

                                        <input type="hidden" name="company_id" id="" value="{{$company_id}}">
                                        <label for="file_no" class="col-md-2 col-form-label fontweight">File No.</label>
                                        <div class="col-md-2">
                                            <input type="text" name="file_no" class="form-control input-design" id="file_no" placeholder="File No.">
                                        </div>
                                        <!-- File Type -->
                                        <label for="file_type" class="col-md-2 col-form-label fontweight">File Type</label>
                                        <div class="col-md-2">
                                            <input type="text" name="file_type" class="form-control input-design" id="file_type" placeholder="File Type">
                                        </div>
                                        <!-- File Received In -->
                                        <label for="file_received_in" class="col-md-2 col-form-label fontweight">File Received In</label>
                                        <div class="col-md-2">
                                            <input type="text" name="file_received_in" class="form-control input-design" id="file_received_in" placeholder="Received In">
                                        </div>
                                        <!-- File Name -->
                                        <label for="file_name" class="col-md-2 col-form-label fontweight">File Name</label>
                                        <div class="col-md-2">
                                            <input type="text" name="file_name" class="form-control input-design" id="file_name" placeholder="File Name">
                                        </div>
                                        <!-- File Location -->
                                        <label for="file_location" class="col-md-2 col-form-label fontweight">File Location</label>
                                        <div class="col-md-2">
                                            <input type="text" name="file_location" class="form-control input-design" id="file_location" placeholder="Location">
                                        </div>
                                        <!-- Date of Receiving -->
                                        <label for="receiving_date" class="col-md-2 col-form-label fontweight">Date of Receiving</label>
                                        <div class="col-md-2">
                                            <input type="date" name="file_received_date" class="form-control input-design" id="receiving_date">
                                        </div>
                                        <!-- Remarks -->
                                        <label for="remarks" class="col-md-2 col-form-label fontweight">Remarks</label>
                                        <div class="col-md-2">
                                            <textarea name="remarks" class="form-control input-design" id="remarks" rows="1" placeholder="Remarks"></textarea>
                                        </div>

                                        <div class="card">
                                            <div class="row p-3">

                                                <input type="hidden" name="company_id" id="" value="{{$company_id}}">
                                                <!-- Type Label -->
                                                <div class="col-12 col-sm-3 col-md-1 mb-2 mb-sm-0">
                                                    <label class="form-label fontweight">Type</label>
                                                </div>
                                                <!-- Radio Options -->
                                                <div class="col-12 col-sm-6 col-md-3 mb-2 mb-sm-0">
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="serviceTypeOption" id="serviceOption" value="Service" {{ isset($orderService['service_type']) && $orderService['service_type'] === 'Service' ? 'checked' : 'checked' }} onclick="togglePackageDropdown()">
                                                            <label class="form-check-label" for="serviceOption">Service</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="serviceTypeOption" id="packageOption" value="Package" {{ isset($orderService['service_type']) && $orderService['service_type'] === 'Package' ? 'checked' : '' }} onclick="togglePackageDropdown()">
                                                            <label class="form-check-label" for="packageOption">Package</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Package Dropdown -->

                                                <div class="col-12 col-sm-6 col-md-3 {{ isset($orderService['service_type']) && $orderService['service_type'] === 'Package' ? '' : 'd-none' }}" id="packageDropdownContainer">
                                                    <select class="form-control input-design" name="package_name" id="package_name">
                                                        <option value="" disabled selected>Select Package</option>
                                                        @foreach($packagesData as $package)
                                                        <option value="{{ $package['id'] }}" {{ isset($orderService['package_name']) && $orderService['package_name'] == $package['id'] ? 'selected' : '' }}>
                                                            {{ $package['title'] }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Table: Services -->
                                            <div class="table-responsive px-2">
                                                <table class="table table-bordered text-center align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Service</th>
                                                            <th>Price</th>
                                                            <th>Qty</th>
                                                            <th>Total</th>
                                                            <th>Assign Editor</th>
                                                            <th>Editor Assign Date</th>
                                                            <th>Requested DD</th>
                                                            <th>Crew Name</th>
                                                            <th>Retention (In Days)</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="serviceRowsContainer">
                                                        @if (!empty($orderService['get_service_data']) && count($orderService['get_service_data']) > 0)
                                                        @foreach ($orderService['get_service_data'] as $index => $service)
                                                        <tr class="service-row">
                                                            <td>
                                                                <select class="input-design service" name="services[]" required onchange="updatePrice(this)" style="max-height: 70px; overflow-y: auto;">
                                                                    <option value="" disabled selected>Select Service</option>
                                                                    @foreach($labServiceData as $labService)
                                                                    <option value="{{ $labService['id'] }}" data-price="{{ $labService['charges'] ?? '' }}">
                                                                        {{ $labService['name'] }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="price[]" class="price text-end validate-numeric" placeholder="Price" value="{{ $service['price'] ?? '' }}">
                                                            </td>
                                                            <td><input type="text" name="quantity[]" class="qty text-end validate-numeric" placeholder="Qty" value="{{ $service['quantity'] }}"></td>

                                                            <td><input type="number" name="total[]" class="total text-end" placeholder="Total" readonly value="{{ $service['total'] }}"></td>
                                                            <td>
                                                                <select name="editor_name[]" class="form-control">
                                                                    <option value="" disabled>Select</option>
                                                                    @foreach($editors as $editor)
                                                                    <option value="{{ $editor['id'] }}" {{ $editor['id'] == $service['editor_name'] ? 'selected' : '' }}>
                                                                        {{ $editor['crew_name'] }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td><input type="date" name="editor_assign_date[]" class="form-control" value="{{ $service['editor_assign_date'] }}"></td>
                                                            <td><input type="date" name="editor_delivered_date[]" class="form-control" value="{{ $service['editor_delivered_date'] }}"></td>
                                                            <td><input type="text" name="crew_name[]" class="form-control" value="{{ $service['crew_name'] ?? '' }}"></td>
                                                            <td><input type="text" name="retention[]" class="form-control validate-numeric" value="{{ $service['retention']  ?? ''}}"></td>
                                                            <td>
                                                                <button type="button" class="btn btn-danger btn-sm removeRow me-2">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-success btn-sm addRow">
                                                                    <i class="fas fa-plus"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                        @else
                                                        <tr class="service-row">
                                                            <td>
                                                                <select class="input-design service" name="services[]" required onchange="updatePrice(this)" style="max-height: 70px; overflow-y: auto;">
                                                                    <option value="" disabled selected>Select Service</option>
                                                                    @foreach($labServiceData as $labService)
                                                                    <option value="{{ $labService['id'] }}" data-price="{{ $labService['charges'] ?? '' }}">
                                                                        {{ $labService['name'] }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="price[]" class="price text-end validate-numeric" placeholder="Price" value="{{ $service['price'] ?? '' }}">
                                                            </td>
                                                            <td><input type="text" name="quantity[]" class="qty text-end validate-numeric" placeholder="Qty" value=""></td>

                                                            <td><input type="number" name="total[]" class="total text-end" placeholder="Total" readonly value=""></td>
                                                            <td>
                                                                <select name="editor_name[]" class="form-control">
                                                                    <option value="" selected disabled>Select</option>
                                                                    @foreach($editors as $editor)
                                                                    <option value="{{ $editor['id'] ?? '' }}">{{ $editor['crew_name'] ?? '' }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td><input type="date" name="editor_assign_date[]" class="form-control" value=""></td>
                                                            <td><input type="date" name="editor_delivered_date[]" class="form-control" value=""></td>
                                                            <td><input type="text" name="crew_name[]" class="form-control" value=""></td>
                                                            <td><input type="text" name="retention[]" class="form-control validate-numeric" value=""></td>

                                                            <td>
                                                                <button type="button" class="btn btn-danger btn-sm removeRow me-2">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-success btn-sm addRow">
                                                                    <i class="fas fa-plus"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    </tbody>
                                                    <tfoot>

                                                        <tr>
                                                            <td colspan="3" class="text-end fs-5"><strong>Grand Total</strong></td>
                                                            <td colspan="1">
                                                                <input type="number" name="grandTotal" class="form-control text-end" placeholder="Grand Total" readonly>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td colspan="3" class="text-end fs-5"><strong>Advance</strong></td>
                                                            <td colspan="1">
                                                                <input type="text" name="advance" class="form-control text-end validate-numeric" placeholder="Advance">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end fs-5"><strong>Discount</strong></td>
                                                            <td colspan="1">
                                                                <input type="text" name="discount" class="form-control text-end validate-numeric" placeholder="Discount">
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td colspan="3" class="text-end fs-5"><strong>Final Total</strong></td>
                                                            <td colspan="1">
                                                                <input type="number" name="finalTotal" class="form-control text-end" placeholder="Final Total" readonly>
                                                            </td>
                                                        </tr>

                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                        @endif
                                        @endif

                                    </div>
                                </div>
                            </div>
                            <!-- Buttons -->
                            <div class="d-flex align-items-center justify-content-center mt-3">
                                @if(!empty($orderName))
                                <button type="submit" name="action" value="save" class="btn btn-primary btn-sm btn-style">Update </button>
                                @else
                                <button type="submit" name="action" value="saveAddNew" class="btn btn-outline-dark btn-sm me-2" style="border-radius: 10px;">Save & Add New</button>
                                <button type="submit" name="action" value="save" class="btn btn-primary btn-sm btn-style">Save </button>
                                @endif
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const existingServices = @json($orderService['get_service_data'] ?? []);
    const editorsList = @json($editors);
    const labServiceData = @json($labServiceData);
</script>
<!-- Dynamically populate servies data by packges  -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('serviceRowsContainer');
        const packageDropdown = document.getElementById('package_name');
        const grandTotalInput = document.querySelector('input[name="grandTotal"]');
        const discountInput = document.querySelector('input[name="discount"]');
        const advanceInput = document.querySelector('input[name="advance"]');
        const finalTotalInput = document.querySelector('input[name="finalTotal"]');

        const defaultRowHTML = container.innerHTML; // store default empty row

        // Package data
        const packages = @json($packagesData);

        function calculateGrandTotal() {
            let grandTotal = 0;
            container.querySelectorAll('.total').forEach(totalField => {
                const val = parseFloat(totalField.value) || 0;
                grandTotal += val;
            });
            if (grandTotalInput) grandTotalInput.value = grandTotal.toFixed(2);
            // Final total calculation
            const discount = parseFloat(discountInput?.value) || 0;
            const advance = parseFloat(advanceInput?.value) || 0;
            const final = grandTotal - discount - advance;

            if (finalTotalInput) finalTotalInput.value = final.toFixed(2);
        }

        [discountInput, advanceInput].forEach(input => {
            if (input) input.addEventListener('input', calculateGrandTotal);
        });

        function bindRowEvents(row) {
            const price = row.querySelector('.price');
            const qty = row.querySelector('.qty');
            const total = row.querySelector('.total');
            const removeBtn = row.querySelector('.removeRow');
            const addBtn = row.querySelector('.addRow');

            const calculate = () => {
                const p = parseFloat(price.value) || 0;
                const q = parseFloat(qty.value) || 0;
                total.value = (p * q).toFixed(2);
                calculateGrandTotal();
            };

            if (price) price.oninput = calculate;
            if (qty) qty.oninput = calculate;

            removeBtn.onclick = () => {
                row.remove();
                updateButtons();
                calculateGrandTotal();
            };

            addBtn.onclick = () => {
                addRow();
            };
        }

        function addRow() {
            const firstRow = container.querySelector('.service-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input').forEach(input => {
                if (['text', 'number', 'date'].includes(input.type)) input.value = '';
            });

            container.appendChild(newRow);
            updateButtons();
            calculateGrandTotal();
        }

        function updateButtons() {
            const rows = container.querySelectorAll('.service-row');
            rows.forEach(row => {
                row.querySelector('.removeRow').classList.toggle('d-none', rows.length <= 1);
                bindRowEvents(row);
            });
        }

        function createRow(service) {
            const row = document.createElement('tr');
            row.classList.add('service-row');

            // Create the service dropdown HTML
            let serviceOptions = '<option value="" disabled>Select Service</option>';
            labServiceData.forEach(labService => {
                const selected = parseInt(service.service_name) === parseInt(labService.id) ? 'selected' : '';
                serviceOptions += `
            <option value="${labService.id}" data-price="${labService.charges}" ${selected}>
                ${labService.name}
            </option>`;
            });


            // Create editor dropdown HTML
            let editorOptions = '<option value="" disabled selected>Select</option>';
            editorsList.forEach(editor => {
                editorOptions += `<option value="${editor.id}">${editor.crew_name}</option>`;
            });

            row.innerHTML = `
               <td>
                <select class="input-design service" name="services[]" required onchange="updatePrice(this)">
               ${serviceOptions}
                </select>
               </td>    
               <td><input type="text" name="price[]" class="price text-end validate-numeric" value="${service.rate}" placeholder="Price"></td>
               <td><input type="text" name="quantity[]" class="qty text-end validate-numeric" value="${service.quantity}" placeholder="Qty"></td>
               <td><input type="number" name="total[]" class="total text-end" value="${service.total}" placeholder="Total" readonly></td>
               <td><select name="editor_name[]" class="form-control">${editorOptions}</select></td>
           
               <td><input type="date" name="editor_assign_date[]" class="form-control"></td>
               <td><input type="date" name="editor_delivered_date[]" class="form-control"></td>
               <td><input type="text" name="crew_name[]" class="form-control"></td>
               <td><input type="text" name="retention[]" class="form-control validate-numeric"></td>
               <td>
                   <button type="button" class="btn btn-danger btn-sm removeRow me-2">
                       <i class="fas fa-trash-alt"></i>
                   </button>
                   <button type="button" class="btn btn-success btn-sm addRow">
                       <i class="fas fa-plus"></i>
                   </button>
               </td>
           `;

            bindRowEvents(row);
            return row;
        }

        packageDropdown.addEventListener('change', function() {
            const selectedId = parseInt(this.value);
            const selectedPackage = packages.find(p => p.id === selectedId);

            if (selectedPackage && selectedPackage.details.length > 0) {
                container.innerHTML = '';
                selectedPackage.details.forEach(service => {
                    const row = createRow(service);
                    container.appendChild(row);
                });
                updateButtons();
                calculateGrandTotal();
            }
        });

        // Final combined toggle function
        window.togglePackageDropdown = function() {
            const isPackage = document.getElementById("packageOption").checked;
            const dropdown = document.getElementById("packageDropdownContainer");

            // Helper to check if any input has value
            const hasFilledData = Array.from(container.querySelectorAll('input')).some(input => input.value.trim() !== '');

            if (hasFilledData) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You will lose your current Service/Package data.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, change it",
                    cancelButtonText: "No, keep current"
                }).then((result) => {
                    if (result.isConfirmed) {
                        dropdown.classList.toggle("d-none", !isPackage);
                        container.innerHTML = defaultRowHTML;
                        if (grandTotalInput) grandTotalInput.value = '';
                        packageDropdown.value = '';
                        updateButtons();
                        calculateGrandTotal();
                    } else {
                        // Revert radio selection
                        document.getElementById("serviceOption").checked = !isPackage;
                        document.getElementById("packageOption").checked = isPackage;
                    }
                });
            } else {
                // No data filled, just toggle
                dropdown.classList.toggle("d-none", !isPackage);
                container.innerHTML = defaultRowHTML;
                if (grandTotalInput) grandTotalInput.value = '';
                packageDropdown.value = '';
                updateButtons();
                calculateGrandTotal();
            }
        };
        // Initial setup
        updateButtons();
        calculateGrandTotal();

    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById("packageOption").checked) {
            document.getElementById("packageDropdownContainer").classList.remove("d-none");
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
            $('#customerOrderNotFoundMsg').hide();

            // ✅ Set enquiry type here
            const enquiryTypeSelect = document.getElementById('enquiryType');
            const selectedValue = data.customer_type;

            $('#enquiryType').val(selectedValue || '');

            Array.from(enquiryTypeSelect.options).forEach(option => {
                if (option.value !== "" && option.value !== selectedValue) {
                    option.disabled = true;
                } else {
                    option.disabled = false;
                }
            });
        }



        function clearCustomerFields() {
            $('#customer_id').val('');
            $('#customer_display_id').val('');
            $('#customer_name').val('');
            $('#customer_phone').val('');
            $('#customer_email').val('');
            $('#enquiryType').val('');
        }


        function bindAutocomplete(selector, field, labelBuilder) {
            $(selector).autocomplete({
                minLength: 1,
                source: function(request, response) {
                    const term = request.term.toLowerCase();
                    const matches = customersList.filter(c =>
                        c[field] && (c[field] + '').toLowerCase().includes(term)
                    ).map(c => ({
                        label: labelBuilder(c),
                        value: c[field],
                        data: c
                    }));


                    response(matches);

                    if (matches.length === 0 && selector === '#customer_display_id') {
                        $('#customerOrderNotFoundMsg').show();
                    } else {
                        $('#customerOrderNotFoundMsg').hide();
                    }
                },
                select: function(event, ui) {
                    autofillCustomerFields(ui.item.data);
                    return false;
                }
            });
        }

        // Autocomplete for all fields
        bindAutocomplete('#customer_display_id', 'customer_id', c => `${c.customer_id} - ${c.customer_name}`);
        bindAutocomplete('#customer_name', 'customer_name', c => `${c.customer_name} (${c.customer_id})`);
        bindAutocomplete('#customer_phone', 'mobile_no', c => `${c.mobile_no} - ${c.customer_name}`);
        bindAutocomplete('#customer_email', 'customer_email', c => `${c.customer_email} - ${c.customer_name}`);
        bindAutocomplete('#enquiryType', 'enquiry_type', c => `${c.customer_type} - ${c.customer_type}`);

        // Blur event on customer_display_id to manually search
        $('#customer_display_id').on('blur', function() {
            const inputVal = $(this).val().trim();
            if (inputVal === '') return;

            const match = customersList.find(c =>
                c.customer_id.toLowerCase() === inputVal.toLowerCase()
            );

            if (match) {
                autofillCustomerFields(match);
            } else {
                $('#customerOrderNotFoundMsg').show();
                clearCustomerFields();
            }
        });

        // ✅ Autofill if customer_id is already set in hidden field (from DB or previous selection)
        const prefilledCustomerId = $('#customer_id').val();
        if (prefilledCustomerId) {
            const match = customersList.find(c => c.id == prefilledCustomerId); // use loose equality for numeric match
            if (match) {
                autofillCustomerFields(match);
            } else {
                $('#customerOrderNotFoundMsg').show();
            }
        }
    });
</script>

<script>
    const orderName = @json($orderName ?? null);
    const orderService = @json($orderService ?? null);

    let orderId = null;

    if (orderName && orderName.id) {
        orderId = orderName.id;

    } else if (orderService && orderService.editing_order_id) {
        orderId = orderService.editing_order_id;

    }
</script>

<script>
    const addMoreOrderBaseUrl = "{{ url('/api/editingOrder/add-more-order') }}/";
    document.getElementById('editorBookingForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);

        const submitter = e.submitter;
        const action = submitter ? submitter.value : null;

        formData.forEach((value, key) => {
            console.log(`${key}: ${value}`);
        });

        const isEdit = orderId !== null;
        // SweetAlert confirmation before submission
        const confirm = await Swal.fire({
            title: 'Are you sure?',
            text: "Do you want to submit the form?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, submit it!',
            cancelButtonText: 'Cancel'
        });

        if (!confirm.isConfirmed) {
            return; // Stop if cancelled
        }


        formData.delete('_token');
        if (isEdit) {
            formData.append('_method', 'PUT');
        }
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;


        const url = isEdit ?
            `${API_BASE_URL}/editor-order-booking/${orderId}` :
            `${API_BASE_URL}/editor-order-booking`;

        fetch(url, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: formData
            })

            .then(async response => {
                const result = await response.json();

                if (response.ok) {
                    const displayedOrderId = document.getElementById('order_id')?.value;
                    const displayedFileNo = document.getElementById('file_no')?.value;

                    if (!displayedOrderId) {
                        // Ceremony success alert
                        await Swal.fire({
                            title: 'Success!',
                            html: `Your Service has been successfully ${isEdit ? 'updated' : 'created'}.<br><strong>File No:</strong> <span style="color:blue;">${displayedFileNo}</span>`,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        // Event success alert
                        await Swal.fire({
                            title: 'Success!',
                            html: `Your order has been successfully ${isEdit ? 'updated' : 'created'}.<br><strong>Order ID:</strong> <span style="color:blue;">${displayedOrderId}</span>`,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }

                    if (isEdit) {
                        setTimeout(() => {
                            window.location.href = addMoreOrderBaseUrl + orderId;
                        }, 1000);
                    }


                    if (action === 'saveAddNew') {
                        window.location.href = addMoreOrderBaseUrl + result.last_inserted_order_id;
                    } else {
                        form.reset();
                        window.location.href = "{{ url('/api/editing-order-report') }}";
                    }
                } else if (response.status === 422) {
                    let errorHtml = '<ul class="mb-0 ps-3 small">';
                    for (let field in result.errors) {
                        result.errors[field].forEach(msg => {
                            errorHtml += `<li>${msg}</li>`;
                        });
                    }
                    errorHtml += '</ul>';
                    Swal.fire({
                        title: 'Validation Errors',
                        html: errorHtml,
                        icon: 'warning'
                    });
                } else {
                    Swal.fire('Error!', result.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error!', error.message, 'error');
            });
    });
</script>

<script>
    function updatePrice(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const price = selectedOption.getAttribute('data-price') || '';

        const priceInput = selectElement.closest('tr').querySelector('input.price');
        if (priceInput) {
            priceInput.value = price;
        }
    }
</script>


<!-- Footer Start -->
@endsection
<!-- Footer End -->