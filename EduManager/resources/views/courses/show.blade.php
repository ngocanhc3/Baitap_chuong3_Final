@extends('layouts.master')

@section('title', 'Course Details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="text-white fw-bold mb-4">
                <i class="fas fa-book me-3"></i>{{ $course->name }}
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Thông tin khóa học
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Giá</h6>
                            <p class="h4 text-success fw-bold">{{ number_format($course->price) }} VND</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Trạng thái</h6>
                            <x-status-badge :status="$course->status" />
                        </div>
                    </div>
                    <div class="mt-3">
                        <h6 class="text-muted">Mô tả</h6>
                        <p class="mb-0">{{ $course->description ?: 'Chưa có mô tả.' }}</p>
                    </div>
                </div>
            </div>

            @if($course->image)
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-image me-2"></i>Ảnh khóa học
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <img src="{{ asset('storage/' . $course->image) }}" class="img-fluid rounded shadow" alt="Course Image" style="max-height: 300px;">
                    </div>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Bài học ({{ $course->lessons->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    @if($course->lessons->count() > 0)
                        <div class="list-group">
                            @foreach($course->lessons as $lesson)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ $lesson->title }}</span>
                                    <small class="text-muted">{{ $lesson->created_at->format('M d, Y') }}</small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Chưa có bài học nào.</p>
                    @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>Đăng ký học ({{ $course->enrollments->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    @if($course->enrollments->count() > 0)
                        <div class="list-group">
                            @foreach($course->enrollments as $enrollment)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $enrollment->student->name }}</strong><br>
                                        <small class="text-muted">{{ $enrollment->student->email }}</small>
                                    </div>
                                    <small class="text-muted">{{ $enrollment->created_at->format('M d, Y') }}</small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Chưa có học viên đăng ký.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>Thao tác
                    </h5>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>Cập nhật khóa học
                    </a>
                    <a href="{{ route('lessons.create', ['course_id' => $course->id]) }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Thêm bài học
                    </a>
                    <a href="{{ route('enrollments.create', ['course_id' => $course->id]) }}" class="btn btn-success">
                        <i class="fas fa-user-plus me-1"></i>Thêm học viên
                    </a>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Quay lại danh sách
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Thống kê
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h3 class="text-primary">{{ $course->lessons->count() }}</h3>
                            <small class="text-muted">Bài học</small>
                        </div>
                        <div class="col-6">
                            <h3 class="text-success">{{ $course->enrollments->count() }}</h3>
                            <small class="text-muted">Học viên</small>
                        </div>
                    </div>
                    <hr>
                    <div class="text-center">
                        <h4 class="text-success">{{ number_format($course->price * $course->enrollments->count()) }} VND</h4>
                        <small class="text-muted">Tổng doanh thu</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection