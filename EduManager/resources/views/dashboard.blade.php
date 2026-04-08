@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Welcome Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="welcome-header bg-gradient-primary text-white p-5 rounded-4 shadow-lg position-relative overflow-hidden">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white bg-opacity-20 p-3 rounded-circle me-3">
                                <i class="fas fa-graduation-cap fa-2x text-white"></i>
                            </div>
                            <div>
                                <h1 class="display-4 fw-bold mb-1">
                                    Chào mừng bạn đến với EduEnglish! 🎉
                                </h1>
                                <p class="fs-5 mb-0 opacity-90">
                                    Bắt đầu hành trình chinh phục tiếng Anh của bạn ngay hôm nay
                                </p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('courses.index') }}" class="btn btn-light btn-lg me-3 px-4 py-2">
                                <i class="fas fa-play-circle me-2"></i>Khám phá khóa học
                            </a>
                            <div class="btn-group me-3" role="group">
                                <button type="button" class="btn btn-outline-light btn-lg px-4 py-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-th-large me-2"></i>Truy cập tất cả
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('courses.index') }}">
                                        <i class="fas fa-book me-2"></i>Quản lý khóa học
                                    </a></li>
                                    <li><a class="dropdown-item" href="{{ route('lessons.index') }}">
                                        <i class="fas fa-chalkboard-teacher me-2"></i>Quản lý bài học
                                    </a></li>
                                    <li><a class="dropdown-item" href="{{ route('enrollments.index') }}">
                                        <i class="fas fa-user-check me-2"></i>Quản lý đăng ký
                                    </a></li>
                                </ul>
                            </div>
                            <a href="#about" class="btn btn-outline-light btn-lg px-4 py-2" data-bs-toggle="modal" data-bs-target="#aboutModal">
                                <i class="fas fa-info-circle me-2"></i>Tìm hiểu thêm
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="position-relative">
                            <i class="fas fa-book-open fa-6x text-white-50 animate-bounce"></i>
                            <div class="position-absolute top-50 start-50 translate-middle">
                                <i class="fas fa-star fa-2x text-warning animate-pulse"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Decorative elements -->
                <div class="position-absolute top-0 end-0 opacity-10">
                    <i class="fas fa-language fa-4x text-white"></i>
                </div>
                <div class="position-absolute bottom-0 start-0 opacity-10">
                    <i class="fas fa-globe fa-3x text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">
                        <i class="fas fa-rocket text-primary me-2"></i>Quick Actions
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('courses.create') }}" class="text-decoration-none">
                                <div class="card h-100 border-0 shadow-sm hover-lift">
                                    <div class="card-body text-center p-4">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-plus fa-2x text-primary"></i>
                                        </div>
                                        <h6 class="card-title mb-1">Thêm khóa học</h6>
                                        <small class="text-muted">Tạo khóa học mới</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('enrollments.create') }}" class="text-decoration-none">
                                <div class="card h-100 border-0 shadow-sm hover-lift">
                                    <div class="card-body text-center p-4">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-user-plus fa-2x text-success"></i>
                                        </div>
                                        <h6 class="card-title mb-1">Đăng ký học</h6>
                                        <small class="text-muted">Thêm học viên mới</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('courses.index') }}" class="text-decoration-none">
                                <div class="card h-100 border-0 shadow-sm hover-lift">
                                    <div class="card-body text-center p-4">
                                        <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-search fa-2x text-info"></i>
                                        </div>
                                        <h6 class="card-title mb-1">Tìm khóa học</h6>
                                        <small class="text-muted">Duyệt danh sách</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#about" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#aboutModal">
                                <div class="card h-100 border-0 shadow-sm hover-lift">
                                    <div class="card-body text-center p-4">
                                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-question-circle fa-2x text-warning"></i>
                                        </div>
                                        <h6 class="card-title mb-1">Hỗ trợ</h6>
                                        <small class="text-muted">Trợ giúp & FAQ</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-book fa-2x text-primary"></i>
                    </div>
                    <h2 class="text-primary fw-bold mb-1">{{ $totalCourses }}</h2>
                    <h6 class="text-muted mb-0">Tổng khóa học</h6>
                    <small class="text-success">
                        <i class="fas fa-arrow-up me-1"></i>Đang phát triển
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-users fa-2x text-success"></i>
                    </div>
                    <h2 class="text-success fw-bold mb-1">{{ $totalStudents }}</h2>
                    <h6 class="text-muted mb-0">Tổng học viên</h6>
                    <small class="text-success">
                        <i class="fas fa-user-plus me-1"></i>Học viên tích cực
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-user-check fa-2x text-info"></i>
                    </div>
                    <h2 class="text-info fw-bold mb-1">{{ $totalEnrollments }}</h2>
                    <h6 class="text-muted mb-0">Lượt đăng ký</h6>
                    <small class="text-info">
                        <i class="fas fa-chart-line me-1"></i>Tăng trưởng tốt
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-money-bill-wave fa-2x text-warning"></i>
                    </div>
                    <h2 class="text-warning fw-bold mb-1">{{ number_format($totalRevenue) }}</h2>
                    <h6 class="text-muted mb-0">Doanh thu (VND)</h6>
                    <small class="text-warning">
                        <i class="fas fa-coins me-1"></i>Tổng thu nhập
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Tables -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Top 5 khóa học theo số học viên
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-book me-1"></i>Khóa học</th>
                                    <th><i class="fas fa-users me-1"></i>Học viên</th>
                                    <th><i class="fas fa-dollar-sign me-1"></i>Doanh thu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courseStats as $course)
                                    <tr>
                                        <td class="fw-semibold">{{ $course->name }}</td>
                                        <td><span class="badge bg-info">{{ $course->enrollments_count }}</span></td>
                                        <td class="text-success fw-bold">{{ number_format($course->price * $course->enrollments_count) }} VND</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clock me-2"></i>Khóa học gần đây
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($recentCourses as $course)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">{{ $course->name }}</span>
                                <span class="badge bg-primary rounded-pill">{{ $course->lessons_count }} bài học</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.welcome-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.card {
    border: none;
    border-radius: 1rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-5px);
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.075);
}

.badge {
    font-size: 0.8em;
}

.display-4 {
    font-size: 2.5rem;
}
</style>
@endsection
