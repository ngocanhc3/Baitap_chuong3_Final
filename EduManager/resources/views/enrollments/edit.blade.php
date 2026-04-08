@extends('layouts.master')

@section('title', 'Edit Enrollment')

@section('content')
<h1>Edit Enrollment</h1>

<form method="POST" action="{{ route('enrollments.update', $enrollment) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="course_id" class="form-label">Course</label>
        <select class="form-control" id="course_id" name="course_id" required>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" {{ $enrollment->course_id == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection