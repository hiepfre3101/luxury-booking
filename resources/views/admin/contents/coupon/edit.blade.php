@extends('admin.layouts.dashboard')
@section('title', 'Chỉnh Sửa Mã Giảm Giá - ' . $coupon->code)
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Chỉnh Sửa Mã Giảm Giá: {{ $coupon->code }}</h1>
    <a href="{{ route('admin.coupon') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Cập Nhật Mã Giảm Giá</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.coupon.update', $coupon->id) }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Mã Code <span class="text-danger">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $coupon->code) }}" class="form-control text-uppercase" required>
                </div>
                <div class="form-group col-md-8">
                    <label class="font-weight-bold">Tên chương trình ưu đãi <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $coupon->name) }}" class="form-control" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Loại giảm giá</label>
                    <select name="discount_type" class="form-control">
                        <option value="percent" {{ $coupon->discount_type === 'percent' ? 'selected' : '' }}>Theo phần trăm (%)</option>
                        <option value="fixed" {{ $coupon->discount_type === 'fixed' ? 'selected' : '' }}>Số tiền cố định (VNĐ)</option>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Giá trị giảm <span class="text-danger">*</span></label>
                    <input type="number" name="discount_value" value="{{ old('discount_value', $coupon->discount_value) }}" min="1" class="form-control" required>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Đơn hàng tối thiểu (VNĐ)</label>
                    <input type="number" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount) }}" min="0" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Giảm tối đa (VNĐ)</label>
                    <input type="number" name="max_discount_amount" value="{{ old('max_discount_amount', $coupon->max_discount_amount) }}" min="0" class="form-control">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Giới hạn lượt sử dụng</label>
                    <input type="number" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}" min="1" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Ngày bắt đầu hiệu lực</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $coupon->start_date ? $coupon->start_date->format('Y-m-d') : '') }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Ngày hết hạn</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $coupon->end_date ? $coupon->end_date->format('Y-m-d') : '') }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Trạng thái</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ $coupon->is_active ? 'selected' : '' }}>Đang hoạt động</option>
                        <option value="0" {{ !$coupon->is_active ? 'selected' : '' }}>Ngừng áp dụng</option>
                    </select>
                </div>
            </div>

            <div class="text-right">
                <a href="{{ route('admin.coupon') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Cập Nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection
