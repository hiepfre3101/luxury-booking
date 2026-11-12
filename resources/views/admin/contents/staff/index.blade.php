@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Quản Trị Viên - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Quản Trị Viên</h1>
        <p class="mb-0 text-muted small">Quản lý danh sách tài khoản quản trị viên và kiểm soát truy cập hệ thống quản trị.</p>
    </div>
    <a href="{{ route('admin.staff.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Quản Trị Viên
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.staff') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-6 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tìm kiếm quản trị viên</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Tên đăng nhập, họ tên, email, SĐT...">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tác nhân hệ thống</label>
                <select name="role" class="form-control form-control-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="admin" {{ ($role ?? '') !== '' ? 'selected' : '' }}>Quản trị viên</option>
                </select>
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.staff') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Danh Sách Quản Trị Viên ({{ $admins->total() }} tài khoản)</h6>
        <a href="{{ route('admin.staff.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 170px;">ID &amp; Tên Đăng Nhập</th>
                        <th style="min-width: 200px;">Họ Tên &amp; Email</th>
                        <th class="text-center" style="width: 180px;">Vai Trò / Phân Quyền</th>
                        <th class="text-center" style="width: 160px;">Trạng Thái Hoạt Động</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>ID &amp; Tên Đăng Nhập</th>
                        <th>Họ Tên &amp; Email</th>
                        <th class="text-center">Vai Trò / Phân Quyền</th>
                        <th class="text-center">Trạng Thái Hoạt Động</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($admins as $adm)
                        <tr>
                            <td>
                                <span class="font-weight-bold text-muted">#{{ $adm->id }}</span>
                                <div class="font-weight-bold text-gray-800">{{ $adm->user_name }}</div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-primary">{{ $adm->display_name }}</div>
                                <div class="small text-muted">{{ $adm->email }} {{ $adm->phone ? ('| ' . $adm->phone) : '' }}</div>
                            </td>
                            <td>
                                <span class="badge badge-primary badge-pill-status">Quản trị viên</span>
                            </td>
                            <td>
                                @if($adm->is_active)
                                    <span class="badge badge-success badge-pill-status">Đang hoạt động</span>
                                @else
                                    <span class="badge badge-danger badge-pill-status">Đã khóa</span>
                                @endif
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.staff.edit', $adm->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.staff.destroy', $adm->id) }}"
                                        data-name="tài khoản quản trị {{ $adm->user_name }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Không tìm thấy quản trị viên nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $admins->links() }}
        </div>
    </div>
</div>
@endsection
