<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class EmployeeManagementController extends Controller
{
    public function index()
    {
        $employees = Employee::with('user')->latest()->get();
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'division' => 'required',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'create_account' => 'nullable|boolean',
            'password' => 'required_if:create_account,1|min:8',
        ]);

        try {
            $photoPath = $request->file('photo')->store('photos', 'public');
            
            $employee = Employee::create([
                'name' => $request->name,
                'email' => $request->email,
                'division' => $request->division,
                'photo_path' => $photoPath,
                'face_embedding' => null,
            ]);

            // Register face
            $photoFile = file_get_contents(storage_path('app/public/' . $photoPath));
            $photoName = basename($photoPath);

            $response = Http::attach(
                'file', $photoFile, $photoName
            )->post('http://127.0.0.1:5000/register_face', [
                'employee_id' => $employee->id
            ]);

            if (!$response->successful()) {
                $employee->delete();
                Storage::disk('public')->delete($photoPath);
                return back()->withErrors(['photo' => 'Gagal mengenali wajah: ' . ($response->json()['error'] ?? 'Server Error')]);
            }

            // Create user account if requested
            if ($request->create_account) {
                User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'employee',
                    'employee_id' => $employee->id,
                ]);
            }

            return redirect()->route('admin.employees.index')
                ->with('success', 'Pegawai berhasil didaftarkan!');

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan sistem.']);
        }
    }

    public function destroy(Employee $employee)
    {
        if ($employee->user) {
            $employee->user->delete();
        }
        
        if ($employee->photo_path) {
            Storage::disk('public')->delete($employee->photo_path);
        }
        $employee->delete();

        return redirect()->route('admin.employees.index')
            ->with('success', 'Data pegawai dihapus.');
    }

    public function reports()
    {
        $employees = Employee::with(['attendances' => function($query) {
            $query->whereMonth('check_in', now()->month)
                  ->whereYear('check_in', now()->year);
        }])->get();

        return view('admin.reports', compact('employees'));
    }
}
