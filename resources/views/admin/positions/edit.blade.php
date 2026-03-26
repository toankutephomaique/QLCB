@extends('layouts.app')

@section('title', 'Chỉnh sửa chức danh')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Chỉnh sửa chức danh</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.positions.update', $position->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Tên chức danh <span class="text-danger">*</span></label>
            <input type="text" name="ten_chuc_danh" id="title" class="form-control"
                value="{{ old('ten_chuc_danh', $position->ten_chuc_danh) }}" required>
            @error('ten_chuc_danh')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Báo cáo cho <span class="text-danger">*</span></label>
            <select name="bao_cao_cho" id="bao_cao_cho" class="form-select"
                value="{{ old('bao_cao_cho', $position->bao_cao_cho) }}">
                <option value="" hidden>-- Chọn chức danh --</option>
                @foreach ($positionsList as $pos)
                    <option value="{{ $pos->id }}"
                        {{ old('bao_cao_cho', $position->bao_cao_cho) == $pos->id ? 'selected' : '' }}>
                        {{ $pos->ten_chuc_danh }}
                    </option>
                @endforeach
            </select>
            @error('bao_cao_cho')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-row mb-3 row">
            <div class="form-group col-md-6 col-12">
                <label for="la_lanh_dao_phong" class="form-label">Là lãnh đạo phòng <span
                        class="text-danger">*</span></label>
                <select name="la_lanh_dao_phong" id="la_lanh_dao_phong" class="form-select">
                    <option value="0"
                        {{ old('la_lanh_dao_phong', $position->la_lanh_dao_phong) == 0 ? 'selected' : '' }}>Không</option>
                    <option value="1"
                        {{ old('la_lanh_dao_phong', $position->la_lanh_dao_phong) == 1 ? 'selected' : '' }}>Có</option>
                </select>
                @error('la_lanh_dao_phong')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group col-md-6 col-12">
                <label for="la_chi_huy_doi" class="form-label">Là chỉ huy đội <span class="text-danger">*</span></label>
                <select name="la_chi_huy_doi" id="la_chi_huy_doi" class="form-select">
                    <option value="0" {{ old('la_chi_huy_doi', $position->la_chi_huy_doi) == 0 ? 'selected' : '' }}>
                        Không</option>
                    <option value="1" {{ old('la_chi_huy_doi', $position->la_chi_huy_doi) == 1 ? 'selected' : '' }}>Có
                    </option>
                </select>
                @error('la_chi_huy_doi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="thu_tu_hien_thi" class="form-label">Thứ tự hiển thị <span class="text-danger">*</span></label>
            <input type="number" min="0" step="1" name="thu_tu_hien_thi" id="thu_tu_hien_thi"
                class="form-control" rows="2" value="{{ old('thu_tu_hien_thi', $position->thu_tu_hien_thi) }}" />
        </div>

        <div class="mb-3">
            <label for="mo_ta" class="form-label">Mô tả</label>
            <textarea name="mo_ta" id="mo_ta" class="form-control" rows="2">{{ old('mo_ta', $position->mo_ta) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('admin.positions.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
@endsection
