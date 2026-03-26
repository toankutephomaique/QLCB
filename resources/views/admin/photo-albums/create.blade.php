@extends('layouts.app')

@section('title', 'Tạo thư viện ảnh mới')

@push('styles')
<style>
    /* MAIN CONTENT */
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

    /* FORM */
    .form-container {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        padding: 32px;
    }

    .form-header {
        margin-bottom: 32px;
    }

    .form-title {
        font-size: 20px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 8px;
    }

    .form-subtitle {
        color: var(--text-sub);
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-main);
        font-size: 14px;
    }

    .form-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--border-soft);
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-textarea {
        min-height: 100px;
        resize: vertical;
    }

    /* FILE UPLOAD */
    .upload-area {
        border: 2px dashed var(--border-soft);
        border-radius: 12px;
        padding: 32px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        background: var(--bg-soft);
    }

    .upload-area:hover {
        border-color: var(--primary);
        background: var(--primary-soft);
    }

    .upload-area.dragover {
        border-color: var(--primary);
        background: var(--primary-soft);
    }

    .upload-icon {
        font-size: 48px;
        margin-bottom: 16px;
    }

    .upload-text {
        font-size: 16px;
        font-weight: 500;
        color: var(--text-main);
        margin-bottom: 8px;
    }

    .upload-hint {
        font-size: 14px;
        color: var(--text-sub);
        margin-bottom: 16px;
    }

    .file-input {
        display: none;
    }

    /* IMAGE GALLERY */
    .image-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 12px;
        margin-top: 16px;
    }

    .image-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-soft);
        transition: all 0.3s ease;
    }

    .image-item:hover {
        transform: scale(1.05);
    }

    .image-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        display: block;
    }

    .image-remove {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 28px;
        height: 28px;
        background: rgba(220, 38, 38, 0.9);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: all 0.2s ease;
    }

    .image-remove:hover {
        background: #dc2626;
        transform: scale(1.1);
    }

    /* FORM ACTIONS */
    .form-actions {
        display: flex;
        gap: 16px;
        justify-content: flex-end;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid var(--border-soft);
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
    }

    @media (max-width: 768px) {
        .form-container {
            padding: 20px;
        }

        .form-grid {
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

<main>
    <div class="main-header">
        <div>
            <h1 class="page-title"><i class="fa-solid fa-images" style="color: #8b5cf6;"></i> Tạo thư viện ảnh mới</h1>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.photo-albums.index') }}" class="btn btn-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <div class="form-container">
        <div class="form-header">
            <h2 class="form-title">Thông tin thư viện</h2>
            <p class="form-subtitle">Tạo thư viện ảnh mới và tải lên ảnh</p>
        </div>

        <form id="albumForm" action="{{ route('admin.photo-albums.store') }}" method="POST">
            @csrf

            <!-- Tiêu đề -->
            <div class="form-group">
                <label for="tieu_de" class="form-label">Tiêu đề thư viện <span class="text-danger">*</span></label>
                <input type="text" id="tieu_de" name="tieu_de" class="form-input"
                    placeholder="Ví dụ: Hội nghị năm 2026, Đoàn công tác..." value="{{ old('tieu_de') }}" required>
                @error('tieu_de')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Mô tả -->
            <div class="form-group">
                <label for="mo_ta" class="form-label">Mô tả</label>
                <textarea id="mo_ta" name="mo_ta" class="form-input form-textarea"
                    placeholder="Mô tả chi tiết về thư viện ảnh này...">{{ old('mo_ta') }}</textarea>
                @error('mo_ta')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Thời gian -->
            <div class="form-group">
                <label for="time" class="form-label">Thời gian</label>
                <input type="date" id="time" name="time" class="form-input" value="{{ old('time') }}">
                @error('time')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Upload ảnh -->
            <div class="form-group">

                <label class="form-label">Chọn ảnh hoặc video <span class="text-danger">*</span></label>
                <div class="upload-area" onclick="document.getElementById('lfm').click()">
                    <div class="upload-icon"><i class="fa-solid fa-photo-film" style="color: #8b5cf6;"></i></div>
                    <div class="upload-text">Chọn ảnh hoặc video từ thư viện</div>
                    <div class="upload-hint">Bạn có thể chọn nhiều file ảnh/video cùng lúc</div>
                    <small class="text-muted">PNG, JPG, JPEG, MP4, AVI, MOV...</small>
                </div>

                <!-- Temporary input for file manager callback -->
                <input id="fileManagerInput" type="hidden">

                <!-- Persistent hidden input for form submission -->
                <input id="persistentImages" type="hidden" name="danh_sach_anh">

                <!-- Laravel File Manager Button -->
                <a id="lfm" data-input="fileManagerInput" class="d-none"></a>

                <!-- Image Gallery -->
                <div id="imageGallery" class="image-gallery"></div>

                @error('danh_sach_anh')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('admin.photo-albums.index') }}" class="btn btn-secondary">
                    Hủy bỏ
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk" style="color: #fff;"></i> Tạo thư viện
                </button>
            </div>
        </form>
    </div>
