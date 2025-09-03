<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->

<!-- [ Header ] end -->



<!-- [ Main Content ] start -->

<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Account Entry</li>
                    <li class="breadcrumb-item" aria-current="page">Editor Services Details Report</li>
                </ul>
            </div>
            @include('api.layout.alerts')

            <div class="col-lg-4 col-md-12 col-sm-12">
                <h5 class="card-title Crew-text">Editor Services Details Report</h5>
            </div>
            <div class="col-lg-5 col-md-5 col-sm-12 text-center">
                <!-- Total Enquiry:- 11 -->
            </div>
            <div class="mq col-lg-1 col-md-3 col-sm-3 rounded-border m-1 d-flex justify-content-between"
                id="filterButton">
                <span class="me-1 px-2">Filter</span>
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                    fill="#363636">
                    <path d="M400-240v-80h160v80H400ZM240-440v-80h480v80H240ZM120-640v-80h720v80H120Z" />
                </svg>
            </div>
            <div class="exportMenu" id="exportMenu">
                <div class="ul">
                    <div class="li"><a href="#" class="export-option" id="exportExcel"><i
                                class="fas fa-file-excel"></i>Excel</a></div>
                    <div class="li"><a href="#" class="export-option" id="exportCSV"><i
                                class="fas fa-file-csv"></i>CSV</a></div>
                    <div class="li"><a href="#" class="export-option" id="exportPDF"><i
                                class="fas fa-file-pdf"></i>PDF</a></div>
                </div>
            </div>

            <div class="mq col-lg-1 col-md-3 col-sm-3 rounded-border m-1 d-flex justify-content-between"
                id="exportButton">
                <span class="me-1">Export</span>
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                    fill="#363636">
                    <path
                        d="M440-320v-326L336-542l-56-58 200-200 200 200-56 58-104-104v326h-80ZM240-160q-33 0-56.5-23.5T160-240v-120h80v120h480v-120h80v120q0 33-23.5 56.5T720-160H240Z" />
                </svg>
            </div>
        </div>

        <div class="head-tab">
            <div class="text-center fs-4 fw-bold heading-color"></div>

        </div>

        <div class="content">
            <div class="card ">
                <!-- Improved Crew Info Row -->
                <div class="row rounded py-3 mx-0 bg-light">
                    <div class="col-12">
                        <div class="row g-2 g-md-3">
                            <div class="d-flex col-6 col-sm-4 col-md-6 col-lg-3 align-items-center">
                                <strong class="me-2 min-width-80">Crew ID:</strong>
                                <span class="text-truncate">{{ $crewAccount['crew_id'] ?? '—' }}</span>
                            </div>

                            <div class="d-flex col-6 col-sm-4 col-md-6 col-lg-3 align-items-center">
                                <strong class="me-2 min-width-90">Crew Name:</strong>
                                <span class="text-truncate">{{ $crewAccount['crew_name'] ?? '—' }}</span>
                            </div>

                            <div class="d-flex col-6 col-sm-4 col-md-6 col-lg-3 align-items-center">
                                <strong class="me-2 min-width-90">Crew Phone:</strong>
                                <span class="text-truncate">{{ $crewAccount['crew_phone'] ?? '—' }}</span>
                            </div>

                            <div class="d-flex col-6 col-md-6 col-lg-3 align-items-center">
                                <strong class="me-2 min-width-85">Crew Type:</strong>
                                <span class="text-truncate">{{ $crewAccount['crew_type'] ?? '—' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body ">
                    <div class="card card border-0 shadow p-0  bg-body-tertiary">
                        <div class="card-body p-0">
                            <div class="card table-responsive">
                                <table class="table table-bordered table-hover responsive">
                                    <thead class="thead-red">

                                        <tr>
                                            <th>Event Id</th>
                                            <th>Event Name</th>
                                            <th>Customer Name</th>
                                            <th>Ceremony Name</th>
                                            <th>Due Date</th>
                                            <th>Service</th>

                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 14px;">

                                        @foreach ($postProduction as $item)
                                        <tr>
                                            <td>{{ $item['event_id'] ?? '—' }}</td>
                                            <td>{{ $item['event']['eventName']['name'] ?? '—' }}</td>
                                            <td>{{ $item['event']['customer_name'] ?? '—' }}</td>
                                            <td>{{ $item['ceremony']['name'] ?? '—' }}</td>
                                            <td>{{ $item['due_date'] ?? '—' }}</td>
                                            <td>{{ $item['services']['booking_for_name'] ?? '—' }}</td>

                                        </tr>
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





    <!-- Footer Start -->
    @endsection
    <!-- Footer End -->