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
          
          <li class="breadcrumb-item" aria-current="page">Account</li>
          <li class="breadcrumb-item" aria-current="page">Crew Account</li>
        </ul>
      </div>
    </div>
    @include('api.layout.alerts')

    <div class="row align-items-center">
      <div class="col-md-4">
        <h5 class="card-title m-0 text-primary">Crew Account</h5>
      </div>
      <div class="col-md-4  d-flex justify-content-center">
        <div class="total-enquiry-badge bg-light p-2 rounded">
          <span class="fw-medium">Total Crew Accounts:</span>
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
    <div class="card second-card mb-0  p-3  bg-body-tertiary">
      <div class="card-body p-0">
        <div class="table-container">
          <table class="table table-hover customPersistTable fixed-header-table" id="crewAccListTable">
            <thead class="thead-red">
              <tr id="headerRow">
                <th>Action</th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Crew ID</span>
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
                      <i class="fas fa-filter filter-icon" data-column="pin-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-pin-id">
                      <div class="filter-header">Filter PIN Code</div>
                      <div class="filter-options" id="options-pin-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="pin-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="pin-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Crew Type</span>
                      <i class="fas fa-filter filter-icon" data-column="crewType-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-crewType-id">
                      <div class="filter-header">Filter Crew Type</div>
                      <div class="filter-options" id="options-crewType-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="crewType-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="crewType-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
              </tr>
            </thead>
            <tbody style="font-size: 14px;">
              @foreach($crews as $crew)
              <tr>
                <td>

                  <a href="{{ route('api.crew.crewAccountCreate',$crew['id'] ?? '') }}" class="create-option" data-id="{{ $crew['id'] }}" title="Create">
                    <i class="fas fa-plus-circle text-success"></i>
                  </a>

                </td>

                <td>{{ $crew['crew_id'] ?? '—' }}</td>
                <td>{{ $crew['crew_name'] ?? '—'}}</td>
                <td>{{ $crew['crew_phone'] ?? '—'}}</td>
                <td>{{ $crew['address'] ?? '—'}}</td>
                <td>{{ $crew['city'] ?? '—'}}</td>
                <td>{{ $crew['state'] ?? '—'}}</td>
                <td>{{ $crew['pincode'] ?? '—'}}</td>
                <td>{{ $crew['crew_type'] ?? '—'}}</td>

              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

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

<!-- Column Filter Modal -->


<div class="pct-c-btn">
  <a href="#" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_pc_layout">
    <i class="ph-duotone ph-gear-six"></i>
  </a>
</div>

<div class="offcanvas border-0 pct-offcanvas offcanvas-end" tabindex="-1" id="offcanvas_pc_layout">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Settings</h5>
    <button type="button" class="btn btn-icon btn-link-danger" data-bs-dismiss="offcanvas" aria-label="Close"><i
        class="ti ti-x"></i></button>
  </div>
  <div class="pct-body customizer-body">
    <div class="offcanvas-body py-0">
      <ul class="list-group list-group-flush">
        <li class="list-group-item">
          <div class="pc-dark">
            <h6 class="mb-1">Theme Mode</h6>
            <p class="text-muted text-sm">Choose light or dark mode or Auto</p>
            <div class="row theme-color theme-layout">
              <div class="col-4">
                <div class="d-grid">
                  <button class="preset-btn btn active" data-value="true" onclick="layout_change('light');"
                    data-bs-toggle="tooltip" title="Light">
                    <svg class="pc-icon text-warning">
                      <use xlink:href="#custom-sun-1"></use>
                    </svg>
                  </button>
                </div>
              </div>
              <div class="col-4">
                <div class="d-grid">
                  <button class="preset-btn btn" data-value="false" onclick="layout_change('dark');"
                    data-bs-toggle="tooltip" title="Dark">
                    <svg class="pc-icon">
                      <use xlink:href="#custom-moon"></use>
                    </svg>
                  </button>
                </div>
              </div>
              <div class="col-4">
                <div class="d-grid">
                  <button class="preset-btn btn" data-value="default" onclick="layout_change_default();"
                    data-bs-toggle="tooltip"
                    title="Automatically sets the theme based on user's operating system's color scheme.">
                    <span class="pc-lay-icon d-flex align-items-center justify-content-center">
                      <i class="ph-duotone ph-cpu"></i>
                    </span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </li>
        <li class="list-group-item">
          <h6 class="mb-1">Theme Contrast</h6>
          <p class="text-muted text-sm">Choose theme contrast</p>
          <div class="row theme-contrast">
            <div class="col-6">
              <div class="d-grid">
                <button class="preset-btn btn" data-value="true" onclick="layout_theme_contrast_change('true');"
                  data-bs-toggle="tooltip" title="True">
                  <svg class="pc-icon">
                    <use xlink:href="#custom-mask"></use>
                  </svg>
                </button>
              </div>
            </div>
            <div class="col-6">
              <div class="d-grid">
                <button class="preset-btn btn active" data-value="false"
                  onclick="layout_theme_contrast_change('false');" data-bs-toggle="tooltip" title="False">
                  <svg class="pc-icon">
                    <use xlink:href="#custom-mask-1-outline"></use>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </li>
        <li class="list-group-item">
          <h6 class="mb-1">Custom Theme</h6>
          <p class="text-muted text-sm">Choose your primary theme color</p>
          <!-- Custom theme -->
          <div id="theme-selector"></div>
        </li>

        <li class="list-group-item">
          <h6 class="mb-1">Sidebar Caption</h6>
          <p class="text-muted text-sm">Sidebar Caption Hide/Show</p>
          <div class="row theme-color theme-nav-caption">
            <div class="col-6">
              <div class="d-grid">
                <button class="preset-btn btn-img btn active" data-value="true"
                  onclick="layout_caption_change('true');" data-bs-toggle="tooltip" title="Caption Show">
                  <img src="{{ asset('assets/images/customizer/caption-on.svg')}}" alt="img" class="img-fluid">
                </button>
              </div>
            </div>
            <div class="col-6">
              <div class="d-grid">
                <button class="preset-btn btn-img btn" data-value="false" onclick="layout_caption_change('false');"
                  data-bs-toggle="tooltip" title="Caption Hide">
                  <img src="{{ asset('assets/images/customizer/caption-off.svg')}}" alt="img" class="img-fluid">
                </button>
              </div>
            </div>
          </div>
        </li>
        <li class="list-group-item">
          <div class="pc-rtl">
            <h6 class="mb-1">Theme Layout</h6>
            <p class="text-muted text-sm">LTR/RTL</p>
            <div class="row theme-color theme-direction">
              <div class="col-6">
                <div class="d-grid">
                  <button class="preset-btn btn-img btn active" data-value="false"
                    onclick="layout_rtl_change('false');" data-bs-toggle="tooltip" title="LTR">
                    <img src="{{ asset('assets/images/customizer/ltr.svg')}}" alt="img" class="img-fluid">
                  </button>
                </div>
              </div>
              <div class="col-6">
                <div class="d-grid">
                  <button class="preset-btn btn-img btn" data-value="true" onclick="layout_rtl_change('true');"
                    data-bs-toggle="tooltip" title="RTL">
                    <img src="{{ asset('assets/images/customizer/rtl.svg')}}" alt="img" class="img-fluid">
                  </button>
                </div>
              </div>
            </div>
          </div>
        </li>
        <li class="list-group-item pc-box-width">
          <div class="pc-container-width">
            <h6 class="mb-1">Layout Width</h6>
            <p class="text-muted text-sm">Choose Full or Container Layout</p>
            <div class="row theme-color theme-container">
              <div class="col-6">
                <div class="d-grid">
                  <button class="preset-btn btn-img btn active" data-value="false"
                    onclick="change_box_container('false')" data-bs-toggle="tooltip" title="Full Width">
                    <img src="{{ asset('assets/images/customizer/full.svg')}}" alt="img" class="img-fluid">
                  </button>
                </div>
              </div>
              <div class="col-6">
                <div class="d-grid">
                  <button class="preset-btn btn-img btn" data-value="true" onclick="change_box_container('true')"
                    data-bs-toggle="tooltip" title="Fixed Width">
                    <img src="{{ asset('assets/images/customizer/fixed.svg')}}" alt="img" class="img-fluid">
                  </button>
                </div>
              </div>
            </div>
          </div>
        </li>
        <li class="list-group-item">
          <div class="d-grid">
            <button class="btn btn-light-danger" id="layoutreset">Reset Layout</button>
          </div>
        </li>
      </ul>
    </div>
  </div>
