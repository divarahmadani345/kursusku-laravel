<header style="background-color: #1e3a8a; color: white; padding: 20px 0 0 0;">
    <div class="container text-center">
        <h2 class="fw-bold mb-1">KursusKu</h2>
        <p class="mb-3" style="font-size: 14px;">Belajar Teknologi, Bangun Masa Depan</p>
    </div>
    
    <nav style="background-color: #172554; padding: 15px 0;">
        <div class="container d-flex justify-content-center flex-wrap gap-3 align-items-center" style="font-size: 14px;">
            <a href="{{ route('home') }}" style="color: white; text-decoration: none; font-weight: 500;">Beranda</a>
            <a href="{{ route('keunggulan') }}" style="color: white; text-decoration: none; font-weight: 500;">Keunggulan</a>
            <a href="{{ route('katalog') }}" style="color: white; text-decoration: none; font-weight: 500;">Katalog</a>
            <a href="{{ route('cara-daftar') }}" style="color: white; text-decoration: none; font-weight: 500;">Cara Daftar</a>
            
            <!-- Menu Daftar Publik (BARU) -->
            <a href="{{ route('public.register') }}" style="color: white; text-decoration: none; font-weight: 500;">Daftar Publik</a>

            <!-- Menu Khusus Setelah Login -->
            @auth
                <a href="{{ route('dashboard') }}" style="color: white; text-decoration: none; font-weight: 500;">Dashboard</a>
                
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('courses.index') }}" style="color: white; text-decoration: none; font-weight: 500;">Kelola Kursus</a>
                @endif

                <a href="{{ route('profile.index') }}" style="color: white; text-decoration: none; font-weight: 500;">Profil Saya</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color: #fbbf24; font-weight:700; cursor:pointer; padding: 0;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" style="color: #fbbf24; text-decoration: none; font-weight: 700;">Login</a>
            @endauth
        </div>
    </nav>
</header>