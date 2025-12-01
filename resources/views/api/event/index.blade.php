<!-- header Start -->
@extends('api.layout.app')
@section('content')

<style>
    .is-invalid {
        border-color: #dc3545;
    }
</style>

@php
$menuIds = session('menuIds') ?? [];
$isAdmin = session('user_role') == 'admin';

@endphp

<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-lg-12  col-sm-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Event Booking</li>
                    <li class="breadcrumb-item" aria-current="page">{{$breadcrumbEventTitle}}</li>

                </ul>
            </div>
        </div>

        @include('api.layout.alerts')

        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">{{ $breadcrumbEventTitle }}</h5>
            </div>

            @if(($showCustomerSection && $isEditMode) || $isAddMode)
            <div class="col-md-4 text-center fw-semibold heading-color">
                Please <a href="{{ route('api.customer.index') }}" class="text-decoration-none">create</a> / select customer master
            </div>
            @endif
        </div>


        @include('api.layout.alerts')
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-lg-12  col-sm-12">
        <div class="card first-card">
            <div class="card second-card mb-0">

                <form id="eventCeremonyForm" enctype="multipart/form-data">
                    @csrf
                    @if(($showCustomerSection && $isEditMode) || $isAddMode)

                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mt-2 mb-2 mb-md-0">Customer Details & Post Production Preferences :</h5>

                            <div class="d-flex align-items-center">
                                <label for="event_id" class="mb-0 fontweight">Event ID:</label>
                                <span class="ms-2">{{ $eventName['event_id'] ?? $max_event_id }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 col-lg-12  col-sm-12 mb-3 ">
                                    <div class="container-design">
                                        <div class="row">


                                            <!-- Column 1 -->
                                            <div class="col-md-4">
                                                <div class="mb-3 row align-items-center">
                                                    <label for="customer_id" class="col-sm-6 col-form-label fontweight">Customer ID</label>
                                                    <div class="col-sm-6">

                                                        <input type="text" class="form-control input-design" name="customer_display_id" id="customer_display_id" placeholder="Customer ID">

                                                    </div>

                                                    <small id="customerEventNotFoundMsg" class="text-danger" style="display: none;">
                                                        Customer not found.
                                                    </small>
                                                </div>

                                                <div class="mb-3 row align-items-center">
                                                    <label for="customer_phone" class="col-sm-6 col-form-label fontweight">Mobile No.*</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design validate-numeric" name="customer_phone" id="customer_phone" placeholder="Mobile No" maxlength="10" minlength="10" required>
                                                    </div>
                                                </div>

                                                <div class="mb-3 row align-items-center" id="showEventFor">
                                                    <label for="event_for" class="col-sm-6 col-form-label fontweight">Event For</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design" name="event_for" id="event_for" placeholder="Event For" value="{{ $eventName['event_for'] ?? '' }}">
                                                    </div>
                                                </div>

                                                <div class="mb-3 row align-items-center" id="Reference">
                                                    <label for="event_for" class="col-sm-6 col-form-label fontweight">Reference By</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design" name="refer_by" id="refer_by" placeholder="Reference By" value="{{ $eventName['refer_by'] ?? '' }}">
                                                    </div>
                                                </div>


                                            </div>

                                            <!-- Column 2 -->
                                            <div class="col-md-4">

                                                <div class="mb-3 row align-items-center">
                                                    <label for="customer_name" class="col-sm-6 col-form-label fontweight">Customer Name*</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design" name="customer_name" id="customer_name" placeholder="Customer Name">
                                                    </div>
                                                </div>


                                                <div class="mb-3 row align-items-center" id="eventName">
                                                    <label for="event_name" class="col-sm-6 col-form-label fontweight">Event Name*</label>
                                                    <div class="col-sm-6">
                                                        <select class="form-control input-design" name="event_name" id="eventId" required>
                                                            <option value="" disabled selected>Select</option>
                                                            @foreach($eventData as $events)
                                                            <option value="{{ $events['id'] }}" {{ (isset($eventName['event_name']) && $eventName['event_name'] == $events['id']) ? 'selected' : '' }}>{{ $events['name'] }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <small id="eventNotFoundMsg" class="text-danger" style="display: none;">
                                                        Event not found.
                                                    </small>
                                                </div>
                                                <div class="mb-3 row align-items-center">
                                                    <label for="event_status" class="col-sm-6 col-form-label fontweight">Event Status</label>
                                                    <div class="col-sm-6">

                                                        @if (!isset($eventName['event_status']))
                                                        {{-- Entry mode (default to "Booked") --}}
                                                        <input type="text" class="form-control input-design" name="event_status"
                                                            id="eventStatus" placeholder="Customer Phone No." value="Booked" disabled>

                                                        {{-- Hidden input so "Booked" gets submitted --}}
                                                        <input type="hidden" name="event_status" value="Booked">
                                                        @else
                                                        {{-- Edit mode (dropdown) --}}
                                                        <select class="form-control input-design" name="event_status" id="eventStatus">
                                                            <option value="" disabled {{ !isset($eventName['event_status']) ? 'selected' : '' }}>Select</option>

                                                            <option value="Booked" {{ $eventName['event_status'] == 'Booked' ? 'selected' : '' }}>Booked</option>
                                                            <option value="Postponed" {{ $eventName['event_status'] == 'Postponed' ? 'selected' : '' }}>Postponed</option>
                                                            <option value="Cancel" {{ $eventName['event_status'] == 'Cancel' ? 'selected' : '' }}>Cancel</option>
                                                            <option value="Delivered" {{ $eventName['event_status'] == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                                        </select>
                                                        @endif


                                                    </div>
                                                </div>
                                                <div class="mb-3 row align-items-center">
                                                    <label for="remark" class="col-sm-6 col-form-label fontweight">Remarks</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design" name="remark" id="remark" placeholder="Remarks" value="{{ $eventName['remark'] ?? '' }}">
                                                    </div>
                                                </div>

                                                <div class="mb-3 row align-items-center" id="showBrideName" style="display:none;">
                                                    <label for="bride_name" class="col-sm-6 col-form-label fontweight">Bride Name</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" name="bride_name" class="form-control input-design" id="bride_name" placeholder="Bride Name" value="{{ $eventName['bride_name'] ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row align-items-center" id="showGroomName" style="display:none;">
                                                    <label for="groom_name" class="col-sm-6 col-form-label fontweight">Groom Name</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" name="groom_name" class="form-control input-design" id="groom_name" placeholder="Groom Name" value="{{ $eventName['groom_name'] ?? '' }}">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Column 3 -->
                                            <div class="col-md-4">
                                                <div class="mb-3 row align-items-center">
                                                    <label for="bill_amount" class="col-sm-5 col-form-label fontweight">Bill Amount*</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design validate-numeric" name="bill_amount" id="bill_amount" placeholder="Bill Amount" value="{{ $eventName['bill_amount'] ?? '' }}" required>
                                                    </div>
                                                </div>

                                                <div class="mb-3 row align-items-center">
                                                    <label for="advanced_taken" class="col-sm-5 col-form-label fontweight">Advance</label>
                                                    <div class="col-sm-6">
                                                        <!--<input type="text" class="form-control input-design validate-numeric" name="advanced_taken" id="advanced_taken" value="{{ $eventName['advanced_taken'] ?? '0' }}" placeholder="Advance" @if(!empty($eventName)) readonly @endif>-->
                                                      <input type="text" class="form-control input-design validate-numeric" name="advanced_taken" id="advanced_taken"
                                                            value="{{ $eventName['advanced_taken'] ?? '0'}}"
                                                            placeholder="Advance"
                                                          @if(!$isAdmin && !in_array('10.1', $menuIds)) readonly @endif
                                                            @if(!empty($eventName)) readonly @endif>


                                                    </div>
                                                </div>



                                                <div class="mb-3 row align-items-center">
                                                    <label for="discount" class="col-sm-5 col-form-label fontweight">Discount</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design validate-numeric" name="discount" id="discount" value="{{ $eventName['discount'] ?? '' }}" placeholder="Discount">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row align-items-center">
                                                    <label for="balance_amount" class="col-sm-5 col-form-label fontweight">Balance Amount</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design validate-numeric" name="balance_amount" id="balance_amount" placeholder="Balance Amount" value="{{ $eventName['balance_amount'] ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row align-items-center">
                                                    <label for="payment_type" class="col-sm-5 col-form-label fontweight">Payment Mode</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design" name="payment_type" id="payment_type" placeholder="Payment Mode" value="{{ $eventName['payment_type'] ?? '' }}">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Studio Billing Address + Radios -->
                                <div class="col-md-6 col-12 d-flex align-items-center flex-wrap gap-3 mt-2 mt-md-0">
                                    <!-- Label aligned with radios -->
                                    <label class="col-form-label me-3 mb-0 fontweight" style="min-width: 160px;">Studio Billing Address*</label>

                                    @foreach($quotationAddressResponse ?? [] as $index => $address)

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
                                            {{ isset($eventName['business_address']) && $address['id'] == $eventName['business_address']['id'] ? 'checked' : '' }}
                                            {{ $index === 0 ? 'checked' : '' }}>

                                        <label class="form-check-label fw-semibold" for="quotationAddressRadio{{ $index }}">
                                            {{ $address['address_title'] ?? '' }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        @php
                        $showPostProduction = isset($eventName['album_type']) && !empty($eventName['album_type']);
                        @endphp

                        <div class="row">
                            <div class="col-md-12 col-lg-12  col-sm-12 mb-3 ">
                                <div class="container-design ">
                                    <div class="p-3 pb-0">
                                        <input class="pointer form-check-input custom-checkbox"
                                            type="checkbox" value="option1" id="preference1" {{ isset($eventName['album_type']) && !empty($eventName['album_type']) ? 'checked' : '' }}>
                                        <label class="form-check-label fs-5 mx-2 fw-bold fontweight">
                                            Post Production Preferences
                                        </label>
                                    </div>
                                    <div class="row align-items-center px-3" id="postProductionPrefer" style="display: {{ isset($eventName['album_type']) && !empty($eventName['album_type']) ? 'flex' : 'none' }};">
                                        <label for="album_type"
                                            class="mt-3 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight">Album
                                            Type</label>
                                        <div class="mt-3 col-md-2 col-lg-2  col-sm-2">
                                            <select class="form-control input-design" name="album_type" id="albumType">
                                                <option value="" disabled selected>Select</option>
                                                @foreach($albumtypesData as $album)
                                                <option value="{{ $album['id'] }}" {{ (isset($eventName['album_type']) && $eventName['album_type'] == $album['id']) ? 'selected' : '' }}>{{ $album['name'] }}</option>
                                                @endforeach


                                            </select>
                                        </div>
                                        

                                        <label for="post_prodction_album"
                                            class="mt-3 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight">No. of Albums</label>
                                        <div class="mt-3 col-md-2 col-lg-2  col-sm-2">
                                            <input type="text" name="no_of_albums" class="form-control input-design" id="no_of_albums"
                                                placeholder="No. of Albums" value="{{ $eventName['no_of_albums'] ?? '' }}">
                                        </div>
                                        
                                        <label for="cover_type"
                                            class="mt-3 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight">Cover
                                            Type</label>
                                        <div class="mt-3 col-md-2 col-lg-2  col-sm-2">
                                            <select class="form-control input-design" name="cover_type" id="coverType">
                                                <option value="" disabled selected>Select</option>
                                                @foreach($covertypesData as $cover)
                                                <option value="{{ $cover['id'] }}" {{ (isset($eventName['cover_type']) && $eventName['cover_type'] == $cover['id']) ? 'selected' : '' }}>{{ $cover['name'] }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                        <label for="media_print"
                                            class="col-md-2 col-lg-2  col-sm-2 col-form-label fontweight">Media
                                            Print</label>
                                        <div class="col-md-2 col-lg-2  col-sm-2">
                                            <select class="form-control input-design" name="media_print" id="mediaPrint">
                                                <option value="" disabled selected>Select</option>

                                                @foreach($mediaprintsData as $media)
                                                <option value="{{ $media['id'] }}" {{ (isset($eventName['media_print']) && $eventName['media_print'] == $media['id']) ? 'selected' : '' }}>{{ $media['name'] }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                        <label for="no_of_sheets"
                                            class="mb-2 col-md-2 mt-3 col-lg-2  col-sm-2 col-form-label fontweight mb-3">No.
                                            of
                                            Sheets
                                        </label>
                                        <div class="mb-2 col-md-2 mt-3 col-lg-2  col-sm-2 mb-3">
                                            <input type="text" name="no_of_sheets" class="form-control input-design validate-numeric" id="no_of_sheets"
                                                placeholder="No. of Sheets" value="{{ $eventName['no_of_sheets'] ?? '' }}">
                                        </div>
                                        <label for="photo_print_no"
                                            class="mb-2 col-md-2 mt-3 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Photo
                                            Per Sheet</label>
                                        <div class="mb-2 col-md-2 mt-3 col-lg-2  col-sm-2 mb-3">
                                            <input type="text" name="photo_print_no" class="form-control input-design validate-numeric" id="photo_print_no"
                                                placeholder="Photo Per Sheet" value="{{ $eventName['photo_print_no'] ?? '' }}">
                                        </div>

                                        <label for="no_of_photos"
                                            class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">No.
                                            of
                                            Photos</label>
                                        <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                            <input type="text" name="no_of_photos" class="form-control input-design validate-numeric" id="no_of_photos"
                                                placeholder="No. of Photos" value="{{ $eventName['no_of_photos'] ?? '' }}">
                                        </div>


                                        <label for="photo_print_size"
                                            class="col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Photo
                                            Print Size</label>
                                        <div class="col-md-2 col-lg-2  col-sm-2 mb-3">
                                            <select class="form-control input-design" name="photo_print_size" id="photo_print_size">
                                                <option value="" disabled selected>Select</option>
                                                @foreach($photoprint_sizeData as $photo)
                                                <option value="{{ $photo['id'] }}" {{ (isset($eventName['photo_print_size']) && $eventName['photo_print_size'] == $photo['id']) ? 'selected' : '' }}>{{ $photo['name'] }}</option>
                                                @endforeach


                                            </select>
                                        </div>
                                        <label for="post_prodction_remarks"
                                            class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Remarks</label>
                                        <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                            <input type="text" name="post_prodction_remarks" class="form-control input-design" id="post_prodction_remarks"
                                                placeholder="Remarks" value="{{ $eventName['post_prodction_remarks'] ?? '' }}">
                                        </div>
                                     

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
                    </div>
                    @endif

                    @if(!($isEditMode))
                    @if($showCeremonySection || $isAddMode)
                    {{-- Ceremony sections content --}}
                    <!-- CEREMONY + SERVICES COMBINED CARD -->
                    <div id="ceremonyServicesContainer">
                        @php $ceremonyIndex = 0; @endphp

                        <!-- Hidden IDs -->
                        @if (!empty($eventCeremony))
                        <input type="hidden" id="eventIdHidden" name="event_id" value="{{ $eventCeremony['event_id'] }}">
                        <input type="hidden" id="ceremony_no" name="ceremony_no" value="{{ $eventCeremony['ceremony_no'] ?? $max_ceremony_id }}">
                        <input type="hidden" name="customer_id" value="{{ $eventCeremony['customer_id'] }}">
                        <input type="hidden" name="company_id" value="{{ $eventCeremony['company_id'] ?? $company_id }}">
                        @else
                        <input type="hidden" id="event_id" name="event_id" value="{{ $eventName['event_id'] ?? $max_event_id }}">
                        <input type="hidden" id="ceremony_no" name="ceremony_no" value="{{ $max_ceremony_id }}">
                        <input type="hidden" name="customer_id" id="customer_id" value="{{ $eventName['customer_id'] ?? '' }}">
                        <input type="hidden" name="company_id" value="{{ $company_id }}">
                        @endif

                        <!-- First Ceremony + Services Block -->
                        <div class="card mb-4 ceremony-services-block" data-ceremony-index="{{ $ceremonyIndex }}">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mt-2 mb-2 header-title fontweight">Ceremony & Services : 1</h5>
                                <div>
                                    <label class="mb-0 fontweight">Ceremony No: {{ $max_ceremony_id }}</label>
                                    <button type="button" class="btn btn-sm btn-outline-danger ms-2 removeBlockBtn d-none">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                <!-- Ceremony Section -->
                                <div class="table-responsive mb-3">
                                    <table class="table table-bordered table-sm align-middle">
                                        <thead class="table-dark">
                                            <tr>
                                                <th style="width: 30%; min-width: 200px;">Ceremony Name</th>
                                                <th style="width: 6%; min-width: 100px;">Start Date</th>
                                                <th style="width: 6%; min-width: 100px;">End Date</th>
                                                <th style="width: 6%; min-width: 80px;">Start Time</th>
                                                <th style="width: 6%; min-width: 80px;">End Time</th>
                                                <th style="width: 20%;">Ceremony Venue</th>
                                                <th style="width: 13%;">Google Location</th>
                                                <th style="width: 13%;">Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                @if(!empty($eventCeremony['ceremony']))
                                                <td>
                                                    <select style="width: 30%; min-width: 200px;" class="form-control form-control-sm input-design" name="ceremony_name[{{ $ceremonyIndex }}]" id="ceremonyDropdown">
                                                        <option value="" disabled selected>Select</option>
                                                        <option value="{{ $eventCeremony['ceremony']['id'] }}" selected>
                                                            {{ $eventCeremony['ceremony']['name'] }}
                                                        </option>
                                                    </select>
                                                </td>
                                                @else
                                                <td>
                                                    <select style="width: 30%; min-width: 200px;" class="form-control input-design" name="ceremony_name[{{ $ceremonyIndex }}]" id="ceremonyDropdown">
                                                        <option value="" disabled selected>Select</option>
                                                    </select>
                                                </td>
                                                @endif
                                                <td><input type="date" name="ceremony_start_date[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" value="{{ $eventCeremony['ceremony_start_date'] ?? '' }}"></td>
                                                <td><input type="date" name="ceremony_end_date[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" value="{{ $eventCeremony['ceremony_end_date'] ?? '' }}"></td>
                                                <td><input type="time" name="ceremony_start_time[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" value="{{ $eventCeremony['ceremony_start_time'] ?? '' }}"></td>
                                                <td><input type="time" name="ceremony_end_time[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" value="{{ $eventCeremony['ceremony_end_time'] ?? '' }}"></td>
                                                <td><textarea name="ceremony_venue[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" rows="1">{{ $eventCeremony['ceremony_venue'] ?? '' }}</textarea></td>
                                                <td><input type="text" name="ceremony_location[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" value="{{ $eventCeremony['ceremony_location'] ?? '' }}"></td>
                                                <td><textarea name="ceremony_remark[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" rows="1">{{ $eventCeremony['ceremony_remark'] ?? '' }}</textarea></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Compact Services Section -->
                                <h6 class="mb-2">Select Services :</h6>
                                <div class="row g-2">
                                    <!-- Replace your current service section with this -->
                                    @foreach($servicesData as $service)

                                    @php
                                    $serviceId = $service['id'];
                                    $serviceName = $service['name'];
                                    $isChecked = false;

                                    if (!empty($eventCeremony['services'])) {
                                    foreach ($eventCeremony['services'] as $selectedService) {
                                    if ($selectedService['booking_for_name'] === $serviceName) {
                                    $isChecked = true;
                                    break;
                                    }
                                    }
                                    }

                                    // Case 2: Check if service exists in qtys
                                    if (!$isChecked && isset($eventCeremony['qtys'][$serviceId])) {
                                    $isChecked = true;
                                    }

                                    // Get qty if available
                                    $qty = $eventCeremony['qtys'][$serviceId] ?? null;

                                    @endphp


                                    <div class="col-md-3 col-sm-6">
                                        <div class="border rounded p-2 d-flex align-items-center small">
                                            <input type="checkbox"
                                                class="form-check-input me-2 service-checkbox"
                                                name="service_booking_for[{{ $ceremonyIndex }}][]"
                                                value="{{ $service['id'] }}"
                                                data-name="{{ $service['name'] }}"
                                                data-serviceid="{{ $service['id'] }}" {{ $isChecked ? 'checked' : '' }}>
                                            <label class="mb-0 flex-grow-1">{{ $service['name'] }} </label>

                                            <input type="number"
                                                name="qty[{{ $ceremonyIndex }}][{{ $service['id'] }}]"
                                                class="form-control form-control-sm  qty-input" style="width: 50px; min-width: 60px; margin-left: 5px;"
                                                min="1"
                                                placeholder="Qty">



                                            <!-- Hidden service name -->
                                            <input type="hidden"
                                                name="booking_for_name[{{ $ceremonyIndex }}][{{ $service['id'] }}]"
                                                value="{{ $service['name'] }}"
                                                class="service-name-input">
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add Button -->
                    @if(empty($eventName))
                    <div class="text-end">
                        <button type="button" id="addBlockBtn" class="btn btn-sm btn-outline-success"><i class="fa fa-add"></i></button>
                    </div>
                    @endif
                    @endif
                    @endif



                    <!-- FOr Edit mOde -->
                    @if($isEditMode)
                    @if($showCeremonySection || $isAddMode)
                    {{-- Ceremony sections content --}}

                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mt-2 mb-2">Ceremony Details :</h5>
                            <label for="event_id" class="mb-0 fontweight">Ceremony No: {{ $max_ceremony_id }}</label>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 col-lg-12  col-sm-12 mb-3 ">
                                    <div class="container-design ">
                                        @if (!empty($eventCeremony))
                                        @php $ceremonyData = $eventCeremony;
                                        @endphp
                                        
                                          <input type="hidden" name="old_ceremony_name" value="{{ $ceremonyData['ceremony']['name'] }}">
                                        <input type="hidden" name="ceremony_id[]" value="{{ $eventCeremony['ceremony_id'] }}">


                                        <input type="hidden" id="eventIdHidden" name="event_id" value="{{$eventCeremony['event_id']}}">
                                        <input type="hidden" name="customer_id" id="" value="{{$eventCeremony['customer_id']}}">
                                        <input type="hidden" name="company_id" id="" value="{{$company_id}}">


                                        <div class="row align-items-center px-3">
                                            <input type="hidden" name="ceremony_no" class="form-control input-design" id="ceremony_no"
                                                placeholder="Ceremony No." value="{{ $max_ceremony_id }}" readonly>

                                            <label for="ceremony_name"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony Name</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                <select class="form-control input-design" name="ceremony_name" id="ceremonyDropdown">
                                                    <option value="" disabled selected>Select</option>
                                                    <option value="{{ $ceremonyData['ceremony']['id'] ?? '' }}" selected>
                                                        {{ $ceremonyData['ceremony']['name'] ?? 'Select' }}
                                                    </option>
                                                </select>
                                            </div>

                                            <label for="ceremony_start_date"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                Start Date
                                            </label>
                                            <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                <input type="date" name="ceremony_start_date" class="form-control input-design" id="ceremony_start_date"
                                                    placeholder="Ceremony Start Date" value="{{ $eventCeremony['ceremony_start_date'] ?? '' }}">
                                            </div>
                                            <label for="ceremony_end_date"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                End
                                                Date</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                <input type="date" name="ceremony_end_date" class="form-control input-design" id="ceremony_end_date"
                                                    placeholder="Ceremony End Date" value="{{ $eventCeremony['ceremony_end_date'] ?? '' }}">
                                            </div>

                                            <label for="ceremony_start_time"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                Start
                                                Time</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                <input type="time" name="ceremony_start_time" class="form-control input-design" id="ceremony_start_time"
                                                    placeholder="Ceremony Start Time" value="{{ $eventCeremony['ceremony_start_time'] ?? '' }}">
                                            </div>
                                            <label for="ceremony_end_time"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                End
                                                Time</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                <input type="time" name="ceremony_end_time" class="form-control input-design"
                                                    id="ceremony_end_time" placeholder="Ceremony End Time" value="{{ $eventCeremony['ceremony_end_time'] ?? '' }}">
                                            </div>

                                            <label for="ceremony_venue"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                Venue</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3">
                                                <textarea name="ceremony_venue"
                                                    class="form-control input-design" id="ceremony_venue" rows="1" cols="15"
                                                    placeholder="Ceremony Venue">{{ $eventCeremony['ceremony_venue'] ?? '' }}</textarea>

                                            </div>
                                            <label for="ceremony_location"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight ">Google
                                                Location</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3">
                                                <input type="text" name="ceremony_location" class="form-control input-design" id="ceremony_location"
                                                    placeholder="Google Location" value="{{ $eventCeremony['ceremony_location'] ?? '' }}">
                                            </div>
                                            <label for="ceremony_remark"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                Remark</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3">
                                                <textarea name="ceremony_remark"
                                                    class="form-control input-design" id="ceremony_remark" rows="1" cols="15"
                                                    placeholder="Ceremony Remark">{{ $eventCeremony['ceremony_remark'] ?? '' }}</textarea>
                                            </div>
                                        </div>

                                        @else
                                        <div class="row align-items-center px-3">

                                            <input type="hidden" name="ceremony_no" class="form-control input-design" id="ceremony_no"
                                                placeholder="Ceremony No." value="{{$max_ceremony_id}}" readonly>

                                            <label for="ceremony_name"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony Name</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                <select class="form-control input-design" name="ceremony_name" id="ceremonyDropdown">
                                                    <option value="" disabled selected>Select</option>

                                                </select>
                                            </div>

                                            <label for="ceremony_start_date"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                Start Date
                                            </label>
                                            <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                <input type="date" name="ceremony_start_date" class="form-control input-design" id="ceremony_start_date"
                                                    placeholder="Ceremony Start Date">
                                            </div>
                                            <label for="ceremony_end_date"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                End
                                                Date</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                <input type="date" name="ceremony_end_date" class="form-control input-design" id="ceremony_end_date"
                                                    placeholder="Ceremony End Date">
                                            </div>

                                            <label for="ceremony_start_time"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                Start
                                                Time</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                <input type="time" name="ceremony_start_time" class="form-control input-design" id="ceremony_start_time"
                                                    placeholder="Ceremony Start Time">
                                            </div>
                                            <label for="ceremony_end_time"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                End
                                                Time</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                <input type="time" name="ceremony_end_time" class="form-control input-design"
                                                    id="ceremony_end_time" placeholder="Ceremony End Time">
                                            </div>

                                            <label for="ceremony_venue"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                Venue</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3">
                                                <textarea name="ceremony_venue"
                                                    class="form-control input-design" id="ceremony_venue" rows="1" cols="15"
                                                    placeholder="Ceremony Venue"></textarea>

                                            </div>
                                            <label for="ceremony_location"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight ">Google
                                                Location</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3">
                                                <input type="text" name="ceremony_location" class="form-control input-design" id="ceremony_location"
                                                    placeholder="Google Location">
                                            </div>
                                            <label for="ceremony_remark"
                                                class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                Remark</label>
                                            <div class="col-md-2 col-lg-2  col-sm-3">
                                                <textarea name="ceremony_remark"
                                                    class="form-control input-design" id="ceremony_remark" rows="1" cols="15"
                                                    placeholder="Ceremony Remark"></textarea>
                                            </div>

                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- NEW+++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mt-2 mb-2">Services :</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 col-lg-12 col-sm-12 mb-3">
                                    <div class="container-design">
                                        <div class="row p-3 align-items-center">
                                            <div class="row">
                                                @foreach($servicesData as $service)
                                                @php
                                                $serviceId = $service['id'];
                                                $serviceName = $service['name'];
                                                $isChecked = false;

                                                if (!empty($eventCeremony['services'])) {
                                                foreach ($eventCeremony['services'] as $selectedService) {
                                                if ($selectedService['booking_for_name'] === $serviceName) {
                                                $isChecked = true;
                                                break;
                                                }
                                                }
                                                }

                                                // Case 2: Check if service exists in qtys
                                                if (!$isChecked && isset($eventCeremony['qtys'][$serviceId])) {
                                                $isChecked = true;
                                                }

                                                // Get qty if available
                                                $qty = $eventCeremony['qtys'][$serviceId] ?? null;

                                                @endphp

                                                <div class="col-md-3 mb-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input service-checkbox"
                                                            type="checkbox"
                                                            name="service_booking_for[]"
                                                            id="service_{{ $serviceId }}"
                                                            value="{{ $serviceId }}"
                                                            data-name="{{ $serviceName }}"
                                                            {{ $isChecked ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="service_{{ $serviceId }}">
                                                            {{ $serviceName }} @if($qty !== null) ({{ $qty }}) @endif
                                                        </label>


                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>


                                        </div>

                                        <div class="row" id="dynamicServiceBlocks">

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endif
                    @endif
                    <!-- FOr Edit mOde -->

                    <div class="d-flex align-items-center justify-content-center mt-2">

                        @if(!empty($eventName))
                        <button type="submit" name="action" value="save" class="btn btn-primary btn-sm btn-style">Update </button>
                        @else
                        <!-- <button type="submit" name="action" value="saveAddNew" class="btn btn-outline-dark btn-sm me-2"
                            style="border-radius: 10px;">Save & Add New</button> -->
                        <button type="submit" name="action" value="save" class="btn btn-primary btn-sm btn-style">Submit </button>
                        @endif
                    </div>

                </form>
            </div>
        </div>

        <!-- NEW+++++++++++++++++++++++++++++++++++++++++++++++++++ -->

    </div>
</div>

<script>
    const invoiceTotalBill = @json($invoiceAmt['totalBill'] ?? 0);
    const customerPaymentTotalAdv = @json($customerPaymentAmt['totalAdv'] ?? 0);
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Wait a brief moment to ensure all DOM elements are loaded
        setTimeout(function() {
            const container = document.getElementById('ceremonyServicesContainer');
            const addButton = document.getElementById('addBlockBtn');

            // Check if elements exist before proceeding
            if (!container || !addButton) {
                console.error('Required elements not found');
                return;
            }

            let ceremonyCounter = 1;

            // Function to initialize a ceremony block with proper indexing
            function initializeCeremonyBlock(block, index) {
                if (!block) return;

                // Update header title
                const headerTitle = block.querySelector('.header-title');
                if (headerTitle) {
                    headerTitle.innerHTML = `Ceremony & Services : <span class="ceremony-counter">${index + 1}</span>`;
                }

                // Update all input names with the correct index
                const inputs = block.querySelectorAll('[name]');
                if (inputs) {
                    inputs.forEach(input => {
                        const name = input.getAttribute('name');
                        if (name) {
                            // Handle different input types
                            if (name.includes('ceremony_name')) {
                                input.setAttribute('name', `ceremony_name[${index}]`);
                            } else if (name.includes('ceremony_start_date')) {
                                input.setAttribute('name', `ceremony_start_date[${index}]`);
                            } else if (name.includes('ceremony_end_date')) {
                                input.setAttribute('name', `ceremony_end_date[${index}]`);
                            } else if (name.includes('ceremony_start_time')) {
                                input.setAttribute('name', `ceremony_start_time[${index}]`);
                            } else if (name.includes('ceremony_end_time')) {
                                input.setAttribute('name', `ceremony_end_time[${index}]`);
                            } else if (name.includes('ceremony_venue')) {
                                input.setAttribute('name', `ceremony_venue[${index}]`);
                            } else if (name.includes('ceremony_location')) {
                                input.setAttribute('name', `ceremony_location[${index}]`);
                            } else if (name.includes('ceremony_remark')) {
                                input.setAttribute('name', `ceremony_remark[${index}]`);
                            } else if (name.includes('service_booking_for')) {
                                input.setAttribute('name', `service_booking_for[${index}][]`);
                            } else if (name.includes('qty')) {
                                const matches = input.getAttribute('name').match(/\[(\d+)\]$/);
                                if (matches && matches[1]) {
                                    const serviceId = matches[1];
                                    input.setAttribute('name', `qty[${index}][${serviceId}]`);
                                }
                            } else if (name.includes('booking_for_name')) {
                                const matches = input.getAttribute('name').match(/\[(\d+)\]$/);
                                if (matches && matches[1]) {
                                    const serviceId = matches[1];
                                    input.setAttribute('name', `booking_for_name[${index}][${serviceId}]`);
                                }
                            }
                        }
                    });
                }

                // Initialize service checkboxes
                initializeServiceCheckboxes(block);
            }

            // Function to initialize service checkboxes
            function initializeServiceCheckboxes(block) {
                if (!block) return;

                const checkboxes = block.querySelectorAll('.service-checkbox');
                if (checkboxes) {
                    checkboxes.forEach(checkbox => {
                        checkbox.addEventListener('change', function() {
                            const serviceItem = this.closest('.d-flex');
                            if (serviceItem) {
                                const qtyInput = serviceItem.querySelector('.qty-input');
                                if (qtyInput) {
                                    if (this.checked) {
                                        qtyInput.removeAttribute('disabled');
                                        if (!qtyInput.value) {
                                            qtyInput.value = 1;
                                        }
                                    } else {
                                        qtyInput.setAttribute('disabled', true);
                                        qtyInput.value = '';
                                    }
                                }
                            }
                        });
                    });
                }
            }

            // ---------------- Add Ceremony Block ----------------
            addButton.addEventListener('click', function() {
                ceremonyCounter++;
                const firstBlock = container.querySelector('.ceremony-services-block');
                if (!firstBlock) return;

                const newBlock = firstBlock.cloneNode(true);

                // Set new index
                const newIndex = ceremonyCounter - 1;
                newBlock.setAttribute('data-ceremony-index', newIndex);

                // Reset inputs
                const inputs = newBlock.querySelectorAll('input, textarea, select');
                if (inputs) {
                    inputs.forEach(input => {
                        if (input.type === 'checkbox' || input.type === 'radio') {
                            input.checked = false;
                        } else if (input.type === 'number' || input.type === 'date' || input.type === 'time' ||
                            input.tagName === 'TEXTAREA' || input.tagName === 'SELECT') {
                            input.value = '';
                            if (input.type === 'number') {
                                input.setAttribute('disabled', true);
                            }
                        } else if (input.type === 'text') {
                            input.value = '';
                        }
                    });
                }

                // Show remove button
                const removeBtn = newBlock.querySelector('.removeBlockBtn');
                if (removeBtn) removeBtn.classList.remove('d-none');

                // Initialize the new block
                initializeCeremonyBlock(newBlock, newIndex);

                container.appendChild(newBlock);
            });

            // ---------------- Remove Ceremony Block ----------------
            container.addEventListener('click', function(e) {
                if (e.target.classList.contains('removeBlockBtn') || e.target.closest('.removeBlockBtn')) {
                    const blocks = container.querySelectorAll('.ceremony-services-block');
                    if (blocks && blocks.length > 1) {
                        const targetBlock = e.target.closest('.ceremony-services-block');
                        if (targetBlock) {
                            targetBlock.remove();
                            // Re-index all blocks
                            const remainingBlocks = container.querySelectorAll('.ceremony-services-block');
                            if (remainingBlocks) {
                                remainingBlocks.forEach((block, index) => {
                                    initializeCeremonyBlock(block, index);
                                });
                            }
                            ceremonyCounter--;
                        }
                    } else {
                        alert("At least one ceremony block is required.");
                    }
                }
            });

            // Initialize the first block
            const firstBlock = container.querySelector('.ceremony-services-block');
            if (firstBlock) {
                initializeCeremonyBlock(firstBlock, 0);
            }
        }, 100); // Small delay to ensure DOM is fully loaded
    });
</script>


<!-- JS -->
<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>

<script>
    const eventIdSelect = document.getElementById('eventId');
    const ceremonyDropdown = document.getElementById('ceremonyDropdown');

    async function fetchCeremoniesByEventId(eventId) {
        if (!eventId) return;
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        fetch(`${API_BASE_URL}/ceremonies/getCeremonyByEventId/${eventId}`, {
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
            })
            .then(response => response.json())
            .then(data => {
                ceremonyDropdown.innerHTML = '';

                if (!data || data.length === 0) {
                    const option = document.createElement('option');
                    option.textContent = 'No ceremonies available';
                    option.disabled = true;
                    option.selected = true;
                    ceremonyDropdown.appendChild(option);
                    return;
                }

                const placeholderOption = document.createElement('option');
                placeholderOption.textContent = 'Select';
                placeholderOption.disabled = true;
                placeholderOption.selected = true;
                ceremonyDropdown.appendChild(placeholderOption);

                data.forEach(ceremony => {
                    const option = document.createElement('option');
                    option.value = ceremony.id;
                    option.textContent = ceremony.name || 'No ceremonies available';

                    if (selectedCeremonies.includes(String(ceremony.id)) || selectedCeremonies.includes(Number(ceremony.id))) {
                        option.selected = true;
                    }

                    ceremonyDropdown.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error fetching ceremonies:', error);
            });
    }

    // Event trigger
    eventIdSelect.addEventListener('change', function() {
        const selectedEventId = this.value;
        fetchCeremoniesByEventId(selectedEventId);
    });

    // Auto-trigger if in edit mode and event is pre-selected
    window.addEventListener('DOMContentLoaded', function() {
        const selectedEventId = eventIdSelect.value;
        if (selectedEventId) {
            fetchCeremoniesByEventId(selectedEventId);
        }
    });
</script>

<script>
    const selectedCeremonies = @json($selectedCeremonies ?? []);
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const eventName = document.getElementById('eventId');
        const eventForRow = document.getElementById('showEventFor');
        const brideNameRow = document.getElementById('showBrideName');
        const groomNameRow = document.getElementById('showGroomName');

        if (!eventName || !eventForRow || !brideNameRow || !groomNameRow) return;

        function toggleBrideGroomFields() {
            const selectedOption = eventName.options[eventName.selectedIndex];
            const selectedText = selectedOption.text.trim().toLowerCase();

            if (selectedText === 'anniversary shoots') {
                eventForRow.style.display = 'none';
                brideNameRow.style.display = '';
                groomNameRow.style.display = '';
            } else {
                eventForRow.style.display = '';
                brideNameRow.style.display = 'none';
                groomNameRow.style.display = 'none';
            }
        }

        eventName.addEventListener('change', toggleBrideGroomFields);

        toggleBrideGroomFields();
    });


    document.getElementById('advanced_taken').addEventListener('input', calculateBalance);
    document.getElementById('bill_amount').addEventListener('input', calculateBalance);
    document.getElementById('discount').addEventListener('input', calculateBalance);

    function calculateBalance() {
        const bill = parseFloat(document.getElementById('bill_amount').value) || 0;
        const advance = parseFloat(document.getElementById('advanced_taken').value) || 0;
        const discount = parseFloat(document.getElementById('discount').value) || 0;

        const balance = bill - (advance + discount);
        document.getElementById('balance_amount').value = balance >= 0 ? balance.toFixed(2) : '';
    }
</script>

<script>
    const eventName = @json($eventName ?? null);
    const eventCeremony = @json($eventCeremony ?? null);

    let eventId = null;

    if (eventName && eventName.id) {
        eventId = eventName.id;

    } else if (eventCeremony && eventCeremony.tblevent_id) {
        eventId = eventCeremony.tblevent_id;

    }
</script>


<script>
    const addMoreEventsBaseUrl = "{{ url('/api/eventData/add-more-events') }}/";
    let isSubmitting = false;

    const isEdit = eventId !== null;

    document.getElementById('eventCeremonyForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        // Prevent multiple submissions
        if (isSubmitting) {
            console.log('Form is already being submitted, ignoring...');
            return;
        }

        isSubmitting = true;
        const submitButtons = document.querySelectorAll('button[type="submit"]');
        submitButtons.forEach(btn => {
            btn.disabled = true;
            btn.innerHTML = btn.innerHTML.includes('Loading') ? btn.innerHTML : btn.innerHTML + ' <span class="spinner-border spinner-border-sm" role="status"></span>';
        });

        try {
            const form = e.target;
            const formData = new FormData(form);
            const submitter = e.submitter;
            const action = submitter ? submitter.value : null;

            const billAmountEl = document.getElementById('bill_amount');
            const discountEl = document.getElementById('discount');

            const billAmount = parseFloat(billAmountEl?.value || 0);
            const discount = parseFloat(discountEl?.value || 0);

            const totalbill = billAmount - discount;

            // Validation check
            if (isEdit && (totalbill < invoiceTotalBill && totalbill < customerPaymentTotalAdv)) {
                await Swal.fire({
                    title: 'Validation Error',
                    text: `The total bill (${totalbill.toFixed(2)}) cannot exceed the invoice total bill (${invoiceTotalBill.toFixed(2)}) or customer payment advance (${customerPaymentTotalAdv.toFixed(2)}).`,
                    icon: 'error',
                    allowOutsideClick: false
                });
                resetSubmissionState(submitButtons);
                return;
            }

            const confirm = await Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to submit the form?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, submit it!',
                cancelButtonText: 'Cancel',
                allowOutsideClick: false,
                allowEscapeKey: false
            });


            // Add this before the fetch call
            console.log("Form Data:");
            for (let [key, value] of formData.entries()) {
                console.log(`${key}:`, value);
            }

            if (!confirm.isConfirmed) {
                resetSubmissionState(submitButtons);
                return;
            }

            formData.delete('_token');
            if (isEdit) {
                formData.append('_method', 'PUT');
            }


            const jwtToken = await fetchJwtToken();
            if (!jwtToken) {
                resetSubmissionState(submitButtons);
                return;
            }

            const url = isEdit ?
                `${API_BASE_URL}/event-ceremony/${eventId}` :
                `${API_BASE_URL}/event-ceremony`;

            // Add timeout to prevent hanging requests
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: formData,
                signal: controller.signal
            });

            clearTimeout(timeoutId);
            const result = await response.json();

            if (response.ok) {
                const lastInsertedId = result.last_inserted_event_id;
                const displayedEventId = document.getElementById('event_id')?.value;
                const displayedCeremonyId = document.getElementById('ceremony_no')?.value;

                // Success Alert
                await Swal.fire({
                    title: 'Success!',
                    html: isEdit ?
                        `Your record has been successfully updated.` : `Your record has been successfully created.<br>
                         <strong>Event ID:</strong> <span style="color:blue;">${displayedEventId || '-'}</span><br>
                         <strong>Ceremony ID:</strong> <span style="color:blue;">${displayedCeremonyId || '-'}</span>`,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });

                // Redirect handling
                if (isEdit) {
                    setTimeout(() => {
                        window.location.href = addMoreEventsBaseUrl + eventId;
                    }, 1000);
                } else {
                    const crewConfirm = await Swal.fire({
                        title: 'Assign Crew?',
                        text: "Do you want to assign the crew right now?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, assign now',
                        cancelButtonText: 'No, later',
                        allowOutsideClick: false
                    });

                    if (crewConfirm.isConfirmed) {
                        window.location.href = `/api/eventData/view-events/${lastInsertedId}`;
                    } else {
                        form.reset();
                        window.location.href = "{{ url('/api/event/show') }}";
                    }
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
                    title: 'Validation Errors',
                    html: errorHtml,
                    icon: 'warning',
                    allowOutsideClick: false
                });
                resetSubmissionState(submitButtons);
            } else {
                await Swal.fire('Error!', result.message, 'error');
                resetSubmissionState(submitButtons);
            }
        } catch (error) {
            console.error('Submission error:', error);
            if (error.name === 'AbortError') {
                await Swal.fire('Error!', 'Request timed out. Please try again.', 'error');
            } else {
                await Swal.fire('Error!', error.message || 'An unexpected error occurred', 'error');
            }
            resetSubmissionState(submitButtons);
        }
    });

    // Helper function to reset submission state
    function resetSubmissionState(submitButtons) {
        isSubmitting = false;
        submitButtons.forEach(btn => {
            btn.disabled = false;
            // Remove loading spinner
            const spinner = btn.querySelector('.spinner-border');
            if (spinner) {
                spinner.remove();
            }
        });
    }

    // Optional: Add beforeunload event to warn about unsaved changes
    let formChanged = false;
    document.getElementById('eventCeremonyForm').addEventListener('input', function() {
        formChanged = true;
    });

    window.addEventListener('beforeunload', function(e) {
        if (formChanged && !isSubmitting) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
</script>


<script>
    window.crewsData = @json($crewsData);
    window.cameraTypesData = @json($cameraTypesData);
    window.oldServices = @json($eventCeremony['services'] ?? []);
    window.qtyMap = @json($eventCeremony['qtys'] ?? []);
</script>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        const eventId = document.getElementById('eventIdHidden').value;
        if (eventId) {
            fetchCeremoniesByEventId(eventId);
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
                        $('#customerEventNotFoundMsg').show();
                    } else {
                        $('#customerEventNotFoundMsg').hide();
                    }
                },
                select: function(event, ui) {
                    autofillCustomerFields(ui.item.data);
                    return false;
                }
            });
        }

        // Bind autocomplete to all fields
        bindAutocomplete('#customer_display_id', 'customer_id', c => `${c.customer_id} - ${c.customer_name}`);
        bindAutocomplete('#customer_name', 'customer_name', c => `${c.customer_name} (${c.customer_id})`);
        bindAutocomplete('#customer_phone', 'mobile_no', c => `${c.mobile_no} - ${c.customer_name}`);
        bindAutocomplete('#customer_email', 'customer_email', c => `${c.customer_email} - ${c.customer_name}`);

        const customerIdFromDb = parseInt("{{ $eventName['customer_id'] ?? 0 }}");

        if (customerIdFromDb) {
            const match = customersList.find(c => c.id === customerIdFromDb);
            if (match) {
                autofillCustomerFields(match);
            } else {
                $('#customerEventNotFoundMsg').show();
            }
        }

    });
</script>


<!-- Footer Start -->
@endsection
<!-- Footer End -->