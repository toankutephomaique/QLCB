@extends('layouts.app')

@section('title', $post->title)

@section('content')
<!-- HEADER -->
<header class="page-header">
    <h1 class="page-title">{{ $post->title }}</h1>
    <p class="page-subtitle">
        <span class="article-category">{{ $post->postType->name ?? 'Tin tức' }}</span>
        <span class="mx-2">•</span>
        <span>{{ $post->author->username }}</span>
        <span class="mx-2">•</span>
        <span>{{ $post->created_at->format('d/m/Y H:i') }}</span>
    </p>
</header>

<!-- ARTICLE CONTENT -->
<div class="row">
    <div class="col-lg-8">
        <div class="article-content">
            @if($post->thumbnail)
            <div class="article-thumbnail mb-4">
                <img src="{{ asset($post->getThumbnailUrlAttribute()) }}" alt="{{ $post->title }}" class="img-fluid rounded">
            </div>
            @endif

            @if($post->excerpt)
            <div class="article-excerpt mb-4">
                <p class="lead">{{ $post->excerpt }}</p>
            </div>
            @endif

            <div class="article-body">
                {!! $post->content !!}
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="sidebar-info">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Thông tin bài viết</h5>
                </div>
                <div class="card-body">
                    <p><strong>Tác giả:</strong> {{ $post->author->username }}</p>
                    <p><strong>Ngày đăng:</strong> {{ $post->created_at->format('d/m/Y') }}</p>
                    <p><strong>Danh mục:</strong> {{ $post->postType->name ?? 'N/A' }}</p>
                    <p><strong>Trạng thái:</strong>
                        <span class="badge bg-success">{{ ucfirst($post->status) }}</span>
                    </p>
                </div>
            </div>

            @if($post->activity)
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Thông tin hoạt động</h5>
                </div>
                <div class="card-body">
                    <p><strong>Ngày tổ chức:</strong> {{ $post->activity->ngay_to_chuc->format('d/m/Y') }}</p>
                    <p><strong>Địa điểm:</strong> {{ $post->activity->dia_diem ?? 'Chưa cập nhật' }}</p>
                    <p><strong>Loại hoạt động:</strong> {{ $post->activity->loai_hoat_dong_text }}</p>
                    @if($post->activity->so_nguoi_tham_gia)
                    <p><strong>Số người tham gia:</strong> {{ $post->activity->so_nguoi_tham_gia }}</p>
                    @endif
                </div>
            </div>
            @endif

            <div class="mt-3">
                @if($post->postType && $post->postType->loai_posttypes === 'hoat_dong')
                <a href="{{ route('activities.index') }}" class="btn btn-outline-primary w-100">
                    <i class="fas fa-arrow-left me-2"></i> Quay lại hoạt động
                </a>
                @else
                <a href="{{ route('posts.index') }}" class="btn btn-outline-primary w-100">
                    <i class="fas fa-arrow-left me-2"></i> Quay lại tin bài
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .article-content {
        font-size: 16px;
        line-height: 1.6;
    }

    .article-content img {
        max-width: 100%;
        height: auto;
        margin: 20px 0;
        width: 100%;
    }

    .article-category {
        display: inline-block;
        padding: 4px 12px;
        background: var(--primary-soft);
        color: var(--primary);
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .article-excerpt {
        border-left: 4px solid var(--primary);
        padding-left: 20px;
        font-style: italic;
    }

    .sidebar-info .card {
        border: 1px solid var(--border-soft);
        border-radius: 12px;
    }
</style>
@endpush