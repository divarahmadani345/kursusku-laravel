@extends('layouts.staff')

@section('title', 'Data Peserta')

@section('content')
<div class="container py-4">
    
    <!-- Header: Judul dan Tombol Tambah -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Peserta</h2>
            <p class="text-muted mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        
        <!-- Tombol Tambah Peserta (Hanya untuk Admin & Operator) -->
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'operator')
            <a href="{{ route('participants.create') }}" class="btn btn-primary">
                + Tambah Peserta
            </a>
        @endif
    </div>

    <!-- Pesan Sukses/Error -->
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

    <!-- Tabel Data Peserta -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Foto Profil</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th class="text-center" style="width: 250px;">Aksi</th> <!-- Lebar kolom aksi ditambah -->
                    </tr>
                </thead>
                <tbody>
                    @forelse($participants as $index => $p)
                        <tr>
                            <!-- Nomor Urut -->
                            <td class="text-center">{{ $index + 1 }}</td>
                            
                            <!-- Foto Profil -->
                            <td>
                                @php
                                    // Deteksi otomatis jika path foto menyertakan folder ganda
                                    $fotoUrl = '';
                                    if ($p->photo) {
                                        if (str_starts_with($p->photo, 'participants/')) {
                                            $fotoUrl = asset('storage/' . $p->photo);
                                        } else {
                                            $fotoUrl = asset('storage/participants/' . $p->photo);
                                        }
                                    }
                                @endphp

                                @if($p->photo)
                                    <img src="{{ $fotoUrl }}" alt="Foto {{ $p->name }}" class="rounded-circle" style="width: 45px; height: 45px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    
                                    <!-- Avatar inisial cadangan -->
                                    <div class="rounded-circle bg-primary text-white d-none justify-content-center align-items-center fw-bold" style="width: 45px; height: 45px;">
                                        {{ strtoupper(substr($p->name, 0, 2)) }}
                                    </div>
                                @else
                                    <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center fw-bold" style="width: 45px; height: 45px;">
                                        {{ strtoupper(substr($p->name, 0, 2)) }}
                                    </div>
                                @endif
                            </td>
                            
                            <!-- Data Diri -->
                            <td class="fw-semibold">{{ $p->name }}</td>
                            <td>{{ $p->email }}</td>
                            <td>{{ $p->phone ?? '-' }}</td>
                            
                            <!-- Aksi (Detail, Edit & Hapus) -->
                            <td class="text-center">
                                <!-- 1. Tombol Detail (Warna Biru) - Semua Role Bisa -->
                                <a href="{{ route('participants.show', $p->id) }}" class="btn btn-sm btn-outline-info me-1">
                                    Detail
                                </a>

                                <!-- 2. Tombol Edit (Warna Kuning) - Semua Role Bisa -->
                                <a href="{{ route('participants.edit', $p->id) }}" class="btn btn-sm btn-outline-warning me-1">
                                    Edit
                                </a>

                                <!-- 3. Tombol Hapus (Warna Merah) - HANYA ADMIN -->
                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('participants.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peserta ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada data peserta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection