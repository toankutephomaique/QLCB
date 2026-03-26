@extends('layouts.app')

@section('title', 'Cấu hình lịch sử hình thành')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #fff;
        padding: 32px 28px;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        margin-bottom: 24px;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .page-subtitle {
        font-size: 15px;
        opacity: 0.9;
    }

    .card {
        background: var(--bg-card);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        padding: 32px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 8px;
        display: block;
        font-size: 15px;
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    .btn-secondary {
        background: var(--text-sub);
        color: white;
        margin-left: 12px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-secondary:hover {
        background: #4b5563;
        text-decoration: none;
        color: white;
    }

    /* TIMELINE SECTION */
    .timeline-section {
        margin-bottom: 40px;
        padding-bottom: 32px;
        border-bottom: 2px solid var(--border-soft);
    }

    .section-title {
        font-size: 20px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 24px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* REPEATER STYLES */
    .repeater-item {
        background: var(--bg-secondary);
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 16px;
        border: 1px solid var(--border-soft);
        position: relative;
    }

    .repeater-item .form-group {
        margin-bottom: 16px;
    }

    .repeater-item .form-group:last-child {
        margin-bottom: 0;
    }

    .remove-item-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #ef4444;
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .remove-item-btn:hover {
        background: #dc2626;
    }

    .add-item-btn {
        background: var(--primary);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        margin-top: 16px;
    }

    .add-item-btn:hover {
        background: #1d4ed8;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--border-soft);
        border-radius: 6px;
        font-size: 14px;
        background: var(--bg-card);
        color: var(--text-main);
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    /* PARTY SECTION */
    .party-section {
        margin-top: 32px;
    }
</style>
@endpush

@section('content')
    <div class="page-header">
        <h1 class="page-title">Cấu hình lịch sử hình thành</h1>
        <p class="page-subtitle">Chỉnh sửa nội dung lịch sử hình thành</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('overview.update.history') }}" id="historyForm">
            @csrf
            
            <!-- TIMELINE SECTION -->
            <div class="timeline-section">
                <h3 class="section-title">
                    <i class="fa-solid fa-scroll" style="color: #8b5cf6;"></i> Đội Sát hạch, cấp GPLX CGĐB
                </h3>
                
                <div id="timelineRepeater">
                    @foreach($timelineData as $index => $item)
                    <div class="repeater-item" data-index="{{ $index }}">
                        <button type="button" class="remove-item-btn" onclick="removeItem(this)" {{ count($timelineData) <= 1 ? 'style="display: none;"' : '' }}>
                            ×
                        </button>
                        
                        <div class="form-group">
                            <label class="form-label">Tiêu đề (Năm)</label>
                            <input type="text" name="timeline[{{ $index }}][title]" class="form-control" 
                                   value="{{ $item['title'] ?? '' }}" placeholder="Ví dụ: Năm 2023" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Nội dung</label>
                            <textarea name="timeline[{{ $index }}][content]" class="form-control" 
                                      placeholder="Nhập nội dung cho năm này..." required>{{ $item['content'] ?? '' }}</textarea>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <button type="button" class="add-item-btn" onclick="addItem()">
                    <i class="fa-solid fa-plus" style="color: #10b981;"></i> Thêm mục mới
                </button>
            </div>

            <!-- PARTY SECTION -->
            <div class="party-section">
                <div class="form-group">
                    <label class="form-label" for="partyContent">
                        <i class="fa-solid fa-flag" style="color: #ef4444;"></i> Chi bộ Đội Sát hạch
                    </label>
                    <textarea 
                        name="party_content" 
                        id="partyContent" 
                        class="form-control"
                    >{{ $partyContent }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                <a href="{{ route('overview.history') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/tinymce/tinymce.min.js') }}"></script>
<script>
    let itemIndex = {{ count($timelineData) }};

    // Add new repeater item
    function addItem() {
        const repeater = document.getElementById('timelineRepeater');
        const newItem = document.createElement('div');
        newItem.className = 'repeater-item';
        newItem.setAttribute('data-index', itemIndex);
        newItem.innerHTML = `
            <button type="button" class="remove-item-btn" onclick="removeItem(this)">
                ×
            </button>
            
            <div class="form-group">
                <label class="form-label">Tiêu đề (Năm)</label>
                <input type="text" name="timeline[${itemIndex}][title]" class="form-control" 
                       placeholder="Ví dụ: Năm 2023" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Nội dung</label>
                <textarea name="timeline[${itemIndex}][content]" class="form-control" 
                          placeholder="Nhập nội dung cho năm này..." required></textarea>
            </div>
        `;
        
        repeater.appendChild(newItem);
        itemIndex++;
        updateRemoveButtons();
    }

    // Remove repeater item
    function removeItem(button) {
        const item = button.closest('.repeater-item');
        item.remove();
        updateRemoveButtons();
        reorderIndices();
    }

    // Update remove buttons visibility
    function updateRemoveButtons() {
        const items = document.querySelectorAll('.repeater-item');
        const removeButtons = document.querySelectorAll('.remove-item-btn');
        
        if (items.length <= 1) {
            removeButtons.forEach(btn => btn.style.display = 'none');
        } else {
            removeButtons.forEach(btn => btn.style.display = 'flex');
        }
    }

    // Reorder form indices after removal
    function reorderIndices() {
        const items = document.querySelectorAll('.repeater-item');
        items.forEach((item, index) => {
            item.setAttribute('data-index', index);
            const titleInput = item.querySelector('input[name*="[title]"]');
            const contentTextarea = item.querySelector('textarea[name*="[content]"]');
            
            if (titleInput) titleInput.name = `timeline[${index}][title]`;
            if (contentTextarea) contentTextarea.name = `timeline[${index}][content]`;
        });
        itemIndex = items.length;
    }

    // Initialize TinyMCE for party content only
    tinymce.init({
        selector: '#partyContent',
        license_key: 'gpl',
        height: 600,
        plugins: `
            advlist anchor autolink autosave charmap code codesample directionality emoticons fullscreen
            help image importcss insertdatetime link lists media nonbreaking pagebreak preview
            quickbars save searchreplace table visualblocks visualchars wordcount
        `,
        toolbar: `
            undo redo | blocks fontfamily fontsize | bold italic underline strikethrough forecolor backcolor | 
            alignleft aligncenter alignright alignjustify | outdent indent | bullist numlist checklist | 
            link image media table | charmap emoticons | code codesample | ltr rtl | insertvars 
            removeformat preview fullscreen 
        `,
        menubar: 'file edit view insert format tools table help',
        fontsize_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt 48pt 72pt',
        font_family_formats: `
            Arial=arial,helvetica,sans-serif;
            Courier New=courier new,courier,monospace;
            Georgia=georgia,palatino,serif;
            Tahoma=tahoma,arial,helvetica,sans-serif;
            Times New Roman=times new roman,times,serif;
            Verdana=verdana,geneva,sans-serif;
        `,
        relative_urls: false,
        // các option khác
        file_picker_callback: function(callback, value, meta) {

            let x = window.innerWidth || document.documentElement.clientWidth;
            let y = window.innerHeight || document.documentElement.clientHeight;

            let type = 'image' === meta.filetype ? 'Images' : 'Files',
                cmsURL = '/laravel-filemanager?editor=tinymce5&type=' + type;

            // Đăng ký callback cho Filemanager
            lfmCallback = function(items) {
                const file = items[0];

                if (meta.filetype === 'image') {
                    callback(file.url, {
                        alt: file.name
                    });
                } else {
                    callback(file.url);
                }
            };

            tinymce.activeEditor.windowManager.openUrl({
                url: cmsURL,
                title: 'File Manager',
                width: x * 0.8,
                height: y * 0.8,
                resizable: true,
                close_previous: false,
                onMessage: (api, message) => {
                    callback(message.content);
                }
            });
        },
        image_caption: true,
        setup: function(editor) {
            editor.on('change keyup', function() {
                editor.save();
            });
        },
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateRemoveButtons();
    });
</script>
@endpush