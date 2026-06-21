<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        return view('employee.attendance');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required',
        ]);

        try {
            $employee = auth()->user()->employee;
            
            if (!$employee) {
                return redirect()->back()->with('error', 'Anda belum terhubung dengan data pegawai.');
            }

            $image = $request->image;
            $image = str_replace('data:image/jpeg;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $imageName = 'attendance_' . time() . '.jpg';
            
            Storage::disk('public')->put('temp/' . $imageName, base64_decode($image));
            $tempPath = storage_path('app/public/temp/' . $imageName);

            $response = Http::attach(
                'file', file_get_contents($tempPath), $imageName
            )->post('http://127.0.0.1:5000/check_face');

            unlink($tempPath);

            $result = $response->json();

            if (isset($result['match']) && $result['match'] == true) {
                $employeeId = $result['employee']['id'];
                
                // Verifikasi bahwa wajah yang terdeteksi adalah milik user yang login
                if ($employeeId != $employee->id) {
                    return redirect()->back()->with('error', 'Wajah yang terdeteksi bukan milik Anda!');
                }

                $todayAttendance = Attendance::where('employee_id', $employeeId)
                    ->whereDate('created_at', Carbon::today())
                    ->whereNull('check_out')
                    ->first();

                if ($todayAttendance) {
                    $todayAttendance->update([
                        'check_out' => now(),
                        'photo_out' => $imageName
                    ]);
                    Storage::disk('public')->put('attendance/' . $imageName, base64_decode($image));
                    
                    return redirect()->route('employee.dashboard')->with('success', 'Check-Out Berhasil! Hati-hati di jalan.');
                } else {
                    Attendance::create([
                        'employee_id' => $employeeId,
                        'check_in' => now(),
                        'photo_in' => $imageName,
                    ]);
                    Storage::disk('public')->put('attendance/' . $imageName, base64_decode($image));

                    return redirect()->route('employee.dashboard')->with('success', 'Check-In Berhasil! Selamat bekerja.');
                }
            } else {
                return redirect()->back()->with('error', 'Wajah tidak dikenali! Coba posisikan wajah lebih jelas.');
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}
