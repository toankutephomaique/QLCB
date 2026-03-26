@extends('layouts.app')

@section('title', 'Chỉnh sửa thông tin cán bộ')

@push('styles')
<style>
    /* MAIN CONTENT */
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

    .breadcrumb {
        font-size: 14px;
        color: var(--text-sub);
        margin-bottom: 8px;
    }

    .breadcrumb a {
        color: var(--primary);
        text-decoration: none;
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

    .btn-secondary {
        background: var(--bg-card);
        color: var(--text-sub);
        border: 1px solid var(--border-soft);
    }

    .btn-secondary:hover {
        background: var(--primary-soft);
        color: var(--primary);
    }

    /* FORM */
    .form-container {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        padding: 32px;
    }

    .form-header {
        margin-bottom: 32px;
    }

    .form-title {
        font-size: 20px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 8px;
    }

    .form-subtitle {
        color: var(--text-sub);
        font-size: 14px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .form-group-full {
        grid-column: 1 / -1;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-main);
        font-size: 14px;
    }

    .form-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--border-soft);
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-textarea {
        min-height: 100px;
        resize: vertical;
    }

    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 16px;
    }

    /* FILE UPLOAD */
    .upload-area {
        border: 2px dashed var(--border-soft);
        border-radius: 12px;
        padding: 32px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .upload-area:hover {
        border-color: var(--primary);
        background: var(--primary-soft);
    }

    .upload-area.dragover {
        border-color: var(--primary);
        background: var(--primary-soft);
    }

    .upload-icon {
        font-size: 48px;
        margin-bottom: 16px;
        color: var(--text-sub);
    }

    .upload-text {
        font-size: 16px;
        font-weight: 500;
        color: var(--text-main);
        margin-bottom: 8px;
    }

    .upload-hint {
        font-size: 14px;
        color: var(--text-sub);
    }

    .file-input {
        display: none;
    }

    .preview-container {
        margin-top: 16px;
        text-align: center;
    }

    .preview-image {
        max-width: 200px;
        max-height: 200px;
        border-radius: 12px;
        box-shadow: var(--shadow-soft);
    }

    /* FORM ACTIONS */
    .form-actions {
        display: flex;
        gap: 16px;
        justify-content: flex-end;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid var(--border-soft);
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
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

        .form-grid {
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

    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }


    .badge-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-danger {
        background: #fee2e2;
        color: #b91c1c;
    }

    @media (max-width: 768px) {
        .mobile-menu-btn {
            display: block;
        }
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
<main>
    <div class="main-header">
        <div>
            <h1 class="page-title">Chỉnh sửa thông tin cán bộ</h1>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.officer.index') }}" class="btn btn-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <div class="form-container">
        <div class="form-header">
            <h2 class="form-title">Thông tin cán bộ</h2>
            <p class="form-subtitle">Vui lòng điền đầy đủ thông tin cán bộ mới</p>
        </div>

        <form id="addEmployeeForm" action="{{ route('admin.officer.update', $officer->id) }}" method="POST">
            @csrf
            @method('PUT')
            <!-- Upload ảnh -->
            <div class="form-group form-group-full">
                <label class="form-label">Ảnh đại diện</label>
                <div class="upload-area" onclick="document.getElementById('lfm').click()" ondrop="handleDrop(event)">
                    <div class="upload-icon"><i class="fa-solid fa-camera" style="color: #8b5cf6;"></i></div>
                    <div class="upload-text">Chọn ảnh</div>
                    <div class="upload-hint">PNG, JPG, JPEG </div>
                </div>
                <input id="anh_dai_dien" class="form-control" type="hidden" name="anh_dai_dien"
                    value="{{ old('anh_dai_dien', $officer->anh_dai_dien) }}" onfocus="this.blur()"
                    onchange="handleFileSelect(event)">
                <a id="lfm" data-input="anh_dai_dien" class="d-none">
                </a>
                <div class="preview-container" id="previewContainer" style="display: none;">
                    <img id="previewImage" class="preview-image" src="" alt="Preview">
                </div>
                @error('anh_dai_dien')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-grid-3">
                <!-- Thông tin cơ bản -->
                <div class="form-group">
                    <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-input"
                        value="{{ old('name', $officer->ho_ten) }}">
                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="dob" class="form-label">Ngày tháng năm sinh</label>
                    <input type="date" id="dob" name="dob" class="form-input"
                        value="{{ old('dob', $officer->ngay_sinh) }}">
                    @error('dob')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                    <input type="tel" id="phone" name="phone" class="form-input"
                        value="{{ old('phone', $officer->dien_thoai) }}">
                    @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email <span class="text-danger"></span></label>
                    <input type="email" id="email" name="email" class="form-input"
                        value="{{ old('email', $officer->email) }}">
                    @error('email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="que_quan" class="form-label">Quê quán</label>
                    <input type="text" id="que_quan" name="que_quan" class="form-input" placeholder="Quê quán"
                        value="{{ old('que_quan', $officer->que_quan) }}">
                    @error('que_quan')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">Địa chỉ</label>
                    <input type="text" id="address" name="address" class="form-input"
                        placeholder="Địa chỉ thường trú" value="{{ old('address', $officer->noi_o) }}">
                    @error('address')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="cap_bac" class="form-label">Cấp bậc</label>
                    <select id="cap_bac" name="cap_bac" class="form-input form-select">
                        <option value="" hidden>Chọn cấp bậc</option>
                        @foreach ($capBacCongAn as $key => $capBac)
                        <option value="{{ $capBac }}"
                            {{ old('cap_bac', $officer->cap_bac) == $capBac ? 'selected' : '' }}>
                            {{ $capBac }}
                        </option>
                        @endforeach
                    </select>
                    @error('cap_bac')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="cccd" class="form-label">CCCD</label>
                    <input type="text" id="cccd" name="cccd" class="form-input"
                        value="{{ old('cccd', $officer->cccd) }}" placeholder="Căn cước công dân">
                    @error('cccd')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="department" class="form-label">Phòng ban <span class="text-danger">*</span></label>
                    <select id="department" name="department" class="form-input form-select">
                        <option value="" hidden>Chọn phòng ban</option>
                        @foreach ($departments as $department)
                        <option value="{{ $department->id }}"
                            {{ old('department', optional($officer->currentPositionDepartment)->department_id) == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('department')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="position" class="form-label">Chức vụ <span class="text-danger">*</span></label>
                    <select id="position" name="position" class="form-input form-select">
                        <option value="">Chọn chức vụ</option>
                        @foreach ($positions as $key => $position)
                        <option value="{{ $position->id }}"
                            {{ old('position', $officer->chuc_danh_id) == $position->id ? 'selected' : '' }}
                            data-cap="{{ $position->cap }}">
                            {{ $position->ten_chuc_danh }}
                        </option>
                        @endforeach
                    </select>
                    @error('position')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <!-- <div class="form-group">
                    <label for="parent" class="form-label">Cấp trên trực tiếp</label>
                    <select id="parent" name="parent" class="form-input form-select">
                        <option value="" hidden>Chọn cấp trên</option>
                        @if ($officer->parentOfficer)
                        <option value="{{ $officer->parentOfficer->id }}" selected>
                            {{ $officer->parentOfficer->ho_ten }} -
                            {{ $officer->parentOfficer->position->ten_chuc_danh }}
                        </option>
                        @endif
                    </select>
                    @error('parent')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div> -->



                {{-- trình độ --}}
                <div class="form-group">
                    <label for="education" class="form-label">Trình độ học vấn</label>
                    <input type="text" id="education" name="education" class="form-input"
                        placeholder="VD: Đại học Luật, Đại học Quốc Phòng"
                        value="{{ old('education', $officer->trinh_do_hoc_van) }}">
                    @error('education')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="trinh_do_nghiep_vu" class="form-label">Trình độ nghiệp vụ</label>
                    <input type="text" id="trinh_do_nghiep_vu" name="trinh_do_nghiep_vu" class="form-input"
                        placeholder="VD: Khóa sát hạch, Khóa GPLX"
                        value="{{ old('trinh_do_nghiep_vu', $officer->trinh_do_nghiep_vu) }}">
                    @error('trinh_do_nghiep_vu')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="trinh_do_khac" class="form-label">Trình độ khác</label>
                    <input type="text" id="trinh_do_khac" name="trinh_do_khac" class="form-input"
                        placeholder="VD: Chứng chỉ IELTS, Chứng chỉ tin học"
                        value="{{ old('trinh_do_khac', $officer->trinh_do_khac) }}">
                    @error('trinh_do_khac')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="chuyen_nganh" class="form-label">Chuyên ngành</label>
                    <input type="text" id="chuyen_nganh" name="chuyen_nganh" class="form-input"
                        placeholder="VD: An toàn giao thông, Luật giao thông"
                        value="{{ old('chuyen_nganh', $officer->chuyen_nganh) }}">
                    @error('chuyen_nganh')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="ly_luan_chinh_tri" class="form-label">Lý luận chính trị</label>
                    <select name="ly_luan_chinh_tri" id="ly_luan_chinh_tri" class="form-input form-select">
                        <option value="" hidden>Chọn lý luận chính trị</option>
                        <option value="Sơ cấp"
                            {{ old('ly_luan_chinh_tri', $officer->ly_luan_chinh_tri) == 'Sơ cấp' ? 'selected' : '' }}>
                            Sơ cấp</option>
                        <option value="Trung cấp"
                            {{ old('ly_luan_chinh_tri', $officer->ly_luan_chinh_tri) == 'Trung cấp' ? 'selected' : '' }}>
                            Trung cấp</option>
                        <option value="Cao cấp"
                            {{ old('ly_luan_chinh_tri', $officer->ly_luan_chinh_tri) == 'Cao cấp' ? 'selected' : '' }}>
                            Cao cấp</option>
                    </select>
                    @error('ly_luan_chinh_tri')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="sat_hach_vien_hang" class="form-label">Sát hạch viên hạng</label>
                    <input type="text" id="sat_hach_vien_hang" name="sat_hach_vien_hang" class="form-input" value="{{ old('sat_hach_vien_hang', $officer->sat_hach_vien_hang) }}" placeholder="Nhập hạng sát hạch viên (nếu có)">
                    @error('sat_hach_vien_hang')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            {{-- thông tin thêm cho đội trưởng --}}
            <div class="thong_tin_them d-none">
                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="boi_duong_nghiep_vu" class="form-label">Bồi dưỡng nghiệp vụ</label>
                        <input type="text" id="boi_duong_nghiep_vu" name="boi_duong_nghiep_vu" class="form-input"
                            placeholder="VD: Khóa bồi dưỡng quản lý, Khóa bồi dưỡng GPLX"
                            value="{{ old('boi_duong_nghiep_vu', $officer->boi_duong_nghiep_vu) }}">
                        @error('boi_duong_nghiep_vu')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="chung_nhan_anqp" class="form-label">Chứng nhận An Ninh Quốc Phòng</label>
                        <input type="text" id="chung_nhan_anqp" name="chung_nhan_anqp" class="form-input"
                            placeholder="VD: ANQP cấp Bộ, ANQP cấp Tỉnh"
                            value="{{ old('chung_nhan_anqp', $officer->chung_nhan_anqp) }}">
                        @error('chung_nhan_anqp')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="quy_hoach" class="form-label">Quy hoạch</label>
                        <input type="text" id="quy_hoach" name="quy_hoach" class="form-input"
                            placeholder="VD: Quy hoạch 2024-2030, Quy hoạch cấp Thượng úy"
                            value="{{ old('quy_hoach', $officer->quy_hoach) }}">
                        @error('quy_hoach')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="phan_loai_chuyen_mon_hang_nam" class="form-label">Phân loại chuyên môn hàng
                            năm</label>
                        <input type="text" id="phan_loai_chuyen_mon_hang_nam" name="phan_loai_chuyen_mon_hang_nam"
                            class="form-input" placeholder="VD: Xuất sắc, Giỏi, Khá"
                            value="{{ old('phan_loai_chuyen_mon_hang_nam', $officer->phan_loai_chuyen_mon_hang_nam) }}">
                        @error('phan_loai_chuyen_mon_hang_nam')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="phan_loai_thi_dua_hang_nam" class="form-label">Phân loại thi đua hàng
                            năm</label>
                        <input type="text" id="phan_loai_thi_dua_hang_nam" name="phan_loai_thi_dua_hang_nam"
                            class="form-input" placeholder="VD: Chiến sĩ thi đua, Lao động tiên tiến"
                            value="{{ old('phan_loai_thi_dua_hang_nam', $officer->phan_loai_thi_dua_hang_nam) }}">
                        @error('phan_loai_thi_dua_hang_nam')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- <div class="form-group">
                <label for="salary" class="form-label">Mức lương (VNĐ)</label>
                <input type="text" id="salaryFormat" name="salaryFormat" class="form-input" placeholder="0">
                <input type="hidden" id="salary" name="salary"
                    value="{{ old('salary', $officer->luong_hien_tai) }}">
                @error('salary')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div> -->

            <!-- Quá trình công tác -->
            <div class="form-group form-group-full">
                <label class="form-label">Thông tin công tác mới nhất</label>
                <div class="card p-3 border bg-light">
                    @php
                    $latestServe = \App\Models\Serve::getLatestForOfficer($officer->id);
                    $latestServeDate = $latestServe
                    ? \Carbon\Carbon::parse($latestServe->time)->format('Y-m-d')
                    : null;

                    // ✅ Phase 1: Get subordinates info
                    $positionCap = $officer->position->cap ?? null;
                    @endphp

                    {{-- Hiển thị thông báo lỗi nếu có --}}
                    @if ($errors->has('serve_date') || $errors->has('serve_status'))
                    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                        <strong>⚠️ Lỗi cập nhật công tác:</strong>
                        @if ($errors->has('serve_date'))
                        <div>{{ $errors->first('serve_date') }}</div>
                        @endif
                        @if ($errors->has('serve_status'))
                        <div>{{ $errors->first('serve_status') }}</div>
                        @endif
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    {{-- Hidden field: Serve ID for update detection --}}
                    @if ($latestServe)
                    <input type="hidden" name="serve_id" value="{{ $latestServe->id }}">
                    @endif

                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <label class="form-label text-sm">Trạng thái công tác</label>
                            <select name="serve_status" id="serve_status"
                                class="form-control form-select @error('serve_status') is-invalid @enderror"
                                data-is-leader="{{ $isLeader ? 'true' : 'false' }}"
                                data-subordinates-count="{{ $subordinatesCount ?? 0 }}"
                                data-leader-type="{{ in_array($officer->position->cap ?? '', ['doi_truong', 'pho_doi_truong']) ? ($officer->position->ten_chuc_danh ?? 'Lãnh Đạo') : 'Cán Bộ' }}">
                                <option value="" hidden>-- Chọn trạng thái --</option>
                                <option value="dang_cong_tac"
                                    {{ ($latestServe->trang_thai ?? '') == 'dang_cong_tac' ? 'selected' : '' }}>Đang
                                    công tác</option>
                                <option value="chuyen_cong_tac"
                                    {{ ($latestServe->trang_thai ?? '') == 'chuyen_cong_tac' ? 'selected' : '' }}>
                                    Chuyển công tác</option>
                                <option value="nghi_huu"
                                    {{ ($latestServe->trang_thai ?? '') == 'nghi_huu' ? 'selected' : '' }}>Nghỉ hưu
                                </option>
                            </select>
                            <small id="serve_status_error" class="text-danger" style="display: none;"></small>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label text-sm">Số quyết định</label>
                            <input type="text" name="serve_decision" id="serve_decision" class="form-control @error('serve_decision') is-invalid @enderror"
                                value="{{ old('serve_decision', $latestServe->so_quyet_dinh ?? '') }}" placeholder="Số QĐ">
                            <small id="serve_decision_error" class="text-danger">{{ $errors->first('serve_decision') }}</small>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label text-sm">Ngày cập nhật</label>
                            <input type="date" name="serve_date" id="serve_date"
                                class="form-control @error('serve_date') is-invalid @enderror"
                                value="{{ old('serve_date', $latestServe->time ?? '') }}"
                                data-latest-serve-date="{{ $latestServeDate ?? '' }}">
                            <small id="serve_date_error" class="text-danger">{{ $errors->first('serve_date') }}</small>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label text-sm">File đính kèm</label>
                            <div class="input-group">
                                <input id="serve_file" class="form-control" type="text" name="serve_file"
                                    value="{{ $latestServe->file_tham_chieu ?? '' }}" readonly>
                                <button type="button" id="lfm_serve" data-input="serve_file"
                                    class="btn btn-primary btn-sm">Chọn</button>
                            </div>
                        </div>
                    </div>

                    {{-- Hiển thị thông tin Serve gần nhất --}}
                    @if ($latestServe)
                    <div class="mt-3 p-2 bg-white rounded border border-info">
                        <small class="text-muted">
                            <strong>Thông tin công tác gần nhất:</strong>
                            Trạng thái: @if ($latestServe->trang_thai === 'dang_cong_tac')
                            <span class="badge badge-success">Đang công tác</span>
                            @elseif($latestServe->trang_thai === 'chuyen_cong_tac')
                            <span class="badge badge-warning text-dark">Chuyển công tác</span>
                            @elseif($latestServe->trang_thai === 'nghi_huu')
                            <span class="badge badge-danger">Nghỉ hưu</span>
                            @else
                            <span class="badge badge-info">{{ $latestServe->trang_thai }}</span>
                            @endif |
                            Ngày: <strong>{{ \Carbon\Carbon::parse($latestServe->time)->format('d/m/Y') }}</strong>
                        </small>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Khen thưởng - Kỷ luật -->
            <!-- Khen thưởng -->
            <div class="form-group form-group-full">
                <label class="form-label">Khen thưởng</label>
                <div id="achievements-container">
                    <!-- Items will be added here -->
                </div>
                <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addAchievement()">
                    + Thêm khen thưởng
                </button>
            </div>

            <!-- Kỷ luật -->
            <div class="form-group form-group-full">
                <label class="form-label">Kỷ luật</label>
                <div id="violations-container">
                    <!-- Items will be added here -->
                </div>
                <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addViolation()">
                    + Thêm kỷ luật
                </button>
            </div>

            <!-- Nhiệm vụ và mô tả -->
            <div class="form-group form-group-full">
                <label for="duties" class="form-label">Nhiệm vụ công việc</label>
                <textarea id="duties" name="duties" class="form-input form-textarea"
                    placeholder="Mô tả chi tiết nhiệm vụ và công việc được giao...">{{ old('duties', $officer->nhiem_vu_cong_viec) }}</textarea>
                @error('duties')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group form-group-full">
                <label for="description" class="form-label">Mô tả thêm</label>
                <textarea id="description" name="description" class="form-input form-textarea"
                    placeholder="Thông tin bổ sung về cán bộ...">{{ old('description', $officer->ghi_chu) }}</textarea>
                @error('description')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.officer.index') }}" type="button" class="btn btn-secondary">
                    Hủy bỏ
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk" style="color: #fff;"></i> Cập nhật cán bộ
                </button>
            </div>
        </form>
    </div>
</main>

<!-- Hidden elements to store achievements and violations data for JS -->
<div id="achievementsData" class="d-none" data-achievements='@json($officer->AchievementsViolations->where(' type', 'achievement' )->values())'></div>
<div id="violationsData" class="d-none" data-violations='@json($officer->AchievementsViolations->where(' type', 'violation' )->values())'></div>

@endsection
@push('scripts')
<script>
    let achievementCount = 0;
    let violationCount = 0;

    function addAchievement(data = null) {
        const index = achievementCount++;
        const year = data ? data.year : '';
        const description = data ? data.description : '';
        const file = data ? data.document_reference : '';

        let yearOptions = '<option value="">Chọn năm</option>';
        const currentYear = new Date().getFullYear();
        for (let i = currentYear; i >= 1950; i--) {
            const selected = (year == i) ? 'selected' : '';
            yearOptions += `<option value="${i}" ${selected}>${i}</option>`;
        }

        const html = `
                <div class="achievement-item card p-3 mb-3 border bg-light" id="achievement-${index}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Khen thưởng #${index + 1}</h6>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeAchievement(${index})">Xóa</button>
                    </div>
                    <div class="row">
                         <div class="col-md-3 mb-2">
                             <label class="form-label text-sm">Năm</label>
                             <select name="achievements[${index}][year]" class="form-control form-select">
                                ${yearOptions}
                             </select>
                         </div>
                        <div class="col-md-5 mb-2">
                            <label class="form-label text-sm">Nội dung</label>
                            <input type="text" name="achievements[${index}][description]" class="form-control" value="${description}" placeholder="Chi tiết khen thưởng">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label text-sm">File đính kèm</label>
                            <div class="input-group">
                                <input id="achievement_file_${index}" class="form-control" type="text" name="achievements[${index}][file]" value="${file}" readonly>
                                <button type="button" id="lfm_achievement_${index}" data-input="achievement_file_${index}" class="btn btn-primary btn-sm">Chọn</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        $('#achievements-container').append(html);
        $(`#lfm_achievement_${index}`).filemanager('file', {
            prefix: '/laravel-filemanager'
        });
    }

    function removeAchievement(index) {
        $(`#achievement-${index}`).remove();
    }

    function addViolation(data = null) {
        const index = violationCount++;
        const year = data ? data.year : '';
        const description = data ? data.description : '';
        const file = data ? data.document_reference : '';

        // Build year options
        let yearOptions = '<option value="">Chọn năm</option>';
        const currentYear = new Date().getFullYear();
        for (let i = currentYear; i >= 1950; i--) {
            const selected = (year == i) ? 'selected' : '';
            yearOptions += `<option value="${i}" ${selected}>${i}</option>`;
        }

        const html = `
                <div class="violation-item card p-3 mb-3 border bg-light" id="violation-${index}">
                     <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Kỷ luật #${index + 1}</h6>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeViolation(${index})">Xóa</button>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-2">
                             <label class="form-label text-sm">Năm</label>
                             <select name="violations[${index}][year]" class="form-control form-select">
                                ${yearOptions}
                             </select>
                         </div>
                        <div class="col-md-5 mb-2">
                             <label class="form-label text-sm">Nội dung</label>
                            <input type="text" name="violations[${index}][description]" class="form-control" value="${description}" placeholder="Chi tiết kỷ luật">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label text-sm">File đính kèm</label>
                            <div class="input-group">
                                <input id="violation_file_${index}" class="form-control" type="text" name="violations[${index}][file]" value="${file}" readonly>
                                <button type="button" id="lfm_violation_${index}" data-input="violation_file_${index}" class="btn btn-primary btn-sm">Chọn</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        $('#violations-container').append(html);
        $(`#lfm_violation_${index}`).filemanager('file', {
            prefix: '/laravel-filemanager'
        });
    }

    function removeViolation(index) {
        $(`#violation-${index}`).remove();
    }

    $(document).ready(function() {
        // Init file manager for serve
        $('#lfm_serve').filemanager('file', {
            prefix: '/laravel-filemanager'
        });

        // Parse achievements and violations from data attributes
        let achievements = [];
        let violations = [];
        try {
            const achievementsData = document.getElementById('achievementsData');
            const violationsData = document.getElementById('violationsData');
            if (achievementsData && achievementsData.dataset.achievements) {
                achievements = JSON.parse(achievementsData.dataset.achievements);
            }
            if (violationsData && violationsData.dataset.violations) {
                violations = JSON.parse(violationsData.dataset.violations);
            }
        } catch (e) {
            console.error('Failed to parse achievements/violations data', e);
        }

        if (achievements.length > 0) {
            achievements.forEach(item => addAchievement(item));
        } else {
            addAchievement();
        }

        if (violations.length > 0) {
            violations.forEach(item => addViolation(item));
        } else {
            addViolation(); // Add one empty
        }

        const salary = $('#salary').val();
        const salaryFormat = parseInt(salary).toString();

        if (salaryFormat) {
            const formattedSalary = formatCurrencyVN(salaryFormat);
            $('#salaryFormat').val(formattedSalary);
        }

        var file = $('#anh_dai_dien').val();
        if (file) {
            handleFileSelect({
                target: {
                    value: file
                }
            });
        }

        let selectedOption = $("#position").find('option:selected')
        let cap = selectedOption.data('cap');

        if (cap == 'doi_truong') {
            $(".thong_tin_them").removeClass("d-none");
        } else {
            $(".thong_tin_them").addClass("d-none");
        }

        let positionId = $("#position").val();
        let currentParentId = "{{ $officer->parentOfficer?->id }}";
        getOfficerHigher(positionId, currentParentId);
    });

    function formatCurrencyVN(value) {
        value = value.replace(/\D/g, ""); // chỉ giữ số
        return value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    function parseCurrencyVN(value) {
        return value.replace(/,/g, "");
    }

    $(document).on("input", "#salaryFormat", function() {
        let val = $(this).val();
        let formatted = formatCurrencyVN(val);
        $(this).val(formatted);
    });

    $("#addEmployeeForm").on("submit", function() {
        let formattedSalary = $("#salaryFormat").val();
        let parsedSalary = parseCurrencyVN(formattedSalary);
        $("#salary").val(parsedSalary);
    });

    function handleFileSelect(event) {
        let file = event.target.value;
        if (file) {
            if (!file.startsWith('http') && !file.startsWith('/')) {
                file = '/storage/' + file;
            }
            document.getElementById('previewImage').src = file;
            document.getElementById('previewContainer').style.display = 'block';
        }
    }

    function handleQuyetDinhFileSelect(event) {
        let file = event.target.value;
        if (file) {
            if (!file.startsWith('http') && !file.startsWith('/')) {
                file = '/storage/' + file;
            }
            document.getElementById('previewQuyetDinhLink').href = file;
            document.getElementById('previewQuyetDinhContainer').style.display = 'block';
        }
    }

    // Khởi tạo LFM cho file quyết định nhận công tác
    $('#lfm_quyet_dinh').filemanager('file', {
        prefix: '/laravel-filemanager'
    });

    // Load preview nếu có giá trị file quyết định
    var fileQuyetDinh = $('#anh_nhan_cong_tac').val();
    if (fileQuyetDinh) {
        handleQuyetDinhFileSelect({
            target: {
                value: fileQuyetDinh
            }
        });
    }

    function handleKhenThuongFileSelect(event) {
        let file = event.target.value;
        if (file) {
            if (!file.startsWith('http') && !file.startsWith('/')) {
                file = '/storage/' + file;
            }
            document.getElementById('previewKhenThuongLink').href = file;
            document.getElementById('previewKhenThuongContainer').style.display = 'block';
        }
    }

    function handleKyLuatFileSelect(event) {
        let file = event.target.value;
        if (file) {
            if (!file.startsWith('http') && !file.startsWith('/')) {
                file = '/storage/' + file;
            }
            document.getElementById('previewKyLuatLink').href = file;
            document.getElementById('previewKyLuatContainer').style.display = 'block';
        }
    }

    // Khởi tạo LFM
    $('#lfm_khen_thuong').filemanager('file', {
        prefix: '/laravel-filemanager'
    });
    $('#lfm_ky_luat').filemanager('file', {
        prefix: '/laravel-filemanager'
    });

    var fileKhenThuong = $('#file_khen_thuong').val();
    if (fileKhenThuong) {
        handleKhenThuongFileSelect({
            target: {
                value: fileKhenThuong
            }
        });
    }
    var fileKyLuat = $('#file_ky_luat').val();
    if (fileKyLuat) {
        handleKyLuatFileSelect({
            target: {
                value: fileKyLuat
            }
        });
    }

    $(document).on("change", "#position", function() {
        let positionId = $(this).val();
        let currentParentId = "{{ $officer->parentOfficer?->id }}";
        getOfficerHigher(positionId, currentParentId);

        let selectedOption = $(this).find('option:selected')
        let cap = selectedOption.data('cap');

        if (cap == 'doi_truong') {
            $(".thong_tin_them").removeClass("d-none");
        } else {
            $(".thong_tin_them").addClass("d-none");
        }
    });

    function getOfficerHigher(positionId, currentParentId = null) {
        $.ajax({
            url: "{{ route('admin.officers.get-officers-higher', ':position_id') }}".replace(
                ':position_id', positionId),
            method: "GET",
            dataType: 'json',
            success: function(response) {
                let options = '<option value="" hidden>Chọn cấp trên</option>';
                response.officers.forEach(function(officer) {
                    let selected = currentParentId && officer.id == currentParentId ? 'selected' :
                        '';
                    options +=
                        `<option value="${officer.id}" ${selected}>${officer.ho_ten} - ${officer.position.ten_chuc_danh}</option>`;
                });
                $('#parent').html(options);
            },
            error: function(xhr) {
                console.error(xhr);
            }
        });
    }

    // FORM VALIDATION
    const validationRules = {
        name: {
            required: true,
            minLength: 3,
            maxLength: 100,
            pattern: /^[a-zA-ZÀ-ỿ\s]+$/,
            errorMessages: {
                required: 'Họ và tên là bắt buộc',
                minLength: 'Họ và tên phải có ít nhất 3 ký tự',
                maxLength: 'Họ và tên không được vượt quá 100 ký tự',
                pattern: 'Họ và tên chỉ được chứa chữ cái và khoảng trắng'
            }
        },
        phone: {
            required: true,
            pattern: /^[0-9]{10,11}$/,
            errorMessages: {
                required: 'Số điện thoại là bắt buộc',
                pattern: 'Số điện thoại phải có 10-11 chữ số'
            }
        },
        email: {
            required: true,
            pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
            errorMessages: {
                required: 'Email là bắt buộc',
                pattern: 'Email không hợp lệ'
            }
        },
        dob: {
            pattern: /^\d{4}-\d{2}-\d{2}$/,
            validate: function(value) {
                if (value) {
                    const birthDate = new Date(value);
                    const today = new Date();
                    const age = today.getFullYear() - birthDate.getFullYear();
                    if (age < 18) return false;
                }
                return true;
            },
            errorMessages: {
                validate: 'Cán bộ phải từ 18 tuổi trở lên'
            }
        },
        department: {
            required: true,
            errorMessages: {
                required: 'Phòng ban là bắt buộc'
            }
        },
        position: {
            required: true,
            errorMessages: {
                required: 'Chức vụ là bắt buộc'
            }
        },
        startDate: {
            required: true,
            errorMessages: {
                required: 'Ngày nhận công tá là bắt buộc'
            }
        }
    };

    function validateField(fieldName) {
        const $field = $(`#${fieldName}`);
        const rules = validationRules[fieldName];
        const value = $field.val().trim();
        let error = '';

        if (!rules) return true;

        if (rules.required && !value) {
            error = rules.errorMessages.required;
        } else if (rules.minLength && value.length < rules.minLength) {
            error = rules.errorMessages.minLength;
        } else if (rules.maxLength && value.length > rules.maxLength) {
            error = rules.errorMessages.maxLength;
        } else if (rules.pattern && value && !rules.pattern.test(value)) {
            error = rules.errorMessages.pattern;
        } else if (rules.validate && !rules.validate(value, fieldName)) {
            error = rules.errorMessages.validate;
        }

        if (error) {
            $field.addClass('is-invalid');
            showFieldError($field, error);
            return false;
        } else {
            $field.removeClass('is-invalid');
            removeFieldError($field);
            return true;
        }
    }

    function showFieldError($field, message) {
        let errorEl = $field.next('.error-message');
        if (!errorEl.length) {
            errorEl = $('<small class="error-message text-danger"></small>').insertAfter($field);
        }
        errorEl.text(message);
    }

    function removeFieldError($field) {
        $field.next('.error-message').remove();
    }

    // Real-time validation
    const fieldsToValidate = ['name', 'phone', 'email', 'dob', 'department', 'position', 'startDate'];

    fieldsToValidate.forEach(field => {
        $(`#${field}`).on('blur', function() {
            validateField(field);
        });

        $(`#${field}`).on('input change', function() {
            if ($(this).hasClass('is-invalid')) {
                validateField(field);
            }
        });
    });

    // ========================================
    // SERVE FORM VALIDATION (Setup once at init)
    // ========================================
    const serveStatusInput = document.getElementById('serve_status');
    const serveDecisionInput = document.getElementById('serve_decision');
    const serveDateInput = document.getElementById('serve_date');
    const serveStatusError = document.getElementById('serve_status_error');
    const serveDecisionError = document.getElementById('serve_decision_error');
    const serveDateError = document.getElementById('serve_date_error');

    function validateServeForm() {
        let isServeValid = true;
        const selectedStatus = serveStatusInput.value;
        const latestServeDate = serveDateInput.dataset.latestServeDate; // Đọc từ data-latest-serve-date

        // Nếu chọn trạng thái → Số QĐ + Ngày phải bắt buộc
        if (selectedStatus !== '') {
            // Check Số quyết định
            if (!serveDecisionInput.value.trim()) {
                serveDecisionError.textContent = 'Số quyết định là bắt buộc khi đã chọn trạng thái';
                serveDecisionError.style.display = 'block';
                serveDecisionInput.classList.add('is-invalid');
                isServeValid = false;
            } else {
                serveDecisionError.textContent = '';
                serveDecisionError.style.display = 'none';
                serveDecisionInput.classList.remove('is-invalid');
            }

            // Check Ngày cập nhật
            if (!serveDateInput.value) {
                serveDateError.textContent = 'Ngày cập nhật là bắt buộc khi đã chọn trạng thái';
                serveDateError.style.display = 'block';
                serveDateInput.classList.add('is-invalid');
                isServeValid = false;
            } else if (latestServeDate && serveDateInput.value < latestServeDate) {
                const latestDate = new Date(latestServeDate);
                const day = String(latestDate.getDate()).padStart(2, '0');
                const month = String(latestDate.getMonth() + 1).padStart(2, '0');
                const year = latestDate.getFullYear();
                serveDateError.textContent = `Ngày cập nhật phải từ ${day}/${month}/${year} trở đi`;
                serveDateError.style.display = 'block';
                serveDateInput.classList.add('is-invalid');
                isServeValid = false;
            } else {
                serveDateError.textContent = '';
                serveDateError.style.display = 'none';
                serveDateInput.classList.remove('is-invalid');
            }
        } else {
            // Trạng thái trống → cho phép Số QĐ + Ngày trống
            serveDecisionError.textContent = '';
            serveDecisionError.style.display = 'none';
            serveDecisionInput.classList.remove('is-invalid');
            serveDateError.textContent = '';
            serveDateError.style.display = 'none';
            serveDateInput.classList.remove('is-invalid');
        }

        return isServeValid;
    }

    // Setup event listeners for real-time validation
    if (serveStatusInput) {
        serveStatusInput.addEventListener('change', function() {
            validateServeForm();
        });
    }

    if (serveDecisionInput) {
        serveDecisionInput.addEventListener('blur', function() {
            if (serveStatusInput.value !== '') {
                validateServeForm();
            }
        });
        serveDecisionInput.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                validateServeForm();
            }
        });
    }

    if (serveDateInput) {
        serveDateInput.addEventListener('blur', function() {
            if (serveStatusInput.value !== '') {
                validateServeForm();
            }
        });
        serveDateInput.addEventListener('change', function() {
            if (serveStatusInput.value !== '' || this.classList.contains('is-invalid')) {
                validateServeForm();
            }
        });
    }

    // Form submit validation
    $('#addEmployeeForm').on('submit', function(e) {
        let isValid = true;

        fieldsToValidate.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });

        // Check serve validation
        if (!validateServeForm()) {
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            return false;
        }
    });

    // ========================================
    // ✅ PHASE 1: SWEETALERT WARNING - Leader Status Change
    // ========================================
    let previousServeStatus = $('#serve_status').val() || '';

    $(document).on('focus', '#serve_status', function() {
        previousServeStatus = $(this).val() || '';
    });

    $(document).on('change', '#serve_status', function() {
        const $this = $(this);
        const newStatus = $this.val();

        // Đọc dữ liệu từ data attributes
        const isLeader = $this.data('is-leader') === true || $this.data('is-leader') === 'true';
        const subordinatesCount = parseInt($this.data('subordinates-count')) || 0;
        const leaderType = $this.data('leader-type');

        console.log('Status change detected:', {
            isLeader,
            subordinatesCount,
            newStatus,
            leaderType
        });

        // Nếu là lãnh đạo HOẶC có cấp dưới, và đổi sang trạng thái nghỉ/chuyển
        if ((isLeader || subordinatesCount > 0) && ['chuyen_cong_tac', 'nghi_huu'].includes(newStatus)) {
            const statusLabel = newStatus === 'chuyen_cong_tac' ? 'Chuyển công tác' : 'Nghỉ hưu';
            const statusColor = newStatus === 'chuyen_cong_tac' ? '#f59e0b' : '#ef4444';

            Swal.fire({
                title: 'Xác nhận chuyển trạng thái?',
                html: `
                        <div class="text-start" style="text-align: left;">
                            <p style="margin-bottom: 15px; font-size: 14px;">
                                <strong>Bạn đang thay đổi trạng thái của:</strong>
                            </p>
                            <div style="margin-bottom: 20px;">
                                <span class="badge" style="background-color: ${statusColor}; padding: 8px 12px; font-size: 12px; border-radius: 4px; color: white; display: inline-block;">
                                    ${leaderType} → ${statusLabel}
                                </span>
                            </div>

                            <div style="background-color: #fef2f2; border-left: 4px solid #ef4444; padding: 12px; border-radius: 4px; margin-bottom: 15px;">
                                <p style="margin: 0; color: #991b1b; font-size: 13px; font-weight: 600;">
                                    <i class="fa-solid fa-exclamation-circle" style="margin-right: 8px;"></i>
                                    ${subordinatesCount} cấp dưới sẽ không còn hiển thị cấp trên trực tiếp trong sơ đồ tổ chức
                                </p>
                            </div>

                            <div style="background-color: #eff6ff; border-left: 4px solid #3b82f6; padding: 12px; border-radius: 4px;">
                                <p style="margin: 0; color: #1e40af; font-size: 13px;">
                                    <i class="fa-solid fa-info-circle" style="margin-right: 8px;"></i>
                                    Vui lòng cập nhật <strong>cấp trên trực tiếp</strong> mới cho những cán bộ cấp dưới này.
                                </p>
                            </div>
                        </div>
                    `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Tiếp tục',
                cancelButtonText: 'Hủy',
                allowOutsideClick: false,
            }).then((result) => {
                if (!result.isConfirmed) {
                    $('#serve_status').val(previousServeStatus);
                    validateServeForm();
                } else {
                    previousServeStatus = newStatus;
                    validateServeForm();
                }
            });
        } else {
            // Nếu không phải là lãnh đạo hoặc không có cấp dưới, ghi nhận giá trị mới
            previousServeStatus = newStatus;
            validateServeForm();
        }
    });

    // Styling for invalid inputs
    const style = document.createElement('style');
    style.textContent = `
            .is-invalid {
                border-color: #dc2626 !important;
                background-color: #fef2f2 !important;
            }

            .is-invalid:focus {
                border-color: #dc2626 !important;
                box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
            }

            .error-message {
                display: block;
                font-size: 12px;
                margin-top: 4px;
                animation: slideDown 0.2s ease;
            }

            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-5px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
    document.head.appendChild(style);
</script>
@endpush