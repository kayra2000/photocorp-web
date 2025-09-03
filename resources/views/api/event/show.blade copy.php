<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->


<!-- [ Main Content ] start -->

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
                    <span class="badge bg-primary ms-2" id="totalCount">{{ count($events) }}</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <!-- Search Box -->
                    <!-- to <input type="date" class="form-control" id="startDate"> from <input type="date" class="form-control" id="endDate"> <button class="btn btn-primary" id="resetBtn"><i class="fa fa-refresh" aria-hidden="true"></i></button> -->

                    <!-- Filter Button -->
                    <!-- <button class="btn btn-sm btn-outline-primary d-flex align-items-center"
                        type="button"
                        id="filterButton"
                        data-bs-toggle="modal"
                        data-bs-target="#columnFilterModal"
                        title="Filter Columns">
                        <i class="fas fa-sliders-h me-1"></i>
                        <span class="d-none d-md-inline">Filter</span>
                    </button> -->

                    <div class="dropdown" id="columnDropdownWrapper">
                        <button id="toggleBtn" class="btn btn-sm btn-outline-primary d-flex align-items-center">Columns ⬇</button>
                        <div id="columnDropdown" class="dropdown-content">
                            <!-- Checkboxes will be injected here -->
                        </div>
                    </div>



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
    <div class="card first-card">
        <div class="card second-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table-bordered table-hover responsive fixed-header-table" id="myTable">
                        <thead class="thead-red">
                            <tr id="headerRow">
                                <th scope="col">Action</th>
                                <th scope="col">Event Id</th>
                                <th scope="col">Event Name</th>
                                <th scope="col">Event For</th>
                                <th scope="col">Customer Id</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">Customer Email</th>
                                <th scope="col">Customer Phone</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Advance</th>
                                <th scope="col">Discount</th>
                                <th scope="col">Balance</th>

                                <th scope="col">Status</th>
                                <th scope="col">Remarks</th>
                            </tr>
                        </thead>
                        <tbody id="eventTableBody" style="font-size:15px;">
                            @foreach($events as $row)
                            <tr>
                                <td>

                                    <a href="#" class="view-option" data-id="{{ $row['id'] ?? '' }}"><i class="fa fa-eye text-primary"></i></a>

                                    <!-- <i class="fa-solid fa-ellipsis-vertical actionButton"></i>
                                        <div class="actionMenu" style="display: none;">
                                            <ul class="m-0 p-2">
                                                <li><a href="#" class="view-option" data-id="{{ $row['id'] }}"><i class="fa fa-eye text-primary"></i></a></li>
                                                <li><a href="#" class="edit-option" data-id="{{ $row['id'] }}"><i class="fa fa-edit text-warning"></i></a></li>
                                                <li><a href="#" class="delete-option" data-id="{{ $row['id'] }}"><i class="fa fa-trash text-danger"></i></a></li>
                                            </ul>
                                        </div> -->
                                </td>
                                <td>{{ $row['event_id'] ?? '—' }}</td>
                                <td>{{ $row['event_name']['name'] ?? '—' }}</td>
                                <td>{{ $row['event_for'] ?? '—' }}</td>
                                <td>{{ $row['customer']['customer_id'] ?? '—' }}</td>
                                <td>{{ $row['customer']['customer_name'] ?? '—' }}</td>
                                <td>{{ $row['customer']['customer_email'] ?? '—' }}</td>
                                <td>{{ $row['customer_phone'] ?? '—' }}</td>
                                <td>{{ $row['bill_amount'] ?? '—' }}</td>
                                <td>{{ $row['advanced_taken'] ?? '—' }}</td>
                                <td>{{ $row['discount'] ?? '—' }}</td>
                                <td>{{ $row['balance_amount'] ?? '—' }}</td>
                                <td>{{ $row['event_status'] ?? '—' }}</td>
                                <td>{{ $row['remark'] ?? '—' }}</td>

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
                                        id="enqId">-</span></h5>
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
                                    <tbody id="remarksTableBody">
                                        {{-- Dynamic rows will be loaded here --}}
                                    </tbody>
                                </table>

                                <hr>

                                <!-- ✅ Add Form Here -->
                                <form id="remarksForm">
                                    <div class="mb-3">
                                        <input type="hidden" name="company_id" id="" value="{{$company_id}}">

                                        <label for="remarkInput" class="form-label">Add Remark</label>
                                        <textarea class="form-control" name="remarks" id="remarkInput" rows="3" required></textarea>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-center mt-3">
                                        <button type="reset" class="btn btn-outline-dark btn-sm me-2" data-bs-dismiss="modal" style="border-radius: 10px;">Close</button>
                                        <button type="submit" class="btn btn-primary btn-sm btn-style">Submit</button>
                                    </div>



                                </form>
                            </div>

                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>


<script>
    $(document).on('click', '.view-option', function(e) {
        e.preventDefault();
        let eventId = $(this).data('id');

        window.location.href = '/api/eventData/view-events/' + eventId;
    });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->