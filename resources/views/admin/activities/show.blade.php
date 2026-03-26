@extends('layouts.app')

@section('title', $activity->post->title ?? 'Chi tiết hoạt động')

@section('content')
<div class="page-header">
    <div class="d-flex flex-row align-items-center justify-content-between w-100">
        <div>
            <h1 class="page-title">Chi tiết hoạt động</h1>
            <p class="page-subtitle">{{ $activity->post->title ?? 'N/A' }}</p>
        </div>
        <div>
            <a href="{{ route('admin.posts.edit', $activity->post_id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Chỉnh sửa
            </a>
            <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary">
                <i class="fas fa-list"></i> Quay lại danh sách
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Thông tin bài viết</h5>
            </div>
            <div class="card-body">
                <h4>{{ $activity->post->title ?? 'N/A' }}</h4>
                @if($activity->post->excerpt)
                <p class="text-muted">{{ $activity->post->excerpt }}</p>
                @endif
                <div class="mt-3">
                    {!! $activity->post->content ?? 'N/A' !!}
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Thông tin hoạt động</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="fw-bold" style="width: 150px;">Post ID:</td>
                        <td>{{ $activity->post_id }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Loại hoạt động:</td>
                        <td>
                            <span class="badge bg-primary">
                                {{ $activity->post->postType->name ?? $activity->loai_hoat_dong_text }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Ngày tổ chức:</td>
                        <td>{{ $activity->ngay_to_chuc->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Địa điểm:</td>
                        <td>{{ $activity->dia_diem ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Số người tham gia:</td>
                        <td>{{ $activity->so_nguoi_tham_gia ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Người tạo:</td>
                        <td>{{ $activity->creator->username ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Ngày tạo:</td>
                        <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Cập nhật lần cuối:</td>
                        <td>{{ $activity->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($activity->thumbnail)
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Thumbnail</h6>
            </div>
            <div class="card-body text-center">
                <img src="{{ asset($activity->getThumbnailUrlAttribute()) }}" alt="Thumbnail" class="img-fluid rounded">
            </div>
        </div>
        @endif
    </div>
</div>
@endsection