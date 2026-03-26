@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="page-header">
    <h1 class="page-title">{{ $post->title }}</h1>
    <p class="page-subtitle">Ngày đăng: {{ $post->created_at->format('d/m/Y') }}</p>
</div>

<div class="container">
    <div>{!! nl2br(e($post->content)) !!}</div>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary mt-3">Quay lại</a>
</div>
@endsection
