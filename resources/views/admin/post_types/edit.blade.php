@extends('layouts.app')

@section('title', 'Sửa danh mục')

@section('content')
<div class="page-header">
    <h1 class="page-title">Sửa danh mục</h1>
</div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

<form action="{{ route('admin.post-types.update', $postType->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $postType->name) }}" required>
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
        <textarea name="description" id="description" class="form-control" rows="6">{{ old('description', $postType->description) }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="{{ route('admin.post-types.index') }}" class="btn btn-secondary">Hủy</a>
</form>
@endsection