@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Profil Saya</h4>
        <p class="text-muted">Perbarui identitas, kontak, email login, dan password Anda.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <!-- Kolom Kiri: Identitas & Kontak -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Identitas & Kontak</h5>
                    <p class="text-muted small mb-4">Role tidak dapat diubah dari halaman profil publik.</p>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Login</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nomor HP</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Jabatan</label>
                                <input type="text" class="form-control" value="Administrator Sistem" disabled readonly>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Instansi / Unit</label>
                            <input type="text" class="form-control" value="KursusKu" disabled readonly>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Alamat</label>
                            <textarea name="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success fw-bold px-4">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Info Akses & Keamanan -->
        <div class="col-lg-5">
            <!-- Info Akses -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-muted small mb-3">ACCOUNT ACCESS</h6>
                    <h5 class="fw-bold mb-4">Informasi akses</h5>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Role</span>
                        <!-- BAGIAN INI SUDAH DIPERBAIKI (Diambil dari Database) -->
                        <span class="badge bg-success">{{ ucfirst($user->role) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Status</span>
                        <span class="badge bg-success">Aktif</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Login terakhir</span>
                        <span class="text-dark small fw-bold">{{ now()->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Keamanan -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-muted small mb-3">SECURITY</h6>
                    <h5 class="fw-bold mb-1">Ganti Password</h5>
                    <p class="text-muted small mb-4">Password baru minimal 8 karakter serta mengandung huruf besar-kecil, angka, dan simbol.</p>

                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Password Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" required>
                            @error('current_password') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Password Baru</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirmation" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-outline-dark fw-bold w-100">Ganti Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection