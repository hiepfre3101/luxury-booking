@extends('frontend.layouts.app')

@section('title', 'Quên mật khẩu - Khôi phục tài khoản khách hàng - Hotelier')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-4 p-0" style="background-image: url({{ asset('hotelier/img/carousel-1.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-4">
            <h1 class="text-white mb-3">Khôi Phục Mật Khẩu</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('user.login') }}">Đăng nhập</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Quên mật khẩu</li>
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
                        <h2 class="h5 mb-1 text-white">Yêu Cầu Đặt Lại Mật Khẩu</h2>
                        <p class="text-white-50 small mb-0">Nhập địa chỉ Email đã đăng ký để nhận liên kết khôi phục</p>
                    </div>
                    <div class="p-4 bg-white">
                        <form action="{{ route('user.send.mail') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="forgotEmailInput">Địa chỉ Email tài khoản <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="forgotEmailInput" class="form-control" value="{{ old('email') }}" placeholder="khachhang@gmail.com" required autofocus>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3">
                                <i class="fa fa-paper-plane me-2"></i>Gửi Liên Kết Đặt Lại Mật Khẩu
                            </button>
                        </form>
                        <div class="text-center mt-4 p-3 rounded" style="background-color: var(--light);">
                            <a href="{{ route('user.login') }}" class="fw-bold text-dark"><i class="fa fa-arrow-left text-primary me-1"></i>Quay lại trang đăng nhập</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
