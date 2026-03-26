@extends('layouts.app')

@section('title', 'Cấu hình chức năng nhiệm vụ')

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
        margin-bottom: 32px;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 12px;
        display: block;
        font-size: 16px;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--primary);
        display: flex;
        align-items: center;
        gap: 8px;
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

    /* SECTION SEPARATOR */
    .section-separator {
        border: none;
        border-top: 2px solid var(--border-soft);
        margin: 40px 0;
    }

    /* TINYMCE CONTAINER */
    .tinymce-container {
        margin-bottom: 24px;
    }
</style>
@endpush

@section('content')
    <div class="page-header">
        <h1 class="page-title">Cấu hình chức năng nhiệm vụ</h1>
        <p class="page-subtitle">Chỉnh sửa nội dung chức năng nhiệm vụ</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('overview.update.functions') }}">
            @csrf
            
            <!-- CHỨC NĂNG -->
            <div class="form-group">
                <label class="form-label">
                    <span><i class="fa-solid fa-cogs" style="color: #6366f1;"></i></span>
                    Chức năng
                </label>
                <div class="tinymce-container">
                    <textarea 
                        name="functions" 
                        id="functions" 
                        class="form-control"
                    >{{ $functions ?? '' }}</textarea>
                </div>
            </div>

            <hr class="section-separator">

            <!-- NHIỆM VỤ CỤ THỂ -->
            <div class="form-group">
                <label class="form-label">
                    <span><i class="fa-solid fa-list-check" style="color: #3b82f6;"></i></span>
                    Nhiệm vụ cụ thể
                </label>
                <div class="tinymce-container">
                    <textarea 
                        name="tasks" 
                        id="tasks" 
                        class="form-control"
                    >{{ $tasks ?? '' }}</textarea>
                </div>
            </div>

            <hr class="section-separator">

            <!-- ĐỊNH HƯỚNG PHÁT TRIỂN -->
            <div class="form-group">
                <label class="form-label">
                    <span><i class="fa-solid fa-rocket" style="color: #f59e0b;"></i></span>
                    Định hướng phát triển
                </label>
                <div class="tinymce-container">
                    <textarea 
                        name="development" 
                        id="development" 
                        class="form-control"
                    >{{ $development ?? '' }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                <a href="{{ route('overview.functions') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/tinymce/tinymce.min.js') }}"></script>
<script>
    // Initialize TinyMCE for Functions
    tinymce.init({
        selector: '#functions',
        license_key: 'gpl',
        height: 400,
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

    // Initialize TinyMCE for Tasks
    tinymce.init({
        selector: '#tasks',
        license_key: 'gpl',
        height: 400,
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

    // Initialize TinyMCE for Development
    tinymce.init({
        selector: '#development',
        license_key: 'gpl',
        height: 400,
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
</script>
@endpush