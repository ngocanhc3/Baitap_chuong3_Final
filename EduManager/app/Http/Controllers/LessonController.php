<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $courseId = $request->get('course_id');
        $query = Lesson::with('course')->orderBy('order');

        if ($courseId) {
            $query->where('course_id', $courseId);
            $course = Course::findOrFail($courseId);
        } else {
            $course = null;
        }

        $lessons = $query->paginate(10);

        return view('lessons.index', compact('lessons', 'course'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $courseId = $request->get('course_id');
        $courses = Course::published()->get();
        $course = null;

        if ($courseId) {
            $course = Course::findOrFail($courseId);
        }

        return view('lessons.create', compact('courses', 'course'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
            'course_id' => 'required|exists:courses,id',
        ]);

        Lesson::create($request->only(['title', 'content', 'video_url', 'order', 'course_id']));

        return redirect()->route('lessons.index', ['course_id' => $request->course_id])->with('success', 'Lesson created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lesson $lesson)
    {
        return view('lessons.show', compact('lesson'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lesson $lesson)
    {
        return view('lessons.edit', compact('lesson'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lesson $lesson)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
        ]);

        $lesson->update($request->only(['title', 'content', 'video_url', 'order']));

        return redirect()->route('lessons.index', ['course_id' => $lesson->course_id])->with('success', 'Lesson updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lesson $lesson)
    {
        $courseId = $lesson->course_id;
        $lesson->delete();

        return redirect()->route('lessons.index', ['course_id' => $courseId])->with('success', 'Lesson deleted successfully.');
    }
}
