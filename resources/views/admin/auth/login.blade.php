@extends('admin.layouts.admin')
@section('title', 'Đăng Nhập Quản Trị - Luxury Booking Admin')
@section('content')
<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 my-5">
            <div class="card-body p-0">
                <div class="row">
                    <div class="col-lg-6 d-none d-lg-block" style="background: url('{{ asset('hotelier/img/carousel-1.jpg') }}') center center / cover no-repeat;"></div>
                    <div class="col-lg-6">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-2 font-weight-bold">HỆ THỐNG QUẢN TRỊ KHÁCH SẠN</h1>
                                <p class="text-muted small mb-4">Đăng nhập bằng tài khoản Quản trị viên</p>
                            </div>

                            @if(session('error'))
                                <div class="alert alert-danger small">{{ session('error') }}</div>
                            @endif
                            @if(session('message'))
                                <div class="alert alert-info small">{{ session('message') }}</div>
                            @endif
                            @if($errors->any())
                                <div class="alert alert-danger small">
                                    <ul class="mb-0 pl-3">
                                        @foreach($errors->all() as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form class="user" action="{{ route('admin.auth.loginAdmin') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <input type="email" name="email" value="{{ old('email', 'admin@gmail.com') }}" class="form-control form-control-user" id="inputEmail" placeholder="Nhập địa chỉ Email quản trị..." required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" value="12345678" class="form-control form-control-user" id="inputPassword" placeholder="Nhập mật khẩu..." required>
                                </div>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox small">
                                        <input type="checkbox" name="remember" class="custom-control-input" id="customCheck" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="customCheck">Ghi nhớ đăng nhập</label>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block font-weight-bold">
                                    <i class="fas fa-sign-in-alt mr-1"></i> Đăng Nhập Hệ Thống
                                </button>
                            </form>
                            <div class="text-center mt-4 pt-2">
                                <a class="small" href="{{ route('admin.forgot_password.getEmail') }}">Quên mật khẩu?</a>
                            </div>
                            <div class="text-center mt-1">
                                <a class="small text-secondary" href="{{ route('home') }}"><i class="fas fa-arrow-left mr-1"></i>Quay về Danh Sách Phòng Khách Hàng</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
