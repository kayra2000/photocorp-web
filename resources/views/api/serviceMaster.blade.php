@extends('api.layout.app')
@section('content')

@php
$isAdmin = session('user_role') == 'admin';
$menuIds = session('menuIds') ?? [];
@endphp

<style>
    .master-box {
        height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        padding: 15px;
        color: #333;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
    }

    .master-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }


    .master-icon {
        font-size: 36px;
        margin-bottom: 10px;
        background: white;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    /* Custom gradient backgrounds for each card */
    .album-box {
        background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%);
    }

    .camera-box {
        background: linear-gradient(135deg, #e1f5fe 0%, #b3e5fc 100%);
    }

    .ceremony-box {
        background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
    }

    .cover-box {
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
    }

    .crew-box {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    }

    .event-box {
        background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
    }

    .package-box {
        background: linear-gradient(135deg, #ede7f6 0%, #d1c4e9 100%);
    }

    .photo-box {
        background: linear-gradient(135deg, #f1e8ff 0%, #d7b9ff 100%);
    }

    .rate-box {
        background: linear-gradient(135deg, #e0f7fa 0%, #b2ebf2 100%);
    }

    .enquiry-box {
        background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
    }

    /* Icon colors (now visible on white background) */
    .primary-color {
        color: #1976d2;
    }

    .secondary-color {
        color: #9c27b0;
    }

    .success-color {
        color: #2e7d32;
    }

    .warning-color {
        color: #ed6c02;
    }

    .info-color {
        color: #0288d1;
    }

    .error-color {
        color: #d32f2f;
    }

    .purple-color {
        color: #6a1b9a;
    }

    .teal-color {
        color: #00897b;
    }

    .pink-color {
        color: #ad1457;
    }

    .indigo-color {
        color: #3949ab;
    }

    .orange-color {
        color: #fb8c00;
    }

    .service-master-container {
        background-color: #f8fafc;
        padding: 25px;
        border-radius: 15px;
    }



    .divider {
        border: none;
        height: 1px;
        background: linear-gradient(90deg, transparent 0%, #e2e8f0 50%, transparent 100%);
        margin: 30px 0;
    }
</style>
<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page"> Master Data</li>
                    <li class="breadcrumb-item" aria-current="page">Create</li>
                </ul>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Master Data</h5>
            </div>
        </div>

    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <div class="card-body">
                    <div class="row g-3">

                        <!-- Crew/Editor -->
                        @if($isAdmin || in_array('15.4', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{route('api.crew.index')}}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-person-video3 master-icon primary-color"></i>
                                    Crew/Editor
                                </div>
                            </a>
                        </div>
                        @endif


                        @if($isAdmin || in_array('15.6', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{route('api.customer.index')}}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-people-fill master-icon success-color"></i>
                                    Customer
                                </div>
                            </a>
                        </div>
                        @endif

                        <!-- Album Type Entry -->
                        @if($isAdmin || in_array('15', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.albumType.index') }}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-journal-album master-icon warning-color"></i>
                                    Album Type Entry
                                </div>
                            </a>
                        </div>
                        @endif


                        <!-- Camera Type Entry -->
                        @if($isAdmin || in_array('15.1', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.cameraType.index')}}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-camera-fill master-icon info-color"></i>
                                    Camera Type Entry
                                </div>
                            </a>
                        </div>
                        @endif

                        <!-- Ceremony Master Entry -->
                        @if($isAdmin || in_array('15.2', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.ceremonyMaster.index')}}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-hearts master-icon pink-color"></i>
                                    Ceremony Master Entry
                                </div>
                            </a>
                        </div>
                        @endif


                        <!-- Cover Type Entry -->
                        @if($isAdmin || in_array('15.3', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.coverType.index')}}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-book-half master-icon orange-color"></i>
                                    Cover Type Entry
                                </div>
                            </a>
                        </div>
                        @endif




                        @if($isAdmin || in_array('15.5', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{route('api.crew-skills.index')}}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-tools master-icon lime-color"></i>
                                    Crew Skills
                                </div>
                            </a>
                        </div>

                        @endif



                        <!-- Event Master Entry -->
                        @if($isAdmin || in_array('15.8', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.eventMaster.index') }}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-calendar-event master-icon secondary-color"></i>
                                    Event Master Entry
                                </div>
                            </a>
                        </div>
                        @endif

                        
                        <!-- Package Entry -->
                        @if($isAdmin || in_array('15.10', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.packages.index') }}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-box-seam master-icon indigo-color"></i>
                                   Event Package Entry
                                </div>
                            </a>
                        </div>
                        @endif

                           <!-- Service Rate Card Entry -->
                        @if($isAdmin || in_array('15.12', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.service.index') }}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-card-checklist master-icon teal-color"></i>
                                    Event Service Master With Rate Card Entry
                                </div>
                            </a>
                        </div>
                        @endif

                        @if($isAdmin || in_array('15.7', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.editingPackages.index')}}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-pencil-square master-icon teal-color"></i>
                                    Lab Service Packages
                                </div>
                            </a>
                        </div>
                        @endif

                        <!-- Service Rate Card Entry -->
                        @if($isAdmin || in_array('15.13', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.serviceLab.index') }}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-card-checklist master-icon teal-color"></i>
                                    Lab Service Master With Rate Card Entry
                                </div>
                            </a>
                        </div>
                        @endif

                        @if($isAdmin || in_array('15.9', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.mediaPrint.index')}}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-printer-fill master-icon indigo-color"></i>
                                    Media Print Entry
                                </div>
                            </a>
                        </div>
                        @endif


                        <!-- Photo Print Size Entry -->
                        @if($isAdmin || in_array('15.11', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.photoPrintSize.index') }}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-aspect-ratio master-icon purple-color"></i>
                                    Photo Print Size Entry
                                </div>
                            </a>
                        </div>
                        @endif
                     

                        
                        @if($isAdmin || in_array('15.15', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{route('api.quotation.quotationFormat')}}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-file-earmark-text-fill master-icon teal-color"></i>
                                    Quotation Template
                                </div>
                            </a>
                        </div>
                        @endif

                        <!-- Source of Enquiry -->
                        @if($isAdmin || in_array('15.14', $menuIds))
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.servicesMaster.sourceOfEnquiry.index') }}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-question-square master-icon error-color"></i>
                                    Source of Enquiry
                                </div>
                            </a>
                        </div>
                        @endif

                         <!-- Asset Category Master -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.assetCategory.index') }}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-tags-fill master-icon text-primary"></i>
                                    Asset Category
                                </div>
                            </a>
                        </div>

                        <!-- Asset Type Master -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                            <a href="{{ route('api.assetType.index') }}" class="text-decoration-none">
                                <div class="master-box">
                                    <i class="bi bi-motherboard-fill master-icon text-warning"></i>
                                    Asset Type
                                </div>
                            </a>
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