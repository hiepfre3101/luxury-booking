@extends('admin.layouts.dashboard')
@section('title', 'Đổi Mật Khẩu Quản Trị')
@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Đổi Mật Khẩu Quản Trị Viên</h1>
    <a href="{{ route('admin.profile') }}" class="btn btn-sm btn-secondary ">
        <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i> Quay lại Hồ sơ
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-key mr-1"></i> Cập Nhật Mật Khẩu Bảo Mật</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.change_password.update') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="font-weight-bold text-gray-700">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" class="form-control" placeholder="Nhập mật khẩu đang sử dụng" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-gray-700">Mật khẩu mới <span class="text-danger">*</span></label>
                        <input type="password" name="new_password" class="form-control" placeholder="Tối thiểu 8 ký tự" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-gray-700">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                        <input type="password" name="new_password_confirmation" class="form-control" placeholder="Nhập lại mật khẩu mới" required>
                    </div>
                    <div class="text-right mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Lưu Mật Khẩu Mới
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
