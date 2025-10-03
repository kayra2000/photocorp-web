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

                    <li class="breadcrumb-item active" aria-current="page">Crew</li>
                    <li class="breadcrumb-item active" aria-current="page">Crew Ceremony Service Charges</li>
                </ul>
            </div>
        </div>

        @include('api.layout.alerts')

        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Crew Ceremony Service Charges Report</h5>

            </div>

            <div class="col-md-4  d-flex justify-content-center">
                <div class="total-enquiry-badge bg-light p-2 rounded">
                    <span class="fw-medium">Total Booking:</span>
                    <span class="badge bg-primary ms-2" id="totalCount">{{ count($crewAccountBookingReport ?? [] ) }}</span>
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
    <div class="card">
        <div class="card-body">
            <div class="card border-0 shadow p-0 bg-body-tertiary">

                <div class="card-body p-0">

                    <div class="card">
                        <div class="row  p-3">
                            <div class="row ">
                                <div class=" col-sm-4 col-md-6 col-lg-3 ">
                                    <strong>Crew ID:</strong>
                                    <span>{{ $crewAccount['crew_id'] ?? '—' }}</span>
                                </div>
                                <div class=" col-md-6 col-lg-3 ">
                                    <strong> Name :</strong>
                                    <span>{{ $crewAccount['crew_name'] ?? '—' }}</span>
                                </div>

                                <div class="col-sm-4 col-md-6 col-lg-3 ">
                                    <strong>Phone :</strong>
                                    <span>{{ $crewAccount['crew_phone'] ??'—' }}</span>
                                </div>

                                <input type="hidden" name="crew_id" value="{{$crewAccount['id']}}">
                            </div>


                            <!-- Add Master for Ceremony & srevices -->
                            <div class="row">
                                <table class="table mt-4">
                                    <thead>
                                        <tr>
                                            <th scope="col">Ceremony Name</th>
                                            <th scope="col">Service Name</th>
                                            <th scope="col">Charges</th>
                                            <th scope="col" class="text-center">
                                                Action
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="servicesTableBody">
                                        @php
                                        $selectedCeremonies = $selectedCeremonies ?? [];
                                        @endphp
                                        <tr class="ceremony-row" data-ceremony-id="ceremony-0">
                                            <td>
                                                <select class="form-control input-design" name="ceremony_id[]">
                                                    <option value="" disabled selected>Select Ceremony</option>
                                                    @foreach($ceremoniesData as $ceremony)
                                                    <option value="{{ $ceremony['id']}}">
                                                        {{ $ceremony['name']}}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control input-design" name="service_id[]">
                                                    <option value="" disabled selected>Select Service</option>
                                                    @foreach($services as $service)
                                                    <option value="{{ $service['id']}}">
                                                        {{ $service['name']}}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="payment[]" class="form-control input-design validate-numeric" placeholder="Enter Charges">
                                            </td>
                                            <td>
                                                <!-- Add Service Button -->
                                                <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
                                                <!-- Remove Service Button -->
                                                <button type="button" class="btn btn-sm btn-outline-danger  remove-btn">×</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <!-- JSON DATA FOR JAVASCRIPT -->
                                    <span id="services-data" style="display:none;">@json($services)</span>
                                    <span id="ceremony-data" style="display:none;">@json($ceremoniesData)</span>
                                </table>

                                <div class="text-left mb-3">
                                    <button type="button" id="addMoreBtn1"
                                        class="btn btn-outline-primary add-more-btn add-more-btn-style btn-sm">Add Ceremony
                                    </button>
                                </div>
                            </div>
                            <!-- Add Master for Ceremony & srevices -->



                            <div class="table-container">
                                <table class="table table-hover customPersistTable fixed-header-table" id="crewAccBookingTable">
                                    <thead class="thead-red">
                                        <tr id="headerRow">
                                            <th scope="col" draggable="true">
                                                <div class="filter-container">
                                                    <div class="filter-header">
                                                        <span>Ceremony Start Date</span>
                                                        <i class="fas fa-filter filter-icon" data-column="cerStartDate-id"></i>
                                                    </div>
                                                    <div class="filter-dropdown" id="filter-cerStartDate-id">
                                                        <div class="filter-header">Filter Ceremony Start Date</div>
                                                        <div class="filter-options" id="options-cerStartDate-id"></div>
                                                        <div class="filter-actions">
                                                            <button class="btn btn-primary btn-sm apply-filter" data-column="cerStartDate-id">Apply</button>
                                                            <button class="btn btn-secondary btn-sm clear-filter" data-column="cerStartDate-id">Clear</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </th>
                                            <th scope="col" draggable="true">
                                                <div class="filter-container">
                                                    <div class="filter-header">
                                                        <span>Ceremony Start Time</span>
                                                        <i class="fas fa-filter filter-icon" data-column="cerStarttime-id"></i>
                                                    </div>
                                                    <div class="filter-dropdown" id="filter-cerStarttime-id">
                                                        <div class="filter-header">Filter Ceremony Start Time</div>
                                                        <div class="filter-options" id="options-cerStarttime-id"></div>
                                                        <div class="filter-actions">
                                                            <button class="btn btn-primary btn-sm apply-filter" data-column="cerStarttime-id">Apply</button>
                                                            <button class="btn btn-secondary btn-sm clear-filter" data-column="cerStarttime-id">Clear</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </th>
                                            <th scope="col" draggable="true">
                                                <div class="filter-container">
                                                    <div class="filter-header">
                                                        <span>Ceremony Name</span>
                                                        <i class="fas fa-filter filter-icon" data-column="cerName-id"></i>
                                                    </div>
                                                    <div class="filter-dropdown" id="filter-cerName-id">
                                                        <div class="filter-header">Filter Ceremony Name</div>
                                                        <div class="filter-options" id="options-cerName-id"></div>
                                                        <div class="filter-actions">
                                                            <button class="btn btn-primary btn-sm apply-filter" data-column="cerName-id">Apply</button>
                                                            <button class="btn btn-secondary btn-sm clear-filter" data-column="cerName-id">Clear</button>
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
                                                        <span>Skill</span>
                                                        <i class="fas fa-filter filter-icon" data-column="skill-id"></i>
                                                    </div>
                                                    <div class="filter-dropdown" id="filter-skill-id">
                                                        <div class="filter-header">Filter Skill</div>
                                                        <div class="filter-options" id="options-skill-id"></div>
                                                        <div class="filter-actions">
                                                            <button class="btn btn-primary btn-sm apply-filter" data-column="skill-id">Apply</button>
                                                            <button class="btn btn-secondary btn-sm clear-filter" data-column="skill-id">Clear</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </th>

                                        </tr>
                                    </thead>

                                    <tbody id="crewAccountBookingReportBody" style="font-size: 15px;">
                                        @foreach ($crewAccountBookingReport as $booking)
                                        <form class="crewAccountBookingReportForm" data-booking-id="{{ $booking['id'] ?? '' }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $booking['id'] }}">
                                            <tr>
                                                <td>{{ $booking['ceremony_start_date'] ?? '—' }}</td>
                                                <td>{{ $booking['ceremony_start_time'] ?? '—' }}</td>
                                                <td>{{ $booking['ceremony_id'] ?? '—' }}</td>
                                                <td>{{ $booking['event_id'] ?? '—' }}</td>
                                                <td>{{ $booking['event_name'] ?? '—'}}</td>
                                                <td>{{ $booking['event_for'] ?? '—'}}</td>
                                                <td>{{ $booking['booking_for_name'] ?? '—'}}</td>

                                            </tr>
                                        </form>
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

    <style>
        #searchBtn {
            background-color: #ffffff;
            color: #326844;
            border: 1px solid #326844 !important;
            transition: all 0.3s ease;
        }

        #searchBtn:hover {
            background-color: #326844;
            color: white;
        }

        #searchBtn:hover svg {
            fill: white;
        }

        /* Filter Button Styles */
        #filterButton {
            background-color: #ffffff;
            color: #007bff;
            border: 1px solid #007bff !important;
            transition: all 0.3s ease;
        }

        #filterButton:hover {
            background-color: #007bff;
            color: white;
        }

        #filterButton:hover svg {
            fill: white;
        }

        /* Export Button Styles */
        #exportDropdown {
            background-color: #ffffff;
            color: #6c757d;
            border: 1px solid #6c757d !important;
            transition: all 0.3s ease;
        }

        #exportDropdown:hover {
            background-color: #6c757d;
            color: white;
        }

        #exportDropdown:hover svg {
            fill: white;
        }

        /* Dropdown Menu Styles */
        .dropdown-menu {
            border: 1px solid #dee2e6;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }


        .form-control {
            padding: 4px !important;
        }

        .form-control :focus {
            border-color: black !important;
            box-shadow: inset !important;
        }

        /* Specific icon colors */
        .fa-file-excel {
            color: #217346;
        }

        .fa-file-csv {
            color: #6c757d;
        }

        .fa-file-pdf {
            color: #d23320;
        }


        .search-box .form-control {
            border-radius: 10px;
        }

        .search-box .btn {
            border-radius: 0 0.25rem 0.25rem 0;
        }

        .total-enquiry-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
        }

        .dropdown-menu {
            min-width: 10rem;
        }

        .export-option {
            font-size: 0.875rem;
            padding: 0.25rem 1rem;
        }


        .input-group-text {
            background-color: #f8f9fa;
        }

        #enquiryTable thead th {
            white-space: nowrap;
            position: sticky;
            top: 0;
            background-color: #f8f9fa;
            z-index: 10;
        }

        .table-responsive {
            max-height: 600px;
            overflow-y: auto;
        }

        .actionMenu {
            position: absolute;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            min-width: 120px;
        }

        .actionMenu ul {
            list-style: none;
            margin: 0;
            padding: 8px 0;
        }

        .actionMenu li a {
            display: block;
            padding: 8px 16px;
            text-decoration: none;
            color: #333;
            transition: background-color 0.2s;
        }

        .actionMenu li a:hover {
            background-color: #f8f9fa;
        }

        .date-filter-section {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .no-results {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-style: italic;
        }
    </style>



    <!-- Filter Columns -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const table = document.getElementById('enquiryTable');
            const columnCheckboxes = document.getElementById('columnCheckboxes');
            const modal = document.getElementById('columnFilterModal');

            // Store default column visibility
            const defaultColumns = {};
            let columnIndexMap = {}; // Maps column names to their indices

            // Initialize column filter functionality
            function initializeColumnFilter() {
                const headers = table.querySelectorAll('thead th');
                columnCheckboxes.innerHTML = '';
                columnIndexMap = {};

                headers.forEach((header, index) => {
                    const columnName = header.getAttribute('data-column');
                    const columnText = header.textContent.trim();
                    columnIndexMap[columnName] = index;

                    // Store default visibility (all columns visible by default)
                    defaultColumns[columnName] = true;

                    // Create checkbox for each column
                    const checkboxDiv = document.createElement('div');
                    checkboxDiv.className = 'col-md-6 col-lg-4 mb-2';
                    checkboxDiv.innerHTML = `
                    <div class="form-check">
                        <input class="form-check-input column-checkbox" 
                               type="checkbox" 
                               value="${columnName}" 
                               id="col_${columnName}" 
                               checked>
                        <label class="form-check-label" for="col_${columnName}">
                            ${columnText}
                        </label>
                    </div>
                `;
                    columnCheckboxes.appendChild(checkboxDiv);
                });

                // Use event delegation for checkbox changes
                columnCheckboxes.addEventListener('change', function(e) {
                    if (e.target.classList.contains('column-checkbox')) {
                        toggleColumn(e.target.value, e.target.checked);
                    }
                });
            }

            // Toggle column visibility for both header and data cells
            function toggleColumn(columnName, isVisible) {
                // Toggle header cells
                const headerCells = table.querySelectorAll(`thead th[data-column="${columnName}"]`);
                headerCells.forEach(cell => {
                    cell.style.display = isVisible ? '' : 'none';
                });

                // Toggle data cells in all rows
                const dataCells = table.querySelectorAll(`tbody td[data-column="${columnName}"]`);
                dataCells.forEach(cell => {
                    cell.style.display = isVisible ? '' : 'none';
                });
            }

            // Select all columns
            document.getElementById('selectAllColumns').addEventListener('click', function() {
                const checkboxes = columnCheckboxes.querySelectorAll('.column-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = true;
                    toggleColumn(checkbox.value, true);
                });
            });

            // Deselect all columns
            document.getElementById('deselectAllColumns').addEventListener('click', function() {
                const checkboxes = columnCheckboxes.querySelectorAll('.column-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = false;
                    toggleColumn(checkbox.value, false);
                });
            });

            // Reset to default columns
            document.getElementById('resetColumns').addEventListener('click', function() {
                const checkboxes = columnCheckboxes.querySelectorAll('.column-checkbox');
                checkboxes.forEach(checkbox => {
                    const isDefault = defaultColumns[checkbox.value];
                    checkbox.checked = isDefault;
                    toggleColumn(checkbox.value, isDefault);
                });
            });

            // Initialize the column filter
            initializeColumnFilter();
        });
    </script>

    <!-- Search or Date search -->
    <script>
        $(document).ready(function() {
            function filterTable() {
                let searchTerm = $('#searchInput').val().toLowerCase();
                let startDate = $('#startDate').val();
                let endDate = $('#endDate').val();
                let visibleRows = 0;

                $('#enquiryTable tbody tr').each(function() {
                    let row = $(this);
                    let showRow = true;

                    // Text search
                    if (searchTerm) {
                        let rowText = row.text().toLowerCase();
                        if (!rowText.includes(searchTerm)) {
                            showRow = false;
                        }
                    }

                    // Date filter
                    if (showRow && (startDate || endDate)) {
                        let rowDate = row.find('td:eq(2)').text(); // Date column
                        if (startDate && rowDate < startDate) showRow = false;
                        if (endDate && rowDate > endDate) showRow = false;
                    }

                    if (showRow) {
                        row.show();
                        visibleRows++;
                    } else {
                        row.hide();
                    }
                });

                $('#totalCount').text(visibleRows);
                $('#noResults').toggle(visibleRows === 0);
            }

            // Event listeners
            $('#searchInput, #startDate, #endDate').on('input change', filterTable);

            $('#resetBtn').click(function() {
                $('#searchInput, #startDate, #endDate').val('');
                $('#enquiryTable tbody tr').show();
                $('#totalCount').text($('#enquiryTable tbody tr').length);
                $('#noResults').hide();
            });
        });
    </script>


    <script>
        document.getElementById('crewAccountBookingReportBody').addEventListener('submit', async function(e) {
            if (e.target.classList.contains('crewAccountBookingReportForm')) {
                e.preventDefault();
                const form = e.target;

                // Get ID from data attribute (recommended)
                const id = form.dataset.bookingId;
                console.log('Form ID from data attribute:', id);

                // Alternative: Get ID from hidden input
                const hiddenIdInput = form.querySelector('input[name="id"]');
                console.log('Form ID from hidden input:', hiddenIdInput?.value);

                // Use whichever ID is available
                const finalId = id || hiddenIdInput?.value;
                if (!finalId) {
                    console.error('No ID found for form submission');
                    return;
                }

                const formData = new FormData(form);
                formData.append('_method', 'PUT');

                const swal = await Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to update this data?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, update it!'
                });

                if (!swal.isConfirmed) return;

                try {
                    const response = await fetch(`${API_BASE_URL}/add-crew-booking/${finalId}`, {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + (await fetchJwtToken()),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                        },
                        body: formData
                    });

                    const result = await response.json();

                    if (response.ok) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: result.message || 'Data updated successfully',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            // Optional: Update the specific row without reloading
                            // Or simply reload the page:
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Update failed.'
                        });
                    }
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Request Failed',
                        text: error.message || 'Something went wrong.'
                    });
                }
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
                    "eventname-id": "checkbox",
                    "cerName-id": "checkbox",
                    "cerStartDate-id": "search",
                    "cerStarttime-id": "search",
                    "event-for-id": "search",
                    "skill-id": "checkbox",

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
                const table = document.getElementById("crewAccBookingTable");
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
                const table = document.getElementById("crewAccBookingTable");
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
                const table = document.getElementById('crewAccBookingTable');
                const visibleRows = this.getVisibleTableData(table);

                // Create a worksheet
                const ws = XLSX.utils.aoa_to_sheet(visibleRows);

                // Create a workbook
                const wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, "crewAccBooking Data");

                // Export the file as XLSX
                XLSX.writeFile(wb, 'Crew_Account_Booking_Report.xlsx');
            }

            exportToCSV() {
                const table = document.getElementById('crewAccBookingTable');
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
                link.setAttribute('download', 'Crew_Account_Booking_Report.csv');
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
                const table = document.getElementById('crewAccBookingTable');
                const visibleRows = this.getVisibleTableData(table);

                // Extract headers and data
                const headers = visibleRows[0];
                const data = visibleRows.slice(1);

                // Add title
                doc.setFontSize(16);
                doc.text('crewAccBookingl Report', 14, 15);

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
                doc.save('Crew_Account_Booking_Report.pdf');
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
                const table = document.getElementById("crewAccBookingTable");
                const headers = table.querySelectorAll("thead th");
                const rows = table.querySelectorAll("tbody tr");

                headers.forEach((header, index) => {
                    // if (index === 0) return; // Skip Action column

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
                document.querySelectorAll("#crewAccBookingTable tbody tr").forEach((row) => {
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
                const table = document.getElementById("crewAccBookingTable");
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
    const services = JSON.parse(document.getElementById('services-data').textContent);
    const ceremonies = JSON.parse(document.getElementById('ceremony-data').textContent);

    let ceremonyCounter = 1;

    function getCeremonyOptions(selectedId = null) {
        let options = `<option value="" disabled ${selectedId === null ? 'selected' : ''}>Select Ceremony</option>`;
        if (Array.isArray(ceremonies)) {
            options += ceremonies.map(c => {
                const selected = selectedId == c.id ? 'selected' : '';
                return `<option value="${c.id}" ${selected}>${c.name}</option>`;
            }).join('');
        } else {
            options += `<option disabled>No ceremonies available</option>`;
        }
        return options;
    }

    function getServiceOptions(selectedId = null) {
        let options = `<option value="" disabled ${selectedId === null ? 'selected' : ''}>Select Service</option>`;
        options += services.map(s => {
            const selected = selectedId == s.id ? 'selected' : '';
            return `<option value="${s.id}" data-prices="${s.charges ?? ''}" ${selected}>${s.name}</option>`;
        }).join('');
        return options;
    }

    // Add remove event listener to rows
    function addRemoveEvent(row) {
        const removeBtn = row.querySelector('.remove-btn');
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                const rowToRemove = this.closest('tr');
                if (rowToRemove.classList.contains('ceremony-row')) {
                    const ceremonyId = rowToRemove.dataset.ceremonyId;
                    // Remove all service rows for this ceremony
                    document.querySelectorAll(`tr[data-ceremony-id="${ceremonyId}"]`).forEach(r => r.remove());
                } else {
                    rowToRemove.remove();
                }
            });
        }
    }

    document.getElementById('servicesTableBody').addEventListener('click', function(e) {
        const target = e.target;
        
        if (target.classList.contains('add-service-btn')) {
            const ceremonyRow = target.closest('tr');
            const ceremonySelect = ceremonyRow.querySelector('select[name="ceremony_id[]"]');
            const selectedCeremonyId = ceremonySelect?.value || '';

            const newRow = document.createElement('tr');
            newRow.classList.add('service-row');
            newRow.setAttribute('data-ceremony-id', ceremonyRow.dataset.ceremonyId);

            newRow.innerHTML = `
                <td>
                    <input type="hidden" name="ceremony_id[]" value="${selectedCeremonyId}">
                    <em>Same ceremony</em>
                </td>
                <td>
                    <select class="form-control input-design" name="service_id[]">
                        ${getServiceOptions()}
                    </select>
                </td>
                <td>
                    <input type="text" name="payment[]" class="form-control input-design validate-numeric" placeholder="Enter Charges">
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
                </td>
            `;

            ceremonyRow.parentNode.insertBefore(newRow, ceremonyRow.nextSibling);
            addRemoveEvent(newRow);
        }

        if (target.classList.contains('remove-btn')) {
            const row = target.closest('tr');
            if (row.classList.contains('ceremony-row')) {
                const ceremonyId = row.dataset.ceremonyId;
                // Remove all service rows for this ceremony
                document.querySelectorAll(`tr[data-ceremony-id="${ceremonyId}"]`).forEach(r => r.remove());
            } else {
                row.remove();
            }
        }
    });

    function addServiceRow() {
        const ceremonyId = `ceremony-${ceremonyCounter++}`;
        const newRow = document.createElement('tr');
        newRow.classList.add('ceremony-row');
        newRow.setAttribute('data-ceremony-id', ceremonyId);

        newRow.innerHTML = `
            <td>
                <select class="form-control input-design" name="ceremony_id[]" id="${ceremonyId}">
                    ${getCeremonyOptions()}
                </select>
            </td>
            <td>
                <select class="form-control input-design" name="service_id[]">
                    ${getServiceOptions()}
                </select>
            </td>
            <td>
                <input type="text" class="form-control input-design validate-numeric" name="payment[]" placeholder="Enter Charges">
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-success add-service-btn">+</button>
                <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
            </td>
        `;

        document.getElementById('servicesTableBody').appendChild(newRow);
        addRemoveEvent(newRow);
    }

    document.getElementById('addMoreBtn1').addEventListener('click', function(event) {
        event.preventDefault();
        addServiceRow();
    });

    // Initialize remove events for existing rows
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('#servicesTableBody tr').forEach(row => {
            addRemoveEvent(row);
        });
    });
</script>

    <!-- Footer Start -->
    @endsection
    <!-- Footer End -->