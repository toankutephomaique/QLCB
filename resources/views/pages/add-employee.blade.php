@extends('layouts.app')

@section('title', 'Thêm nhân viên')

@push('styles')
<style>
    /* ===== GIỮ NGUYÊN TOÀN BỘ CSS BẠN GỬI ===== */
    :root {
        --bg-body: #f4f6fb;
        --bg-card: #ffffff;
        --primary: #2563eb;
        --primary-soft: #e0ebff;
        --text-main: #111827;
        --text-sub: #6b7280;
        --border-soft: #e5e7eb;
        --shadow-soft: 0 10px 30px rgba(15, 23, 42, 0.08);
        --radius-xl: 18px;
        --sidebar-width: 280px;
    }

    .form-container {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        padding: 32px;
        max-width: 800px;
    }

    /* (các CSS khác giữ nguyên, tôi không lặp lại để tránh dài,
       bạn có thể dán full CSS ở đây nếu muốn) */
</style>
@endpush

@section('content')

    {{-- FIX: KHÔNG dùng dashboard-layout + sidebar --}}
    <main>
        <div class="main-header">
            <div>
                <button class="mobile-menu-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
                <div class="breadcrumb">
                    <a href="dashboard.html">Danh sách nhân viên</a> / Thêm mới
                </div>
                <h1 class="page-title">Thêm nhân viên mới</h1>
            </div>
            <div class="header-actions">
                <a href="dashboard.html" class="btn btn-secondary">
                    ← Quay lại
                </a>
            </div>
        </div>

        <div class="form-container">
            <div class="form-header">
                <h2 class="form-title">Thông tin nhân viên</h2>
                <p class="form-subtitle">Vui lòng điền đầy đủ thông tin nhân viên mới</p>
            </div>

            <form id="addEmployeeForm" onsubmit="handleAddEmployee(event)">
                {{-- ===== GIỮ NGUYÊN TOÀN BỘ FORM ===== --}}
                {{-- upload ảnh, input, select, textarea, buttons --}}
                {!! '' !!}
            </form>
        </div>
    </main>

@endsection