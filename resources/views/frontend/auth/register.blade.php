@extends('frontend.layouts.app')

@section('title', 'Đăng ký tài khoản khách hàng - Hotelier')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-4 p-0" style="background-image: url({{ asset('hotelier/img/carousel-2.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-4">
            <h1 class="text-white mb-3">Đăng Ký Thành Viên</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Tạo tài khoản khách hàng</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6" data-reveal>
                <div class="bg-white rounded overflow-hidden">
                    <div class="p-4 text-center bg-dark text-white">
                        <h2 class="h5 mb-1 text-white">Đăng Ký Tài Khoản Khách Hàng</h2>
                        <p class="text-white mb-0">Tạo tài khoản để quản lý đặt phòng &amp; nhận mã giảm giá</p>
                    </div>
                    <div class="p-4 bg-white">
                        <form action="{{ route('user.register.submit') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nguyễn Văn A" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold">Địa chỉ Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="khachhang@gmail.com" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold">Số điện thoại</label>
                                    <input type="text" name="phone_number" class="form-control tabular-nums" value="{{ old('phone_number') }}" placeholder="0987654321">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Địa chỉ liên hệ</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Hà Nội, Việt Nam">
                            </div>

                            <div class="row g-3 mb-2">
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold" for="regPassInput">Mật khẩu (tối thiểu 8 ký tự) <span class="text-danger">*</span></label>
                                    <input type="password" name="password" id="regPassInput" class="form-control" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold" for="regPassConfirmInput">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation" id="regPassConfirmInput" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="progress mb-1" style="height: 6px; background-color: #E2E8F0;">
                                    <div id="regPassStrengthBar" class="progress-bar bg-primary" role="progressbar" style="width: 0%;"></div>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span id="regPassStrengthText" class="text-muted">Nhập ít nhất 8 ký tự để bảo mật tài khoản</span>
                                    <span id="regPassMatchText" class="fw-bold"></span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3 mt-2">
                                Hoàn Tất Đăng Ký
                            </button>
                        </form>

                        <div class="text-center mt-4 p-3 rounded" style="background-color: var(--light);">
                            <span>Đã có tài khoản? <a href="{{ route('user.login') }}" class="fw-bold text-primary">Đăng nhập tại đây</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')
<script>
    (function () {
        var passEl = document.getElementById('regPassInput');
        var confirmEl = document.getElementById('regPassConfirmInput');
        var barEl = document.getElementById('regPassStrengthBar');
        var textEl = document.getElementById('regPassStrengthText');
        var matchEl = document.getElementById('regPassMatchText');

        function checkStrengthAndMatch() {
            var val = passEl ? passEl.value : '';
            var score = 0;
            if (val.length >= 8) score += 40;
            if (/[A-Z]/.test(val) || /[0-9]/.test(val)) score += 30;
            if (/[^A-Za-z0-9]/.test(val) || val.length >= 10) score += 30;

            if (barEl) barEl.style.width = score + '%';
            if (textEl) {
                if (!val) textEl.textContent = 'Nhập ít nhất 8 ký tự để bảo mật tài khoản';
                else if (val.length < 8) textEl.textContent = 'Độ mạnh: Còn thiếu ' + (8 - val.length) + ' ký tự';
                else if (score < 70) textEl.textContent = 'Độ mạnh: Khá tốt';
                else textEl.textContent = 'Độ mạnh: Rất an toàn';
            }

            if (matchEl && confirmEl) {
                if (!confirmEl.value) {
                    matchEl.textContent = '';
                } else if (confirmEl.value === val) {
                    matchEl.className = 'fw-bold text-success';
                    matchEl.innerHTML = '<i class="fa fa-check-circle me-1"></i>Mật khẩu khớp';
                } else {
                    matchEl.className = 'fw-bold text-danger';
                    matchEl.innerHTML = '<i class="fa fa-times-circle me-1"></i>Chưa khớp';
                }
            }
        }

        if (passEl) passEl.addEventListener('input', checkStrengthAndMatch);
        if (confirmEl) confirmEl.addEventListener('input', checkStrengthAndMatch);
    })();
</script>
@endsection
