@extends('layouts.app')

@section('title', 'Sửa bài viết')

@section('content')
<div class="page-header">
    <h1 class="page-title">Sửa bài viết</h1>
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('admin.posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="title" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $post->title) }}"
            required>
        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">Link bài báo</label>
        <textarea name="content" id="content" class="form-control" rows="6">{{ old('content', $post->content) }}</textarea>
        @error('content') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-3">
        <label for="post_type_id" class="form-label">Loại bài viết <span class="text-danger">*</span></label>
        <select name="post_type_id" id="post_type_id" class="form-select" required>
            <option value="">-- Chọn loại bài viết --</option>

            @foreach($postTypes as $type)
            <option value="{{ $type->id }}" {{ old('post_type_id', $post->post_type_id) == $type->id ? 'selected' : '' }}>
                {{ $type->name }}
            </option>
            @endforeach
        </select>
        @error('post_type_id')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Trạng thái</label>
        <select name="status" id="status" class="form-select" required>
            <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>Nháp</option>
            <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Đã xuất bản
            </option>
        </select>
        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label for="thumbnail" class="form-label">Chọn ảnh đại diện</label>
        <div class="input-group">
            <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                    <i class="fa-solid fa-image"></i> Chọn
                </a>
            </span>
            <input id="thumbnail" class="form-control" type="text" name="thumbnail"
                value="{{ old('thumbnail', $post->thumbnail) }}" onfocus="this.blur()">
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;">
            @if (!empty($post->thumbnail))
            <img src="{{ asset(old('thumbnail', $post->getThumbnailUrlAttribute())) }}" style="height: 5rem;" alt="Thumbnail preview">
            @endif
        </div>
    </div>

    

    <!-- <div class="mb-3">
        <label for="excerpt" class="form-label">Link bài báo</label>
        <textarea name="excerpt" id="excerpt" class="form-control"
            rows="2">{{ old('excerpt', $post->excerpt) }}</textarea>
    </div> -->

    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Hủy</a>
</form>
@endsection

@push('scripts')
<script>
    $('#lfm').filemanager('image');
    // Nếu content rỗng khi submit thì tự động lấy giá trị từ excerpt
    document.querySelector('form').addEventListener('submit', function(e) {
        var content = document.getElementById('content');
        var excerpt = document.getElementById('excerpt');
        if (content && excerpt && !content.value.trim()) {
            content.value = excerpt.value;
        }
    });
</script>
@endpush