@extends('layouts.app')

@section('title', 'Chi tiết cán bộ')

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

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
    }

    /* OFFICER DETAIL CONTAINER */
    .officer-detail-container {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-soft);
        padding: 32px;
    }

    .officer-header {
        display: flex;
        gap: 32px;
        margin-bottom: 32px;
        padding-bottom: 32px;
        border-bottom: 2px solid var(--border-soft);
    }

    .officer-avatar {
        flex-shrink: 0;
    }

    .avatar-image {
        width: 200px;
        height: 200px;
        border-radius: 16px;
        object-fit: cover;
        box-shadow: var(--shadow-soft);
        border: 4px solid var(--border-soft);
    }

    .officer-info {
        flex: 1;
    }

    .officer-name {
        font-size: 32px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 12px;
    }

    .officer-position {
        font-size: 18px;
        color: var(--primary);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .officer-department {
        font-size: 16px;
        color: var(--text-sub);
        margin-bottom: 16px;
    }

    .officer-badges {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 16px;
    }

    .badge {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
    }

    .badge-primary {
        background: var(--primary-soft);
        color: var(--primary);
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

    /* INFO SECTIONS */
    .info-section {
        margin-bottom: 32px;
    }

    .section-title {
        font-size: 20px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--border-soft);
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .info-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .info-label {
        font-size: 14px;
        color: var(--text-sub);
        font-weight: 500;
    }

    .info-value {
        font-size: 16px;
        color: var(--text-main);
        font-weight: 400;
    }

    .info-value.empty {
        color: var(--text-sub);
        font-style: italic;
    }

    .info-full {
        grid-column: 1 / -1;
    }

    .info-description {
        padding: 16px;
        background: var(--bg-soft);
        border-radius: 12px;
        border-left: 4px solid var(--primary);
        white-space: pre-wrap;
    }

    /* ACTIONS */
    .detail-actions {
        display: flex;
        gap: 16px;
        justify-content: flex-end;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid var(--border-soft);
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .officer-header {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .info-grid,
        .info-grid-3 {
            grid-template-columns: 1fr;
        }

        .officer-name {
            font-size: 24px;
        }

        .avatar-image {
            width: 150px;
            height: 150px;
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
            <h1 class="page-title">Chi tiết cán bộ</h1>
        </div>
        <div class="header-actions">
            @auth
            <a @if (auth()->user()->role === 'admin') href="{{ route('admin.officer.index') }}"
                @elseif(auth()->user()->role === 'user') href="{{ route('officer.index') }}" @endif
                class="btn btn-secondary">
                ← Quay lại
            </a>
            @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.officer.edit', $officer->id) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen-to-square" style="color: #6366f1;"></i> Chỉnh sửa
            </a>
            @endif
            @else
            <a href="{{ route('officer.index') }}" class="btn btn-secondary">
                ← Quay lại
            </a>
            @endauth
        </div>
    </div>

    <div class="officer-detail-container">
        <!-- HEADER: Avatar + Thông tin chính -->
        <div class="officer-header">
            <div class="officer-avatar">
                @if ($officer->anh_dai_dien)
                <img src="{{ asset($officer->getAnhDaiDienUrlAttribute()) }}" alt="{{ $officer->ho_ten }}"
                    class="avatar-image">
                @endif
            </div>
            <div class="officer-info">
                <h2 class="officer-name">{{ $officer->ho_ten }}</h2>
                <div class="officer-position">
                    {{ $officer->position ? $officer->position->ten_chuc_danh : 'Chưa có chức vụ' }}
                </div>
                <div class="officer-department">
                    {{ $officer->currentPositionDepartment ? $officer->currentPositionDepartment->department->name : 'Chưa có phòng ban' }}
                </div>
                <div class="officer-badges">
                    @if ($officer->cap_bac)
                    <span class="badge badge-primary">{{ $officer->cap_bac }}</span>
                    @endif

                    @php
                    $latestServe = \App\Models\Serve::getLatestForOfficer($officer->id);
                    $status = $latestServe ? $latestServe->trang_thai : null;
                    @endphp

                    @if ($status)
                    <span class="badge badge-success"
                        style="background-color: {{ $status == 'nghi_huu' ? '#fee2e2' : ($status == 'chuyen_cong_tac' ? '#fef3c7' : '#d1fae5') }}; color: {{ $status == 'nghi_huu' ? '#dc2626' : ($status == 'chuyen_cong_tac' ? '#d97706' : '#065f46') }}">
                        @if ($status === 'dang_cong_tac')
                        Đang công tác
                        @elseif($status === 'chuyen_cong_tac')
                        Chuyển công tác
                        @elseif($status === 'nghi_huu')
                        Nghỉ hưu
                        @else
                        {{ $status }}
                        @endif
                    </span>
                    @else
                    <span class="badge badge-secondary">Chưa cập nhật trạng thái</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- SECTION 1: Thông tin cơ bản -->
        <div class="info-section">
            <h3 class="section-title"><i class="fa-solid fa-clipboard-list" style="color: #3b82f6;"></i> Thông tin cơ
                bản</h3>
            <div class="info-grid-3">
                <div class="info-item">
                    <div class="info-label">Ngày sinh</div>
                    <div class="info-value {{ $officer->ngay_sinh ? '' : 'empty' }}">
                        {{ $officer->ngay_sinh ? \Carbon\Carbon::parse($officer->ngay_sinh)->format('d/m/Y') : 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Số điện thoại</div>
                    <div class="info-value {{ $officer->dien_thoai ? '' : 'empty' }}">
                        {{ $officer->dien_thoai ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value {{ $officer->email ? '' : 'empty' }}">
                        {{ $officer->email ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">CCCD</div>
                    <div class="info-value {{ $officer->cccd ? '' : 'empty' }}">
                        {{ $officer->cccd ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Quê quán</div>
                    <div class="info-value {{ $officer->que_quan ? '' : 'empty' }}">
                        {{ $officer->que_quan ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Địa chỉ thường trú</div>
                    <div class="info-value {{ $officer->noi_o ? '' : 'empty' }}">
                        {{ $officer->noi_o ?: 'Chưa có thông tin' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: Thông tin công tác -->
        <div class="info-section">
            <h3 class="section-title"><i class="fa-solid fa-briefcase" style="color: #8b5cf6;"></i> Quá trình công tác
            </h3>
            <!-- <div class="info-grid mb-3">
                <div class="info-item">
                    <div class="info-label">Cấp trên trực tiếp</div>
                    <div class="info-value {{ $officer->parentOfficer ? '' : 'empty' }}">
                        {{ $officer->parentOfficer ? $officer->parentOfficer->ho_ten : 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Mức lương hiện tại</div>
                    <div class="info-value {{ $officer->luong_hien_tai ? '' : 'empty' }}">
                        {{ $officer->luong_hien_tai ? number_format($officer->luong_hien_tai, 0, ',', ',') . ' VNĐ' : 'Chưa có thông tin' }}
                    </div>
                </div>
            </div> -->

            <div class="info-grid">
                <div class="info-item info-full">
                    @if ($officer->Serves && $officer->Serves->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Thời gian</th>
                                    <th>Trạng thái</th>
                                    <th>Số quyết định</th>
                                    <th>File đính kèm</th>
                                    @auth
                                    @if(auth()->user()->role === 'admin')
                                    <th style="width:60px;"></th>
                                    @endif
                                    @endauth
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($officer->Serves()->orderByDesc('time')->orderByDesc('created_at')->orderByDesc('id')->get() as $serve)
                                <tr>
                                    <td>{{ $serve->time ? \Carbon\Carbon::parse($serve->time)->format('d/m/Y') : '' }}
                                    </td>
                                    <td>
                                        @if ($serve->trang_thai === 'dang_cong_tac')
                                        <span class="badge badge-success">Đang công tác</span>
                                        @elseif($serve->trang_thai === 'chuyen_cong_tac')
                                        <span class="badge badge-warning text-dark">Chuyển công tác</span>
                                        @elseif($serve->trang_thai === 'nghi_huu')
                                        <span class="badge badge-danger">Nghỉ hưu</span>
                                        @else
                                        {{ $serve->trang_thai }}
                                        @endif
                                    </td>
                                    <td>{{ $serve->so_quyet_dinh }}</td>
                                    <td>
                                        @if ($serve->file_tham_chieu)
                                        <a href="{{ $serve->file_tham_chieu_url }}" target="_blank"
                                            class="text-primary">
                                            <i class="fa-solid fa-paperclip" style="color: #6366f1;"></i>
                                            Xem file
                                        </a>
                                        @endif
                                    </td>
                                    @auth
                                    @if(auth()->user()->role === 'admin')
                                    <td class="text-center">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger py-0 px-1 delete-serve-btn"
                                            data-id="{{ $serve->id }}"
                                            data-url="{{ route('admin.officer.serve.destroy', [$officer->id, $serve->id]) }}"
                                            title="Xóa bản ghi">
                                            <i class="fa-solid fa-trash-can" style="font-size:13px;"></i>
                                        </button>
                                    </td>
                                    @endif
                                    @endauth
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-muted fst-italic">Chưa có thông tin công tác</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- SECTION 3: Trình độ học vấn -->
        <div class="info-section">
            <h3 class="section-title"><i class="fa-solid fa-graduation-cap" style="color: #3b82f6;"></i> Trình độ học
                vấn</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Trình độ học vấn</div>
                    <div class="info-value {{ $officer->trinh_do_hoc_van ? '' : 'empty' }}">
                        {{ $officer->trinh_do_hoc_van ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Trình độ nghiệp vụ</div>
                    <div class="info-value {{ $officer->trinh_do_nghiep_vu ? '' : 'empty' }}">
                        {{ $officer->trinh_do_nghiep_vu ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Trình độ khác</div>
                    <div class="info-value {{ $officer->trinh_do_khac ? '' : 'empty' }}">
                        {{ $officer->trinh_do_khac ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Chuyên ngành</div>
                    <div class="info-value {{ $officer->chuyen_nganh ? '' : 'empty' }}">
                        {{ $officer->chuyen_nganh ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Lý luận chính trị</div>
                    <div class="info-value {{ $officer->ly_luan_chinh_tri ? '' : 'empty' }}">
                        {{ $officer->ly_luan_chinh_tri ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Sát hạch viên hạng</div>
                    <div class="info-value {{ $officer->sat_hach_vien_hang ? '' : 'empty' }}">
                        {{ $officer->sat_hach_vien_hang ?: 'Chưa có thông tin' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 4: Thông tin bổ sung (cho Đội trưởng) -->
        @if ($officer->position && $officer->position->cap === 'doi_truong')
        <div class="info-section">
            <h3 class="section-title"><i class="fa-solid fa-star" style="color: #f59e0b;"></i> Thông tin bổ sung
            </h3>
            <div class="info-grid-3">
                <div class="info-item">
                    <div class="info-label">Bồi dưỡng nghiệp vụ</div>
                    <div class="info-value {{ $officer->boi_duong_nghiep_vu ? '' : 'empty' }}">
                        {{ $officer->boi_duong_nghiep_vu ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Chứng nhận ANQP</div>
                    <div class="info-value {{ $officer->chung_nhan_anqp ? '' : 'empty' }}">
                        {{ $officer->chung_nhan_anqp ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Quy hoạch</div>
                    <div class="info-value {{ $officer->quy_hoach ? '' : 'empty' }}">
                        {{ $officer->quy_hoach ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Phân loại chuyên môn hàng năm</div>
                    <div class="info-value {{ $officer->phan_loai_chuyen_mon_hang_nam ? '' : 'empty' }}">
                        {{ $officer->phan_loai_chuyen_mon_hang_nam ?: 'Chưa có thông tin' }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phân loại thi đua hàng năm</div>
                    <div class="info-value {{ $officer->phan_loai_thi_dua_hang_nam ? '' : 'empty' }}">
                        {{ $officer->phan_loai_thi_dua_hang_nam ?: 'Chưa có thông tin' }}
                    </div>
                </div>
            </div>
        </div>
        @endif



        <!-- SECTION: Khen thưởng & Kỷ luật -->
        @php
        $achievements = $officer->AchievementsViolations->where('type', 'achievement');
        $violations = $officer->AchievementsViolations->where('type', 'violation');
        @endphp
        @if ($achievements->count() > 0 || $violations->count() > 0)
        <div class="info-section">
            <h3 class="section-title"><i class="fa-solid fa-medal" style="color: #f59e0b;"></i> Khen thưởng & Kỷ
                luật</h3>
            <div class="info-grid">
                <div class="info-item info-full">
                    <div class="info-label">Khen thưởng</div>
                    @if ($achievements->count() > 0)
                    @foreach ($achievements as $achievement)
                    <div class="mb-3 p-3 border rounded bg-light">
                        <div class="fw-bold mb-1">
                            {{ $achievement->year ? 'Năm ' . $achievement->year : 'Chưa có năm' }}:
                        </div>
                        <div class="info-description mb-2">{{ $achievement->description }}</div>
                        @if ($achievement->document_reference)
                        <a href="{{ $achievement->document_reference_url }}" target="_blank"
                            class="btn btn-sm"
                            style="background: var(--primary-soft); color: var(--primary); padding: 6px 12px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; width: fit-content;">
                            <i class="fa-solid fa-paperclip" style="color: #6366f1;"></i> Xem file
                        </a>
                        @endif
                    </div>
                    @endforeach
                    @else
                    <div class="text-muted fst-italic">Không có dữ liệu</div>
                    @endif
                </div>

                <div class="info-item info-full">
                    <div class="info-label">Kỷ luật</div>
                    @if ($violations->count() > 0)
                    @foreach ($violations as $violation)
                    <div class="mb-3 p-3 border rounded bg-light">
                        <div class="fw-bold mb-1">
                            {{ $violation->year ? 'Năm ' . $violation->year : 'Chưa có năm' }}:
                        </div>
                        <div class="info-description mb-2">{{ $violation->description }}</div>
                        @if ($violation->document_reference)
                        <a href="{{ $violation->document_reference_url }}" target="_blank"
                            class="btn btn-sm"
                            style="background: #fee2e2; color: #dc2626; padding: 6px 12px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; width: fit-content;">
                            <i class="fa-solid fa-paperclip" style="color: #6366f1;"></i> Xem file
                        </a>
                        @endif
                    </div>
                    @endforeach
                    @else
                    <div class="text-muted fst-italic">Không có dữ liệu</div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- SECTION 5: Nhiệm vụ và ghi chú -->
        @if ($officer->nhiem_vu_cong_viec || $officer->ghi_chu)
        <div class="info-section">
            <h3 class="section-title"><i class="fa-solid fa-file-pen" style="color: #6366f1;"></i> Nhiệm vụ và
                ghi chú</h3>
            @if ($officer->nhiem_vu_cong_viec)
            <div class="info-item info-full">
                <div class="info-label">Nhiệm vụ công việc</div>
                <div class="info-description">{{ $officer->nhiem_vu_cong_viec }}</div>
            </div>
            @endif
            @if ($officer->ghi_chu)
            <div class="info-item info-full" style="margin-top: 20px;">
                <div class="info-label">Ghi chú</div>
                <div class="info-description">{{ $officer->ghi_chu }}</div>
            </div>
            @endif
        </div>
        @endif

        <!-- ACTIONS -->
        <div class="detail-actions">
            @auth
            <a @if (auth()->user()->role === 'admin') href="{{ route('admin.officer.index') }}"
                @elseif(auth()->user()->role === 'user') href="{{ route('officer.index') }}" @endif
                class="btn btn-secondary">
                ← Quay lại danh sách
            </a>
            @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.officer.edit', $officer->id) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen-to-square" style="color: #fff;"></i> Chỉnh sửa thông tin
            </a>
            @endif
            @else
            <a href="{{ route('officer.index') }}" class="btn btn-secondary">
                ← Quay lại danh sách
            </a>
            @endauth
        </div>
    </div>
</main>

{{-- Form xóa serve ẩn (dùng chung) --}}
@auth
@if(auth()->user()->role === 'admin')
<form id="deleteServeForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>
@endif
@endauth

@endsection

@push('scripts')
@auth
@if(auth()->user()->role === 'admin')
<script>
    document.querySelectorAll('.delete-serve-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const url = this.dataset.url;
            Swal.fire({
                title: 'Xóa bản ghi công tác?',
                text: 'Hành động này không thể hoàn tác.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Xóa',
                cancelButtonText: 'Hủy',
            }).then(function(result) {
                if (result.isConfirmed) {
                    const form = document.getElementById('deleteServeForm');
                    form.action = url;
                    form.submit();
                }
            });
        });
    });
</script>
@endif
@endauth
@endpush