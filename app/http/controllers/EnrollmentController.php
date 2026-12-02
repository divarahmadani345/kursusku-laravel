<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])->latest()->get();
        return view('enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $participants = Participant::orderBy('name')->get();
        $courses = Course::where('status', 'open')->orderBy('name')->get(); 
        
        return view('enrollments.create', compact('participants', 'courses'));
    }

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
        Enrollment::create($data);

        return redirect()->route('enrollments.index')
            ->with('success', 'Pendaftaran berhasil disimpan.');
    }

    public function publicRegister()
    {
        $courses = Course::where('status', 'open')->get();
        return view('enrollments.public-register', compact('courses'));
    }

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

        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id' => $data['course_id'],
            'status' => 'registered',
        ]);

        return back()->with('success', 'Pendaftaran berhasil! Silakan cek email Anda.');
    }
}