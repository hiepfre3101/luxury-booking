@extends('admin.layouts.dashboard')
@section('title', 'Chỉnh Sửa Quản Trị Viên')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Chỉnh Sửa Quản Trị Viên: {{ $staff->user_name }}</h1>
    <a href="{{ route('admin.staff') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Cập Nhật Thông Tin Quản Trị Viên</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Tên đăng nhập <span class="text-danger">*</span></label>
                    <input type="text" name="user_name" value="{{ old('user_name', $staff->user_name) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Họ và tên đầy đủ</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $staff->full_name) }}" class="form-control">
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Địa chỉ Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $staff->email) }}" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Số điện thoại</label>
                    <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Vai trò / Phân quyền</label>
                    <select name="role" class="form-control">
                        @foreach(\App\Models\Admin\AdminModel::ROLES as $rKey => $rLabel)
                            <option value="{{ $rKey }}" {{ old('role', $staff->role) === $rKey ? 'selected' : '' }}>{{ $rLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Đổi mật khẩu (Tùy chọn)</label>
                    <input type="password" name="password" class="form-control" placeholder="Để trống nếu giữ nguyên">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Trạng thái</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ $staff->is_active ? 'selected' : '' }}>Hoạt động</option>
                        <option value="0" {{ !$staff->is_active ? 'selected' : '' }}>Khóa</option>
                    </select>
                </div>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.staff') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Cập Nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection
