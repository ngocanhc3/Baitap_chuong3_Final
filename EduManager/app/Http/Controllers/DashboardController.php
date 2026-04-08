<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $totalStudents = Student::count();
        $totalEnrollments = Enrollment::count();
        $totalRevenue = Enrollment::join('courses', 'enrollments.course_id', '=', 'courses.id')->sum('courses.price');
        $topCourse = Course::withCount('enrollments')->orderBy('enrollments_count', 'desc')->first();
        $recentCourses = Course::latest()->take(5)->get();
        $courseStats = Course::withCount('enrollments')->orderByDesc('enrollments_count')->take(5)->get();

        return view('dashboard', compact('totalCourses', 'totalStudents', 'totalEnrollments', 'totalRevenue', 'topCourse', 'recentCourses', 'courseStats'));
    }
}
