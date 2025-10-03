<!-- header Start -->
@extends('api.layout.app')
@section('content')
<!-- header End -->
<!-- [ Header ] end -->
<style>
    .table {
        height: auto;
        text-align: center;
        vertical-align: middle;
    }

    .thead-red {
        background: #f8f9fa;
    }
</style>
<style>
    .table thead th {
        text-align: center;
        vertical-align: middle;
    }

    .table tbody td {
        text-align: center;
        vertical-align: middle;
    }

    /* Mobile responsive: stack branch columns */
    @media (max-width: 768px) {
        .branch-header {
            display: block;
            text-align: center;
        }

        .branch-sub th {
            display: inline-block;
            width: 30%;
        }

        .branch-sub td {
            display: inline-block;
            width: 30%;
        }
    }
</style>

<!-- [ Main Content ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page">Counter Booking</li>
                    <li class="breadcrumb-item" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
        </div>

        @include('api.layout.alerts')

        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">{{ $breadcrumbTitle }}</h5>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="card">
        <div class="card-body">
            <div class="card border-0 shadow p-0 bg-body-tertiary">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th rowspan="2">Material</th>
                                    @foreach($branches as $branch)
                                    <th colspan="3">{{ $branch }}</th>
                                    @endforeach
                                    <th rowspan="2">Total IN</th>
                                    <th rowspan="2">Total OUT</th>
                                    <th rowspan="2">Total DAMAGE</th>
                                    <th rowspan="2">Balance</th>
                                </tr>
                                <tr class="branch-sub">
                                    @foreach($branches as $branch)
                                    <th>IN</th>
                                    <th>OUT</th>
                                    <th>DAMAGE</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($report as $row)
                                <tr>
                                    <td>{{ $row->materialName }}</td>
                                    @foreach($branches as $branch)
                                    <td>{{ $row->{$branch . '_IN'} }}</td>
                                    <td>{{ $row->{$branch . '_OUT'} }}</td>
                                    <td>{{ $row->{$branch . '_DAMAGE'} }}</td>
                                    @endforeach
                                    <td>{{ $row->total_in }}</td>
                                    <td>{{ $row->total_out }}</td>
                                    <td>{{ $row->total_damage }}</td>
                                    <td>{{ $row->balance }}</td>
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
@endsection
<!-- Footer End -->