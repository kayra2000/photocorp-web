<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Illuminate\Support\Facades\DB;
use App\Models\Attendance;
use App\Models\AttendanceApproval;
use App\Models\AttendanceApprovalLogs;
use App\Models\User;
use App\Models\EmployeeDetails;
use App\Models\SalarySlip;
use App\Models\SalarySlipLogs;
use App\Models\Holiday;
use App\Models\Crew;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id'      => 'required',
            'user_id'         => 'required',
            'attendance_date' => 'required|date',
            'att_time'        => 'nullable',
        ]);

        $today = date('Y-m-d');
        if ($request->attendance_date !== $today) {
            return response()->json(['message' => 'You can only mark attendance for today'], 422);
        }

        $attendance = Attendance::where('company_id', $request->company_id)
            ->where('user_id', $request->user_id)
            ->where('attendance_date', $request->attendance_date)
            ->first();

        if ($attendance) {
            $attendance->update([
                'end_time'       => $request->att_time,
                'attendance_type' => 'P',
                'status'         => 1,
                'created_by'     => Auth::user()->id,
            ]);
        } else {
            Attendance::create([
                'company_id'      => $request->company_id,
                'user_id'         => $request->user_id,
                'attendance_date' => $request->attendance_date,
                'att_time'        => $request->att_time,
                'attendance_type' => 'P',
                'status'          => 1,
                'created_by'      => Auth::user()->id,
            ]);
        }

        return response()->json(['message' => 'Attendance marked as Present']);
    }

    public function leaveHolidayExclStore(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'holiday_file' => 'required|file|mimes:xls,xlsx|max:2048',
        ]);

        $file = $request->file('holiday_file');
        $rows = Excel::toArray([], $file);
        $dataInserted = 0;

        foreach ($rows[0] as $index => $row) {

            if ($index === 0) continue;

            if (empty($row[0]) || empty($row[1])) continue;

            $title = trim($row[0]);

            try {
                if (is_numeric($row[1])) {
                    $date = ExcelDate::excelToDateTimeObject($row[1])->format('Y-m-d');
                } else {
                    $date = Carbon::parse($row[1])->format('Y-m-d');
                }
            } catch (\Exception $e) {
                Log::error("Invalid date at row $index: " . $row[1]);
                continue;
            }

            Log::info("Inserting Holiday:", ['title' => $title, 'date' => $date]);

            $holiday = Holiday::firstOrCreate(
                [
                    'company_id' => $request->company_id,
                    'date' => $date,
                ],
                [
                    'holiday_title' => $title,
                    'leave_type' => 'HL',
                    'created_by' => Auth::id() ?? 1,
                ]
            );

            if ($holiday->wasRecentlyCreated) {
                $dataInserted++;
            }
        }

        return response()->json(['message' => "$dataInserted Holidays Uploaded Successfully"]);
    }
    // Weekly Leave
    public function leaveHolidayStore(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'selected_days' => 'required',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000',
        ]);

        $company_id = $request->company_id;
        $selected_days = explode(',', $request->selected_days);
        $year = $request->year;
        $month = $request->month;

        $startDate = Carbon::create($year, $month, 1);
        $today = Carbon::today();

        if ($today->greaterThan($startDate)) {
            $startDate = $today->copy();
        }

        $endOfYear = Carbon::create($year, 12, 31);
        $dataInserted = 0;

        $dayMap = [
            'Sun' => 'Sunday',
            'Mon' => 'Monday',
            'Tue' => 'Tuesday',
            'Wed' => 'Wednesday',
            'Thu' => 'Thursday',
            'Fri' => 'Friday',
            'Sat' => 'Saturday',
        ];

        foreach ($selected_days as $dayInput) {
            $dayInput = trim($dayInput);
            $dayName = $dayMap[$dayInput] ?? $dayInput;

            $date = $startDate->copy();
            while ($date->lessThanOrEqualTo($endOfYear)) {
                if ($date->englishDayOfWeek === $dayName) {
                    Holiday::firstOrCreate(
                        [
                            'company_id' => $company_id,
                            'date' => $date->toDateString(),
                        ],
                        [
                            'holiday_title' => 'Weekly Leave',
                            'leave_type' => 'WL',
                            'created_by' => Auth::id(),
                        ]
                    );
                    $dataInserted++;
                }
                $date->addDay();
            }
        }

        return response()->json(['message' => "$dataInserted Weekly Holidays Added Successfully"]);
    }


    public function getAttendance(Request $request)
    {
        $company_id = $request->company_id;
        $user_id = $request->user_id;
        $month = $request->month;

        $startDate = $month . '-01';
        $endDate = Carbon::parse($startDate)->endOfMonth()->format('Y-m-d');

        $employees = User::where('company_id', $company_id)
            ->where('id', $user_id)
            ->first();

        $attendance = Attendance::where('company_id', $company_id)
            ->where('user_id', $user_id)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->select('attendance_date', 'attendance_type', 'att_time', 'end_time')
            ->get()
            ->keyBy('attendance_date');

        // Fetch holidays
        $holidays = DB::table('holiday')
            ->where('company_id', $company_id)
            ->whereBetween('date', [$startDate, $endDate])
            ->select('date', 'leave_type', 'holiday_title')
            ->get()
            ->keyBy('date');

        $result = [];
        $daysInMonth = Carbon::parse($startDate)->daysInMonth;

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = Carbon::parse($startDate)->format('Y-m-') . str_pad($d, 2, '0', STR_PAD_LEFT);

            $record = (object) [
                'attendance_date' => $date,
                'attendance_type' => $attendance[$date]->attendance_type ?? null,
                'att_time' => $attendance[$date]->att_time ?? null,
                'end_time' => $attendance[$date]->end_time ?? null,
                'leave_type' => $holidays[$date]->leave_type ?? null,
                'holiday_title' => $holidays[$date]->holiday_title ?? null,
                'user_name' => $employees->name ?? null,
            ];

            $result[] = $record;
        }

        return response()->json([
            'status' => true,
            'data' => $result
        ]);
    }

    public function getAttendanceRecord(Request $request)
    {
        $company_id = $request->company_id;
        $month = $request->month;

        $startDate = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d');
        $endDate   = Carbon::parse($month . '-01')->endOfMonth()->format('Y-m-d');

        $employees = User::where('company_id', $company_id)->get();

        $records = Attendance::where('company_id', $company_id)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->get()
            ->groupBy('user_id');

        $holidays = DB::table('holiday')
            ->where('company_id', $company_id)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->keyBy('date');

        $data = [];
        foreach ($employees as $emp) {
            $empRecords = $records[$emp->id] ?? collect();
            $data[] = [
                'user_id'   => $emp->id,
                'user_name' => $emp->name,
                'records'   => $empRecords->map(fn($rec) => [
                    'attendance_date' => $rec->attendance_date,
                    'attendance_type' => $rec->attendance_type,
                    'att_time' => $rec->att_time,
                    'end_time' => $rec->end_time,
                ])->values()
            ];
        }

        return response()->json([
            'status' => true,
            'data'   => $data,
            'holidays' => $holidays
        ]);
    }


     public function attendanceAdd(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'employee_id' => 'required',
            'from_date' => 'required|date',
            'att_time' => 'required',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'end_time' => 'required|after_or_equal:att_time',
            'attendance_type' => 'required'
        ]);

        $company_id = $request->company_id;
        $employee_id = $request->employee_id;
        $from_date = Carbon::parse($request->from_date);
        $attendance_type = $request->attendance_type;
        $created_by = Auth::id();

        if (empty($request->to_date)) {
            $attendance = Attendance::where('company_id', $company_id)
                ->where('user_id', $employee_id)
                ->where('attendance_date', $from_date->format('Y-m-d'))
                ->first();

            if ($attendance) {
                $attendance->update([
                    'att_time' => $request->att_time,
                    'end_time' => $request->end_time,
                    'attendance_type' => $attendance_type,
                    'created_by' => $created_by
                ]);
            } else {
                Attendance::create([
                    'company_id' => $company_id,
                    'user_id' => $employee_id,
                    'attendance_date' => $from_date->format('Y-m-d'),
                    'att_time' => $request->att_time,
                    'end_time' => $request->end_time,
                    'attendance_type' => $attendance_type,
                    'created_by' => $created_by
                ]);
            }
        } else {
            $to_date = Carbon::parse($request->to_date);

            $period = new \DatePeriod(
                $from_date,
                new \DateInterval('P1D'),
                $to_date->copy()->addDay()
            );

            foreach ($period as $date) {
                $attendance = Attendance::where('company_id', $company_id)
                    ->where('user_id', $employee_id)
                    ->where('attendance_date', $date->format('Y-m-d'))
                    ->first();

                if ($attendance) {
                    $attendance->update([
                        'att_time' => $request->att_time,
                        'end_time' => $request->end_time,
                        'attendance_type' => $attendance_type,
                        'created_by' => $created_by
                    ]);
                } else {
                    Attendance::create([
                        'company_id' => $company_id,
                        'user_id' => $employee_id,
                        'attendance_date' => $date->format('Y-m-d'),
                        'att_time' => $request->att_time,
                        'end_time' => $request->end_time,
                        'attendance_type' => $attendance_type,
                        'created_by' => $created_by
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Attendance saved successfully!'
        ]);
    }
    public function attendanceGetApp(Request $request)
    {
        $company_id = $request->company_id;
        $employee_id = $request->employee_id;
        $month = $request->month;

        if (!$company_id || !$employee_id || !$month) {
            return response()->json([
                'status' => false,
                'message' => 'Missing required fields.'
            ]);
        }

        $startDate = $month . '-01';
        $endDate   = Carbon::parse($startDate)->endOfMonth()->format('Y-m-d');

        $presentDays = Attendance::where('company_id', $company_id)
            ->where('user_id', $employee_id)->where('attendance_type', 'P')
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->count();

        return response()->json([
            'status' => true,
            'present_days' => $presentDays
        ]);
    }

    public function attendanceAppStore(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'employee_id' => 'required',
            'month' => 'required',
            'present_days' => 'required|numeric',
            'approval_days' => 'required|numeric',
        ]);

        $existing = AttendanceApproval::where('company_id', $request->company_id)
            ->where('employee_id', $request->employee_id)
            ->where('month', $request->month)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance for this month is already approved!'
            ], 409);
        }

        AttendanceApproval::create([
            'company_id' => $request->company_id,
            'user_id' => $request->employee_id,
            'employee_id' => $request->employee_id,
            'month' => $request->month,
            'present_days' => $request->present_days,
            'approval_days' => $request->approval_days,
            'remarks' => $request->remarks,
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Attendance approved successfully!'
        ]);
    }
    public function attendanceAppEdit(Request $request, $id)
    {
        $request->validate([
            'company_id' => 'required',
            'employee_id' => 'required',
            'month' => 'required',
            'present_days' => 'required|numeric',
            'approval_days' => 'required|numeric',
        ]);

        $attendance = AttendanceApproval::find($id);

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found!'
            ], 404);
        }

        $logData = $attendance->toArray();
        $logData['attendance_approval_id'] = $attendance->id;
        $logData['updated_by'] = Auth::id();
        $logData['updated_at'] = now();
        $logData['created_at'] = now();

        AttendanceApprovalLogs::create($logData);

        $attendance->update([
            'present_days' => $request->present_days,
            'approval_days' => $request->approval_days,
            'remarks' => $request->remarks,
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Attendance updated successfully!'
        ]);
    }

    public function checkApproval(Request $request)
    {
        $employee_id = $request->employee_id;
        $month = $request->month;
        $company_id = $request->company_id;

        $record = AttendanceApproval::where('employee_id', $employee_id)
            ->where('month', $month)
            ->where('company_id', $company_id)
            ->first();

        if (!$record) {
            return response()->json([
                'status' => 'not_found'
            ]);
        }

        $userDetails = User::where('id', $record->employee_id)
            ->where('company_id', $company_id)
            ->first();
        $userRoleID = $userDetails->role_master_id;

        $userSalaryDetails = null;
        $crewSalaryDetails = null;

        if ($userDetails->role == 'user') {
            $userSalaryDetails = DB::table('employee_details')
                ->where('id', $userRoleID)
                ->where('company_id', $company_id)
                ->first();
        } elseif ($userDetails->role == 'crew') {
            $crewSalaryDetails = DB::table('master_crews')->where('id', $userRoleID)
                ->where('crew_type', 'Salaried')
                ->where('company_id', $company_id)
                ->first();
        }

        return response()->json([
            'status' => 'found',
            'record' => $record,
            'userDetails' => $userDetails,
            'userSalaryDetails' => $userSalaryDetails,
            'crewSalaryDetails' => $crewSalaryDetails,
        ]);
    }

    public function saveApproval(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'employee_id' => 'required',
            'month' => 'required',
            'approval_days' => 'required|numeric',
        ]);

        $exists = SalarySlip::where('company_id', $request->company_id)
            ->where('employee_id', $request->employee_id)
            ->where('month', $request->month)
            ->first();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Salary slip for this month already exists!'
            ], 409);
        }

        SalarySlip::create([
            'company_id' => $request->company_id,
            'employee_id' => $request->employee_id,
            'month' => $request->month,
            'approval_days' => $request->approval_days,
            'month_salary' => $request->month_salary,
            'calculated_salary' => $request->calculated_salary,
            'approved_salary' => $request->approved_salary,
            'remarks' => $request->remarks,
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Salary slip created successfully!'
        ]);
    }

    public function editApproval(Request $request, $id)
    {
        $request->validate([
            'company_id' => 'required',
            'employee_id' => 'required',
            'month' => 'required',
            'approval_days' => 'required|numeric',
        ]);

        $attendance = SalarySlip::find($id);

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found!'
            ], 404);
        }

        // Log the previous data
        $logData = $attendance->toArray();
        $logData['salary_slip_id'] = $attendance->id;
        $logData['updated_by'] = Auth::id();
        $logData['created_at'] = now();
        $logData['updated_at'] = now();

        SalarySlipLogs::create($logData);

        // Update record
        $attendance->update([
            'approval_days' => $request->approval_days,
            'month_salary' => $request->month_salary,
            'calculated_salary' => $request->calculated_salary,
            'approved_salary' => $request->approved_salary,
            'remarks' => $request->remarks,
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Salary slip updated successfully!'
        ]);
    }
}
