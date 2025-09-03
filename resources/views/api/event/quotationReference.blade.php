<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->
<style>
    .table {
        height: 160px;
    }
</style>

<!-- [ Main Content ] start -->

<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Event Booking</li>
                    <li class="breadcrumb-item" aria-current="page">With Reference</li>
                    <li class="breadcrumb-item" aria-current="page">Quotation</li>
                </ul>
            </div>
        </div>
        @include('api.layout.alerts')

        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Quotation Reference</h5>
            </div>
            <div class="col-md-4  d-flex justify-content-center">
                <div class="total-enquiry-badge bg-light p-2 rounded">
                    <span class="fw-medium">Total Quotations:</span>
                    <span class="badge bg-primary ms-2" id="totalCount">{{ count($quotations ?? []) }}</span>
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
        @include('api.layout.alerts')
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <div class="card-body p-0">
                    <div class="table-container">
                        <table class="table table-hover customPersistTable fixed-header-table" id="quotationRefTable">
                            <thead class="thead-red">
                                <tr id="headerRow">
                                    <th>Action</th>
                                    <th scope="col" draggable="true">
                                        <div class="filter-container">
                                            <div class="filter-header">
                                                <span>Quotation Id </span>
                                                <i class="fas fa-filter filter-icon" data-column="quotation-id"></i>
                                            </div>

                                            <div class="filter-dropdown" id="filter-quotation-id">
                                                <div class="filter-header">Filter Quotation Id</div>
                                                <div class="filter-options" id="options-quotation-id"></div>

                                                <div class="filter-actions">
                                                    <button class="btn btn-primary btn-sm apply-filter" data-column="quotation-id">Apply</button>
                                                    <button class="btn btn-secondary btn-sm clear-filter" data-column="quotation-id">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <th scope="col" draggable="true">
                                        <div class="filter-container">
                                            <div class="filter-header">
                                                <span>Quotation Date </span>
                                                <i class="fas fa-filter filter-icon" data-column="quotation-date"></i>
                                            </div>

                                            <div class="filter-dropdown" id="filter-quotation-date">
                                                <div class="filter-header">Filter Quotation Date</div>
                                                <div class="filter-options" id="options-quotation-date"></div>

                                                <div class="filter-actions">
                                                    <button class="btn btn-primary btn-sm apply-filter" data-column="quotation-date">Apply</button>
                                                    <button class="btn btn-secondary btn-sm clear-filter" data-column="quotation-date">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>

                                    <th scope="col" draggable="true">
                                        <div class="filter-container">
                                            <div class="filter-header">
                                                <span>Quotation Valid Date </span>
                                                <i class="fas fa-filter filter-icon" data-column="quotation-valid-date"></i>
                                            </div>

                                            <div class="filter-dropdown" id="filter-quotation-valid-date">
                                                <div class="filter-header">Filter Quotation Valid Date</div>
                                                <div class="filter-options" id="options-quotation-valid-date"></div>

                                                <div class="filter-actions">
                                                    <button class="btn btn-primary btn-sm apply-filter" data-column="quotation-valid-date">Apply</button>
                                                    <button class="btn btn-secondary btn-sm clear-filter" data-column="quotation-valid-date">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>

                                    <th>
                                        <div class="filter-container">
                                            <div class="filter-header">
                                                <span>Customer ID</span>
                                                <i
                                                    class="fas fa-filter filter-icon"
                                                    data-column="cust-id"></i>
                                            </div>

                                            <div class="filter-dropdown" id="filter-cust-id">
                                                <div class="filter-header">Filter Customer ID</div>
                                                <div class="filter-options" id="options-cust-id"></div>
                                                <div class="filter-actions">
                                                    <button
                                                        class="btn btn-primary btn-sm apply-filter"
                                                        data-column="cust-id">
                                                        Apply
                                                    </button>
                                                    <button
                                                        class="btn btn-secondary btn-sm clear-filter"
                                                        data-column="cust-id">
                                                        Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="filter-container">
                                            <div class="filter-header">
                                                <span>Customer Name</span>
                                                <i
                                                    class="fas fa-filter filter-icon"
                                                    data-column="custname-id"></i>
                                            </div>

                                            <div class="filter-dropdown" id="filter-custname-id">
                                                <div class="filter-header">Filter Customer Name</div>
                                                <div class="filter-options" id="options-custname-id"></div>
                                                <div class="filter-actions">
                                                    <button
                                                        class="btn btn-primary btn-sm apply-filter"
                                                        data-column="custname-id">
                                                        Apply
                                                    </button>
                                                    <button
                                                        class="btn btn-secondary btn-sm clear-filter"
                                                        data-column="custname-id">
                                                        Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="filter-container">
                                            <div class="filter-header">
                                                <span>Customer Mobile No.</span>
                                                <i
                                                    class="fas fa-filter filter-icon"
                                                    data-column="custmob-id"></i>
                                            </div>

                                            <div class="filter-dropdown" id="filter-custmob-id">
                                                <div class="filter-header">Filter Customer Mobile No.</div>
                                                <div class="filter-options" id="options-custmob-id"></div>
                                                <div class="filter-actions">
                                                    <button
                                                        class="btn btn-primary btn-sm apply-filter"
                                                        data-column="custmob-id">
                                                        Apply
                                                    </button>
                                                    <button
                                                        class="btn btn-secondary btn-sm clear-filter"
                                                        data-column="custmob-id">
                                                        Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="filter-container">
                                            <div class="filter-header">
                                                <span>Customer Email ID</span>
                                                <i
                                                    class="fas fa-filter filter-icon"
                                                    data-column="custemail-id"></i>
                                            </div>

                                            <div class="filter-dropdown" id="filter-custemail-id">
                                                <div class="filter-header">Filter Customer Email ID</div>
                                                <div class="filter-options" id="options-custemail-id"></div>
                                                <div class="filter-actions">
                                                    <button
                                                        class="btn btn-primary btn-sm apply-filter"
                                                        data-column="custemail-id">
                                                        Apply
                                                    </button>
                                                    <button
                                                        class="btn btn-secondary btn-sm clear-filter"
                                                        data-column="custemail-id">
                                                        Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="filter-container">
                                            <div class="filter-header">
                                                <span> Total Amount</span>
                                                <i
                                                    class="fas fa-filter filter-icon"
                                                    data-column="total-id"></i>
                                            </div>

                                            <div class="filter-dropdown" id="filter-total-id">
                                                <div class="filter-header">Filter Total Amount</div>
                                                <div class="filter-options" id="options-total-id"></div>
                                                <div class="filter-actions">
                                                    <button
                                                        class="btn btn-primary btn-sm apply-filter"
                                                        data-column="total-id">
                                                        Apply
                                                    </button>
                                                    <button
                                                        class="btn btn-secondary btn-sm clear-filter"
                                                        data-column="total-id">
                                                        Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="filter-container">
                                            <div class="filter-header">
                                                <span>Date</span>
                                                <i
                                                    class="fas fa-filter filter-icon"
                                                    data-column="date-id"></i>
                                            </div>

                                            <div class="filter-dropdown" id="filter-date-id">
                                                <div class="filter-header">Filter Date</div>
                                                <div class="filter-options" id="options-date-id"></div>
                                                <div class="filter-actions">
                                                    <button
                                                        class="btn btn-primary btn-sm apply-filter"
                                                        data-column="date-id">
                                                        Apply
                                                    </button>
                                                    <button
                                                        class="btn btn-secondary btn-sm clear-filter"
                                                        data-column="date-id">
                                                        Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($quotations as $row)
                                <tr>
                                    <td>
                                        <a href="#" class="view-option" data-id="{{ $row['id'] }}">
                                            <i
                                                class="fa fa-copy text-primary"></i>
                                        </a>


                                        <!-- 
                                        <i class="fa-solid fa-ellipsis-vertical actionButton"></i>
                                        <div class="actionMenu" id="actionMenu" style="display: none;">
                                            <ul class="m-0 p-2">
                                                <li class="m-0 p-0">
                                                    <a href="#" class="view-option" data-id="{{ $row['id'] }}">
                                                        <i id="toggleIcon"
                                                            class="fa fa-eye text-primary"></i>
                                                    </a>
                                                </li>
                                                <li class="m-0 p-0">
                                                            <a href="#" class="edit-option">
                                                                <i class="fa fa-edit text-warning"></i>
                                                            </a>
                                                        </li>
                                                <li class="m-0 p-0">
                                                            <a href="#" class="delete-option">
                                                                <i class="fa fa-trash text-danger"></i>
                                                            </a>
                                                        </li>
                                            </ul>
                                        </div> -->
                                    </td>
                                    <td>{{ $row['q_id'] ?? '—' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row['created_at'] ?? '')->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row['created_at'] ?? '')->addDays(15)->format('d-m-Y') }}</td>
                                    <td>{{$row['customer']['customer_id'] ?? '—'}}</td>
                                    <td>{{$row['customer']['customer_name'] ?? $row['customer_name']}}</td>
                                    <td>{{$row['customer']['mobile_no'] ?? $row['customer_phone']}}</td>
                                    <td>{{$row['customer']['customer_email'] ?? $row['customer_email'] ?? '--'}}</td>

                                    <td>
                                        @if(!empty($row['charges']))
                                        {{$row['charges'] ?? '—'}}
                                        @else
                                        {{$row['grand_total'] ?? '—'}}
                                        @endif
                                    </td>
                                    <td>{{date('d-m-Y',strtotime($row['created_at'] ?? ''))}}</td>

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
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="eventremarksModal" tabindex="-1" aria-labelledby="eventremarksModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header pt-0">
                <h5 class="modal-title" id="eventremarksModalLabel">Enquiry ID :- <span id="eventqueryId">-</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                <button type="reset" class="btn btn-secondary float-end" data-bs-dismiss="modal">Close</button>

            </div>
        </div>
    </div>
