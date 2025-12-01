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
      <div class="col-md-12">
        <ul class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

          <li class="breadcrumb-item" aria-current="page">Reports</li>
          <li class="breadcrumb-item" aria-current="page">Crew Report</li>
        </ul>
      </div>
    </div>

    @include('api.layout.alerts')


    <div class="row align-items-center">
      <div class="col-md-4">
        <h5 class="card-title m-0 text-primary">Crew Report</h5>
      </div>
      <div class="col-md-4  d-flex justify-content-center">
        <div class="total-enquiry-badge bg-light p-2 rounded">
          <span class="fw-medium">Total Crews & Editors:</span>
          <span class="badge bg-primary ms-2" id="totalCount">{{ count($crews ?? []) }}</span>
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
    <div class="card second-card mb-0">
      <div class="card-body p-0">
        <div class="table-container">
          <table class="table table-hover customPersistTable fixed-header-table" id="crewTable">
            <thead class="thead-red">
              <tr id="headerRow">
                <th scope="col">Action</th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Crew Id</span>
                      <i class="fas fa-filter filter-icon" data-column="crew-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-crew-id">
                      <div class="filter-header">Filter Crew ID</div>
                      <div class="filter-options" id="options-crew-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="crew-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="crew-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Name</span>
                      <i class="fas fa-filter filter-icon" data-column="name-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-name-id">
                      <div class="filter-header">Filter Name</div>
                      <div class="filter-options" id="options-name-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="name-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="name-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Phone</span>
                      <i class="fas fa-filter filter-icon" data-column="phone-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-phone-id">
                      <div class="filter-header">Filter Phone</div>
                      <div class="filter-options" id="options-phone-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="phone-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="phone-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Crew Skills</span>
                      <i class="fas fa-filter filter-icon" data-column="crewSkill-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-crewSkill-id">
                      <div class="filter-header">Filter Crew Skills</div>
                      <div class="filter-options" id="options-crewSkill-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="crewSkill-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="crewSkill-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Type</span>
                      <i class="fas fa-filter filter-icon" data-column="type-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-type-id">
                      <div class="filter-header">Filter Crew Skills</div>
                      <div class="filter-options" id="options-type-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="type-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="type-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Address</span>
                      <i class="fas fa-filter filter-icon" data-column="address-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-address-id">
                      <div class="filter-header">Filter Address</div>
                      <div class="filter-options" id="options-address-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="address-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="address-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>City</span>
                      <i class="fas fa-filter filter-icon" data-column="city-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-city-id">
                      <div class="filter-header">Filter City</div>
                      <div class="filter-options" id="options-city-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="city-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="city-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>State</span>
                      <i class="fas fa-filter filter-icon" data-column="state-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-state-id">
                      <div class="filter-header">Filter State</div>
                      <div class="filter-options" id="options-state-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="state-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="state-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>PIN Code</span>
                      <i class="fas fa-filter filter-icon" data-column="pincode-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-pincode-id">
                      <div class="filter-header">Filter PIN Code</div>
                      <div class="filter-options" id="options-pincode-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="pincode-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="pincode-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Email ID</span>
                      <i class="fas fa-filter filter-icon" data-column="email-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-email-id">
                      <div class="filter-header">Filter Email ID</div>
                      <div class="filter-options" id="options-email-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="email-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="email-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Gender</span>
                      <i class="fas fa-filter filter-icon" data-column="gender-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-gender-id">
                      <div class="filter-header">Filter Gender</div>
                      <div class="filter-options" id="options-gender-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="gender-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="gender-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>D.O.B</span>
                      <i class="fas fa-filter filter-icon" data-column="dob-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-dob-id">
                      <div class="filter-header">Filter D.O.B</div>
                      <div class="filter-options" id="options-dob-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="dob-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="dob-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Aadhar No.</span>
                      <i class="fas fa-filter filter-icon" data-column="aadhar-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-aadhar-id">
                      <div class="filter-header">Filter Aadhar No.</div>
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
                      <span>Emergency Contact Person</span>
                      <i class="fas fa-filter filter-icon" data-column="emg-contact-person-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-emg-contact-person-id">
                      <div class="filter-header">Filter Emergency Contact Person</div>
                      <div class="filter-options" id="options-emg-contact-person-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="emg-contact-person-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="emg-contact-person-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Emergency Phone</span>
                      <i class="fas fa-filter filter-icon" data-column="emg-phone-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-emg-phone-id">
                      <div class="filter-header">Filter Emergency Phone</div>
                      <div class="filter-options" id="options-emg-phone-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="emg-phone-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="emg-phone-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th>Image</th>
                <th>Document File</th>

              </tr>
            </thead>
            <tbody style="font-size:15px;">
              @foreach($crews as $crew)
              <tr>
                <td>

                  <a href="#" class="edit-option" data-id="{{ $crew['id'] ?? '' }}" data-url="{{ route('api.crew-editor.edit', ['id' => $crew['id']]) }}"><i class="fa fa-edit text-warning"></i></a>
                  <a href="{{ route('api.crew.crewAccountBookingReport', $crew['id']) }}" title="Feedback">
                    <i class="fa fa-comment-dots text-info"></i>
                  </a>
                   </a>
                     <a href="{{ isset($crew['id']) ? route('api.crew.addCeremonyServices', $crew['id']) : '#' }}" title="Add Payment">
                    <i class="fa fa-add text-success"></i>
                  </a>
                  <!-- <i class="fa-solid fa-ellipsis-vertical actionButton"></i>
                    <div class="actionMenu" style="display: none;">
                      <ul class="m-0 p-2">
                        <li class="m-0 p-0">
                            <a href="#" class="view-option" data-id="{{ $crew['id'] }}">
                              <i id="toggleIcon"
                                class="fa fa-eye text-primary"></i>
                            </a>
                          </li>
                        <li class="m-0 p-0">
                          <a href="#" class="edit-option" data-id="{{ $crew['id'] }}">
                            <i class="fa fa-edit text-warning"></i>
                          </a>
                        </li>
                        <li class="m-0 p-0">
                            <a href="#" class="delete-option" data-id="{{ $crew['id'] }}">
                              <i class="fa fa-trash text-danger"></i>
                            </a>
                          </li>
                      </ul>
                    </div> -->
                </td>
                <td>{{ $crew['crew_id'] ?? '—' }}</td>
                <td>{{ $crew['crew_name'] ?? '—'}}</td>
                <td>{{ $crew['crew_phone'] ?? '—' }}</td>
                <td>
                  @php
                  $skillIds = explode(',', $crew['crew_skills'] ?? '');
                  $skillNames = [];

                  foreach ($skillIds as $id) {
                  $skill = collect($crewSkills)->firstWhere('id', trim($id));
                  if ($skill) {
                  $skillNames[] = $skill['skill_name'] ?? '';
                  }
                  }
                  @endphp
                  {{ implode(', ', $skillNames) }}
                </td>

                <td>{{ $crew['creweditor_type'] ?? '—' }}</td>
                <td>{{ $crew['address'] ?? '—' }}</td>
                <td>{{ $crew['city'] ?? '—' }}</td>
                <td>{{ $crew['state'] ?? '—' }}</td>
                <td>{{ $crew['pincode'] ?? '—' }}</td>
                <td>{{ $crew['crew_email'] ?? '—' }}</td>
                <td>{{ $crew['gender'] ?? '—' }}</td>
                <td>{{ $crew['dob'] ?? '—' }}</td>
                <td>{{ $crew['aadhar_no'] ?? '—' }}</td>
                <td>{{ $crew['emergency_contact_person'] ?? '—' }}</td>
                <td>{{ $crew['emergency_phone'] ?? '—' }}</td>

                <td>
                  @if($crew['crew_image'])
                  <a href="{{ $baseUrl . '/storage/' . $crew['crew_image'] ?? '' }}" target="_blank">
                    <img src="{{ $baseUrl . '/storage/' . $crew['crew_image'] ?? '' }}"
                      alt="Crew Image" width="60" height="60"
                      style="object-fit: cover; border-radius: 4px;" />
                  </a>
                  @else
                  <span class="text-muted">No image</span>
                  @endif
                </td>

                <td>
                  @if($crew['crew_doc'] ?? '')

                  <a href="{{ $baseUrl . '/storage/' . $crew['crew_doc'] ?? '' }}" target="_blank" class="btn btn-sm btn-primary">
                    <i class="fa fa-eye"></i>
                  </a>

                  @else
                  <span class="text-muted">No document</span>
                  @endif
                </td>


              </tr>
              @endforeach


            </tbody>
          </table>
        </div>

        <!-- Modal for Filter -->



        <!-- Bootstrap Modal -->
        <div class="modal fade" id="remarksModal" tabindex="-1"
          aria-labelledby="remarksModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header pt-0">
                <h5 class="modal-title" id="remarksModalLabel">Enquiry ID :- <span
                    id="queryId">-</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                  aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <table class="table table-striped table-hover responsive">
                  <thead>
                    <tr>
                      <th scope="col">Created On</th>
                      <th scope="col">Created By</th>
                      <th scope="col">Remarks</th>

                    </tr>
                  </thead>
                  <tbody>
                    <tr>

                      <td>Wedding Shoot</td>
                      <td>Nik</td>
                      <td>call Back</td>


                    </tr>


                  </tbody>
                </table>
                <button type="reset" class="btn btn-secondary float-end"
                  data-bs-dismiss="modal">Close</button>

              </div>
            </div>
          </div>
        </div>


      </div>
    </div>
  </div>
