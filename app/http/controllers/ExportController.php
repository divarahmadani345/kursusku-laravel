<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    // ==========================================
    // EXPORT COURSE
    // ==========================================
    public function exportCourseCSV()
    {
        $courses = Course::all();
        $filename = "courses_" . date('Ymd') . ".csv";
        
        $handle = fopen($filename, 'w+');
        fputcsv($handle, ['Kode', 'Nama', 'Biaya', 'Kuota', 'Status']);

        foreach($courses as $c) {
            fputcsv($handle, [$c->code, $c->name, $c->fee, $c->quota, $c->status]);
        }
        fclose($handle);

        return response()->download($filename)->deleteFileAfterSend(true);
    }

    public function exportCoursePDF()
    {
        $courses = Course::all();
        $pdf = Pdf::loadView('exports.course_pdf', compact('courses'));
        return $pdf->download('courses_' . date('Ymd') . '.pdf');
    }

    // ==========================================
    // EXPORT ENROLLMENT
    // ==========================================
    public function exportEnrollmentCSV()
    {
        $enrollments = Enrollment::with(['participant', 'course'])->get();
        $filename = "enrollments_" . date('Ymd') . ".csv";
        
        $handle = fopen($filename, 'w+');
        fputcsv($handle, ['Nama Peserta', 'Email', 'Kursus', 'Tanggal Mulai', 'Status']);

        foreach($enrollments as $e) {
            fputcsv($handle, [
                $e->participant->name,
                $e->participant->email,
                $e->course->name,
                $e->course->start_date->format('d/m/Y'),
                $e->status
            ]);
        }
        fclose($handle);

        return response()->download($filename)->deleteFileAfterSend(true);
    }

    public function exportEnrollmentPDF()
    {
        $enrollments = Enrollment::with(['participant', 'course'])->get();
        $pdf = Pdf::loadView('exports.enrollment_pdf', compact('enrollments'));
        return $pdf->download('enrollments_' . date('Ymd') . '.pdf');
    }
}