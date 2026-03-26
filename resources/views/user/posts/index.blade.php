@extends('layouts.app')

@section('title', 'Danh sách tin tức')

@push('styles')
<style>
    /* ARTICLE CARD */
    .article-card {
        background: var(--bg-card);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-soft);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .article-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.15);
    }

    .article-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .article-body {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .article-category {
        display: inline-block;
        padding: 4px 12px;
        background: var(--primary-soft);
        color: var(--primary);
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .article-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 12px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .article-excerpt {
        font-size: 14px;
        color: var(--text-sub);
        margin-bottom: 16px;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex-grow: 1;
    }

    .article-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 16px;
        border-top: 1px solid var(--border-soft);
        font-size: 13px;
        color: var(--text-sub);
    }

    .article-author {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .author-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--primary-soft);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-weight: 600;
        font-size: 12px;
    }


    /* FILTER BAR */
    .filter-bar {
        background: var(--bg-card);
        padding: 20px;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        margin-bottom: 24px;
    }

    /* PAGINATION */
    .pagination .page-link {
        border-radius: 8px;
        margin: 0 4px;
        border: 1px solid var(--border-soft);
        color: var(--text-main);
    }

    .pagination .page-link:hover {
        background: var(--primary-soft);
        color: var(--primary);
        border-color: var(--primary);
    }

    .pagination .page-item.active .page-link {
        background: var(--primary);
        border-color: var(--primary);
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .article-image {
            height: 180px;
        }
    }
</style>
@endpush

@section('content')
<!-- HEADER -->
<header class="page-header">
    <h1 class="page-title">Danh sách tin tức</h1>
    <p class="page-subtitle">
        Cập nhật các hoạt động, sự kiện và thông tin mới nhất của đơn vị
    </p>
</header>

<!-- FILTER BAR -->
<div class="filter-bar">
    <form method="GET" action="{{ route('posts.index') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    <i class="bi bi-search"></i> Tìm kiếm
                </label>
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm bài viết..."
                    value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-tag"></i> Danh mục
                </label>
                <select name="post_type" class="form-select">
                    <option value="">Tất cả tin bài</option>
                    <option value="tin_tuc" {{ request('post_type') == 'tin_tuc' ? 'selected' : '' }}>
                        Tin tức
                    </option>
                    <option value="bai_viet" {{ request('post_type') == 'bai_viet' ? 'selected' : '' }}>
                        Bài viết
                    </option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">
                    <i class="bi bi-calendar"></i> Năm
                </label>
                <select name="year" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="2026" {{ request('year') == '2026' ? 'selected' : '' }}>2026</option>
                    <option value="2025" {{ request('year') == '2025' ? 'selected' : '' }}>2025</option>
                    <option value="2024" {{ request('year') == '2024' ? 'selected' : '' }}>2024</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100" type="submit">
                    <i class="bi bi-funnel"></i> Lọc
                </button>
            </div>
        </div>
    </form>
</div>

<!-- ARTICLES GRID -->
@if($posts->isEmpty())
<div class="text-center py-5">
    <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
    <h4 class="text-muted">Chưa có bài viết nào</h4>
    <p class="text-muted">Các bài viết sẽ được hiển thị tại đây khi có.</p>
</div>
@else
<div class="row g-4 mb-4">
    @foreach($posts as $post)
    <div class="col-md-6 col-lg-4">
        <div class="article-card">
            @php
                $contentRaw = trim(strip_tags($post->content));
                $isLink = filter_var($contentRaw, FILTER_VALIDATE_URL);
            @endphp
            @if($isLink)
                <a href="{{ $contentRaw }}" class="text-decoration-none text-dark" target="_blank" rel="noopener">
                    <img src="{{ empty($post->thumbnail) || $post->thumbnail == 'images/logo.png' ? asset('images/logo.png') : asset($post->getThumbnailUrlAttribute()) }}"
                        alt="{{ $post->title }}" class="article-image">
                    <div class="article-body">
                        <span class="article-category">{{ $post->postType->name ?? 'Tin tức' }}</span>
                        <h3 class="article-title">
                            {{ $post->title }}
                        </h3>
                        <p class="article-excerpt">{{ $post->excerpt }}</p>
                        <div class="article-meta">
                            <div class="article-author">
                                <div class="author-avatar">{{ substr($post->author->username, 0, 1) }}</div>
                                <span>{{ $post->author->username }}</span>
                            </div>
                            <span>
                                <i class="bi bi-calendar3"></i> {{ $post->created_at->format('d/m/Y') }}
                            </span>
                        </div>
                    </div>
                </a>
            @else
                <a href="{{ route('posts.show', $post->slug) }}" class="text-decoration-none text-dark">
                    <img src="{{ !empty($post->thumbnail) ? asset($post->getThumbnailUrlAttribute()) : 'https://via.placeholder.com/400x300/2563eb/ffffff?text=' . urlencode($post->title) }}"
                        alt="{{ $post->title }}" class="article-image">
                    <div class="article-body">
                        <span class="article-category">{{ $post->postType->name ?? 'Tin tức' }}</span>
                        <h3 class="article-title">
                            {{ $post->title }}
                        </h3>
                        <p class="article-excerpt">{{ $post->excerpt }}</p>
                        <div class="article-meta">
                            <div class="article-author">
                                <div class="author-avatar">{{ substr($post->author->username, 0, 1) }}</div>
                                <span>{{ $post->author->username }}</span>
                            </div>
                            <span>
                                <i class="bi bi-calendar3"></i> {{ $post->created_at->format('d/m/Y') }}
                            </span>
                        </div>
                    </div>
                </a>
            @endif
        </div>
    </div>
    @endforeach
</div>

<!-- PAGINATION -->
@if($posts->hasPages())
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center">
        {{ $posts->links() }}
    </ul>
</nav>
@endif
@endif
@endsection