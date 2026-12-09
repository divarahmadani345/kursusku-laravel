@extends('layouts.staff')

@section('title', 'Laporan Pendaftaran')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-success fw-bold small" style="letter-spacing: 1px;">STAFF ENROLLMENT REPORT</span>
            <h2 class="fw-bold mb-1">Laporan Pendaftaran</h2>
            <p class="text-muted small mb-0">Daftar peserta yang telah mendaftar ke kursus.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('export.enrollment.csv') }}" class="btn btn-outline-success btn-sm">Export CSV</a>
            <a href="{{ route('export.enrollment.pdf') }}" class="btn btn-outline-danger btn-sm">Export PDF</a>
            <a href="{{ route('enrollments.create') }}" class="btn btn-success fw-bold rounded-pill px-4">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pendaftaran
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabel Laporan -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light text-muted small">
                    <tr>
                        <th>NAMA PESERTA</th>
                        <th>KURSUS</th>
                        <th>TANGGAL MULAI</th>
                        <th>STATUS</th>
                        <th class="text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $e)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <!-- Avatar Inisial -->
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center fw-bold text-success" style="width: 40px; height: 40px;">
                                        {{ substr($e->participant->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $e->participant->name }}</h6>
                                        <small class="text-muted">{{ $e->participant->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $e->course->name }}</span><br>
                                <small class="text-muted">{{ $e->course->code }}</small>
                            </td>
                            <td>{{ $e->course->start_date->format('d/m/Y') }}</td>
                            <td>
                                @if($e->status === 'registered')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Registered</span>
                                @elseif($e->status === 'cancelled')
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Cancelled</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">{{ ucfirst($e->status) }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada data pendaftaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($enrollments->hasPages())
        <div class="mt-3">
            {{ $enrollments->links() }}
        </div>
    @endif
</div>
@endsection