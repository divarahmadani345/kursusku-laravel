<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KursusKu')</title>
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-staff { background: white; border-bottom: 1px solid #e9ecef; padding: 10px 0; }
        .navbar-staff .brand { font-weight: 700; color: #0f766e; font-size: 20px; }
        .navbar-staff .nav-link { color: #6c757d; font-weight: 500; }
        .navbar-staff .nav-link:hover { color: #0f766e; }
        .navbar-staff .nav-link.active { color: #0f766e; border-bottom: 2px solid #0f766e; }
        .user-dropdown { display: flex; align-items: center; gap: 10px; background: #e0f2f1; padding: 5px 15px; border-radius: 50px; cursor: pointer; }
        .user-dropdown .avatar { width: 30px; height: 30px; background: #0f766e; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; }
    </style>
</head>
<body>

    <!-- Navbar Khusus Staff -->
    <nav class="navbar-staff">
        <div class="container d-flex justify-content-between align-items-center">
            <!-- Logo -->
            <a class="navbar-brand brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <i class="bi bi-mortarboard-fill"></i> KursusKu
            </a>

            <!-- Menu Tengah -->
            <div class="d-flex gap-4">
                <a href="{{ route('dashboard') }}" class="nav-link">Beranda</a>
                <a href="{{ route('courses.index') }}" class="nav-link">Course</a>
                <a href="{{ route('participants.index') }}" class="nav-link">Participant</a>
                <a href="{{ route('enrollments.index') }}" class="nav-link">Enrollment</a>
                
                {{-- Menu Audit Log (Bisa diakses Admin & Operator) --}}
                <a href="{{ route('audit.index') }}" class="nav-link">Audit Log</a>

                {{-- Menu Akun Staff (Hanya Admin) --}}
                @if(Auth::user()->role === 'admin')
                    <a href="#" class="nav-link">Akun Staff</a>
                @endif
            </div>

            <!-- User Dropdown -->
            <div class="dropdown">
                <div class="user-dropdown dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
                    <span class="small fw-bold">{{ Auth::user()->name }}</span>
                </div>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.index') }}">Profil Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>