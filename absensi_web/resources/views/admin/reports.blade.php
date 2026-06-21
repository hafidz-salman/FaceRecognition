<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Laporan Absensi Bulan Ini') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Rekap Absensi {{ now()->format('F Y') }}</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Divisi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Total Hadir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Total Jam Kerja</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Rata-rata/Hari</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($employees as $employee)
                                @php
                                    $totalMinutes = $employee->attendances->sum('work_duration_in_minutes');
                                    $totalHours = floor($totalMinutes / 60);
                                    $totalMins = $totalMinutes % 60;
                                    $totalDays = $employee->attendances->where('check_out', '!=', null)->count();
                                    $avgMinutes = $totalDays > 0 ? $totalMinutes / $totalDays : 0;
                                    $avgHours = floor($avgMinutes / 60);
                                    $avgMins = round($avgMinutes % 60);
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $employee->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $employee->division }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $employee->attendances->count() }} hari</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-semibold">
                                        @if($totalMinutes > 0)
                                            {{ $totalHours }} jam {{ $totalMins }} menit
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($totalDays > 0)
                                            {{ $avgHours }} jam {{ $avgMins }} menit
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Detail per employee -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold mb-4">Detail Absensi Per Pegawai</h3>
                        @foreach($employees as $employee)
                            @if($employee->attendances->count() > 0)
                            <div class="mb-6 border border-gray-300 dark:border-gray-600 rounded-lg p-4">
                                <h4 class="font-semibold text-md mb-3">{{ $employee->name }} - {{ $employee->division }}</h4>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-sm">
                                        <thead>
                                            <tr class="bg-gray-100 dark:bg-gray-700">
                                                <th class="px-4 py-2 text-left">Tanggal</th>
                                                <th class="px-4 py-2 text-left">Check In</th>
                                                <th class="px-4 py-2 text-left">Check Out</th>
                                                <th class="px-4 py-2 text-left">Durasi Kerja</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($employee->attendances as $att)
                                            <tr class="border-t border-gray-200 dark:border-gray-600">
                                                <td class="px-4 py-2">{{ $att->check_in->format('d/m/Y') }}</td>
                                                <td class="px-4 py-2">{{ $att->check_in->format('H:i') }}</td>
                                                <td class="px-4 py-2">{{ $att->check_out ? $att->check_out->format('H:i') : '-' }}</td>
                                                <td class="px-4 py-2 font-semibold">{{ $att->work_duration_formatted }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
