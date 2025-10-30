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
                <span class="fw-bold me-2">{{ date('d-m-Y') }}</span>
                <span id="liveTime" class="fw-bold me-3"></span>

                @php
                use Carbon\Carbon;

                $date = Carbon::now('Asia/Kolkata')->toDateString();
                $attRecord = $attendanceData->get($date);

                $showButton = true;
                $btnText = '';
                $btnClass = '';

                if (!$attRecord || empty($attRecord->att_time)) {

                $btnText = 'In';
                $btnClass = 'btn-success';
                } elseif (!empty($attRecord->att_time) && empty($attRecord->end_time)) {

                $btnText = 'Out';
                $btnClass = 'btn-secondary';
                } else {
                $showButton = false;
                }
                @endphp

                @if($showButton)
                <button id="markTodayBtn" class="btn {{ $btnClass }}">
                    {{ $btnText }}
                </button>
                @endif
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
                            $date=$month . '-' . str_pad($d, 2, '0' , STR_PAD_LEFT);
                            $attRecord=$attendanceData[$date] ?? null;
                            $status='-' ;
                            $class='bg-light' ;
                            $title='' ;

                            if($attRecord) {
                            if(isset($attRecord->leave_type) && in_array($attRecord->leave_type, ['WL','HL'])) {
                            $status = $attRecord->leave_type;
                            $class = 'bg-warning';
                            $title = $attRecord->holiday_title ?? '';
                            } elseif(isset($attRecord->attendance_type) && $attRecord->attendance_type == 'P') {
                            $startTime = $attRecord->att_time ? date('h:i A', strtotime($attRecord->att_time)) : '';
                            $endTime = $attRecord->end_time ? date('h:i A', strtotime($attRecord->end_time)) : '';
                            $status = "<div class='fs-6'>{$startTime}</div>
                            <div class='fs-6'>{$endTime}</div>";
                            $class = 'bg-success';
                            $totalPresent++;
                            } else {
                            $status = 'A';
                            $class = 'bg-danger';
                            }
                            } else {
                            if($date < date('Y-m-d')) {
                                $status='A' ;
                                $class='bg-danger' ;
                                }
                                }
                                @endphp
                                <td class="day-cell {{ $class }} text-white fw-bold" data-day="{{ $d }}" @if($title) title="{{ $title }}" @endif>
                                {!! $status !!}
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
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const year = today.getFullYear();
        const fullDate = `${year}-${month}-${String(day).padStart(2,'0')}`;

        let formattedTime = document.getElementById("liveTime").textContent;

        const [time, modifier] = formattedTime.split(' ');
        let [hours, minutes, seconds] = time.split(':');

        const dateTime = `${hours}:${minutes} ${modifier}`;

        const cell = document.querySelector(`.day-cell[data-day="${day}"]`);
        const cellText = cell ? cell.textContent.trim() : '';

        if (cellText === "HL" || cellText === "WL") {
            Swal.fire({
                icon: "warning",
                title: "Holiday!",
                text: "You cannot mark attendance on a holiday.",
                timer: 2000,
                showConfirmButton: false
            });
            return;
        }

        const markBtn = document.getElementById("markTodayBtn");
        const actionType = markBtn.innerText.trim(); // either 'In' or 'Out'

        const formData = new FormData();
        formData.append("company_id", companyId);
        formData.append("user_id", userId);
        formData.append("attendance_date", fullDate);
        formData.append("attendance_type", "P");

        if (actionType === "In") {
            formData.append("att_time", dateTime);
        } else if (actionType === "Out") {
            formData.append("end_time", dateTime);
        }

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
                    title: `Attendance ${actionType === "In" ? "In" : "Out"} Marked`,
                    timer: 1500,
                    showConfirmButton: false
                });

                if (cell) {
                    cell.classList.remove("bg-danger", "bg-warning", "bg-light");
                    cell.classList.add("bg-success");

                    // ✅ Update cell content dynamically
                    if (actionType === "In") {
                        cell.innerHTML = `<div class="fs-6">${dateTime}</div>`;
                        markBtn.innerText = "Out";
                        markBtn.classList.remove("btn-success");
                        markBtn.classList.add("btn-secondary");
                    } else {
                        // If already has In time, append Out time below it
                        const existingInTime = cell.querySelector("div")?.textContent || "";
                        cell.innerHTML = `<div class="fs-6">${existingInTime}</div><div class="fs-6">${dateTime}</div>`;
                        markBtn.remove(); // Hide button after Out
                    }
                }

                updateTotalPresent();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: result.message
                });
            }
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
            if (cell.classList.contains("bg-success")) count++;
        });
        document.getElementById("totalPresent").textContent = count;
    }

    document.getElementById("markTodayBtn").addEventListener("click", markAttendanceToday);

    document.getElementById("searchBtn").addEventListener("click", async () => {
        const monthVal = document.getElementById("monthPicker").value;
        let [year, month] = monthVal.split('-');
        month = String(month).padStart(2, '0');
        const daysInMonth = new Date(year, month, 0).getDate();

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
                month: monthVal
            })
        });

        const result = await response.json();
        const data = result.data || [];

        console.log(data);

        const headerRow1 = document.querySelector("#attendanceHeader tr:nth-child(1)");
        const headerRow2 = document.querySelector("#attendanceHeader tr:nth-child(2)");
        headerRow1.innerHTML = '<th rowspan="2">Employee Name</th>';
        headerRow2.innerHTML = '';
        for (let d = 1; d <= daysInMonth; d++) {
            headerRow1.innerHTML += `<th>${d}</th>`;
            const dayName = new Date(`${year}-${month}-${String(d).padStart(2,'0')}`).toLocaleString('en-US', {
                weekday: 'short'
            });
            headerRow2.innerHTML += `<th>${dayName}</th>`;
        }
        headerRow1.innerHTML += '<th rowspan="2">Total Present</th>';

        const bodyRow = document.querySelector("#attendanceBody tr");
        bodyRow.innerHTML = `<td class="fw-bold">${data.length>0 ? data[0].user_name : 'Employee'}</td>`;
        let totalPresent = 0;

        for (let d = 1; d <= daysInMonth; d++) {
            const date = `${year}-${month}-${String(d).padStart(2,'0')}`;
            const record = data.find(r => r.attendance_date === date);
            let status = '-',
                cls = 'bg-light',
                title = '';

            if (record && ['WL', 'HL'].includes(record.leave_type)) {
                status = record.leave_type;
                cls = 'bg-warning';
                title = record.holiday_title || '';
            } else if (record && record.attendance_type === 'P') {
                status = `<div class="fs-6">${record.att_time ?? ''}</div><div class="fs-6">${record.end_time ?? ''}</div>`;
                cls = 'bg-success';
                totalPresent++;
            } else if (record) {
                const recordDate = record.attendance_date
                const today = new Date();
                const formattedDate = today.toISOString().slice(0, 10);

                if (recordDate < formattedDate) {
                    status = 'A';
                    cls = 'bg-danger';
                } else {
                    status = '-';
                    cls = 'bg-light';
                }
            }


            bodyRow.innerHTML += `<td class="day-cell ${cls} text-white fw-bold" data-day="${d}" ${title ? 'title="'+title+'"' : ''}>${status}</td>`;
        }

        bodyRow.innerHTML += `<td id="totalPresent" class="fw-bold">${totalPresent}</td>`;
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        function updateTime() {
            const now = new Date();
            document.getElementById('liveTime').textContent = now.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });
        }

        updateTime();
        setInterval(updateTime, 1000);
    });
</script>

@endsection