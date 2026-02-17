<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http; // PENTING: Untuk nembak API Python
use Illuminate\Support\Facades\Log;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'division' => 'required',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            // 2. Simpan foto ke folder storage Laravel dulu
            $photoPath = $request->file('photo')->store('photos', 'public');
            
            // 3. Simpan data DRAFT ke Database (Embedding masih null)
            $employee = Employee::create([
                'name' => $request->name,
                'email' => $request->email,
                'division' => $request->division,
                'photo_path' => $photoPath,
                'face_embedding' => null, 
            ]);

            // 4. KIRIM FOTO KE PYTHON UNTUK DIPELAJARI (Training)
            // Kita baca file foto asli untuk dikirim via HTTP Request
            $photoFile = file_get_contents(storage_path('app/public/' . $photoPath));
            $photoName = basename($photoPath);

            $response = Http::attach(
                'file', $photoFile, $photoName
            )->post('http://127.0.0.1:5000/register_face', [
                'employee_id' => $employee->id
            ]);

            // 5. Cek Jawaban Python
            if ($response->successful()) {
                return redirect()->route('employees.index')
                    ->with('success', 'Pegawai berhasil didaftarkan & Wajah dikenali!');
            } else {
                // Jika Python gagal (misal: Wajah tidak jelas), kita batalkan simpan data
                $employee->delete();
                Storage::disk('public')->delete($photoPath);
                
                return back()->withErrors(['photo' => 'Gagal mengenali wajah: ' . $response->json()['error'] ?? 'Server Error']);
            }

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan sistem. Cek koneksi ke Python Service.']);
        }
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo_path) {
            Storage::disk('public')->delete($employee->photo_path);
        }
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Data pegawai dihapus.');
    }
}