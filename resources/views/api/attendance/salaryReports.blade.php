@extends('api.layout.app')
@section('content')

<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item">Attendance</li>
                    <li class="breadcrumb-item active">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
            @include('api.layout.alerts')
        </div>
    </div>
</div>

@php
$record = $getSalaryDetails['record'];
$user = $getSalaryDetails['userDetails'];
$emp = $getSalaryDetails['userSalaryDetails'];
$crewDetails = $getSalaryDetails['crewSalaryDetails'];
@endphp

<div id="payslip-section" class="payslip-container" style="width: 80%; margin: 0 auto; font-family: Arial, sans-serif; border: 1px solid #000; padding: 20px;">
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-left flex-shrink-0" style="font-weight: 600">
            <img src="{{ $baseUrl . '/storage/' . ($companyLogoData['logo_image'] ?? 'logo.png') }}" alt="Company Logo" style="width: 100px;">
        </div>
        <div class="flex-grow-1 text-center company-name" style="font-weight: 700">
            <h1 style="margin: 0; font-size: 24px; font-weight: bold;">{{ $studioName->company_name }}</h1>
            <h2 style="margin: 5px 0; font-size: 16px;">Payslip for the month of {{ \Carbon\Carbon::parse($record->month)->format('F Y') }}</h2>
        </div>
    </div>

    <hr style="border: 1px solid #000; margin: 20px 0;">

    <div style="margin-top: 20px;">
        <h3 style="font-size: 18px; font-weight: bold;">Employee Details</h3>
        <div style="display: flex; justify-content: space-between;">
            <div style="width: 48%;">
                <p><strong>Employee ID :</strong> {{ $emp->employeeId ?? $crewDetails->crew_id ?? '' }}</p>
                <p><strong>Department :</strong> {{ $emp->department ?? $crewDetails->creweditor_type ?? '' }}</p>
                <p><strong>Location :</strong> {{ $emp->work_location ?? $crewDetails->address ?? '' }}</p>
            </div>
            <div style="width: 48%;">
                <p><strong>Employee Name :</strong> {{ $emp->emp_name ?? $crewDetails->crew_name ?? ''}}</p>
                <p><strong>Designation :</strong> {{ $emp->designation ?? $crewDetails->creweditor_type ?? ''}}</p>
                <p><strong>No of days :</strong> {{ $record->approval_days ?? '' }}</p>
            </div>
        </div>
    </div>

    {{-- Show Bank Details only if at least one field exists --}}
    @if(!empty($emp->bank_name) || !empty($emp->ifscCode) || !empty($emp->bankAccount) || !empty($emp->branch_name))
    <hr style="border: 1px solid #000; margin: 20px 0;">

    <div style="margin-top: 20px;">
        <h3 style="font-size: 18px; font-weight: bold;">Bank Details</h3>
        <div style="display: flex; justify-content: space-between;">
            <div style="width: 48%;">
                @if(!empty($emp->bank_name))
                <p><strong>Bank Name :</strong> {{ $emp->bank_name }}</p>
                @endif

                @if(!empty($emp->ifscCode))
                <p><strong>IFSC Code :</strong> {{ $emp->ifscCode }}</p>
                @endif
            </div>

            <div style="width: 48%;">
                @if(!empty($emp->bankAccount))
                <p><strong>Bank A/c No :</strong> {{ $emp->bankAccount }}</p>
                @endif

                @if(!empty($emp->branch_name))
                <p><strong>Branch :</strong> {{ $emp->branch_name }}</p>
                @endif
            </div>
        </div>
    </div>
    @endif


    <hr style="border: 1px solid #000; margin: 20px 0;">

    <div style="margin-top: 20px;">
        <table style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
            <tr style="border: 1px solid #000;">
                <th style="padding: 8px; border: 1px solid #000;">Earnings</th>
                <th style="padding: 8px; border: 1px solid #000;">Amount</th>
            </tr>

            <tr style="border: 1px solid #000;">
                <td style="padding: 8px; border: 1px solid #000;"><strong>Net Salary</strong></td>
                <td style="padding: 8px; border: 1px solid #000;"><strong>{{ number_format($record->approved_salary, 2) }}</strong></td>
            </tr>
        </table>
        <p style="margin-top: 10px;"><strong>Net Salary in words</strong> - {{ ucwords(\App\Helpers\MasterHelper::convertToIndianCurrency($record->approved_salary ?? 0)) }}</p>
    </div>

    <hr style="border: 1px solid #000; margin: 20px 0;">

    <div style="font-size: 12px;">
        <p>This is computerized payslip hence signature not required.</p>
    </div>
</div>

<!-- Print Button -->
<div style="text-align: center; margin: 20px;">
    <button onclick="printPayslip()" class="btn btn-primary">
        <i class="fa fa-print"></i> Print
    </button>
</div>

<script>
    function printPayslip() {
        const printContents = document.getElementById('payslip-section').innerHTML;
        const originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
        location.reload(); // reload to restore scripts and styles
    }
</script>

@endsection