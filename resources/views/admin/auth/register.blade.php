@extends('admin.layouts.admin')
@section('title', 'Đăng Ký Quản Trị Viên - Luxury Booking Admin')
@section('content')
<div class="card o-hidden border-0 my-5">
    <div class="card-body p-0">
        <div class="row">
            <div class="col-lg-5 d-none d-lg-block" style="background: url('{{ asset('hotelier/img/carousel-2.jpg') }}') center center / cover no-repeat;"></div>
            <div class="col-lg-7">
                <div class="p-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4 font-weight-bold">Tạo Tài Khoản Quản Trị Viên</h1>
                    </div>
                    @if($errors->any())
                        <div class="alert alert-danger small">
                            <ul class="mb-0 pl-3">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form class="user" action="{{ route('admin.register.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <input type="text" name="user_name" value="{{ old('user_name') }}" class="form-control form-control-user" placeholder="Tên đăng nhập / Họ và tên" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-user" placeholder="Địa chỉ Email" required>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <input type="password" name="password" class="form-control form-control-user" placeholder="Mật khẩu (tối thiểu 8 ký tự)" required>
                            </div>
                            <div class="col-sm-6">
                                <input type="password" name="password_confirm" class="form-control form-control-user" placeholder="Nhập lại mật khẩu" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-user btn-block font-weight-bold">
                            Đăng Ký Tài Khoản
                        </button>
                    </form>
                    <div class="text-center mt-4 pt-2">
                        <a class="small" href="{{ route('admin.auth.login') }}">Đã có tài khoản? Đăng nhập ngay!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
