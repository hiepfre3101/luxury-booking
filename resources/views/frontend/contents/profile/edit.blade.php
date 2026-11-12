@extends('frontend.layouts.app')

@section('title', 'Cập nhật hồ sơ cá nhân - Hotelier')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-4 p-0" style="background-image: url({{ asset('hotelier/img/carousel-2.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-4">
            <h1 class="text-white mb-3">Cập Nhật Hồ Sơ</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('user', $guest->id) }}">Hồ sơ</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Chỉnh sửa thông tin</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7" data-reveal>
                <div class="bg-white rounded overflow-hidden">
                    <div class="p-4 bg-dark text-white">
                        <h2 class="h5 mb-0 text-white">Cập Nhật Hồ Sơ Cá Nhân</h2>
                    </div>
                    <div class="p-4 bg-white">
                        <form action="{{ route('user.update', $guest->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3 d-flex align-items-center gap-3 p-3 rounded" style="background-color: var(--light);">
                                @php
                                    $avatarSrc = !empty($guest->image) ? asset('uploads/' . $guest->image) : asset('hotelier/img/testimonial-1.jpg');
                                @endphp
                                <img id="profileAvatarPreview" src="{{ $avatarSrc }}" onerror="this.src='{{ asset('hotelier/img/testimonial-1.jpg') }}'" alt="{{ $guest->name }}" class="rounded-circle" style="width: 68px; height: 68px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <label class="form-label fw-bold mb-1" for="profileImageInput">Ảnh đại diện tài khoản</label>
                                    <input type="file" name="image" id="profileImageInput" accept="image/*" class="form-control form-control-sm"
                                           onchange="if(this.files && this.files[0]) document.getElementById('profileAvatarPreview').src = window.URL.createObjectURL(this.files[0]);">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $guest->name) }}" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Địa chỉ Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $guest->email) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                                    <input type="text" name="phone_number" class="form-control tabular-nums" value="{{ old('phone_number', $guest->phone_number) }}" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Năm sinh</label>
                                    <input type="number" name="birth_year" class="form-control tabular-nums" value="{{ old('birth_year', $guest->birth_year ?? 1998) }}">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Quốc gia</label>
                                    <select name="country" class="form-select">
                                        @if(isset($countries))
                                            @foreach($countries as $ct)
                                                <option value="{{ $ct->id }}" {{ $guest->country_id == $ct->id ? 'selected' : '' }}>{{ $ct->name }}</option>
                                            @endforeach
                                        @else
                                            <option value="1">Việt Nam</option>
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Địa chỉ liên hệ <span class="text-danger">*</span></label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', $guest->address) }}" required>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('user', $guest->id) }}" class="btn btn-dark px-4">
                                    Quay lại
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    Lưu thay đổi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
