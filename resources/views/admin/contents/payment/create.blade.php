@extends('admin.layouts.dashboard')
@section('title', 'Thêm Phương Thức Thanh Toán')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Thêm Phương Thức Thanh Toán Mới</h1>
    <a href="{{ route('admin.payment') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thông Tin Phương Thức Thanh Toán</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.payment.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label class="font-weight-bold">Tên phương thức <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="VD: Thanh toán tại quầy khi nhận phòng, VNPay Sandbox..." required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Mã định danh (Code)</label>
                    <input type="text" name="code" value="{{ old('code', 'cash') }}" class="form-control" placeholder="cash, vnpay, bank_transfer">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Trạng thái</label>
                    <select name="is_active" class="form-control">
                        <option value="1" selected>Đang hoạt động</option>
                        <option value="0">Tạm khóa</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Mô tả hướng dẫn thanh toán</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.payment') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Lưu Phương Thức</button>
            </div>
        </form>
    </div>
</div>
@endsection
