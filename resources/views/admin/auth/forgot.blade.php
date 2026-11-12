@extends('admin.layouts.admin')
@section('title', 'Quên Mật Khẩu Quản Trị - Luxury Booking Admin')
@section('content')
<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 my-5">
            <div class="card-body p-0">
                <div class="row">
                    <div class="col-lg-6 d-none d-lg-block" style="background: url('{{ asset('hotelier/img/room-1.jpg') }}') center center / cover no-repeat;"></div>
                    <div class="col-lg-6">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-2 font-weight-bold">Quên Mật Khẩu?</h1>
                                <p class="mb-4 small text-muted">Nhập địa chỉ email quản trị viên của bạn, hệ thống sẽ gửi liên kết đặt lại mật khẩu.</p>
                            </div>
                            @if(session('message'))
                                <div class="alert alert-success small">{{ session('message') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger small">{{ session('error') }}</div>
                            @endif
                            <form class="user" action="{{ route('admin.forgot_password.sendEmail') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-user" placeholder="Nhập địa chỉ Email..." required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block font-weight-bold">
                                    Gửi Liên Kết Đặt Lại Mật Khẩu
                                </button>
                            </form>
                            <div class="text-center mt-4 pt-2">
                                <a class="small" href="{{ route('admin.auth.login') }}">Quay lại trang Đăng nhập</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
