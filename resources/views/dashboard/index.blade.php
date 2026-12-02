@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="mb-4">
        <span class="text-success fw-bold small" style="letter-spacing: 1px;">STAFF DASHBOARD</span>
        <h2 class="fw-bold mb-1">Halo, {{ Auth::user()->name }} 👋</h2>
        <p class="text-muted">Ringkasan data operasional KursusKu.</p>
    </div>

    <!-- Kartu Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Course</p>
                    <h3 class="fw-bold mb-0">{{ $totalCourses }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Course Open</p>
                    <h3 class="fw-bold mb-0">{{ $openCourses }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Participant</p>
                    <h3 class="fw-bold mb-0">{{ $totalParticipants }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Enrollment</p>
                    <h3 class="fw-bold mb-0">{{ $totalEnrollments }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri: Hak Akses -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="text-success fw-bold small" style="letter-spacing: 1px;">ROLE BASED ACCESS CONTROL</span>
                            <h5 class="fw-bold mb-0">Hak akses {{ ucfirst(Auth::user()->role) }}</h5>
                        </div>
                        {{-- Tombol ini hanya muncul jika role-nya admin --}}
                        @if(Auth::user()->role === 'admin')
                            <a href="#" class="btn btn-outline-success btn-sm rounded-pill px-3">Kelola Akun Staff</a>
                        @endif
                    </div>
                    
                    <table class="table table-borderless align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>FITUR</th>
                                <th class="text-center">ADMIN</th>
                                <th class="text-center">OPERATOR</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Lihat dashboard & data operasional</td>
                                <td class="text-center fw-bold">Ya</td>
                                <td class="text-center fw-bold">Ya</td>
                            </tr>
                            <tr>
                                <td>Tambah / edit Course & Participant</td>
                                <td class="text-center fw-bold">Ya</td>
                                <td class="text-center fw-bold">Ya</td>
                            </tr>
                            <tr>
                                <td>Tambah Enrollment</td>
                                <td class="text-center fw-bold">Ya</td>
                                <td class="text-center fw-bold">Ya</td>
                            </tr>
                            <tr>
                                <td>Delete Course & Participant</td>
                                <td class="text-center fw-bold">Ya</td>
                                <td class="text-center text-danger fw-bold">Tidak</td>
                            </tr>
                            <tr>
                                <td>Kelola akun Admin / Operator</td>
                                <td class="text-center fw-bold">Ya</td>
                                <td class="text-center text-danger fw-bold">Tidak</td>
                            </tr>
                            <tr>
                                <td>Edit profil & password sendiri</td>
                                <td class="text-center fw-bold">Ya</td>
                                <td class="text-center fw-bold">Ya</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Enrollment Terbaru -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Enrollment terbaru</h5>
                        <a href="{{ route('enrollments.index') }}" class="text-decoration-none small">Lihat semua</a>
                    </div>
                    
                    <div class="list-group list-group-flush">
                        @forelse($latestEnrollments as $e)
                            <div class="list-group-item px-0 py-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $e->participant->name }}</h6>
                                        <small class="text-muted">{{ $e->course->name }}</small>
                                    </div>
                                    <small class="text-muted">{{ $e->created_at->format('d/m/Y') }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center py-4">Belum ada enrollment.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection