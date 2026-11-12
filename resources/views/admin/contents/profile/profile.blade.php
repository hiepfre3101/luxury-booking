@extends('admin.layouts.dashboard')
@section('title', 'Hồ Sơ Quản Trị Viên')
@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Hồ Sơ Cá Nhân Quản Trị Viên</h1>
    <a href="{{ route('admin.change_password') }}" class="btn btn-sm btn-warning ">
        <i class="fas fa-key fa-sm mr-1"></i> Đổi Mật Khẩu
    </a>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body text-center py-4">
                <img class="img-profile rounded-circle mb-3" src="{{ asset('sb-admin-2/img/undraw_profile.svg') }}" style="width: 110px; height: 110px;">
                <h5 class="font-weight-bold text-gray-800 mb-1">{{ $admin->display_name }}</h5>
                <p class="text-muted small mb-2">{{ $admin->email }}</p>
                <span class="badge badge-primary px-3 py-1">{{ $admin->role_label ?? strtoupper($admin->role ?: 'ADMIN') }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Cập Nhật Thông Tin Quản Trị Viên</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.profile.update') }}" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Tên đăng nhập <span class="text-danger">*</span></label>
                            <input type="text" name="user_name" value="{{ old('user_name', $admin->user_name ?: ($admin->name ?: 'admin')) }}" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Họ và tên đầy đủ</label>
                            <input type="text" name="full_name" value="{{ old('full_name', $admin->full_name ?: $admin->display_name) }}" class="form-control">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Địa chỉ Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $admin->email) }}" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Địa chỉ liên hệ</label>
                        <input type="text" name="address" value="{{ old('address', $admin->address) }}" class="form-control">
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Cập Nhật Hồ Sơ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
