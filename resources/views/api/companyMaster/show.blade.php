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
          <li class="breadcrumb-item" aria-current="page">Studio Report</li>
        </ul>
      </div>

      @include('api.layout.alerts')



      <!-- <div class="text-center fs-4 fw-bold heading-color">Crew Entry</div> -->

      <div class="col-lg-2 col-md-12 col-sm-12">
        <h5 class="card-title  text-primary">Studio Report</h5>
      </div>




      <div class="col-lg-7 col-md-5 col-sm-12 text-center">
        <!-- Total Enquiry:- 11 -->
      </div>
      <div class="mq col-lg-1 col-md-3 col-sm-3 rounded-border m-1 d-flex justify-content-between" id="filterButton">
        <span class="me-1 px-2">Filter</span>
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#363636">
          <path d="M400-240v-80h160v80H400ZM240-440v-80h480v80H240ZM120-640v-80h720v80H120Z" />
        </svg>
      </div>
      <div class="exportMenu" id="exportMenu">
        <div class="ul">
          <div class="li"><a href="#" class="export-option" id="exportExcel"><i class="fas fa-file-excel"></i>Excel</a>
          </div>
          <div class="li"><a href="#" class="export-option" id="exportCSV"><i class="fas fa-file-csv"></i>CSV</a></div>
          <div class="li"><a href="#" class="export-option" id="exportPDF"><i class="fas fa-file-pdf"></i>PDF</a></div>
        </div>
      </div>

      <div class="mq col-lg-1 col-md-3 col-sm-3 rounded-border m-1 d-flex justify-content-between" id="exportButton">
        <span class="me-1">Export</span>
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#363636">
          <path
            d="M440-320v-326L336-542l-56-58 200-200 200 200-56 58-104-104v326h-80ZM240-160q-33 0-56.5-23.5T160-240v-120h80v120h480v-120h80v120q0 33-23.5 56.5T720-160H240Z" />
        </svg>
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
                  <th>Company ID</th>
                  <th>Company Name</th>
                  <th>Contact Person</th>
                  <th>Logo</th>
                  <th>Email</th>
                  <th>Alternate Email</th>
                  <th>GST No</th>
                  <th>Contact No</th>
                  <th>Alternate Contact No</th>
                  <th>Bank Name</th>
                  <th>Account No</th>
                  <th>IFSC Code</th>
                  <th>Bank Address</th>
                  <th>Ship Pincode</th>
                  <th>Ship State</th>
                  <th>Ship City</th>
                  <th>Ship Country</th>
                  <th>Ship Address</th>
                  <th>Bill Pincode</th>
                  <th>Bill State</th>
                  <th>Bill City</th>
                  <th>Bill Country</th>
                  <th>Bill Address</th>
                </tr>
              </thead>
              <tbody>

                @foreach($companyMasters as $companyMaster)

                <tr>
                  <td>
                    <a href="#" class="edit-option" data-id="{{ $companyMaster['id'] ?? '' }}" data-url="{{ route('api.studio.edit', ['id' => $companyMaster['id']]) }}"><i
                        class="fa fa-edit text-warning"></i></a>

                    <!-- <i class="fa-solid fa-ellipsis-vertical actionButton"></i>
                      <div class="actionMenu" style="display: none;">
                        <ul class="m-0 p-2">
                          <li><a href="#" class="view-option" data-id="{{ $companyMaster['id'] }}"><i
                                class="fa fa-eye text-primary"></i></a></li>
                          <li><a href="#" class="edit-option" data-id="{{ $companyMaster['id'] }}" data-url="{{ route('api.studio.edit', ['id' => $companyMaster['id']]) }}"><i
                                class="fa fa-edit text-warning"></i></a></li>
                          <li><a href="#" class="delete-option" data-id="{{ $companyMaster['id'] }}"><i
                                class="fa fa-trash text-danger"></i></a></li>

                        </ul>
                      </div> -->
                  </td>
                  <td>{{ $companyMaster['company_id'] ?? '—' }}</td>
                  <td>{{ $companyMaster['company_name'] ?? '—' }}</td>
                  <td>{{ $companyMaster['contact_person'] ?? '—' }}</td>

                  <td>

                    @if($companyMaster['logo_image'] ?? '')

                    <a href="{{ $baseUrl . '/storage/' . $companyMaster['logo_image'] }}" target="_blank">
                      <img src="{{ $baseUrl . '/storage/' . $companyMaster['logo_image'] }}"
                        alt="Logo Image" width="60" height="60"
                        style="object-fit: cover; border-radius: 4px;" />
                    </a>

                    @else
                    <span class="text-muted">No image</span>
                    @endif

                  </td>

                  <td>{{ $companyMaster['email_id'] ?? '—' }}</td>
                  <td>{{ $companyMaster['alt_email'] ?? '—' }}</td>

                  <!-- ✅ Multiple GST NOs -->
                  <td>
                    {{ collect($companyMaster['get_company_business_address'])->pluck('gst_no')->filter()->implode(', ') ?: '—' }}
                  </td>

                  <td>{{ $companyMaster['mobile_no'] ?? '—' }}</td>
                  <td>{{ $companyMaster['alt_mobile_no'] ?? '—' }}</td>

                  <!-- ✅ Multiple Bank Details -->
                  <td>
                    {{ collect($companyMaster['get_company_business_address'])->pluck('bank_name')->filter()->implode(', ') ?: '—' }}
                  </td>
                  <td>
                    {{ collect($companyMaster['get_company_business_address'])->pluck('account_no')->filter()->implode(', ') ?: '—' }}
                  </td>
                  <td>
                    {{ collect($companyMaster['get_company_business_address'])->pluck('ifsc_code')->filter()->implode(', ') ?: '—' }}
                  </td>
                  <td>
                    {{ collect($companyMaster['get_company_business_address'])->pluck('bank_address')->filter()->implode(', ') ?: '—' }}
                  </td>


                  <td>{{ $companyMaster['pincode'] ?? '—' }}</td>
                  <td>{{ $companyMaster['state'] ?? '—'}}</td>
                  <td>{{ $companyMaster['city'] ?? '—'}}</td>
                  <td>{{ $companyMaster['country'] ?? '—'}}</td>
                  <td>{{ $companyMaster['address'] ?? '—'}}</td>

                  <td> {{ collect($companyMaster['get_company_business_address'])->pluck('business_pincode')->filter()->implode(', ') ?: '—' }}</td>

                  <td>
                    {{ collect($companyMaster['get_company_business_address'])->pluck('business_state')->filter()->implode(', ') ?: '—' }}
                  </td>

                  <td>
                    {{ collect($companyMaster['get_company_business_address'])->pluck('business_city')->filter()->implode(', ') ?: '—' }}
                  </td>
                  <td>
                    {{ collect($companyMaster['get_company_business_address'])->pluck('business_country')->filter()->implode(', ') ?: '—' }}
                  </td>
                  <td>
                    {{ collect($companyMaster['get_company_business_address'])->pluck('business_address')->filter()->implode(', ') ?: '—' }}
                  </td>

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
                  <h5 class="modal-title" id="remarksModalLabel">Enquiry ID :- <span id="queryId">—</span></h5>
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
</div>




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