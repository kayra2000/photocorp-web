<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->

<!-- [ Header ] end -->

<style>
  .table {
    height: 160px;
  }
</style>

<!-- [ Main Content ] start -->
<div class="page-header">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12 col-sm-12 col-lg-12">
        <ul class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

          <li class="breadcrumb-item"><a href="">User Registration</a></li>
          <li class="breadcrumb-item" aria-current="page">Employee Report</li>
        </ul>
      </div>
    </div>

    @include('api.layout.alerts')


    <div class="row align-items-center">
      <div class="col-md-4">
        <h5 class="card-title m-0 text-primary">Employee Details Report</h5>
      </div>
      <div class="col-md-4  d-flex justify-content-center">
        <div class="total-enquiry-badge bg-light p-2 rounded">
          <span class="fw-medium">Total Employees:</span>
          <span class="badge bg-primary ms-2" id="totalCount">{{ count($employeeDetails ?? []) }}</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="d-flex justify-content-end align-items-center gap-2">

          <div class="column-toggle-wrapper">
            <button type="button" class="btn btn-outline-secondary btn-sm" id="toggleBtn">
              <i class="fas fa-columns"></i> Manage Columns
            </button>
            <div class="column-dropdown" id="columnDropdownWrapper">
              <div id="columnDropdown"></div>
            </div>
          </div>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center"
              type="button"
              id="exportDropdown"
              data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="fas fa-download me-1"></i>
              <span class="d-none d-md-inline">Export</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="exportDropdown">
              <li><a class="dropdown-item export-option" href="#" id="exportExcel"><i class="fas fa-file-excel text-success me-2"></i>Excel</a></li>
              <li><a class="dropdown-item export-option" href="#" id="exportCSV"><i class="fas fa-file-alt text-info me-2"></i>CSV</a></li>
              <li><a class="dropdown-item export-option" href="#" id="exportPDF"><i class="fas fa-file-pdf text-danger me-2"></i>PDF</a></li>
            </ul>
          </div>
          <button type="button" class="btn btn-outline-warning btn-sm" id="clearAllFilters">
            <i class="fa fa-refresh" aria-hidden="true"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="content">
  <div class="card first-card">
    <div class="card second-card">
      <div class="card-body p-0">
        <div class="table-container">
          <table class="table table-hover customPersistTable fixed-header-table" id="employTable">
            <thead class="thead-red">
              <tr id="headerRow">
                <th scope="col">Action</th>

                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Employee Id</span>
                      <i class="fas fa-filter filter-icon" data-column="emp-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-emp-id">
                      <div class="filter-header">Filter Employee ID</div>
                      <div class="filter-options" id="options-emp-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="emp-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="emp-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Employee Name</span>
                      <i class="fas fa-filter filter-icon" data-column="empName-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-empName-id">
                      <div class="filter-header">Filter Employee Name</div>
                      <div class="filter-options" id="options-empName-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="empName-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="empName-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Mobile No</span>
                      <i class="fas fa-filter filter-icon" data-column="mobile-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-mobile-id">
                      <div class="filter-header">Filter Mobile No.</div>
                      <div class="filter-options" id="options-mobile-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="mobile-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="mobile-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Alternate Mobile No.</span>
                      <i class="fas fa-filter filter-icon" data-column="altMobile-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-altMobile-id">
                      <div class="filter-header">Filter Alternate Mobile No.</div>
                      <div class="filter-options" id="options-altMobile-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="altMobile-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="altMobile-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Company Email</span>
                      <i class="fas fa-filter filter-icon" data-column="compEmail-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-compEmail-id">
                      <div class="filter-header">Filter Company Email</div>
                      <div class="filter-options" id="options-compEmail-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="compEmail-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="compEmail-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Personal Email</span>
                      <i class="fas fa-filter filter-icon" data-column="perEmail-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-perEmail-id">
                      <div class="filter-header">Filter Personal Email</div>
                      <div class="filter-options" id="options-perEmail-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="perEmail-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="perEmail-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Father/Spouse</span>
                      <i class="fas fa-filter filter-icon" data-column="father-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-father-id">
                      <div class="filter-header">Filter Father/Spouse</div>
                      <div class="filter-options" id="options-father-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="father-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="father-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Designation</span>
                      <i class="fas fa-filter filter-icon" data-column="desg-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-desg-id">
                      <div class="filter-header">Filter Designation</div>
                      <div class="filter-options" id="options-desg-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="desg-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="desg-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Department</span>
                      <i class="fas fa-filter filter-icon" data-column="dep-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-dep-id">
                      <div class="filter-header">Filter Department</div>
                      <div class="filter-options" id="options-dep-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="dep-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="dep-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Join Date</span>
                      <i class="fas fa-filter filter-icon" data-column="join-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-join-id">
                      <div class="filter-header">Filter Join Date</div>
                      <div class="filter-options" id="options-join-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="join-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="join-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Aadhar</span>
                      <i class="fas fa-filter filter-icon" data-column="aadhar-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-aadhar-id">
                      <div class="filter-header">Filter Aadhar</div>
                      <div class="filter-options" id="options-aadhar-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="aadhar-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="aadhar-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>PAN Card</span>
                      <i class="fas fa-filter filter-icon" data-column="pan-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-pan-id">
                      <div class="filter-header">Filter PAN Card</div>
                      <div class="filter-options" id="options-pan-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="pan-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="pan-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Employee Type</span>
                      <i class="fas fa-filter filter-icon" data-column="emptype-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-emptype-id">
                      <div class="filter-header">Filter Employee Type</div>
                      <div class="filter-options" id="options-emptype-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="emptype-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="emptype-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Work Location</span>
                      <i class="fas fa-filter filter-icon" data-column="work-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-work-id">
                      <div class="filter-header">Filter Work Location</div>
                      <div class="filter-options" id="options-work-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="work-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="work-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Job Profile</span>
                      <i class="fas fa-filter filter-icon" data-column="job-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-job-id">
                      <div class="filter-header">Filter Job Profile</div>
                      <div class="filter-options" id="options-job-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="job-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="job-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>

                <th>Attachment Document</th>
                <th>Upload Picture</th>
                <th>Status</th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Status Reason</span>
                      <i class="fas fa-filter filter-icon" data-column="reason-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-reason-id">
                      <div class="filter-header">Filter Status Reason</div>
                      <div class="filter-options" id="options-reason-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="reason-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="reason-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th>Password</th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Current Address</span>
                      <i class="fas fa-filter filter-icon" data-column="currAdd-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-currAdd-id">
                      <div class="filter-header">Filter Current Address</div>
                      <div class="filter-options" id="options-currAdd-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="currAdd-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="currAdd-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Permanent Address</span>
                      <i class="fas fa-filter filter-icon" data-column="perAdd-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-perAdd-id">
                      <div class="filter-header">Filter Permanent Address</div>
                      <div class="filter-options" id="options-perAdd-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="perAdd-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="perAdd-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>

                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Salary</span>
                      <i class="fas fa-filter filter-icon" data-column="salary-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-salary-id">
                      <div class="filter-header">Filter Salary</div>
                      <div class="filter-options" id="options-salary-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="salary-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="salary-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>

                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Remark</span>
                      <i class="fas fa-filter filter-icon" data-column="remark-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-remark-id">
                      <div class="filter-header">Filter Remark</div>
                      <div class="filter-options" id="options-remark-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="remark-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="remark-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Bank Name</span>
                      <i class="fas fa-filter filter-icon" data-column="bankName-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-bankName-id">
                      <div class="filter-header">Filter Bank Name</div>
                      <div class="filter-options" id="options-bankName-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="bankName-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="bankName-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Branch Name</span>
                      <i class="fas fa-filter filter-icon" data-column="branchName-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-branchName-id">
                      <div class="filter-header">Filter Branch Name</div>
                      <div class="filter-options" id="options-branchName-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="branchName-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="branchName-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Bank Account</span>
                      <i class="fas fa-filter filter-icon" data-column="bankAccount-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-bankAccount-id">
                      <div class="filter-header">Filter Bank Account</div>
                      <div class="filter-options" id="options-bankAccount-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="bankAccount-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="bankAccount-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>IFSC Code</span>
                      <i class="fas fa-filter filter-icon" data-column="ifsc-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-ifsc-id">
                      <div class="filter-header">Filter IFSC Code</div>
                      <div class="filter-options" id="options-ifsc-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="ifsc-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="ifsc-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>

              </tr>
            </thead>
            <tbody>

              @foreach($employeeDetails as $employeeDetail)
              <tr>
                <td>

                  <a href="#" class="edit-option" data-id="{{ $employeeDetail['employeeId'] ??'' }}"
                    data-url="{{ route('api.employee.edit', ['id' => $employeeDetail['id']]) }}"><i
                      class="fa fa-edit text-warning"></i></a>

                  <a href="#"
                    class="access-option"
                    title="Give Access to User"
                    data-id="{{ $employeeDetail['id'] ?? '' }}"
                    data-url="{{ route('api.users.access.show', ['id' => $employeeDetail['id']]) }}">
                    <i class="fa fa-check-circle text-success"></i>
                  </a>



                </td>
                <td>{{ $employeeDetail['employeeId'] ?? '—' }}</td>
                <td>{{ $employeeDetail['emp_name'] ?? '—' }}</td>
                <td>{{ $employeeDetail['mobile_no'] ?? '—' }}</td>
                <td>{{ $employeeDetail['alternate_nu'] ?? '—' }}</td>
                <td>{{ $employeeDetail['companyEmail'] ?? '—' }}</td>
                <td>{{ $employeeDetail['personalEmail'] ?? '—' }}</td>
                <td>{{ $employeeDetail['F_spouse'] ?? '—' }}</td>
                <td>{{ $employeeDetail['designation'] ?? '—' }}</td>
                <td>{{ $employeeDetail['department'] ?? '—' }}</td>
                <td>{{ $employeeDetail['joinDate'] ?? '—' }}</td>
                <td>{{ $employeeDetail['aadhar'] ?? '—' }}</td>
                <td>{{ $employeeDetail['pan_card'] ?? '—' }}</td>
                <td>{{ $employeeDetail['employee_type'] ?? '—' }}</td>
                <td>{{ $employeeDetail['work_location'] ?? '—' }}</td>
                <td>{{ $employeeDetail['jobProfile'] ?? '—' }}</td>

                <td>
                  @if($employeeDetail['attachmentDocument'])

                  <a href="{{ $baseUrl . '/storage/' . $employeeDetail['attachmentDocument'] ??'' }}" target="_blank" class="btn btn-sm btn-primary">
                    <i class="fa fa-eye"></i>
                  </a>

                  @else
                  <span class="text-muted">No document</span>
                  @endif
                </td>

                <td>
                  @if($employeeDetail['uploadPicture'])

                  <a href="{{ $baseUrl . '/storage/' . $employeeDetail['uploadPicture'] ?? '' }}" target="_blank">
                    <img src="{{ $baseUrl . '/storage/' . $employeeDetail['uploadPicture'] ?? '' }}"
                      alt="Picture Image" width="60" height="60"
                      style="object-fit: cover; border-radius: 4px;" />
                  </a>

                  @else
                  <span class="text-muted">No image</span>
                  @endif
                </td>
                <td>{{ $employeeDetail['status'] ?? '—' }}</td>
                <td>{{ $employeeDetail['statusReason'] ?? '—' }}</td>
                <td>{{ $employeeDetail['plan_password'] ?? '—' }}</td>
                <td>{{ $employeeDetail['currentAddress'] ?? '—' }}</td>
                <td>{{ $employeeDetail['permanentAddress'] ?? '—' }}</td>
                <td>{{ $employeeDetail['salary'] ?? '—' }}</td>

                <td>{{ $employeeDetail['remark'] ?? '—' }}</td>
                <td>{{ $employeeDetail['bank_name'] ?? '—' }}</td>
                <td>{{ $employeeDetail['branch_name'] ?? '—' }}</td>
                <td>{{ $employeeDetail['bankAccount'] ?? '—' }}</td>
                <td>{{ $employeeDetail['ifscCode'] ?? '—' }}</td>

              </tr>
              @endforeach

            </tbody>
          </table>
        </div>
        <!-- Modal for Filter -->
      </div>
    </div>
  </div>
