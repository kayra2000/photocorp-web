<!-- header Start -->

@extends('api.layout.app')
@section('content')

<!-- Your dashboard content goes here -->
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

                    <li class="breadcrumb-item"><a href="">invoice</a></li>
                    <li class="breadcrumb-item" aria-current="page">Invoice List</li>

                </ul>
            </div>
        </div>


        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Invoice List</h5>
            </div>
            <div class="col-md-4  d-flex justify-content-center">
                <div class="total-enquiry-badge bg-light p-2 rounded">
                    <span class="fw-medium">Total Invoices:</span>
                    <span class="badge bg-primary ms-2" id="totalCount">{{ count($invoicesData ?? []) }}</span>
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
<div class="content">
    <div class="card first-card">
        <div class="card second-card">
            <div class="card-body p-0">
                <div class="row mb-3 mx-0">
                    <div class="col-12">
                        <div class="row g-2 g-md-3">

                            <!-- Total Income -->
                            <div class="d-flex col-6 col-md-4 col-lg-3 align-items-center">
                                <strong class="me-2 min-width-100">Invoice Amount:</strong>
                                <span class="text-truncate fw-bold" id="totalInvoiceAmount">0.00</span>
                            </div>

                            <!-- Total SGST -->
                            <div class="d-flex col-6 col-md-4 col-lg-3 align-items-center">
                                <strong class="me-2 min-width-100">Total SGST:</strong>
                                <span class="text-truncate fw-bold" id="totalsgstAmount">0.00</span>
                            </div>

                            <!-- Total CGST -->
                            <div class="d-flex col-6 col-md-4 col-lg-3 align-items-center">
                                <strong class="me-2 min-width-100">Total CGST:</strong>
                                <span class="text-truncate fw-bold" id="totalcgstAmount">0.00</span>
                            </div>

                            <!-- Total IGST -->
                            <div class="d-flex col-6 col-md-4 col-lg-3 align-items-center">
                                <strong class="me-2 min-width-100">Total IGST:</strong>
                                <span class="text-truncate fw-bold" id="totaligstAmount">0.00</span>
                            </div>

                            <!-- Total Tax -->
                            <div class="d-flex col-6 col-md-4 col-lg-3 align-items-center">
                                <strong class="me-2 min-width-100">Total Tax:</strong>
                                <span class="text-truncate fw-bold" id="totaltaxAmount">0.00</span>
                            </div>

                            <!-- Grand Total Amount -->
                            <div class="d-flex col-6 col-md-4 col-lg-3 align-items-center">
                                <strong class="me-2 min-width-100">Grand Total:</strong>
                                <span class="text-truncate fw-bold" id="totalAmount">0.00</span>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="table-container">


                    <table class="table table-hover customPersistTable fixed-header-table" id="InvoiceListTable">
                        <thead class="thead-red">
                            <tr id="headerRow">
                                <th scope="col">Sr. No.</th>
                                <th scope="col">Action</th>

                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Invoice Type</span>
                                            <i class="fas fa-filter filter-icon" data-column="invType-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-invType-id">
                                            <div class="filter-header">Filter Invoice Type</div>
                                            <div class="filter-options" id="options-invType-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="invType-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="invType-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Invoice No.</span>
                                            <i class="fas fa-filter filter-icon" data-column="invNo-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-invNo-id">
                                            <div class="filter-header">Filter Invoice No.</div>
                                            <div class="filter-options" id="options-invNo-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="invNo-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="invNo-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Invoice Date</span>
                                            <i class="fas fa-filter filter-icon" data-column="invNo-date"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-invNo-date">
                                            <div class="filter-header">Filter Invoice Date</div>
                                            <div class="filter-options" id="options-invNo-date"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="invNo-date">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="invNo-date">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Customer Id</span>
                                            <i class="fas fa-filter filter-icon" data-column="cust-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-cust-id">
                                            <div class="filter-header">Filter Customer Id</div>
                                            <div class="filter-options" id="options-cust-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="cust-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="cust-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Customer Name</span>
                                            <i class="fas fa-filter filter-icon" data-column="custname-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-custname-id">
                                            <div class="filter-header">Filter Customer Name</div>
                                            <div class="filter-options" id="options-custname-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="custname-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="custname-id">Clear</button>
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
                                            <span>Event Name</span>
                                            <i class="fas fa-filter filter-icon" data-column="eventname-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-eventname-id">
                                            <div class="filter-header">Filter Event Name</div>
                                            <div class="filter-options" id="options-eventname-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="eventname-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="eventname-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Remarks</span>
                                            <i class="fas fa-filter filter-icon" data-column="remarks-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-remarks-id">
                                            <div class="filter-header">Filter Remarks</div>
                                            <div class="filter-options" id="options-remarks-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="remarks-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="remarks-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Invoice Amount</span>
                                            <i class="fas fa-filter filter-icon" data-column="invAmt-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-invAmt-id">
                                            <div class="filter-header">Filter Invoice Amount</div>
                                            <div class="filter-options" id="options-invAmt-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="invAmt-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="invAmt-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>SGST(9%)</span>
                                            <i class="fas fa-filter filter-icon" data-column="sgst-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-sgst-id">
                                            <div class="filter-header">Filter SGST(9%)</div>
                                            <div class="filter-options" id="options-sgst-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="sgst-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="sgst-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>CGST(9%)</span>
                                            <i class="fas fa-filter filter-icon" data-column="cgst-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-cgst-id">
                                            <div class="filter-header">Filter CGST(9%)</div>
                                            <div class="filter-options" id="options-cgst-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="cgst-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="cgst-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>IGST(18%)</span>
                                            <i class="fas fa-filter filter-icon" data-column="igst-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-igst-id">
                                            <div class="filter-header">Filter IGST(18%)</div>
                                            <div class="filter-options" id="options-igst-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="igst-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="igst-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Total GST</span>
                                            <i class="fas fa-filter filter-icon" data-column="gst-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-gst-id">
                                            <div class="filter-header">Filter Total GST</div>
                                            <div class="filter-options" id="options-gst-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="gst-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="gst-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Total Amount</span>
                                            <i class="fas fa-filter filter-icon" data-column="amt-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-amt-id">
                                            <div class="filter-header">Filter Total Amount</div>
                                            <div class="filter-options" id="options-amt-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="amt-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="amt-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                            </tr>
                        </thead>
                        <tbody style="font-size: 14px;"> <!-- Increased base font size -->
                            <?php $i = 1; ?>
                            @foreach($invoicesData as $invoice)
                            <tr>
                                <td style="font-size: 15px; font-weight: 500;">{{ $i }}</td>
                                <td class="position-relative" style="text-align: justify;">
                                    <i class="fa-solid fa-ellipsis-vertical"
                                        style="cursor: pointer;"
                                        onclick="toggleActionMenu(this)">
                                    </i>

                                    <div class="actionMenu position-absolute bg-white border rounded shadow"
                                        style="display: none; z-index: 1000; min-width: 120px;">
                                        <ul class="m-0 p-2 list-unstyled">

                                            {{-- Cancel Option --}}
                                            <li class="mb-1">
                                                <a href="#"
                                                    class="d-flex align-items-center text-danger text-decoration-none disabled"
                                                    style="pointer-events: none;">
                                                    <i class="fa fa-times-circle me-2"></i>
                                                    Cancel
                                                </a>
                                            </li>
                                            {{-- Print Invoice Option --}}
                                            <li>

                                                <a href="{{ url('/api/invoice_format/' . ($invoice['id'] ?? '')) }}"
                                                    class="d-flex align-items-center text-success text-decoration-none">
                                                    <i class="fas fa-print me-2"></i>
                                                    Print
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                </td>
                                <td>{{ $invoice['invoice_type'] ?? '—' }}</td>
                                <td style="font-weight: 500;">{{ $invoice['invoice_no'] ?? '—' }}</td> <!-- Bold for invoice number -->
                                <td style="font-weight: 500;">{{ \Carbon\Carbon::parse($invoicesFormat['date'] ?? '')->format('d-m-Y') }}</td>
                                <td>{{ $invoice['customer']['customer_id'] ?? '—' }}</td>
                                <td style="font-weight: 500;">{{ $invoice['customer']['customer_name'] ?? '—' }}</td> <!-- Bold for customer name -->
                                <td>{{ $invoice['event']['event_id'] ?? '—' }}</td>
                                <td style="font-weight: 500;"> <!-- Bold for event name -->
                                    {{ $invoice['event_master']['name'] ?? '—' }}
                                </td>
                                <td>{{ $invoice['remarks'] ?? '—' }}</td>
                                <td class="text-end">{{ number_format($invoice['amount'] ?? 0, 2) }}</td> <!-- Right-aligned for amounts -->
                                <td class="text-end">{{ number_format($invoice['sgst'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($invoice['cgst'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($invoice['igst'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($invoice['total_tax'] ?? 0, 2) }}</td>
                                <td class="text-end fw-bold">{{ number_format($invoice['total_amount'] ?? 0, 2) }}</td> <!-- Bold for total amount -->

                            </tr>
                            <?php $i++; ?>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let totalinvoiceamount = 0;
        let totalsgst = 0;
        let totalcgst = 0;
        let totaligst = 0;
        let totaltax = 0;
        let totalamount = 0;

        document.querySelectorAll("table tbody tr").forEach(row => {
            // Clean text: remove commas, currency symbols, spaces
            let invoiceText = row.cells[9].textContent.trim().replace(/[^0-9.\-]/g, '');
            let sgstText = row.cells[10].textContent.trim().replace(/[^0-9.\-]/g, '');
            let cgstText = row.cells[11].textContent.trim().replace(/[^0-9.\-]/g, '');
            let igstText = row.cells[12].textContent.trim().replace(/[^0-9.\-]/g, '');
            let taxText = row.cells[13].textContent.trim().replace(/[^0-9.\-]/g, '');
            let amountText = row.cells[14].textContent.trim().replace(/[^0-9.\-]/g, '');

            const invoiceamount = parseFloat(invoiceText) || 0;
            const sgstamount = parseFloat(sgstText) || 0;
            const cgstamount = parseFloat(cgstText) || 0;
            const igstamount = parseFloat(igstText) || 0;
            const taxamount = parseFloat(taxText) || 0;
            const amount = parseFloat(amountText) || 0;

            totalinvoiceamount += invoiceamount;
            totalsgst += sgstamount;
            totalcgst += cgstamount;
            totaligst += igstamount;
            totaltax += taxamount;
            totalamount += amount;
        });

        document.getElementById('totalInvoiceAmount').textContent = totalinvoiceamount.toFixed(2);
        document.getElementById('totalsgstAmount').textContent = totalsgst.toFixed(2);
        document.getElementById('totalcgstAmount').textContent = totalcgst.toFixed(2);
        document.getElementById('totaligstAmount').textContent = totaligst.toFixed(2);
        document.getElementById('totaltaxAmount').textContent = totaltax.toFixed(2);
        document.getElementById('totalAmount').textContent = totalamount.toFixed(2);
    });
</script>




<script>
    class IntegratedTableManager {
        constructor() {
            this.activeFilters = {};
            this.columnData = {};
            this.sortableInstance = null;
            this.filterTypes = {
                "invType-id": "search",
                "invNo-id": "search",
                "invNo-date": "search",
                "cust-id": "search",
                "custname-id": "search",
                "event-id": "search",
                "eventname-id": "checkbox",
                "remarks-id": "search",
                "invAmt-id": "search",
                "sgst-id": "search",
                "cgst-id": "search",
                "igst-id": "search",
                "gst-id": "search",
                "amt-id": "search",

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
            const table = document.getElementById("InvoiceListTable");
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
            const table = document.getElementById("InvoiceListTable");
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
            const table = document.getElementById('InvoiceListTable');
            const visibleRows = this.getVisibleTableData(table);

            // Create a worksheet
            const ws = XLSX.utils.aoa_to_sheet(visibleRows);

            // Create a workbook
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "InvoiceList Data");

            // Export the file as XLSX
            XLSX.writeFile(wb, 'Invoice_List_Report.xlsx');
        }

        exportToCSV() {
            const table = document.getElementById('InvoiceListTable');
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
            link.setAttribute('download', 'Invoice_List_Report.csv');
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
            const table = document.getElementById('InvoiceListTable');
            const visibleRows = this.getVisibleTableData(table);

            // Extract headers and data
            const headers = visibleRows[0];
            const data = visibleRows.slice(1);

            // Add title
            doc.setFontSize(16);
            doc.text('InvoiceList Report', 14, 15);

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
            doc.save('Invoice_List_Report.pdf');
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
            const table = document.getElementById("InvoiceListTable");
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
            document.querySelectorAll("#InvoiceListTable tbody tr").forEach((row) => {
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
            const table = document.getElementById("InvoiceListTable");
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

<script>
    function toggleActionMenu(icon) {
        event.stopPropagation();

        document.querySelectorAll('.actionMenu').forEach(m => {
            if (m !== icon.nextElementSibling) {
                m.style.display = 'none';
            }
        });

        const menu = icon.nextElementSibling;
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }
</script>
<!-- Footer Start -->
@endsection
<!-- Footer End -->