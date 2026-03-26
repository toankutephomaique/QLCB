@extends('layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')
<div class="page-header">
    <div class="d-flex flex-row align-items-center justify-content-between w-100">
        <div>
            <h1 class="page-title">Bài viết</h1>
            <p class="page-subtitle">Danh sách các bài viết đã đăng</p>
        </div>
        @auth
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.posts.create') }}">
            <button class="btn btn-light">Thêm bài viết</button>
        </a>
        @endif
        @endauth
    </div>
</div>
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if($posts->isEmpty())
<p>Chưa có bài viết nào.</p>
@else
<table id="post_table" class="table table-bordered table-striped table-auto">
    <thead>
        <tr>
            <th>ID</th>
            <th>Thumbnail</th>
            <th>Tiêu đề</th>
            <!-- <th>Đường dẫn</th> -->
            <th>Loại bài viết</th>
            <th>Người viết</th>
            <th>Link bài báo</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($posts as $key => $post)
        <tr>
            <td>{{ $post->id }}</td>
            <td>
                @if($post->thumbnail)
                <img src="{{ asset($post->getThumbnailUrlAttribute()) }}" alt="Thumbnail" width="100">
                @else
                N/A
                @endif
            </td>
            <td>{{ $post->title }}</td>
            <!-- <td>{{ $post->slug }}</td> -->
            <td>{{ $post->postType->name ?? ""}}</td>
            <td>{{ $post->author->username }}</td>
            <td>{{ Str::limit($post->excerpt, 100) }}</td>
            <td>{{ $post->created_at->format('d/m/Y') }}</td>
            <td>
                @auth
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-sm btn-primary">
                    <i class="fa-solid fa-gavel mr-1"></i>Cập nhật
                </a>
                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST"
                    class="d-inline delete-post-form" id="delete-post-{{ $post->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger confirmed-delete"
                        data-name="bài viết {{ $post->title }}">
                        <i class="fa-solid fa-trash mr-1"></i>Xóa
                    </button>
                </form>
                @endif
                @endauth
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@if($posts->hasPages())
<div class="card-footer clearfix">
    {{ $posts->links() }}
</div>
@endif
@endif
@endsection