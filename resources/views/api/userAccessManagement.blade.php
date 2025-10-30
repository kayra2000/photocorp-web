<!-- header Start -->

@extends('api.layout.app')
@section('content')

<!-- Your dashboard content goes here -->

<!-- [ Main Content ] start -->

<!-- [ breadcrumb ] start -->
<div class="page-header">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12">
        <ul class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

          <li class="breadcrumb-item" aria-current="page">{{$breadcrumbTitle}}</li>
        </ul>
      </div>
    </div>

    @include('api.layout.alerts')

    <div class="row">
      <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
          <div class="card second-card mb-0">
            <div class="card-body">
              <form method="POST" id="userAccessForm">
                @csrf

                <input type="hidden" name="company_id" value="{{$company_id}}">
                <input type="hidden" name="user_id" value="{{$user_id}}">

                @php
                $menuIds = explode(',', $userAccessDetails['menu_id'] ?? '');
                @endphp

                <!-- Module Access Section -->
                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Dashboard</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="1"
                        {{ in_array('1', $menuIds) ? 'checked' : '' }}>
                    </div>
                  </div>
                </div>


                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Create Enquiry</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="2" {{ in_array('2', $menuIds) ? 'checked' : '' }}>
                    </div>
                  </div>
                </div>

                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Quotation</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="3" {{ in_array('3', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Enquiry Reference</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="3.1" {{ in_array('3.1', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Without Reference</label>
                    </div>
                  </div>
                </div>
                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label fw-bold">Event Booking</label>
                  <div class="col-md-10">

                    <!-- Without Reference -->
                    <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="4" {{ in_array('4', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="event_without_ref">
                        Without Reference
                      </label>
                    </div>

                    <!-- With Reference (Parent) -->
                    <div class="form-check mb-2">

                      <label class="form-check-label fw-semibold" for="event_with_ref">
                        With Reference
                      </label>
                    </div>

                    <!-- Child of With Reference (Enquiry & Quotation) -->
                    <div class="ms-4">
                      <div class="form-check mb-2">
                        <input class="form-check-input child-access" type="checkbox" name="user_access[]" value="4.1" {{ in_array('4.1', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="event_with_ref_enquiry">
                          Enquiry
                        </label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input child-access" type="checkbox" name="user_access[]" value="4.2">
                        <label class="form-check-label" for="event_with_ref_quotation">
                          Quotation
                        </label>
                      </div>
                    </div>
                  </div>
                </div>




                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Booking Receipt</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="5" {{ in_array('5', $menuIds) ? 'checked' : '' }}>
                    </div>
                  </div>
                </div>

                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Calendar</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="6" {{ in_array('6', $menuIds) ? 'checked' : '' }}>
                    </div>
                  </div>
                </div>

                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Lab Booking</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="7" {{ in_array('7', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Create Order</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="7.1" {{ in_array('7.1', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Order Report</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="7.2" {{ in_array('7.2', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Lab Report Details</label>
                    </div>
                  </div>
                </div>

                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Invoice</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="8" {{ in_array('8', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Create Invoice</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="8.1" {{ in_array('8.1', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Invoice List</label>
                    </div>
                  </div>
                </div>

                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Expense Income</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="9" {{ in_array('9', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Create</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="9.1" {{ in_array('9.1', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Report</label>
                    </div>
                  </div>
                </div>

                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Counter Booking</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="col-md-12 d-flex flex-wrap">
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="16" {{ in_array('16', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Material Master </label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="16.1" {{ in_array('16.1', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_add">Product Master </label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="16.2" {{ in_array('16.2', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Material Entry </label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="16.3" {{ in_array('16.3', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_add">Material Entry Report </label>
                      </div>
                    </div>

                    <div class="col-md-12 d-flex flex-wrap">
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="16.4" {{ in_array('16.4', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Counter Entry</label>
                      </div>

                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="16.5" {{ in_array('16.5', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Counter Booking View</label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="16.6" {{ in_array('16.6', $menuIds) ? 'checked' : '' }}>
                        <label class=" form-check-label" for="user_add">Counter Booking Details</label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="16.7" {{ in_array('16.7', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Material Filter Report</label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="16.8" {{ in_array('16.8', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Material Damage Entry</label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="16.9" {{ in_array('16.9', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Counter Profit Loss Report</label>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Attendance</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="17" {{ in_array('17', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Attendance</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="17.1" {{ in_array('17.1', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Attendance Report</label>
                    </div>

                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="17.2" {{ in_array('17.2', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Attendance Approval</label>
                    </div>

                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="17.3" {{ in_array('17.3', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Salary Slip</label>
                    </div>

                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="17.4" {{ in_array('17.4', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Add Leave</label>
                    </div>


                  </div>
                </div>



                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Account</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="10" {{ in_array('10', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Crew Account</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="10.1" {{ in_array('10.1', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Customer Account</label>
                    </div>
                  </div>
                </div>


                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Post Production</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="11" {{ in_array('11', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Entry</label>
                    </div>

                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="11.1" {{ in_array('11.1', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">View</label>
                    </div>

                  </div>
                </div>

                <!--<div class="row mb-3 card-header">-->
                <!--  <label class="col-md-2 col-form-label font-weight-bold">Image</label>-->
                <!--  <div class="col-md-10 d-flex flex-wrap">-->
                <!--    <div class="form-check me-3 mt-2">-->
                <!--      <input class="form-check-input" type="checkbox" name="user_access[]" value="12" {{ in_array('12', $menuIds) ? 'checked' : '' }}>-->
                <!--      <label class="form-check-label" for="user_add">Image Management</label>-->
                <!--    </div>-->
                <!--  </div>-->
                <!--</div>-->


                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">User Registration</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <!--<div class="form-check me-3 mt-2">-->
                    <!--  <input class="form-check-input" type="checkbox" name="user_access[]" value="13" {{ in_array('13', $menuIds) ? 'checked' : '' }}>-->
                    <!--  <label class="form-check-label" for="user_view">Register</label>-->
                    <!--</div>-->
                    <!--<div class="form-check me-3 mt-2">-->
                    <!--  <input class="form-check-input" type="checkbox" name="user_access[]" value="13.1" {{ in_array('13.1', $menuIds) ? 'checked' : '' }}>-->
                    <!--  <label class="form-check-label" for="user_add">Registration List</label>-->
                    <!--</div>-->
                    <!--<div class="form-check me-3 mt-2">-->
                    <!--  <input class="form-check-input" type="checkbox" name="user_access[]" value="13.2" {{ in_array('13.2', $menuIds) ? 'checked' : '' }}>-->
                    <!--  <label class="form-check-label" for="user_view">Studio</label>-->
                    <!--</div>-->
                    <!--<div class="form-check me-3 mt-2">-->
                    <!--  <input class="form-check-input" type="checkbox" name="user_access[]" value="13.3" {{ in_array('13.3', $menuIds) ? 'checked' : '' }}>-->
                    <!--  <label class="form-check-label" for="user_add">Studio Report</label>-->
                    <!--</div>-->
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="13.4" {{ in_array('13.4', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Employee</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="13.5" {{ in_array('13.5', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Employee Report</label>
                    </div>
                  </div>
                </div>


                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Reports</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="14" {{ in_array('14', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Crew Reports</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="14.5" {{ in_array('14.5', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Crew Ceremony</label>
                    </div>
                     <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="14.7" {{ in_array('14.7', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Crew Event</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="14.1" {{ in_array('14.1', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Customer Reports</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="14.2" {{ in_array('14.2', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Enquiry Reports</label>
                    </div>
                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="14.3" {{ in_array('14.3', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Event Reports</label>
                    </div>

                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="14.4" {{ in_array('14.4', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_add">Profit Loss Reports</label>
                    </div>

                    <div class="form-check me-3 mt-2">
                      <input class="form-check-input" type="checkbox" name="user_access[]" value="14.6" {{ in_array('14.6', $menuIds) ? 'checked' : '' }}>
                      <label class="form-check-label" for="user_view">Quotation Reports</label>
                    </div>
                  </div>
                </div>


                <div class="row mb-3 card-header">
                  <label class="col-md-2 col-form-label font-weight-bold">Master Data</label>
                  <div class="col-md-10 d-flex flex-wrap">
                    <div class="col-md-12 d-flex flex-wrap">
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15" {{ in_array('15', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Album Type </label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.1" {{ in_array('15.1', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_add">Camera Type </label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.2" {{ in_array('15.2', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Ceremony Master </label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.3" {{ in_array('15.3', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_add">Cover Type </label>
                      </div>
                    </div>

                    <div class="col-md-12 d-flex flex-wrap">
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.4" {{ in_array('15.4', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Crew/Editor</label>
                      </div>

                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.5" {{ in_array('15.5', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Crew Skills</label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.6" {{ in_array('15.6', $menuIds) ? 'checked' : '' }}>
                        <label class=" form-check-label" for="user_add">Customer</label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.7" {{ in_array('15.7', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Editing Packages</label>
                      </div>
                    </div>


                    <div class="col-md-12 d-flex flex-wrap">

                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.8" {{ in_array('15.8', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_add">Event Master </label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.9" {{ in_array('15.9', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Media Print </label>
                      </div>


                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.10" {{ in_array('15.10', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Package </label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.11" {{ in_array('15.11', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_add">Photo Print Size </label>
                      </div>
                    </div>
                    <div class="col-md-12 d-flex flex-wrap">

                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.12" {{ in_array('15.12', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Event Service Rate Card </label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.13" {{ in_array('15.13', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_add">Lab Service Rate Card </label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.14" {{ in_array('15.14', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Source of Enquiry</label>
                      </div>
                      <div class="form-check me-3 mt-2">
                        <input class="form-check-input" type="checkbox" name="user_access[]" value="15.15" {{ in_array('15.15', $menuIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_view">Quotation Formatter</label>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="d-flex align-items-center justify-content-center mt-3">
                  <button type="button" class="btn btn-outline-dark btn-sm me-2"
                    style="border-radius: 10px;">Cancel</button>
                  <button type="submit" class="btn btn-primary btn-sm btn-style">

                    {{ isset($userAccessDetails['menu_id']) ? 'Update' : 'Submit' }}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      sessionStorage.setItem('company_id', "{{ session('company_id') }}");
    </script>


    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('userAccessForm');
        if (!form) return;

        form.addEventListener('submit', async function(e) {
          e.preventDefault();

          const formData = new FormData(form);
          const selectedAccess = formData.getAll('user_access[]');
          const userId = formData.get('user_id');
          const companyId = formData.get('company_id');

          try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) {
              console.error("JWT Token missing.");
              return;
            }

            console.log('--- Form Data Submitted ---');
            for (let [key, value] of formData.entries()) {
              console.log(`${key}:`, value);
            }

            const response = await fetch(`${API_BASE_URL}/user-access`, {
              method: 'POST',
              headers: {
                'Authorization': 'Bearer ' + jwtToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
              },
              body: JSON.stringify({
                user_access: selectedAccess,
                user_id: userId,
                company_id: companyId
              })
            });

            const result = await response.json();

            if (response.ok) {
              Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'Access permissions saved successfully!',
              });
              form.reset();
              window.location.href = "{{ route('api.employee.show') }}";
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: result.message || 'Something went wrong.',
              });
            }

          } catch (error) {
            console.error('Save Error:', error);
            Swal.fire({
              icon: 'error',
              title: 'Request Failed',
              text: error.message || 'Network error.',
            });
          }
        });
      });
    </script>



    <!-- Footer Start -->
    @endsection
    <!-- Footer End -->