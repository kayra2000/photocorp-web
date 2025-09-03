<!-- header Start -->
@extends('api.layout.app')
@section('content')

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

<!-- header End -->


<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active" aria-current="page">Crew</li>
                    <li class="breadcrumb-item active" aria-current="page">Crew Booking Report</li>
                </ul>
            </div>
        </div>
        @include('api.layout.alerts')

        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Crew Booking Report</h5>
            </div>

            <div class="col-md-4  d-flex justify-content-center">
                <div class="total-enquiry-badge bg-light p-2 rounded">
                    <span class="fw-medium">Total Booking:</span>
                    <span class="badge bg-primary ms-2" id="totalCount">{{ count($crewAccountPaymentReport ?? []) }}</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <!-- Search Box -->



                    <!-- to <input type="date" class="form-control" id="startDate"> from <input type="date" class="form-control" id="endDate"> <button class="btn btn-primary" id="resetBtn"><i class="fa fa-refresh" aria-hidden="true"></i></button> -->

                    <!-- Filter Button -->
                    <button class="btn btn-sm btn-outline-primary d-flex align-items-center"
                        type="button"
                        id="filterButton"
                        data-bs-toggle="modal"
                        data-bs-target="#columnFilterModal"
                        title="Filter Columns">
                        <i class="fas fa-sliders-h me-1"></i>
                        <span class="d-none d-md-inline">Filter</span>
                    </button>

                    <!-- Export Dropdown -->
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
                        <div class="row  px-4 pt-3">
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
                                    <span>{{ $crewAccount['crew_phone'] ?? '—' }}</span>
                                </div>
                                <div class="col-sm-4 col-md-6 col-lg-3 ">
                                    <strong>Crew Type:</strong>
                                    <span>{{ $crewAccount['crew_type'] ?? '—' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive p-3">
                            <table class="table table-bordered table-hover responsive" id="enquiryTable">
                                <thead class="thead-red">
                                    <tr>
                                        <th data-column="date">Payment Date</th>
                                        <th data-column="charges">Charges</th>
                                        <th data-column="advance">Advance</th>
                                        <th data-column="balance">Balance</th>
                                        <th data-column="event_id">Event ID</th>
                                        <th data-column="remarks">Remarks</th>

                                    </tr>
                                </thead>
                                <tbody id="enquiryTableBody" style="font-size: 15px;">
                                    @forelse ($crewAccountPaymentReport as $report)
                                    <tr>
                                        <td data-column="date">{{ $report['payment_date'] ?? '—' }}</td>
                                        <td data-column="ceremony_start_time">{{ $report['charges'] ?? '—' }}</td>
                                        <td data-column="advance">{{ $report['advance'] ?? '—' }}</td>
                                        <td data-column="balance">{{ $report['balance'] ?? '—' }}</td>
                                        <td data-column="event_id">{{ $report['event_id'] ?? '—' }}</td>
                                        <td data-column="remarks">{{ $report['remarks'] ?? '—' }}</td>
                                    </tr>
                                    @empty
                                    <td colspan="6" style="background-color: #f5f5f5; color: #666; text-align: center; padding: 12px;">
                                        No data found
                                    </td>
                                    @endforelse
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


@endsection