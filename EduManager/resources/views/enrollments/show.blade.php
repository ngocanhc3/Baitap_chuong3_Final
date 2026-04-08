@extends('layouts.master')

@section('title', 'Enrollment Details')

@section('content')
<h1>Enrollment Details</h1>

<p><strong>Course:</strong> {{ $enrollment->course->name }}</p>
<p><strong>Student:</strong> {{ $enrollment->student->name }}</p>
<p><strong>Email:</strong> {{ $enrollment->student->email }}</p>

<a href="{{ route('enrollments.index', ['course_id' => $enrollment->course_id]) }}" class="btn btn-secondary">Back</a>
@endsection