@extends('layouts.app')

@section('title', 'Chi tiết danh mục hoạt động')

@section('content')
<div class="page-header">
    <div class="d-flex flex-row align-items-center justify-content-between w-100">
        <div>
            <h1 class="page-title">Chi tiết danh mục hoạt động</h1>
            <p class="page-subtitle">{{ $activityType->name }}</p>
        </div>
        <div>
            <a href="{{ route('admin.activity-types.edit', $activityType->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Chỉnh sửa
            </a>
            <a href="{{ route('admin.activity-types.index') }}" class="btn btn-secondary">
                <i class="fas fa-list"></i> Quay lại danh sách
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Thông tin danh mục</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="fw-bold" style="width: 200px;">ID:</td>
                        <td>{{ $activityType->id }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Tên danh mục:</td>
                        <td>{{ $activityType->name }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Slug:</td>
                        <td><code>{{ $activityType->slug }}</code></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Loại:</td>
                        <td>
                            <span class="badge bg-success">{{ $activityType->loai_posttypes }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Mô tả:</td>
                        <td>{{ $activityType->description ?? 'Không có mô tả' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Ngày tạo:</td>
                        <td>{{ $activityType->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Cập nhật lần cuối:</td>
                        <td>{{ $activityType->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Thống kê</h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <h2 class="text-primary">{{ $activityType->posts()->count() }}</h2>
                    <p class="text-muted mb-0">Bài viết hoạt động</p>
                </div>

                <hr>

                <div class="text-center">
                    <h4 class="text-success">{{ $activityType->posts()->where('status', 'published')->count() }}</h4>
                    <p class="text-muted mb-0">Đã xuất bản</p>
                </div>

                <div class="text-center mt-2">
                    <h4 class="text-warning">{{ $activityType->posts()->where('status', 'draft')->count() }}</h4>
                    <p class="text-muted mb-0">Bản nháp</p>
                </div>
            </div>
        </div>

        @if($activityType->posts()->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Bài viết gần đây</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($activityType->posts()->latest()->take(5) as $post)
                    <div class="list-group-item">
                        <h6 class="mb-1">
                            <a href="{{ route('posts.show', $post->slug) }}" target="_blank">
                                {{ Str::limit($post->title, 50) }}
                            </a>
                        </h6>
                        <small class="text-muted">
                            {{ $post->created_at->diffForHumans() }}
                            @if($post->status === 'draft')
                                <span class="badge bg-warning ms-1">Draft</span>
                            @endif
                        </small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection