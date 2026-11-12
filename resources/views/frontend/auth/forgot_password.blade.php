@extends('frontend.layouts.app')

@section('title', 'Đặt lại mật khẩu mới - Hotelier')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-4 p-0" style="background-image: url({{ asset('hotelier/img/carousel-1.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-4">
            <h1 class="text-white mb-3">Đặt Lại Mật Khẩu Mới</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('user.login') }}">Đăng nhập</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Thiết lập mật khẩu mới</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5" data-reveal>
                <div class="bg-white rounded overflow-hidden">
                    <div class="p-4 text-center bg-dark text-white">
                        <h2 class="h5 mb-1 text-white">Thiết Lập Mật Khẩu Mới</h2>
                        <p class="text-white-50 small mb-0">Vui lòng nhập mật khẩu mới tối thiểu 8 ký tự</p>
                    </div>
                    <div class="p-4 bg-white">
                        <form action="{{ route('user.set_password', $token) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email xác thực <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="khachhang@gmail.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="resetPassInput">Mật khẩu mới (tối thiểu 8 ký tự) <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="resetPassInput" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="resetPassConfirmInput">Nhập lại mật khẩu mới <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" id="resetPassConfirmInput" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3">
                                Cập Nhật Mật Khẩu
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
