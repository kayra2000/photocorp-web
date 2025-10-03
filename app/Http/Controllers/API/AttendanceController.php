<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Attendance;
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

        $user = 12; // login user (yaha actual login user id use karo)
        $month = $request->get('month', date('Y-m'));
        $daysInMonth = Carbon::parse($month . '-01')->daysInMonth;

        $attendanceData = Attendance::with('userName')
            ->where('company_id', $company_id)
            ->where('user_id', $user)
            ->whereMonth('attendance_date', Carbon::parse($month)->month)
            ->whereYear('attendance_date', Carbon::parse($month)->year)
            ->get()
            ->keyBy('attendance_date');

        return view('api.attendance.index', compact(
            'company_id',
            'breadcrumbTitle',
            'user',
            'attendanceData',
            'month',
            'daysInMonth'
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

        return view('api.attendance.show', compact(
            'company_id',
            'breadcrumbTitle',
            'employees',
            'attendanceRecords',
            'month',
            'daysInMonth'
        ));
    }
}
