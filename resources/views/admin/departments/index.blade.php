@extends('layouts.app')

@section('title', 'Danh sách phòng ban')

@section('content')
    <div class="page-header">
        <div class="d-flex flex-row align-items-center justify-content-between w-100">
            <div>
                <h1 class="page-title">Phòng ban</h1>
                <p class="page-subtitle">Danh sách các phòng ban đã đăng</p>
            </div>
            <a href="{{ route('admin.departments.create') }}">
                <button class="btn btn-light">Thêm phòng ban</button>
            </a>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($departments->isEmpty())
        <p>Chưa có phòng ban nào.</p>
    @else
        <table id="department_table" class="table table-bordered table-striped table-auto">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên phòng ban</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($departments as $key => $department)
                    <tr>
                        <td>{{ $department->id }}</td>
                        <td>{{ $department->name }}</td>
                        <td>{{ $department->status === 1 ? 'Hoạt động' : 'Ngừng hoạt động' }}</td>
                        <td>
                            <a href="{{ route('admin.departments.edit', $department->id) }}" class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-gavel mr-1"></i>Cập nhật
                            </a>
                            <form action="{{ route('admin.departments.destroy', $department->id) }}" method="POST"
                                class="d-inline delete-department-form" id="delete-department-{{ $department->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger confirmed-delete"
                                    data-name="phòng ban {{ $department->name }}">
                                    <i class="fa-solid fa-trash mr-1"></i>Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($departments->hasPages())
            <div class="card-footer clearfix">
                {{ $departments->links() }}
            </div>
        @endif
    @endif
@endsection
