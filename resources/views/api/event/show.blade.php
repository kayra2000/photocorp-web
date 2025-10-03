<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->
<style>
  .table {
    height: 160px;
  }
</style>


<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    
                    <li class="breadcrumb-item" aria-current="page">Reports</li>
                    <li class="breadcrumb-item" aria-current="page">Event Report</li>
                </ul>
            </div>
        </div>
        @include('api.layout.alerts')

        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Event Report</h5>
            </div>
            <div class="col-md-4  d-flex justify-content-center">
                <div class="total-enquiry-badge bg-light p-2 rounded">
                    <span class="fw-medium">Total Events:</span>
                    <span class="badge bg-primary ms-2" id="totalCount">{{ count($events ?? []) }}</span>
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
<!-- Table Container with Fixed Header -->
<div class="content">
    <div class="card first-card">
        <div class="card second-card mb-0">
            <div class="card-body p-0">
                <div class="table-container">
                    <!-- <table class="table-bordered table-hover responsive fixed-header-table" id="myTable">
                        <thead class="thead-red">
                            <tr id="headerRow"> -->

                    <table class="table table-hover customPersistTable fixed-header-table" id="employeeTable">
                        <thead class="thead-red">
                            <tr id="headerRow">
                                <th scope="col">Action</th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Event Id</span>
                                            <i class="fas fa-filter filter-icon" data-column="event-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-event-id">
                                            <div class="filter-header">Filter Event ID</div>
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
                                            <span>Event Name</span>
                                            <i class="fas fa-filter filter-icon" data-column="event-name"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-event-name">
                                            <div class="filter-header">Filter Event Name</div>
                                            <div class="filter-options" id="options-event-name"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="event-name">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="event-name">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Event For</span>
                                            <i class="fas fa-filter filter-icon" data-column="event-for"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-event-for">
                                            <div class="filter-header">Filter Event For</div>
                                            <div class="filter-options" id="options-event-for"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="event-for">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="event-for">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Customer Id</span>
                                            <i class="fas fa-filter filter-icon" data-column="customer-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-customer-id">
                                            <div class="filter-header">Filter Customer ID</div>
                                            <div class="filter-options" id="options-customer-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="customer-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Customer Name</span>
                                            <i class="fas fa-filter filter-icon" data-column="customer-name"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-customer-name">
                                            <div class="filter-header">Filter Customer Name</div>
                                            <div class="filter-options" id="options-customer-name"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="customer-name">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-name">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Customer Email</span>
                                            <i class="fas fa-filter filter-icon" data-column="customer-email"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-customer-email">
                                            <div class="filter-header">Filter Customer Email</div>
                                            <div class="filter-options" id="options-customer-email"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="customer-email">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-email">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Customer Phone</span>
                                            <i class="fas fa-filter filter-icon" data-column="customer-phone"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-customer-phone">
                                            <div class="filter-header">Filter Customer Phone</div>
                                            <div class="filter-options" id="options-customer-phone"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="customer-phone">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-phone">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Amount</span>
                                            <i class="fas fa-filter filter-icon" data-column="amount"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-event-id">
                                            <div class="filter-header">Filter Event ID</div>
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
                                            <span>Advance</span>
                                            <i class="fas fa-filter filter-icon" data-column="advance"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-advance">
                                            <div class="filter-header">Filter Advance</div>
                                            <div class="filter-options" id="options-advance"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="advance">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="advance">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Discount</span>
                                            <i class="fas fa-filter filter-icon" data-column="discount"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-discount">
                                            <div class="filter-header">Filter Discount</div>
                                            <div class="filter-options" id="options-discount"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="discount">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="discount">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Balance</span>
                                            <i class="fas fa-filter filter-icon" data-column="balance"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-balance">
                                            <div class="filter-header">Filter Balance</div>
                                            <div class="filter-options" id="options-balance"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="balance">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="balance">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Status</span>
                                            <i class="fas fa-filter filter-icon" data-column="status"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-status">
                                            <div class="filter-header">Filter Status</div>
                                            <div class="filter-options" id="options-status"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="status">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="status">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Reference By</span>
                                            <i class="fas fa-filter filter-icon" data-column="refer"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-refer">
                                            <div class="filter-header">Filter Reference By</div>
                                            <div class="filter-options" id="options-refer"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="refer">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="refer">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Remarks</span>
                                            <i class="fas fa-filter filter-icon" data-column="remarks"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-remarks">
                                            <div class="filter-header">Filter Remarks</div>
                                            <div class="filter-options" id="options-remarks"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="remarks">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="remarks">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="eventTableBody" style="font-size:15px;">
                            @foreach($events as $row)
                            <tr>
                                <td>
                                    <a href="#" class="view-option" data-id="{{ $row['event_id'] ?? '' }}" data-url="{{ route('api.view.events', ['id' => $row['id']]) }}"><i class="fa fa-eye text-primary"></i></a>
                                </td>


                                <td>{{ $row['event_id'] ?? '—' }}</td>
                                <td>{{ $row['eventName']['name'] ?? '—' }}</td>
                                <td>{{ $row['event_for'] ?? '—' }}</td>
                                <td>{{ $row['customer']['customer_id'] ?? '—' }}</td>
                                <td>{{ $row['customer']['customer_name'] ?? '—' }}</td>
                                <td>{{ $row['customer']['customer_email'] ?? '—' }}</td>
                                <td>{{ $row['customer']['mobile_no'] ?? '—' }}</td>
                                <td>{{ $row['bill_amount'] ?? '—' }}</td>
                                <td>{{ $row['advanced_taken'] ?? '—' }}</td>
                                <td>{{ $row['discount'] ?? '—' }}</td>
                                <td>{{ $row['balance_amount'] ?? '—' }}</td>
                                <td>{{ $row['event_status'] ?? '—' }}</td>
                               <td>{{ $row['refer_by'] ?? '—' }}</td>
                                <td>{{ $row['remark'] ?? '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).on('click', '.view-option', async function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const url = $(this).data('url');

        const confirm = await Swal.fire({
            title: 'View Confirmation',
            text: `Are you sure want to View (ID: ${id})?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, View',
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
                "event-id": "search",
                "event-name": "checkbox",
                "event-for": "checkbox",
                "customer-id": "search",
                "customer-name": "search",
                "customer-email": "search",
                "customer-phone": "search",
                "amount": "search",
                "advance": "search",
                "discount": "search",
                "balance": "search",
                "status": "checkbox",
                 "refer": "search",
                "remarks": "search"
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
            const table = document.getElementById("employeeTable");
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
            const table = document.getElementById("employeeTable");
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
            const table = document.getElementById('employeeTable');
            const visibleRows = this.getVisibleTableData(table);

            // Create a worksheet
            const ws = XLSX.utils.aoa_to_sheet(visibleRows);

            // Create a workbook
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Events Data");

            // Export the file as XLSX
            XLSX.writeFile(wb, 'Event_Report.xlsx');
        }

        exportToCSV() {
            const table = document.getElementById('employeeTable');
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
            link.setAttribute('download', 'Event_Report.csv');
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
            const table = document.getElementById('employeeTable');
            const visibleRows = this.getVisibleTableData(table);

            // Extract headers and data
            const headers = visibleRows[0];
            const data = visibleRows.slice(1);

            // Add title
            doc.setFontSize(16);
            doc.text('Events Report', 14, 15);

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
            doc.save('Event_Report.pdf');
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
            const table = document.getElementById("employeeTable");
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
            document.querySelectorAll("#employeeTable tbody tr").forEach((row) => {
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
            const table = document.getElementById("employeeTable");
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