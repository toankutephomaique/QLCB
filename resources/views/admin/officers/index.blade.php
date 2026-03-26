@extends('layouts.app')

@section('title', 'Danh sách cán bộ')

@push('styles')
<style>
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

    .header-actions {
        display: flex;
        gap: 12px;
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

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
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

    /* EMPLOYEE LIST */
    .employee-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
    }

    .employee-card {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        padding: 20px;
        transition: all 0.3s ease;
    }

    .employee-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.12);
    }

    .employee-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
    }

    .employee-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        overflow: hidden;
        background: #e5e7eb;
    }

    .employee-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .employee-info h3 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .employee-role {
        font-size: 13px;
        color: var(--text-sub);
    }

    .employee-details {
        font-size: 14px;
        color: var(--text-sub);
        margin-bottom: 16px;
        line-height: 1.6;
    }

    .employee-actions {
        display: flex;
        gap: 8px;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 8px;
    }

    .btn-view {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }

    .btn-view:hover {
        background: #16a34a;
        color: white;
    }

    .btn-edit {
        background: #f0f9ff;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .btn-edit:hover {
        background: #0369a1;
        color: white;
    }

    .btn-delete {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .btn-delete:hover {
        background: #dc2626;
        color: white;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }

        .employee-grid {
            grid-template-columns: 1fr;
        }
    }

    .mobile-menu-btn {
        display: none;
        padding: 8px;
        background: var(--bg-card);
        border: 1px solid var(--border-soft);
        border-radius: 8px;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .mobile-menu-btn {
            display: block;
        }
    }

    /* FILTER FORM */
    .filter-section {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        padding: 24px;
        margin-bottom: 24px;
    }

    .filter-title {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 16px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 16px;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .filter-label {
        font-size: 13px;
        font-weight: 500;
        color: var(--text-main);
    }

    .filter-input,
    .filter-select {
        padding: 10px 14px;
        border: 2px solid var(--border-soft);
        border-radius: 10px;
        font-size: 14px;
        background: white;
        color: var(--text-main);
        transition: all 0.3s ease;
    }

    .filter-input:focus,
    .filter-select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .filter-input::placeholder {
        color: var(--text-sub);
    }

    .filter-actions {
        display: flex;
        gap: 10px;
    }

    .btn-filter {
        flex: 1;
        padding: 10px 16px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
    }

    .btn-clear {
        flex: 1;
        padding: 10px 16px;
        background: var(--bg-soft);
        color: var(--text-sub);
        border: 1px solid var(--border-soft);
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-clear:hover {
        background: #f3f4f6;
        color: var(--text-main);
    }

    @media (max-width: 768px) {
        .filter-form {
            grid-template-columns: 1fr;
        }

        .filter-actions {
            grid-column: 1 / -1;
            flex-direction: column;
        }

        .filter-actions {
            grid-column: 1 / -1;
            flex-direction: column;
        }
    }

    .section-header-modern {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: white;
        padding: 16px 24px;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        margin-bottom: 20px;
        border-left: 5px solid transparent;
    }

    .section-title-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .section-title-text h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        color: var(--text-main);
    }

    .section-title-text p {
        font-size: 12px;
        margin: 0;
        color: var(--text-sub);
    }

    .section-count-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
    }

    /* Specific Status Colors */
    .status-working {
        border-color: #10b981;
    }

    .status-working .section-icon-box {
        background: #d1fae5;
        color: #059669;
    }

    .status-working .section-count-badge {
        background: #ecfdf5;
        color: #059669;
    }

    .status-transferred {
        border-color: #f59e0b;
    }

    .status-transferred .section-icon-box {
        background: #fef3c7;
        color: #d97706;
    }

    .status-transferred .section-count-badge {
        background: #fffbeb;
        color: #d97706;
    }

    .status-retired {
        border-color: #ef4444;
    }

    .status-retired .section-icon-box {
        background: #fee2e2;
        color: #dc2626;
    }

    .status-retired .section-count-badge {
        background: #fef2f2;
        color: #dc2626;
    }

    .empty-state-card {
        background: rgba(243, 244, 246, 0.5);
        border: 2px dashed var(--border-soft);
        border-radius: var(--radius-xl);
        padding: 32px;
        text-align: center;
        color: var(--text-sub);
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
<div class="dashboard-layout d-flex flex-column">
    <!-- MAIN CONTENT -->
    <div class="main-header">
        <div>
            <h1 class="page-title">Danh sách cán bộ</h1>
        </div>
        <div class="header-actions">
            @auth
            @if(auth()->user()->role === "admin")
            <a href="{{ route('admin.officer.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-rotate" style="color: #3b82f6;"></i> Làm mới
            </a>
            <a href="{{ route('admin.officer.create') }}" class="btn btn-primary" id="addEmployeeBtn">
                <i class="fa-solid fa-plus" style="color: #fff;"></i> Thêm cán bộ
            </a>
            @endif
            @endauth
        </div>
    </div>

    <!-- FILTER SECTION -->
    @if(!request('chuc_danh_id'))
    <div class="filter-section">
        <div class="filter-title"><i class="fa-solid fa-filter" style="color: #6366f1;"></i> Bộ lọc</div>
        <form method="GET" action="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.officer.index') : route('officer.index') }}" class="filter-form">
            <!-- Search by Name -->
            <div class="filter-group">
                <label class="filter-label">Tên cán bộ</label>
                <input type="text" name="ho_ten" class="filter-input" placeholder="Nhập tên..."
                    value="{{ request('ho_ten') }}">
            </div>

            <!-- Filter by Rank -->
            <div class="filter-group">
                <label class="filter-label">Cấp bậc</label>
                <select name="cap_bac" class="filter-select">
                    <option value="">-- Tất cả cấp bậc --</option>
                    @foreach ($capBacList as $cap)
                    <option value="{{ $cap }}" {{ request('cap_bac') === $cap ? 'selected' : '' }}>
                        {{ $cap }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter by Position -->
            <div class="filter-group">
                <label class="filter-label">Chức danh</label>
                <select name="chuc_danh_id" class="filter-select">
                    <option value="">-- Tất cả chức danh --</option>
                    @foreach ($positions as $position)
                    <option value="{{ $position->id }}" {{ request('chuc_danh_id') == $position->id ? 'selected' : '' }}>
                        {{ $position->ten_chuc_danh }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Actions -->
            <div class="filter-actions">
                <button type="submit" class="btn-filter">
                    <i class="fa-solid fa-magnifying-glass" style="color: #fff;"></i> Tìm kiếm
                </button>
                <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.officer.index') : route('officer.index') }}" class="btn-clear">
                    <i class="fa-solid fa-xmark" style="color: #6c757d;"></i> Xóa lọc
                </a>
            </div>
        </form>
    </div>
    @endif

    @if(isset($groups))
    @php
    $groupConfig = [
    'working' => [
    'title' => 'Đang công tác',
    'desc' => 'Cán bộ đang làm việc tại đơn vị',
    'icon' => 'fas fa-user-check',
    'class' => 'status-working'
    ],
    'transferred' => [
    'title' => 'Chuyển công tác',
    'desc' => 'Cán bộ đã chuyển sang đơn vị khác',
    'icon' => 'fas fa-exchange-alt',
    'class' => 'status-transferred'
    ],
    'retired' => [
    'title' => 'Nghỉ hưu',
    'desc' => 'Cán bộ đã nghỉ hưu theo quy định',
    'icon' => 'fas fa-chair',
    'class' => 'status-retired'
    ]
    ];
    @endphp

    @foreach($groups as $key => $groupOfficers)
    @php $config = $groupConfig[$key]; @endphp
    <div class="section-group mb-5">
        <!-- Section Header -->
        <div class="section-header-modern {{ $config['class'] }}">
            <div class="section-title-wrap">
                <div class="section-icon-box">
                    <i class="{{ $config['icon'] }}"></i>
                </div>
                <div class="section-title-text">
                    <h3>{{ $config['title'] }}</h3>
                    <p>{{ $config['desc'] }}</p>
                </div>
            </div>
            <div class="section-count-badge">
                {{ count($groupOfficers) }} cán bộ
            </div>
        </div>

        @if(count($groupOfficers) > 0)
        <div class="employee-grid">
            @foreach($groupOfficers as $employee)
            <div class="employee-card">
                <div class="employee-header">
                    <div class="employee-avatar">
                        <img src="{{ asset($employee->getAnhDaiDienUrlAttribute()) }}" alt="{{ $employee->ho_ten }}"
                            onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                    </div>
                    <div class="employee-info">
                        <h3>{{ $employee->ho_ten }}</h3>
                        <div class="employee-role">{{ $employee->position->ten_chuc_danh ?? 'Chưa cập nhật' }}</div>
                    </div>
                </div>
                <div class="employee-details">
                    {{ Str::limit($employee->ghi_chu, 100) }}
                </div>
                <div class="employee-actions">
                    @auth
                    <a
                        @if (auth()->user()->role === 'admin')
                        href="{{ route('admin.officer.show', $employee->id) }}"
                        @else
                        href="{{ route('officer.show', $employee->id) }}"
                        @endif
                        class="btn btn-sm btn-view">
                        <i class="fas fa-eye"></i> Xem
                    </a>
                    @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.officer.edit', $employee->id) }}" class="btn btn-sm btn-edit">
                        <i class="fas fa-edit"></i> Sửa
                    </a>
                    <form action="{{ route('admin.officer.destroy', $employee->id) }}" method="POST"
                        style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-delete confirmed-delete"
                            onclick="return confirm('Bạn có chắc chắn muốn xóa?')"
                            data-name="cán bộ {{ $employee->ho_ten }}">
                            <i class="fas fa-trash"></i> Xóa
                        </button>
                    </form>
                    @endif
                    @else
                    <a href="{{ route('officer.show', $employee->id) }}" class="btn btn-sm btn-view">
                        <i class="fas fa-eye"></i> Xem
                    </a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state-card">
            <i class="{{ $config['icon'] }} mb-3" style="font-size: 32px; opacity: 0.5;"></i>
            <p class="mb-0">Chưa có danh sách cán bộ {{ Str::lower($config['title']) }}</p>
        </div>
        @endif
    </div>
    @endforeach

    @else
    <!-- Default Grid View -->
    <div class="employee-grid mb-4" id="employeeGrid">
        @forelse ($officers as $key => $employee)
        <div class="employee-card">
            <div class="employee-header">
                <div class="employee-avatar">
                    <img src="{{ asset($employee->getAnhDaiDienUrlAttribute()) }}" alt="{{ $employee->ho_ten }}"
                        onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                </div>
                <div class="employee-info">
                    <h3>{{ $employee->ho_ten }}</h3>
                    <div class="employee-role">{{ $employee->position->ten_chuc_danh ?? 'Chưa cập nhật' }}</div>
                </div>
            </div>
            <div class="employee-details">
                {{ Str::limit($employee->ghi_chu, 100) }}
            </div>
            <div class="employee-actions">
                @auth
                <a
                    @if (auth()->user()->role === 'admin')
                    href="{{ route('admin.officer.show', $employee->id) }}"
                    @else
                    href="{{ route('officer.show', $employee->id) }}"
                    @endif
                    class="btn btn-sm btn-view">
                    <i class="fa-solid fa-eye" style="color: #16a34a;"></i> Xem
                </a>
                @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.officer.edit', $employee->id) }}" class="btn btn-sm btn-edit">
                    <i class="fa-solid fa-pen-to-square" style="color: #0369a1;"></i> Sửa
                </a>
                <form action="{{ route('admin.officer.destroy', $employee->id) }}" method="POST"
                    style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-delete confirmed-delete"
                        onclick="return confirm('Bạn có chắc chắn muốn xóa?')"
                        data-name="cán bộ {{ $employee->ho_ten }}">
                        <i class="fa-solid fa-trash-can" style="color: #dc2626;"></i> Xóa
                    </button>
                </form>
                @endif
                @else
                <a href="{{ route('officer.show', $employee->id) }}" class="btn btn-sm btn-view">
                    <i class="fa-solid fa-eye" style="color: #16a34a;"></i> Xem
                </a>
                @endauth
            </div>
        </div>
        @empty
        <p>Chưa có cán bộ nào.</p>
        @endforelse
    </div>
    @if ($officers->hasPages())
    <div class="card-footer clearfix">
        {{ $officers->links() }}
    </div>
    @endif
    @endif
</div>
@endsection