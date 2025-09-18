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

          <li class="breadcrumb-item" aria-current="page">Master Entry</li>
          <li class="breadcrumb-item" aria-current="page">Customer Account Reports</li>
        </ul>
      </div>
    </div>

    @include('api.layout.alerts')


    <div class="row align-items-center">
      <div class="col-md-4">
        <h5 class="card-title m-0 text-primary">Customer Account Reports</h5>
      </div>
      <div class="col-md-4  d-flex justify-content-center">
        <div class="total-enquiry-badge bg-light p-2 rounded">
          <span class="fw-medium">Total Customer:</span>
          <span class="badge bg-primary ms-2" id="totalCount">{{ count($customers ?? []) }}</span>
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
          <table class="table table-hover customPersistTable fixed-header-table" id="customerTable">
            <thead class="thead-red">
              <tr id="headerRow">
                <th>Action</th>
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
                      <i class="fas fa-filter filter-icon" data-column="customer-name-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-name-id">
                      <div class="filter-header">Filter Customer Name</div>
                      <div class="filter-options" id="options-customer-name-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-name-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-name-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Phone No.</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-phone-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-phone-id">
                      <div class="filter-header">Filter Phone No</div>
                      <div class="filter-options" id="options-customer-phone-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-phone-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-phone-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Total Events</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-total-event-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-total-event-id">
                      <div class="filter-header">Filter Total Events</div>
                      <div class="filter-options" id="options-customer-total-event-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-total-event-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-total-event-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Total Bill Amount</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-bill-amount-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-bill-amount-id">
                      <div class="filter-header">Filter Total Bill Amount</div>
                      <div class="filter-options" id="options-customer-bill-amount-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-bill-amount-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-bill-amount-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Total Advance</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-totaladv-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-totaladv-id">
                      <div class="filter-header">Filter Total Advance</div>
                      <div class="filter-options" id="options-customer-totaladv-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-totaladv-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-totaladv-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Total Discount</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-totaldis-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-totaldis-id">
                      <div class="filter-header">Filter Total Discount</div>
                      <div class="filter-options" id="options-customer-totaldis-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-totaldis-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-totaldis-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Total Balance</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-totalbal-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-totalbal-id">
                      <div class="filter-header">Filter Total Balance</div>
                      <div class="filter-options" id="options-customer-totalbal-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-totalbal-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-totalbal-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Address</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-address-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-address-id">
                      <div class="filter-header">Filter Address</div>
                      <div class="filter-options" id="options-customer-address-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-address-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-address-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>City</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-city-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-city-id">
                      <div class="filter-header">Filter City</div>
                      <div class="filter-options" id="options-customer-city-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-city-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-city-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>State</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-state-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-state-id">
                      <div class="filter-header">Filter State</div>
                      <div class="filter-options" id="options-customer-state-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-state-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-state-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>PIN Code</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-pincode-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-pincode-id">
                      <div class="filter-header">Filter PIN Code</div>
                      <div class="filter-options" id="options-customer-pincode-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-pincode-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-pincode-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Email</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-email-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-email-id">
                      <div class="filter-header">Filter Email</div>
                      <div class="filter-options" id="options-customer-email-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-email-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-email-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>D.O.B</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-dob-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-dob-id">
                      <div class="filter-header">Filter D.O.B</div>
                      <div class="filter-options" id="options-customer-dob-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-dob-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-dob-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Facebook</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-fb-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-fb-id">
                      <div class="filter-header">Filter Facebook</div>
                      <div class="filter-options" id="options-customer-fb-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-fb-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-fb-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Instagram</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-insta-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-insta-id">
                      <div class="filter-header">Filter Instagram</div>
                      <div class="filter-options" id="options-customer-insta-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-insta-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-insta-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Alt. Contact Person</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-alt-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-alt-id">
                      <div class="filter-header">Filter Alt. Contact Person</div>
                      <div class="filter-options" id="options-customer-alt-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-alt-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-alt-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Alt. Phone No.</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-alt-phone-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-alt-phone-id">
                      <div class="filter-header">Filter Alt. Phone No.</div>
                      <div class="filter-options" id="options-customer-alt-phone-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-alt-phone-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-alt-phone-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>

                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Anniversary Date</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-anniv-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-anniv-id">
                      <div class="filter-header">Filter Anniversary Date</div>
                      <div class="filter-options" id="options-customer-anniv-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-anniv-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-anniv-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>GST No.</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-gst-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-gst-id">
                      <div class="filter-header">Filter GST No.</div>
                      <div class="filter-options" id="options-customer-gst-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-gst-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-gst-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>
                <th scope="col" draggable="true">
                  <div class="filter-container">
                    <div class="filter-header">
                      <span>Comments</span>
                      <i class="fas fa-filter filter-icon" data-column="customer-comments-id"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-customer-comments-id">
                      <div class="filter-header">Filter Comments</div>
                      <div class="filter-options" id="options-customer-comments-id"></div>
                      <div class="filter-actions">
                        <button class="btn btn-primary btn-sm apply-filter" data-column="customer-comments-id">Apply</button>
                        <button class="btn btn-secondary btn-sm clear-filter" data-column="customer-comments-id">Clear</button>
                      </div>
                    </div>
                  </div>
                </th>


              </tr>
            </thead>
            <tbody style="font-size:15px;">

              @foreach($customers as $customer)
              <tr>
                <td>

            

                  <a href="#"
                    class="view-option"
                    data-id="{{ $customer['customer_id'] }}"
                    data-url="{{ route('api.customer.eventList', ['id' => $customer['id']]) }}">
                    <i class="fa fa-eye text-primary"></i>
                  </a>



                  <!-- <i class="fa-solid fa-ellipsis-vertical actionButton"></i>
                    <div class="actionMenu" style="display: none;">
                      <ul class="m-0 p-2">
                        <li><a href="#" class="view-option" data-id="{{ $customer['id'] }}"><i class="fa fa-eye text-primary"></i></a></li>
                        <li>
                          <a href="#" class="edit-option" data-id="{{ $customer['customer_id'] }}" data-url="{{ route('api.customer.edit', ['id' => $customer['id']]) }}"><i class="fa fa-edit text-warning"></i></a>
                        </li>
                        <li><a href="#" class="delete-option" data-id="{{ $customer['id'] }}"><i class="fa fa-trash text-danger"></i></a></li>
                      </ul>
                    </div> -->
                </td>
                <td>{{ $customer['customer_id'] ?? '—' }}</td>
                <td>{{ $customer['customer_name'] ?? '—' }}</td>
                <td>{{ $customer['mobile_no'] ?? '—' }}</td>
                <td>{{ count($customer['get_event_table_data_by_customer_id']) ?? 0 }}</td>
                <td>{{ collect($customer['get_event_table_data_by_customer_id'])->sum('bill_amount') ?? 0 }}</td>
                <td>{{ collect($customer['get_event_table_data_by_customer_id'])->sum('advanced_taken') ?? 0 }}</td>
                <td>{{ collect($customer['get_event_table_data_by_customer_id'])->sum('discount') ?? 0 }}</td>
                <td>{{ collect($customer['get_event_table_data_by_customer_id'])->sum('balance_amount') ?? 0 }}</td>

                <td>{{ $customer['address'] ?? '—' }}</td>
                <td>{{ $customer['city'] ?? '—' }}</td>
                <td>{{ $customer['state'] ?? '—' }}</td>
                <td>{{ $customer['pincode'] ?? '—' }}</td>
                <td>{{ $customer['customer_email'] ?? '—' }}</td>
                <td>{{ $customer['date_of_birth'] ?? '—' }}</td>
                <td>{{ $customer['facebook_id'] ?? '—' }}</td>
                <td>{{ $customer['instagram'] ?? '—' }}</td>
                <td>{{ $customer['contact_person'] ?? '—' }}</td>
                <td>{{ $customer['alternate_mobile_no'] ?? '—' }}</td>
                <td>{{ $customer['anniversary_date'] ?? '—' }}</td>
                <td>{{ $customer['gst_no'] ?? '—' }}</td>
                <td>{{ $customer['comments'] ?? '—' }}</td>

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
    const customerId = $(this).data('id');
    const url = $(this).data('url');

    const confirm = await Swal.fire({
      title: 'Show Confirmation',
      text: `Do you want to see all event details for Customer ID: ${customerId}?`,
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
        "customer-id": "search",
        "customer-name-id": "search",
        "customer-phone-id": "search",
        "customer-address-id": "search",
        "customer-city-id": "search",
        "customer-pincode-id": "search",
        "customer-email-id": "search",
        "customer-dob-id": "search",
        "customer-fb-id": "search",
        "customer-insta-id": "search",
        "customer-alt-id": "search",
        "customer-alt-phone-id": "search",
        "customer-total-event-id": "search",
        "customer-bill-amount-id": "search",
        "customer-totaladv-id": "search",
        "customer-totaldis-id": "search",
        "customer-totalbal-id": "search",
        "customer-anniv-id": "search",
        "customer-gst-id": "search",
        "customer-comments-id": "search",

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
      const table = document.getElementById("customerTable");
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
      const table = document.getElementById("customerTable");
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
      const table = document.getElementById('customerTable');
      const visibleRows = this.getVisibleTableData(table);

      // Create a worksheet
      const ws = XLSX.utils.aoa_to_sheet(visibleRows);

      // Create a workbook
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, "Customers Data");

      // Export the file as XLSX
      XLSX.writeFile(wb, 'Customer_Report.xlsx');
    }

    exportToCSV() {
      const table = document.getElementById('customerTable');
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
      link.setAttribute('download', 'Customer_Report.csv');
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
      const table = document.getElementById('customerTable');
      const visibleRows = this.getVisibleTableData(table);

      // Extract headers and data
      const headers = visibleRows[0];
      const data = visibleRows.slice(1);

      // Add title
      doc.setFontSize(16);
      doc.text('Customers Report', 14, 15);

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
      doc.save('Customer_Report.pdf');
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
      const table = document.getElementById("customerTable");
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
      document.querySelectorAll("#customerTable tbody tr").forEach((row) => {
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
      const table = document.getElementById("customerTable");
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