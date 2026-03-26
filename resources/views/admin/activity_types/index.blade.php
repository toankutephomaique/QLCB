@extends('layouts.app')

@section('title', 'Danh sách danh mục hoạt động')

@section('content')
<div class="page-header">
    <div class="d-flex flex-row align-items-center justify-content-between w-100">
        <div>
            <h1 class="page-title">Danh mục hoạt động</h1>
            <p class="page-subtitle">Quản lý các danh mục hoạt động</p>
        </div>
        <a href="{{ route('admin.activity-types.create') }}">
            <button class="btn btn-light">Thêm danh mục</button>
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('admin.activity-types.index') }}" class="d-flex gap-3">
            <input type="text" name="search" class="form-control" placeholder="Tìm kiếm danh mục..."
                   value="{{ request('search') }}" style="max-width: 300px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Tìm kiếm
            </button>
            @if(request('search'))
                <a href="{{ route('admin.activity-types.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Xóa bộ lọc
                </a>
            @endif
        </form>
    </div>

    <div class="card-body">
        @if($activityTypes->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Chưa có danh mục nào</h4>
                <p class="text-muted">Tạo danh mục hoạt động đầu tiên để bắt đầu.</p>
                <a href="{{ route('admin.activity-types.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tạo danh mục đầu tiên
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên danh mục</th>
                            <th>Slug</th>
                            <th>Mô tả</th>
                            <th>Số bài viết</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activityTypes as $type)
                        <tr>
                            <td>{{ $type->id }}</td>
                            <td>
                                <strong>{{ $type->name }}</strong>
                            </td>
                            <td>
                                <code>{{ $type->slug }}</code>
                            </td>
                            <td>
                                {{ $type->description ?? 'Không có mô tả' }}
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $type->posts()->count() }}</span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.activity-types.show', $type->id) }}"
                                       class="btn btn-sm btn-info" title="Xem">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.activity-types.edit', $type->id) }}"
                                       class="btn btn-sm btn-warning" title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.activity-types.destroy', $type->id) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                title="Xóa" {{ $type->posts()->count() > 0 ? 'disabled' : '' }}>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($activityTypes->hasPages())
                <div class="card-footer">
                    {{ $activityTypes->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection