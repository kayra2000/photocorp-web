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

<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card-body">
                <form id="attendanceApprovalForm" data-id="">
                    @csrf
                    <input type="hidden" id="company_id" value="{{ $company_id }}">
                    <input type="hidden" id="user_id" value="{{ $user }}">
                    <input type="hidden" id="editId" value="{{ $attendanceEdit['id'] ?? '' }}">

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Employee*</label>
                            <select id="employee_id" name="employee_id" class="form-control" required>
                                <option value="">Select Employee</option>
                                @foreach($employees as $emp)
                                <option value="{{ $emp->id }}"
                                    {{ isset($attendanceEdit['employee_id']) && $attendanceEdit['employee_id'] == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Month*</label>
                            <input type="month" id="month" name="month" value="{{ $attendanceEdit['month'] ?? '' }}" class="form-control" required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Present Days*</label>
                            <input type="text" id="present_days" name="present_days" value="{{ $attendanceEdit['present_days'] ?? '' }}" class="form-control" readonly>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Approved Days*</label>
                            <input type="text" id="approval_days" name="approval_days" value="{{ $attendanceEdit['approval_days'] ?? '' }}" class="form-control" required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Remarks</label>
                            <textarea id="remarks" rows="1" name="remarks" class="form-control">{{ $attendanceEdit['remarks'] ?? '' }}</textarea>
                        </div>

                        <div class="col-12 text-center mt-3">
                            <button type="reset" class="btn btn-outline-dark btn-sm">Cancel</button>
                            <button type="submit" id="submitBtn" class="btn btn-primary btn-sm btn-style">{{ isset($attendanceEdit['id']) ? 'Update' : 'Save' }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="content mt-3">
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="thead-red">
                    <tr>
                        <th>Action</th>
                        <th>SN</th>
                        <th>Employee</th>
                        <th>Month</th>
                        <th>Present Days</th>
                        <th>Approved Days</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendanceApprovals as $key => $att)
                    <tr>
                        <td class="text-center">
                            <a href="javascript:void(0);" class="edit-option"
                                data-id="{{ $att->id }}"
                                data-url="{{ route('api.attendance.attendanceApproval.edit', ['id' => $att->id]) }}"

                                data-employee_id="{{ $att->employee_id }}"
                                data-month="{{ $att->month }}"
                                data-present_days="{{ $att->present_days }}"
                                data-approval_days="{{ $att->approval_days }}"
                                data-remarks="{{ $att->remarks }}">
                                <i class="fa fa-edit text-warning"></i>
                            </a>
                        </td>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $att->userName->name ?? '' }}</td>
                        <td>{{ $att->month }}</td>
                        <td>{{ $att->present_days }}</td>
                        <td>{{ $att->approval_days }}</td>
                        <td>{{ $att->remarks }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('attendanceApprovalForm');
        const employeeSelect = document.getElementById('employee_id');
        const monthInput = document.getElementById('month');
        const presentDaysInput = document.getElementById('present_days');
        const companyId = document.getElementById('company_id').value;

        const today = new Date();
        const prevMonth = new Date(today.getFullYear(), today.getMonth() - 0, 1).toISOString().slice(0, 7);
        monthInput.value = prevMonth;
        monthInput.max = prevMonth;

        // Fetch attendance
        async function fetchAttendance() {
            const empId = employeeSelect.value;
            const month = monthInput.value;
            if (!empId || !month) return;

            const jwtToken = await fetchJwtToken();
            if (!jwtToken) return;

            const res = await fetch(`${API_BASE_URL}/attendanceGetApp`, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    company_id: companyId,
                    employee_id: empId,
                    month
                })
            });
            const data = await res.json();
            presentDaysInput.value = data.status ? data.present_days : 0;
        }

        employeeSelect.addEventListener('change', fetchAttendance);
        monthInput.addEventListener('change', fetchAttendance);

        // Edit handler
        document.querySelectorAll('.edit-option').forEach(btn => {
            btn.addEventListener('click', async function() {
                const id = this.dataset.id;
                const url = this.dataset.url;

                const confirm = await Swal.fire({
                    title: 'Edit Attendance?',
                    text: 'Do you want to edit this record?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No'
                });

                if (confirm.isConfirmed) {
                    window.location.href = url;
                } 
            });
        });


        // Submit handler
        form.addEventListener('submit', async e => {
            e.preventDefault();
            const formData = new FormData(form);
            formData.append('company_id', companyId);
            formData.append('user_id', document.getElementById('user_id').value);

            const recordId = document.getElementById('editId').value;
            const isUpdate = !!recordId;
            const apiUrl = isUpdate ? `${API_BASE_URL}/attendanceAppEdit/${recordId}` : `${API_BASE_URL}/attendanceAppStore`;

            const confirm = await Swal.fire({
                title: isUpdate ? 'Update Attendance?' : 'Approve Attendance?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, submit it!'
            });
            if (!confirm.isConfirmed) return;

            const jwtToken = await fetchJwtToken();

            const response = await fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await response.json();
            if (response.ok && result.success) {
                await Swal.fire('Success!', result.message, 'success');
                location.reload();
            } else if (response.status === 409) {
                Swal.fire('Info', result.message, 'info');
            } else {
                Swal.fire('Error', result.message || 'Something went wrong', 'error');
            }
        });
    });
</script>

@endsection