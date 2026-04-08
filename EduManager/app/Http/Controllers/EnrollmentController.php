<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $courseId = $request->get('course_id');
        $query = Enrollment::with(['student', 'course'])->orderByDesc('id');

        if ($courseId) {
            $query->where('course_id', $courseId);
            $course = Course::findOrFail($courseId);
        } else {
            $course = null;
        }

        $enrollments = $query->paginate(10)->withQueryString();

        return view('enrollments.index', compact('enrollments', 'course'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $courses = Course::published()->get();

        return view('enrollments.create', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        $student = Student::firstOrCreate([
            'email' => $request->email,
        ], [
            'name' => $request->name,
        ]);

        Enrollment::create([
            'course_id' => $request->course_id,
            'student_id' => $student->id,
        ]);

        return redirect()->route('enrollments.index', ['course_id' => $request->course_id])->with('success', 'Enrollment created successfully.');
    }

    public function show(Enrollment $enrollment)
    {
        return view('enrollments.show', compact('enrollment'));
    }

    public function edit(Enrollment $enrollment)
    {
        $courses = Course::published()->get();

        return view('enrollments.edit', compact('enrollment', 'courses'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $enrollment->update($request->only('course_id'));

        return redirect()->route('enrollments.index', ['course_id' => $enrollment->course_id])->with('success', 'Enrollment updated successfully.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $courseId = $enrollment->course_id;
        $enrollment->delete();

        return redirect()->route('enrollments.index', ['course_id' => $courseId])->with('success', 'Enrollment deleted successfully.');
    }
}