</div>





<script>
  $(document).on('click', '.access-option', async function(e) {
    e.preventDefault();

    const id = $(this).data('id');
    const url = $(this).data('url');

    const confirm = await Swal.fire({
      title: 'Confirm Access',
      text: `Are you sure you want to give access to user ID: ${id}?`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Yes, Give Access',
      cancelButtonText: 'No'
    });

    if (confirm.isConfirmed) {
      window.location.href = url;
    }
  });
</script>




<script>
  $(document).on('click', '.edit-option', async function(e) {
    e.preventDefault();
    const id = $(this).data('id');
    const url = $(this).data('url');

    const confirm = await Swal.fire({
      title: 'Edit Confirmation',
      text: `Are you sure want to edit (ID: ${id})?`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Yes, Edit',
      cancelButtonText: 'Cancel'
    });

    if (confirm.isConfirmed) {
      window.location.href = url;
    }
  });
</script>


<script>
  class IntegratedTableManager {
    constructor() {
      this.activeFilters = {};
      this.columnData = {};
      this.sortableInstance = null;
      this.filterTypes = {
        "emp-id": "search",
        "empName-id": "search",
        "mobile-id": "search",
        "altMobile-id": "search",
        "compEmail-id": "search",
        "perEmail-id": "search",
        "father-id": "search",
        "desg-id": "search",
        "dep-id": "search",
        "join-id": "search",
        "aadhar-id": "search",
        "pan-id": "search",
        "emptype-id": "checkbox",
        "work-id": "search",
        "job-id": "search",
        "reason-id": "search",
        "currAdd-id": "search",
        "perAdd-id": "search",
        "salary-id": "search",
        "remark-id": "search",
        "bankName-id": "search",
        "branchName-id": "search",
        "bankAccount-id": "search",
        "ifsc-id": "search"
      };

      this.init();
    }

    init() {
      this.setupColumnToggle();
      this.setupDragDrop();
      this.setupFiltering();
      this.setupExportFunctionality();
      this.collectColumnData();
      this.populateFilterOptions();
    }

    // Column Toggle Functionality
    setupColumnToggle() {
      const table = document.getElementById("employTable");
      const headerRow = document.getElementById("headerRow");
      const dropdown = document.getElementById("columnDropdown");
      const toggleBtn = document.getElementById("toggleBtn");
      const dropdownWrapper = document.getElementById("columnDropdownWrapper");

      // Generate checkboxes for each column
      Array.from(headerRow.children).forEach((th, index) => {
        if (index === 0) return; // Skip Action column
        const label = document.createElement("label");
        const columnText = this.getCleanColumnText(th);
        label.innerHTML = `<input type="checkbox" class="col-toggle" data-col="${index}" checked> ${columnText}`;
        dropdown.appendChild(label);
      });
      // Handle column hide/show toggles
      document.querySelectorAll(".col-toggle").forEach(toggle => {
        toggle.addEventListener("change", () => {
          const colIndex = parseInt(toggle.getAttribute("data-col"));
          const allRows = table.querySelectorAll("tr");
          allRows.forEach(row => {
            if (row.children[colIndex]) {
              row.children[colIndex].classList.toggle("hidden", !toggle.checked);
            }
          });
        });
      });

      // Show/hide the dropdown
      toggleBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        dropdownWrapper.classList.toggle("open");
      });

      // Close dropdown when clicking outside
      document.addEventListener("click", (e) => {
        if (!dropdownWrapper.contains(e.target)) {
          dropdownWrapper.classList.remove("open");
        }
      });
    }

    // Drag and Drop Functionality
    setupDragDrop() {
      const table = document.getElementById("employTable");
      const headers = table.querySelectorAll("th");
      let dragSrcIndex = null;

      headers.forEach((header, index) => {
        header.addEventListener("dragstart", () => {
          dragSrcIndex = index;
        });

        header.addEventListener("dragover", (e) => {
          e.preventDefault();
        });

        header.addEventListener("drop", () => {
          if (dragSrcIndex === null || dragSrcIndex === index) return;

          for (const row of table.rows) {
            const cells = row.cells;
            if (dragSrcIndex < index) {
              row.insertBefore(cells[dragSrcIndex], cells[index + 1]);
            } else {
              row.insertBefore(cells[dragSrcIndex], cells[index]);
            }
          }

          dragSrcIndex = null;
        });
      });
    }



    // Filtering Functionality
    setupFiltering() {
      // Filter icon clicks
      document.querySelectorAll(".filter-icon").forEach((icon) => {
        icon.addEventListener("click", (e) => {
          e.stopPropagation();
          this.toggleFilterDropdown(icon.dataset.column);
        });
      });

      // Apply filter buttons
      document.querySelectorAll(".apply-filter").forEach((btn) => {
        btn.addEventListener("click", () => {
          this.applyFilter(btn.dataset.column);
        });
      });

      // Clear filter buttons
      document.querySelectorAll(".clear-filter").forEach((btn) => {
        btn.addEventListener("click", () => {
          this.clearFilter(btn.dataset.column);
        });
      });

      // Clear all filters button
      document.getElementById("clearAllFilters")?.addEventListener("click", () => {
        this.clearAllFilters();
      });

      // Close dropdowns when clicking outside
      document.addEventListener("click", (e) => {
        if (!e.target.closest(".filter-container")) {
          this.closeAllFilterDropdowns();
        }
      });

      // Filter tag removal
      document.addEventListener("click", (e) => {
        if (e.target.classList.contains("remove-filter")) {
          const column = e.target.dataset.column;
          const value = e.target.dataset.value;
          this.removeFilterValue(column, value);
        }
      });
    }


    setupExportFunctionality() {
      // Prevent interference with Bootstrap dropdown
      document.querySelectorAll('.export-option').forEach(option => {
        option.addEventListener('click', (e) => {
          e.preventDefault();
          e.stopPropagation(); // Prevent dropdown from closing immediately

          // Close the dropdown manually
          const dropdown = document.getElementById('exportDropdown');
          const bsDropdown = bootstrap.Dropdown.getInstance(dropdown);
          if (bsDropdown) {
            bsDropdown.hide();
          }

          // Handle the export
          if (e.currentTarget.id === 'exportExcel') {
            this.exportToExcel();
          } else if (e.currentTarget.id === 'exportCSV') {
            this.exportToCSV();
          } else if (e.currentTarget.id === 'exportPDF') {
            this.exportToPDF();
          }
        });
      });
    }

    exportToExcel() {
      const table = document.getElementById('employTable');
      const visibleRows = this.getVisibleTableData(table);

      // Create a worksheet
      const ws = XLSX.utils.aoa_to_sheet(visibleRows);

      // Create a workbook
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, "Crews Data");

      // Export the file as XLSX
      XLSX.writeFile(wb, 'Employee_Report.xlsx');
    }

    exportToCSV() {
      const table = document.getElementById('employTable');
      const visibleRows = this.getVisibleTableData(table);

      // Create CSV content with proper escaping
      let csvContent = visibleRows.map(row =>
        row.map(cell =>
          `"${cell.toString().replace(/"/g, '""')}"`
        ).join(',')
      ).join('\r\n');

      // Create and download file
      const blob = new Blob(["\uFEFF" + csvContent], { // UTF-8 BOM
        type: 'text/csv;charset=utf-8;'
      });
      const link = document.createElement('a');
      const url = URL.createObjectURL(blob);
      link.setAttribute('href', url);
      link.setAttribute('download', 'Employee_Report.csv');
      link.style.visibility = 'hidden';
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    }

    exportToPDF() {
      const {
        jsPDF
      } = window.jspdf;
      const doc = new jsPDF();
      const table = document.getElementById('employTable');
      const visibleRows = this.getVisibleTableData(table);

      // Extract headers and data
      const headers = visibleRows[0];
      const data = visibleRows.slice(1);

      // Add title
      doc.setFontSize(16);
      doc.text('Crew Report', 14, 15);

      // Create the PDF table
      doc.autoTable({
        head: [headers],
        body: data,
        startY: 20,
        styles: {
          fontSize: 8,
          cellPadding: 2,
          overflow: 'linebreak'
        },
        headStyles: {
          fillColor: [242, 242, 242],
          textColor: [0, 0, 0],
          fontStyle: 'bold'
        },
        columnStyles: {
          0: {
            cellWidth: 'auto'
          },
          // Add specific column styles if needed
        },
        margin: {
          top: 20
        },
        didDrawPage: function(data) {
          // Footer
          const pageCount = doc.internal.getNumberOfPages();
          doc.setFontSize(10);
          doc.text(`Page ${data.pageNumber} of ${pageCount}`, data.settings.margin.left, doc.internal.pageSize.height - 10);
        }
      });

      // Save the PDF
      doc.save('Employee_Report.pdf');
    }

    getVisibleTableData(table) {
      const rows = [];
      const headerRow = table.querySelector('thead tr');
      const dataRows = table.querySelectorAll('tbody tr:not(.filtered-out)');

      // Get visible headers
      const headerCells = [];
      Array.from(headerRow.children).forEach((th, index) => {
        if (index === 0) return; // Skip Action column
        const columnText = this.getCleanColumnText(th);
        if (!th.classList.contains('hidden') && columnText.trim() !== '') {
          headerCells.push(columnText);
        }
      });
      rows.push(headerCells);

      // Get visible data rows
      dataRows.forEach(row => {
        const rowCells = [];
        Array.from(row.children).forEach((td, index) => {
          if (index === 0) return; // Skip Action column
          if (!td.classList.contains('hidden')) {
            rowCells.push(td.textContent.trim());
          }
        });
        rows.push(rowCells);
      });
      return rows;
    }

    // Helper Methods
    getCleanColumnText(th) {
      const clone = th.cloneNode(true);
      const filterContainer = clone.querySelector(".filter-container");
      if (filterContainer) {
        const span = filterContainer.querySelector("span");
        return span ? span.textContent.trim() : clone.textContent.trim();
      }
      return clone.textContent.trim();
    }

    collectColumnData() {
      const table = document.getElementById("employTable");
      const headers = table.querySelectorAll("thead th");
      const rows = table.querySelectorAll("tbody tr");

      headers.forEach((header, index) => {
        if (index === 0) return; // Skip Action column

        const filterIcon = header.querySelector(".filter-icon");
        if (!filterIcon) return;

        const columnId = filterIcon.dataset.column;
        const values = new Set();

        rows.forEach((row) => {
          const cell = row.cells[index];
          if (cell) {
            const value = cell.textContent.trim();
            if (value && value !== '-') values.add(value);
          }
        });

        this.columnData[columnId] = Array.from(values).sort();
      });
    }

    populateFilterOptions() {
      Object.keys(this.columnData).forEach((columnId) => {
        const optionsContainer = document.getElementById(`options-${columnId}`);
        if (!optionsContainer) return;

        optionsContainer.innerHTML = "";
        const filterType = this.filterTypes[columnId] || "checkbox";

        if (filterType === "search") {
          optionsContainer.innerHTML = `
                            <div class="search-filter">
                                <input type="text" class="form-control search-input" 
                                       placeholder="Search..." 
                                       data-column="${columnId}">
                            </div>
                        `;

          // Add search input event listener (but don't auto-apply)
          const searchInput = optionsContainer.querySelector('.search-input');
          // Remove auto-search - now only applies when Apply button is clicked

        } else {
          // Checkbox filter
          this.columnData[columnId].forEach((value) => {
            const option = document.createElement("div");
            option.className = "filter-option";
            option.innerHTML = `
                                <input type="checkbox" value="${value}" id="${columnId}-${value}">
                                <label for="${columnId}-${value}">${value}</label>
                            `;
            optionsContainer.appendChild(option);
          });
        }
      });
    }

    toggleFilterDropdown(columnId) {
      const dropdown = document.getElementById(`filter-${columnId}`);
      const icon = document.querySelector(`[data-column="${columnId}"]`);

      // Close all other dropdowns
      document.querySelectorAll(".filter-dropdown").forEach((dd) => {
        if (dd.id !== `filter-${columnId}`) {
          dd.classList.remove("show");
        }
      });

      // Close column dropdown if open
      document.getElementById("columnDropdownWrapper").classList.remove("open");

      // Toggle current dropdown
      dropdown.classList.toggle("show");

      // Update icon state
      document.querySelectorAll(".filter-icon").forEach(i => i.classList.remove("active"));
      if (dropdown.classList.contains("show")) {
        icon.classList.add("active");
      }
    }

    closeAllFilterDropdowns() {
      document.querySelectorAll(".filter-dropdown").forEach((dropdown) => {
        dropdown.classList.remove("show");
      });
      document.querySelectorAll(".filter-icon").forEach((icon) => {
        icon.classList.remove("active");
      });
    }

    applyFilter(columnId) {
      const filterType = this.filterTypes[columnId] || "checkbox";

      if (filterType === "search") {
        const searchInput = document.querySelector(`#options-${columnId} .search-input`);
        const searchTerm = searchInput.value.trim().toLowerCase();

        if (searchTerm) {
          this.activeFilters[columnId] = {
            type: "search",
            value: searchTerm,
          };
        } else {
          delete this.activeFilters[columnId];
        }
      } else {
        // Checkbox filter
        const checkboxes = document.querySelectorAll(`#options-${columnId} input[type="checkbox"]:checked`);
        const selectedValues = Array.from(checkboxes).map((cb) => cb.value);

        if (selectedValues.length > 0) {
          this.activeFilters[columnId] = {
            type: "checkbox",
            values: selectedValues,
          };
        } else {
          delete this.activeFilters[columnId];
        }
      }

      this.updateFilterIcon(columnId);
      this.applyAllFilters();
      this.updateActiveFiltersDisplay();
      this.closeAllFilterDropdowns();
    }

    clearFilter(columnId) {
      const filterType = this.filterTypes[columnId] || "checkbox";

      if (filterType === "search") {
        const searchInput = document.querySelector(`#options-${columnId} .search-input`);
        searchInput.value = "";
      } else {
        document.querySelectorAll(`#options-${columnId} input[type="checkbox"]`).forEach((cb) => {
          cb.checked = false;
        });
      }

      delete this.activeFilters[columnId];
      this.updateFilterIcon(columnId);
      this.applyAllFilters();
      this.updateActiveFiltersDisplay();
      this.closeAllFilterDropdowns();
    }

    clearAllFilters() {
      this.activeFilters = {};

      // Reset all filter inputs
      Object.keys(this.columnData).forEach((columnId) => {
        const filterType = this.filterTypes[columnId] || "checkbox";

        if (filterType === "search") {
          const searchInput = document.querySelector(`#options-${columnId} .search-input`);
          if (searchInput) searchInput.value = "";
        } else {
          document.querySelectorAll(`#options-${columnId} input[type="checkbox"]`).forEach((cb) => {
            cb.checked = false;
          });
        }
      });

      // Update all filter icons
      document.querySelectorAll(".filter-icon").forEach((icon) => {
        icon.style.color = "";
      });

      // Show all rows
      document.querySelectorAll("#employTable tbody tr").forEach((row) => {
        row.classList.remove("filtered-out");
        row.style.display = "";
      });

      this.updateActiveFiltersDisplay();
      this.closeAllFilterDropdowns();
    }

    updateFilterIcon(columnId) {
      const icon = document.querySelector(`[data-column="${columnId}"]`);
      if (this.activeFilters[columnId]) {
        icon.style.color = "#ffc107";
      } else {
        icon.style.color = "";
      }
    }

    applyAllFilters() {
      const table = document.getElementById("employTable");
      const rows = table.querySelectorAll("tbody tr");
      const headers = table.querySelectorAll("thead th");

      rows.forEach((row) => {
        let showRow = true;

        Object.keys(this.activeFilters).forEach((columnId) => {
          const columnIndex = this.getColumnIndex(columnId, headers);
          if (columnIndex === -1) return;

          const cell = row.cells[columnIndex];
          if (!cell) return;

          const cellValue = cell.textContent.trim();
          const filter = this.activeFilters[columnId];

          if (filter.type === "search") {
            if (!cellValue.toLowerCase().includes(filter.value)) {
              showRow = false;
            }
          } else if (filter.type === "checkbox") {
            if (!filter.values.includes(cellValue)) {
              showRow = false;
            }
          }
        });

        if (showRow) {
          row.classList.remove("filtered-out");
          row.style.display = "";
        } else {
          row.classList.add("filtered-out");
          row.style.display = "none";
        }
      });
    }

    getColumnIndex(columnId, headers) {
      for (let i = 0; i < headers.length; i++) {
        const filterIcon = headers[i].querySelector(".filter-icon");
        if (filterIcon && filterIcon.dataset.column === columnId) {
          return i;
        }
      }
      return -1;
    }

    updateActiveFiltersDisplay() {
      const activeFiltersDiv = document.getElementById("activeFilters");
      const filterTagsDiv = document.getElementById("filterTags");

      if (!activeFiltersDiv || !filterTagsDiv) return;

      if (Object.keys(this.activeFilters).length === 0) {
        activeFiltersDiv.style.display = "none";
        return;
      }

      activeFiltersDiv.style.display = "block";
      filterTagsDiv.innerHTML = "";

      Object.keys(this.activeFilters).forEach((columnId) => {
        const columnName = this.getColumnName(columnId);
        const filter = this.activeFilters[columnId];

        if (filter.type === "search") {
          const tag = document.createElement("span");
          tag.className = "filter-tag";
          tag.innerHTML = `
                            ${columnName}: contains "${filter.value}"
                            <span class="remove-filter" data-column="${columnId}" data-value="${filter.value}">×</span>
                        `;
          filterTagsDiv.appendChild(tag);
        } else if (filter.type === "checkbox") {
          filter.values.forEach((value) => {
            const tag = document.createElement("span");
            tag.className = "filter-tag";
            tag.innerHTML = `
                                ${columnName}: ${value}
                                <span class="remove-filter" data-column="${columnId}" data-value="${value}">×</span>
                            `;
            filterTagsDiv.appendChild(tag);
          });
        }
      });
    }

    getColumnName(columnId) {
      const icon = document.querySelector(`[data-column="${columnId}"]`);
      if (icon) {
        const th = icon.closest("th");
        return this.getCleanColumnText(th);
      }
      return columnId;
    }

    removeFilterValue(columnId, value) {
      if (!this.activeFilters[columnId]) return;

      const filter = this.activeFilters[columnId];

      if (filter.type === "search") {
        this.clearFilter(columnId);
      } else if (filter.type === "checkbox") {
        filter.values = filter.values.filter((v) => v !== value);

        if (filter.values.length === 0) {
          delete this.activeFilters[columnId];
        }

        // Uncheck the corresponding checkbox
        const checkbox = document.querySelector(`#options-${columnId} input[value="${value}"]`);
        if (checkbox) checkbox.checked = false;
      }

      this.updateFilterIcon(columnId);
      this.applyAllFilters();
      this.updateActiveFiltersDisplay();
    }

    debounce(func, wait) {
      let timeout;
      return function executedFunction(...args) {
        const later = () => {
          clearTimeout(timeout);
          func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
      };
    }
  }

  window.addEventListener('DOMContentLoaded', () => {
    new IntegratedTableManager();
  });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->