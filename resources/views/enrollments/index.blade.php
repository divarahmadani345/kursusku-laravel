@extends('layouts.app') {{-- Sesuaikan jika layout kamu bernama layouts.staff --}}

@section('title', 'Laporan Pendaftaran Kursus')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Laporan Pendaftaran Kursus</h2>
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">+ Tambah Pendaftaran</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Peserta</th>
                        <th>Kursus</th>
                        <th>Tanggal Mulai</th>
                        <th>Status</th>
                        <th class="text-center" style="width: 100px;">Aksi</th> <!-- Kolom Foto diganti Aksi -->
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enrollment)
                        <tr>
                            <!-- Menampilkan Nama Peserta -->
                            <td>{{ $enrollment->participant->name ?? 'Peserta Terhapus' }}</td>
                            
                            <!-- Menampilkan Nama Kursus -->
                            <td>{{ $enrollment->course->name ?? 'Kursus Terhapus' }}</td>
                            
                            <!-- Menampilkan Tanggal Mulai -->
                            <td>{{ $enrollment->course->start_date ?? '-' }}</td>
                            
                            <!-- Menampilkan Status -->
                            <td>
                                <span class="badge bg-success">{{ $enrollment->status ?? 'Registered' }}</span>
                            </td>
                            
                            <!-- Kolom Aksi dengan Tombol Detail -->
                            <td class="text-center">
                                <!-- Sesuaikan route detail dengan route yang kamu punya. 
                                     Jika belum ada route khusus, kita bisa arahkan ke detail peserta -->
                                <a href="{{ route('participants.show', $enrollment->participant_id) }}" class="btn btn-sm btn-outline-info">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection