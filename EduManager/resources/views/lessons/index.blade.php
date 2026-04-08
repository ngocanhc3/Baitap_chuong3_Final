@extends('layouts.master')

@section('title', isset($course) ? 'Bài học của ' . $course->name : 'Quản lý bài học')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header bg-gradient-info text-white p-4 rounded-3 shadow">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-5 fw-bold mb-2">
                            <i class="fas fa-chalkboard-teacher me-3"></i>{{ isset($course) ? 'Bài học của ' . $course->name : 'Quản lý bài học' }}
                        </h1>
                       
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-book-open fa-4x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Danh sách bài học
            </h5>
            @if(isset($course))
                <a href="{{ route('lessons.create', ['course_id' => $course->id]) }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-1"></i>Thêm bài học
                </a>
            @else
                <a href="{{ route('lessons.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-1"></i>Thêm bài học
                </a>
            @endif
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th><i class="fas fa-tag me-1"></i>Tiêu đề</th>
                            <th><i class="fas fa-sort-numeric-up me-1"></i>Thứ tự</th>
                            @if(!isset($course))
                                <th><i class="fas fa-book me-1"></i>Khóa học</th>
                            @endif
                            <th><i class="fas fa-cogs me-1"></i>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lessons as $lesson)
                            <tr>
                                <td class="fw-semibold">{{ $lesson->title }}</td>
                                <td><span class="badge bg-info">{{ $lesson->order }}</span></td>
                                @if(!isset($course))
                                    <td class="fw-semibold">{{ $lesson->course->name }}</td>
                                @endif
                                <td class="text-nowrap">
                                    <a href="{{ route('lessons.show', $lesson) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye me-1"></i>Xem
                                    </a>
                                    <a href="{{ route('lessons.edit', $lesson) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit me-1"></i>Sửa
                                    </a>
                                    <form method="POST" action="{{ route('lessons.destroy', $lesson) }}" style="display:inline;">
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
                                    <p class="text-muted">Không tìm thấy bài học nào.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $lessons->appends(request()->query())->links() }}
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
    background: linear-gradient(135deg, #17a2b8 0%, #20c997 100%);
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
