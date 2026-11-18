@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Khách Hàng - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Tài Khoản Khách Hàng</h1>
        <p class="mb-0 text-muted small">Xem danh sách tài khoản, tra cứu lịch sử đặt phòng, tìm kiếm khách hàng và quản lý trạng thái khóa/mở tài khoản.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center mt-2 mt-sm-0" style="gap: 0.5rem;">
        @manager
        <a href="{{ route('admin.guest.export') }}" class="btn btn-sm btn-info shadow-sm">
            <i class="fas fa-file-excel fa-sm mr-1"></i> Xuất Excel
        </a>
        @endmanager
        <a href="{{ route('admin.guest.create') }}" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm mr-1"></i> Thêm Khách Hàng
        </a>
    </div>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.guest') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-6 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tìm kiếm khách hàng</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Tên đăng nhập, họ tên, email, số điện thoại...">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Trạng thái tài khoản</label>
                <select name="is_active" class="form-control form-control-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="1" {{ (string)($isActive ?? '') === '1' ? 'selected' : '' }}>Đang hoạt động</option>
                    <option value="0" {{ (string)($isActive ?? '') === '0' ? 'selected' : '' }}>Đang bị khóa</option>
                </select>
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.guest') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Tài Khoản Khách Hàng ({{ $guests->total() }} tài khoản)</h6>
        <a href="{{ route('admin.guest.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="min-width: 180px;">Họ Tên &amp; Tài Khoản</th>
                        <th style="min-width: 180px;">Email &amp; Số Điện Thoại</th>
                        <th>Lịch Sử Đặt Phòng &amp; Đánh Giá</th>
                        <th class="text-center" style="width: 150px;">Trạng Thái Tài Khoản</th>
                        <th class="text-center" style="width: 140px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Họ Tên &amp; Tài Khoản</th>
                        <th>Email &amp; Số Điện Thoại</th>
                        <th>Lịch Sử Đặt Phòng &amp; Đánh Giá</th>
                        <th class="text-center">Trạng Thái Tài Khoản</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($guests as $g)
                        <tr>
                            <td>
                                <a href="{{ route('admin.guest.show', $g->id) }}" class="font-weight-bold text-primary">{{ $g->display_name }}</a>
                                <div class="small text-muted">Tên đăng nhập: <code>{{ $g->user_name }}</code> (Mã: #{{ $g->id }})</div>
                            </td>
                            <td>
                                <div><i class="fas fa-envelope fa-xs text-primary mr-1"></i> {{ $g->email }}</div>
                                <div class="small text-muted"><i class="fas fa-phone-alt fa-xs text-success mr-1"></i> {{ $g->phone ?: 'Chưa cập nhật' }}</div>
                            </td>
                            <td>
                                <a href="{{ route('admin.guest.show', $g->id) }}" class="badge badge-info badge-pill-status mr-2">
                                    {{ $g->bookings_count ?? $g->bookings()->count() }} đơn đặt phòng
                                </a>
                                <a href="{{ route('admin.guest.star_rating', $g->id) }}" class="badge badge-warning text-dark badge-pill-status">
                                    {{ $g->star_ratings_count ?? $g->starRatings()->count() }} đánh giá
                                </a>
                            </td>
                            <td>
                                @if($g->is_active)
                                    <span class="badge badge-success badge-pill-status">Đang hoạt động</span>
                                @else
                                    <span class="badge badge-danger badge-pill-status">Đã khóa</span>
                                @endif
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.guest.show', $g->id) }}" class="btn btn-info btn-sm" title="Xem lịch sử đặt phòng">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.guest.edit', $g->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.guest.toggle', $g->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm" title="{{ $g->is_active ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}">
                                        <i class="fas {{ $g->is_active ? 'fa-lock' : 'fa-unlock' }}"></i>
                                    </button>
                                </form>
                                @manager
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.guest.destroy', $g->id) }}"
                                        data-name="khách hàng {{ $g->display_name }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endmanager
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Không tìm thấy khách hàng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $guests->links() }}
        </div>
    </div>
</div>
@endsection
