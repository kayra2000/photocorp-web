<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->



<!-- [ Header ] end -->

<!-- [ Main Content ] start -->

<!-- [ breadcrumb ] start -->
<div class="page-header">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12 col-sm-12 col-lg-12">
        <ul class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
          
          <li class="breadcrumb-item" aria-current="page">{{$breadcrumbTitle}}</li>
        </ul>
      </div>
      @include('api.layout.alerts')
    </div>
    <div class="row align-items-center">
      <div class="col-md-4">
        <h5 class="card-title m-0 text-primary">{{ isset($enquiry) ? 'Edit' : 'Add' }} New Enquiry</h5>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-12 col-sm-12 col-lg-12">
    <div class="card first-card">
      <div class="card second-card mb-0">
        <div class="card-body">
          <form id="enquiryForm" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <div class="row">
              <div class="col-md-12 col-sm-12 col-lg-12">
                <div class="container-design">
                  <div class="row">
                    <input type="hidden" name="company_id" id="" value="{{$company_id}}">

                    <label for="enquiry_id"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Enquiry
                      ID</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="text" name="enquiry_id" class="form-control input-design" id="enquiry_id" value="{{ old('enquiry_id', $enquiry['enquiry_id'] ?? $max_enq_id) }}"
                        placeholder="Enquiry ID" readonly>
                    </div>


                    <label for="leadType"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Lead Type*</label>
                    <div class="col-md-2 col-lg-2 col-sm-3 mt-3">
                      @php
                      $isEdit = isset($enquiry['lead_type']);
                      @endphp


                      <select class="form-control input-design"
                        name="lead_type"
                        id="leadType"
                        onchange="toggleCustomerFields(); toggleEnquiryType(); toggleEnquiryRows();"
                        {{ $isEdit ? 'disabled' : '' }}
                        required>
                        <option value="" disabled {{ !$isEdit && empty($enquiry['lead_type']) ? 'selected' : '' }}>Select</option>
                        <option value="newCustomer" {{ isset($enquiry['lead_type']) && $enquiry['lead_type'] == 'newCustomer' ? 'selected' : '' }}>New Customer</option>
                        <option value="existingCustomer" {{ isset($enquiry['lead_type']) && $enquiry['lead_type'] == 'existingCustomer' ? 'selected' : '' }}>Existing Customer</option>
                      </select>

                      @if($isEdit)
                      <!-- Pass actual value in case select is disabled -->
                      <input type="hidden" name="lead_type" value="{{ $enquiry['lead_type'] ?? '' }}">
                      @endif
                    </div>

                    <label for="enquiry_date"
                      class="col-md-2 col-lg-2  col-sm-3 mt-3 col-form-label fontweight">Enquiry Date*
                    </label>
                    <div class="col-md-2 col-lg-2 col-sm-3 mt-3">
                      <input type="date" name="enquiry_date" class="form-control input-design" id="enquiry_date"
                        placeholder="Enquiry Date" value="{{ old('enquiry_date', $enquiry['enquiry_date'] ?? \Carbon\Carbon::now()->format('Y-m-d')) }}" required>
                    </div>
                  </div>



                  <div class="row mb-4" id="newCustomerFields" style="display: none;">
                    <!-- Enquiry Type Field -->
                    <label for="enquiryType" class="col-md-2 col-lg-2 col-sm-3 mt-3  col-form-label fontweight">Enquiry Type*</label>
                    <div class="col-md-2 col-lg-2 col-sm-3 mt-3">
                      <select class="form-control input-design" name="enquiry_type" id="" onchange="toggleEnquiryRows()">
                        <option value="" disabled {{ !isset($enquiry['enquiry_type']) ? 'selected' : '' }}>Select</option>
                        <option value="Individual" {{ (isset($enquiry['enquiry_type']) && $enquiry['enquiry_type'] == 'Individual') ? 'selected' : '' }}>Individual</option>
                        <option value="Corporate" {{ (isset($enquiry['enquiry_type']) && $enquiry['enquiry_type'] == 'Corporate') ? 'selected' : '' }}>Corporate</option>
                        <option value="Studio" {{ (isset($enquiry['enquiry_type']) && $enquiry['enquiry_type'] == 'Studio') ? 'selected' : '' }}>Studio</option>
                      </select>
                    </div>



                    <label for="lead_id" class="mt-3 col-md-2 col-lg-2 col-sm-3 col-form-label fontweight">
                      Customer ID</label>
                    <div class="col-md-2 col-lg-2 col-sm-3 mt-3">
                      <input type="text" name="lead_id" class="form-control input-design" id="lead_id"
                        placeholder="Customer ID" value="{{ old('lead_id', $enquiry['lead_id'] ?? $lastLeadId + 1) }}"
                        readonly>
                    </div>




                    <label for="name" id="lead_name_label" class="col-md-2 col-lg-2 col-sm-3 mt-3 col-form-label fontweight">Customer Name*</label>
                    <div class="col-md-2 col-lg-2 col-sm-3 mt-3">
                      <input type="text" name="name" class="form-control input-design" id="lead_name"
                        placeholder="Customer Name" value="{{ old('name', $enquiry['name'] ?? '') }}" required>
                    </div>

                    <label for="contact_person"
                      class="col-md-2  col-lg-2 col-sm-3 mt-3 col-form-label fontweight">Contact
                      Person</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="text" name="contact_person" class="form-control input-design" id="lead_contact"
                        placeholder="Contact Person" value="{{ old('contact_person', $enquiry['contact_person'] ?? '') }}">
                    </div>

                    <label for="mobile_no" id="lead_mobile_no_label" class="col-md-2 col-lg-2 col-sm-3 mt-3 col-form-label fontweight">Mobile No*</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="text" name="mobile_no" class="form-control input-design validate-numeric" id="lead_mobile_no"
                        placeholder="Mobile No" maxlength="10" value="{{ old('mobile_no', $enquiry['mobile_no'] ?? '') }}" required>
                    </div>



                    <label for="email_id" id="lead_email_id_label" class="col-md-2 col-lg-2 col-sm-3 mt-3 col-form-label fontweight">Email ID</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="email" name="email_id" class="form-control input-design" id="lead_email"
                        placeholder="Email ID" value="{{ old('email_id', $enquiry['email_id'] ?? '') }}">
                    </div>

                    <!-- <label for="alternate_contact_no"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Alternate
                      No</label> -->
                    <!-- <div class="col-md-2 col-sm-3 col-lg-2 mt-3"> -->
                    <input type="hidden" name="alternate_contact_no" class="form-control input-design validate-numeric" id="alternate_contact_no"
                      placeholder="Alternate No" maxlength="10" value="{{ old('alternate_contact_no', $enquiry['alternate_contact_no'] ?? '') }}">
                    <!-- </div> -->


                  </div>
                  <div class="row" id="existingCustomerFields" style="display: none;flex-wrap: wrap;">
                    <label for="customer_id"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Customer ID</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="text" name="customer_code" class="form-control input-design" id="customer_id_display"
                        placeholder="Customer ID" oninput="fetchCustomerDetails(this.value)" value="{{ old('customer_code', $enquiry['get_customer_data']['customer_id'] ?? '') }}">
                      <!-- Hidden actual DB ID -->
                      <input type="hidden" name="customer_id" id="customer_id" value="{{ old('customer_id', $enquiry['customer_id'] ?? '') }}">



                    </div>

                    <small id="customerNotFoundMsg" class="text-danger" style="display: none;">
                      Customer not found.
                    </small>




                    <label for="enquiryType"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Enquiry Type*</label>
                    <div class="col-md-2 col-lg-2 col-sm-3 mt-3">

                      <select class="form-control input-design" name="enquiry_type" id="enquiryType" onchange="toggleEnquiryRows()">
                        <option value="Individual">Individual</option>
                        <option value="Corporate">Corporate</option>
                        <option value="Studio">Studio</option>
                      </select>
                    </div>



                    <label for="name"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Customer Name*</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="text" name="name" class="form-control input-design" id="existing_name"
                        placeholder="Customer Name" autocomplete="off">
                    </div>


                    <label for="contact_person"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Contact
                      Person</label>
                    <div class="col-md-2 col-lg-2 col-sm-3 mt-3">
                      <input type="text" name="contact_person" class="form-control input-design" id="existing_contact"
                        placeholder="Contact  Person">
                    </div>

                    <label for="mobile_no" class="col-md-2 col-sm-3 col-lg-2 mt-3  col-form-label fontweight">Mobile
                      No*</label>
                    <div class="col-md-2 col-lg-2 col-sm-3 mt-3">
                      <input type="text" name="mobile_no" class="form-control input-design validate-numeric" id="existing_mobile_no"
                        placeholder="Mobile No" maxlength="10" autocomplete="off">
                    </div>
                    <label for="email_id" class="col-md-2 col-lg-2 col-sm-3 mt-3  col-form-label fontweight">
                      Email ID</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="text" name="email_id" class="form-control input-design" id="existing_email"
                        placeholder="Email ID" autocomplete="off">
                    </div>

                    <!-- <label for="alternate_contact_no"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Alternate
                      No</label> -->
                    <!-- <div class="col-md-2 col-sm-3 col-lg-2 mt-3"> -->
                    <input type="hidden" name="alternate_contact_no" class="form-control input-design validate-numeric" id="existing_alternate_contact_no"
                      placeholder="Alternate No" maxlength="10" readonly>
                    <!-- </div> -->
                  </div>


                  <div class="row">
                    <label for="event_name" class="col-md-2 col-lg-2 col-sm-3 mt-3  col-form-label fontweight">Event Name</label>
                    <div class="col-md-2 col-lg-2 col-sm-3 mt-3">
                      <select class="form-control input-design" name="event_id" id="eventId" onchange="toggleLeadForField()">
                        <option value="" disabled {{ old('event_id', $enquiry['event_id'] ?? '') == '' ? 'selected' : '' }}>Select</option>
                        @foreach($eventData as $event)
                        <option value="{{ $event['id'] }}" {{ old('event_id', $enquiry['event_id'] ?? '') == $event['id'] ? 'selected' : '' }}>
                          {{ $event['name'] }}
                        </option>
                        @endforeach
                        <option value="other" {{ old('event_id', $enquiry['event_id'] ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                      </select>
                    </div>
                  

                    @php
                    $selectedCeremonies = $selectedCeremonies ?? [];
                    @endphp


                    <label for="ceremony_id" class="col-md-2 col-lg-2 col-sm-3 mt-3 col-form-label fontweight">Ceremony Name</label>

                    <div class="col-md-6 col-lg-6 col-sm-6 mt-3">
                      <div id="ceremonyCheckboxes" class="d-flex flex-wrap gap-2" style="max-height: 70px; overflow-y: auto;">
                        <!-- Dynamically loaded checkboxes will appear here -->
                      </div>
                    </div>

                      <!-- Label -->
                    <label id="lead_for_label" for="lead_for" class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight d-none">
                      Lead For
                    </label>

                    <!-- Input -->
                    <div id="lead_for_container" class="col-md-2 col-lg-2 col-sm-3 mt-3 d-none">
                      <input type="text" name="lead_for" class="form-control input-design" id="lead_for"
                        placeholder="Lead For" value="{{ old('lead_for', $enquiry['lead_for'] ?? '') }}">
                    </div>


                    <label for="event_tentative_date"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Function Start Date
                    </label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="date" name="event_tentative_date" class="form-control input-design" id="event_tentative_date"
                        placeholder="Function Start Date" value="{{ old('event_tentative_date', $enquiry['event_tentative_date'] ?? '') }}">
                    </div>


                    <label for="function_end_date"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Function End Date
                    </label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="date" name="function_end_date" class="form-control input-design" id="function_end_date"
                        placeholder="Function End Date" value="{{ old('function_end_date', $enquiry['function_end_date'] ?? '') }}">
                    </div>


                    <label for="source_of_enquiry" class="mt-3 col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Source
                      of Enquiry</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <select class="form-control input-design" name="source_of_enquiry" id="source_of_enquiry">
                        <option value="" disabled selected>Select</option>

                        @foreach($sourceEnquiryData as $source)

                        <option value="{{ $source['id'] }}" {{ (isset($enquiry['source_of_enquiry']) && $enquiry['source_of_enquiry'] == $source['id']) ? 'selected' : '' }}>
                          {{ $source['name'] }}
                        </option>
                        @endforeach
                      </select>
                    </div>


                    <label for="remark_of_source" class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Remark
                      of Source</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="text" name="remark_of_source" class="form-control input-design" id="remark_of_source"
                        placeholder="Remark of Source" value="{{ old('remark_of_source', $enquiry['remark_of_source'] ?? '') }}">
                    </div>




                    <label for="is_lead_interested" class="col-md-2  col-lg-2 col-sm-3 mt-3 col-form-label fontweight">Is
                      Lead Interested</label>
                    <div class="col-md-2 col-lg-2 col-sm-3 mt-3">
                      <select class="form-control input-design" name="is_lead_interested" id="is_lead_interested">
                        <option value="" disabled {{ !isset($enquiry['is_lead_interested']) ? 'selected' : '' }}>Select</option>
                        <option value="Yes" {{ isset($enquiry['is_lead_interested']) && $enquiry['is_lead_interested'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                        <option value="No" {{ isset($enquiry['is_lead_interested']) && $enquiry['is_lead_interested'] == 'No' ? 'selected' : '' }}>No</option>
                        <option value="Call Again" {{ isset($enquiry['is_lead_interested']) && $enquiry['is_lead_interested'] == 'Call Again' ? 'selected' : '' }}>Call Again</option>
                      </select>
                    </div>

                    <label for="followup_date" class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Follow
                      Up Date</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="date" name="followup_date" class="form-control input-design" id="followup_date"
                        placeholder="Follow Up Date" value="{{ old('followup_date', $enquiry['followup_date'] ?? '') }}">
                    </div>

                    <label for="move_to_opportunity"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight py-0">Move
                      to Opportunity</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <select class="form-control input-design" name="move_to_opportunity" id="move_to_opportunity">
                        <option value="" disabled {{ !isset($enquiry['move_to_opportunity']) ? 'selected' : '' }}>Select</option>
                        <option value="Yes" {{ isset($enquiry['move_to_opportunity']) && $enquiry['move_to_opportunity'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                        <option value="No" {{ isset($enquiry['move_to_opportunity']) && $enquiry['move_to_opportunity'] == 'No' ? 'selected' : '' }}>No</option>
                      </select>
                    </div>


             <label for="taskassign" class="mt-3 col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">
                  Task Assign To 
                </label>
                <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                 <select class="form-control input-design" name="task_assigned" id="task_assigned">
    <option value="" disabled selected>Select</option>

    @foreach($employees as $emp)
        <option value="{{ $emp->id }}" {{ (isset($enquiry['task_assigned']) && $enquiry['task_assigned'] == $emp->id) ? 'selected' : '' }}>
            {{ $emp->emp_name }}
        </option>
    @endforeach
</select>

                </div>
                    

                    <label for="ivr_no" class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">IVR
                      Number</label>
                    <div class="col-md-2 col-sm-3 col-lg-2 mt-3">
                      <input type="text" name="ivr_no" class="form-control input-design" id="ivr_no"
                        placeholder="IVR Number" value="{{ old('ivr_no', $enquiry['ivr_no'] ?? '') }}">
                    </div>
                    
                    <label for="remarks"
                      class="col-md-2 col-sm-3 col-lg-2 mt-3 col-form-label fontweight">Remarks
                      @if(!empty($enquiry['id']))
                      <a href="#" class="remark-button" data-id="{{ $enquiry['id'] }}">
                        <i class="fa fa-eye text-primary"></i>
                      </a>
                      @endif



                    </label>
                    <div class="col-md-4 col-sm-3 col-lg-2 mt-3">
                      <textarea class="form-control input-design" name="remarks" id="remarks"
                        placeholder="Enter Remarks" rows="1"></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex align-items-center justify-content-center mt-3">
              <button type="button" class="btn btn-outline-dark btn-sm me-2"
                style="border-radius: 10px;">Cancel</button>
              <button type="submit" class="btn btn-primary btn-sm btn-style">{{ isset($enquiry) ? 'Update' : 'Submit' }}</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Bootstrap Modal -->
<div class="modal fade" id="remarksModal" tabindex="-1"
  aria-labelledby="remarksModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header pt-0">


        <h5 class="modal-title" id="remarksModalLabel">Enquiry ID :- <span
            id="enqId">-</span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"
          aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">

          <table class="table table-striped table-hover remarks-table">
            <thead>
              <tr>
                <th scope="col">Created On</th>
                <th scope="col">Created By</th>
                <th scope="col">Remarks</th>
              </tr>
            </thead>
            <tbody id="remarksTableBody">
              {{-- Dynamic rows will be loaded here --}}
            </tbody>
          </table>
        </div>
        <hr>

        <!-- ✅ Add Form Here -->
        <form id="remarksForm">
          <div class="mb-3">
            <input type="hidden" name="company_id" id="" value="{{$company_id}}">

            <label for="remarkInput" class="form-label">Add Remark</label>
            <textarea class="form-control" name="remarks" id="remarkInput" rows="3" required></textarea>
          </div>
          <div class="d-flex align-items-center justify-content-center mt-3">
            <button type="reset" class="btn btn-outline-dark btn-sm me-2" data-bs-dismiss="modal" style="border-radius: 10px;">Close</button>
            <button type="submit" class="btn btn-primary btn-sm btn-style">Submit</button>
          </div>



        </form>
      </div>

    </div>
  </div>
</div>


<script>
  sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>

<script>
  const eventIdSelect = document.getElementById('eventId');
  const ceremonyContainer = document.getElementById('ceremonyCheckboxes');

  async function fetchCeremoniesByEventId(eventId) {
    if (!eventId) return;

    try {
      const jwtToken = await fetchJwtToken();
      if (!jwtToken) {
        console.error("JWT Token missing.");
        return;
      }

      const response = await fetch(`${API_BASE_URL}/ceremonies/getCeremonyByEventId/${eventId}`, {
        method: 'GET',
        headers: {
          'Authorization': 'Bearer ' + jwtToken,
          'Accept': 'application/json',
          'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
        }
      });

      const data = await response.json();

      ceremonyContainer.innerHTML = '';

      if (data.length === 0) {
        ceremonyContainer.innerHTML = `
        <span class="text-danger small">No ceremonies found for this event.</span>
    `;
        return;
      }


      data.forEach(ceremony => {
        const div = document.createElement('div');
        div.className = 'form-check mr-3 mb-2';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.className = 'form-check-input';
        checkbox.name = 'ceremony_id[]';
        checkbox.value = ceremony.id;
        checkbox.id = 'ceremony_' + ceremony.id;


        if (selectedCeremonies.includes(String(ceremony.id)) || selectedCeremonies.includes(Number(ceremony.id))) {
          checkbox.checked = true;
        }




        const label = document.createElement('label');
        label.className = 'form-check-label';
        label.htmlFor = 'ceremony_' + ceremony.id;
        label.innerText = ceremony.name;

        div.appendChild(checkbox);
        div.appendChild(label);
        ceremonyContainer.appendChild(div);
      });

    } catch (error) {
      console.error('Error fetching ceremonies:', error);
      ceremonyContainer.innerHTML = '<p class="text-danger">Failed to load ceremonies.</p>';
    }
  }

  eventIdSelect.addEventListener('change', function() {
    const selectedEventId = this.value;
    fetchCeremoniesByEventId(selectedEventId);
  });

  window.addEventListener('DOMContentLoaded', function() {
    const selectedEventId = eventIdSelect.value;
    if (selectedEventId) {
      fetchCeremoniesByEventId(selectedEventId);
    }
  });
</script>



<script>
  const enquiryId = @json($enquiry['id'] ?? null);
</script>

<script>
  document.getElementById('enquiryForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const isEdit = enquiryId !== null;

    const jwtToken = await fetchJwtToken();
    if (!jwtToken) return;


    if (isEdit) {
      formData.append('_method', 'PUT');
    }
    console.log('--- Form Data Submitted ---');
    for (let [key, value] of formData.entries()) {
      console.log(`${key}:`, value);
    }

    const url = isEdit ?
      `${API_BASE_URL}/enquiries/${enquiryId}` :
      `${API_BASE_URL}/enquiries`;


    try {
      // First confirmation BEFORE sending to server
      const confirmBeforeSubmit = await Swal.fire({
        title: isEdit ? 'Confirm Edit' : 'Confirm Enquiry',
        text: isEdit ?
          'Are you sure want to Update  this enquiry?' : 'Are you sure  want to save this new enquiry?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Save',
        cancelButtonText: 'Cancel'
      });

      if (!confirmBeforeSubmit.isConfirmed) return;




      const response = await fetch(url, {
        method: 'POST',
        headers: {
          'Authorization': 'Bearer ' + jwtToken,
          'Accept': 'application/json',
          'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
        },
        body: formData
      });

      const text = await response.text();
      let result = {};
      try {
        result = JSON.parse(text);
      } catch (err) {
        throw new Error("Invalid JSON response from server: " + text);
      }

      if (response.ok) {

        const enquiryIdGenerated = formData.get('enquiry_id');

        // Final success message after save
        await Swal.fire({
          icon: 'success',
          title: 'Enquiry Saved',
          html: `Your enquiry has been successfully ${isEdit ? 'updated' : 'generated'}.<br><strong>Enquiry ID:</strong> ${enquiryIdGenerated}`,
          confirmButtonText: 'OK'
        });

        // Redirect to enquiry list
        setTimeout(() => {
          window.location.href = "{{ route('api.enquiry.show') }}";
        }, 800);
      } else if (response.status === 422) {
        // let errorHtml = '<ul class="mb-0 ps-3 small">';
        // for (let field in result.errors) {
        //   result.errors[field].forEach(msg => {
        //     errorHtml += `<li>${msg}</li>`;
        //   });
        // }
        // errorHtml += '</ul>';
        // showAlert('warning', `<strong class="d-block">Validation errors:</strong>${errorHtml}`);
        let errorHtml = '<ul class="mb-0 ps-3 small">';
        for (let field in result.errors) {
          result.errors[field].forEach(msg => {
            errorHtml += `<li>${msg}</li>`;
          });
        }
        errorHtml += '</ul>';

        await Swal.fire({
          icon: 'warning',
          title: 'Validation Error',
          html: errorHtml
        });
      } else if (response.status === 401) {
        const errorMsg = result.error || result.message || '';
        if (errorMsg.toLowerCase().includes("token has expired")) {
          await Swal.fire({
            icon: 'warning',
            title: 'Session Expired',
            text: 'Token expired. Redirecting to login...',
            timer: 3000,
            showConfirmButton: false
          });
          await fetch('/clear-session', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            }
          });
          window.location.href = "{{ route('api.login') }}";
        } else {
          await Swal.fire({
            icon: 'error',
            title: 'Unauthorized',
            text: errorMsg || 'Please log in.',
          });
        }
      } else {
        await Swal.fire({
          icon: 'error',
          title: 'Error',
          text: result.message || 'An unexpected error occurred.'
        });
      }
    } catch (error) {
      await Swal.fire({
        icon: 'error',
        title: 'Exception',
        text: error.message || 'Something went wrong.'
      });
    }
  });
</script>

<script>
  const selectedCeremonies = JSON.parse('{!! json_encode($selectedCeremonies ?? []) !!}');
</script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const customerIdField = document.getElementById('customer_id');
    if (customerIdField && customerIdField.value.trim() !== '') {
      fetchCustomerDetails(customerIdField.value.trim());
    }

  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    (async function() {
      const leadId = document.getElementById('lead_id')?.value;

      const jwtToken = await fetchJwtToken();
      if (!jwtToken) {
        console.error("JWT Token missing.");
        return;
      }

      if (leadId && !isNaN(leadId)) {
        try {
          const response = await fetch(`${API_BASE_URL}/leadsData/getLeadDetails/${leadId}`, {
            method: 'GET',
            headers: {
              'Authorization': 'Bearer ' + jwtToken,
              'Accept': 'application/json',
              'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
            }
          });

          const leadData = await response.json();

          if (leadData.success) {
            document.getElementById('lead_name').value = leadData.lead.name || '';
            document.getElementById('lead_email').value = leadData.lead.email_id || '';
            document.getElementById('lead_mobile_no').value = leadData.lead.mobile_no || '';
            document.getElementById('lead_contact').value = leadData.lead.contact_person || '';
            document.getElementById('alternate_contact_no').value = leadData.lead.alternate_contact_no || '';
          }
        } catch (error) {
          console.error('Error fetching lead details:', error);
        }
      }
    })();
  });
</script>


<script>
  $(function() {
    const customersList = @json($customers ?? []);


    function autofillCustomerFields(data) {
      $('#customer_id').val(data.id || '');
      $('#customer_id_display').val(data.customer_id || '');
      $('#existing_name').val(data.customer_name || '');
      $('#existing_mobile_no').val(data.mobile_no || '');
      $('#existing_email').val(data.customer_email || '');

      // Set enquiry type without disabling
      $('#enquiryType').val(data.customer_type || '');

      const enquiryTypeSelect = document.getElementById('enquiryType');
      const selectedValue = data.customer_type;

      Array.from(enquiryTypeSelect.options).forEach(option => {
        if (option.value !== "" && option.value !== selectedValue) {
          option.disabled = true;
        } else {
          option.disabled = false;
        }
      });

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

          if (matches.length === 0 && selector === '#customer_id_display') {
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
    // Bind autocomplete to all fields
    bindAutocomplete('#customer_id_display', 'customer_id', c => `${c.customer_id} - ${c.customer_name}`);
    bindAutocomplete('#existing_name', 'customer_name', c => `${c.customer_name} (${c.customer_id})`);
    bindAutocomplete('#existing_mobile_no', 'mobile_no', c => `${c.mobile_no} - ${c.customer_name}`);
    bindAutocomplete('#existing_email', 'customer_email', c => `${c.customer_email} - ${c.customer_name}`);
  });
</script>

<script>
  function toggleLeadForField() {
    const eventId = document.getElementById('eventId')?.value;
    const leadForLabel = document.getElementById('lead_for_label');
    const leadForContainer = document.getElementById('lead_for_container');
    const leadForInput = document.getElementById('lead_for');

    if (eventId === 'other') {
      leadForLabel.classList.remove('d-none');
      leadForContainer.classList.remove('d-none');
      leadForInput.required = true;
    } else {
      leadForLabel.classList.add('d-none');
      leadForContainer.classList.add('d-none');
      leadForInput.required = false;
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    toggleLeadForField();
    document.getElementById('eventId')?.addEventListener('change', toggleLeadForField);
  });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->