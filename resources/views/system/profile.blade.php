@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân')

@push('styles')
<style>
    /* MAIN HEADER */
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

    /* PROFILE LAYOUT */
    .profile-layout {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 24px;
    }

    .profile-sidebar {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        padding: 24px;
        height: fit-content;
    }

    .profile-avatar-section {
        text-align: center;
        margin-bottom: 24px;
    }

    .profile-avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        background: #e5e7eb;
        margin: 0 auto 16px;
        border: 4px solid var(--primary-soft);
    }

    .profile-avatar-large img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-name {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .profile-role {
        color: var(--text-sub);
        font-size: 14px;
        margin-bottom: 8px;
    }

    .profile-id {
        font-size: 12px;
        color: var(--text-sub);
        background: var(--primary-soft);
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-block;
    }

    .profile-quick-info {
        border-top: 1px solid var(--border-soft);
        padding-top: 20px;
    }

    .quick-info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .quick-info-item:last-child {
        border-bottom: none;
    }

    .quick-info-label {
        font-size: 13px;
        color: var(--text-sub);
    }

    .quick-info-value {
        font-size: 13px;
        font-weight: 500;
    }

    .profile-main {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        padding: 32px;
    }

    .profile-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
    }

    .profile-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .profile-subtitle {
        color: var(--text-sub);
        font-size: 14px;
    }

    .edit-btn {
        margin-left: auto;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .info-group {
        padding: 16px 0;
        border-bottom: 1px solid var(--border-soft);
    }

    .info-group:last-child {
        border-bottom: none;
    }

    .info-group-full {
        grid-column: 1 / -1;
    }

    .info-label {
        font-size: 13px;
        color: var(--text-sub);
        margin-bottom: 6px;
        font-weight: 500;
    }

    .info-value {
        font-size: 15px;
        color: var(--text-main);
        word-wrap: break-word;
    }

    .info-value.empty {
        color: var(--text-sub);
        font-style: italic;
    }

    /* STATS CARDS */
    .stats-section {
        margin: 24px 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
    }

    .stat-card.green {
        background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    }

    .stat-card.orange {
        background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
    }

    .stat-value {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 13px;
        opacity: 0.9;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .main-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="main-header">
    <div>
        <h1 class="page-title">Hồ sơ cá nhân</h1>
    </div>
    <div class="header-actions">
        @auth
        <button class="btn btn-secondary" onclick="openChangePasswordModal()">
            <i class="fa-solid fa-lock" style="color: #6366f1;"></i> Đổi mật khẩu
        </button>
        <button class="btn btn-primary" id="editProfileBtn" onclick="openEditProfileModal()">
            <i class="fa-solid fa-pen-to-square" style="color: #6366f1;"></i> Cập nhật thông tin
        </button>
        @endauth
    </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3 p-3 rounded-3"
    style="background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;">
    {{ session('success') }}
</div>
@endif

<div id="passwordModal" class="modal"
    style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);">
    <div class="modal-content"
        style="background-color: #fefefe; margin: 10% auto; padding: 20px; border: 1px solid #888; width: 100%; max-width: 500px; border-radius: 12px; position: relative;">
        <span class="close-modal" onclick="closeChangePasswordModal()"
            style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; position: absolute; right: 20px; top: 10px;">&times;</span>
        <h2 style="margin-bottom: 20px; font-size: 20px; font-weight: 600;">Đổi mật khẩu</h2>

        <form action="{{ route('profile.change-password') }}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Mật khẩu hiện tại</label>
                <input type="password" name="current_password" required class="form-control"
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                @error('current_password')
                <span style="color: red; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Mật khẩu mới</label>
                <input type="password" name="new_password" required class="form-control"
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                @error('new_password')
                <span style="color: red; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Xác nhận mật khẩu mới</label>
                <input type="password" name="new_password_confirmation" required class="form-control"
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeChangePasswordModal()" class="btn btn-secondary">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<div id="editProfileModal" class="modal"
    style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);">
    <div class="modal-content"
        style="background-color: #fefefe; margin: 10% auto; padding: 20px; border: 1px solid #888; width: 100%; max-width: 500px; border-radius: 12px; position: relative;">
        <span class="close-modal" onclick="closeEditProfileModal()"
            style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; position: absolute; right: 20px; top: 10px;">&times;</span>
        <h2 style="margin-bottom: 20px; font-size: 20px; font-weight: 600;">Cập nhật thông tin</h2>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Email</label>
                <input type="email" name="email" id="edit_email" required class="form-control"
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                @error('email')
                <span style="color: red; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Số điện thoại</label>
                <input type="text" name="phone" id="edit_phone" class="form-control"
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                @error('phone')
                <span style="color: red; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeEditProfileModal()" class="btn btn-secondary">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<!-- STATS SECTION -->
