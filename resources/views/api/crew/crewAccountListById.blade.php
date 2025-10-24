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
          <li class="breadcrumb-item" aria-current="page"> Report</li>
        </ul>
      </div>
    </div>
    @include('api.layout.alerts')

    <div class="row align-items-center mb-3">
      <div class="col-md-4">
        <h5 class="card-title m-0 text-primary">Crew Account Report</h5>
      </div>
      <div class="col-md-4  d-flex justify-content-center">
        <div class="total-enquiry-badge bg-light p-2 rounded">
          <span class="fw-medium"></span>
          <span class="badge bg-primary ms-2" id="totalCount"></span>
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

  <div class="head-tab">
    <div class="text-center fs-4 fw-bold heading-color"></div>
    @php
    $currentRoute = Route::currentRouteName();
    @endphp
    <div>
      <a href="{{ route('api.crew.crewAccountCreate', $crewAccount['id']) }}">
        <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountCreate' ? 'active' : '' }}">Entry</button>
      </a>

      <a href="{{ route('api.crew.crewAccountListById', $crewAccount['id']) }}">
        <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountListById' ? 'active' : '' }}">Report</button>
      </a>

      <a href="{{ route('api.crew.crewAccountDetails', $crewAccount['id']) }}">
        <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountDetails' ? 'active' : '' }}">Detail</button>
      </a>

      @if(strtolower($crewAccount['creweditor_type']) == 'both')
      <a href="{{ route('api.crew.crewAccountEditorDetailsById', $crewAccount['id']) }}">
        <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountEditorDetailsById' ? 'active' : '' }}">Editor Details</button>
      </a>
      @endif

      <!--<a href="{{ route('api.crew.crewAccountBookingReport', $crewAccount['id']) }}">-->
      <!--  <button class="btn btn-custom-tab {{ $currentRoute == 'api.crew.crewAccountBookingReport' ? 'active' : '' }}">Feedback</button>-->
      <!--</a>-->
    </div>
  </div>

  <div class="content">
    <div class="card ">
      <!-- Improved Crew Info Row -->
      <div class="row rounded py-3 mx-0 bg-light">
        <div class="col-12">
          <div class="row g-2 g-md-3">
            <div class="d-flex col-6 col-sm-4 col-md-6 col-lg-3 align-items-center">
              <strong class="me-2 min-width-80">Crew ID:</strong>
              <span class="text-truncate">{{ $crewAccount['crew_id'] ?? '—' }}</span>
            </div>

            <div class="d-flex col-6 col-sm-4 col-md-6 col-lg-3 align-items-center">
              <strong class="me-2 min-width-90">Crew Name:</strong>
              <span class="text-truncate">{{ $crewAccount['crew_name'] ?? '—' }}</span>
            </div>

            <div class="d-flex col-6 col-sm-4 col-md-6 col-lg-3 align-items-center">
              <strong class="me-2 min-width-90">Crew Phone:</strong>
              <span class="text-truncate">{{ $crewAccount['crew_phone'] ?? '—' }}</span>
            </div>

            <div class="d-flex col-6 col-md-6 col-lg-3 align-items-center">
              <strong class="me-2 min-width-85">Crew Type:</strong>
              <span class="text-truncate">{{ $crewAccount['crew_type'] ?? '—' }}</span>
            </div>

            <div class="d-flex col-6 col-md-6 col-lg-3 align-items-center">
              <strong class="me-2 min-width-85">Total Charges:</strong>
              <span class="text-truncate" id="totalCharges"></span>
            </div>
            <div class="d-flex col-6 col-md-6 col-lg-3 align-items-center">
              <strong class="me-2 min-width-85">Total Advance:</strong>
              <span class="text-truncate" id="totalAdvance"></span>
            </div>
            <div class="d-flex col-6 col-md-6 col-lg-3 align-items-center">
              <strong class="me-2 min-width-85">Total Balance:</strong>
              <span class="text-truncate" id="totalBalance"></span>
            </div>
          </div>
        </div>
      </div>
      <div class="content">
        <div class="card first-card">
          <div class="card second-card">
            <div class="card-body p-0">
              <div class="table-container">
                <table class="table table-hover customPersistTable fixed-header-table" id="crewAccByIdTable">
                  <thead class="thead-red">
                    <tr id="headerRow">
                      <th>Action</th>

                      @if(strtolower($crewAccount['creweditor_type'] ?? '') === 'both')
                      <th scope="col" draggable="true">
                        <div class="filter-container">
                          <div class="filter-header">
                            <span>Type</span>
                            <i class="fas fa-filter filter-icon" data-column="type-id"></i>
                          </div>
                          <div class="filter-dropdown" id="filter-type-id">
                            <div class="filter-header">Filter Type</div>
                            <div class="filter-options" id="options-type-id"></div>
                            <div class="filter-actions">
                              <button class="btn btn-primary btn-sm apply-filter" data-column="type-id">Apply</button>
                              <button class="btn btn-secondary btn-sm clear-filter" data-column="type-id">Clear</button>
                            </div>
                          </div>
                        </div>
                      </th>
                      @endif
                      <th scope="col" draggable="true">
                        <div class="filter-container">
                          <div class="filter-header">
                            <span>Charges</span>
                            <i class="fas fa-filter filter-icon" data-column="charges-id"></i>
                          </div>
                          <div class="filter-dropdown" id="filter-charges-id">
                            <div class="filter-header">Filter Charges</div>
                            <div class="filter-options" id="options-charges-id"></div>
                            <div class="filter-actions">
                              <button class="btn btn-primary btn-sm apply-filter" data-column="charges-id">Apply</button>
                              <button class="btn btn-secondary btn-sm clear-filter" data-column="charges-id">Clear</button>
                            </div>
                          </div>
                        </div>
                      </th>
                      <th scope="col" draggable="true">
                        <div class="filter-container">
                          <div class="filter-header">
                            <span>Advance</span>
                            <i class="fas fa-filter filter-icon" data-column="advance-id"></i>
                          </div>
                          <div class="filter-dropdown" id="filter-advance-id">
                            <div class="filter-header">Filter Advance</div>
                            <div class="filter-options" id="options-advance-id"></div>
                            <div class="filter-actions">
                              <button class="btn btn-primary btn-sm apply-filter" data-column="advance-id">Apply</button>
                              <button class="btn btn-secondary btn-sm clear-filter" data-column="advance-id">Clear</button>
                            </div>
                          </div>
                        </div>
                      </th>
                      <th scope="col" draggable="true">
                        <div class="filter-container">
                          <div class="filter-header">
                            <span>Balance</span>
                            <i class="fas fa-filter filter-icon" data-column="balance-id"></i>
                          </div>
                          <div class="filter-dropdown" id="filter-balance-id">
                            <div class="filter-header">Filter Balance</div>
                            <div class="filter-options" id="options-balance-id"></div>
                            <div class="filter-actions">
                              <button class="btn btn-primary btn-sm apply-filter" data-column="balance-id">Apply</button>
                              <button class="btn btn-secondary btn-sm clear-filter" data-column="balance-id">Clear</button>
                            </div>
                          </div>
                        </div>
                      </th>
                      <th scope="col" draggable="true">
                        <div class="filter-container">
                          <div class="filter-header">
                            <span>Event Id</span>
                            <i class="fas fa-filter filter-icon" data-column="event-id"></i>
                          </div>
                          <div class="filter-dropdown" id="filter-event-id">
                            <div class="filter-header">Filter Event Id</div>
                            <div class="filter-options" id="options-event-id"></div>
                            <div class="filter-actions">
                              <button class="btn btn-primary btn-sm apply-filter" data-column="event-id">Apply</button>
                              <button class="btn btn-secondary btn-sm clear-filter" data-column="event-id">Clear</button>
                            </div>
                          </div>
                        </div>
                      </th>
                      <th scope="col" draggable="true">
                        <div class="filter-container">
                          <div class="filter-header">
                            <span>Ceremony Name</span>
                            <i class="fas fa-filter filter-icon" data-column="ceremony-id"></i>
                          </div>
                          <div class="filter-dropdown" id="filter-ceremony-id">
                            <div class="filter-header">Filter Ceremony Name</div>
                            <div class="filter-options" id="options-ceremony-id"></div>
                            <div class="filter-actions">
                              <button class="btn btn-primary btn-sm apply-filter" data-column="ceremony-id">Apply</button>
                              <button class="btn btn-secondary btn-sm clear-filter" data-column="ceremony-id">Clear</button>
                            </div>
                          </div>
                        </div>
                      </th>
                      <th scope="col" draggable="true">
                        <div class="filter-container">
                          <div class="filter-header">
                            <span>Service Name</span>
                            <i class="fas fa-filter filter-icon" data-column="service-id"></i>
                          </div>
                          <div class="filter-dropdown" id="filter-service-id">
                            <div class="filter-header">Filter Service Name</div>
                            <div class="filter-options" id="options-service-id"></div>
                            <div class="filter-actions">
                              <button class="btn btn-primary btn-sm apply-filter" data-column="service-id">Apply</button>
                              <button class="btn btn-secondary btn-sm clear-filter" data-column="service-id">Clear</button>
                            </div>
                          </div>
                        </div>
                      </th>
                      <th scope="col" draggable="true">
                        <div class="filter-container">
                          <div class="filter-header">
                            <span>Payment Mode</span>
                            <i class="fas fa-filter filter-icon" data-column="payment-mode"></i>
                          </div>
                          <div class="filter-dropdown" id="filter-payment-mode">
                            <div class="filter-header">Filter Payment Mode</div>
                            <div class="filter-options" id="options-payment-mode"></div>
                            <div class="filter-actions">
                              <button class="btn btn-primary btn-sm apply-filter" data-column="payment-mode">Apply</button>
                              <button class="btn btn-secondary btn-sm clear-filter" data-column="payment-mode">Clear</button>
                            </div>
                          </div>
                        </div>
                      </th>
                      <th scope="col" draggable="true">
                        <div class="filter-container">
                          <div class="filter-header">
                            <span>Remarks</span>
                            <i class="fas fa-filter filter-icon" data-column="remark-id"></i>
                          </div>
                          <div class="filter-dropdown" id="filter-remark-id">
                            <div class="filter-header">Filter Remarks</div>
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
                            <span>Date</span>
                            <i class="fas fa-filter filter-icon" data-column="date-id"></i>
                          </div>
                          <div class="filter-dropdown" id="filter-date-id">
                            <div class="filter-header">Filter Date</div>
                            <div class="filter-options" id="options-date-id"></div>
                            <div class="filter-actions">
                              <button class="btn btn-primary btn-sm apply-filter" data-column="date-id">Apply</button>
                              <button class="btn btn-secondary btn-sm clear-filter" data-column="date-id">Clear</button>
                            </div>
                          </div>
                        </div>
                      </th>
                    </tr>
                  </thead>
                  <tbody style="font-size: 14px;">

                    @foreach($crewAccountList as $account)
                    <tr>
                      <td>
                        <a href="#" class="edit-option" data-id="{{ $account['id'] ?? '' }}"
                          data-url="{{ route('api.crew.crewAccountEdit', ['editId' => $account['id']]) }}"><i
                            class="fa fa-edit text-warning"></i></a>
                      </td>
                      @if(strtolower($crewAccount['creweditor_type'] ?? '') === 'both')
                      <td>{{ $account['crew_type'] ?? '—' }}</td>
                      @endif

                      <td>{{ $account['charges'] ?? '—'}}</td>
                      <td>{{ $account['advance'] ?? '—'}}</td>
                      <td>{{ $account['balance'] ?? '—'}}</td>
                      <td>{{ $account['event']['event_id'] ?? '—'}}</td>
                      <td>{{ $account['ceremony']['name'] ?? '—'}}</td>
                      <td>{{ $account['services']['name'] ?? '—'}}</td>
                      <td>{{ $account['payment_mode'] ?? '—' }}</td>
                      <td>{{ $account['remarks'] ?? '—'}}</td>
                      <td>{{ $account['payment_date'] ?? '—'}}</td>


                    </tr>

                    @endforeach



                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


 <script>
