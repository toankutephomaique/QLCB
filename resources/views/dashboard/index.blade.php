@extends('layouts.app')

@section('title', 'Sơ đồ tổ chức')

@push('styles')
<style>
    /* STATS */
    .stats-bar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: var(--bg-card);
        padding: 20px;
        border-radius: 12px;
        box-shadow: var(--shadow-soft);
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: white;
        flex-shrink: 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 4px 12px rgba(118, 75, 162, 0.3);
    }

    .stat-icon.total {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .stat-icon.captain {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }

    .stat-icon.deputy {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .stat-icon.officer {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .stat-details h3 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--text-main);
    }

    .stat-details p {
        font-size: 13px;
        color: var(--text-sub);
        margin: 0;
    }

    /* ORG TREE VERTICAL */
    .org-tree-container {
        width: 100%;
        padding: 32px;
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        margin-top: 24px;

    }

    .org-tree-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        position: relative;
    }

    /* scrollbar đẹp */
    .org-tree-wrapper::-webkit-scrollbar {
        height: 10px;
    }

    .org-tree-wrapper::-webkit-scrollbar-thumb {
        background: #6366f1;
        border-radius: 6px;
    }

    .section-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 24px;
        color: var(--text-main);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* TREE STRUCTURE */
    .tree {
        width: 100%;
        display: inline-flex;
        /* QUAN TRỌNG */
        flex-direction: column;
        align-items: center;
        min-width: max-content;
        /* bắt buộc để scroll */
        padding: 40px 80px;
        gap: 40px;
    }

    .tree-node {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    .node-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 24px;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        margin-bottom: 40px;
        min-width: 280px;
        text-align: center;
        position: relative;
        z-index: 1;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .node-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
    }

    .node-card.deputy {
        background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
    }

    .node-card.officer {
        background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
    }

    .node-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin: 0 auto 12px;
        border: 4px solid rgba(255, 255, 255, 0.3);
        overflow: hidden;
        background: rgba(255, 255, 255, 0.2);
    }

    .node-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .node-name {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .node-position {
        font-size: 14px;
        opacity: 0.95;
        margin-bottom: 4px;
    }

    .node-rank {
        font-size: 12px;
        opacity: 0.85;
    }

    /* Connector lines */
    .tree-node::before {
        content: '';
        position: absolute;
        top: 110px;
        left: 50%;
        width: 2px;
        height: 40px;
        background: linear-gradient(to bottom, var(--primary), transparent);
        transform: translateX(-50%);
    }

    .tree-node:first-child::before {
        display: none;
    }

    /* Children container */
    .tree-children {
        display: flex;
        gap: 24px;
        justify-content: center;
        flex-wrap: wrap;
        position: relative;
        padding-top: 20px;
    }

    .tree-children::before {
        content: '';
        position: absolute;
        top: -20px;
        left: 50%;
        width: 2px;
        height: 20px;
        background: var(--primary);
        transform: translateX(-50%);
    }

    .tree-children-group {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
    }

    /* Deputy level container */
    .deputy-level {
        display: flex;
        gap: 24px;
        justify-content: center;
        margin-bottom: 40px;
        position: relative;
    }

    .deputy-level::before {
        content: '';
        position: absolute;
        top: -40px;
        left: 15%;
        right: 15%;
        height: 2px;
        background: var(--primary);
    }

    .deputy-branch {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    .deputy-branch::before {
        content: '';
        position: absolute;
        top: -40px;
        left: 50%;
        width: 2px;
        height: 40px;
        background: var(--primary);
        transform: translateX(-50%);
    }

    /* Officers grid per deputy */
    .officers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, 220px);
        gap: 16px;
        margin-top: 30px;
        max-width: 800px;
    }

    .officer-card {
        background: white;
        border: 2px solid var(--border-soft);
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
    }

    .officer-card::before {
        content: '';
        position: absolute;
        top: -30px;
        left: 50%;
        width: 2px;
        height: 30px;
        background: var(--primary-soft);
        transform: translateX(-50%);
    }

    .officer-card:hover {
        transform: translateY(-2px);
        border-color: var(--primary);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.15);
    }

    .officer-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        margin: 0 auto 10px;
        border: 3px solid var(--primary-soft);
        overflow: hidden;
        background: #f3f4f6;
    }

    .officer-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .officer-name {
        font-size: 15px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 4px;
    }

    .officer-position {
        font-size: 13px;
        color: var(--primary);
        font-weight: 500;
    }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
        .deputy-level {
            flex-direction: column;
            gap: 40px;
        }

        .deputy-level::before {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 22px;
        }

        .org-tree-container {
            padding: 20px;
        }

        .node-card {
            min-width: 240px;
            padding: 16px 20px;
        }

        .officers-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<!-- HEADER -->
<header class="page-header">
    <h1 class="page-title">Sơ đồ tổ chức</h1>
    <p class="page-subtitle">
        Đội Sát hạch, cấp GPLX CGĐB - Phòng Cảnh sát Giao thông, Công an tỉnh Quảng Ninh
    </p>
</header>

