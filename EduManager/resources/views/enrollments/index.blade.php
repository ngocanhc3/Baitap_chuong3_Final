@extends('layouts.master')

@section('title', isset($course) ? 'Đăng ký học của ' . $course->name : 'Quản lý đăng ký học')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header bg-gradient-warning text-white p-4 rounded-3 shadow">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-5 fw-bold mb-2">
                            <i class="fas fa-users me-3"></i>{{ isset($course) ? 'Đăng ký học của ' . $course->name : 'Quản lý đăng ký học' }}
                        </h1>
                        <p class="lead mb-0">
                            {{ isset($course) ? 'Theo dõi học viên đã đăng ký khóa học này' : '' }}
                        </p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-user-plus fa-4x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-chart-bar me-2"></i>Tổng số đăng ký: <span class="badge bg-primary fs-6">{{ $enrollments->total() }}</span>
                    </h5>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Danh sách học viên
            </h5>
            <a href="{{ route('enrollments.create') }}" class="btn btn-light btn-sm">
                <i class="fas fa-plus me-1"></i>Thêm đăng ký
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th><i class="fas fa-user me-1"></i>Tên học viên</th>
                            <th><i class="fas fa-envelope me-1"></i>Email</th>
                            @if(!isset($course))
                                <th><i class="fas fa-book me-1"></i>Khóa học</th>
                            @endif
                            <th><i class="fas fa-cogs me-1"></i>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enrollments as $enrollment)
                            <tr>
                                <td class="fw-semibold">{{ $enrollment->student->name }}</td>
                                <td>{{ $enrollment->student->email }}</td>
                                @if(!isset($course))
                                    <td class="fw-semibold">{{ $enrollment->course->name }}</td>
                                @endif
                                <td class="text-nowrap">
                                    <a href="{{ route('enrollments.show', $enrollment) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye me-1"></i>Xem
                                    </a>
                                    <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit me-1"></i>Sửa
                                    </a>
                                    <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                                            <i class="fas fa-trash me-1"></i>Xóa
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ isset($course) ? 4 : 5 }}" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">Không tìm thấy đăng ký học nào.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $enrollments->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Quay lại khóa học
        </a>
    </div>
</div>

<style>
.page-header {
    background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    border: none;
}

.card {
    border: none;
    border-radius: 1rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.075);
}

.btn {
    border-radius: 0.5rem;
}
</style>
@endsection
