<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $employee = auth()->user()->employee;
        
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Anda belum terhubung dengan data pegawai.');
        }

        // Status absensi hari ini
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('check_in', Carbon::today())
            ->first();

        // Riwayat absensi bulan ini
        $monthlyAttendances = Attendance::where('employee_id', $employee->id)
            ->whereMonth('check_in', now()->month)
            ->whereYear('check_in', now()->year)
            ->orderBy('check_in', 'desc')
            ->get();

        // Statistik bulan ini
        $totalPresent = $monthlyAttendances->count();
        $totalLate = $monthlyAttendances->filter(function($att) {
            return $att->check_in && $att->check_in->format('H:i') > '09:00';
        })->count();

        return view('employee.dashboard', compact(
            'employee',
            'todayAttendance',
            'monthlyAttendances',
            'totalPresent',
            'totalLate'
        ));
    }
}
