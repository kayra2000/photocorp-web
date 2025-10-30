@extends('api.layout.app')
@section('content')

<style>
    thead {
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .table-responsive {
        max-height: 500px;
        overflow-y: auto;
    }

    table {
        border-collapse: collapse;
    }

    .material-search {
        height: 37px;
        width: 30px;
    }

    .select2-container {
        display: block !important;
    }

    .select2-container .select2-selection--single {
        height: 36px !important;
        line-height: 30px !important;

    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 30px !important;
        padding-left: 0px !important;
        padding-right: 0px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }

    .select2-container .select2-search--dropdown .select2-search__field {
        height: 36px !important;
        line-height: 36px !important;
        padding: 4px 8px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #e5dfdf !important;
        border-radius: 4px;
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
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="fw-bold fs-5 mb-2">Select Month<span class="text-danger">*</span></label>
                    <div class="d-flex">
                        <input type="month" id="monthPicker" class="form-control me-2" value="{{ $month }}">
                        <button id="searchBtn" class="btn btn-primary">Search</button>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-2">
                    <label for="from_date" class="form-label">From Date<span class="text-danger">*</span></label>
                    <input type="date" id="from_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="col-md-2">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" id="to_date" class="form-control">
                </div>

                <div class="col-md-2">
                    <label for="start_time" class="form-label">Start Time<span class="text-danger">*</span></label>
                    <input type="time" id="start_time" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label for="end_time" class="form-label">End Time<span class="text-danger">*</span></label>
                    <input type="time" id="end_time" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label for="employee_name" class="form-label">Name<span class="text-danger">*</span></label>
                    <select id="employee_name" class="form-select select2" required>
                        <option value="" disabled selected>Select</option>
                        @foreach($employees->sortBy('name') as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>

                </div>



                <div class="col-md-2">
                    <label class="mb-2">Att Type<span class="text-danger">*</span></label>
                    <div class="d-flex">
                        <select id="attendance_type" class="form-select" required>
                            <option value="" disabled selected>Select</option>
                            <option value="P">Present</option>
                            <option value="A">Absent</option>
                            <option value="SL">Sick Leave</option>
                            <option value="CL">Casual Leave</option>
                            <option value="ML">Maternity Leave</option>
                            <option value="LWP">Leave Without Pay</option>
                            <option value="HD">Half Day</option>
                        </select>
                        <button class="btn btn-primary ms-2" id="saveAttendance">Save</button>
                    </div>
                </div>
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
                        @php
                        $totalPresent = 0;
                        @endphp
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                            $date=$month . '-' . str_pad($d, 2, '0' , STR_PAD_LEFT);
                            $records=$attendanceRecords[$emp->id] ?? collect();

                            $att = $records->firstWhere('attendance_date', $date);


                            $holiday = $holidays[$date] ?? null;
                            $today = date('Y-m-d');

                            // Determine status and class
                            if ($holiday) {
                            $status = $holiday->leave_type ?? 'HL';
                            $class = 'bg-warning text-dark';
                            $title = $holiday->holiday_title ?? ''; // tooltip
                            } elseif ($att) {
                            $status = $att->attendance_type;
                            $class = match($status) {
                            'P' => 'bg-success text-white',
                            'A' => 'bg-danger text-white',
                            'SL' => 'bg-warning text-dark',
                            'CL' => 'bg-info text-white',
                            'ML' => 'bg-secondary text-white',
                            'LWP','HD' => 'bg-light text-dark',
                            default => 'bg-light text-dark',
                            };
                            $title = '';
                            if($status == 'P')
                            {
                            $startTime = $att->att_time ? date('h:i A', strtotime($att->att_time)) : '';
                            $endTime = $att->end_time ? date('h:i A', strtotime($att->end_time)) : '';
                            $status = "<div class='fs-6'>{$startTime}</div>
                            <div class='fs-6'>{$endTime}</div>";
                            $totalPresent++;
                            }

                            } else {
                            if ($date > $today) {
                            $status = ''; // future dates empty
                            $class = 'bg-light text-dark';
                            } else {
                            $status = 'A'; // past date default Absent
                            $class = 'bg-danger text-white';
                            }
                            $title = '';
                            }
                            @endphp
                            <td class="day-cell {{ $class }} fw-bold" @if($title) title="{{ $title }}" @endif>
                                @if($att && $att->attendance_type == 'P')
                                {!! $status !!}
                                @else
                                {{ $status }}
                                @endif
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

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<script>
    $(document).ready(function() {
        $('#employee_name').select2({
            placeholder: "Search Employee Name",
            allowClear: true,
            width: '100%'
        });
    });

    async function loadAttendanceReport() {
        const month = document.getElementById("monthPicker").value;
        const companyId = document.getElementById("company_id").value;
        const daysInMonth = new Date(month.split('-')[0], month.split('-')[1], 0).getDate();
        const todayStr = new Date().toISOString().slice(0, 10);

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
        for (let d = 1; d <= daysInMonth; d++) {
            headerRow1.innerHTML += `<th>${d}</th>`;
            const dayName = new Date(`${month}-${String(d).padStart(2,'0')}`).toLocaleString('en-US', {
                weekday: 'short'
            });
            headerRow2.innerHTML += `<th>${dayName}</th>`;
        }
        headerRow1.innerHTML += '<th rowspan="2">Total Present</th>';

        // Body
        const body = document.getElementById("attendanceBody");
        body.innerHTML = '';
        const holidays = result.holidays || {};

        employeesData.forEach(emp => {
            let row = `<tr><td class="fw-bold">${emp.user_name}</td>`;
            let totalPresent = 0;

            for (let d = 1; d <= daysInMonth; d++) {
                const date = `${month}-${String(d).padStart(2, '0')}`;
                const record = emp.records.find(r => r.attendance_date === date);
                let status = '';
                let cls = '';
                let title = '';
                let timeHtml = '';

                if (holidays[date]) {
                    status = holidays[date].leave_type || 'HL';
                    cls = 'bg-warning text-dark';
                    title = holidays[date].holiday_title || '';
                } else if (record) {
                    status = record.attendance_type;
                    cls = {
                        'P': 'bg-success text-white',
                        'A': 'bg-danger text-white',
                        'SL': 'bg-warning text-dark',
                        'CL': 'bg-info text-white',
                        'ML': 'bg-secondary text-white',
                        'LWP': 'bg-light text-dark',
                        'HD': 'bg-light text-dark'
                    } [status] || 'bg-light text-dark';

                    if (status === 'P') {
                        totalPresent++;

                        const startTime = record.att_time ? record.att_time : '';
                        const endTime = record.end_time ? record.end_time : '';
                        timeHtml = `
                <div class='fs-6'>${startTime}</div>
                <div class='fs-6'>${endTime}</div>
            `;
                    }
                } else {
                    const todayStr = new Date().toISOString().slice(0, 10);
                    if (date > todayStr) {
                        status = '';
                        cls = 'bg-light text-dark';
                    } else {
                        status = 'A';
                        cls = 'bg-danger text-white';
                    }
                }

                row += `<td class="day-cell ${cls} fw-bold" ${title ? `title="${title}"` : ''}>
                ${status === 'P' ? timeHtml : status}
            </td>`;
            }

            row += `<td class="fw-bold">${totalPresent}</td></tr>`;
            body.innerHTML += row;
        });

    }

    document.getElementById("searchBtn").addEventListener("click", loadAttendanceReport);

    document.getElementById("saveAttendance").addEventListener("click", async () => {
        const fromDate = document.getElementById("from_date").value;
        const toDate = document.getElementById("to_date").value;
        const startTime = document.getElementById("start_time").value;
        const endTime = document.getElementById("end_time").value;
        const employeeId = document.getElementById("employee_name").value;
        const attendanceType = document.getElementById("attendance_type").value;
        const companyId = document.getElementById("company_id").value;

        if (!fromDate || !employeeId || !attendanceType) {
            Swal.fire("Please fill in all required fields.");
            return;
        }

        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        const response = await fetch(`${API_BASE_URL}/attendanceAdd`, {
            method: "POST",
            headers: {
                'Authorization': 'Bearer ' + jwtToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                company_id: companyId,
                employee_id: employeeId,
                from_date: fromDate,
                to_date: toDate,
                att_time: startTime,
                end_time: endTime,
                attendance_type: attendanceType
            })
        });

        const result = await response.json();

        if (result.success) {
            Swal.fire("Attendance saved successfully!");
            loadAttendanceReport();
        } else {
            Swal.fire(result.message || "Error saving attendance.");
        }
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let now = new Date();

        // Format hours and minutes to HH:MM
        let hours = now.getHours().toString().padStart(2, '0');
        let minutes = now.getMinutes().toString().padStart(2, '0');
        let currentTime = `${hours}:${minutes}`;

        // Set default time for both inputs
        document.getElementById('start_time').value = currentTime;
        document.getElementById('end_time').value = currentTime;
    });
</script>



@endsection