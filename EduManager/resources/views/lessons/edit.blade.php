@extends('layouts.master')

@section('title', 'Edit Lesson')

@section('content')
<h1>Edit Lesson</h1>

<form method="POST" action="{{ route('lessons.update', $lesson) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $lesson->title) }}" required>
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">Content</label>
        <textarea class="form-control" id="content" name="content">{{ old('content', $lesson->content) }}</textarea>
    </div>
    <div class="mb-3">
        <label for="video_url" class="form-label">Video URL</label>
        <input type="url" class="form-control" id="video_url" name="video_url" value="{{ old('video_url', $lesson->video_url) }}">
    </div>
    <div class="mb-3">
        <label for="order" class="form-label">Order</label>
        <input type="number" class="form-control" id="order" name="order" value="{{ old('order', $lesson->order) }}">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection