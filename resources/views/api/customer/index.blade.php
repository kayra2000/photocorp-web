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

      <div class="row align-items-center">
        <div class="col-md-6 d-flex align-items-center">
          <h5 class="card-title m-0 text-primary">{{ isset($customer) ? 'Edit' : 'Create' }} Customer </h5>
        </div>
        <div class="col-md-6 d-flex justify-content-end gap-2">
          <a href="{{ route('api.serviceMaster') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
            Back
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-12 col-sm-12 col-lg-12">
    <div class="card first-card">
      <div class="card second-card">
        <div class="card-body">
          <form id="customerForm" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="col-md-12 col-lg-12  col-sm-12">
                <div class="container-design">
                  <div class="row">

                    <input type="hidden" name="company_id" id="company_id" value="{{$company_id}}" readonly>
                    <input type="hidden" name="role" value="customer">

                    <!-- Customer Type -->
                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label for="customerType" class="col-sm-6 col-form-label fontweight">Customer Type*</label>
                        <div class="col-sm-6">
                          <select class="form-control input-design" name="customer_type" id="customerType" required>
                            <option value="Individual" {{ (isset($customer['customer_type']) && $customer['customer_type'] == 'Individual') ? 'selected' : '' }}>Individual</option>
                            <option value="Corporate" {{ (isset($customer['customer_type']) && $customer['customer_type'] == 'Corporate') ? 'selected' : '' }}>Corporate</option>
                            <option value="Studio" {{ (isset($customer['customer_type']) && $customer['customer_type'] == 'Studio') ? 'selected' : '' }}>Studio</option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label for="customerIdInput" class="col-sm-6 col-form-label fontweight" id="customerIdLabel">Customer ID*</label>
                        <div class="col-sm-6">
                          <input type="text" name="customer_id" class="form-control input-design" id="customerIdInput" placeholder="Customer ID" value="{{ isset($customer) ? $customer['customer_id'] : $max_customer_id }}" required readonly>
                        </div>
                      </div>
                    </div>
                    <!-- Customer ID -->

                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label for="customerNameInput" class="col-sm-6 col-form-label fontweight" id="customerNameLabel">Customer Name*</label>
                        <div class="col-sm-6">
                          <input type="text" name="customer_name" class="form-control input-design" id="customerNameInput" placeholder="Customer Name" value="{{ $customer['customer_name'] ?? '' }}" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label for="contactPersonInput" class="col-sm-6 col-form-label fontweight" id="contactPersonLabel">Contact Person</label>
                        <div class="col-sm-6">
                          <input type="text" name="contact_person" class="form-control input-design" id="contactPersonInput" placeholder="Contact Person" value="{{ $customer['contact_person'] ?? '' }}">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label for="customerContactInput" class="col-sm-6 col-form-label fontweight" id="customerContactLabel">Mobile No*</label>
                        <div class="col-sm-6">
                          <input type="text" name="mobile_no" class="form-control input-design validate-numeric" id="customerContactInput" placeholder="Customer Number" maxlength="10" value="{{ $customer['mobile_no'] ?? '' }}" required>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label for="alternateMobileInput" class="col-sm-6 col-form-label fontweight" id="altMobileLabel">Alternate Mobile </label>
                        <div class="col-sm-6">
                          <input type="text" name="alternate_mobile_no" class="form-control input-design validate-numeric" id="alternateMobileInput" value="{{ $customer['alternate_mobile_no'] ?? '' }}" placeholder="Alternate Mobile" maxlength="10">
                        </div>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label for="emailInput" class="col-sm-6 col-form-label fontweight" id="emailLabel">Customer Email</label>
                        <div class="col-sm-6">
                          <input type="email" name="customer_email" class="form-control input-design" id="emailInput" placeholder="Customer Email" value="{{ $customer['customer_email'] ?? '' }}">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label for="passwordInput" class="col-sm-6 col-form-label fontweight" id="passwordLabel">Password</label>
                        <div class="col-sm-6 position-relative">
                          <input type="password" name="password" class="form-control input-design" id="passwordInput" placeholder="Password">
                           <!-- Eye icon -->
                          <i class="bi bi-eye-slash toggle-password" onclick="customerTogglePassword()"
                            style="position: absolute; top: 50%; right: 17px; transform: translateY(-50%); cursor: pointer;"></i>
                        </div>
                      </div>
                    </div>

                    
                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label for="name2"
                          class="col-sm-6 col-form-label fontweight">PIN Code*</label>
                        <div class="col-sm-6">
                          <input type="text" name="pincode" class="form-control input-design validate-numeric" id="pincode"
                            placeholder="PIN Code" maxlength="6" value="{{ $customer['pincode'] ?? '' }}" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label class="col-sm-6 col-form-label fontweight">State*</label>
                        <div class="col-sm-6">
                          <input type="text" class="form-control input-design" name="state" id="state" placeholder="State"
                            value="{{ old('state', $customer['state'] ?? '') }}" required readonly>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label class="col-sm-6 col-form-label fontweight">City*</label>
                        <div class="col-sm-6">
                          <input type="text" class="form-control input-design" name="city" id="city" placeholder="City"
                            value="{{ old('city', $customer['city'] ?? '') }}" required readonly>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="mb-3 row align-items-center">
                        <label for="name1"
                          class="col-sm-6 col-form-label fontweight">Address</label>
                        <div class="col-sm-6">

                          <textarea class="form-control input-design" name="address" id="address" placeholder="Address" rows="1">{{ $customer['address'] ?? '' }}</textarea>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 d-none" id="gstGroup">
                      <!-- GST (Corporate Only) -->
                      <div class="mb-3 row align-items-center">
                        <label for="gstInput" class="col-sm-6 col-form-label fontweight">GST No.</label>
                        <div class="col-sm-6">
                          <input type="text" name="gst_no" class="form-control input-design" id="gstInput" placeholder="GST No" value="{{ $customer['gst_no'] ?? '' }}" maxlength="15">
                        </div>
                      </div>
                    </div>


                  </div>
                </div>
              </div>
            </div>
            <div class="row">



              <div class="col-md-4">
                <!-- Anniversary (Individual Only) -->
                <div class="mb-3 row align-items-center" id="anniversaryGroup">
                  <label for="anniversaryInput" class="col-sm-6 col-form-label fontweight">Anniversary Date</label>
                  <div class="col-sm-6">
                    <input type="date" name="anniversary_date" class="form-control input-design" id="anniversaryInput" placeholder="Anniversary Date" value="{{ $customer['anniversary_date'] ?? '' }}">
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <!-- DOB (Individual Only) -->
                <div class="mb-3 row align-items-center" id="dobGroup">
                  <label for="dobInput" class="col-sm-6 col-form-label fontweight">Date of Birth</label>
                  <div class="col-sm-6">
                    <input type="date" name="date_of_birth" class="form-control input-design" id="dobInput" placeholder="Date of Birth" value="{{ $customer['date_of_birth'] ?? '' }}">
                  </div>
                </div>
              </div>
              <div class="col-md-4">

              </div>
              <div class="col-md-4">
                <!-- Facebook -->
                <div class="mb-3 row align-items-center">
                  <label for="facebookInput" class="col-sm-6 col-form-label fontweight">Facebook</label>
                  <div class="col-sm-6">
                    <input type="url" name="facebook_id" class="form-control input-design" id="facebookInput" placeholder="Facebook ID" value="{{ $customer['facebook_id'] ?? '' }}">
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <!-- Instagram -->
                <div class="mb-3 row align-items-center">
                  <label for="instagramInput" class="col-sm-6 col-form-label fontweight">Instagram</label>
                  <div class="col-sm-6">
                    <input type="url" name="instagram" class="form-control input-design" id="instagramInput" placeholder="Instagram ID" value="{{ $customer['instagram'] ?? '' }}">
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <!-- Comments -->
                <div class="mb-3 row align-items-center">
                  <label for="commentsInput" class="col-sm-6 col-form-label fontweight">Comments</label>
                  <div class="col-sm-6">
                    <textarea class="form-control input-design" name="comments" id="commentsInput" placeholder="Comment" rows="1">{{ $customer['comments'] ?? '' }}</textarea>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="mb-3 row align-items-center">
                  <label for="customerType" class="col-sm-6 col-form-label fontweight">Status*</label>
                  <div class="col-sm-6">


                    <select class="form-control input-design" name="status" id="status" required>
                      <option value="" disabled {{ old('status', isset($customer) ? $customer['status'] : '') == '' ? 'selected' : '' }}>
                        Select Status
                      </option>
                      @php
                      $customer_status = isset($customer) ? $customer['status'] : '';
                      @endphp

                      <option value="1" {{ old('status', $customer_status) == '1' ? 'selected' : 'selected' }}>Active</option>
                      <option value="0" {{ old('status', $customer_status) == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>


                  </div>
                </div>
              </div>



            </div>
            <div class="d-flex align-items-center justify-content-center">
              <button type="button" class="btn btn-outline-dark btn-sm me-2"
                style="border-radius: 10px;">Cancel</button>
              <button type="submit" class="btn btn-primary btn-sm btn-style">{{ isset($customer) ? 'Update' : 'Submit' }}</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>


<script>
  const customerId = @json($customer['id'] ?? null);
</script>

<script>
    function customerTogglePassword() {
        const passwordInput = document.getElementById("passwordInput");
        const toggleIcon = document.querySelector(".toggle-password");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleIcon.classList.remove("bi-eye-slash");
            toggleIcon.classList.add("bi-eye");
        } else {
            passwordInput.type = "password";
            toggleIcon.classList.remove("bi-eye");
            toggleIcon.classList.add("bi-eye-slash");
        }
    }
</script>
<script>
  sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>
<script>
  document.getElementById('customerForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const isEdit = typeof customerId !== 'undefined' && customerId !== null;
    const customerIdValue = document.getElementById('customerIdInput').value;

    // Confirmation dialog
    const confirmation = await Swal.fire({
      title: isEdit ? 'Update Customer' : 'Create Customer',
      text: isEdit ? 'Are you sure you want to update this customer?' : 'Are you sure you want to create a new customer?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: isEdit ? 'Update' : 'Create',
      cancelButtonText: 'Cancel',
      reverseButtons: true,
      focusCancel: true
    });

    if (!confirmation.isConfirmed) return;

    const jwtToken = await fetchJwtToken();
    if (!jwtToken) return;

    if (isEdit) {
      formData.append('_method', 'PUT');
    }

    const url = isEdit ?
      `${API_BASE_URL}/customers/${customerId}` :
      `${API_BASE_URL}/customers`;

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
        const customerIdDisplay = formData.get('customer_id');
        await Swal.fire({
          icon: 'success',
          title: 'Success',
          html: `Your customer has been successfully ${isEdit ? 'updated' : 'created'}.<br><strong>Customer ID:</strong> <span style="color:blue;">${customerIdDisplay}</span>`,
          timer: 2000,
          showConfirmButton: false,
          willClose: () => {
            if (!isEdit) {
              form.reset();
            }
            window.location.href = isEdit ? "{{ route('api.customer.show') }}" : window.location.href;
          }
        });
      } else if (response.status === 422) {

        let errorMessages = '';
        for (const field in result.errors) {
          errorMessages += `• ${field}: ${result.errors[field][0]}\n`;
        }
        await Swal.fire({
          icon: 'error',
          title: 'Validation Error',
          html: `<div class="text-start" style="white-space: pre-line">${errorMessages}</div>`,
          confirmButtonText: 'OK'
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
          await Swal.fire({
            icon: 'error',
            title: 'Unauthorized',
            text: errorMsg || 'Please log in to continue.',
            confirmButtonText: 'OK'
          });
        }
      } else {
        await Swal.fire({
          icon: 'error',
          title: 'Error',
          text: result.message || 'An unexpected error occurred',
          confirmButtonText: 'OK'
        });
      }
    } catch (error) {
      await Swal.fire({
        icon: 'error',
        title: 'Error',
        text: error.message || 'Something went wrong.',
        confirmButtonText: 'OK'
      });
    }
  });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->