</main>

@push('scripts')
<script>
    let selectedImages = [];
    let isProcessing = false;

    $(document).ready(function() {
        // Function to normalize path for deduplication
        const normalizePath = (p) => {
            if (!p) return '';
            // Remove protocol and host if it's a full URL
            let url;
            try {
                url = new URL(p);
                p = url.pathname;
            } catch (e) {}
            // Remove leading / and storage/ prefix
            return p.replace(/^\/+/, '').replace(/^storage\//, '');
        };

        // Open File Manager and handle selection directly
        $('.upload-area').on('click', function() {
            if (isProcessing) return;

            var route_prefix = '/laravel-filemanager';
            window.open(route_prefix + '?type=media', 'FileManager', 'width=900,height=600');

            // Override LFM's callback to receive items array directly
            window.SetUrl = function(items) {
                isProcessing = true;
                const newImages = [];
                const currentNormalized = selectedImages.map(normalizePath);

                items.forEach(function(item) {
                    // Extract relative path from URL
                    const imagePath = item.url.replace(window.location.origin, '');
                    const norm = normalizePath(imagePath);

                    if (imagePath && !currentNormalized.includes(norm)) {
                        newImages.push(imagePath);
                        currentNormalized.push(norm);
                    }
                });

                if (newImages.length > 0) {
                    selectedImages = [...selectedImages, ...newImages];
                    renderGallery();
                }

                setTimeout(() => {
                    isProcessing = false;
                }, 500);
            };
        });
    });

    // Remove image from gallery
    function removeImage(imagePath) {
        selectedImages = selectedImages.filter(img => img !== imagePath);
        renderGallery();
    }

    // Helper to get full storage URL from relative path
    function getFullUrl(path) {
        if (!path) return '';
        if (path.startsWith('http') || path.startsWith('/')) {
            return path;
        }
        return '/storage/' + path;
    }

    // Render media gallery (ảnh hoặc video)
    function renderGallery() {
        const gallery = document.getElementById('imageGallery');
        gallery.innerHTML = '';

        selectedImages.forEach((file, index) => {
            const div = document.createElement('div');
            div.className = 'image-item';

            const fullUrl = getFullUrl(file);
            const encodedUrl = encodeURI(fullUrl);
            const escapedPath = file.replace(/'/g, "\\'").replace(/"/g, '\\"');
            const ext = file.split('.').pop().toLowerCase();
            let mediaHtml = '';
            if (["jpg","jpeg","png","gif","webp","bmp"].includes(ext)) {
                mediaHtml = `<img src="${encodedUrl}" alt="Media ${index+1}" onerror="console.error('Failed to load:', '${encodedUrl}')">`;
            } else if (["mp4","avi","mov","mpeg","webm"].includes(ext)) {
                mediaHtml = `<video src="${encodedUrl}" controls style="width:100%;height:120px;background:#000;"></video>`;
            } else {
                mediaHtml = `<span>${file}</span>`;
            }
            div.innerHTML = `
                ${mediaHtml}
                <button type="button" class="image-remove" onclick="removeImage('${escapedPath}'); return false;">✕</button>
            `;
            gallery.appendChild(div);
        });

        // Update PERSISTENT hidden input with JSON array
        const jsonData = JSON.stringify(selectedImages);
        const persistentInput = document.getElementById('persistentImages');
        persistentInput.value = jsonData;
    }

    // Form validation
    document.getElementById('albumForm').addEventListener('submit', function(e) {
        const tieuDe = document.getElementById('tieu_de').value.trim();
        const persistentInput = document.getElementById('persistentImages');
        const danhSachAnh = persistentInput.value;

        if (!tieuDe) {
            e.preventDefault();
            alert('Vui lòng nhập tiêu đề thư viện!');
            return false;
        }

        if (!danhSachAnh || danhSachAnh === '[]' || danhSachAnh === '') {
            e.preventDefault();
            alert('Vui lòng chọn ít nhất một ảnh!');
            return false;
        }

        try {
            const images = JSON.parse(danhSachAnh);
            if (!Array.isArray(images) || images.length === 0) {
                e.preventDefault();
                alert('Vui lòng chọn ít nhất một ảnh!');
                return false;
            }
        } catch (err) {
            e.preventDefault();
            alert('Có lỗi với dữ liệu ảnh: ' + err.message);
            return false;
        }
    });
</script>
@endpush
@endsection