</div>
<script>
    $(document).on('click', '.view-option', function(e) {
        e.preventDefault();
        let eventId = $(this).data('id');

        window.location.href = '/api/event-add-quotation-Reference/' + eventId;
    });
</script>

<script>
    class IntegratedTableManager {
        constructor() {
            this.activeFilters = {};
            this.columnData = {};
            this.sortableInstance = null;
            this.filterTypes = {
                "quotation-id": "search",
                "quotation-date": "search",
                "quotation-valid-date": "search",
                "custemail-id": "search",
                "custmob-id": "search",
                "cust-id": "search",
                "custname-id": "search",
                "total-id": "search",
                "date-id": "search",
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
            const table = document.getElementById("quotationRefTable");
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
            const table = document.getElementById("quotationRefTable");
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
            const table = document.getElementById('quotationRefTable');
            const visibleRows = this.getVisibleTableData(table);

            // Create a worksheet
            const ws = XLSX.utils.aoa_to_sheet(visibleRows);

            // Create a workbook
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "QuotationReference Data");

            // Export the file as XLSX
            XLSX.writeFile(wb, 'Quotation_Reference_Report.xlsx');
        }

        exportToCSV() {
            const table = document.getElementById('quotationRefTable');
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
            link.setAttribute('download', 'Quotation_Reference_Report.csv');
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
            const table = document.getElementById('quotationRefTable');
            const visibleRows = this.getVisibleTableData(table);

            // Extract headers and data
            const headers = visibleRows[0];
            const data = visibleRows.slice(1);

            // Add title
            doc.setFontSize(16);
            doc.text('QuotationReference Report', 14, 15);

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
            doc.save('Quotation_Reference_Report.pdf');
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
            const table = document.getElementById("quotationRefTable");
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
            document.querySelectorAll("#quotationRefTable tbody tr").forEach((row) => {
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
            const table = document.getElementById("quotationRefTable");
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