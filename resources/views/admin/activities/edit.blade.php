@extends('layouts.app')

@section('title', 'Sửa hoạt động')

@section('content')
<div class="page-header">
    <div class="d-flex flex-row align-items-center justify-content-between w-100">
        <div>
            <h1 class="page-title">Sửa hoạt động</h1>
            <p class="page-subtitle">{{ $activity->post->title ?? 'N/A' }}</p>
        </div>
        <a href="{{ route('admin.activities.index') }}">
            <button class="btn btn-secondary">Quay lại danh sách</button>
        </a>
    </div>
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('admin.activities.update', $activity->post_id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Thông tin bài viết</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control"
                            value="{{ old('title', $activity->post->title ?? '') }}" required>
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Mô tả ngắn</label>
                        <textarea name="excerpt" id="excerpt" class="form-control" rows="3"
                            placeholder="Mô tả ngắn gọn về hoạt động">{{ old('excerpt', $activity->post->excerpt ?? '') }}</textarea>
                        @error('excerpt') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Nội dung chi tiết <span
                                class="text-danger">*</span></label>
                        <textarea name="content" id="content" class="form-control" rows="8"
                            placeholder="Chi tiết nội dung hoạt động">{{ old('content', $activity->post->content ?? '') }}</textarea>
                        @error('content') <small class="text-danger">{{ $message }}</small> @enderror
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
                    <div class="mb-3">
                        <label for="post_type_id" class="form-label">Loại hoạt động <span
                                class="text-danger">*</span></label>
                        <select name="post_type_id" id="post_type_id" class="form-select" required>
                            <option value="">-- Chọn loại hoạt động --</option>
                            @foreach($postTypes as $type)
                            <option value="{{ $type->id }}" {{ old('post_type_id', $activity->post->post_type_id ?? '') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('post_type_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ngay_to_chuc" class="form-label">Ngày tổ chức <span
                                class="text-danger">*</span></label>
                        <input type="date" name="ngay_to_chuc" id="ngay_to_chuc" class="form-control"
                            value="{{ old('ngay_to_chuc', $activity->ngay_to_chuc ? $activity->ngay_to_chuc->format('Y-m-d') : '') }}"
                            required>
                        @error('ngay_to_chuc') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="dia_diem" class="form-label">Địa điểm</label>
                        <input type="text" name="dia_diem" id="dia_diem" class="form-control"
                            value="{{ old('dia_diem', $activity->dia_diem ?? '') }}"
                            placeholder="Ví dụ: Phòng họp A1, tầng 2">
                        @error('dia_diem') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="so_nguoi_tham_gia" class="form-label">Số người tham gia</label>
                        <input type="number" name="so_nguoi_tham_gia" id="so_nguoi_tham_gia" class="form-control"
                            value="{{ old('so_nguoi_tham_gia', $activity->so_nguoi_tham_gia ?? '') }}" min="1"
                            placeholder="Ví dụ: 50">
                        @error('so_nguoi_tham_gia') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="thumbnail" class="form-label">Ảnh đại diện</label>
                        <div class="input-group">
                            <span class="input-group-btn">
                                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                                    <i class="fa-solid fa-image"></i> Chọn ảnh
                                </a>
                            </span>
                            <input id="thumbnail" class="form-control" type="text" name="thumbnail"
                                value="{{ old('thumbnail', $activity->thumbnail ?? $activity->post->thumbnail ?? '') }}"
                                onfocus="this.blur()">
                        </div>
                        <div id="holder" style="margin-top:15px;max-height:100px;">
                            @if (!empty(old('thumbnail', $activity->thumbnail ?? $activity->post->thumbnail ?? '')))
                            <img src="{{ asset(old('thumbnail', $activity->getThumbnailUrlAttribute() ?? $activity->getThumbnailUrlAttribute() ?? '')) }}"
                                style="height: 5rem;" alt="Thumbnail preview">
                            @endif
                        </div>
                        @error('thumbnail') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-save"></i> Cập nhật hoạt động
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Khởi tạo TinyMCE cho nội dung chi tiết
    tinymce.init({
        selector: '#content',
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
                    link image media table | charmap emoticons | code codesample | removeformat preview fullscreen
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
        file_picker_callback: function(callback, value, meta) {
            let x = window.innerWidth || document.documentElement.clientWidth;
            let y = window.innerHeight || document.documentElement.clientHeight;

            let type = 'image' === meta.filetype ? 'Images' : 'Files',
                cmsURL = '/laravel-filemanager?editor=tinymce5&type=' + type;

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
        }
    });

    // Khởi tạo file manager cho thumbnail
    $('#lfm').filemanager('image');

    // Validate form before submit
    $('form').on('submit', function(e) {
        var contentValue = $('textarea[name="content"]').val();
        if (!contentValue || contentValue.trim() === '') {
            alert('Nội dung không được để trống!');
            e.preventDefault();
            return false;
        }
    });
</script>
@endpush