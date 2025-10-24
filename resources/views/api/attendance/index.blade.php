@extends('api.layout.app')
@section('content')

<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">{{ $breadcrumbTitle }}</a></li>
                    <li class="breadcrumb-item active">Create</li>
                </ul>
            </div>
            @include('api.layout.alerts')
            <div class="col-md-4">
                <h5 class="card-title text-primary">{{ $breadcrumbTitle }}</h5>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <input type="hidden" id="company_id" value="{{ $company_id }}">
        <input type="hidden" id="user_id" value="{{ $user }}">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center">
                <label class="fw-bold me-2">Select Month*</label>
                <input type="month" id="monthPicker" class="form-control me-2" value="{{ $month }}">
                <button id="searchBtn" class="btn btn-primary">Search</button>
            </div>
            <div>
                <span class="fw-bold me-3">{{ date('d-m-Y') }}</span>
                <button id="markTodayBtn" class="btn btn-success">Present</button>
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
                    <tr>
                        <td class="fw-bold">{{ $employees->name ?? 'Employee' }}</td>
                        @php $totalPresent = 0; @endphp
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                            $date=$month . '-' . str_pad($d,2,'0',STR_PAD_LEFT);
                            $attRecord=$attendanceData[$date] ?? null;
                            $status='-' ;
                            $class='bg-light' ;
                            $title='' ;

                            if($attRecord) {
                            if(property_exists($attRecord,'leave_type') && in_array($attRecord->leave_type,['WL','HL'])) {
                            $status = $attRecord->leave_type;
                            $class = 'bg-warning';
                            $title = $attRecord->holiday_title ?? '';
                            } elseif(property_exists($attRecord,'attendance_type') && $attRecord->attendance_type == 'P') {
                            $status = 'P';
                            $class = 'bg-success';
                            $totalPresent++;
                            } else {
                            $status = 'A';
                            $class = 'bg-danger';
                            }
                            }else {
                            if($date < date('Y-m-d')) {
                                $status='A' ;
                                $class='bg-danger' ;
                                }
                                }
                                @endphp
                                <td class="day-cell {{ $class }} text-white fw-bold" data-day="{{ $d }}" @if($title) title="{{ $title }}" @endif>
                                {{ $status }}
                                </td>
                                @endfor
                                <td id="totalPresent" class="fw-bold">{{ $totalPresent }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const companyId = document.getElementById("company_id").value;
    const userId = document.getElementById("user_id").value;

    async function markAttendanceToday() {
        const today = new Date();
        const day = today.getDate();
        const month = today.toISOString().slice(0, 7);
        const dateStr = `${month}-${String(day).padStart(2,'0')}`;
        const cell = document.querySelector(`.day-cell[data-day="${day}"]`);
        const cells = cell ? cell.textContent.trim() : '';

        if (cells === "HL" || cells === "WL") {
            Swal.fire({
                icon: "warning",
                title: "Holiday!",
                text: "You cannot mark attendance on a holiday.",
                timer: 2000,
                showConfirmButton: false
            });
            return;
        }

        const formData = new FormData();
        formData.append("company_id", companyId);
        formData.append("user_id", userId);
        formData.append("attendance_date", dateStr);
        formData.append("attendance_type", "P");

        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        try {
            const response = await fetch(`${API_BASE_URL}/attendanceStore`, {
                method: "POST",
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': companyId
                },
                body: formData
            });
            const result = await response.json();
            if (response.ok) {
                Swal.fire({
                    icon: "success",
                    title: "Attendance Marked",
                    timer: 1500,
                    showConfirmButton: false
                });
                if (cell) {
                    cell.classList.remove("bg-danger", "bg-warning", "bg-light");
                    cell.classList.add("bg-success");
                    cell.textContent = "P";
                }
                updateTotalPresent();
            } else Swal.fire({
                icon: "error",
                title: "Error",
                text: result.message
            });
        } catch (err) {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: err.message
            });
        }
    }

    function updateTotalPresent() {
        let count = 0;
        document.querySelectorAll(".day-cell").forEach(cell => {
            if (cell.textContent.trim() === "P") count++;
        });
        document.getElementById("totalPresent").textContent = count;
    }

    document.getElementById("markTodayBtn").addEventListener("click", markAttendanceToday);

    document.getElementById("searchBtn").addEventListener("click", async () => {
        const month = document.getElementById("monthPicker").value;
        let [year, monthNum] = month.split('-');
        monthNum = String(monthNum).padStart(2, '0');
        const daysInMonth = new Date(year, monthNum, 0).getDate();

        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        const response = await fetch(`${API_BASE_URL}/attendanceSearch`, {
            method: "POST",
            headers: {
                'Authorization': 'Bearer ' + jwtToken,
                'Accept': 'application/json',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
                company_id: companyId,
                user_id: userId,
                month: month
            })
        });

        const result = await response.json();
        const data = result.data || [];

        const headerRow1 = document.querySelector("#attendanceHeader tr:nth-child(1)");
        const headerRow2 = document.querySelector("#attendanceHeader tr:nth-child(2)");
        headerRow1.innerHTML = '<th rowspan="2">Employee Name</th>';
        headerRow2.innerHTML = '';

        for (let d = 1; d <= daysInMonth; d++) {
            headerRow1.innerHTML += `<th>${d}</th>`;
            const dayName = new Date(`${year}-${monthNum}-${String(d).padStart(2,'0')}`).toLocaleString('en-US', {
                weekday: 'short'
            });
            headerRow2.innerHTML += `<th>${dayName}</th>`;
        }
        headerRow1.innerHTML += '<th rowspan="2">Total Present</th>';

        const bodyRow = document.querySelector("#attendanceBody tr");
        let totalPresent = 0;
        const userName = data.length > 0 ? data[0].user_name : "Employee";
        bodyRow.innerHTML = `<td class="fw-bold">${userName}</td>`;

        for (let d = 1; d <= daysInMonth; d++) {
            const date = `${year}-${monthNum}-${String(d).padStart(2,'0')}`;
            const record = data.find(r => r.attendance_date === date);

            let status = "-",
                cls = "bg-light",
                title = "";

            if (record && ["WL", "HL"].includes(record.leave_type)) {
                status = record.leave_type;
                cls = "bg-warning";
                title = record.holiday_title || '';
            } else if (record && record.attendance_type === "P") {
                status = "P";
                cls = "bg-success";
                totalPresent++;
            } else {
                status = "-";
                cls = "bg-light";
            }

            bodyRow.innerHTML += `<td class="day-cell ${cls} text-white fw-bold" data-day="${d}" ${title ? 'title="'+title+'"' : ''}>${status}</td>`;
        }

        bodyRow.innerHTML += `<td id="totalPresent" class="fw-bold">${totalPresent}</td>`;
    });
</script>

@endsection