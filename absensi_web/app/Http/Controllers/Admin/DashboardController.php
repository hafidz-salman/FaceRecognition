<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik untuk dashboard admin
        $totalEmployees = Employee::count();
        $totalAttendanceToday = Attendance::whereDate('check_in', Carbon::today())->count();
        $employeesWithFace = Employee::whereNotNull('face_embedding')->count();
        $employeesWithoutFace = Employee::whereNull('face_embedding')->count();
        
        // Absensi hari ini
        $todayAttendances = Attendance::with('employee')
            ->whereDate('check_in', Carbon::today())
            ->latest()
            ->get();
        
        // Recent employees
        $recentEmployees = Employee::latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalEmployees',
            'totalAttendanceToday',
            'employeesWithFace',
            'employeesWithoutFace',
            'todayAttendances',
            'recentEmployees'
        ));
    }
}