</div>
<script>
  class IntegratedTableManager {
    constructor() {
      this.activeFilters = {};
      this.columnData = {};
      this.sortableInstance = null;
      this.filterTypes = {
        "crew-id": "search",
        "name-id": "checkbox",
        "phone-id": "search",
        "address-id": "search",
        "city-id": "checkbox",
        "state-id": "checkbox",
        "pin-id": "search",
        "crewType-id": "checkbox",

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
      const table = document.getElementById("crewAccListTable");
      const headerRow = document.getElementById("headerRow");
      const dropdown = document.getElementById("columnDropdown");
      const toggleBtn = document.getElementById("toggleBtn");
      const dropdownWrapper = document.getElementById("columnDropdownWrapper");

      // Generate checkboxes for each column
      Array.from(headerRow.children).forEach((th, index) => {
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
      const table = document.getElementById("crewAccListTable");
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
      const table = document.getElementById('crewAccListTable');
      const visibleRows = this.getVisibleTableData(table);

      // Create a worksheet
      const ws = XLSX.utils.aoa_to_sheet(visibleRows);

      // Create a workbook
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, "CrewAccount Data");

      // Export the file as XLSX
      XLSX.writeFile(wb, 'Crew_Account_Report.xlsx');
    }

    exportToCSV() {
      const table = document.getElementById('crewAccListTable');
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
      link.setAttribute('download', 'Crew_Account_Report.csv');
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
      const table = document.getElementById('crewAccListTable');
      const visibleRows = this.getVisibleTableData(table);

      // Extract headers and data
      const headers = visibleRows[0];
      const data = visibleRows.slice(1);

      // Add title
      doc.setFontSize(16);
      doc.text('Crew Account Report', 14, 15);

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
      doc.save('Crew_Account_Report.pdf');
    }

    getVisibleTableData(table) {
      const rows = [];
      const headerRow = table.querySelector('thead tr');
      const dataRows = table.querySelectorAll('tbody tr:not(.filtered-out)');

      // Get visible headers
      const headerCells = [];
      Array.from(headerRow.children).forEach((th, index) => {
        if (!th.classList.contains('hidden')) {
          headerCells.push(this.getCleanColumnText(th));
        }
      });
      rows.push(headerCells);

      // Get visible data rows
      dataRows.forEach(row => {
        const rowCells = [];
        Array.from(row.children).forEach((td, index) => {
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
      const table = document.getElementById("crewAccListTable");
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
      document.querySelectorAll("#crewAccListTable tbody tr").forEach((row) => {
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
      const table = document.getElementById("crewAccListTable");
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