document.addEventListener("DOMContentLoaded", function() {
  let totalCharges = 0;
  let totalAdvance = 0;
  let totalBalance = 0;

  // Normalize header text safely
  const headers = Array.from(document.querySelectorAll("thead th"))
    .map(th => th.textContent.trim().toLowerCase().replace(/\s+/g, ""));

  console.log("Headers found:", headers); // 🔍 debug

  const chargesIndex = headers.findIndex(h => h.includes("charges"));
  const advanceIndex = headers.findIndex(h => h.includes("advance"));
  const balanceIndex = headers.findIndex(h => h.includes("balance"));

  console.log("Indexes:", {chargesIndex, advanceIndex, balanceIndex}); // 🔍 debug

  // Loop through rows
  document.querySelectorAll("tbody tr").forEach(row => {
    const cells = row.cells;

    const charges = parseFloat(cells[chargesIndex]?.textContent.replace(/[^0-9.\-]/g, "")) || 0;
    const advance = parseFloat(cells[advanceIndex]?.textContent.replace(/[^0-9.\-]/g, "")) || 0;
    const balance = parseFloat(cells[balanceIndex]?.textContent.replace(/[^0-9.\-]/g, "")) || 0;

    totalCharges += charges;
    totalAdvance += advance;
    totalBalance += balance;
  });

  // Print to summary section
  document.getElementById("totalCharges").textContent = totalCharges.toFixed(2);
  document.getElementById("totalAdvance").textContent = totalAdvance.toFixed(2);
  document.getElementById("totalBalance").textContent = totalBalance.toFixed(2);
});
</script>



  <script>
    $(document).on('click', '.edit-option', async function(e) {
      e.preventDefault();
      const editId = $(this).data('id'); // Corrected here
      const url = $(this).data('url');

      const confirm = await Swal.fire({
        title: 'Edit Confirmation',
        text: `Do you want to edit this record (ID: ${editId})?`, // Corrected here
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
          "type-id": "checkbox",
          "charges-id": "search",
          "advance-id": "search",
          "event-id": "search",
          "ceremony-id": "checkbox",
          "service-id": "checkbox",
          "remark-id": "search",
          "date-id": "search",
          "balance-id": "search",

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
        const table = document.getElementById("crewAccByIdTable");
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
        const table = document.getElementById("crewAccByIdTable");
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
        const table = document.getElementById('crewAccByIdTable');
        const visibleRows = this.getVisibleTableData(table);

        // Create a worksheet
        const ws = XLSX.utils.aoa_to_sheet(visibleRows);

        // Create a workbook
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "crewAccById Data");

        // Export the file as XLSX
        XLSX.writeFile(wb, 'Crew_Account_List_ById_Report.xlsx');
      }

      exportToCSV() {
        const table = document.getElementById('crewAccByIdTable');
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
        link.setAttribute('download', 'Crew_Account_List_ById_Report.csv');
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
        const table = document.getElementById('crewAccByIdTable');
        const visibleRows = this.getVisibleTableData(table);

        // Extract headers and data
        const headers = visibleRows[0];
        const data = visibleRows.slice(1);

        // Add title
        doc.setFontSize(16);
        doc.text('crewAccById Report', 14, 15);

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
        doc.save('Crew_Account_List_ById_Report.pdf');
      }

      getVisibleTableData(table) {
        const rows = [];
        const headerRow = table.querySelector('thead tr');
        const dataRows = table.querySelectorAll('tbody tr:not(.filtered-out)');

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
        const table = document.getElementById("crewAccByIdTable");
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
        document.querySelectorAll("#crewAccByIdTable tbody tr").forEach((row) => {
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
        const table = document.getElementById("crewAccByIdTable");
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