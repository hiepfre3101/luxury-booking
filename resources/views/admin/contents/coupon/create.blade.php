@extends('admin.layouts.dashboard')
@section('title', 'Tạo Mã Giảm Giá Mới')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Tạo Mã Giảm Giá Mới</h1>
    <a href="{{ route('admin.coupon') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thông Tin Mã Ưu Đãi</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.coupon.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Mã Code (Viết hoa) <span class="text-danger">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" class="form-control text-uppercase" placeholder="VD: LUXURY20, SUMMER500K" required>
                </div>
                <div class="form-group col-md-8">
                    <label class="font-weight-bold">Tên chương trình ưu đãi <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="VD: Ưu đãi mùa hè giảm 20% đặt phòng" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Loại giảm giá</label>
                    <select name="discount_type" class="form-control">
                        <option value="percent" {{ old('discount_type') === 'percent' ? 'selected' : '' }}>Theo phần trăm (%)</option>
                        <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>Số tiền cố định (VNĐ)</option>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Giá trị giảm <span class="text-danger">*</span></label>
                    <input type="number" name="discount_value" value="{{ old('discount_value', 10) }}" min="1" class="form-control" required>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Đơn hàng tối thiểu (VNĐ)</label>
                    <input type="number" name="min_order_amount" value="{{ old('min_order_amount', 0) }}" min="0" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Giảm tối đa (VNĐ)</label>
                    <input type="number" name="max_discount_amount" value="{{ old('max_discount_amount') }}" min="0" class="form-control" placeholder="Không giới hạn">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Giới hạn lượt sử dụng</label>
                    <input type="number" name="usage_limit" value="{{ old('usage_limit', 100) }}" min="1" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Ngày bắt đầu hiệu lực</label>
                    <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Ngày hết hạn</label>
                    <input type="date" name="end_date" value="{{ old('end_date', \Carbon\Carbon::now()->addMonths(6)->format('Y-m-d')) }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Trạng thái</label>
                    <select name="is_active" class="form-control">
                        <option value="1" selected>Đang hoạt động</option>
                        <option value="0">Tạm khóa</option>
                    </select>
                </div>
            </div>

            <div class="text-right">
                <a href="{{ route('admin.coupon') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Lưu Mã Giảm Giá</button>
            </div>
        </form>
    </div>
</div>
@endsection