<!-- STATS -->
<div class="stats-bar">
    <div class="stat-card">
        <div class="stat-icon total">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-details">
            <h3>{{ $totalOfficers }}</h3>
            <p>Tổng số CBCS</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon captain">
            <i class="fas fa-star"></i>
        </div>
        <div class="stat-details">
            <h3>{{ $doiTruongCount }}</h3>
            <p>Đội trưởng</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon deputy">
            <i class="fas fa-medal"></i>
        </div>
        <div class="stat-details">
            <h3>{{ $phoDoiTruongCount }}</h3>
            <p>Phó đội trưởng</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon officer">
            <i class="fas fa-user-tie"></i>
        </div>
        <div class="stat-details">
            <h3>{{ $canBoCount }}</h3>
            <p>Cán bộ</p>
        </div>
    </div>
</div>

{{--
<!-- ORG TREE (commented out) -->
<div class="org-tree-container">
    ...existing org chart code...
</div>
--}}

<!-- DANH SÁCH CƠ CẤU TỔ CHỨC -->
<div class="org-tree-container">
    <h2 class="section-title">
        <span><i class="fa-solid fa-sitemap" style="color: #10b981;"></i></span>
        Danh sách cơ cấu tổ chức
    </h2>

    <!-- ĐỘI TRƯỞNG -->
    <h3 class="mt-4 mb-2 font-bold text-lg">Đội trưởng</h3>
    <ul class="list-group mb-4">
        @forelse($doiTruongList as $officer)
        <li class="list-group-item d-flex align-items-center gap-3">
            <img src="{{ $officer->getAnhDaiDienUrlAttribute() ?? asset('images/default-avatar.png') }}" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
            <div>
                <div class="fw-bold">{{ $officer->ho_ten }}</div>
                <div class="text-muted small">{{ $officer->position->ten_chuc_danh ?? '' }} | {{ $officer->cap_bac }}</div>
            </div>
        </li>
        @empty
        <li class="list-group-item text-muted">Không có đội trưởng đang công tác.</li>
        @endforelse
    </ul>

    <!-- PHÓ ĐỘI TRƯỞNG -->
    <h3 class="mt-4 mb-2 font-bold text-lg">Phó đội trưởng</h3>
    <ul class="list-group mb-4">
        @forelse($phoDoiTruongList as $officer)
        <li class="list-group-item d-flex align-items-center gap-3">
            <img src="{{ $officer->getAnhDaiDienUrlAttribute() ?? asset('images/default-avatar.png') }}" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
            <div>
                <div class="fw-bold">{{ $officer->ho_ten }}</div>
                <div class="text-muted small">{{ $officer->position->ten_chuc_danh ?? '' }} | {{ $officer->cap_bac }}</div>
            </div>
        </li>
        @empty
        <li class="list-group-item text-muted">Không có phó đội trưởng đang công tác.</li>
        @endforelse
    </ul>

    <!-- TRƯỞNG PHÒNG -->
    <h3 class="mt-4 mb-2 font-bold text-lg">Trưởng phòng</h3>
    <ul class="list-group mb-4">
        @forelse($truongPhongList as $officer)
        <li class="list-group-item d-flex align-items-center gap-3">
            <img src="{{ $officer->getAnhDaiDienUrlAttribute() ?? asset('images/default-avatar.png') }}" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
            <div>
                <div class="fw-bold">{{ $officer->ho_ten }}</div>
                <div class="text-muted small">{{ $officer->position->ten_chuc_danh ?? '' }} | {{ $officer->cap_bac }}</div>
            </div>
        </li>
        @empty
        <li class="list-group-item text-muted">Không có trưởng phòng đang công tác.</li>
        @endforelse
    </ul>

    <!-- PHÓ TRƯỞNG PHÒNG -->
    <h3 class="mt-4 mb-2 font-bold text-lg">Phó trưởng phòng</h3>
    <ul class="list-group mb-4">
        @forelse($phoTruongPhongList as $officer)
        <li class="list-group-item d-flex align-items-center gap-3">
            <img src="{{ $officer->getAnhDaiDienUrlAttribute() ?? asset('images/default-avatar.png') }}" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
            <div>
                <div class="fw-bold">{{ $officer->ho_ten }}</div>
                <div class="text-muted small">{{ $officer->position->ten_chuc_danh ?? '' }} | {{ $officer->cap_bac }}</div>
            </div>
        </li>
        @empty
        <li class="list-group-item text-muted">Không có phó trưởng phòng đang công tác.</li>
        @endforelse
    </ul>

    <!-- CÁN BỘ -->
    <h3 class="mt-4 mb-2 font-bold text-lg">Cán bộ</h3>
    <ul class="list-group mb-4">
        @forelse($canBoList as $officer)
        <li class="list-group-item d-flex align-items-center gap-3">
            <img src="{{ $officer->getAnhDaiDienUrlAttribute() ?? asset('images/default-avatar.png') }}" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
            <div>
                <div class="fw-bold">{{ $officer->ho_ten }}</div>
                <div class="text-muted small">{{ $officer->position->ten_chuc_danh ?? '' }} | {{ $officer->cap_bac }}</div>
            </div>
        </li>
        @empty
        <li class="list-group-item text-muted">Không có cán bộ đang công tác.</li>
        @endforelse
    </ul>
</div>
@endsection
@php
$isLoggedIn = auth()->check();
$userRole = $isLoggedIn ? auth()->user()->role : null;
@endphp

@push('scripts')
<script>
    function viewDetail(id) {
        @if(!$isLoggedIn)
        window.location.href = "{{ route('login') }}";
        @elseif($userRole === 'admin')
        window.location.href = `/admin/officer/${id}`;
        @else
        window.location.href = `/officer/${id}`;
        @endif
    }
    $(document).ready(function() {
        console.log($('#department').val());
    });
</script>
@endpush