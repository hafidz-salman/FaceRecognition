<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Profile Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center gap-6">
                        @if($employee->photo_path)
                            <img src="{{ asset('storage/' . $employee->photo_path) }}" alt="{{ $employee->name }}" 
                                class="h-24 w-24 rounded-full object-cover border-4 border-blue-500">
                        @else
                            <div class="h-24 w-24 rounded-full bg-gray-300"></div>
                        @endif
                        <div class="text-gray-900 dark:text-gray-100">
                            <h3 class="text-2xl font-bold">{{ $employee->name }}</h3>
                            <p class="text-gray-600 dark:text-gray-400">{{ $employee->email }}</p>
                            <p class="text-gray-600 dark:text-gray-400">Divisi: {{ $employee->division }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Action & Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900 dark:text-gray-100">
                        <div class="text-sm font-semibold text-gray-500">Status Hari Ini</div>
                        <div class="text-2xl font-bold mt-2">
                            @if($todayAttendance)
                                @if($todayAttendance->check_out)
                                    <span class="text-green-600">✓ Sudah Check-Out</span>
                                @else
                                    <span class="text-blue-600">Sedang Bekerja</span>
                                @endif
                            @else
                                <span class="text-red-600">Belum Absen</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900 dark:text-gray-100">
                        <div class="text-sm font-semibold text-gray-500">Total Hadir Bulan Ini</div>
                        <div class="text-3xl font-bold mt-2">{{ $totalPresent }} hari</div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900 dark:text-gray-100">
                        <div class="text-sm font-semibold text-gray-500">Terlambat Bulan Ini</div>
                        <div class="text-3xl font-bold mt-2 text-red-600">{{ $totalLate }} kali</div>
                    </div>
                </div>
            </div>

            <!-- Today's Attendance Detail -->
            @if($todayAttendance)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Absensi Hari Ini</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Check-In</p>
                            <p class="text-xl font-bold">{{ $todayAttendance->check_in->format('H:i:s') }}</p>
                            @if($todayAttendance->check_in->format('H:i') > '09:00')
                                <span class="text-xs bg-red-200 text-red-800 px-2 py-1 rounded">Terlambat</span>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Check-Out</p>
                            <p class="text-xl font-bold">
                                {{ $todayAttendance->check_out ? $todayAttendance->check_out->format('H:i:s') : '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Durasi Kerja</p>
                            <p class="text-xl font-bold text-blue-600">
                                {{ $todayAttendance->work_duration_formatted }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Attendance Button -->
            <div class="mb-6">
                <a href="{{ route('employee.attendance.index') }}" 
                    class="block w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-lg text-center text-xl">
                    📸 {{ $todayAttendance && !$todayAttendance->check_out ? 'Check-Out Sekarang' : 'Absen Sekarang' }}
                </a>
            </div>

            <!-- Attendance History -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Riwayat Absensi Bulan Ini</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Check In</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Check Out</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Durasi Kerja</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($monthlyAttendances as $attendance)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->check_in->format('d M Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->check_in->format('H:i') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $attendance->check_out ? $attendance->check_out->format('H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-semibold text-blue-600">
                                        {{ $attendance->work_duration_formatted }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($attendance->check_in->format('H:i') > '09:00')
                                            <span class="px-2 py-1 text-xs font-semibold rounded bg-red-200 text-red-800">Terlambat</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded bg-green-200 text-green-800">Tepat Waktu</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                        Belum ada riwayat absensi bulan ini
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
