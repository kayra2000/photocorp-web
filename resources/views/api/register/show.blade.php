<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->
<!-- [ Header ] end -->



<!-- [ Main Content ] start -->

<div class="page-header">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12 col-sm-12 col-lg-12">
        <ul class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
          
          <li class="breadcrumb-item" aria-current="page">User Registration</li>
          <li class="breadcrumb-item" aria-current="page">Register</li>
        </ul>
      </div>
    </div>
    @include('api.layout.alerts')

    <div class="row align-items-center">
      <div class="col-md-4">
        <h5 class="card-title m-0 text-primary">Registration Report</h5>
      </div>
      <div class="col-md-4  d-flex justify-content-center">
        <div class="total-enquiry-badge bg-light p-2 rounded">
          <span class="fw-medium">Total Users:</span>
          <span class="badge bg-primary ms-2" id="totalCount">{{ count($registerUsers ?? []) }}</span>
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
  <div class="card first-card">
    <div class="card second-card">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-bordered table-hover responsive">
            <thead class="thead-red">
              <tr>
                <th>Action</th>
                <th>Studio Name</th>
                <th>Contact Person</th>
                <th>Email</th>
                <th>Contact No</th>
                <th>Address</th>
              </tr>
            </thead>
            <tbody style="font-size:15px;">

              @foreach($registerUsers as $registerUser)
              <tr>
                <td>

                  <a href="#" class="edit-option" data-id="{{ $registerUser['id'] }}" data-url="{{ route('api.register.edit', ['id' => $registerUser['id']]) }}"><i
                      class="fa fa-edit text-warning"></i></a>
                  <!--                           
                      <i class="fa-solid fa-ellipsis-vertical actionButton"></i>
                      <div class="actionMenu" style="display: none;">
                        <ul class="m-0 p-2">
                          <li><a href="#" class="view-option" data-id="{{ $registerUser['id'] }}"><i
                                class="fa fa-eye text-primary"></i></a></li>
                          <li><a href="#" class="edit-option" data-id="{{ $registerUser['id'] }}" data-url="{{ route('api.register.edit', ['id' => $registerUser['id']]) }}"><i
                                class="fa fa-edit text-warning"></i></a></li>

                          <li><a href="#" class="delete-option" data-id="{{ $registerUser['id'] }}"><i
                                class="fa fa-trash text-danger"></i></a></li>
                        </ul>
                      </div> -->
                </td>
                <td>{{ $registerUser['studio_name'] }}</td>
                <td>{{ $registerUser['contact_person'] }}</td>
                <td>{{ $registerUser['email'] }}</td>
                <td>{{ $registerUser['mobile'] }}</td>
                <td>{{ $registerUser['address'] }}</td>

              </tr>
              @endforeach

            </tbody>
          </table>
        </div>

        <!-- Modal for Filter -->



        <!-- Bootstrap Modal -->
        <div class="modal fade" id="remarksModal" tabindex="-1" aria-labelledby="remarksModalLabel"
          aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header pt-0">
                <h5 class="modal-title" id="remarksModalLabel">Enquiry ID :- <span id="queryId">-</span></h5>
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


      </div>
    </div>
  </div>
</div>

<!-- Column Filter Modal -->





<!-- <script>
  $(document).on('click', '.edit-option', function(e) {
    e.preventDefault();
    let companyId = $(this).data('id');

    window.location.href = '/api/register/' + companyId;
  });
</script> -->
<script>
  $(document).on('click', '.edit-option', async function(e) {
    e.preventDefault();
    const id = $(this).data('id');
    const url = $(this).data('url');

    const confirm = await Swal.fire({
      title: 'Edit Confirmation',
      text: `Do you want to edit this record (ID: ${id})?`,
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


<!-- Footer Start -->
@endsection
<!-- Footer End -->