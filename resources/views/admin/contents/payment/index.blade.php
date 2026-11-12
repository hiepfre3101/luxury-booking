@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Phương Thức Thanh Toán - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Phương Thức Thanh Toán</h1>
        <p class="mb-0 text-muted small">Cấu hình phương thức thanh toán tiền mặt tại quầy, chuyển khoản hoặc cổng thanh toán VNPay Sandbox.</p>
    </div>
    <a href="{{ route('admin.payment.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Phương Thức
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.payment') }}" method="GET" class="form-row align-items-center">
            <div class="col-md-9 mb-2 mb-md-0">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Nhập tên hoặc mã phương thức thanh toán...">
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.payment') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Phương Thức Thanh Toán ({{ $payments->total() }} bản ghi)</h6>
        <a href="{{ route('admin.payment.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 140px; min-width: 120px;">ID &amp; Mã Cổng</th>
                        <th style="min-width: 200px;">Tên Phương Thức Thanh Toán</th>
                        <th>Mô Tả Hướng Dẫn</th>
                        <th class="text-center" style="width: 170px;">Số Đơn &amp; Trạng Thái</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>ID &amp; Mã Cổng</th>
                        <th>Tên Phương Thức Thanh Toán</th>
                        <th>Mô Tả Hướng Dẫn</th>
                        <th class="text-center">Số Đơn &amp; Trạng Thái</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($payments as $pm)
                        <tr>
                            <td>
                                <span class="font-weight-bold text-muted">#{{ $pm->id }}</span>
                                <div><span class="badge badge-dark">{{ strtoupper($pm->code ?: 'CASH') }}</span></div>
                            </td>
                            <td class="font-weight-bold text-gray-800">{{ $pm->name }}</td>
                            <td class="text-muted">{{ $pm->description ?: 'Thanh toán an toàn khi đặt phòng' }}</td>
                            <td>
                                <span class="badge badge-info">{{ $pm->bookings_count ?? $pm->bookings()->count() }} đơn</span>
                                <div class="mt-1">
                                    @if($pm->is_active ?? true)
                                        <span class="badge badge-success">Hoạt động</span>
                                    @else
                                        <span class="badge badge-secondary">Tạm ẩn</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.payment.edit', $pm->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.payment.destroy', $pm->id) }}"
                                        data-name="phương thức {{ $pm->name }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có phương thức thanh toán nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection
