@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Thông Báo Khách Hàng - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Thông Báo Khách Hàng</h1>
        <p class="mb-0 text-muted small">Quản lý thông báo tự động và gửi thông báo trực tiếp đến khu vực tài khoản của khách hàng.</p>
    </div>
    <a href="{{ route('admin.notification.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Gửi Thông Báo Mới
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.notification') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-6 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tìm kiếm tiêu đề / nội dung / khách hàng</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Nhập tiêu đề thông báo, nội dung hoặc tên khách hàng...">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Trạng thái đọc</label>
                <select name="is_read" class="form-control form-control-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="0" {{ (string)($isRead ?? '') === '0' ? 'selected' : '' }}>Chưa đọc</option>
                    <option value="1" {{ (string)($isRead ?? '') === '1' ? 'selected' : '' }}>Đã đọc</option>
                </select>
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.notification') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Thông Báo Khách Hàng ({{ $notifications->total() }} bản ghi)</h6>
        <a href="{{ route('admin.notification.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Gửi Thông Báo</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 150px; min-width: 130px; white-space: nowrap;">ID &amp; Thời Gian</th>
                        <th style="min-width: 180px;">Khách Hàng Nhận</th>
                        <th>Tiêu Đề &amp; Nội Dung Thông Báo</th>
                        <th class="text-center" style="width: 150px;">Trạng Thái Đọc</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>ID &amp; Thời Gian</th>
                        <th>Khách Hàng Nhận</th>
                        <th>Tiêu Đề &amp; Nội Dung Thông Báo</th>
                        <th class="text-center">Trạng Thái Đọc</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($notifications as $noti)
                        <tr>
                            <td>
                                <span class="font-weight-bold text-muted">#{{ $noti->id }}</span>
                                <div class="small text-gray-700">{{ \Carbon\Carbon::parse($noti->created_at)->format('d/m/Y H:i') }}</div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-primary">{{ optional($noti->guest)->display_name ?? ('Khách #' . $noti->guest_id) }}</div>
                                <div class="small text-muted">{{ optional($noti->guest)->email }}</div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-gray-800">{{ $noti->title }}</div>
                                <div class="small text-muted">{{ $noti->message }}</div>
                            </td>
                            <td>
                                @if($noti->is_read)
                                    <span class="badge badge-success badge-pill-status">Đã xem</span>
                                @else
                                    <span class="badge badge-warning text-dark badge-pill-status">Chưa đọc</span>
                                @endif
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.notification.edit', $noti->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.notification.destroy', $noti->id) }}"
                                        data-name="thông báo #{{ $noti->id }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có thông báo nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $notifications->links() }}
        </div>
    </div>
</div>
@endsection
