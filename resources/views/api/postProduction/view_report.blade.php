<!-- [ Header ] end -->
@extends('api.layout.app')
@section('content')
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
                    
                    <li class="breadcrumb-item" aria-current="page">Post Production</li>
                    <li class="breadcrumb-item" aria-current="page"> Reports</li>

                </ul>
            </div>
        </div>
        @include('api.layout.alerts')

        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Post Production Details</h5>
            </div>
            <div class="col-md-4  d-flex justify-content-center">
                <div class="total-enquiry-badge bg-light p-2 rounded">
                    <span class="fw-medium">Total :</span>
                    <span class="badge bg-primary ms-2" id="totalCount">{{ count($viewPostProductions ?? []) }}</span>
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
                    <table class="table table-hover customPersistTable fixed-header-table" id="postproductionTable">
                        <thead class="thead-red">
                            <tr id="headerRow">
                                <th scope="col">Action</th>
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
                                            <span>Ceremony Name</span>
                                            <i class="fas fa-filter filter-icon" data-column="ceremonyName-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-ceremonyName-id">
                                            <div class="filter-header">Filter Ceremony Name</div>
                                            <div class="filter-options" id="options-ceremonyName-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="ceremonyName-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="ceremonyName-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Service Name</span>
                                            <i class="fas fa-filter filter-icon" data-column="servicename-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-servicename-id">
                                            <div class="filter-header">Filter Service Name</div>
                                            <div class="filter-options" id="options-servicename-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="servicename-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="servicename-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Crew Name</span>
                                            <i class="fas fa-filter filter-icon" data-column="crewname-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-crewname-id">
                                            <div class="filter-header">Filter Crew Name</div>
                                            <div class="filter-options" id="options-crewname-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="crewname-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="crewname-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Editor Name</span>
                                            <i class="fas fa-filter filter-icon" data-column="editorname-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-editorname-id">
                                            <div class="filter-header">Filter Editor Name</div>
                                            <div class="filter-options" id="options-editorname-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="editorname-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="editorname-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>File Name</span>
                                            <i class="fas fa-filter filter-icon" data-column="filename-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-filename-id">
                                            <div class="filter-header">Filter File Name</div>
                                            <div class="filter-options" id="options-filename-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="filename-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="filename-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>File Location</span>
                                            <i class="fas fa-filter filter-icon" data-column="filelname-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-filelname-id">
                                            <div class="filter-header">Filter File Location</div>
                                            <div class="filter-options" id="options-filelname-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="filelname-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="filelname-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Upload Date</span>
                                            <i class="fas fa-filter filter-icon" data-column="uploadname-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-uploadname-id">
                                            <div class="filter-header">Filter Upload Date</div>
                                            <div class="filter-options" id="options-uploadname-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="uploadname-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="uploadname-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Due Date</span>
                                            <i class="fas fa-filter filter-icon" data-column="duename-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-duename-id">
                                            <div class="filter-header">Filter Due Date</div>
                                            <div class="filter-options" id="options-duename-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="duename-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="duename-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Duration</span>
                                            <i class="fas fa-filter filter-icon" data-column="durationname-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-durationname-id">
                                            <div class="filter-header">Filter Duration</div>
                                            <div class="filter-options" id="options-durationname-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="durationname-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="durationname-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                                <th scope="col" draggable="true">
                                    <div class="filter-container">
                                        <div class="filter-header">
                                            <span>Delivered Date</span>
                                            <i class="fas fa-filter filter-icon" data-column="deliveredname-id"></i>
                                        </div>
                                        <div class="filter-dropdown" id="filter-deliveredname-id">
                                            <div class="filter-header">Filter Delivered Date</div>
                                            <div class="filter-options" id="options-deliveredname-id"></div>
                                            <div class="filter-actions">
                                                <button class="btn btn-primary btn-sm apply-filter" data-column="deliveredname-id">Apply</button>
                                                <button class="btn btn-secondary btn-sm clear-filter" data-column="deliveredname-id">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                                <th scope="col" draggable="true">
                                    Remarks
                                </th>

                            </tr>

                        </thead>
                        <tbody style="font-size: 15px;">
                            @foreach($viewPostProductions as $viewPostProduction)
                            @php
                            $isDelivered = !empty($viewPostProduction['deliverd_date']);
                            @endphp
                            <tr>
                                <td class="position-relative" style="text-align: justify;">
                                    <i class="fa-solid fa-ellipsis-vertical"
                                        style="cursor: pointer;"
                                        onclick="toggleActionMenu(this)">
                                    </i>
                                    <div class="actionMenu position-absolute bg-white border rounded shadow"
                                        style="display: none; z-index: 1000;">
                                        <ul class="m-0 p-2 list-unstyled">
                                            <!-- <li>
                                                <a href="#"
                                                    class="{{ $isDelivered ? 'disabled-link' : '' }}"
                                                    {!! $isDelivered ? 'onclick="return false;"' : 'onclick="editPostProduction(' .$viewPostProduction['id'].')"' !!}>
                                                    <i class="fa fa-edit me-1 {{ $isDelivered ? 'text-muted' : 'text-warning' }}"></i>
                                                    Edit
                                                </a>
                                            </li> -->
                                            <li>
                                                <a href="#"
                                                    class="deliver-option {{ $isDelivered ? 'disabled-link' : '' }}"
                                                    {!! $isDelivered ? 'onclick="return false;"' : 'onclick="markAsDelivered(' .$viewPostProduction['id'].')"' !!}>
                                                    <i class="fa fa-check-circle me-1 {{ $isDelivered ? 'text-muted' : 'text-success' }}"></i>
                                                    Mark for Delivered
                                                </a>
                                            </li>

                                            @php
                                            $editParams = [
                                            'event_id' => $viewPostProduction['event_id'],
                                            'ceremony_id' => $viewPostProduction['ceremony_id'],
                                            'customer_id' => $viewPostProduction['customer_id'],
                                            'crew_id' => $viewPostProduction['crew_id'],
                                            ];
                                            @endphp
                                            <!--<li>-->
                                            <!--    <a href="#"-->
                                            <!--        class="uploadimage-option"-->
                                            <!--        data-id="{{ $viewPostProduction['service_id'] ?? '' }}"-->
                                            <!--        data-url="{{ route('api.image.edit', ['id' => $viewPostProduction['service_id']]) . '?' . http_build_query($editParams) }}"-->
                                            <!--        title="Upload Image">-->
                                            <!--        <i class="fa fa-upload text-primary"></i> Upload Image-->

                                            <!--    </a>-->
                                            <!--</li>-->

                                        </ul>
                                    </div>
                                </td>

                                <td>{{ $viewPostProduction['event']['customer']['customer_id'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['event']['customer']['customer_name'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['event']['event_id'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['event']['eventName']['name']?? '—' }}</td>
                                <td>{{ $viewPostProduction['ceremony']['name'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['services']['booking_for_name'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['crews']['crew_name'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['editor']['crew_name'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['file_name'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['file_location'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['upload_date'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['due_date'] ?? '—' }}</td>

                                {{-- Duration cell (empty but with data attributes) --}}
                                <td class="duration-cell"
                                    data-due="{{ $viewPostProduction['due_date'] ?? '' }}"
                                    data-delivered="{{ $viewPostProduction['deliverd_date'] ?? '' }}">
                                </td>

                                <td>{{ $viewPostProduction['deliverd_date'] ?? '—' }}</td>
                                <td>{{ $viewPostProduction['remarks'] ?? '—' }}</td>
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
    function toggleActionMenu(icon) {
        event.stopPropagation(); // prevent bubbling to document

        // Close other menus
        document.querySelectorAll('.actionMenu').forEach(m => {
            if (m !== icon.nextElementSibling) {
                m.style.display = 'none';
            }
        });

        // Toggle this menu
        const menu = icon.nextElementSibling;
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }



    async function markAsDelivered(id) {
        console.log("Deliver clicked for ID:", id);

        const confirm = await Swal.fire({
            title: 'Are you sure?',
            text: "Mark this as delivered?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Mark Delivered',
            cancelButtonText: 'Cancel'
        });

        if (!confirm.isConfirmed) return;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('JWT token not found');

            const response = await fetch(`${API_BASE_URL}/post-production-delivered/${id}`, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: JSON.stringify({
                    deliverd_status: 1,
                    deliverd_date: new Date().toISOString().split('T')[0] // otional: set today's date

                })
            });

            const result = await response.json();
            if (response.ok) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Marked as Delivered',
                    text: result.message || `ID ${id} updated successfully.`,
                    timer: 1500
                });
                await loadPostProductionData(); // refresh table
            } else {
                throw new Error(result.message || 'Update Delivered  failed.')
            }

        } catch (error) {
            console.error("❌ Delivery update error:", error);
        }
        await Swal.fire({
            icon: 'error',
            title: 'Failed to Update',
            text: error.message || 'Something went wrong.',
            timer: 2000
        })
    }


    $(document).on('click', '.uploadimage-option', async function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const url = $(this).data('url');
        const confirm = await Swal.fire({
            title: 'Edit Confirmation',
            text: `Do you want to edit this record (Service: ${id})?`,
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
    function calculateDuration(dueDate, deliveredDate = null) {
        const today = new Date();

        if (deliveredDate) {
            const delivered = new Date(deliveredDate);
            const diffTime = Math.abs(delivered - today);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return `<span class="text-success">${diffDays} day(s)</span>`;
        }

        if (dueDate) {
            const due = new Date(dueDate);
            const diffTime = due - today;
            const diffDays = Math.ceil(Math.abs(diffTime) / (1000 * 60 * 60 * 24));

            if (due < today) {
                return `<span class="text-danger">${diffDays} day(s)</span>`;
            } else {
                return `<span class="text-info">${diffDays} day(s)</span>`;
            }
        }

        return '<span class="text-muted">—</span>';
    }

    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".duration-cell").forEach(cell => {
            const dueDate = cell.getAttribute("data-due");
            const deliveredDate = cell.getAttribute("data-delivered");

            cell.innerHTML = calculateDuration(dueDate, deliveredDate);
        });
    });
</script>

<script>
    class IntegratedTableManager {
        constructor() {
            this.activeFilters = {};
            this.columnData = {};
            this.sortableInstance = null;
            this.filterTypes = {
                "custname-id": "search",
                "cust-id": "search",
                "event-id": "search",
                "eventname-id": "checkbox",
                "ceremonyName-id": "checkbox",
                "servicename-id": "checkbox",
                "crewname-id": "checkbox",
                "editorname-id": "checkbox",
                "filename-id": "search",
                "filelname-id": "search",
                "uploadname-id": "search",
                "deliveredname-id": "search",
                "durationname-id": "search",
                "duename-id": "search",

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
            const table = document.getElementById("postproductionTable");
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
            const table = document.getElementById("postproductionTable");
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
            const table = document.getElementById('postproductionTable');
            const visibleRows = this.getVisibleTableData(table);

            // Create a worksheet
            const ws = XLSX.utils.aoa_to_sheet(visibleRows);

            // Create a workbook
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "postproduction Data");

            // Export the file as XLSX
            XLSX.writeFile(wb, 'Post-Production-View.xlsx');
        }

        exportToCSV() {
            const table = document.getElementById('postproductionTable');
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
            link.setAttribute('download', 'Post-Production-View.csv');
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
            const table = document.getElementById('postproductionTable');
            const visibleRows = this.getVisibleTableData(table);

            // Extract headers and data
            const headers = visibleRows[0];
            const data = visibleRows.slice(1);

            // Add title
            doc.setFontSize(16);
            doc.text('Post Production View', 14, 15);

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
            doc.save('Post-Production-View.pdf');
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
            const table = document.getElementById("postproductionTable");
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
            document.querySelectorAll("#postproductionTable tbody tr").forEach((row) => {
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
            const table = document.getElementById("postproductionTable");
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