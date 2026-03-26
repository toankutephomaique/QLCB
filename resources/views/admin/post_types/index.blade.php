@extends('layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')
<div class="page-header">
    <div class="d-flex flex-row align-items-center justify-content-between w-100">
        <div>
            <h1 class="page-title">Danh mục bài viết</h1>
            <p class="page-subtitle">Danh sách các danh mục bài viết đã đăng</p>
        </div>
        <a href="{{ route('admin.post-types.create') }}">
            <button class="btn btn-light">Thêm danh mục mới</button>
        </a>
    </div>
</div>
 @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
     @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
@if($postTypes->isEmpty())
<p>Chưa có danh mục nào.</p>
@else
<table id="post_types_table" class="table table-bordered table-striped table-auto">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Đường dẫn</th>
            <th>Mô tả</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($postTypes as $key => $type)
        <tr>
            <td>{{ $type->id }}</td>
            <td>{{ $type->name }}</td>
            <td>{{ $type->slug }}</td>
            <td>{{ $type->description }}</td>
            <td>
                <a href="{{ route('admin.post-types.edit', $type->id) }}" class="btn btn-sm btn-primary">
                    <i class="fa-solid fa-gavel mr-1"></i>Cập nhật
                </a>
                <form action="{{ route('admin.post-types.destroy', $type->id) }}" method="POST" class="d-inline delete-post-form" id="delete-post-{{ $type->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger confirmed-delete" data-name="danh mục {{ $type->name }}">
                        <i class="fa-solid fa-trash mr-1"></i>Xóa
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@if($postTypes->hasPages())
<div class="card-footer clearfix">
    {{ $postTypes->links() }}
</div>
@endif
@endif
@endsection