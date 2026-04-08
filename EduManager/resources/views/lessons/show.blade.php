@extends('layouts.master')

@section('title', 'Lesson Details')

@section('content')
<h1>{{ $lesson->title }}</h1>

<p><strong>Content:</strong> {{ $lesson->content }}</p>
<p><strong>Video URL:</strong> <a href="{{ $lesson->video_url }}" target="_blank">{{ $lesson->video_url }}</a></p>
<p><strong>Order:</strong> {{ $lesson->order }}</p>

<a href="{{ route('lessons.index', ['course_id' => $lesson->course_id]) }}" class="btn btn-secondary">Back</a>
@endsection