</div>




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
        "crew-id": "search",
        "name-id": "search",
        "phone-id": "search",
        "crewSkill-id": "checkbox",
        "type-id": "checkbox",
        "address-id": "search",
        "city-id": "search",
        "state-id": "search",
        "pincode-id": "search",
        "email-id": "search",
        "gender-id": "checkbox",
        "aadhar-id": "search",
        "dob-id": "search",
        "emg-contact-person-id": "search",
        "emg-phone-id": "search"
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
      const table = document.getElementById("crewTable");
      const headerRow = document.getElementById("headerRow");
      const dropdown = document.getElementById("columnDropdown");
      const toggleBtn = document.getElementById("toggleBtn");
      const dropdownWrapper = document.getElementById("columnDropdownWrapper");

      // Generate checkboxes for each column
      Array.from(headerRow.children).forEach((th, index) => {
       if (index === 0) return;// Skip Action column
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
      const table = document.getElementById("crewTable");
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
      const table = document.getElementById('crewTable');
      const visibleRows = this.getVisibleTableData(table);

      // Create a worksheet
      const ws = XLSX.utils.aoa_to_sheet(visibleRows);

      // Create a workbook
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, "Crews Data");

      // Export the file as XLSX
      XLSX.writeFile(wb, 'Crew_Report.xlsx');
    }

    exportToCSV() {
      const table = document.getElementById('crewTable');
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
      link.setAttribute('download', 'Crew_Report.csv');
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
      const table = document.getElementById('crewTable');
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
      doc.save('Crew_Report.pdf');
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
      const table = document.getElementById("crewTable");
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
      document.querySelectorAll("#crewTable tbody tr").forEach((row) => {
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
      const table = document.getElementById("crewTable");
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