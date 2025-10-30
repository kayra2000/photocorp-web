<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Exports\HolidayExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\User;
use App\Models\Attendance;
use App\Models\AttendanceApproval;
use App\Models\SalarySlip;
use App\Models\EmployeeDetails;
use App\Models\CompanyMaster;
use App\Models\SalarySlipLogs;
use App\Models\Holiday;
use App\Models\Crew;
use Carbon\Carbon;


class AttendanceController extends BaseApiController
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }

   public function index(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'My Attendance';

        $user = session('user_id');
        $month = $request->get('month', date('Y-m'));
        $daysInMonth = Carbon::parse($month . '-01')->daysInMonth;

        $employees = User::where('company_id', $company_id)->where('id', $user)->first();

        $attendanceData = DB::table('attendances')
            ->where('company_id', $company_id)
            ->where('user_id', $user)
            ->whereMonth('attendance_date', Carbon::parse($month)->month)
            ->whereYear('attendance_date', Carbon::parse($month)->year)
            ->get()
            ->keyBy('attendance_date');

        // dd($attendanceData);

        $holidays = DB::table('holiday')
            ->where('company_id', $company_id)
            ->whereMonth('date', Carbon::parse($month)->month)
            ->whereYear('date', Carbon::parse($month)->year)
            ->get()
            ->keyBy('date');

        foreach ($holidays as $date => $holiday) {
            if (!isset($attendanceData[$date])) {
                $attendanceData[$date] = (object)[
                    'attendance_date' => $date,
                    'attendance_type' => null,
                    'leave_type' => $holiday->leave_type,
                    'holiday_title' => $holiday->holiday_title,
                ];
            } else {
                $attendanceData[$date]->leave_type = $holiday->leave_type;
                $attendanceData[$date]->holiday_title = $holiday->holiday_title;
            }
        }

        return view('api.attendance.index', compact(
            'company_id',
            'breadcrumbTitle',
            'user',
            'attendanceData',
            'month',
            'daysInMonth',
            'employees'
        ));
    }

    public function holidayPage(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Yearly Holiday Calendar';

        $holidays = Holiday::where('company_id', $company_id)
            ->orderBy('date', 'asc')
            ->get();

        return view('api.attendance.leave', compact('company_id', 'breadcrumbTitle', 'holidays'));
    }

    public function downloadHolidayReport($company_id)
    {
        $fileName = 'Holiday_Report_' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new HolidayExport($company_id), $fileName);
    }
    public function attendanceApproval(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Attendance Approval';

        $user = session('user_id');
        $month = $request->get('month', date('Y-m'));
        $daysInMonth = Carbon::parse($month . '-01')->daysInMonth;

        $employees = User::where('company_id', $company_id)->get();
        $attendanceApprovals = AttendanceApproval::with('userName')
            ->where('company_id', $company_id)
            ->get();
        $attendanceEdit = AttendanceApproval::where('id', $id)
            ->where('company_id', $company_id)
            ->first();
        // dd($attendanceEdit);

        return view('api.attendance.attendanceApproval', compact(
            'company_id',
            'breadcrumbTitle',
            'user',
            'employees',
            'attendanceApprovals',
            'attendanceEdit'
        ));
    }
   public function report(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Attendance Report';

        $month = $request->get('month', date('Y-m'));
        $daysInMonth = Carbon::parse($month . '-01')->daysInMonth;

        $employees = User::where('company_id', $company_id)->get();

        $attendanceRecords = Attendance::where('company_id', $company_id)
            ->whereMonth('attendance_date', Carbon::parse($month)->month)
            ->whereYear('attendance_date', Carbon::parse($month)->year)
            ->get()
            ->groupBy('user_id');

            // dd($attendanceRecords);


        // Strictly current month holidays
        $startDate = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d');
        $endDate   = Carbon::parse($month . '-01')->endOfMonth()->format('Y-m-d');

        $holidays = DB::table('holiday')
            ->where('company_id', $company_id)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->keyBy('date');

        return view('api.attendance.show', compact(
            'company_id',
            'breadcrumbTitle',
            'employees',
            'attendanceRecords',
            'holidays',
            'month',
            'daysInMonth'
        ));
    }
    public function salarySlip(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Create Salary Slip';

        $user = session('user_id');
        $month = $request->get('month', date('Y-m'));
        $daysInMonth = Carbon::parse($month . '-01')->daysInMonth;

        $employees = User::where('company_id', $company_id)->get();
        $salaryApprovals = SalarySlip::with('userName')
            ->where('company_id', $company_id)
            ->get();
        $salaryEdit = SalarySlip::where('id', $id)
            ->where('company_id', $company_id)
            ->first();
        // dd($salaryEdit);

        return view('api.attendance.salarySlip', compact(
            'company_id',
            'breadcrumbTitle',
            'user',
            'employees',
            'salaryApprovals',
            'salaryEdit'
        ));
    }
    public function salaryReportsView(Request $request, $id = null)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'Create Salary Receipt';
        $company_id = session('company_id');
        $studioName = CompanyMaster::where('id', $company_id)->where('status', 1)->first();
        $getSalaryDetails = $this->getSalaryDetails($id);

        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        return view('api.attendance.salaryReports', compact('breadcrumbTitle', 'baseUrl', 'studioName', 'getSalaryDetails'));
    }
    public function getSalaryDetails($id)
    {
        $company_id = session('company_id');

        $record = SalarySlip::where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$record) {
            return [
                'status' => 'not_found'
            ];
        }

        $userDetails = User::where('id', $record->employee_id)
            ->where('company_id', $company_id)
            ->first();


        $userRoleID = $userDetails->role_master_id ?? null;

        $userSalaryDetails = null;
        $crewSalaryDetails = null;

        if ($userDetails->role == 'user') {
            $userSalaryDetails = DB::table('employee_details')
                ->where('id', $userRoleID)
                ->where('company_id', $company_id)
                ->first();
        } elseif ($userDetails->role == 'crew') {
            $crewSalaryDetails = DB::table('master_crews')
                ->where('id', $userRoleID)
                ->where('crew_type', 'Salaried')
                ->where('company_id', $company_id)
                ->first();
        }

        return [
            'status' => 'found',
            'record' => $record,
            'userDetails' => $userDetails,
            'userSalaryDetails' => $userSalaryDetails,
            'crewSalaryDetails' => $crewSalaryDetails,
        ];
    }
}
