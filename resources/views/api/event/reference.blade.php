<!-- header Start -->
@extends('api.layout.app')
@section('content')

<style>
    .is-invalid {
        border-color: #dc3545;
    }
</style>

<style>
    /* Apply styles only to this specific table */
    .quotation-ceremony-table th,
    .quotation-ceremony-table td {
        vertical-align: top;
    }

    /* Prevent wrapping for Ceremony Name column */
    .quotation-ceremony-table td:nth-child(1),
    .quotation-ceremony-table th:nth-child(1) {
        white-space: nowrap;
    }

    /* Allow wrapping only in Services (with Qty) column */
    .quotation-ceremony-table td:nth-child(2),
    .quotation-ceremony-table th:nth-child(2) {
        word-break: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    }

    /* Optional: prevent horizontal scroll in the modal */
    #quotationDetailsModal .table-responsive {
        overflow-x: hidden;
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

            <div class="col-md-4 text-center fw-semibold heading-color">
                Please <a href="{{ route('api.customer.index') }}" class="text-decoration-none">create</a> / select customer master
            </div>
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
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-2 mb-md-0">Customer Details & Post Production Preferences :</h5>

                            @if(!empty($enquiry['enquiry_id']))
                            <div class="d-flex align-items-center me-3">
                                <label for="event_id" class="mb-0 fontweight">Enquiry ID:</label>
                                <span class="ms-2">
                                    {{ $enquiry['enquiry_id'] ?? '—' }}
                                </span>

                                <a href="javascript:void(0);"
                                    class="ms-2 view-enquiry-ceremony-details"
                                    title="View Enquiry">
                                    <i class="fa fa-eye text-primary" style="cursor: pointer;"></i>
                                </a>



                                <div class="modal fade" id="enquiryDetailsModal" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content p-3">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Enquiry Ceremony Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="table-responsive">
                                                    <div class="row">
                                                        <!-- Ceremonies Table -->
                                                        <div class="col-md-12">
                                                            <h6>Ceremonies</h6>
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Name</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="ceremonyTableBody" style="font-size: 14px;">
                                                                    @if (!empty($enquiry['getEnquiryCeremony']))
                                                                    @foreach ($enquiry['getEnquiryCeremony'] as $ceremony)
                                                                    <tr>
                                                                        <td>{{ $ceremony['ceremony']['name'] ?? '—' }}</td>
                                                                    </tr>
                                                                    @endforeach
                                                                    @else
                                                                    <tr>
                                                                        <td colspan="2" class="text-center text-muted">No ceremony data available.</td>
                                                                    </tr>
                                                                    @endif
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="d-flex align-items-center me-3">
                                <label for="event_id" class="mb-0 fontweight">Quotation ID:</label>
                                <span class="ms-2">
                                    {{ $quotations['q_id'] ?? '' }}
                                </span>
                                <a href="javascript:void(0);"
                                    class="ms-2 view-quotation-ceremony-details"
                                    title="View Enquiry">
                                    <i class="fa fa-eye text-primary" style="cursor: pointer;"></i>
                                </a>

                                <div class="modal fade" id="quotationDetailsModal" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content p-3">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Quotation Ceremony Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="table-responsive">
                                                    <div class="row">
                                                        @php
                                                        $groupedCeremonies = [];

                                                        foreach ($quotations['getQuotationCeremony'] ?? [] as $item) {
                                                        $ceremonyName = $item['ceremony']['name'] ?? 'Unknown Ceremony';
                                                        $serviceName = $item['servicesData']['name'] ?? 'Unnamed Service';
                                                        $qty = $item['qty'] ?? 1;

                                                        if (!isset($groupedCeremonies[$ceremonyName])) {
                                                        $groupedCeremonies[$ceremonyName] = [];
                                                        }

                                                        $groupedCeremonies[$ceremonyName][] = "{$serviceName} ({$qty})";
                                                        }
                                                        @endphp


                                                        <!-- Ceremonies Table -->
                                                        <div class="col-md-12">
                                                            <h6>Ceremonies</h6>
                                                            <table class="table table-bordered quotation-ceremony-table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Ceremony Name</th>
                                                                        <th>Services (with Qty)</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @forelse ($groupedCeremonies as $ceremony => $services)
                                                                    <tr>
                                                                        <td>{{ $ceremony }}</td>
                                                                        <td>{{ implode(', ', $services) }}</td>
                                                                    </tr>
                                                                    @empty
                                                                    <tr>
                                                                        <td colspan="2" class="text-center text-muted">No ceremony data available.</td>
                                                                    </tr>
                                                                    @endforelse
                                                                </tbody>
                                                            </table>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            @endif



                            <div class="d-flex align-items-center">
                                <label for="event_id" class="mb-0 fontweight">Event ID:</label>
                                <span class="ms-2">{{ $max_event_id ?? '—' }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 col-lg-12  col-sm-12 mb-3 ">
                                    <div class="container-design">
                                        <div class="row">
                                            <input type="hidden" name="company_id" id="" value="{{$company_id}}">


                                            <!-- Column 1 -->
                                            <div class="col-md-4">
                                                <div class="mb-3 row align-items-center">
                                                    <label for="customer_id" class="col-sm-6 col-form-label fontweight">Customer ID*</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design"
                                                            name="customer_display_id"
                                                            value="{{ $enquiry['customer']['customer_id'] ?? ($quotations['customer']['customer_id'] ?? '') }}"
                                                            id="customer_display_id" placeholder="Customer ID" required>
                                                        <!-- Hidden field for actual customer ID -->
                                                        <input type="hidden" name="enquiry_id" id="enquiry_id"
                                                            value="{{ $enquiry['id'] ?? '' }}">
                                                        <input type="hidden" name="quotation_id" id="quotation_id"
                                                            value="{{ $quotations['id'] ?? '' }}">
                                                        <input type="hidden" name="customer_id" id="customer_id"
                                                            value="{{ $eventName['customer_id'] ?? $quotations['customer']['id'] ?? ($enquiry['customer']['id'] ?? '') }}">
                                                    </div>

                                                    <small id="customerEventNotFoundMsg" class="text-danger" style="display: none;">
                                                        Customer not found.
                                                    </small>
                                                </div>

                                                <div class="mb-3 row align-items-center">
                                                    <label for="customer_phone" class="col-sm-6 col-form-label fontweight">Mobile No.*</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design validate-numeric" name="customer_phone" id="customer_phone" placeholder=" Mobile No." value="{{ $enquiry['customer']['mobile_no'] ?? ($quotations['customer']['mobile_no'] ?? '') }}" maxlength="10" minlength="10" required>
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

                                                <input type="hidden" class="form-control input-design" name="event_id" id="event_id" placeholder="Event ID*" value="{{ $eventName['event_id'] ?? $max_event_id }}">

                                                <div class="mb-3 row align-items-center">
                                                    <label for="customer_name" class="col-sm-6 col-form-label fontweight">Customer Name*</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design" name="customer_name" id="customer_name" placeholder="Customer Name*" value="{{ $enquiry['customer']['customer_name'] ?? ($quotations['customer']['customer_name'] ?? '') }}" required>
                                                    </div>
                                                </div>

                                                <div class="mb-3 row align-items-center" id="eventName">
                                                    <label for="event_name" class="col-sm-6 col-form-label fontweight">Event Name*</label>
                                                    <div class="col-sm-6">
                                                        <select class="form-control input-design" name="event_name" id="eventId" required>
                                                            <option value="" disabled selected>Select</option>
                                                            @foreach($eventData as $events)
                                                            <option value="{{ $events['id'] }}"
                                                                @if( (isset($enquiry['event_id']) && $enquiry['event_id']==$events['id']) ||
                                                                (isset($quotations['eventName']['id']) && $quotations['eventName']['id']==$events['id'])
                                                                )
                                                                selected
                                                                @endif>
                                                                {{ $events['name'] }}
                                                            </option>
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
                                                            id="eventStatus" placeholder="Customer Mobile No." value="Booked" disabled>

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
                                                        <input type="text" class="form-control input-design validate-numeric" name="bill_amount" id="bill_amount" placeholder="Bill Amount" value="{{ $eventName['bill_amount'] ?? ($quotations['charges'] ?? '' )}}" required>
                                                    </div>
                                                </div>

                                                <div class="mb-3 row align-items-center">
                                                    <label for="advanced_taken" class="col-sm-5 col-form-label fontweight">Advance</label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control input-design validate-numeric" name="advanced_taken" id="advanced_taken"
                                                            value="{{ $eventName['advanced_taken'] ?? '0'}}"
                                                            placeholder="Advance"

                                                            @if(!$isAdmin && (!in_array('10.1', $menuIds) || !empty($eventName))) readonly @endif>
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
                                                        <input type="text" class="form-control input-design validate-numeric" name="balance_amount" id="balance_amount" placeholder="Balance Amount" value="{{ $eventName['bill_amount'] ?? ($quotations['charges'] ?? '' )}}">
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
                                            {{ $index === 0 ? 'checked' : '' }}>

                                        <label class="form-check-label fw-semibold" for="quotationAddressRadio{{ $index }}">
                                            {{ $address['address_title'] ?? ''}}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>



                            @php
                            $hasPostProduction = (
                            (!empty($quotations['album_type'] ?? null)) ||
                            (!empty($quotations['no_of_sheets'] ?? null)) ||
                            (!empty($quotations['photo_print_no'] ?? null)) ||
                            (!empty($quotations['media_print'] ?? null)) ||
                            (!empty($quotations['no_of_photos'] ?? null)) ||
                            (!empty($quotations['cover_type'] ?? null)) ||
                            (!empty($quotations['photo_print_size'] ?? null)) ||
                            (!empty($quotations['post_production_remarks'] ?? null))
                            );
                            @endphp

                            <div class="row">
                                <div class="col-md-12 col-lg-12  col-sm-12 mb-3 ">
                                    <div class="container-design ">
                                        <div class="p-3 pb-0">
                                            <input class="pointer form-check-input custom-checkbox"
                                                type="checkbox" value="option1" id="preference1"
                                                {{ $hasPostProduction ? 'checked' : '' }}>
                                            <label class="form-check-label fs-5 mx-2 fw-bold fontweight">
                                                Post Production Preferences
                                            </label>
                                        </div>
                                        <div class="row align-items-center px-3" id="postProductionPrefer"
                                            style="display: {{ (isset($quotations['album_type']) && !empty($quotations['album_type'])) ? 'flex' : 'none' }};">
                                            {{-- Album Type --}}
                                            <label for="album_type" class="mt-3 col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Album Type</label>
                                            <div class="mt-3 col-md-2 col-lg-2 col-sm-2">
                                                <select class="form-control input-design" name="album_type" id="albumType">
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach($albumtypesData as $album)
                                                    <option value="{{ $album['id'] }}" {{ ($quotations['albumType']['id'] ?? '') == $album['id'] ? 'selected' : '' }}>
                                                        {{ $album['name'] }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            
                                                      <label for="post_prodction_album"
                                            class="mt-3 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight">No. of Albums</label>
                                        <div class="mt-3 col-md-2 col-lg-2  col-sm-2">
                                            <input type="text" name="no_of_albums" class="form-control input-design" id="no_of_albums"
                                                placeholder="No. of Albums" value="{{ $quotations['no_of_albums'] ?? '' }}">
                                        </div>
                                            
                                            {{-- Cover Type --}}
                                            <label for="cover_type" class="mt-3 col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Cover Type</label>
                                            <div class="col-md-2 col-lg-2 col-sm-2 mt-3">
                                                <select class="form-control input-design" name="cover_type" id="coverType">
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach($covertypesData as $cover)
                                                    <option value="{{ $cover['id'] }}" {{ ($quotations['cover_type'] ?? '') == $cover['id'] ? 'selected' : '' }}>
                                                        {{ $cover['name'] }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            {{-- Media Print --}}
                                            <label for="media_print" class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight ">Media Print</label>
                                            <div class="col-md-2 col-lg-2 col-sm-2">
                                                <select class="form-control input-design" name="media_print" id="mediaPrint">
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach($mediaprintsData as $media)
                                                    <option value="{{ $media['id'] }}" {{ ($quotations['media_print'] ?? '') == $media['id'] ? 'selected' : '' }}>
                                                        {{ $media['name'] }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            {{-- No of Sheets --}}
                                            <label for="no_of_sheets" class="mb-2 col-md-2 mt-3 col-lg-2 col-sm-2 col-form-label fontweight mb-3">No. of Sheets</label>
                                            <div class="mb-2 col-md-2 mt-3 col-lg-2 col-sm-2 mb-3">
                                                <input type="text" name="no_of_sheets" class="form-control input-design validate-numeric" id="no_of_sheets"
                                                    placeholder="No. of Sheets" value="{{ $quotations['no_of_sheets'] ?? '' }}">
                                            </div>

                                            {{-- Photo Print No --}}
                                            <label for="photo_print_no" class="mb-2 col-md-2 mt-3 col-lg-2 col-sm-2 col-form-label fontweight mb-3">Photo Print No.</label>
                                            <div class="mb-2 col-md-2 mt-3 col-lg-2 col-sm-2 mb-3">
                                                <input type="text" name="photo_print_no" class="form-control input-design validate-numeric" id="photo_print_no"
                                                    placeholder="Photo Per Sheet" value="{{ $quotations['photo_print_no'] ?? '' }}">
                                            </div>

                                            {{-- No of Photos --}}
                                            <label for="no_of_photos" class="mb-2 col-md-2 col-lg-2 col-sm-2 col-form-label fontweight mb-3">No. of Photos</label>
                                            <div class="mb-2 col-md-2 col-lg-2 col-sm-2 mb-3">
                                                <input type="text" name="no_of_photos" class="form-control input-design validate-numeric" id="no_of_photos"
                                                    placeholder="No. of Photos" value="{{ $quotations['no_of_photos'] ?? '' }}">
                                            </div>


                                            {{-- Photo Print Size --}}
                                            <label for="photo_print_size" class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight mb-3">Photo Print Size</label>
                                            <div class="col-md-2 col-lg-2 col-sm-2 mb-3">
                                                <select class="form-control input-design" name="photo_print_size" id="photo_print_size">
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach($photoprint_sizeData as $photo)
                                                    <option value="{{ $photo['id'] }}" {{ ($quotations['photo_print_size'] ?? '') == $photo['id'] ? 'selected' : '' }}>
                                                        {{ $photo['name'] }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            {{-- Remarks --}}
                                            <label for="post_production_remarks" class="mb-2 col-md-2 col-lg-2 col-sm-2 col-form-label fontweight mb-3">Remarks</label>
                                            <div class="mb-2 col-md-2 col-lg-2 col-sm-2 mb-3">
                                                <input type="text" name="post_production_remarks" class="form-control input-design" id="post_production_remarks"
                                                    placeholder="Remarks" value="{{ $quotations['post_production_remarks'] ?? '' }}">
                                            </div>
                                       
                                            <label for="highlight"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Highlight</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="highlight" class="form-control input-design" id="highlight"
                                                    placeholder="Highlight" value="{{ $quotations['highlight'] ?? '' }}">
                                            </div>

                                            <label for="teaser"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Teaser</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="teaser" class="form-control input-design" id="teaser"
                                                    placeholder="Teaser" value="{{ $quotations['teaser'] ?? '' }}">
                                            </div>

                                            <label for="full_movie"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Full Movie</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="full_movie" class="form-control input-design" id="full_movie"
                                                    placeholder="Full Movie" value="{{ $quotations['full_movie'] ?? '' }}">
                                            </div>

                                            <label for="reel"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Reel</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="reel" class="form-control input-design" id="reel"
                                                    placeholder="Reel" value="{{ $quotations['reel'] ?? '' }}">
                                            </div>

                                            <label for="e_invitation_card"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">E Invitation Card</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="e_invitation_card" class="form-control input-design" id="e_invitation_card"
                                                    placeholder="E Invitation Card" value="{{ $quotations['e_invitation_card'] ?? '' }}">
                                            </div>

                                            <label for="pen_drive"
                                                class="mb-2 col-md-2 col-lg-2  col-sm-2 col-form-label fontweight mb-3">Pen Drive</label>
                                            <div class="mb-2 col-md-2 col-lg-2  col-sm-2 mb-3">
                                                <input type="text" name="pen_drive" class="form-control input-design validate-numeric" id="pen_drive"
                                                    placeholder="Pen Drive" value="{{ $quotations['pen_drive'] ?? '' }}">
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Ceremony sections content --}}
                    <!-- CEREMONY + SERVICES COMBINED CARD -->
                    {{-- Ceremony sections content --}}
                    <!-- CEREMONY + SERVICES COMBINED CARD -->
                    <div id="ceremonyServicesContainer">
                       @php
                        $ceremonyIndex = 0;

                        $ceremonies = !empty($quotations['getQuotationCeremony'])
                        ? $quotations['getQuotationCeremony']
                        : ($enquiry['getEnquiryCeremony'] ?? []);

                        // Group ceremonies by name and collect all services for each ceremony
                        $groupedCeremonies = [];
                        foreach ($ceremonies as $ceremonyData) {
                        $ceremonyName = $ceremonyData['ceremony']['name'] ?? '';
                        $ceremonyId = $ceremonyData['ceremony']['id'] ?? '';

                        if (!isset($groupedCeremonies[$ceremonyName])) {
                        $groupedCeremonies[$ceremonyName] = [
                        'ceremony_id' => $ceremonyId,
                        'ceremony_no' => $ceremonyData['ceremony_no'] ?? $max_ceremony_id,
                        'services' => [],
                        'dates' => []
                        ];
                        }

                        // Collect services for this ceremony
                        $serviceIds = isset($ceremonyData['services'])
                        ? (is_array($ceremonyData['services'])
                        ? $ceremonyData['services']
                        : explode(',', $ceremonyData['services']))
                        : [];

                        // FIX: Get quantity from the correct location - same as in modal code
                        $quantity = $ceremonyData['qty'] ?? 1;

                        foreach ($serviceIds as $serviceId) {
                        if ($serviceId && !in_array($serviceId, array_keys($groupedCeremonies[$ceremonyName]['services']))) {
                        $groupedCeremonies[$ceremonyName]['services'][$serviceId] = [
                        'qty' => $quantity,
                        'checked' => true
                        ];
                        }
                        }

                        // Collect date information (use first occurrence)
                        if (empty($groupedCeremonies[$ceremonyName]['dates'])) {
                        $groupedCeremonies[$ceremonyName]['dates'] = [
                        'start_date' => $ceremonyData['ceremony_start_date'] ?? '',
                        'end_date' => $ceremonyData['ceremony_end_date'] ?? '',
                        'start_time' => $ceremonyData['ceremony_start_time'] ?? '',
                        'end_time' => $ceremonyData['ceremony_end_time'] ?? '',
                        'venue' => $ceremonyData['ceremony_venue'] ?? '',
                        'location' => $ceremonyData['ceremony_location'] ?? '',
                        'remark' => $ceremonyData['ceremony_remark'] ?? ''
                        ];
                        }
                        }
                        @endphp

                        <!-- Hidden IDs -->
                        <input type="hidden" id="event_id" name="event_id" value="{{ $eventName['event_id'] ?? $max_event_id }}">
                        <input type="hidden" id="ceremony_no" name="ceremony_no" value="{{ $max_ceremony_id }}">
                        <input type="hidden" name="company_id" value="{{ $company_id }}">

                        @forelse($groupedCeremonies as $ceremonyName => $ceremonyData)
                        <div class="card mb-4 ceremony-services-block" data-ceremony-index="{{ $ceremonyIndex }}" data-ceremony-name="{{ $ceremonyName }}">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mt-2 mb-2 header-title fontweight">Ceremony & Services : {{ $ceremonyIndex + 1 }} - {{ $ceremonyName }}</h5>
                                <div>
                                    <label class="mb-0 fontweight">Ceremony No: {{ $ceremonyData['ceremony_no'] }}</label>
                                    <button type="button" class="btn btn-sm btn-outline-danger ms-2 removeBlockBtn {{ $ceremonyIndex == 0 ? 'd-none' : '' }}">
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
                                                <td>
                                                    <select style="width: 100%; min-width: 200px;" class="form-control form-control-sm input-design ceremony-dropdown" name="ceremony_name[{{ $ceremonyIndex }}]">
                                                        <option value="" disabled selected>Select</option>
                                                        @if(!empty($ceremonyData['ceremony_id']))
                                                        <option value="{{ $ceremonyData['ceremony_id'] }}" selected>
                                                            {{ $ceremonyName }}
                                                        </option>
                                                        @endif
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="date" name="ceremony_start_date[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" value="{{ $ceremonyData['dates']['start_date'] ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="date" name="ceremony_end_date[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" value="{{ $ceremonyData['dates']['end_date'] ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="time" name="ceremony_start_time[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" value="{{ $ceremonyData['dates']['start_time'] ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="time" name="ceremony_end_time[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" value="{{ $ceremonyData['dates']['end_time'] ?? '' }}">
                                                </td>
                                                <td>
                                                    <textarea name="ceremony_venue[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" rows="1">{{ $ceremonyData['dates']['venue'] ?? '' }}</textarea>
                                                </td>
                                                <td>
                                                    <input type="text" name="ceremony_location[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" value="{{ $ceremonyData['dates']['location'] ?? '' }}">
                                                </td>
                                                <td>
                                                    <textarea name="ceremony_remark[{{ $ceremonyIndex }}]" class="form-control form-control-sm input-design" rows="1">{{ $ceremonyData['dates']['remark'] ?? '' }}</textarea>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Compact Services Section -->
                                <h6 class="mb-2">Select Services :</h6>
                                <div class="row g-2">
                                    @foreach($servicesData as $service)
                                    @php
                                    $serviceId = $service['id'];
                                    $serviceName = $service['name'];
                                    $isChecked = isset($ceremonyData['services'][$serviceId]);
                                    $qty = $isChecked ? $ceremonyData['services'][$serviceId]['qty'] : '';
                                    @endphp
                                    <div class="col-md-3 col-sm-6">
                                        <div class="border rounded p-2 d-flex align-items-center small">
                                            <input type="checkbox"
                                                class="form-check-input me-2 service-checkbox"
                                                name="service_booking_for[{{ $ceremonyIndex }}][]"
                                                value="{{ $serviceId }}"
                                                data-name="{{ $serviceName }}"
                                                data-serviceid="{{ $serviceId }}"
                                                {{ $isChecked ? 'checked' : '' }}>
                                            <label class="mb-0 flex-grow-1">{{ $serviceName }}</label>
                                            <input type="number"
                                                name="qty[{{ $ceremonyIndex }}][{{ $serviceId }}]"
                                                class="form-control form-control-sm qty-input"
                                                style="width: 50px; min-width: 60px; margin-left: 5px;"
                                                min="1"
                                                placeholder="Qty"
                                                value="{{ $qty }}"
                                                {{ $isChecked ? '' : 'disabled' }}>
                                            <!-- Hidden service name -->
                                            <input type="hidden"
                                                name="booking_for_name[{{ $ceremonyIndex }}][{{ $serviceId }}]"
                                                value="{{ $isChecked ? $serviceName : '' }}"
                                                class="service-name-input">
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @php
                        $ceremonyIndex++;
                        @endphp
                        @empty
                        <!-- Empty state - show one empty ceremony block -->
                        <div class="card mb-4 ceremony-services-block" data-ceremony-index="0">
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
                                                <td>
                                                    <select style="width: 100%; min-width: 200px;" class="form-control form-control-sm input-design ceremony-dropdown" name="ceremony_name[0]">
                                                        <option value="" disabled selected>Select</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="date" name="ceremony_start_date[0]" class="form-control form-control-sm input-design">
                                                </td>
                                                <td>
                                                    <input type="date" name="ceremony_end_date[0]" class="form-control form-control-sm input-design">
                                                </td>
                                                <td>
                                                    <input type="time" name="ceremony_start_time[0]" class="form-control form-control-sm input-design">
                                                </td>
                                                <td>
                                                    <input type="time" name="ceremony_end_time[0]" class="form-control form-control-sm input-design">
                                                </td>
                                                <td>
                                                    <textarea name="ceremony_venue[0]" class="form-control form-control-sm input-design" rows="1"></textarea>
                                                </td>
                                                <td>
                                                    <input type="text" name="ceremony_location[0]" class="form-control form-control-sm input-design">
                                                </td>
                                                <td>
                                                    <textarea name="ceremony_remark[0]" class="form-control form-control-sm input-design" rows="1"></textarea>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Compact Services Section -->
                                <h6 class="mb-2">Select Services :</h6>
                                <div class="row g-2">
                                    @foreach($servicesData as $service)
                                    <div class="col-md-3 col-sm-6">
                                        <div class="border rounded p-2 d-flex align-items-center small">
                                            <input type="checkbox"
                                                class="form-check-input me-2 service-checkbox"
                                                name="service_booking_for[0][]"
                                                value="{{ $service['id'] }}"
                                                data-name="{{ $service['name'] }}"
                                                data-serviceid="{{ $service['id'] }}">
                                            <label class="mb-0 flex-grow-1">{{ $service['name'] }}</label>
                                            <input type="number"
                                                name="qty[0][{{ $service['id'] }}]"
                                                class="form-control form-control-sm qty-input"
                                                style="width: 50px; min-width: 60px; margin-left: 5px;"
                                                min="1"
                                                placeholder="Qty"
                                                disabled>
                                            <!-- Hidden service name -->
                                            <input type="hidden"
                                                name="booking_for_name[0][{{ $service['id'] }}]"
                                                value=""
                                                class="service-name-input">
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforelse
                    </div>
            </div>
        </div>
    </div>
    <!-- Add Button -->
    @if(empty($eventName))
    <div class="text-end">
        <button type="button" id="addBlockBtn" class="btn btn-sm btn-outline-success mt-2"><i class="fa fa-add"></i></button>
    </div>
    @endif


    <div class="d-flex align-items-center justify-content-center mt-2">
        <!-- @if(!isset($eventName))
                        <button type="submit" name="action" value="saveAddNew" class="btn btn-outline-dark btn-sm me-2"
                            style="border-radius: 10px;">Save & Add New</button>
                        @else
                        @endif -->

        <button type="submit" name="action" value="save" class="btn btn-primary btn-sm btn-style">{{ isset($eventName) ? 'Update' : 'Submit' }} </button>
    </div>
    </form>
</div>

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

            let ceremonyCounter = document.querySelectorAll('.ceremony-services-block').length;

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
                                const matches = name.match(/\[(\d+)\]\[(\d+)\]$/);
                                if (matches && matches[1] && matches[2]) {
                                    const serviceId = matches[2];
                                    input.setAttribute('name', `qty[${index}][${serviceId}]`);
                                }
                            } else if (name.includes('booking_for_name')) {
                                const matches = name.match(/\[(\d+)\]\[(\d+)\]$/);
                                if (matches && matches[1] && matches[2]) {
                                    const serviceId = matches[2];
                                    input.setAttribute('name', `booking_for_name[${index}][${serviceId}]`);
                                    // Set the value based on the associated checkbox's data-name
                                    const serviceItem = input.closest('.d-flex');
                                    const checkbox = serviceItem ? serviceItem.querySelector(`.service-checkbox[data-serviceid="${serviceId}"]`) : null;
                                    if (checkbox && checkbox.checked) {
                                        input.value = checkbox.getAttribute('data-name');
                                    } else {
                                        input.value = '';
                                    }
                                }
                            }
                        }
                    });
                }

                // Initialize service checkboxes
                initializeServiceCheckboxes(block, index);
            }

            // Function to initialize service checkboxes
            function initializeServiceCheckboxes(block, index) {
                if (!block) return;

                const checkboxes = block.querySelectorAll('.service-checkbox');
                if (checkboxes) {
                    checkboxes.forEach(checkbox => {
                        checkbox.addEventListener('change', function() {
                            const serviceItem = this.closest('.d-flex');
                            if (serviceItem) {
                                const qtyInput = serviceItem.querySelector('.qty-input');
                                const serviceNameInput = serviceItem.querySelector('.service-name-input');
                                if (qtyInput && serviceNameInput) {
                                    if (this.checked) {
                                        qtyInput.removeAttribute('disabled');
                                        if (!qtyInput.value) qtyInput.value = 1;
                                        serviceNameInput.value = this.getAttribute('data-name');
                                    } else {
                                        qtyInput.setAttribute('disabled', true);
                                        qtyInput.value = '';
                                        serviceNameInput.value = '';
                                    }
                                }
                            }
                        });

                        // Initial state
                        const serviceItem = checkbox.closest('.d-flex');
                        const qtyInput = serviceItem ? serviceItem.querySelector('.qty-input') : null;
                        const serviceNameInput = serviceItem ? serviceItem.querySelector('.service-name-input') : null;
                        if (qtyInput && serviceNameInput) {
                            if (!checkbox.checked) {
                                qtyInput.setAttribute('disabled', true);
                                qtyInput.value = '';
                                serviceNameInput.value = '';
                            } else {
                                qtyInput.removeAttribute('disabled');
                                if (!qtyInput.value) qtyInput.value = 1;
                                serviceNameInput.value = checkbox.getAttribute('data-name');
                            }
                        }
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
                            if (input.classList.contains('qty-input')) {
                                input.setAttribute('disabled', true);
                            }
                        } else if (input.type === 'text' && !input.classList.contains('service-name-input')) {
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

                // Populate the new ceremony dropdown
                const eventIdSelect = document.getElementById('eventId');
                if (eventIdSelect.value) {
                    fetchCeremoniesByEventId(eventIdSelect.value);
                }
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

            // Initialize all existing blocks
            const blocks = container.querySelectorAll('.ceremony-services-block');
            blocks.forEach((block, index) => {
                initializeCeremonyBlock(block, index);
            });
        }, 100); // Small delay to ensure DOM is fully loaded
    });
</script>

<!-- JS -->
<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>

<script>
    // const eventIdSelect = document.getElementById('eventId');
    // const ceremonyDropdown = document.getElementById('ceremonyDropdown');

    // async function fetchCeremoniesByEventId(eventId) {
    //     if (!eventId) return;
    //     const jwtToken = await fetchJwtToken();
    //     if (!jwtToken) return;

    //     fetch(`${API_BASE_URL}/ceremonies/getCeremonyByEventId/${eventId}`, {
    //             headers: {
    //                 'Authorization': 'Bearer ' + jwtToken,
    //                 'Accept': 'application/json',
    //                 'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
    //             },
    //         })
    //         .then(response => response.json())
    //         .then(data => {
    //             ceremonyDropdown.innerHTML = '';

    //             if (!data || data.length === 0) {
    //                 const option = document.createElement('option');
    //                 option.textContent = 'No ceremonies available';
    //                 option.disabled = true;
    //                 option.selected = true;
    //                 ceremonyDropdown.appendChild(option);
    //                 return;
    //             }

    //             const placeholderOption = document.createElement('option');
    //             placeholderOption.textContent = 'Select';
    //             placeholderOption.disabled = true;
    //             ceremonyDropdown.appendChild(placeholderOption);

    //             data.forEach(ceremony => {
    //                 const option = document.createElement('option');
    //                 option.value = ceremony.id;
    //                 option.textContent = ceremony.name;

    //                 if (selectedCeremonies.includes(String(ceremony.id)) || selectedCeremonies.includes(Number(ceremony.id))) {
    //                     option.selected = true;
    //                 }

    //                 ceremonyDropdown.appendChild(option);
    //             });
    //         })
    //         .catch(error => {
    //             console.error('Error fetching ceremonies:', error);
    //         });
    // }

    // // Event trigger
    // eventIdSelect.addEventListener('change', function() {
    //     const selectedEventId = this.value;
    //     fetchCeremoniesByEventId(selectedEventId);
    // });

    // // Auto-trigger if in edit mode and event is pre-selected
    // window.addEventListener('DOMContentLoaded', function() {
    //     const selectedEventId = eventIdSelect.value;
    //     if (selectedEventId) {
    //         fetchCeremoniesByEventId(selectedEventId);
    //     }
    // });
    const eventIdSelect = document.getElementById('eventId');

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
                const dropdowns = document.querySelectorAll('.ceremony-dropdown');
                dropdowns.forEach(dropdown => {
                    const currentValue = dropdown.value;
                    dropdown.innerHTML = '';
                    const placeholderOption = document.createElement('option');
                    placeholderOption.value = '';
                    placeholderOption.textContent = 'Select';
                    placeholderOption.disabled = true;
                    placeholderOption.selected = true;
                    dropdown.appendChild(placeholderOption);

                    if (!data || data.length === 0) {
                        const option = document.createElement('option');
                        option.textContent = 'No ceremonies available';
                        option.disabled = true;
                        dropdown.appendChild(option);
                        return;
                    }

                    data.forEach(ceremony => {
                        const option = document.createElement('option');
                        option.value = ceremony.id;
                        option.textContent = ceremony.name;
                        if (option.value === currentValue) {
                            option.selected = true;
                        }
                        dropdown.appendChild(option);
                    });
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
    const selectedCeremonies = [
        @if(!empty($quotations['getQuotationCeremony']))
        @foreach($quotations['getQuotationCeremony'] as $ceremonyData)
        '{{ $ceremonyData->ceremony->id ?? "" }}',
        @endforeach
        @endif
    ];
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

    document.getElementById('eventCeremonyForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const submitter = e.submitter;
        const action = submitter ? submitter.value : null;
        const isEdit = eventId !== null;


        // First show confirmation dialog
        const confirmation = await Swal.fire({
            title: isEdit ? 'Update Event' : 'Create Event',
            text: isEdit ? 'Are you sure you want to update this event?' : 'Are you sure you want to create this new event?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, proceed',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        });

        if (!confirmation.isConfirmed) {
            return; // Exit if user cancels
        }

        // Get and disable submit button
        const submitBtn = submitter;
        if (submitBtn) {
            submitBtn.disabled = true;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                ${isEdit ? 'Updating...' : 'Saving...'}
            `;
        }

        try {
            formData.delete('_token');
            if (isEdit) {
                formData.append('_method', 'PUT');
            }

            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('Authentication required');

            const url = isEdit ?
                `${API_BASE_URL}/event-ceremony/${eventId}` :
                `${API_BASE_URL}/event-ceremony`;

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${jwtToken}`,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: formData
            });

            const result = await response.json();

            if (response.ok) {
                const lastInsertedId = result.last_inserted_event_id;
                // ✅ First show success
                // ✅ First show success
                await Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: result.message,
                    timer: 1200,
                    showConfirmButton: false
                });

                // ✅ Then ask to assign crew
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
                    if (isEdit) {
                        window.location.href = addMoreEventsBaseUrl + eventId;
                    } else if (action === 'saveAddNew') {
                        window.location.href = addMoreEventsBaseUrl + result.last_inserted_event_id;
                    } else {
                        form.reset();
                        window.location.href = '/api/event/show';
                    }
                }

            } else if (response.status === 422) {
                let errorMessages = '';
                for (const field in result.errors) {
                    errorMessages += `• ${result.errors[field][0]}\n`;
                }
                await Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: errorMessages,
                    confirmButtonText: 'OK'
                });
            } else {
                throw new Error(result.message || 'Request failed');
            }
        } catch (error) {
            console.error('Submission error:', error);
            await Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'An unexpected error occurred',
                confirmButtonText: 'OK'
            });
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = isEdit ? 'Update' : 'Submit';
            }
        }
    });
</script>

<script>
    window.crewsData = @json($crewsData);
    window.cameraTypesData = @json($cameraTypesData);
</script>


<script>
    window.oldServices = @json($eventCeremony['services'] ?? []);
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
            console.log('jhdsjdsf', match);
            if (match) {
                autofillCustomerFields(match);
            } else {
                $('#customerEventNotFoundMsg').show();
            }
        }

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.view-enquiry-ceremony-details').forEach(function(button) {
            button.addEventListener('click', function() {
                var modal = new bootstrap.Modal(document.getElementById('enquiryDetailsModal'));
                modal.show();
            });
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.view-quotation-ceremony-details').forEach(function(button) {
            button.addEventListener('click', function() {
                var modal = new bootstrap.Modal(document.getElementById('quotationDetailsModal'));
                modal.show();
            });
        });
    });
</script>



<!-- Footer Start -->
@endsection
<!-- Footer End -->