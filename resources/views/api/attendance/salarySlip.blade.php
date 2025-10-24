@extends('api.layout.app')
@section('content')

<style>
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
                <form id="attendanceApprovalForm">
                    @csrf
                    <input type="hidden" id="company_id" value="{{ $company_id }}">
                    <input type="hidden" id="user_id" value="{{ $user }}">
                    <input type="hidden" id="editId" value="{{ $salaryEdit->id ?? '' }}">

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="employee_name">Employee*</label>
                            <select id="employee_id" name="employee_id" class="form-select select2" required>
                                <option value="" disabled selected>Select Employee</option>
                                @foreach($employees->sortBy('name') as $emp)
                                <option value="{{ $emp->id }}"
                                    {{ isset($salaryEdit->employee_id) && $salaryEdit->employee_id == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Month*</label>
                            <input type="month" id="month" name="month"
                                class="form-control"
                                value="{{ $salaryEdit->month ?? '' }}" required>
                        </div>

                        <div class="col-md-2 mb-3 align-self-end">
                            <button type="button" id="searchBtn" class="btn btn-primary">Search</button>
                        </div>
                    </div>

                    <div id="approvalSection" class="row mt-3" style="{{ isset($salaryEdit) ? '' : 'display:none;' }}">
                        <div class="col-md-3 mb-3">
                            <label>Approved Days</label>
                            <input type="text" id="approval_days" name="approval_days"
                                class="form-control validate-numeric"
                                value="{{ $salaryEdit->approval_days ?? '' }}" readonly>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Month Salary</label>
                            <input type="text" id="month_salary" name="month_salary"
                                class="form-control validate-numeric"
                                value="{{ $salaryEdit->month_salary ?? '' }}" readonly>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Calculated Salary</label>
                            <input type="text" id="calculated_salary" name="calculated_salary"
                                class="form-control validate-numeric"
                                value="{{ $salaryEdit->calculated_salary ?? '' }}" readonly>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Approved Salary</label>
                            <input type="text" id="approved_salary" name="approved_salary"
                                class="form-control validate-numeric"
                                value="{{ $salaryEdit->approved_salary ?? '' }}">
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Remarks</label>
                            <textarea id="remarks" name="remarks" rows="1"
                                class="form-control">{{ $salaryEdit->remarks ?? '' }}</textarea>
                        </div>

                        <div class="col-12 text-center mt-3">
                            <button type="reset" class="btn btn-outline-dark btn-sm">Cancel</button>
                            <button type="submit" id="submitBtn"
                                class="btn btn-primary btn-sm btn-style">
                                {{ isset($salaryEdit->id) ? 'Update' : 'Save' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<div class="content">
    <div class="card first-card">
        <div class="card second-card mb-0">
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table table-hover customPersistTable fixed-header-table">
                        <thead class="thead-red">
                            <tr>
                                <th>Action</th>
                                <th>SN</th>
                                <th>Employee</th>
                                <th>Month</th>
                                <th>Approved Days</th>
                                <th>Month Salary</th>
                                <th>Calculated Salary</th>
                                <th>Approved Salary</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($salaryApprovals as $key => $salary)
                            <tr>
                                <td class="text-center">
                                    <a href="javascript:void(0);" class="edit-option"
                                        data-id="{{ $salary->id }}"
                                        data-url="{{ route('api.attendance.salarySlipEdit', ['id' => $salary->id]) }}">
                                        <i class="fa fa-edit text-warning"></i>
                                    </a>
                                    <a href="#" class="view-option" data-id="{{ $salary->id }}">
                                        <i class="fas fa-print text-primary"></i>
                                    </a>
                                </td>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $salary->userName->name ?? '' }}</td>
                                <td>{{ $salary->month }}</td>
                                <td>{{ $salary->approval_days }}</td>
                                <td>{{ $salary->month_salary }}</td>
                                <td>{{ $salary->calculated_salary }}</td>
                                <td>{{ $salary->approved_salary }}</td>
                                <td>{{ $salary->remarks }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('#employee_id').select2({
            placeholder: "Search Employee Name",
            allowClear: true,
            width: '100%'
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        const monthInput = document.getElementById('month');
        const today = new Date();
        const prevMonth = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 7);
        if (!monthInput.value) {
            monthInput.value = prevMonth;
        }
        monthInput.max = prevMonth;

        const searchBtn = document.getElementById('searchBtn');
        const approvalSection = document.getElementById('approvalSection');
        const form = document.getElementById('attendanceApprovalForm');
        const companyId = document.getElementById('company_id').value;

        searchBtn.addEventListener('click', async () => {
            const employee_id = document.getElementById('employee_id').value;
            const month = document.getElementById('month').value;

            if (!employee_id || !month) {
                Swal.fire({
                    title: 'Missing Fields!',
                    text: 'Please select both employee and month.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            const jwtToken = await fetchJwtToken();
            if (!jwtToken) {
                Swal.fire('Unauthorized', 'Token not found. Please log in again.', 'error');
                return;
            }

            const response = await fetch(`${API_BASE_URL}/attendance/check-approval?employee_id=${employee_id}&month=${month}&company_id=${companyId}`, {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (data.status === 'found') {
                approvalSection.style.display = 'flex';
                document.getElementById('approval_days').value = data.record.approval_days;

                if (data.userSalaryDetails) {
                    document.getElementById('month_salary').value = data.userSalaryDetails.salary ?? '';
                } else if (data.crewSalaryDetails) {
                    document.getElementById('month_salary').value = data.crewSalaryDetails.salary ?? '';
                }

                const approvalDays = parseInt(data.record.approval_days || 0);
                const monthSalary = parseFloat(document.getElementById('month_salary').value || 0);
                const [year, monthNum] = month.split('-');
                const totalDays = new Date(year, monthNum, 0).getDate();

                const calculatedSalary = (monthSalary / totalDays) * approvalDays;

                document.getElementById('calculated_salary').value = calculatedSalary.toFixed(2);
                document.getElementById('approved_salary').value = calculatedSalary.toFixed(2);
            } else {
                approvalSection.style.display = 'none';
                Swal.fire({
                    title: 'Not Found!',
                    text: 'Approval days for this month not found.',
                    icon: 'info',
                    confirmButtonText: 'OK'
                });
            }
        });

        // Edit handler
        document.querySelectorAll('.edit-option').forEach(btn => {
            btn.addEventListener('click', async function() {
                const url = this.dataset.url;
                const confirm = await Swal.fire({
                    title: 'Edit Salary Slip?',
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

        $(document).on('click', '.view-option', function(e) {
            e.preventDefault();
            let salaryId = $(this).data('id');

            window.location.href = '/api/salaryReport/' + salaryId;
        });

        // Submit handler
        form.addEventListener('submit', async e => {
            e.preventDefault();

            const formData = new FormData(form);
            formData.append('company_id', companyId);
            formData.append('user_id', document.getElementById('user_id').value);

            const recordId = document.getElementById('editId').value;
            const isUpdate = !!recordId;
            const apiUrl = isUpdate ?
                `${API_BASE_URL}/attendance/salary-approvalEdit/${recordId}` :
                `${API_BASE_URL}/attendance/salary-approval`;

            const confirm = await Swal.fire({
                title: isUpdate ? 'Update Salary Slip?' : 'Create Salary Slip?',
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
                location.href = "{{ route('api.attendance.salarySlip') }}";
            } else if (response.status === 409) {
                Swal.fire('Info', result.message, 'info');
            } else {
                Swal.fire('Error', result.message || 'Something went wrong', 'error');
            }
        });
    });
</script>

@endsection