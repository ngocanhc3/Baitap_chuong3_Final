@extends('layouts.master')

@section('title', 'Thêm bài học mới')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="text-white fw-bold mb-4">
                <i class="fas fa-plus-circle me-3"></i>Thêm bài học mới
            </h1>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Thông tin bài học
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('lessons.store') }}">
                        @csrf

                        @if(isset($course))
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-book me-1"></i>Khóa học
                                </label>
                                <input type="text" class="form-control bg-light" value="{{ $course->name }}" disabled>
                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                            </div>
                        @else
                            <div class="mb-3">
                                <label for="course_id" class="form-label fw-bold">
                                    <i class="fas fa-book me-1"></i>Khóa học *
                                </label>
                                <select class="form-control @error('course_id') is-invalid @enderror" id="course_id" name="course_id" required>
                                    <option value="">Chọn khóa học</option>
                                    @foreach($courses as $courseItem)
                                        <option value="{{ $courseItem->id }}" {{ old('course_id') == $courseItem->id ? 'selected' : '' }}>{{ $courseItem->name }}</option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="title" class="form-label fw-bold">
                                    <i class="fas fa-tag me-1"></i>Tiêu đề *
                                </label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title" value="{{ old('title') }}" required
                                       placeholder="Nhập tiêu đề bài học">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="order" class="form-label fw-bold">
                                    <i class="fas fa-sort-numeric-up me-1"></i>Thứ tự
                                </label>
                                <input type="number" class="form-control @error('order') is-invalid @enderror"
                                       id="order" name="order" value="{{ old('order', 1) }}" min="1"
                                       placeholder="1">
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label fw-bold">
                                <i class="fas fa-align-left me-1"></i>Nội dung
                            </label>
                            <textarea class="form-control @error('content') is-invalid @enderror"
                                      id="content" name="content" rows="4"
                                      placeholder="Nhập nội dung bài học">{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="video_url" class="form-label fw-bold">
                                <i class="fas fa-video me-1"></i>Video URL
                            </label>
                            <input type="url" class="form-control @error('video_url') is-invalid @enderror"
                                   id="video_url" name="video_url" value="{{ old('video_url') }}"
                                   placeholder="https://example.com/video">
                            @error('video_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Thêm bài học
                            </button>
                            <a href="{{ route('lessons.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
