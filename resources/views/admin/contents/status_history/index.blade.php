@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Nhật Ký Trạng Thái Đặt Phòng - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Nhật Ký Lịch Sử Trạng Thái Đặt Phòng</h1>
        <p class="mb-0 text-muted small">Theo dõi toàn bộ quá trình chuyển trạng thái đơn đặt phòng (Tạo mới &rarr; Xác nhận &rarr; Nhận phòng &rarr; Trả phòng / Hủy).</p>
    </div>
    <a href="{{ route('admin.status_history.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Ghi Chú Nhật Ký
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.status_history') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-6 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tìm theo mã đặt phòng / ghi chú</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Nhập mã đơn BK-..., tên khách hoặc nội dung ghi chú...">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Trạng thái đích</label>
                <select name="to_status" class="form-control form-control-sm">
                    <option value="">-- Tất cả trạng thái --</option>
                    @foreach(\App\Models\Frontend\BookingModel::STATUS_LABELS as $k => $v)
                        <option value="{{ $k }}" {{ ($toStatus ?? '') === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.status_history') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Nhật Ký Trạng Thái ({{ $histories->total() }} bản ghi)</h6>
        <a href="{{ route('admin.status_history.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 150px; min-width: 130px; white-space: nowrap;">ID &amp; Thời Gian</th>
                        <th style="min-width: 200px;">Đơn Đặt Phòng &amp; Khách Hàng</th>
                        <th style="min-width: 180px;">Bước Chuyển Trạng Thái</th>
                        <th>Người Thực Hiện &amp; Ghi Chú</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>ID &amp; Thời Gian</th>
                        <th>Đơn Đặt Phòng &amp; Khách Hàng</th>
                        <th>Bước Chuyển Trạng Thái</th>
                        <th>Người Thực Hiện &amp; Ghi Chú</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($histories as $h)
                        <tr>
                            <td>
                                <span class="font-weight-bold text-muted">#{{ $h->id }}</span>
                                <div class="small text-gray-700">{{ \Carbon\Carbon::parse($h->created_at)->format('d/m/Y H:i') }}</div>
                            </td>
                            <td>
                                @if($h->booking)
                                    <a href="{{ route('admin.booking.show', $h->booking->id) }}" class="font-weight-bold text-primary">
                                        #{{ $h->booking->booking_code ?: ('BK-' . $h->booking->id) }}
                                    </a>
                                    <div class="small text-gray-800">{{ $h->booking->name }}</div>
                                @else
                                    <span class="text-muted">Đơn #{{ $h->booking_id }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-light border">
                                    {{ $h->from_status ? (\App\Models\Frontend\BookingModel::STATUS_LABELS[$h->from_status] ?? $h->from_status) : 'Khởi tạo' }}
                                </span>
                                <i class="fas fa-arrow-right mx-1 text-muted fa-xs"></i>
                                <span class="badge badge-primary">
                                    {{ \App\Models\Frontend\BookingModel::STATUS_LABELS[$h->to_status] ?? $h->to_status }}
                                </span>
                            </td>
                            <td>
                                @if(strtolower($h->changed_by_type ?? '') === 'guest')
                                    <span class="badge badge-info">Khách hàng</span>
                                @else
                                    <span class="badge badge-primary">Quản trị viên</span>
                                @endif
                                <div class="small text-gray-800 mt-1">{{ $h->note }}</div>
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.status_history.edit', $h->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.status_history.destroy', $h->id) }}"
                                        data-name="nhật ký #{{ $h->id }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có nhật ký trạng thái nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $histories->links() }}
        </div>
    </div>
</div>
@endsection
