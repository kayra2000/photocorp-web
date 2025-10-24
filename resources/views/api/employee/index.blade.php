@extends('api.layout.app')
@section('content')


<div class="page-header">
    <div class="page-block">
        <div class="row d-flex align-items-center">
            <div class="col-md-12 col-lg-12  col-sm-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item"><a href="">User Registration</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
            @include('api.layout.alerts')

            <div class="row align-items-center">
                <div class="col-md-4">
                    <h5 class="card-title m-0 text-primary">Create Employee</h5>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <form id="employeeDetailsForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="company_id" value="{{$company_id}}">
                    <div class="card-body pt-0">
                        <div class="row">
                            <div class="header-bg mb-2 d-flex justify-content-between align-items-center">
                                <div class="fs-5 fw-bold">Employee Details :-</div>

                                @if($employeeDetails !== [])
                                <button type="button" class="btn btn-sm btn-outline-dark d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                    <svg class="pc-icon me-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M6 10v-4c0-3.313 2.687-6 6-6s6 2.687 6 6v4h1c1.103 0 2 .897 2 2v8c0 1.103-.897 2-2 2H5c-1.103 0-2-.897-2-2v-8c0-1.103.897-2 2-2h1zm2 0h8v-4c0-2.206-1.794-4-4-4s-4 1.794-4 4v4z" />
                                    </svg>
                                    <span>Change Password</span>
                                </button>
                                @endif
                            </div>


                            <div class="col-md-12 col-lg-12  col-sm-12">
                                <div class="container-design">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="employeeId"
                                                    class="col-sm-6 col-form-label fontweight">Employee Id*</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="employeeId"
                                                        class="form-control input-design" id="employeeIdInput" value="{{ $employeeDetails['employeeId'] ?? 'EMP01' }}"
                                                        placeholder="Employee Id" readonly>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <!-- Mobile No -->
                                            <div class="row align-items-center">
                                                <label for="nameInput" class="col-sm-6 col-form-label fontweight"
                                                    id="nameLabel">Name*</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="emp_name" class="form-control input-design"
                                                        id="empNameInput" placeholder="Employee Name" value="{{ $employeeDetails['emp_name'] ?? '' }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="mobileInput" class="col-sm-6 col-form-label fontweight"
                                                    id="mobileInput">Mobile No*</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="mobile_no"
                                                        class="form-control input-design validate-numeric"
                                                        id="mobileInput" placeholder="Mobile No." maxlength="10"
                                                        value="{{ $employeeDetails['mobile_no'] ?? '' }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <!-- contact_person -->
                                            <div class=" row align-items-center">
                                                <label for="alternateInput" class="col-sm-6 col-form-label fontweight"
                                                    id="alternateInput">Alternate Number</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="alternate_nu"
                                                        class="form-control input-design validate-numeric" id="alternateInput" value="{{ $employeeDetails['alternate_nu'] ?? '' }}"
                                                        placeholder="Alternate Number" maxlength="10">
                                                </div>
                                            </div>
                                        </div>



                                        <!-- AlternateMobile no -->

                                        <div class="col-md-4">
                                            <div class=" row align-items-center">
                                                <label for="companyEmailInput"
                                                    class="col-sm-6 col-form-label fontweight"
                                                    id="companyEmailLabel">Company Email Id</label>
                                                <div class="col-sm-6">
                                                    <input type="email" name="companyEmail"
                                                        class="form-control input-design" id="companyEmailInput"
                                                        placeholder="Company Email Id" value="{{ $employeeDetails['companyEmail'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="personalEmailInput"
                                                    class="col-sm-6 col-form-label fontweight"
                                                    id="personalEmailLabel">Personal Email Id*</label>
                                                <div class="col-sm-6">
                                                    <input type="email" name="personalEmail"
                                                        class="form-control input-design" id="personalEmailInput"
                                                        placeholder="Personal Email Id" value="{{ $employeeDetails['personalEmail'] ?? '' }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="F_spouse" class="col-sm-6 col-form-label fontweight"
                                                    id="F_spouseLabel">Father/Spouse*</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="F_spouse" class="form-control input-design"
                                                        id="F_spouseInput" placeholder="Father/Spouse" value="{{ $employeeDetails['F_spouse'] ?? '' }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="designation" class="col-sm-6 col-form-label fontweight"
                                                    id="designation">Designation</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="designation"
                                                        class="form-control input-design" id="designationInput"
                                                        placeholder="Designation" value="{{ $employeeDetails['designation'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="designationInput" class="col-sm-6 col-form-label fontweight"
                                                    id="departmentLabel">Department</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="department"
                                                        class="form-control input-design" id="designationInput"
                                                        placeholder="Department" value="{{ $employeeDetails['department'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="joinDateInput" class="col-sm-6 col-form-label fontweight"
                                                    id="joinDateLabel">Date of Joining</label>
                                                <div class="col-sm-6">
                                                    <input type="date" name="joinDate" class="form-control input-design"
                                                        id="joinDateInput" placeholder="Join Date" value="{{ $employeeDetails['joinDate'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="aadharInput" class="col-sm-6 col-form-label fontweight"
                                                    id="aadharLabel">Aadhar No.</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="aadhar"
                                                        class="form-control input-design validate-numeric"
                                                        id="altMobileNoInput" maxlength="12"
                                                        placeholder="Enter Aadhar No." value="{{ $employeeDetails['aadhar'] ?? '' }}" >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="panInput" class="col-sm-6 col-form-label fontweight"
                                                    id="panLabel">PAN</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="pan_card" class="form-control input-design"
                                                        id="panInput" placeholder="PAN Card" value="{{ $employeeDetails['pan_card'] ?? '' }}" maxlength="10">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="employeeType" class="col-sm-6 col-form-label fontweight"
                                                    id="employeeTypeLabel">
                                                    Employee Type*
                                                </label>
                                                <div class="col-sm-6">
                                                    <select class="form-select" id="employeeType" name="employee_type"
                                                        required>
                                                        <option value="">Select Type</option>
                                                        <option value="permanent" {{ old('employee_type', $employeeDetails['employee_type'] ?? '') == 'permanent' ? 'selected' : '' }}>Permanent</option>
                                                        <option value="contractual" {{ old('employee_type', $employeeDetails['employee_type'] ?? '') == 'contractual' ? 'selected' : '' }}>Contractual</option>
                                                        <option value="intern" {{ old('employee_type', $employeeDetails['employee_type'] ?? '') == 'intern' ? 'selected' : '' }}>Intern</option>
                                                        <option value="freelancer" {{ old('employee_type', $employeeDetails['employee_type'] ?? '') == 'freelancer' ? 'selected' : '' }}>Freelancer</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="workLocationInput"
                                                    class="col-sm-6 col-form-label fontweight"
                                                    id="workLocationLabel">Work Location</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="work_location"
                                                        class="form-control input-design" id="workLocationInput"
                                                        placeholder="Work Location" value="{{ $employeeDetails['work_location'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Example 3: Job Profile -->
                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label class="col-sm-6 col-form-label fontweight">Job Profile</label>
                                                <div class="col-sm-6">
                                                    <select class="form-select" id="jobProfile" name="jobProfile">
                                                        <option value="">Select Type</option>
                                                        <option value="Managing Director" {{ old('jobProfile', $employeeDetails['jobProfile'] ?? '') == 'Managing Director' ? 'selected' : '' }}>Managing Director</option>
                                                        <option value="Director" {{ old('jobProfile', $employeeDetails['jobProfile'] ?? '') == 'Director' ? 'selected' : '' }}>Director</option>
                                                        <option value="Finance" {{ old('jobProfile', $employeeDetails['jobProfile'] ?? '') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                                        <option value="HR & Admin" {{ old('jobProfile', $employeeDetails['jobProfile'] ?? '') == 'HR & Admin' ? 'selected' : '' }}>HR & Admin</option>
                                                        <option value="Sales Manager" {{ old('jobProfile', $employeeDetails['jobProfile'] ?? '') == 'Sales Manager' ? 'selected' : '' }}>Sales Manager</option>
                                                        <option value="Customer Relationship" {{ old('jobProfile', $employeeDetails['jobProfile'] ?? '') == 'Customer Relationship' ? 'selected' : '' }}>Customer Relationship Manager</option>
                                                        <option value="Sales Executive" {{ old('jobProfile', $employeeDetails['jobProfile'] ?? '') == 'Sales Executive' ? 'selected' : '' }}>Sales Executive</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="customerType"
                                                    class="col-sm-6 col-form-label fontweight">Employee Status*</label>
                                                <div class="col-sm-6">
                                                    <select class="form-control input-design" name="status" id="status"
                                                        required>
                                                        @php
                                                        $employee_status = $employeeDetails['status'] ?? '';
                                                        @endphp
                                                        <option value="" disabled {{ old('status', $employeeDetails['status'] ?? '') == '' ? 'selected' : '' }}>
                                                            Select Status
                                                        </option>


                                                        <option value="1" {{ old('status', $employee_status) == '1' ? 'selected' : 'selected' }}>Active</option>
                                                        <option value="0" {{ old('status', $employee_status) == '0' ? 'selected' : '' }}>Inactive</option>
                                                    </select>

                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="statusReasonInput"
                                                    class="col-sm-6 col-form-label fontweight"
                                                    id="statusReasonLabel">Status Reason</label>
                                                <div class="col-sm-6">
                                                    <textarea type="text" name="statusReason"
                                                        class="form-control input-design" rows="1"
                                                        id="statusReasonInput" placeholder="Status Reason">{{ $employeeDetails['statusReason'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        @if(empty($employeeDetails['password']))
                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="emp_password" class="col-sm-6 col-form-label fontweight">Password*</label>
                                                <div class="col-sm-6 position-relative">
                                                    <input type="password" name="emp_password" value=""
                                                        class="form-control input-design" id="emp_password" placeholder="Enter Password" required>

                                                    <!-- Eye icon -->
                                                    <i class="bi bi-eye-slash toggle-password" onclick="empTogglePassword()"
                                                        style="position: absolute; top: 50%; right: 17px; transform: translateY(-50%); cursor: pointer;"></i>
                                                </div>
                                            </div>
                                        </div>
                                        @endif


                                        <!-- Example 1: Document Attachments -->
                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label class="col-sm-6 col-form-label fontweight">Documents
                                                </label>
                                                <div class="col-sm-6">
                                                    <div class="drop-zone d-flex align-items-center gap-2" id="dropZoneDocs">
                                                        <i class="fa fa-upload"></i>
                                                        <span>Upload</span>

                                                        <input type="file" id="empDocs" name="attachmentDocument" value="{{ $employeeDetails['attachmentDocument'] ?? '' }}"
                                                            accept="application/pdf" class="d-none" {{ empty($employeeDetails['attachmentDocument']) ? '' : '' }}>
                                                    </div>

                                                    {{-- File preview (PDF or image) --}}
                                                    @php
                                                    $ext = !empty($employeeDetails['attachmentDocument']) ? pathinfo($employeeDetails['attachmentDocument'], PATHINFO_EXTENSION) : '';
                                                    $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                    @endphp

                                                    <div class="mt-2">
                                                        @if (!empty($employeeDetails['attachmentDocument']))
                                                        @if ($isImage)
                                                        <a id="empDocPreviewLink" href="{{ $baseUrl . '/storage/' . $employeeDetails['attachmentDocument'] }}" target="_blank">
                                                            <img id="empDocPreview" src="{{ $baseUrl . '/storage/' . $employeeDetails['attachmentDocument'] }}"
                                                                class="img-thumbnail doc-preview" style="max-height: 40px;">
                                                        </a>
                                                        @else
                                                        <a id="empDocPreviewLink"
                                                            href=" {{ $baseUrl . '/storage/' . $employeeDetails['attachmentDocument'] }}"
                                                            target="_blank"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="fa fa-file-alt"></i> View Document
                                                        </a>
                                                        <img id="empDocPreview" class="d-none" />
                                                        @endif
                                                        @else
                                                        <a id="empDocPreviewLink" href="#" class="d-none" target="_blank">
                                                            <img id="empDocPreview" src="#" class="img-thumbnail d-none" width="40">
                                                        </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Example 2: Upload Picture -->
                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label class="col-sm-6 col-form-label fontweight">Upload Picture</label>
                                                <div class="col-sm-6">
                                                    <div class="drop-zone d-flex align-items-center gap-2" id="dropZoneImage" style="cursor: pointer;">
                                                        <i class="fa fa-upload"></i>
                                                        <span>Upload</span>
                                                        <span class="file-name text-muted small" style="display: none;"></span>
                                                        <input type="file" name="uploadPicture" accept="image/*" class="" id="uploadInputImage" style="display: none;">
                                                    </div>

                                                    <!-- Image Preview -->
                                                    <div class="mt-2">
                                                        <img src="{{ !empty($employeeDetails['uploadPicture']) ? $baseUrl . '/storage/' . $employeeDetails['uploadPicture'] : '#' }}"
                                                            class="img-thumbnail logo-preview"
                                                            style="max-height: 30px; {{ empty($employeeDetails['uploadPicture']) ? 'display:none;' : '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="currentInput" class="col-sm-6 col-form-label fontweight"
                                                    id="currentLabel">Current Address*</label>
                                                <div class="col-sm-6">
                                                    <textarea type="text" name="currentAddress"
                                                        class="form-control input-design" id="currentAddress" rows="1"
                                                        placeholder="Current Address" required>{{ $employeeDetails['currentAddress'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="permanentInput" class="col-sm-6 col-form-label fontweight"
                                                    id="permanentInput">Permanent Address</label>
                                                <div class="col-sm-6">
                                                    <textarea type="text" name="permanentAddress"
                                                        class="form-control input-design" id="permanentAddress" rows="1"
                                                        placeholder="Permanent Address">{{ $employeeDetails['permanentAddress'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                         <div class="col-md-4">
                                            
                                            <div class=" row align-items-center">
                                                <label for="salaryInput" class="col-sm-6 col-form-label fontweight"
                                                    id="salaryInput">Salary per month</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="salary"
                                                        class="form-control input-design validate-numeric" id="salaryInput" value="{{ $employeeDetails['salary'] ?? '' }}"
                                                        placeholder="Salary">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="remark" class="col-sm-6 col-form-label fontweight"
                                                    id="remark">Remarks</label>
                                                <div class="col-sm-6">
                                                    <textarea type="text" name="remark" rows="1"
                                                        class="form-control input-design" id="remark" maxlength="10"
                                                        placeholder="Remark">{{ $employeeDetails['remark'] ?? '' }}</textarea>

                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="header-bg my-3">
                                <div class="fs-5 fw-bold">Bank Details :-</div>
                            </div>
                            <div class="col-md-12 col-lg-12  col-sm-12">
                                <div class="container-design">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="bankName" class="col-sm-6 col-form-label fontweight">Bank
                                                    Name</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="bank_name"
                                                        class="form-control input-design" id="bankNameInput" value="{{ $employeeDetails['bank_name'] ?? '' }}"
                                                        placeholder="bank Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <!-- Mobile No -->
                                            <div class="mb-3  row align-items-center">
                                                <label for="branchName" class="col-sm-6 col-form-label fontweight"
                                                    id="branchName">Branch Name</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="branch_name"
                                                        class="form-control input-design" id="branchInput"
                                                        placeholder="Branch Name" value="{{ $employeeDetails['branch_name'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-4">
                                            <div class="row align-items-center">
                                                <label for="bankAccount" class="col-sm-6 col-form-label fontweight"
                                                    id="bankAccount">Bank Account No.</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="bankAccount"
                                                        class="form-control input-design validate-numeric"
                                                        id="bankAccount" placeholder="Bank Account No." value="{{ $employeeDetails['bankAccount'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>



                                        <div class="col-md-4">
                                            <!-- contact_person -->
                                            <div class="row align-items-center">
                                                <label for="ifscCode" class="col-sm-6 col-form-label fontweight"
                                                    id="ifscCode">IFSC Code</label>
                                                <div class="col-sm-6">
                                                    <input type="text" name="ifscCode" class="form-control input-design"
                                                        id="ifscCode" value="{{ $employeeDetails['ifscCode'] ?? '' }}" placeholder="IFSC Code">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="d-flex align-items-center justify-content-center">
                        <button type="button" class="btn btn-outline-dark btn-sm me-2"
                            style="border-radius: 10px;">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm btn-style">Submit</button>
                    </div>
                </form>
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

                <form id="empChangePasswordForm" enctype="multipart/form-data">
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
                <button type="submit" form="empChangePasswordForm" class="btn btn-primary btn-sm btn-style">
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
    document.getElementById('empChangePasswordForm').addEventListener('submit', async function(e) {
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
        const userEmail = @json($employeeDetails['personalEmail'] ?? '');

        if (!userEmail) {
            await Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'User Email not found in blade template.'
            });
            return;
        }

        const url = `${API_BASE_URL}/user/empChangePassword/${userEmail}`;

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
    window.loginUrl = "{{ route('api.login') }}";
</script>

<script>
    const employeeDetailsId = @json($employeeDetails['id'] ?? null);
</script>
<script>
    document.getElementById('employeeDetailsForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const isEdit = typeof employeeDetailsId !== 'undefined' && employeeDetailsId !== null;

        try {
            // Confirmation dialog
            const confirmation = await Swal.fire({
                title: isEdit ? 'Update Employee' : 'Create Employee',
                text: isEdit ? 'Are you sure you want to update this Employee?' : 'Are you sure you want to create a new Employee?',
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
                `${API_BASE_URL}/employeeDetailsUpdate/${employeeDetailsId}` :
                `${API_BASE_URL}/employeeDetails`;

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
                const employIdDisplay = formData.get('employeeId');

                await Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    html: `Your employee has been successfully ${isEdit ? 'updated' : 'created'}.<br><strong>Employee ID:</strong> <span style="color:blue;">${employIdDisplay}</span>`,
                    timer: 2000,
                    showConfirmButton: false
                });

                // Redirect after delay
                setTimeout(() => {
                    window.location.href = "{{ route('api.employee.show') }}";
                }, 600);
            } else if (response.status === 422) {
                let errorHtml = '<ul class="mb-0 ps-3 small">';
                for (let field in result.errors) {
                    result.errors[field].forEach(msg => {
                        errorHtml += `<li>${msg}</li>`;
                    });
                }
                errorHtml += '</ul>';
                showAlert('warning', `<strong class="d-block">Validation errors:</strong>${errorHtml}`);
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
                    showAlert('error', errorMsg || 'Unauthorized. Please log in.');
                }
            } else {
                showAlert('error', result.message || 'An error occurred.');
            }
        } catch (error) {
            showAlert('error', error.message || 'Something went wrong.');
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const crewInput = document.getElementById("empDocs");
        const previewImage = document.getElementById("empDocPreview");
        const previewLink = document.getElementById("empDocPreviewLink");

        if (crewInput && previewImage && previewLink) {
            crewInput.addEventListener("change", function(e) {
                const file = e.target.files[0];
                if (!file) return;

                const ext = file.name.split('.').pop().toLowerCase();
                const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
                const blobUrl = URL.createObjectURL(file);

                previewLink.href = blobUrl;
                previewLink.classList.remove("d-none");

                if (isImage) {
                    previewImage.src = blobUrl;
                    previewImage.classList.remove("d-none");
                    previewLink.innerHTML = `<img src="${blobUrl}" class="img-thumbnail" style="max-height: 40px;">`;
                } else {
                    previewImage.classList.add("d-none");
                    previewImage.src = "";
                    previewLink.innerHTML = `<i class="fa fa-file-pdf text-danger me-1"></i> View Document`;
                }
            });
        }
    });
</script>


<script>
    function empTogglePassword() {
        const passwordInput = document.getElementById("emp_password");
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
    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', () => {
            const input = document.getElementById(icon.getAttribute('data-target'));
            const iconElement = icon.querySelector('i');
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
</script>


<!-- Footer Start -->
@endsection
<!-- Footer End -->