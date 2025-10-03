@extends('api.layout.app')
@section('content')

<style>
  thead {
    position: sticky;
    top: 0;
    z-index: 10;
  }
  .table-responsive {
    max-height: 500px; /* adjust height */
    overflow-y: auto;
  }
  table {
    border-collapse: collapse;
  }
</style>

<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="">{{ $breadcrumbTitle }}</a></li>
                </ul>
            </div>
            @include('api.layout.alerts')
            <div class="row align-items-center">
                <div class="col-md-4">
                    <h5 class="card-title m-0 text-primary">{{ $breadcrumbTitle }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <input type="hidden" id="company_id" value="{{ $company_id }}">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center">
                <label class="me-2 col-sm-4 fw-bold">Select Month*</label>
                <input type="month" id="monthPicker" class="form-control me-2" value="{{ $month }}">
                <button id="searchBtn" class="btn btn-primary">Search</button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-light" id="attendanceHeader">
                    <tr>
                        <th rowspan="2">Employee Name</th>
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            <th>{{ $d }}</th>
                        @endfor
                        <th rowspan="2">Total Present</th>
                    </tr>
                    <tr>
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            <th>{{ \Carbon\Carbon::parse($month . '-' . str_pad($d,2,'0',STR_PAD_LEFT))->format('D') }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody id="attendanceBody">
                    @foreach($employees as $emp)
                    <tr>
                        <td class="fw-bold">{{ $emp->name }}</td>
                        @php $totalPresent = 0; @endphp
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $date = $month . '-' . str_pad($d,2,'0',STR_PAD_LEFT);
                                $today = date('Y-m-d');
                                $records = $attendanceRecords[$emp->id] ?? collect();
                                $att = $records->firstWhere('attendance_date', $date);

                                if($date <= $today){
                                    $status = $att && $att->attendance_type == 'P' ? 'P' : 'A';
                                    if($status == 'P') $totalPresent++;
                                } else {
                                    $status = '-';
                                }

                                $class = $status == 'P' ? 'bg-success' : ($status == 'A' ? 'bg-danger' : 'bg-light');
                            @endphp
                            <td class="day-cell {{ $class }} text-white fw-bold" style="cursor:not-allowed;">
                                {{ $status }}
                            </td>
                        @endfor
                        <td class="fw-bold">{{ $totalPresent }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
async function loadAttendanceReport() {
    const month = document.getElementById("monthPicker").value;
    const companyId = document.getElementById("company_id").value;
    const daysInMonth = new Date(month.split('-')[0], month.split('-')[1], 0).getDate();
    const todayStr = new Date().toISOString().slice(0,10);

    const jwtToken = await fetchJwtToken();
    if (!jwtToken) return;

    const response = await fetch(`${API_BASE_URL}/attendanceRecordSearch`, {
        method: "POST",
        headers: {
            'Authorization': 'Bearer ' + jwtToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            company_id: companyId,
            month: month
        })
    });

    const result = await response.json();
    const employeesData = result.data || [];

    // Header
    const headerRow1 = document.querySelector("#attendanceHeader tr:nth-child(1)");
    const headerRow2 = document.querySelector("#attendanceHeader tr:nth-child(2)");
    headerRow1.innerHTML = '<th rowspan="2">Employee Name</th>';
    headerRow2.innerHTML = '';
    for(let d=1; d<=daysInMonth; d++){
        headerRow1.innerHTML += `<th>${d}</th>`;
        const dayName = new Date(`${month}-${String(d).padStart(2,'0')}`).toLocaleString('en-US',{ weekday:'short' });
        headerRow2.innerHTML += `<th>${dayName}</th>`;
    }
    headerRow1.innerHTML += '<th rowspan="2">Total Present</th>';

    // Body
    const body = document.getElementById("attendanceBody");
    body.innerHTML = '';

    employeesData.forEach(emp => {
        let row = `<tr><td class="fw-bold">${emp.user_name}</td>`;
        let totalPresent = 0;

        for(let d=1; d<=daysInMonth; d++){
            const date = `${month}-${String(d).padStart(2,'0')}`;
            const record = emp.records.find(r => r.attendance_date === date);
            let status = '-';
            if(date <= todayStr){
                status = record && record.attendance_type === 'P' ? 'P' : 'A';
                if(status === 'P') totalPresent++;
            }
            const cls = status === 'P' ? 'bg-success' : (status === 'A' ? 'bg-danger' : 'bg-light');
            row += `<td class="day-cell ${cls} text-white fw-bold">${status}</td>`;
        }

        row += `<td class="fw-bold">${totalPresent}</td></tr>`;
        body.innerHTML += row;
    });
}

document.getElementById("searchBtn").addEventListener("click", loadAttendanceReport);
</script>

@endsection
