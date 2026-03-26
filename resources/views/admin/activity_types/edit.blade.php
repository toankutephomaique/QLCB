@extends('layouts.app')

@section('title', 'Chỉnh sửa danh mục hoạt động')

@section('content')
<div class="page-header">
    <div class="d-flex flex-row align-items-center justify-content-between w-100">
        <div>
            <h1 class="page-title">Chỉnh sửa danh mục hoạt động</h1>
            <p class="page-subtitle">Cập nhật thông tin danh mục</p>
        </div>
        <a href="{{ route('admin.activity-types.index') }}">
            <button class="btn btn-secondary">Quay lại danh sách</button>
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Thông tin danh mục</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.activity-types.update', $activityType->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control"
                               value="{{ old('name', $activityType->name) }}" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        <small class="text-muted">Ví dụ: Hội nghị, Thi đua, Từ thiện, v.v.</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea name="description" id="description" class="form-control" rows="3"
                                  placeholder="Mô tả về danh mục hoạt động này">{{ old('description', $activityType->description) }}</textarea>
                        @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save"></i> Cập nhật danh mục
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.activity-types.index') }}" class="btn btn-secondary w-100">
                                <i class="fas fa-times"></i> Hủy bỏ
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection