@extends('layouts.app')

@section('title', 'Danh sách chức danh')

@section('content')
    <div class="page-header">
        <div class="d-flex flex-row align-items-center justify-content-between w-100">
            <div>
                <h1 class="page-title">Chức danh</h1>
                <p class="page-subtitle">Danh sách các chức danh đã đăng</p>
            </div>
            <a href="{{ route('admin.positions.create') }}">
                <button class="btn btn-light">Thêm chức danh</button>
            </a>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
     @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($positions->isEmpty())
        <p>Chưa có chức danh nào.</p>
    @else
        <table id="position_table" class="table table-bordered table-striped table-auto">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên chức danh</th>
                    <th>Là lãnh đạo phòng</th>
                    <th>Là chỉ huy đội</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($positions as $key => $position)
                    <tr>
                        <td>{{ $position->id }}</td>
                        <td>{{ $position->ten_chuc_danh }}</td>
                        <td>{{ $position->la_lanh_dao_phong ? 'Có' : 'Không' }}</td>
                        <td>{{ $position->la_chi_huy_doi ? 'Có' : 'Không' }}</td>
                        <td>
                            <a href="{{ route('admin.positions.edit', $position->id) }}" class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-gavel mr-1"></i>Cập nhật
                            </a>
                            <!-- <form action="{{ route('admin.positions.destroy', $position->id) }}" method="POST"
                                class="d-inline delete-position-form" id="delete-position-{{ $position->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger confirmed-delete"
                                    data-name="chức danh {{ $position->ten_chuc_danh }}">
                                    <i class="fa-solid fa-trash mr-1"></i>Xóa
                                </button>
                            </form> -->
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($positions->hasPages())
            <div class="card-footer clearfix">
                {{ $positions->links() }}
            </div>
        @endif
    @endif
@endsection
