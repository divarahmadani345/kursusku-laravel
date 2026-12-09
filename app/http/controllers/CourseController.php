<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Helpers\AuditHelper;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));
        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', '%' . $search . '%')
                      ->orWhere('name', 'like', '%' . $search . '%');
                });
            })
            ->when(in_array($status, $allowedStatuses, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact('courses', 'search', 'status'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $course = Course::create($request->validated());
        
        AuditHelper::log('CREATE', 'Course', $course->id, 'Menambah Course ' . $course->name);

        return to_route('courses.index')->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        AuditHelper::log('UPDATE', 'Course', $course->id, 'Mengubah Course ' . $course->name);

        return to_route('courses.show', $course)->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        AuditHelper::log('DELETE', 'Course', $course->id, 'Menghapus Course ' . $course->name);
        
        $course->delete();
        
        return to_route('courses.index')->with('success', 'Kursus berhasil dihapus.');
    }
}