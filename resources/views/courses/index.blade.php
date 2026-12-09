@extends('layouts.staff')

@section('title', 'Kelola Kursus')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="mb-4">
        <span class="text-success fw-bold small" style="letter-spacing: 1px;">STAFF COURSE MANAGEMENT</span>
        <h2 class="fw-bold mb-1">Kelola Course</h2>
        <p class="text-muted small">Admin dan Operator dapat menggunakan fitur ini. Aksi delete hanya tersedia untuk Admin.</p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <!-- Form Search & Filter -->
            <form method="GET" action="{{ route('courses.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-bold">Cari course</label>
                    <input type="search" name="q" value="{{ $search ?? '' }}" class="form-control" placeholder="Contoh: PHP, Laravel, SQL">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua status</option>
                        <option value="open" @selected(($status ?? '') === 'open')>Open</option>
                        <option value="closed" @selected(($status ?? '') === 'closed')>Closed</option>
                        <option value="draft" @selected(($status ?? '') === 'draft')>Draft</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-success px-4">Cari</button>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
            <small class="text-muted d-block mt-2">Pencarian tetap berfungsi tanpa JavaScript (live search hanya enhancement).</small>
        </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="{{ route('export.course.csv') }}" class="btn btn-outline-success btn-sm">Export CSV</a>
        <a href="{{ route('export.course.pdf') }}" class="btn btn-outline-danger btn-sm">Export PDF</a>
        <a href="{{ route('courses.create') }}" class="btn btn-success fw-bold rounded-pill px-4">Tambah Course</a>
    </div>

    <!-- Tabel Kursus -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light text-muted small">
                    <tr>
                        <th>COURSE</th>
                        <th>STATUS</th>
                        <th>BIAYA</th>
                        <th>KUOTA</th>
                        <th>TANGGAL MULAI</th>
                        <th class="text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-book text-success"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $course->name }}</h6>
                                        <small class="text-muted">{{ $course->code }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($course->status === 'open')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Open</span>
                                @elseif($course->status === 'closed')
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Closed</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">Draft</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                            <td>{{ $course->quota }}</td>
                            <td>{{ $course->start_date->format('d/m/Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                
                                {{-- Tombol Hapus HANYA untuk Admin --}}
                                @if(Auth::user()->role === 'admin')
                                    <form method="POST" action="{{ route('courses.destroy', $course) }}" class="d-inline" onsubmit="return confirm('Hapus kursus ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada kursus yang sesuai pencarian/filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $courses->links() }}
    </div>
</div>
@endsection