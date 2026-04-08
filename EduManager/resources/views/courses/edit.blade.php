@extends('layouts.master')

@section('title', 'Edit Course')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="text-white fw-bold mb-4">
                <i class="fas fa-edit me-3"></i>Cập nhật khóa học
            </h1>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-book me-2"></i>Cập nhật thông tin khóa học
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('courses.update', $course) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-tag me-1"></i>Tên khóa học *
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name', $course->name) }}" required
                                       placeholder="Nhập tên khóa học">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="price" class="form-label fw-bold">
                                    <i class="fas fa-money-bill-wave me-1"></i>Giá (VND) *
                                </label>
                                <input type="number" step="1000" class="form-control @error('price') is-invalid @enderror"
                                       id="price" name="price" value="{{ old('price', $course->price) }}" required
                                       placeholder="0" min="0">
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">
                                <i class="fas fa-align-left me-1"></i>Mô tả
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4"
                                      placeholder="Nhập mô tả khóa học">{{ old('description', $course->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="image" class="form-label fw-bold">
                                    <i class="fas fa-image me-1"></i>Ảnh khóa học
                                </label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror"
                                       id="image" name="image" accept="image/*">
                                <div class="form-text">Định dạng được chấp nhận: JPEG, PNG, JPG, GIF. Kích thước tối đa: 2MB</div>
                                @if($course->image)
                                    <div class="mt-2">
                                        <small class="text-muted">Ảnh hiện tại:</small><br>
                                        <img src="{{ asset('storage/' . $course->image) }}" width="100" class="rounded mt-1" alt="Current Image">
                                    </div>
                                @endif
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-bold">
                                    <i class="fas fa-info-circle me-1"></i>Trạng thái *
                                </label>
                                <select class="form-control @error('status') is-invalid @enderror"
                                        id="status" name="status" required>
                                    <option value="">Chọn trạng thái</option>
                                    <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Nháp</option>
                                    <option value="published" {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>Đã xuất bản</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i>Cập nhật khóa học
                            </button>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-info">
                                <i class="fas fa-eye me-1"></i>Xem khóa học
                            </a>
                            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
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
