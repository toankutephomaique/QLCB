@extends('layouts.app')

@section('title', 'Trang chủ')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home-index.css') }}">
@endpush

@section('content')
<header class="page-header">
    <h1 class="page-title">Xin chào, {{ auth()->check() ? auth()->user()->username : 'Khách' }}!</h1>
    <p class="page-subtitle">
        Chào mừng bạn đến với Hệ thống quản lý cán bộ chiến sĩ - Đội Sát hạch, cấp GPLX CGĐB
    </p>
</header>

<div class="row">
    <div class="col-md-12">
        <div class="info-card">
            <h5><i class="fas fa-info-circle"></i> Thông tin hệ thống</h5>
            <p>Hệ thống quản lý cán bộ chiến sĩ được xây dựng để quản lý toàn bộ thông tin về:</p>
            <ul>
                <li>Thông tin cán bộ chiến sĩ</li>
                <li>Chức danh và vị trí công tác</li>
                <li>Quá trình đào tạo và bồi dưỡng</li>
                <li>Khen thưởng và kỷ luật</li>
                <li>Đánh giá hằng năm</li>
                <li>Hoạt động đơn vị</li>
            </ul>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="info-card">
            <h5><i class="fas fa-book"></i> Chức năng chính</h5>
            <div class="list-group">
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-user"></i> Xem thông tin cá nhân
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-history"></i> Quá trình công tác
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-graduation-cap"></i> Quá trình đào tạo
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-award"></i> Khen thưởng cá nhân
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="info-card">
            <h5><i class="fas fa-bell"></i> Thông báo</h5>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Chào mừng bạn đến với hệ thống!
            </div>
            <p class="text-muted mb-0">Hiện tại chưa có thông báo mới.</p>
        </div>
    </div>
</div>
@endsection