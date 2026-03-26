<style>
    /* SIDEBAR */
    .sidebar {
        width: var(--sidebar-width);
        background: var(--bg-card);
        box-shadow: var(--shadow-soft);
        position: fixed;
        height: 100vh;
        left: 0;
        top: 0;
        z-index: 1000;
        overflow-y: auto;
    }

    .sidebar-header {
        padding: 24px 20px;
        border-bottom: 1px solid var(--border-soft);
    }

    .sidebar-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 4px;
    }

    .sidebar-subtitle {
        font-size: 10px;
        color: var(--text-sub);
    }

    .sidebar-nav {
        padding: 20px 0;
    }

    .nav-section {
        margin-bottom: 24px;
    }

    .nav-section-title {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--text-sub);
        padding: 0 32px;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
    }

    .nav-item {
        margin: 0 16px 8px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        text-decoration: none;
        color: var(--text-sub);
        border-radius: 12px;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .nav-link:hover {
        background: var(--primary-soft);
        color: var(--primary);
    }

    .nav-link.active {
        background: var(--primary);
        color: white;
    }

    .nav-icon {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .sidebar-user {
        position: sticky;
        bottom: 0;
        padding: 16px;
        margin: 16px;
        background: #f9fafb;
        border-radius: 12px;
        border: 1px solid var(--border-soft);
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }

    .user-details h4 {
        font-size: 14px;
        margin-bottom: 2px;
    }

    .user-details p {
        font-size: 12px;
        color: var(--text-sub);
        margin: 0;
    }

    .logout-btn {
        width: 100%;
        padding: 8px 12px;
        background: transparent;
        border: 1px solid var(--border-soft);
        border-radius: 8px;
        color: var(--text-sub);
        cursor: pointer;
        font-size: 12px;
        transition: all 0.3s ease;
    }

    .logout-btn:hover {
        background: #fee2e2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .submenu {
        margin-top: 4px;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .submenu-icon {
        margin-left: auto;
    }

    .nav-link.active-parent {
        background: var(--primary-soft);
        color: var(--primary);
    }

    /* Custom Scrollbar for Submenu */
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: var(--border-soft);
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: var(--text-sub);
    }
</style>

@php
$postMenuOpen = request()->routeIs('admin.posts.*') || request()->routeIs('admin.post-types.*');
$employeeMenuOpen = request()->routeIs('admin.employees.*') || request()->routeIs('admin.officer.*') || request()->routeIs('officer.*');
$configMenuOpen = request()->routeIs('overview.config.*');
$activityMenuOpen = request()->routeIs('admin.activities.*') || request()->routeIs('admin.activity-types.*');

$capBacList = [
'Đại tướng',
'Thượng tướng',
'Trung tướng',
'Thiếu tướng',
'Đại tá',
'Thượng tá',
'Trung tá',
'Thiếu tá',
'Đại úy',
'Thượng úy',
'Trung úy',
'Thiếu úy',
'Thượng sĩ',
'Trung sĩ',
'Hạ sĩ',
'Thượng binh',
'Hạ binh',
'Học viên',
];
@endphp

<aside class="sidebar">
    <!-- Header -->
    <div class="sidebar-header d-flex align-items-center">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mb-0" style="width: 40px;">
        <p class="sidebar-subtitle mb-0 ps-2">ĐỘI SÁT HẠCH, CẤP GIẤY PHÉP LÁI XE CƠ GIỚI ĐƯỜNG BỘ, PHÒNG CẢNH SÁT GIAO
            THÔNG, CÔNG AN TỈNH QUẢNG NINH
        </p>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        {{-- định nghĩa các route của admin --}}
        @auth
        @if (auth()->user()->role === 'admin')
        <div class="nav-section">
            <div class="nav-section-title">Quản trị hệ thống</div>
            <!-- Admin menu con -->
            <div class="nav-item">
                <a href="javascript:void(0)" class="nav-link {{ $configMenuOpen ? 'active-parent' : '' }}"
                    onclick="toggleSubMenu('configSubmenu', event)">
                    <span class="nav-icon"><i class="fa-solid fa-screwdriver-wrench" style="color: #6366f1;"></i></span>
                    <span>Chức năng nhiệm vụ</span>
                    <i class="fas fa-chevron-down ms-auto submenu-icon" id="configSubmenuIcon"
                        style="transition: transform 0.3s ease; {{ $configMenuOpen ? 'transform: rotate(180deg);' : '' }}"></i>
                </a>

                <ul id="configSubmenu" class="submenu"
                    style="list-style:none; padding-left:20px; {{ $configMenuOpen ? '' : 'display:none;' }}">
                    <li class="nav-item">
                        <a href="{{ route('overview.config.introduction') }}"
                            class="nav-link {{ request()->routeIs('overview.config.introduction') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-file-lines" style="color: #6366f1;"></i></span>
                            Cấu hình lời nói đầu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('overview.config.history') }}"
                            class="nav-link {{ request()->routeIs('overview.config.history') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-scroll" style="color: #6366f1;"></i></span>
                            Cấu hình lịch sử hình thành
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('overview.config.functions') }}"
                            class="nav-link {{ request()->routeIs('overview.config.functions') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-gear" style="color: #6366f1;"></i></span>
                            Cấu hình chức năng nhiệm vụ
                        </a>
                    </li>
                </ul>
            </div>
            <!-- Admin menu con -->
            <div class="nav-item">
                <a href="javascript:void(0)" class="nav-link {{ $employeeMenuOpen ? 'active-parent' : '' }}"
                    onclick="toggleSubMenu('employeeSubmenu', event)">
                    <span class="nav-icon"><i class="fas fa-file-alt" style="color: #06b6d4;"></i></span>
                    <span>Quản lý cán cán bộ</span>
                    <i class="fas fa-chevron-down ms-auto submenu-icon" id="employeeSubmenuIcon"
                        style="transition: transform 0.3s ease; {{ $employeeMenuOpen ? 'transform: rotate(180deg);' : '' }}"></i>
                </a>

                <ul id="employeeSubmenu" class="submenu"
                    style="list-style:none; padding-left:20px; {{ $employeeMenuOpen ? '' : 'display:none;' }}">
                    <li class="nav-item">
                        <a href="{{ route('admin.officer.index') }}"
                            class="nav-link {{ request()->routeIs('admin.officer.index') && !request('chuc_danh_id') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-users" style="color: #6366f1;"></i></span> Danh sách cán bộ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.officer.create') }}"
                            class="nav-link {{ request()->routeIs('admin.officer.create') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-plus" style="color: #6366f1;"></i></span> Thêm cán bộ
                        </a>
                    </li>

                    <li class="nav-section-title mt-3 mb-2 ps-3 text-muted" style="font-size: 10px; font-weight: 700;">
                        THEO CHỨC DANH</li>

                    <div class="custom-scrollbar" style="max-height: 300px; overflow-y: auto; padding-right: 2px;">
                        @php
                        $sidebarPositions = \App\Models\Position::all();
                        @endphp
                        @foreach ($sidebarPositions as $position)
                        <li class="nav-item">
                            <a href="{{ route('admin.officer.index', ['chuc_danh_id' => $position->id]) }}"
                                class="nav-link {{ request('chuc_danh_id') == $position->id ? 'active' : '' }}"
                                style="padding: 8px 16px; font-size: 13px;">
                                <span class="nav-icon" style="font-size: 10px; width: 20px;"><i class="fas fa-circle"
                                        style="font-size: 6px; color: #06b6d4;"></i></span> {{ $position->ten_chuc_danh }}
                            </a>
                        </li>
                        @endforeach
                    </div>
                </ul>
            </div>

            <div class="nav-item">
                <a href="{{ route('admin.positions.index') }}" class="nav-link">
                    <span class="nav-icon"><i class="fas fa-briefcase" style="color: #14b8a6;"></i></span>
                    <span>Chức danh</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.departments.index') }}" class="nav-link">
                    <span class="nav-icon"><i class="fas fa-building" style="color: #f59e0b;"></i></span>
                    <span>Phòng ban</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.rewards-disciplines.index') }}"
                    class="nav-link {{ request()->routeIs('admin.rewards-disciplines.index') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fa-solid fa-medal" style="color: #6366f1;"></i></span>
                    <span>Khen thưởng - Kỷ luật</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="javascript:void(0)" class="nav-link {{ $postMenuOpen ? 'active-parent' : '' }}"
                    onclick="toggleSubMenu('postSubmenu', event)">
                    <span class="nav-icon"><i class="fas fa-file-alt" style="color: #ec4899;"></i></span>
                    <span>Quản lý Bài viết</span>
                    <i class="fas fa-chevron-down ms-auto submenu-icon" id="postSubmenuIcon"
                        style="transition: transform 0.3s ease; {{ $postMenuOpen ? 'transform: rotate(180deg);' : '' }}"></i>
                </a>

                <ul id="postSubmenu" class="submenu"
                    style="list-style:none; padding-left:20px; {{ $postMenuOpen ? '' : 'display:none;' }}">
                    <li class="nav-item">
                        <a href="{{ route('admin.posts.index') }}"
                            class="nav-link {{ request()->routeIs('admin.posts.index') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-list-ul" style="color: #ec4899;"></i></span>
                            Danh sách bài viết
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.posts.create') }}"
                            class="nav-link {{ request()->routeIs('admin.posts.create') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-plus" style="color: #ec4899;"></i></span>
                            Thêm bài viết
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.post-types.index') }}"
                            class="nav-link {{ request()->routeIs('admin.post-types.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-tags" style="color: #ec4899;"></i></span>
                            Quản lý danh mục
                        </a>
                    </li>
                </ul>
            </div>
            {{-- quản lý hoạt động --}}
            <div class="nav-item">
                <a href="javascript:void(0)" class="nav-link {{ $activityMenuOpen ? 'active-parent' : '' }}"
                    onclick="toggleSubMenu('activitySubmenu', event)">
                    <span class="nav-icon"><i class="fa-solid fa-calendar-days" style="color: #6366f1;"></i></span>
                    <span>Quản lý hoạt động</span>
                    <i class="fas fa-chevron-down ms-auto submenu-icon" id="activitySubmenuIcon"
                        style="transition: transform 0.3s ease; {{ $activityMenuOpen ? 'transform: rotate(180deg);' : '' }}"></i>
                </a>

                <ul id="activitySubmenu" class="submenu"
                    style="list-style:none; padding-left:20px; {{ $activityMenuOpen ? '' : 'display:none;' }}">
                    <li class="nav-item">
                        <a href="{{ route('admin.activities.index') }}"
                            class="nav-link {{ request()->routeIs('admin.activities.index') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-clipboard-list" style="color: #6366f1;"></i></span>
                            Danh sách hoạt động
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.activities.create') }}"
                            class="nav-link {{ request()->routeIs('admin.activities.create') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-plus" style="color: #6366f1;"></i></span>
                            Thêm hoạt động
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.activity-types.index') }}"
                            class="nav-link {{ request()->routeIs('admin.activity-types.index') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-tag" style="color: #6366f1;"></i></span>
                            Quản lý danh mục hoạt động
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Quản lý thư viện ảnh --}}
            <div class="nav-item">
                <a href="{{ route('admin.photo-albums.index') }}"
                    class="nav-link {{ request()->routeIs('admin.photo-albums.index') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-images" style="color: #a855f7;"></i></span>
                    <span>Quản lý Thư viện ảnh</span>
                </a>
            </div>
            {{-- quản lý tệp tin --}}
            <div class="nav-item">
                <a href="{{ route('unisharp.lfm.show') }}" class="nav-link" target="_blank">
                    <span class="nav-icon"><i class="fas fa-file" style="color: #3b82f6;"></i></span>
                    <span>Quản lý tệp tin</span>
                </a>
            </div>
        </div>
        @endif
        @endauth
        {{-- định nghĩa các route của user --}}
        <div class="nav-section">
            <div class="nav-section-title">Tổng quan</div>
            {{-- <div class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-home"></i></span>
            <span>Trang chủ</span>
            </a>
        </div> --}}
        <div class="nav-item">
            <a href="{{ route('overview.introduction') }}"
                class="nav-link {{ request()->routeIs('overview.introduction') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid fa-file-lines" style="color: #6366f1;"></i></span>Lời nói đầu</a>
        </div>
        <div class="nav-item">
            <a href="{{ route('overview.history') }}"
                class="nav-link {{ request()->routeIs('overview.history') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid fa-scroll" style="color: #6366f1;"></i></span>
                Lịch sử hình thành
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('overview.functions') }}"
                class="nav-link {{ request()->routeIs('overview.functions') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid fa-gear" style="color: #6366f1;"></i></span>
                Chức năng, nhiệm vụ
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-sitemap" style="color: #8b5cf6;"></i></span>
                <span>Sơ đồ tổ chức</span>
            </a>
        </div>

        @if(!auth()->check() || auth()->user()->role !== 'admin')
        <div class="nav-item">
            <a href="javascript:void(0)" class="nav-link {{ $employeeMenuOpen ? 'active-parent' : '' }}"
                onclick="toggleSubMenu('userEmployeeSubmenu', event)">
                <span class="nav-icon"><i class="fas fa-file-alt" style="color: #06b6d4;"></i></span>
                <span>Danh sách cán bộ</span>
                <i class="fas fa-chevron-down ms-auto submenu-icon" id="userEmployeeSubmenuIcon"
                    style="transition: transform 0.3s ease; {{ $employeeMenuOpen ? 'transform: rotate(180deg);' : '' }}"></i>
            </a>

            <ul id="userEmployeeSubmenu" class="submenu"
                style="list-style:none; padding-left:20px; {{ $employeeMenuOpen ? '' : 'display:none;' }}">
                <li class="nav-item">
                    <a href="{{ route('officer.index') }}"
                        class="nav-link {{ request()->routeIs('officer.index') && !request('chuc_danh_id') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fa-solid fa-users" style="color: #6366f1;"></i></span> Tất cả cán bộ
                    </a>
                </li>

                <li class="nav-section-title mt-3 mb-2 ps-3 text-muted" style="font-size: 10px; font-weight: 700;">
                    THEO CHỨC DANH</li>

                <div class="custom-scrollbar" style="max-height: 300px; overflow-y: auto; padding-right: 2px;">
                    @php
                    $sidebarPositions = \App\Models\Position::all();
                    @endphp
                    @foreach ($sidebarPositions as $position)
                    <li class="nav-item">
                        <a href="{{ route('officer.index', ['chuc_danh_id' => $position->id]) }}"
                            class="nav-link {{ request('chuc_danh_id') == $position->id ? 'active' : '' }}"
                            style="padding: 8px 16px; font-size: 13px;">
                            <span class="nav-icon" style="font-size: 10px; width: 20px;"><i class="fas fa-circle"
                                    style="font-size: 6px; color: #06b6d4;"></i></span> {{ $position->ten_chuc_danh }}
                        </a>
                    </li>
                    @endforeach
                </div>
            </ul>
        </div>
        @endif

        <div class="nav-item">
            <a href="{{ route('photo-albums.index') }}"
                class="nav-link {{ request()->routeIs('photo-albums.index') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-images" style="color: #a855f7;"></i></span>
                <span>Thư viện ảnh</span>
            </a>
        </div>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Hoạt động</div>
            <div class="nav-item">
                <a href="{{ route('activities.index') }}"
                    class="nav-link {{ request()->routeIs('activities.index') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-calendar-alt" style="color: #ef4444;"></i></span>
                    <span>Hoạt động</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('posts.index') }}"
                    class="nav-link {{ request()->routeIs('posts.index') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-newspaper" style="color: #10b981;"></i></span>
                    <span>Tin bài</span>
                </a>
            </div>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Hệ thống</div>
            <div class="nav-item">
                <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-user" style="color: #3b82f6;"></i></span>
                    <span>Hồ sơ cá nhân</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- User Info & Logout -->
    <div class="sidebar-user">
        @auth
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->username, 0, 2)) }}
            </div>
            <div class="user-details">
                <h4>{{ auth()->user()->username }}</h4>
                <p>{{ auth()->user()->role === 'admin' ? 'Quản trị viên' : 'Người dùng' }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt" style="color: #ef4444;"></i> Đăng xuất
            </button>
        </form>
        @else
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-details">
                <h4>Khách</h4>
                <p>Vui lòng đăng nhập</p>
            </div>
        </div>
        <a href="{{ route('login') }}" class="btn btn-primary w-100" style="font-size: 13px;">
            <i class="fas fa-sign-in-alt"></i> Đăng nhập
        </a>
        @endauth
    </div>
</aside>