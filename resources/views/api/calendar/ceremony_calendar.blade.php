<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->

<!-- [ Main Content ] start -->
<!-- Include Tabler Icons -->
<link href="https://unpkg.com/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">



<!-- [ Main Content ] start -->

<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    
                    <li class="breadcrumb-item" aria-current="page">Calendar</li>
                </ul>
            </div>

        </div>
        @include('api.layout.alerts')

    </div>
</div>
<!-- [ breadcrumb ] end -->

<!-- [ Main Content ] start -->
<div class="row">
    <!-- [ sample-page ] start -->
    <div class="col-12">
        <div class="card">
            <div class="card-body position-relative">
                <div id="calendar" class="calendar"></div>
            </div>
        </div>
    </div>
    <!-- [ sample-page ] end -->
</div>
<!-- [ Main Content ] end -->


<div class="modal fade" id="calendar-modal" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="calendar-modal-title f-w-600 text-truncate">Modal title</h3>
                <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default printBtn" data-bs-dismiss="modal">
                    <i class="ti ti-x f-20"></i>
                </a>
            </div>
            <div class="modal-body">

                <style>
                    @media print {
                        .printBtn {
                            display: none !important;
                        }


                        .info-block {
                            padding: 0.50rem 0.5rem !important;
                            /* Reduce padding */
                            margin-bottom: 0.50rem !important;
                            /* Reduce margin */
                        }

                        .pc-event-time {
                            margin: 0 !important;
                            padding: 0 !important;
                        }
                    }



                    .info-block {
                        margin-bottom: 1rem;
                        padding: 0.75rem 1rem;
                        border-radius: 0.5rem;
                        background: #f8f9fa;
                        display: flex;
                        align-items: center;
                    }

                    .info-block .icon {
                        width: 40px;
                        height: 40px;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin-right: 1rem;
                        font-size: 1.2rem;
                    }

                    .info-block h6 {
                        margin-bottom: 0;
                        font-weight: 600;
                    }

                    .info-block p {
                        margin: 0;
                        font-size: 0.95rem;
                        color: #6c757d;
                    }

                    .service-crew-table {
                        background: #fff6f1;
                        border-radius: 0.5rem;
                        padding: 0.75rem;
                        margin-top: 1rem;
                    }

                    .service-crew-table th {
                        font-weight: bold;
                    }

                    .service-crew-table td {
                        vertical-align: top;
                    }
                </style>

                 <div class="info-block">
                    <div class="icon bg-light-secondary"><i class="ti ti-user"></i></div>
                    <div>
                        <h6>Customer Name</h6>
                        <p class="pc-event-customer"></p>
                    </div>
                </div>

                <div class="info-block">
                    <div class="icon bg-light-secondary"><i class="ti ti-phone"></i></div>
                    <div>
                        <h6>Mobile No</h6>
                        <p class="pc-event-mobile"></p>
                    </div>
                </div>

                <div class="info-block">
                    <div class="icon bg-light-secondary"><i class="ti ti-calendar-event"></i></div>
                    <div>
                        <h6>Event</h6>
                        <p class="pc-event-title"></p>
                    </div>
                </div>

                <div class="info-block">
                    <div class="icon bg-light-secondary"><i class="ti ti-star"></i></div>
                    <div>
                        <h6>Ceremony</h6>
                        <p class="pc-ceremony-title"></p>
                    </div>
                </div>


                <div class="info-block">
                    <div class="icon bg-light-danger"><i class="ti ti-calendar-event"></i></div>
                    <div>
                        <h6>Date</h6>
                        <p class="pc-event-date"></p>
                    </div>
                </div>

                <div class="info-block">
                    <div class="icon bg-light-danger"><i class="ti ti-clock f-20"></i>
                    </div>
                    <div>
                        <h6>Time</h6>
                        <p class="pc-event-time"></p>
                    </div>
                </div>

                <div class="info-block">
                    <div class="icon bg-light-warning"><i class="ti ti-map-pin"></i></div>
                    <div>
                        <h6>Venue</h6>
                        <p class="pc-event-venue"></p>
                    </div>
                </div>
                <div class="info-block">
                    <div class="icon bg-light-warning"><i class="ti ti-map-pin"></i></div>
                    <div>
                        <h6>
                            Google Location
                            <a href="#" class="view-option" id="viewLocationLink" target="_blank">
                                <i class="fa fa-copy text-primary"></i>
                            </a>
                        </h6>
                        <p class="pc-event-location"></p>
                    </div>
                </div>

                <div class="service-crew-table">
                    <table class="table table-borderless mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-muted small">Services</th>
                                <th class="text-uppercase text-muted small">Crews</th>
                            </tr>
                        </thead>
                        <tbody class="pc-event-service-crew-table">
                            <!-- Populated via JavaScript -->
                        </tbody>
                    </table>
                </div>

            </div>


            <div class="modal-footer justify-content-between">

                <div class="flex-grow-1 text-end">
                    <button type="button" class="btn btn-primary printBtn" data-bs-dismiss="modal">Close</button>
                    <button onclick="window.print()" class="btn btn-info me-2 printBtn">
                        Print
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-end cal-event-offcanvas" tabindex="-1" id="calendar-add_edit_event">

</div>





<!-- Footer Start -->
@endsection
<!-- Footer End -->