<div class="stats-section">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value" id="yearsWorked">0</div>
            <div class="stat-label">Năm làm việc</div>
        </div>
        <div class="stat-card green">
            <div class="stat-value" id="currentStatus">Hoạt động</div>
            <div class="stat-label">Trạng thái</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-value" id="profileCompletion">85%</div>
            <div class="stat-label">Hoàn thiện hồ sơ</div>
        </div>
    </div>
</div>

<div class="profile-layout">
    <!-- PROFILE SIDEBAR -->
    <div class="profile-sidebar">
        <div class="profile-avatar-section" id="profileAvatarSection">
            <!-- Sẽ được load bằng JavaScript -->
        </div>

        <div class="profile-quick-info" id="profileQuickInfo">
            <!-- Sẽ được load bằng JavaScript -->
        </div>
    </div>

    <!-- PROFILE MAIN -->
    <div class="profile-main">
        <div class="profile-header">
            <div>
                <h2 class="profile-title">Thông tin chi tiết</h2>
                <p class="profile-subtitle">Thông tin cá nhân và công việc</p>
            </div>
        </div>

        <div class="info-grid" id="profileDetails">
            <!-- Sẽ được load bằng JavaScript -->
        </div>
    </div>
</div>
@endsection

<!-- Hidden element to store user data for JS -->
<div id="userData" class="d-none" data-user='@json(auth()->user())'></div>

@php
    $hasErrors = $errors->any();
@endphp

