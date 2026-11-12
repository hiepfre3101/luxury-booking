@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Mã Giảm Giá - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Mã Giảm Giá / Ưu Đãi Đặt Phòng</h1>
        <p class="mb-0 text-muted small">Thiết lập mã ưu đãi theo % hoặc số tiền cố định, thời gian hiệu lực, điều kiện đơn tối thiểu và giới hạn lượt dùng.</p>
    </div>
    <a href="{{ route('admin.coupon.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Tạo Mã Giảm Giá
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.coupon') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-6 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tìm kiếm mã giảm giá</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Nhập mã CODE hoặc tên chương trình ưu đãi...">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Trạng thái</label>
                <select name="is_active" class="form-control form-control-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="1" {{ (string)($isActive ?? '') === '1' ? 'selected' : '' }}>Đang kích hoạt</option>
                    <option value="0" {{ (string)($isActive ?? '') === '0' ? 'selected' : '' }}>Đã tắt</option>
                </select>
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.coupon') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Mã Giảm Giá ({{ $coupons->total() }} mã)</h6>
        <a href="{{ route('admin.coupon.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="min-width: 200px;">Mã Code &amp; Tên Ưu Đãi</th>
                        <th style="min-width: 180px;">Mức Giảm &amp; Điều Kiện</th>
                        <th style="width: 170px;">Thời Hạn Hiệu Lực</th>
                        <th class="text-center" style="width: 160px;">Lượt Dùng &amp; Trạng Thái</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Mã Code &amp; Tên Ưu Đãi</th>
                        <th>Mức Giảm &amp; Điều Kiện</th>
                        <th>Thời Hạn Hiệu Lực</th>
                        <th class="text-center">Lượt Dùng &amp; Trạng Thái</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($coupons as $cp)
                        <tr>
                            <td>
                                <span class="badge badge-dark px-2 py-1" style="font-size: 0.85rem;">{{ $cp->code }}</span>
                                <div class="font-weight-bold text-gray-800 mt-1">{{ $cp->name }}</div>
                            </td>
                            <td>
                                @if($cp->discount_type === 'percent')
                                    <div class="font-weight-bold text-danger">Giảm {{ (float)$cp->discount_value }}%</div>
                                    @if($cp->max_discount_amount)
                                        <small class="text-muted">Tối đa {{ number_format($cp->max_discount_amount) }}đ</small>
                                    @endif
                                @else
                                    <div class="font-weight-bold text-danger">Giảm {{ number_format($cp->discount_value) }} VNĐ</div>
                                @endif
                                <div class="small text-muted">Đơn tối thiểu: {{ number_format($cp->min_order_amount) }}đ</div>
                            </td>
                            <td>
                                <div>Từ: <strong>{{ $cp->start_date ? $cp->start_date->format('d/m/Y') : 'Mọi lúc' }}</strong></div>
                                <div>Đến: <strong>{{ $cp->end_date ? $cp->end_date->format('d/m/Y') : 'Không giới hạn' }}</strong></div>
                            </td>
                            <td>
                                <div>Đã dùng: <strong>{{ $cp->used_count }}</strong> / {{ $cp->usage_limit ?: '∞' }} lượt</div>
                                <div class="mt-1">
                                    @php
                                        $nowDate = \Carbon\Carbon::today();
                                        $isExpired = $cp->end_date && \Carbon\Carbon::parse($cp->end_date)->lt($nowDate);
                                        $isUpcoming = $cp->start_date && \Carbon\Carbon::parse($cp->start_date)->gt($nowDate);
                                        $isQuotaFull = $cp->usage_limit !== null && (int)$cp->used_count >= (int)$cp->usage_limit;
                                    @endphp
                                    @if(!$cp->is_active)
                                        <span class="badge badge-secondary">Ngừng áp dụng</span>
                                    @elseif($isExpired)
                                        <span class="badge badge-danger">Đã hết hạn</span>
                                    @elseif($isQuotaFull)
                                        <span class="badge badge-warning text-dark">Hết lượt dùng</span>
                                    @elseif($isUpcoming)
                                        <span class="badge badge-info">Chưa đến hạn</span>
                                    @else
                                        <span class="badge badge-success">Đang hoạt động</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.coupon.edit', $cp->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.coupon.destroy', $cp->id) }}"
                                        data-name="mã giảm giá {{ $cp->code }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có mã giảm giá nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $coupons->links() }}
        </div>
    </div>
</div>
@endsection
