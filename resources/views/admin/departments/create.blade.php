@extends('layouts.app')

@section('title', 'Tạo phòng ban mới')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Tạo phòng ban mới</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.departments.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Tên phòng ban <span class="text-danger">*</span></label>
            <input type="text" name="name" id="title" class="form-control" value="{{ old('name') }}" required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Phòng ban cấp trên</label>
            <select name="parent_id" id="parent_id" class="form-select">
                <option value="" hidden>-- Chọn phòng ban cấp trên --</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" {{ old('parent_id') == $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
            @error('parent_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Trạng thái</label>
            <select name="status" id="status" class="form-select">
                <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Hoạt động</option>
                <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Ngừng hoạt động</option>
            </select>
            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Mô tả</label>
            <textarea name="description" id="description" class="form-control" rows="2">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Tạo mới</button>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
@endsection
