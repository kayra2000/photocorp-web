@extends('api.layout.app')
@section('content')
<div class="page-header">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12 col-sm-12 col-lg-12">
        <ul class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

          <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumbCrewTitle }}</li>
        </ul>
      </div>
    </div>
    @include('api.layout.alerts')

    <div class="row align-items-center">
      <div class="col-md-6 d-flex align-items-center">
        <h5 class="card-title m-0 text-primary"> {{ isset($crew) ? 'Edit' : 'Create' }} Crew-Editor Entry</h5>
      </div>
      <div class="col-md-6 d-flex justify-content-end gap-2">
        <a href="{{ route('api.serviceMaster') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
          Back
        </a>
      </div>

    </div>

  </div>
</div>
<div class="row">
  <div class="col-md-12 col-sm-12 col-lg-12">
    <div class="card first-card">
      <div class="card second-card">
        <div class="card-body">

          <form id="crewForm" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <input type="hidden" name="company_id" value="{{$company_id}}">

              <div class="d-flex justify-content-between align-items-center">
                <div class="fs-5 fw-bold"></div>

                @if(isset($crew))
                <button type="button" class="btn btn-sm btn-outline-dark d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                  <svg class="pc-icon me-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M6 10v-4c0-3.313 2.687-6 6-6s6 2.687 6 6v4h1c1.103 0 2 .897 2 2v8c0 1.103-.897 2-2 2H5c-1.103 0-2-.897-2-2v-8c0-1.103.897-2 2-2h1zm2 0h8v-4c0-2.206-1.794-4-4-4s-4 1.794-4 4v4z" />
                  </svg>
                  <span>Change Password</span>
                </button>
                  @endif
              </div>



              <div class="col-md-2 col-sm-2 col-lg-2">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="crew_type" id="freelance" value="Freelance" {{ old('crew_type', $crew['crew_type'] ?? '') == 'Freelance' ? 'checked' : 'checked' }}>
                  <label class="fontweight" for="freelance">Freelance</label>
                </div>
              </div>
              <div class="col-md-2 col-sm-2 col-lg-2">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="crew_type" id="salaried" value="Salaried" {{ old('crew_type', $crew['crew_type'] ?? '') == 'Salaried' ? 'checked' : '' }}>
                  <label class="fontweight" for="salaried">Salaried</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12 col-lg-12  col-sm-12">
                <div class="container-design">
                  <div class="row g-3">
                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="crewType" class="col-sm-6 col-form-label fontweight">Crew Type*</label>
                        <div class="col-sm-6">
                          <select class="form-select input-design" id="crewType" name="creweditor_type" required
                            onchange="filterSkillsByType(this.value)">
                            <option value="">Select Crew Type</option>
                            <option value="Crew" {{ old('creweditor_type', $crew['creweditor_type'] ?? '') == 'Crew' ? 'selected' : '' }}>Crew</option>
                            <option value="Editor" {{ old('creweditor_type', $crew['creweditor_type'] ?? '') == 'Editor' ? 'selected' : '' }}>Editor</option>
                            <option value="Both" {{ old('creweditor_type', $crew['creweditor_type'] ?? '') == 'Both' ? 'selected' : '' }}>Both</option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <input type="hidden" name="role" id="role" value="{{ old('creweditor_type', $crew['creweditor_type'] ?? '') }}">

                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="crewId" class="col-sm-6 col-form-label fontweight">ID*</label>
                        <div class="col-sm-6">
                          <input type="text" name="crew_id" class="form-control input-design" id="crewId"
                            placeholder="ID" value="{{ $crew['crew_id'] ?? $max_crew_id }}" readonly>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="crewName" class="col-sm-6 col-form-label fontweight">Name*</label>
                        <div class="col-sm-6">
                          <input type="text" name="crew_name" class="form-control input-design" id="crewName"
                            placeholder="Name" value="{{ $crew['crew_name'] ?? '' }}" required>
                        </div>
                      </div>
                    </div>


                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="crewPhone" class="col-sm-6 col-form-label fontweight">Mobile No.*</label>
                        <div class="col-sm-6">
                          <input type="text" name="crew_phone" class="form-control input-design validate-numeric"
                            id="crewPhone" placeholder="Mobile Number" maxlength="10"
                            value="{{ $crew['crew_phone'] ?? '' }}" required>
                        </div>
                      </div>
                    </div>




                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="gender" class="col-sm-6 col-form-label fontweight">Gender*</label>
                        <div class="col-sm-6">
                          <select name="gender" id="gender" class="form-control input-design" required>
                            <option value="" disabled {{ empty($crew['gender']) ? 'selected' : '' }}>Select Gender
                            </option>
                            <option value="Male" {{ (old('gender', $crew['gender'] ?? '') == 'Male') ? 'selected' : '' }}>
                              Male</option>
                            <option value="Female" {{ (old('gender', $crew['gender'] ?? '') == 'Female') ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ (old('gender', $crew['gender'] ?? '') == 'Other') ? 'selected' : '' }}>Other</option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="dob" class="col-sm-6 col-form-label fontweight">Date of Birth</label>
                        <div class="col-sm-6">
                          <input type="date" name="dob" class="form-control input-design"
                            value="{{ $crew['dob'] ?? '' }}" id="dob">
                        </div>
                      </div>
                    </div>


                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="aadhar_no" class="col-sm-6 col-form-label fontweight">Aadhar
                          No</label>
                        <div class="col-sm-6">
                          <input type="text" name="aadhar_no" class="form-control input-design validate-numeric"
                            id="aadhar_no" placeholder="Aadhar No" maxlength="12"
                            value="{{ $crew['aadhar_no'] ?? '' }}">
                        </div>
                      </div>
                    </div>



                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="emergencyContactPerson" class="col-sm-6 col-form-label fontweight">
                          Emr. Contact Name</label>
                        <div class="col-sm-6">
                          <input type="text" name="emergency_contact_person" class="form-control input-design"
                            id="emergencyContactPerson" placeholder="Emr. Contact Name"
                            value="{{ $crew['emergency_contact_person'] ?? '' }}">
                        </div>
                      </div>
                    </div>




                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="emergencyPhone" class="col-sm-6 col-form-label fontweight">Emr. Contact No.</label>
                        <div class="col-sm-6">
                          <input type="text" name="emergency_phone" class="form-control input-design validate-numeric"
                            id="emergencyPhone" placeholder="Emr. Contact No." maxlength="10"
                            value="{{ $crew['emergency_phone'] ?? '' }}">
                        </div>
                      </div>
                    </div>



                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="crewEmail" class="col-sm-6 col-form-label fontweight">Email/Username</label>
                        <div class="col-sm-6">
                          <input type="email" name="crew_email" class="form-control input-design" id="crewEmail"
                            placeholder="Email" value="{{ $crew['crew_email'] ?? '' }}">
                        </div>
                      </div>
                    </div>

                    @if(empty($crew['crew_password']))
                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="crew_password" class="col-sm-6 col-form-label fontweight">Password</label>
                        <div class="col-sm-6 position-relative">
                          <input type="password" name="crew_password" value="{{ $crew['crew_password'] ?? '' }}"
                            class="form-control input-design" id="crew_password" placeholder="Enter Password">

                          <!-- Eye icon -->
                          <i class="bi bi-eye-slash toggle-password" onclick="togglePassword()"
                            style="position: absolute; top: 50%; right: 17px; transform: translateY(-50%); cursor: pointer;"></i>
                        </div>
                      </div>
                    </div>
                    @endif


                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="address" class="col-sm-6 col-form-label fontweight">Address*</label>
                        <div class="col-sm-6">
                          <textarea type="text" name="address" rows="1" class="form-control input-design" id="address"
                            placeholder="Address" value="{{ $crew['address'] ?? '' }}"
                            required>{{ $crew['address'] ?? '' }}</textarea>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="pincode" class="col-sm-6 col-form-label fontweight">PIN Code*</label>
                        <div class="col-sm-6">
                          <input type="text" name="pincode" class="form-control input-design validate-numeric"
                            id="pincode" placeholder="PIN Code" maxlength="6" value="{{ $crew['pincode'] ?? '' }}"
                            required>
                        </div>
                      </div>
                    </div>



                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="state" class="col-sm-6 col-form-label fontweight">State*</label>
                        <div class="col-sm-6">
                          <input type="text" class="form-control input-design" name="state" id="state"
                            placeholder="State" value="{{ old('state', $crew['state'] ?? '') }}" required readonly>
                        </div>
                      </div>
                    </div>





                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="city" class="col-sm-6 col-form-label fontweight">City*</label>
                        <div class="col-sm-6">
                          <input type="text" class="form-control input-design" name="city" id="city" placeholder="City"
                            value="{{ old('city', $crew['city'] ?? '') }}" required readonly>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="row">
                        <label for="crewImage" class="col-sm-6 col-form-label fontweight">Crew Image

                        </label>

                        <div class="col-sm-6">
                          <div class="drop-zone d-flex align-items-center gap-2" id="dropZoneImage">
                            <i class="fa fa-upload"></i>
                            <span>Upload</span>
                            <input type="file" id="crewImage" name="crew_image" accept="image/*">
                          </div>

                          <!-- Image Preview -->

                          <div class="mt-2">
                            <img src="{{ !empty($crew['crew_image']) ? $baseUrl . '/storage/' . $crew['crew_image'] : '#' }}"
                              class="img-thumbnail logo-preview"
                              style="max-height: 30px; {{ empty($crew['crew_image']) ? 'display:none;' : '' }}">
                          </div>
                        </div>
                      </div>
                    </div>


                    <div class="col-md-4">
                      <div class="row">
                        <label for="crewDocs" class="col-sm-6 col-form-label fontweight">
                          Crew Doc
                        </label>
                        <div class="col-sm-6">
                          <div class="drop-zone d-flex align-items-center gap-2" id="dropZoneDocs">
                            <i class="fa fa-upload"></i>
                            <span>Upload</span>
                            <input type="file"
                              id="crewDocs"
                              name="crew_doc"
                              accept=".pdf,.doc,.docx">
                          </div>
                          <small class="text-muted">* Max file size: 2MB</small>

                          @php
                          $ext = !empty($crew['crew_doc']) ? pathinfo($crew['crew_doc'], PATHINFO_EXTENSION) : '';
                          $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                          @endphp

                          <div class="mt-2">
                            @if (!empty($crew['crew_doc']))
                            @if ($isImage)
                            <a id="crewDocPreviewLink" href="{{ $baseUrl . '/storage/' . $crew['crew_doc'] }}" target="_blank">
                              <img id="crewDocPreview" src="{{ $baseUrl . '/storage/' . $crew['crew_doc'] }}"
                                class="img-thumbnail doc-preview" style="max-height: 40px;">
                            </a>
                            @else
                            <a id="crewDocPreviewLink"
                              href="{{ $baseUrl . '/storage/' . $crew['crew_doc'] }}"
                              target="_blank"
                              class="btn btn-sm btn-outline-primary">
                              <i class="fa fa-file-alt"></i> View Document
                            </a>
                            <img id="crewDocPreview" class="d-none" />
                            @endif
                            @else
                            <a id="crewDocPreviewLink" href="#" class="d-none" target="_blank">
                              <img id="crewDocPreview" src="#" class="img-thumbnail d-none" width="40">
                            </a>
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>


                    <div class="col-md-4">
                      <div class="row align-items-center">
                        <label for="remarks" class="col-sm-6 col-form-label fontweight mb-3">Remarks</label>
                        <div class="col-sm-6 mb-2">
                          <textarea class="form-control input-design" name="comments" id="comments"
                            placeholder="Enter Remarks" rows="1">{{ $crew['comments'] ?? '' }}</textarea>
                        </div>
                      </div>
                    </div>

                    <!-- Salary -->
                    <div class="col-md-4 mt-1" id="salaryDiv">
                      <div class="row align-items-center">
                        <label for="salary" class="col-sm-6 col-form-label fontweight">Salary*</label>
                        <div class="col-sm-6">
                          <input type="text"
                            name="salary"
                            id="salary"
                            class="form-control input-design validate-numeric"
                            value="{{ $crew['salary'] ?? '' }}"
                            placeholder="Salary Per Month">
                        </div>
                      </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-4 mt-1">
                      <div class="row align-items-center">
                        <label for="status" class="col-sm-6 col-form-label fontweight">Status*</label>
                        <div class="col-sm-6">
                          @php
                          $crew_status = isset($crew) ? $crew['status'] : '';
                          @endphp
                          <select class="form-control input-design" name="status" id="status" required>
                            <option value="" disabled {{ old('status', $crew_status) == '' ? 'selected' : '' }}>Select Status</option>
                            <option value="1" {{ old('status', $crew_status) == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $crew_status) == '0' ? 'selected' : '' }}>Inactive</option>
                          </select>
                        </div>
                      </div>
                    </div>


                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-12 ">
                <div class="container-design">
                  <div class="row g-3">
                    <div class="header-bg m">
                      <div class="fs-5 fw-bold">Crew Skills :-</div>
                    </div>
                    @php

                    $selectedSkillIds = explode(',', $crew['crew_skills'] ?? '');
                    @endphp

                    <div class="d-flex flex-wrap gap-2" id="crewSkillButtons">
                      @foreach ($crewSkills as $skill)
                      <button type="button"
                        class="btn btn-outline-primary btn-sm crew-skill-btn {{ in_array($skill['id'], $selectedSkillIds) ? 'active' : '' }}"
                        data-type="{{ $skill['crew_type'] }}" data-id="{{ $skill['id'] }}" onclick="toggleSkill(this)">
                        {{ $skill['skill_name'] }}
                      </button>
                      @endforeach
                    </div>

                    <div id="selectedSkills">
                      @foreach($selectedSkillIds as $id)
                      <input type="hidden" class="skill-input" name="crew_skills[]" value="{{ $id }}">

                      @endforeach
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-center">
              <button type="button" class="btn btn-outline-dark btn-sm me-2"
                style="border-radius: 10px;">Cancel</button>
              <button type="submit" class="btn btn-primary btn-sm btn-style">
                {{ isset($crew) ? 'Update' : 'Submit' }} </button>
            </div>
          </form>


          <div id="responseMessage"></div>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="changePasswordModalLabel">
          <i class="fas fa-key me-2"></i>Change Password
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Alert for messages -->
        <div id="alertContainer"></div>

        <form id="crewChangePasswordForm" enctype="multipart/form-data">
          @csrf

          <!-- New Password -->
          <div class="mb-3">
            <label class="form-label fontweight">New Password*</label>
            <div class="input-group">
              <input type="password" class="form-control" name="new_password" id="new_password" placeholder="Enter new password" required>
              <span class="input-group-text toggle-password" data-target="new_password">
                <i class="fas fa-eye"></i>
              </span>
            </div>
          </div>

          <!-- Confirm Password -->
          <div class="mb-3">
            <label class="form-label fontweight">Confirm Password*</label>
            <div class="input-group">
              <input type="password" class="form-control" name="new_password_confirmation" id="new_password_confirmation" placeholder="Confirm new password" required>
              <span class="input-group-text toggle-password" data-target="new_password_confirmation">
                <i class="fas fa-eye"></i>
              </span>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer d-flex justify-content-center">
        <button type="button" class="btn btn-outline-dark btn-sm me-2" style="border-radius: 10px;" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" form="crewChangePasswordForm" class="btn btn-primary btn-sm btn-style">
          <i class="fas fa-save me-1"></i>Update Password
        </button>
      </div>
    </div>
  </div>
