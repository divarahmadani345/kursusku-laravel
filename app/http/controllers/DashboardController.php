<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        $latestEnrollments = Enrollment::with(['participant', 'course'])
                                        ->latest()
                                        ->take(5)
                                        ->get();

        return view('dashboard.index', compact(
            'totalCourses', 
            'openCourses', 
            'totalParticipants', 
            'totalEnrollments',
            'latestEnrollments'
        ));
    }
}