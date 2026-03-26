@extends('layouts.app')

@section('title', 'Thư viện ảnh')

@push('styles')
<style>
    .main-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-main);
    }

    .header-actions {
        display: flex;
        gap: 12px;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
    }

    .btn-secondary {
        background: var(--bg-card);
        color: var(--text-sub);
        border: 1px solid var(--border-soft);
    }

    .btn-secondary:hover {
        background: var(--primary-soft);
        color: var(--primary);
    }

    /* ALBUM GRID */
    .album-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .album-card {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .album-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.12);
    }

    .album-thumbnail {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, var(--primary-soft) 0%, var(--bg-soft) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        position: relative;
        overflow: hidden;
    }

    .album-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .album-count {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(37, 99, 235, 0.9);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .album-content {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .album-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 8px;
        line-height: 1.4;
    }

    .album-description {
        font-size: 13px;
        color: var(--text-sub);
        line-height: 1.5;
        margin-bottom: 16px;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .album-meta {
        font-size: 12px;
        color: var(--text-sub);
        margin-bottom: 16px;
    }

    .album-actions {
        display: flex;
        gap: 8px;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 8px;
        flex: 1;
        text-align: center;
    }

    .btn-view {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }

    .btn-view:hover {
        background: #16a34a;
        color: white;
    }

    .btn-edit {
        background: #f0f9ff;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .btn-edit:hover {
        background: #0369a1;
        color: white;
    }

    .btn-delete {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .btn-delete:hover {
        background: #dc2626;
        color: white;
    }

    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        color: var(--text-sub);
    }

    .empty-state-icon {
        font-size: 64px;
        margin-bottom: 16px;
    }

    .empty-state-title {
        font-size: 20px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 8px;
    }

    .empty-state-text {
        font-size: 14px;
        margin-bottom: 24px;
    }

    @media (max-width: 768px) {
        .album-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="dashboard-layout d-flex flex-column">
    <!-- MAIN HEADER -->
    <div class="main-header">
        <div>
            <h1 class="page-title"><i class="fa-solid fa-images" style="color: #8b5cf6;"></i> Thư viện ảnh</h1>
        </div>
        <div class="header-actions">
            @auth
            @if(auth()->user()->role === "admin")
            <a href="{{ route('admin.photo-albums.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-rotate" style="color: #3b82f6;"></i> Làm mới
            </a>
            <a href="{{ route('admin.photo-albums.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus" style="color: #fff;"></i> Tạo thư viện mới
            </a>
            @endif
            @endauth
        </div>
    </div>

    <div class="filter-bar mb-4 p-4 bg-white rounded-4 shadow-sm" style="border-radius: 16px;">
        <form method="GET" action="{{ route('admin.photo-albums.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label fw-bold text-secondary mb-2" style="font-size: 14px;">
                        <i class="fas fa-search me-1"></i> Tìm kiếm
                    </label>
                    <input type="text" name="search" class="form-control form-control-lg border-light bg-light"
                        style="border-radius: 10px; font-size: 15px;" placeholder="Tìm kiếm thư viện ảnh..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold text-secondary mb-2" style="font-size: 14px;">
                        <i class="far fa-calendar-alt me-1"></i> Năm
                    </label>
                    <select name="year" class="form-select form-select-lg border-light bg-light"
                        style="border-radius: 10px; font-size: 15px;">
                        <option value="">Tất cả</option>
                        @foreach($years as $yearChoice)
                        <option value="{{ $yearChoice }}" {{ request('year') == $yearChoice ? 'selected' : '' }}>
                            {{ $yearChoice }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100 btn-lg" type="submit"
                        style="border-radius: 10px; font-size: 15px; height: 48px; border: none; background: var(--primary);">
                        <i class="fas fa-filter me-1"></i> Lọc
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- ALBUM GRID -->
    <div class="album-grid">
        @forelse ($albums as $album)
        <div class="album-card">
            <div class="album-thumbnail">
                @php
                $urls = $album->danh_sach_anh_urls;
                $hasImages = is_array($urls) && count($urls) > 0;
                $placeholder = asset('images/placeholder.png');
                @endphp
                @if($hasImages)
                <img src="{{ $urls[0] }}" alt="{{ $album->tieu_de }}" onerror="this.src='{{ $placeholder }}'">
                <div class="album-count">{{ count($urls) }} ảnh</div>
                @else
                <span><i class="fa-solid fa-image" style="color: #8b5cf6;"></i></span>
                @endif
            </div>
            <div class="album-content">
                <h3 class="album-title">{{ $album->tieu_de }}</h3>
                @if($album->mo_ta)
                <p class="album-description">{{ $album->mo_ta }}</p>
                @endif
                <div class="album-meta">
                    <i class="far fa-calendar-alt"></i>
                    {{ $album->time ? $album->time->format('d/m/Y') : $album->created_at->format('d/m/Y') }}
                </div>
                <div class="album-actions">
                    @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.photo-albums.show', $album->id) : route('photo-albums.show', $album->id) }}"
                        class="btn btn-sm btn-view">
                        <i class="fa-solid fa-eye" style="color: #16a34a;"></i> Xem
                    </a>
                    @if(auth()->user()->role === "admin")
                    <a href="{{ route('admin.photo-albums.edit', $album->id) }}" class="btn btn-sm btn-edit">
                        <i class="fa-solid fa-pen-to-square" style="color: #0369a1;"></i> Sửa
                    </a>
                    <form action="{{ route('admin.photo-albums.destroy', $album->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-delete" style="width: 100%; cursor: pointer;"
                            onclick="return confirm('Bạn chắc chắn muốn xóa thư viện này?')">
                            <i class="fa-solid fa-trash-can" style="color: #dc2626;"></i> Xóa
                        </button>
                    </form>
                    @endif
                    @else
                    <a href="{{ route('photo-albums.show', $album->id) }}" class="btn btn-sm btn-view">
                        <i class="fa-solid fa-eye" style="color: #16a34a;"></i> Xem
                    </a>
                    @endauth
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-state-icon"><i class="fa-solid fa-images" style="color: #8b5cf6;"></i></div>
            <div class="empty-state-title">Chưa có thư viện ảnh nào</div>
            <p class="empty-state-text">Tạo thư viện ảnh đầu tiên để bắt đầu quản lý ảnh</p>
            <a href="{{ route('admin.photo-albums.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus" style="color: #fff;"></i> Tạo thư viện mới
            </a>
        </div>
        @endforelse
    </div>

    @if ($albums->hasPages())
    <div class="card-footer clearfix">
        {{ $albums->links() }}
    </div>
    @endif
</div>
@endsection