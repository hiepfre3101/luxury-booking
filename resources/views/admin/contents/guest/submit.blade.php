@extends('admin.layouts.dashboard')
@section('title', 'Thêm Khách Hàng Mới')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Thêm Tài Khoản Khách Hàng Mới</h1>
    <a href="{{ route('admin.guest') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thông Tin Tài Khoản Khách Hàng</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.guest.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Tên đăng nhập <span class="text-danger">*</span></label>
                    <input type="text" name="user_name" value="{{ old('user_name') }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Họ và tên đầy đủ</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control">
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Địa chỉ Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số điện thoại</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Mật khẩu <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Trạng thái tài khoản</label>
                    <select name="is_active" class="form-control">
                        <option value="1" selected>Hoạt động</option>
                        <option value="0">Tạm khóa</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Địa chỉ liên hệ</label>
                <input type="text" name="address" value="{{ old('address') }}" class="form-control">
            </div>

            <div class="text-right">
                <a href="{{ route('admin.guest') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Lưu Khách Hàng</button>
            </div>
        </form>
    </div>
</div>
@endsection
