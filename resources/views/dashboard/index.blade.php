@extends('layouts.staff')

@section('title', 'Dashboard - KursusKu')

@section('content')
<style>
    /* Styling khusus dashboard */
    .card-kpi {
        border: none;
        border-radius: 12px;
        transition: transform 0.2s, box-shadow 0.2s;
        background: white;
    }
    .card-kpi:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
    .kpi-icon {
        width: 50px; height: 50px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
    }
    .bg-soft-primary { background-color: rgba(30, 58, 138, 0.1); color: #1e3a8a; }
    .bg-soft-success { background-color: rgba(15, 118, 110, 0.1); color: #0f766e; }
    .bg-soft-warning { background-color: rgba(245, 158, 11, 0.1); color: #d97706; }
    .bg-soft-info { background-color: rgba(14, 165, 233, 0.1); color: #0ea5e9; }
    .chart-container { position: relative; height: 280px; width: 100%; }
    .section-title {
        font-size: 1.1rem; font-weight: 700; color: #1e293b;
        margin-bottom: 1rem; padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
    }
    /* Progress bar custom */
    .progress-custom { height: 10px; border-radius: 5px; background-color: #e2e8f0; }
    .progress-bar-custom { background-color: #0f766e; border-radius: 5px; }
</style>

<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-success fw-bold small" style="letter-spacing: 1px;">STAFF DASHBOARD</span>
            <h2 class="fw-bold mb-1">Halo, {{ Auth::user()->name }} 👋</h2>
            <p class="text-muted mb-0">Ringkasan data operasional KursusKu.</p>
        </div>
        <a href="{{ route('export.course.csv') }}" class="btn btn-outline-success fw-bold rounded-pill">
            <i class="bi bi-download me-1"></i> Buka Laporan & Export
        </a>
    </div>

    <!-- KPI Utama -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="kpi-icon bg-soft-primary me-3"><i class="bi bi-journal-bookmark-fill"></i></div>
                    <div><p class="text-muted mb-1 small fw-bold">Total Course</p><h3 class="fw-bold mb-0">{{ $totalCourses }}</h3></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="kpi-icon bg-soft-success me-3"><i class="bi bi-check-circle-fill"></i></div>
                    <div><p class="text-muted mb-1 small fw-bold">Course Open</p><h3 class="fw-bold mb-0">{{ $openCourses }}</h3></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="kpi-icon bg-soft-warning me-3"><i class="bi bi-people-fill"></i></div>
                    <div><p class="text-muted mb-1 small fw-bold">Participant</p><h3 class="fw-bold mb-0">{{ $totalParticipants }}</h3></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="kpi-icon bg-soft-info me-3"><i class="bi bi-person-plus-fill"></i></div>
                    <div><p class="text-muted mb-1 small fw-bold">Enrollment</p><h3 class="fw-bold mb-0">{{ $totalEnrollments }}</h3></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ADVANCED ANALYTICS HEADER -->
    <div class="mb-3 mt-5">
        <span class="text-success fw-bold small" style="letter-spacing: 1px;">ADVANCED ANALYTICS</span>
        <h4 class="fw-bold mb-0">Ringkasan Analitik</h4>
    </div>

    <!-- KPI Analytics -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Enrollment Bulan Ini</p>
                    <h3 class="fw-bold mb-0">{{ $enrollmentBulanIni }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Course Paling Diminati</p>
                    <h5 class="fw-bold mb-0">{{ $coursePalingDiminati ? $coursePalingDiminati->name : '-' }}</h5>
                    <small class="text-muted">{{ $coursePalingDiminati ? $coursePalingDiminati->enrollments_count . ' enrollment' : '' }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Rata-rata Enrollment / Course</p>
                    <h3 class="fw-bold mb-0">{{ number_format($rataRataEnrollment, 1) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Pemakaian Total Kuota</p>
                    <h3 class="fw-bold mb-0">{{ number_format($pemakaianKuota, 1) }}%</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Grafik 1: Horizontal Bar Chart (Enrollment per Course) -->
        <div class="col-lg-6">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body">
                    <h5 class="section-title">Enrollment per Course</h5>
                    <p class="text-muted small mb-4">Membandingkan jumlah enrollment pada setiap course (maksimal 8 teratas).</p>
                    @foreach($enrollmentPerCourse as $c)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold small">{{ $c->name }}</span>
                                <span class="fw-bold small">{{ $c->enrollments_count }}</span>
                            </div>
                            <div class="progress progress-custom">
                                <!-- Lebar bar dihitung dari persentase enrollment -->
                                <div class="progress-bar progress-bar-custom" role="progressbar" 
                                     style="width: {{ $c->enrollments_count > 0 ? ($c->enrollments_count / $enrollmentPerCourse->max('enrollments_count')) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Grafik 2: Line Chart (Trend Enrollment) -->
        <div class="col-lg-6">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body">
                    <h5 class="section-title">Trend Enrollment 6 Bulan</h5>
                    <p class="text-muted small mb-4">Perkembangan jumlah pendaftaran berdasarkan waktu. Total: {{ $totalEnrollments }} enrollment.</p>
                    <div class="chart-container">
                        <canvas id="chartTrend"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Hak Akses & Enrollment Terbaru (Bawah) -->
    <div class="row g-4 mt-4">
        <div class="col-lg-7">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="section-title">Hak Akses {{ ucfirst(Auth::user()->role) }}</h5>
                    <table class="table table-borderless align-middle mb-0">
                        <thead>
                            <tr class="text-muted small"><th>FITUR</th><th class="text-center">ADMIN</th><th class="text-center">OPERATOR</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Lihat dashboard & data operasional</td><td class="text-center fw-bold text-success">Ya</td><td class="text-center fw-bold text-success">Ya</td></tr>
                            <tr><td>Tambah / edit Course & Participant</td><td class="text-center fw-bold text-success">Ya</td><td class="text-center fw-bold text-success">Ya</td></tr>
                            <tr><td>Tambah Enrollment</td><td class="text-center fw-bold text-success">Ya</td><td class="text-center fw-bold text-success">Ya</td></tr>
                            <tr><td>Delete Course & Participant</td><td class="text-center fw-bold text-success">Ya</td><td class="text-center text-danger fw-bold">Tidak</td></tr>
                            <tr><td>Kelola akun Admin / Operator</td><td class="text-center fw-bold text-success">Ya</td><td class="text-center text-danger fw-bold">Tidak</td></tr>
                            <tr><td>Edit profil & password sendiri</td><td class="text-center fw-bold text-success">Ya</td><td class="text-center fw-bold text-success">Ya</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-kpi shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="section-title mb-0">Enrollment Terbaru</h5>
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

<!-- Script Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const colorPrimary = '#1e3a8a';
    const colorTeal = '#0f766e';

    // Grafik Trend Enrollment (Line Chart)
    const ctxTrend = document.getElementById('chartTrend').getContext('2d');
    new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: {!! json_encode($trendEnrollments->pluck('month')) !!},
            datasets: [{
                label: 'Jumlah Enrollment',
                data: {!! json_encode($trendEnrollments->pluck('count')) !!},
                borderColor: colorTeal,
                backgroundColor: 'rgba(15, 118, 110, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: colorTeal,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1 } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endsection