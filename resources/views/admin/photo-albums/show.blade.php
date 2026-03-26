@extends('layouts.app')

@section('title', $photoAlbum->tieu_de)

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

    .btn-secondary {
        background: var(--bg-card);
        color: var(--text-sub);
        border: 1px solid var(--border-soft);
    }

    .btn-secondary:hover {
        background: var(--primary-soft);
        color: var(--primary);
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

    /* ALBUM INFO */
    .album-info {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        padding: 32px;
        margin-bottom: 24px;
    }

    .album-title {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 16px;
    }

    .album-description {
        font-size: 14px;
        color: var(--text-sub);
        line-height: 1.6;
        margin-bottom: 16px;
    }

    .album-meta {
        display: flex;
        gap: 24px;
        font-size: 13px;
        color: var(--text-sub);
        padding-top: 16px;
        border-top: 1px solid var(--border-soft);
    }

    /* IMAGE GALLERY */
    .image-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .image-item {
        position: relative;
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-soft);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .image-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.12);
    }

    .image-item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        display: block;
    }

    .image-number {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: rgba(37, 99, 235, 0.9);
        color: white;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    /* LIGHTBOX */
    .lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 9999;
        animation: fadeIn 0.3s ease;
    }

    .lightbox.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lightbox-content {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lightbox-image {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        animation: zoomIn 0.3s ease;
    }

    .lightbox-counter {
        position: absolute;
        top: 20px;
        right: 20px;
        color: white;
        font-size: 16px;
        background: rgba(0, 0, 0, 0.5);
        padding: 12px 20px;
        border-radius: 20px;
    }

    .lightbox-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 24px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lightbox-nav:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .lightbox-prev {
        left: 20px;
    }

    .lightbox-next {
        right: 20px;
    }

    .lightbox-close {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 28px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lightbox-close:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes zoomIn {
        from {
            transform: scale(0.9);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-sub);
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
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

    @media (max-width: 768px) {
        .image-gallery {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }

        .image-item img {
            height: 150px;
        }

        .lightbox-nav {
            width: 40px;
            height: 40px;
            font-size: 20px;
        }

        .lightbox-prev {
            left: 10px;
        }

        .lightbox-next {
            right: 10px;
        }
    }
</style>
@endpush

@section('content')
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="dashboard-layout d-flex flex-column">
    <!-- MAIN HEADER -->
    <div class="main-header">
        <div>
            <h1 class="page-title"><i class="fa-solid fa-images" style="color: #8b5cf6;"></i> Thư viện ảnh</h1>
        </div>
        <div class="header-actions">
            <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.photo-albums.index') : route('photo-albums.index') }}" class="btn btn-secondary">
                ← Quay lại
            </a>
            @auth
            @if(auth()->user()->role === "admin")
            <a href="{{ route('admin.photo-albums.edit', $photoAlbum->id) }}" class="btn btn-edit">
                <i class="fa-solid fa-pen-to-square" style="color: #0369a1;"></i> Sửa
            </a>
            @endif
            @endauth
        </div>
    </div>

    <!-- ALBUM INFO -->
    <div class="album-info">
        <h2 class="album-title">{{ $photoAlbum->tieu_de }}</h2>
        @if($photoAlbum->mo_ta)
        <p class="album-description">{{ $photoAlbum->mo_ta }}</p>
        @endif
        <div class="album-meta">
            <span><i class="far fa-calendar-alt"></i>
                {{ $photoAlbum->time ? $photoAlbum->time->format('d/m/Y') : $photoAlbum->created_at->format('d/m/Y H:i') }}</span>
            <span><i class="fa-solid fa-camera" style="color: #8b5cf6;"></i> {{ $photoAlbum->danh_sach_anh ? count($photoAlbum->danh_sach_anh) : 0 }} ảnh</span>
            @if($photoAlbum->creator)
            <span><i class="fa-solid fa-user" style="color: #6366f1;"></i> {{ $photoAlbum->creator->name }}</span>
            @endif
        </div>
    </div>

    <!-- IMAGE GALLERY -->
    @if($photoAlbum->danh_sach_anh && count($photoAlbum->danh_sach_anh) > 0)
    <div class="image-gallery" id="imageGallery">
        @foreach($photoAlbum->danh_sach_anh_urls as $index => $mediaUrl)
        @php
            $ext = strtolower(pathinfo($mediaUrl, PATHINFO_EXTENSION));
        @endphp
        <div class="image-item" onclick="openLightbox({{ $index }})">
            @if(in_array($ext, ['mp4','avi','mov','webm','mpeg']))
                <video src="{{ $mediaUrl }}" controls style="width:100%;height:250px;background:#000;"></video>
            @else
                <img src="{{ $mediaUrl }}" alt="Image {{ $index + 1 }}">
            @endif
            <div class="image-number">{{ $index + 1 }}/{{ count($photoAlbum->danh_sach_anh) }}</div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fa-solid fa-images" style="color: #8b5cf6;"></i></div>
        <div class="empty-state-title">Thư viện ảnh trống</div>
        <p>Hiện chưa có ảnh trong thư viện này</p>
    </div>
    @endif
</div>

<!-- LIGHTBOX -->
<div id="lightbox" class="lightbox">
    <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
    <button class="lightbox-nav lightbox-prev" onclick="prevImage()">&#10094;</button>
    <div class="lightbox-content">
        <div id="lightboxMediaContainer"></div>
        <div class="lightbox-counter">
            <span id="currentIndex">1</span> / <span id="totalImages">1</span>
        </div>
    </div>
    <button class="lightbox-nav lightbox-next" onclick="nextImage()">&#10095;</button>
</div>

@push('scripts')
<!-- Hidden element to store images data for JS -->
<div id="imagesData" class="d-none" data-images='@json($photoAlbum->danh_sach_anh_urls ?? [])'></div>

<script>
    let images = [];
    try {
        const imagesDataElement = document.getElementById('imagesData');
        if (imagesDataElement && imagesDataElement.dataset.images) {
            images = JSON.parse(imagesDataElement.dataset.images);
        }
    } catch (e) {
        console.error('Failed to parse images data', e);
        images = [];
    }
    let currentImageIndex = 0;

    function getMediaHtml(url) {
        const ext = url.split('.').pop().toLowerCase();
        if (["mp4","avi","mov","webm","mpeg"].includes(ext)) {
            return `<video src="${url}" controls autoplay style="max-width:100vw;max-height:80vh;background:#000;"></video>`;
        } else {
            return `<img src="${url}" class="lightbox-image" alt="">`;
        }
    }

    function openLightbox(index) {
        currentImageIndex = index;
        const lightbox = document.getElementById('lightbox');
        const mediaContainer = document.getElementById('lightboxMediaContainer');
        mediaContainer.innerHTML = getMediaHtml(images[index]);
        document.getElementById('currentIndex').textContent = index + 1;
        document.getElementById('totalImages').textContent = images.length;
        lightbox.classList.add('active');
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.remove('active');
        document.getElementById('lightboxMediaContainer').innerHTML = '';
    }

    function nextImage() {
        if (images.length > 0) {
            currentImageIndex = (currentImageIndex + 1) % images.length;
            openLightbox(currentImageIndex);
        }
    }

    function prevImage() {
        if (images.length > 0) {
            currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
            openLightbox(currentImageIndex);
        }
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        const lightbox = document.getElementById('lightbox');
        if (!lightbox.classList.contains('active')) return;

        if (e.key === 'ArrowRight') nextImage();
        if (e.key === 'ArrowLeft') prevImage();
        if (e.key === 'Escape') closeLightbox();
    });

    // Close lightbox when clicking outside media
    document.getElementById('lightbox').addEventListener('click', function(e) {
        if (e.target === this) {
            closeLightbox();
        }
    });
</script>
@endpush
@endsection