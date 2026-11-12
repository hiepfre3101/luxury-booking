@extends('admin.layouts.admin')
@section('title', 'Đặt Lại Mật Khẩu Quản Trị')
@section('content')
<div class="row justify-content-center">
    <div class="col-xl-6 col-lg-8 col-md-9">
        <div class="card o-hidden border-0 my-5">
            <div class="card-body p-5">
                <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4 font-weight-bold">Đặt Lại Mật Khẩu Mới</h1>
                </div>
                @if(isset($message))
                    <div class="alert alert-warning small">{{ $message }}</div>
                @endif
                <form class="user" action="{{ route('admin.forgot_password.update', $token) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <input type="password" name="password" class="form-control form-control-user" placeholder="Mật khẩu mới (tối thiểu 8 ký tự)" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password_confirm" class="form-control form-control-user" placeholder="Xác nhận mật khẩu mới" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-user btn-block font-weight-bold">
                        Cập Nhật Mật Khẩu
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
