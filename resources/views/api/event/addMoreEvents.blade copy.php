<!-- header Start -->
@extends('api.layout.app')
@section('content')

<style>
    .is-invalid {
        border-color: #dc3545;
    }
</style>
<!-- header End -->
<!-- [ Main Content ] start -->

<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-lg-12  col-sm-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Event Booking</li>
                    <li class="breadcrumb-item" aria-current="page">Add More Events</li>
                </ul>
            </div>
            @include('api.layout.alerts')
        </div>
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Add More Events</h5>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-lg-12  col-sm-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <div class="card-body">
                    <form id="ceremonyForm" enctype="multipart/form-data">
                        @csrf


                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <h5 class="mb-0">Customer Details & Post Production Preferences:</h5>
                                </div>
                                <div class="d-flex gap-2">


                                    <!-- Edit Icon Button -->
                                    <button type="button"
                                        class="btn btn-sm btn-outline-warning edit-option"
                                        title="Edit"
                                        data-id="{{ $eventData['event_id'] ?? '' }}"
                                        data-url="{{ url('/api/event/' . $eventData['id'] ?? '') }}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                </div>

                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12  col-sm-12 mb-3 ">
                                        <div class="container-design">

                                            <div class="row align-items-center px-3">
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2 col-sm-3 col-form-label fontweight">Customer
                                                    ID :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['customer']['customer_id'] ?? '—'}}</span>
                                                </div>
                                                <input type="hidden" id="tableEventId" name="tblevent_id" value="{{$eventData['id']}}">
                                                <input type="hidden" id="eventIdHidden" name="event_id" value="{{$eventData['event_name']['id']}}">
                                                <input type="hidden" id="customerId" name="customer_id" value="{{$eventData['customer_id']}}">
                                                <input type="hidden" id="companyId" name="company_id" value="{{$eventData['company_id']}}">
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Event
                                                    ID :
                                                </label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['event_id'] ?? '—'}}</span>
                                                </div>
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Bill
                                                    Amount :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['bill_amount'] ?? '—'}}</span>
                                                </div>
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Customer
                                                    Name :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['customer']['customer_name'] ?? '—'}}</span>
                                                </div>
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Event
                                                    Name :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['event_name']['name'] ?? '—'}}</span>
                                                </div>
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Advance :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['advanced_taken'] ?? '—'}}</span>
                                                </div>
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Phone
                                                    No. :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['customer']['mobile_no'] ?? '—'}}</span>
                                                </div>
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Event
                                                    For :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['event_for'] ?? '—'}}</span>
                                                </div>
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Discount :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['discount'] ?? '—'}}</span>
                                                </div>
                                                <label for="name1"
                                                    class="col-md-2  col-lg-2  col-sm-3 col-form-label fontweight">Event
                                                    Status :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['event_status'] ?? '—'}}</span>
                                                </div>
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Remarks :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['remark'] ?? '—'}}</span>
                                                </div>
                                                 <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Balance
                                                    Amount :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['balance_amount'] ?? '—'}}</span>
                                                </div>
                                                <label for="payment_type"
                                                    class="col-md-2 col-lg-2 col-sm-3 col-form-label fontweight">
                                                    Payment Mode :
                                                </label>
                                                <div class="col-md-2 col-lg-2 col-sm-3">
                                                    <span>{{ $eventData['payment_type'] ?? '—' }}</span>
                                                </div>
                                                   <label for="refer_by"
                                                    class="col-md-2 col-lg-2 col-sm-3 col-form-label fontweight">
                                                    Reference By :
                                                </label>
                                                <div class="col-md-2 col-lg-2 col-sm-3">
                                                    <span>{{ $eventData['refer_by'] ?? '—' }}</span>
                                                </div>
                                                <label for="name1"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Remarks :</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$eventData['remark'] ?? '—'}}</span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 col-lg-12  col-sm-12 mb-3 ">
                                        <div class="container-design ">
                                            <div class="p-3 pb-0">
                                                <input class="pointer form-check-input custom-checkbox"
                                                    type="checkbox" value="option1" id="preference1" checked>
                                                <label class="form-check-label fs-5 mx-2 fw-bold fontweight">
                                                    Post Production Preferences
                                                </label>
                                            </div>
                                             @if(
                                            !empty($eventData['album_name']) ||
                                            !empty($eventData['media_print_name']) ||
                                            !empty($eventData['cover_type_name']) ||
                                            !empty($eventData['photo_print_size_name'])
                                            )
                                            <div class="row align-items-center px-3" id="postProductionPrefer">
                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Album Type:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['album_name']['name'] ?? '—' }}</span>
                                                </div>
                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Cover Type:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['cover_type_name']['name'] ?? '—' }}</span>
                                                </div>
                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Media Print:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['media_print_name']['name'] ?? '—' }}</span>
                                                </div>

                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">No. of Sheets:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['no_of_sheets'] ?? '—' }}</span>
                                                </div>
                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Photo Per Sheet.:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['photo_print_no'] ?? '—' }}</span>
                                                </div>

                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">No. of Photos:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['no_of_photos'] ?? '—' }}</span>
                                                </div>
                                               

                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Photo Print Size:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['photo_print_size_name']['name'] ?? '—' }}</span>
                                                </div>
                                                 <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Remarks:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['post_prodction_remarks'] ?? '—' }}</span>
                                                </div>
                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight"></label>
                                                <div class="col-md-2 col-lg-2 col-sm-2"><span></span></div>

                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Highlight:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['highlight'] ?? '—' }}</span>
                                                </div>
                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Teaser:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['teaser'] ?? '—' }}</span>
                                                </div>
                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Full Movie:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['full_movie'] ?? '—' }}</span>
                                                </div>
                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Reel:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['reel'] ?? '—' }}</span>
                                                </div>
                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">E Invitation Card:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['e_invitation_card'] ?? '—' }}</span>
                                                </div>
                                                <label class="col-md-2 col-lg-2 col-sm-2 col-form-label fontweight">Pen Drive:</label>
                                                <div class="col-md-2 col-lg-2 col-sm-2">
                                                    <span>{{ $eventData['pen_drive'] ?? '—' }}</span>
                                                </div>
                                            </div>
                                            @endif
                                         
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @php
                        $ceremonyCount = 0;
                        @endphp

                        @foreach($eventData['get_ceremony_data'] as $ceremonyData)
                        @php

                        $ceremonyCount++;
                        @endphp
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mt-2 mb-2">Ceremony Details & Services :</h5>

                                <div class="d-flex align-items-center">
                                    <label for="event_id" class="mb-0 fontweight">Ceremony
                                        No:</label>
                                    <span class="ms-2">{{$ceremonyData['ceremony_no']}}</span>
                                </div>
                                <div class="d-flex gap-2">
                                    
                                    <!-- Edit Button -->
                                    <button type="button"
                                        class="btn btn-sm btn-outline-warning edit-option"
                                        title="Edit"
                                        data-id="{{ $ceremonyData['ceremony_no'] }}"
                                        data-url="{{ url('/api/event/' . $eventData['id'] . '/' . $ceremonyData['ceremony_name']) }}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                

                                    <!-- Delete Button -->
                                    <!-- <button type="button"
                                        class="btn btn-sm btn-outline-danger delete-option"
                                        title="Delete"
                                        data-id="{{ $eventData['id'] }}"
                                        data-url="{{ url('/api/event/delete/' . $eventData['id']) }}">
                                        <i class="fa fa-trash"></i>
                                    </button> -->
                                </div>
                            </div>


                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12  col-sm-12 mb-3 ">
                                        <div class="container-design ">
                                            <div class="">
                                                <h6 class="fw-bold">Ceremony Details {{ $ceremonyCount }} :</h6>
                                            </div>
                                            <div class="row align-items-center px-3">
                                               
                                                  <label for="ceremony_name"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                    Name</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{ $ceremonyData['ceremony']['name'] ?? '—' }}</span>
                                                </div>


                                                <label for="ceremony_start_date"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                    Start Date
                                                </label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$ceremonyData['ceremony_start_date']}}</span>
                                                </div>
                                                <label for="ceremony_end_date"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                    End
                                                    Date</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$ceremonyData['ceremony_end_date']}}</span>
                                                </div>
                                              
                                                <label for="ceremony_start_time"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                    Start
                                                    Time</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span>{{$ceremonyData['ceremony_start_time']}}</span>
                                                </div>
                                                <label for="ceremony_end_time"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                    End
                                                    Time</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span> {{$ceremonyData['ceremony_end_time']}}</span>
                                                </div>
                                                <label for="ceremony_venue"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                    Venue</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span> {{$ceremonyData['ceremony_venue']}} </span>
                                                </div>
                                                <label for="ceremony_location"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Google
                                                    Location</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span> {{$ceremonyData['ceremony_location']}} </span>
                                                </div>
                                                <label for="ceremony_remark"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight">Ceremony
                                                    Remarks</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3">
                                                    <span> {{$ceremonyData['ceremony_remark']}} </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="row align-items-center mb-2">
                                        <div class="col-md-10">
                                            <div class="d-flex align-items-start">
                                                <h6 class="fw-bold">Services :</h6>
                                                @if (!empty($ceremonyData['service_booking_for_names']) || !empty($ceremonyData['service_qty']))
                                                <div class="ms-4">
                                                    @php
                                                    $serviceIds = explode(',', $ceremonyData['service_booking_for'] ?? '');
                                                    $serviceNames = explode(',', $ceremonyData['service_booking_for_names'] ?? '');
                                                    $quantitiesRaw = $ceremonyData['service_qty'] ?? [];

                                                    $quantities = is_string($quantitiesRaw) ? json_decode($quantitiesRaw, true) : $quantitiesRaw;

                                                    // Fix: Reverse the $serviceNames array to match the actual ID mapping
                                                    $serviceNames = array_map('trim', $serviceNames);
                                                    $serviceNames = array_reverse($serviceNames);
                                                    $serviceMap = [];
                                                    foreach ($serviceIds as $index => $id) {
                                                    $id = trim($id);
                                                    $serviceMap[$id] = $serviceNames[$index] ?? 'Unknown';
                                                    }

                                                    $output = [];
                                                    foreach ($quantities as $serviceId => $qty) {
                                                    $name = $serviceMap[$serviceId] ?? 'Unknown';
                                                    $output[] = $name . " ($qty)";
                                                    }
                                                    @endphp

                                                    @if (!empty($output))
                                                    <span class="ms-3">{{ implode(', ', $output) }}</span>
                                                    @else
                                                    <p class="ms-4 text-muted">No services found for this ceremony.</p>
                                                    @endif

                                                </div>
                                                @else
                                                <p class="ms-4 text-muted">No services found for this ceremony.</p>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mt-3">
                                    <div class="table-responsive">
                                        <table class="table-bordered table-hover responsive fixed-header-table" id="myTable">
                                            <thead class="thead-red">
                                                <tr>
                                                    <!--<th scope="col">Action</th>-->
                                                    <th scope="col">Services</th>
                                                    <th scope="col">Crew Id</th>
                                                    <th scope="col">Crew Name</th>
                                                    <th scope="col">Camera Type</th>
                                                </tr>
                                            </thead>
                                             <tbody>
                                                @if(!empty($ceremonyData['services']) && is_array($ceremonyData['services']))
                                                @php

                                                $validServices = array_filter($ceremonyData['services'], function($service) {
                                                return !empty($service['crew']) || !empty($service['camera_type']);
                                                });
                                                @endphp

                                                @if(count($validServices) > 0)
                                                @foreach($validServices as $service)
                                                <tr>
                                                    <td>{{ $service['booking_for_name'] ?? '—' }}</td>
                                                    <td>{{ $service['crew']['id'] ?? '—' }}</td>
                                                    <td>{{ $service['crew']['crew_name'] ?? '—' }}</td>
                                                    <td>{{ $service['camera_type']['name'] ?? '—' }}</td>
                                                </tr>
                                                @endforeach
                                                @else
                                                <tr>
                                                    <td colspan="5" class="text-center">No Crews available</td>
                                                </tr>
                                                @endif
                                                @else
                                                <tr>
                                                    <td colspan="5" class="text-center">No services available</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @endforeach


                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mt-2 mb-2">Add Ceremony Details :</h5>
                                <label for="event_id" class="mb-0 fontweight">Ceremony No: {{ $max_ceremony_id }}</label>

                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12  col-sm-12 mb-3 ">
                                        <div class="container-design ">

                                            <div class="row align-items-center px-3">
                                                 <input type="hidden" name="ceremony_no" class="form-control input-design" id="ceremony_no"
                                                placeholder="Ceremony No." value="{{ $max_ceremony_id }}" readonly>
                                               
                                                 <label for="ceremony_name"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                    Name</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                    <select class="form-control input-design" name="ceremony_name" id="ceremonyDropdown" >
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
                                                  <label for="ceremony_start_time"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                    Start
                                                    Time</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                    <input type="time" name="ceremony_start_time" class="form-control input-design" id="ceremony_start_time"
                                                        placeholder="Ceremony Start Time">
                                                </div>
                                                 <label for=""
                                                    class="col-md-4 col-lg-4  col-sm-6"></label>
                                                <label for="ceremony_end_date"
                                                    class="col-md-2 col-lg-2  col-sm-3 col-form-label fontweight mb-3">Ceremony
                                                    End
                                                    Date</label>
                                                <div class="col-md-2 col-lg-2  col-sm-3 mb-3">
                                                    <input type="date" name="ceremony_end_date" class="form-control input-design" id="ceremony_end_date"
                                                        placeholder="Ceremony End Date">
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
                                                        class="form-control input-design" id="ceremony_remark" rows="2" cols="15"
                                                        placeholder="Ceremony Remark"></textarea>
                                                </div>
                                            </div>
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

                                                <div class="col-md-10">
                                                    <div class="row">
                                                        @foreach($servicesData as $service)
                                                        <div class="col-md-3 mb-2">
                                                            <div class="form-check">
                                                                <input class="form-check-input service-checkbox"
                                                                    type="checkbox"
                                                                    name="service_booking_for[]"
                                                                    id="service_{{ $service['id'] }}"
                                                                    value="{{ $service['id'] }}"
                                                                    data-name="{{ $service['name'] }}">
                                                                <label class="form-check-label" for="service_{{ $service['id'] }}">
                                                                    {{ $service['name'] }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" id="dynamicServiceBlocks">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- NEW+++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                        <div class="d-flex align-items-center justify-content-center mb-3">
                            <button type="submit" name="submit_action" value="save_add_new" class="btn btn-outline-dark btn-sm me-2"
                                style="border-radius: 10px;">Save & Add New</button>
                            <button type="submit" name="submit_action" value="save" class="btn btn-primary btn-sm btn-style">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>
<script>
    const selectedCeremonies = @json($selectedCeremonies ?? []);
    document.addEventListener('DOMContentLoaded', function() {
        const eventId = document.getElementById('eventIdHidden').value;

        if (eventId) {
            fetchCeremoniesByEventId(eventId);
        }
    });
</script>
<script>
    window.crewsData = @json($crewsData);
    window.cameraTypesData = @json($cameraTypesData);
</script>

<script>
    const addMoreEventsBaseUrl = "{{ url('/api/eventData/add-more-events') }}/";
    document.getElementById('ceremonyForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        console.log('--- Form Data Submitted ---');
        for (let [key, value] of formData.entries()) {
            console.log(`${key}:`, value);
        }

        const confirm = await Swal.fire({
            title: 'Confirm Submission',
            text: 'Are you sure you want to submit this form?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Submit',
            cancelButtonText: 'No, Cancel'
        });
        if (!confirm.isConfirmed) {
            return;
        }



        const eventId = document.getElementById('tableEventId').value;
        const submitter = e.submitter;
        const action = submitter ? submitter.value : null;

        fetch(`${API_BASE_URL}/add-more-ceremony`, {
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
                    swal.fire({
                        title: 'Success',
                        text: result.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    if (action === 'save_add_new') {
                        window.location.href = addMoreEventsBaseUrl + eventId;
                    } else {
                        form.reset();
                        window.location.href = "{{ route('api.events.show') }}";
                    }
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
                    showAlert('error', result.message || 'Something went wrong!');
                }
            })
            .catch(error => {
                showAlert('error', error.message);
            });
    });
</script>


<script>
    $(document).on('click', '.add-ceremony-button', async function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const url = $(this).data('url');

        const confirm = await Swal.fire({
            title: 'Add More Ceremony Details & Services',
            text: `Do you want to add ceremony details for Event ID: ${id}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Add',
            cancelButtonText: 'Cancel'
        });

        if (confirm.isConfirmed) {
            window.location.href = url;
        }
    });


    $(document).on('click', '.delete-option', async function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const url = $(this).data('url');

        const confirm = await Swal.fire({
            title: 'Delete Ceremony',
            text: `Are you sure you want to delete Ceremony ID: ${id}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        });

        if (confirm.isConfirmed) {
            fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + globalJwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    }
                })
                .then(async response => {
                    const result = await response.json();

                    if (response.ok) {
                        showAlert('success', result.message);
                        // Optionally, you can remove the deleted ceremony from the DOM
                    } else {
                        showAlert('error', result.message || 'Something went wrong!');
                    }
                })
                .catch(error => {
                    showAlert('error', error.message);
                });
        }
    });
</script>



<!-- Footer Start -->
@endsection
<!-- Footer End -->