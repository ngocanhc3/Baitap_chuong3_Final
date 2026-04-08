@extends('layouts.master')

@section('title', 'Courses Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header bg-gradient-success text-white p-4 rounded-3 shadow">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-5 fw-bold mb-2">
                            <i class="fas fa-book me-3"></i>Quản lý khóa học
                        </h1>
                       
                    
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-graduation-cap fa-4x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Danh sách khóa học
            </h5>
            <div>
                <a href="{{ route('courses.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-1"></i>Thêm khóa học
                </a>
                <a href="{{ route('courses.index', array_merge(request()->query(), ['trashed' => request()->boolean('trashed') ? 0 : 1])) }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-{{ request()->boolean('trashed') ? 'eye' : 'trash' }} me-1"></i>
                    {{ request()->boolean('trashed') ? 'Hiển thị hoạt động' : 'Hiển thị đã xóa' }}
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-12">
                    <small class="text-muted">Hiển thị {{ $courses->total() }} khóa học</small>
                </div>
            </div>

            <form method="GET" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-2">
                        <input type="text" name="search" class="form-control" placeholder="Tìm theo tên" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-control">
                            <option value="">Tất cả trạng thái</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Nháp</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Đã xuất bản</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="min_price" class="form-control" placeholder="Giá tối thiểu" value="{{ request('min_price') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="max_price" class="form-control" placeholder="Giá tối đa" value="{{ request('max_price') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="sort_by" class="form-control">
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Tên</option>
                            <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>Giá</option>
                            <option value="lessons_count" {{ request('sort_by') == 'lessons_count' ? 'selected' : '' }}>Bài học</option>
                            <option value="enrollments_count" {{ request('sort_by') == 'enrollments_count' ? 'selected' : '' }}>Học viên</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_order" class="form-control">
                            <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Giảm dần</option>
                            <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Tăng dần</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-search me-1"></i>Lọc
                        </button>
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-times me-1"></i>Xóa bộ lọc
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th><i class="fas fa-image me-1"></i>Ảnh</th>
                            <th><i class="fas fa-tag me-1"></i>Tên</th>
                            <th><i class="fas fa-dollar-sign me-1"></i>Giá</th>
                            <th><i class="fas fa-info-circle me-1"></i>Trạng thái</th>
                            <th><i class="fas fa-chalkboard-teacher me-1"></i>Bài học</th>
                            <th><i class="fas fa-users me-1"></i>Học viên</th>
                            <th><i class="fas fa-cogs me-1"></i>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $course)
                            <tr>
                                <td>
                                    @if($course->image)
                                        <img src="{{ asset('storage/' . $course->image) }}" width="50" height="50" class="rounded" alt="Course Image">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $course->name }}</td>
                                <td class="text-success fw-bold">{{ number_format($course->price) }} VND</td>
                                <td><x-status-badge :status="$course->status" /></td>
                                <td><span class="badge bg-info">{{ $course->lessons_count }}</span></td>
                                <td><span class="badge bg-success">{{ $course->enrollments_count }}</span></td>
                                <td class="text-nowrap">
                                    @if(request()->boolean('trashed'))
                                        <form method="POST" action="{{ route('courses.restore', $course->id) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-undo me-1"></i>Khôi phục
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye me-1"></i>Xem
                                        </a>
                                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit me-1"></i>Sửa
                                        </a>
                                        <form method="POST" action="{{ route('courses.destroy', $course) }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                                                <i class="fas fa-trash me-1"></i>Xóa
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('lessons.index', ['course_id' => $course->id]) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-chalkboard-teacher me-1"></i>Bài học
                                    </a>
                                    <a href="{{ route('enrollments.index', ['course_id' => $course->id]) }}" class="btn btn-sm btn-success">
                                        <i class="fas fa-users me-1"></i>Đăng ký
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">Không tìm thấy khóa học nào.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $courses->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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

.form-control {
    border-radius: 0.5rem;
}
</style>
@endsection
