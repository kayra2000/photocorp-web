@extends('api.layout.app')
@section('content')
<style>
    #holiday_file {
        display: block;
        visibility: visible;
    }
</style>

<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="">{{ $breadcrumbTitle }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                </ul>
            </div>
            @include('api.layout.alerts')
            <div class="row align-items-center">
                <div class="col-md-4">
                    <h5 class="card-title text-primary">{{ $breadcrumbTitle }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card-body">
                <form id="leaveHolidayForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="company_id" id="company_id" value="{{ $company_id }}">
                    <input type="hidden" name="date" id="date" value="{{ \Carbon\Carbon::today()->toDateString() }}">
                    <input type="hidden" name="month" id="month" value="{{ \Carbon\Carbon::today()->month }}">
                    <input type="hidden" name="year" id="year" value="{{ \Carbon\Carbon::today()->year }}">

                    <div class="row mt-3">
                        <!-- Excel Upload -->
                        <div class="col-md-6 mb-3">
                            <label class="text-primary">Upload Yearly Holiday Calendar (Excel)</label>
                            <div class="input-group">
                                <input type="file" id="holiday_file" name="holiday_file" accept=".xls, .xlsx">
                            </div>
                            <button type="button" id="exclSubmit" class="btn btn-primary mt-2">Submit HL</button>
                        </div>

                        <!-- Weekly Leave -->
                        <div class="col-md-6 mb-3 text-center">
                            <button type="button" class="btn btn-info mb-2" onclick="window.location=`{{ route('download.holiday.report', $company_id) }}`">Download Template</button>
                            <div class="btn-group" role="group">
                                @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                                <button type="button" class="btn btn-secondary mx-1 day-btn" data-day="{{ $day }}">{{ $day }}</button>
                                @endforeach
                            </div>
                            <button type="button" id="WeekLeaveSubmit" class="btn btn-primary mt-2">Submit WL</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Table Section -->
<div class="content mt-3">
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>S No.</th>
                        <th>Date</th>
                        <th>Holiday Title</th>
                        <th>Day</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($holidays as $key => $holiday)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $holiday->date }}</td>
                        <td>{{ $holiday->holiday_title }}</td>
                        <td>{{ \Carbon\Carbon::parse($holiday->date)->format('D') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">No holidays found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- JS -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const dayButtons = document.querySelectorAll('.day-btn');
        let selectedDays = [];
        let submitType = '';

        dayButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const day = this.dataset.day;
                if (this.classList.contains('btn-primary')) {
                    this.classList.remove('btn-primary');
                    this.classList.add('btn-secondary');
                    selectedDays = selectedDays.filter(d => d !== day);
                } else {
                    this.classList.remove('btn-secondary');
                    this.classList.add('btn-primary');
                    selectedDays.push(day);
                }
            });
        });

        document.getElementById('exclSubmit').addEventListener('click', function() {
            submitType = 'HL';
            submitForm();
        });
        document.getElementById('WeekLeaveSubmit').addEventListener('click', function() {
            submitType = 'WL';
            submitForm();
        });

        async function submitForm() {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) {
                Swal.fire('Unauthorized', 'Token not found. Please log in again.', 'error');
                return;
            }

            const form = document.getElementById('leaveHolidayForm');
            const formData = new FormData(form);
            formData.append('leave_type', submitType);
            if (submitType === 'WL') formData.append('selected_days', selectedDays.join(','));

            const url = submitType === 'HL' ? `${API_BASE_URL}/leaveHolidayExclStore` : `${API_BASE_URL}/leaveHolidayStore`;

            try {
                const response = await fetch(url, {
                    method: "POST",
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const result = await response.json();
                Swal.fire(result.message);
                location.href = "{{ route('api.attendance.leave') }}";
                dayButtons.forEach(btn => btn.classList.remove('btn-primary'));
                dayButtons.forEach(btn => btn.classList.add('btn-secondary'));
                selectedDays = [];
            } catch (err) {
                Swal.fire(err.message);
            }
        }
    });
</script>
@endsection