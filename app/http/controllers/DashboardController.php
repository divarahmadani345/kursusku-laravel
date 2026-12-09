<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // KPI Utama
        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        // KPI Analytics Tambahan
        $enrollmentBulanIni = Enrollment::whereMonth('created_at', now()->month)
                                        ->whereYear('created_at', now()->year)
                                        ->count();
        
        $coursePalingDiminati = Course::withCount('enrollments')
                                      ->orderByDesc('enrollments_count')
                                      ->first();

        $rataRataEnrollment = $totalCourses > 0 ? $totalEnrollments / $totalCourses : 0;

        // Hitung Pemakaian Kuota (Total Enrollment / Total Kuota * 100)
        $totalKuota = Course::sum('quota');
        $pemakaianKuota = $totalKuota > 0 ? ($totalEnrollments / $totalKuota) * 100 : 0;

        // Enrollment Terbaru (5 data)
        $latestEnrollments = Enrollment::with(['participant', 'course'])->latest()->take(5)->get();

        // Grafik 1: Enrollment per Course (Top 8)
        $enrollmentPerCourse = Course::withCount('enrollments')
                                    ->orderByDesc('enrollments_count')
                                    ->take(8)
                                    ->get();

        // Grafik 2: Trend Enrollment (6 Bulan Terakhir)
        $trendEnrollments = Enrollment::select(
                                DB::raw('COUNT(*) as count'),
                                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month")
                            )
                            ->groupBy('month')
                            ->orderBy('month')
                            ->take(6)
                            ->get();

        return view('dashboard.index', compact(
            'totalCourses', 'openCourses', 'totalParticipants', 'totalEnrollments',
            'enrollmentBulanIni', 'coursePalingDiminati', 'rataRataEnrollment', 'pemakaianKuota',
            'latestEnrollments', 'enrollmentPerCourse', 'trendEnrollments'
        ));
    }
}