@extends('layouts.app')

@section('title', 'Danh sách hoạt động')

@section('content')
<div class="page-header">
    <div class="d-flex flex-row align-items-center justify-content-between w-100">
        <div>
            <h1 class="page-title">Hoạt động</h1>
            <p class="page-subtitle">Danh sách các hoạt động đã tổ chức</p>
        </div>
        @auth
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.activities.create') }}">
            <button class="btn btn-light">Thêm hoạt động</button>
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

@if($activities->isEmpty())
<p>Chưa có hoạt động nào.</p>
@else
<table id="activity_table" class="table table-bordered table-striped table-auto">
    <thead>
        <tr>
            <th>Post ID</th>
            <th>Tiêu đề</th>
            <th>Ngày tổ chức</th>
            <th>Địa điểm</th>
            <th>Loại hoạt động</th>
            <th>Số người tham gia</th>
            <th>Người tạo</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($activities as $activity)
        <tr>
            <td>{{ $activity->post_id }}</td>
            <td>{{ $activity->post->title ?? 'N/A' }}</td>
            <td>{{ $activity->ngay_to_chuc->format('d/m/Y') }}</td>
            <td>{{ $activity->dia_diem ?? 'N/A' }}</td>
            <td>{{ $activity->post->postType->name ?? $activity->loai_hoat_dong_text }}</td>
            <td>{{ $activity->so_nguoi_tham_gia ?? 'N/A' }}</td>
            <td>{{ $activity->creator->username ?? 'N/A' }}</td>
            <td>
                @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.activities.show', $activity->post_id) : route('activities.show', $activity->post_id) }}" class="btn btn-sm btn-info">
                    <i class="fa-solid fa-eye mr-1"></i>Xem
                </a>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.activities.edit', $activity->post_id) }}" class="btn btn-sm btn-primary">
                    <i class="fa-solid fa-edit mr-1"></i>Sửa
                </a>
                <form action="{{ route('admin.activities.destroy', $activity->post_id) }}" method="POST" class="d-inline delete-activity-form" id="delete-activity-{{ $activity->post_id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger confirmed-delete" data-name="hoạt động {{ $activity->post->title ?? 'này' }}">
                        <i class="fa-solid fa-trash mr-1"></i>Xóa
                    </button>
                </form>
                @endif
                @else
                <a href="{{ route('activities.show', $activity->post_id) }}" class="btn btn-sm btn-info">
                    <i class="fa-solid fa-eye mr-1"></i>Xem
                </a>
                @endauth
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@if($activities->hasPages())
<div class="card-footer clearfix">
    {{ $activities->links() }}
</div>
@endif
@endif
@endsection