@push('scripts')
<script>
    let userProfile = null;
    const hasErrors = @json($hasErrors);

    // Lấy thông tin profile của user hiện tại từ Laravel
    function getCurrentUserProfile() {
        // Lấy dữ liệu từ Laravel controller
        const profileData = @json($profileData);

        // Nếu không có dữ liệu profile (user chưa có officer_id)
        if (!profileData) {
            const user = JSON.parse(document.getElementById('userData').dataset.user);
            return {
                id: 0,
                name: user.username || 'Người dùng',
                role: user.role === 'admin' ? 'Quản trị viên' : 'Cán bộ',
                phone: 'Chưa cập nhật',
                email: 'Chưa cập nhật',
                department: 'Chưa cập nhật',
                position: 'Chưa cập nhật',
                avatar: '{{ asset("images/default-avatar.png") }}',
                startDate: null,
                salary: null,
                education: 'Chưa cập nhật',
                address: 'Chưa cập nhật',
                duties: 'Chưa cập nhật',
                description: 'Chưa cập nhật'
            };
        }

        // Trả về dữ liệu từ database
        if (profileData.avatar && !profileData.avatar.startsWith('http')) {
            const baseUrl = "{{ asset('') }}";
            profileData.avatar = baseUrl + (profileData.avatar.startsWith('/') ? profileData.avatar.substring(1) : profileData.avatar);
        }
        return profileData;
    }

    // Tính số năm làm việc
    function calculateYearsWorked(startDate) {
        if (!startDate || isNaN(new Date(startDate).getTime())) return 0;
        const start = new Date(startDate);
        const now = new Date();
        const years = now.getFullYear() - start.getFullYear();
        return Math.max(0, years);
    }

    // Tính phần trăm hoàn thiện hồ sơ
    function calculateProfileCompletion(profile) {
        const fields = ['name', 'phone', 'email', 'position', 'education', 'address'];
        const completed = fields.filter(field => profile[field] && profile[field] !== 'Chưa cập nhật').length;
        return Math.round((completed / fields.length) * 100);
    }

    // Render avatar section
    function renderAvatarSection(profile) {
        const html = `
                                                    <div class="profile-avatar-large">
                                                        <img src="${profile.avatar || '{{ asset("images/default-avatar.png") }}'}" 
                                                             alt="${profile.name}" 
                                                             onerror="this.src='{{ asset("images/default-avatar.png") }}'">
                                                    </div>
                                                    <h3 class="profile-name">${profile.name}</h3>
                                                    <div class="profile-role">${profile.role}</div>
                                                    <div class="profile-id">ID: ${profile.id}</div>
                                                `;
        document.getElementById('profileAvatarSection').innerHTML = html;
    }

    // Render quick info
    function renderQuickInfo(profile) {
        const html = `
                                                    <div class="quick-info-item">
                                                        <span class="quick-info-label">Email</span>
                                                        <span class="quick-info-value">${profile.email || 'Chưa cập nhật'}</span>
                                                    </div>
                                                    <div class="quick-info-item">
                                                        <span class="quick-info-label">Điện thoại</span>
                                                        <span class="quick-info-value">${profile.phone || 'Chưa cập nhật'}</span>
                                                    </div>
                                                    <div class="quick-info-item">
                                                        <span class="quick-info-label">Phòng ban</span>
                                                        <span class="quick-info-value">${profile.department || 'Chưa cập nhật'}</span>
                                                    </div>
                                                    <div class="quick-info-item">
                                                        <span class="quick-info-label">Ngày bắt đầu</span>
                                                        <span class="quick-info-value">${profile.startDate && !isNaN(new Date(profile.startDate).getTime()) ? new Date(profile.startDate).toLocaleDateString('vi-VN') : 'Chưa cập nhật'}</span>
                                                    </div>
                                                `;
        document.getElementById('profileQuickInfo').innerHTML = html;
    }

    // Render profile details
    function renderProfileDetails(profile) {
        const formatValue = (value) => value && value !== 'Chưa cập nhật' ? value : '<span class="empty">Chưa cập nhật</span>';
        const formatCurrency = (value) => {
            if (!value || value === 'Chưa cập nhật') return '<span class="empty">Chưa cập nhật</span>';
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(value);
        };

        const html = `
                                                    <div class="info-group">
                                                        <div class="info-label">Họ và tên</div>
                                                        <div class="info-value">${formatValue(profile.name)}</div>
                                                    </div>
                                                    <div class="info-group">
                                                        <div class="info-label">Chức vụ</div>
                                                        <div class="info-value">${formatValue(profile.position)}</div>
                                                    </div>
                                                    <div class="info-group">
                                                        <div class="info-label">Số điện thoại</div>
                                                        <div class="info-value">${formatValue(profile.phone)}</div>
                                                    </div>
                                                    <div class="info-group">
                                                        <div class="info-label">Email</div>
                                                        <div class="info-value">${formatValue(profile.email)}</div>
                                                    </div>
                                                    <div class="info-group">
                                                        <div class="info-label">Phòng ban</div>
                                                        <div class="info-value">${formatValue(profile.department)}</div>
                                                    </div>
                                                    <div class="info-group">
                                                        <div class="info-label">Ngày bắt đầu</div>
                                                        <div class="info-value">${profile.startDate && !isNaN(new Date(profile.startDate).getTime()) ? new Date(profile.startDate).toLocaleDateString('vi-VN') : '<span class="empty">Chưa cập nhật</span>'}</div>
                                                    </div>
                                                    <div class="info-group">
                                                        <div class="info-label">Mức lương</div>
                                                        <div class="info-value">${formatCurrency(profile.salary)}</div>
                                                    </div>
                                                    <div class="info-group">
                                                        <div class="info-label">Trình độ học vấn</div>
                                                        <div class="info-value">${formatValue(profile.education)}</div>
                                                    </div>
                                                    <div class="info-group info-group-full">
                                                        <div class="info-label">Địa chỉ</div>
                                                        <div class="info-value">${formatValue(profile.address)}</div>
                                                    </div>
                                                    <div class="info-group info-group-full">
                                                        <div class="info-label">Nhiệm vụ công việc</div>
                                                        <div class="info-value">${formatValue(profile.duties)}</div>
                                                    </div>
                                                    <div class="info-group info-group-full">
                                                        <div class="info-label">Mô tả thêm</div>
                                                        <div class="info-value">${formatValue(profile.description)}</div>
                                                    </div>
                                                `;
        document.getElementById('profileDetails').innerHTML = html;
    }

    // Update stats
    function updateStats(profile) {
        const yearsWorked = calculateYearsWorked(profile.startDate);
        const completion = calculateProfileCompletion(profile);

        document.getElementById('yearsWorked').textContent = yearsWorked;
        document.getElementById('profileCompletion').textContent = completion + '%';
    }

    // Chỉnh sửa profile
    function openEditProfileModal() {
        if (!userProfile) return;

        document.getElementById('edit_email').value = userProfile.email || '';
        document.getElementById('edit_phone').value = userProfile.phone || '';
        document.getElementById('editProfileModal').style.display = 'block';
    }

    function closeEditProfileModal() {
        document.getElementById('editProfileModal').style.display = 'none';
    }

    // Load và hiển thị profile
    function loadProfile() {
        userProfile = getCurrentUserProfile();

        renderAvatarSection(userProfile);
        renderQuickInfo(userProfile);
        renderProfileDetails(userProfile);
        updateStats(userProfile);

        // Ẩn nút chỉnh sửa nếu không có profile thực tế
        if (!userProfile || userProfile.id === 0) {
            const editBtn = document.getElementById('editProfileBtn');
            if (editBtn) {
                editBtn.style.display = 'none';
            }
        }
    }

    // Khởi tạo
    document.addEventListener('DOMContentLoaded', function() {
        loadProfile();

        // Nếu có lỗi validation, mở lại modal
        if (hasErrors) {
            openChangePasswordModal();
        }
    });

    function openChangePasswordModal() {
        document.getElementById('passwordModal').style.display = 'block';
    }

    function closeChangePasswordModal() {
        document.getElementById('passwordModal').style.display = 'none';
    }

    // Đóng modal khi click ra ngoài
    window.onclick = function(event) {
        var passwordModal = document.getElementById('passwordModal');
        var editProfileModal = document.getElementById('editProfileModal');
        if (event.target == passwordModal) {
            passwordModal.style.display = "none";
        }
        if (event.target == editProfileModal) {
            editProfileModal.style.display = "none";
        }
    }
</script>
@endpush