</div>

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


<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Initialize toggle functionality when the modal is shown
    const changePasswordModal = document.getElementById('changePasswordModal');
    if (changePasswordModal) {
      changePasswordModal.addEventListener('shown.bs.modal', function() {
        document.querySelectorAll('.toggle-password').forEach(icon => {
          icon.addEventListener('click', () => {
            const targetId = icon.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const iconElement = icon.querySelector('i');

            if (!input || !iconElement) {
              console.error(`Input or icon element not found for target: ${targetId}`);
              return;
            }

            if (input.type === 'password') {
              input.type = 'text';
              iconElement.classList.remove('fa-eye');
              iconElement.classList.add('fa-eye-slash');
            } else {
              input.type = 'password';
              iconElement.classList.remove('fa-eye-slash');
              iconElement.classList.add('fa-eye');
            }
          });
        });
      });
    }
  });
</script>

<script>
  document.getElementById('crewChangePasswordForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = this;
    const newPassword = form.querySelector('#new_password').value;
    const confirmPassword = form.querySelector('#new_password_confirmation').value;

    // Client-side match check
    if (newPassword !== confirmPassword) {
      await Swal.fire({
        icon: 'warning',
        title: 'Mismatch',
        text: 'New password and confirm password do not match.',
      });
      return;
    }

    const formData = new FormData(form);
    const jwtToken = await fetchJwtToken();
    if (!jwtToken) return;

    // ✅ User ID from blade
    const crewEmail = @json($crew['crew_email'] ?? '');

    if (!crewEmail) {
      await Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'User Email not found in blade template.'
      });
      return;
    }

    const url = `${API_BASE_URL}/user/crewChangePassword/${crewEmail}`;

    try {
      const response = await fetch(url, {
        method: 'POST',
        headers: {
          'Authorization': 'Bearer ' + jwtToken,
          'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
        },
        body: formData
      });

      const result = await response.json();

      if (response.ok) {
        await Swal.fire({
          icon: 'success',
          title: 'Password Changed',
          text: result.message || 'Your password has been updated successfully.',
          confirmButtonText: 'OK'
        });

        form.reset();
        window.location.href = "{{ route('api.dashboard') }}";

      } else if (response.status === 422) {
        if (result.errors) {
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
        } else {
          await Swal.fire({
            icon: 'error',
            title: 'Error',
            text: result.message || 'Validation failed.'
          });
        }
      } else {
        await Swal.fire({
          icon: 'error',
          title: 'Error',
          text: result.message || 'Unexpected error occurred.'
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
  const crewId = @json($crew['id'] ?? null);
</script>

<script>
  document.getElementById('crewForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const isEdit = crewId !== null;
    // const imageInput = document.getElementById('crewImage');
    // const docInput = document.getElementById('crewDocs');

    // const imageExists = imageInput.files.length > 0;
    // const docExists = docInput.files.length > 0;

    // if (!isEdit && (!imageExists || !docExists)) {
    //   alert('Please upload both image and document.');
    //   return;
    // }


    const form = e.target;
    const formData = new FormData(form);
    // Confirmation dialog
    const confirmation = await Swal.fire({
      title: isEdit ? 'Update Crew' : 'Create Crew',
      text: isEdit ? 'Are you sure you want to update this crew member?' : 'Are you sure you want to create a new crew-editor member?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: isEdit ? 'Update' : 'Create',
      cancelButtonText: 'Cancel',
      reverseButtons: true
    });

    if (!confirmation.isConfirmed) return;

    const jwtToken = await fetchJwtToken();
    if (!jwtToken) return;

    if (isEdit) {
      formData.append('_method', 'PUT');
    }


    const url = isEdit ?
      `${API_BASE_URL}/crews/${crewId}` :
      `${API_BASE_URL}/crews`;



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
        const crewId = document.getElementById('crewId').value;
        await Swal.fire({
          icon: 'success',
          title: 'Success',
          html: `Your crew member has been ${isEdit ? 'updated' : 'created'} successfully!<br>ID: <strong>${crewId}</strong>`,
          showConfirmButton: false,
          timer: 1500
        });
        setTimeout(() => {
          window.location.href = "{{ route('api.crew.show') }}";
        }, 500);

      } else if (response.status === 422) {

        let errorMessages = '';
        for (const field in result.errors) {
          errorMessages += `• ${result.errors[field][0]}\n`;
        }
        await Swal.fire({
          icon: 'error',
          title: 'Validation Error',
          html: `<div class="text-start">${errorMessages}</div>`,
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
        text: error.message || 'Something went wrong. Please try again.',
        confirmButtonText: 'OK'
      });
    }
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const crewInput = document.getElementById("crewDocs");
    const preview = document.getElementById("crewDocPreview");
    const previewLink = document.getElementById("crewDocPreviewLink");

    if (crewInput && preview && previewLink) {
      crewInput.addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const ext = file.name.split('.').pop().toLowerCase();
        const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
        const blobUrl = URL.createObjectURL(file);

        previewLink.href = blobUrl;
        previewLink.target = "_blank";
        previewLink.classList.remove("d-none");

        if (isImage) {
          preview.src = blobUrl;
          preview.classList.remove("d-none");
          previewLink.innerHTML = `<img src="${blobUrl}" class="img-thumbnail" style="max-height: 40px;">`;
        } else {
          preview.classList.add("d-none");
          preview.src = "";
          previewLink.innerHTML = `<i class="fa fa-file-alt text-primary"></i> View Document`;
        }
      });
    }
  });
</script>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('crewType');
    if (select) {
      filterSkillsByType(select.value);
    }
  });
</script>



@endsection