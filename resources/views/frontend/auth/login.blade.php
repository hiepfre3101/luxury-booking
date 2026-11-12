@extends('frontend.layouts.app')

@section('title', 'Đăng nhập tài khoản khách hàng - Hotelier')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-4 p-0" style="background-image: url({{ asset('hotelier/img/carousel-1.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-4">
            <h1 class="text-white mb-3">Đăng Nhập Tài Khoản</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Đăng nhập khách hàng</li>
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
                        <h2 class="h5 mb-1 text-white">Đăng Nhập Khách Hàng</h2>
                        <p class="text-white mb-0">Truy cập lịch sử đặt phòng &amp; ưu đãi thành viên</p>
                    </div>
                    <div class="p-4 bg-white">
                        <form action="{{ route('user.login.submit') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="loginEmailInput">Địa chỉ Email</label>
                                <input type="email" name="email" id="loginEmailInput" class="form-control" value="{{ old('email') }}" placeholder="Nhập email của bạn..." required autofocus>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold mb-0" for="loginPassInput">Mật khẩu</label>
                                    <button type="button" class="btn btn-sm btn-light py-0 px-2 small" onclick="var p=document.getElementById('loginPassInput'); p.type=(p.type==='password'?'text':'password'); this.textContent=(p.type==='password'?'Hiện mật khẩu':'Ẩn mật khẩu');">Hiện mật khẩu</button>
                                </div>
                                <input type="password" name="password" id="loginPassInput" class="form-control" placeholder="Nhập mật khẩu..." required>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberGuest" name="remember">
                                    <label class="form-check-label" for="rememberGuest">Ghi nhớ đăng nhập</label>
                                </div>
                                <a href="{{ route('user.forgot') }}" class="text-primary fw-bold">Quên mật khẩu?</a>
                            </div>

                            {{-- Chọn nhanh tài khoản Demo phục vụ chấm khóa luận --}}
                            <div class="p-3 mb-3 rounded small" style="background-color: var(--light);">
                                <span class="text-muted d-block mb-2"><i class="fa fa-bolt text-primary me-1"></i>Chọn nhanh tài khoản Khách hàng Demo (Mật khẩu: <code class="tabular-nums">12345678</code>):</span>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-sm bg-white text-dark py-1 px-2"
                                            onclick="document.getElementById('loginEmailInput').value='khachhang@gmail.com'; document.getElementById('loginPassInput').value='12345678';">
                                        <i class="fa fa-user-check text-primary me-1"></i>Phạm Hoàng Hiệp (khachhang@gmail.com)
                                    </button>
                                    <button type="button" class="btn btn-sm bg-white text-dark py-1 px-2"
                                            onclick="document.getElementById('loginEmailInput').value='thuthuy@gmail.com'; document.getElementById('loginPassInput').value='12345678';">
                                        <i class="fa fa-user text-primary me-1"></i>Nguyễn Thu Thủy (thuthuy@gmail.com)
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3">
                                Đăng Nhập Ngay
                            </button>
                        </form>

                        <div class="text-center mt-4 p-3 rounded" style="background-color: var(--light);">
                            <span class="d-block mb-2">Chưa có tài khoản? <a href="{{ route('user.register') }}" class="fw-bold text-primary">Đăng ký tài khoản mới</a></span>
                            <span class="small text-muted d-block">Đặt phòng không cần tài khoản? <a href="{{ route('booking.lookup') }}" class="fw-bold text-dark">Tra cứu mã đơn vãng lai &rarr;</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
