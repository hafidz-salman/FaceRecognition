@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Daftar Pegawai</h2>
        <p class="text-muted">Kelola data wajah dan informasi pegawai</p>
    </div>
    <a href="{{ route('employees.create') }}" class="btn btn-primary shadow-sm px-4 py-2">
        <i class="bi bi-person-plus-fill me-2"></i>Tambah Pegawai
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase text-secondary small fw-bold">Pegawai</th>
                        <th class="py-3 text-uppercase text-secondary small fw-bold">Divisi</th>
                        <th class="py-3 text-uppercase text-secondary small fw-bold">Email</th>
                        <th class="pe-4 py-3 text-end text-uppercase text-secondary small fw-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                <div class="position-relative">
                                    @if($employee->photo_path)
                                        <img src="{{ asset('storage/' . $employee->photo_path) }}" 
                                             class="rounded-circle border border-2 border-white shadow-sm" 
                                             width="48" height="48" 
                                             style="object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" 
                                             style="width: 48px; height: 48px;">
                                            <i class="bi bi-person-fill fs-5"></i>
                                        </div>
                                    @endif
                                    
                                    <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-light rounded-circle">
                                        <span class="visually-hidden">New alerts</span>
                                    </span>
                                </div>
                                
                                <div class="ms-3">
                                    <h6 class="mb-0 fw-bold text-dark">{{ $employee->name }}</h6>
                                    <small class="text-muted">ID: #{{ $employee->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $colors = [
                                    'IT' => 'bg-info text-dark',
                                    'HRD' => 'bg-warning text-dark',
                                    'Finance' => 'bg-success',
                                    'Marketing' => 'bg-danger'
                                ];
                                $badgeClass = $colors[$employee->division] ?? 'bg-secondary';
                            @endphp
                            <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2 fw-normal">
                                {{ $employee->division }}
                            </span>
                        </td>
                        <td class="text-muted">{{ $employee->email }}</td>
                        <td class="pe-4 text-end">
                            <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-outline-danger btn-sm border-0" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini? Wajah akan dihapus dari sistem.')"
                                        title="Hapus Pegawai">
                                    <i class="bi bi-trash-fill fs-6"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                <h6>Belum ada data pegawai.</h6>
                                <p class="small">Silakan tambahkan pegawai baru.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 text-center text-muted small">
    &copy; {{ date('Y') }} Sistem Absensi Wajah Berbasis AI
</div>
@endsection