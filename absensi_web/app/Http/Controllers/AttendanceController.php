<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Menampilkan halaman webcam
    public function index()
    {
        return view('attendance');
    }

    // Memproses absensi dari webcam
    public function store(Request $request)
    {
        // 1. Validasi: Pastikan ada gambar dikirim
        $request->validate([
            'image' => 'required', // Ini string Base64 dari webcam
        ]);

        try {
            // 2. Decode Gambar Base64 dari Webcam
            $image = $request->image;  // format: "data:image/jpeg;base64,..."
            $image = str_replace('data:image/jpeg;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $imageName = 'attendance_' . time() . '.jpg';
            
            // Simpan sementara untuk dikirim ke Python
            Storage::disk('public')->put('temp/' . $imageName, base64_decode($image));
            $tempPath = storage_path('app/public/temp/' . $imageName);

            // 3. KIRIM KE PYTHON (Cek Wajah)
            $response = Http::attach(
                'file', file_get_contents($tempPath), $imageName
            )->post('http://127.0.0.1:5000/check_face');

            // Hapus file temp biar storage gak penuh
            unlink($tempPath);

            // 4. Cek Hasil Python
            $result = $response->json();

            if (isset($result['match']) && $result['match'] == true) {
                $employeeId = $result['employee']['id'];
                $employeeName = $result['employee']['name'];

                // 5. Logika Absen Masuk / Pulang
                // Cek apakah hari ini dia sudah absen masuk tapi belum pulang?
                $todayAttendance = Attendance::where('employee_id', $employeeId)
                    ->whereDate('created_at', Carbon::today())
                    ->whereNull('check_out')
                    ->first();

                if ($todayAttendance) {
                    // Update jadi Absen PULANG
                    $todayAttendance->update([
                        'check_out' => now(),
                        'photo_out' => $imageName // Simpan nama file bukti
                    ]);
                    // Simpan file bukti permanen
                    Storage::disk('public')->put('attendance/' . $imageName, base64_decode($image));
                    
                    return redirect('/')->with('success', "Halo $employeeName, Hati-hati di jalan! (Check-Out Berhasil)");
                } else {
                    // Buat Absen MASUK Baru
                    Attendance::create([
                        'employee_id' => $employeeId,
                        'check_in' => now(),
                        'photo_in' => $imageName,
                        // Lokasi bisa ditambahkan nanti via JS Geolocation
                    ]);
                    // Simpan file bukti permanen
                    Storage::disk('public')->put('attendance/' . $imageName, base64_decode($image));

                    return redirect('/')->with('success', "Selamat Pagi, $employeeName! (Check-In Berhasil)");
                }

            } else {
                return redirect('/')->with('error', 'Wajah tidak dikenali! Coba posisikan wajah lebih jelas.');
            }

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}