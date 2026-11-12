@extends('frontend.layouts.app')

@section('title', 'Đổi mật khẩu tài khoản - Hotelier')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-4 p-0" style="background-image: url({{ asset('hotelier/img/carousel-1.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-4">
            <h1 class="text-white mb-3">Đổi Mật Khẩu</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Bảo mật tài khoản</li>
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
                        <h2 class="h5 mb-0 text-white">Đổi Mật Khẩu Cá Nhân</h2>
                    </div>
                    <div class="p-4 bg-white">
                        <form action="{{ route('user.update.password') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label fw-bold">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="cpNewPass">Mật khẩu mới (tối thiểu 8 ký tự) <span class="text-danger">*</span></label>
                                <input type="password" name="new_password" id="cpNewPass" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-bold" for="cpConfirmPass">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                                <input type="password" name="new_confirm_password" id="cpConfirmPass" class="form-control" required>
                            </div>
                            <div class="mb-3 small d-flex justify-content-between">
                                <span id="cpHintText" class="text-muted">Tối thiểu 8 ký tự</span>
                                <span id="cpMatchText" class="fw-bold"></span>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3 mt-2">
                                Lưu Mật Khẩu Mới
                            </button>
                        </form>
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
        var np = document.getElementById('cpNewPass');
        var cp = document.getElementById('cpConfirmPass');
        var matchEl = document.getElementById('cpMatchText');
        function checkMatch() {
            if (!cp || !cp.value) { if (matchEl) matchEl.textContent = ''; return; }
            if (np && np.value === cp.value) {
                matchEl.className = 'fw-bold text-success';
                matchEl.innerHTML = '<i class="fa fa-check-circle me-1"></i>Mật khẩu xác nhận khớp';
            } else {
                matchEl.className = 'fw-bold text-danger';
                matchEl.innerHTML = '<i class="fa fa-times-circle me-1"></i>Chưa khớp';
            }
        }
        if (np) np.addEventListener('input', checkMatch);
        if (cp) cp.addEventListener('input', checkMatch);
    })();
</script>
@endsection
