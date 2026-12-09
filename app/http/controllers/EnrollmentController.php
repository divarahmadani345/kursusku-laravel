<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Helpers\AuditHelper; // Tambahan untuk Audit Log

class EnrollmentController extends Controller
{
    /**
     * Menampilkan daftar semua enrollment (dengan pagination).
     */
    public function index()
    {
        // Menggunakan paginate(10) agar data tidak terlalu panjang
        $enrollments = Enrollment::with(['participant', 'course'])->latest()->paginate(10);
        return view('enrollments.index', compact('enrollments'));
    }

    /**
     * Menampilkan form pendaftaran untuk Staff (Admin & Operator).
     */
    public function create()
    {
        $participants = Participant::orderBy('name')->get();
        $courses = Course::where('status', 'open')->orderBy('name')->get(); 
        
        return view('enrollments.create', compact('participants', 'courses'));
    }

    /**
     * Menyimpan pendaftaran dari Staff (Admin & Operator).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(
                    fn ($query) => $query->where('participant_id', $request->participant_id)
                ),
            ],
        ], [
            'course_id.unique' => 'Peserta ini sudah terdaftar pada kursus tersebut.',
        ]);

        $data['status'] = 'registered';
        $enrollment = Enrollment::create($data);

        // Catat Audit Log
        AuditHelper::log('CREATE', 'Enrollment', $enrollment->id, 'Menambah Enrollment (Staff)');

        return redirect()->route('enrollments.index')
            ->with('success', 'Pendaftaran berhasil disimpan.');
    }

    /**
     * Menampilkan form registrasi publik (Visitor / Tanpa Login).
     */
    public function publicRegister()
    {
        $courses = Course::where('status', 'open')->get();
        return view('enrollments.public-register', compact('courses'));
    }

    /**
     * Menyimpan registrasi publik (Visitor / Tanpa Login).
     */
    public function publicRegisterStore(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $participant = Participant::where('email', $data['email'])->first();

        if (!$participant) {
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('participants', 'public');
            }

            $participant = Participant::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'photo' => $photoPath,
            ]);
        }

        $exists = Enrollment::where('participant_id', $participant->id)
                            ->where('course_id', $data['course_id'])
                            ->exists();

        if ($exists) {
            return back()->withErrors(['course_id' => 'Anda sudah terdaftar di kursus ini.'])->withInput();
        }

        $newEnrollment = Enrollment::create([
            'participant_id' => $participant->id,
            'course_id' => $data['course_id'],
            'status' => 'registered',
        ]);

        // Catat Audit Log
        AuditHelper::log('CREATE', 'Enrollment', $newEnrollment->id, 'Pendaftaran Publik oleh ' . $participant->name);

        return back()->with('success', 'Pendaftaran berhasil! Silakan cek email Anda.');
    }
}