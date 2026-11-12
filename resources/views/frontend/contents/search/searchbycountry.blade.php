@extends('frontend.layouts.app')

@section('title', ($country->name ?? $country->country_name ?? 'Điểm đến') . ' — Khám phá Tỉnh/Thành phố & Khách sạn')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ asset('hotelier/img/carousel-1.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="text-white mb-3">{{ $country->name ?? $country->country_name ?? 'Điểm Đến Du Lịch' }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('search.index') }}">Tìm kiếm phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">{{ $country->name ?? $country->country_name ?? 'Quốc gia' }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<section class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4" data-reveal>
            <div>
                <h2 class="mb-1">Điểm Đến Nổi Bật Tại {{ $country->name ?? $country->country_name ?? 'Việt Nam' }}</h2>
                <p class="text-muted mb-0">Chọn tỉnh/thành phố để xem danh sách khách sạn và các hạng phòng đang còn trống.</p>
            </div>
            <a href="{{ route('search.index') }}" class="btn btn-primary py-2 px-4 mt-2 mt-md-0">
                Xem Tất Cả Phòng Trống
            </a>
        </div>

        <div class="row g-4">
            @forelse($provinces as $idx => $province)
                @php
                    $fallbackImgs = ['hotelier/img/room-1.jpg', 'hotelier/img/room-2.jpg', 'hotelier/img/room-3.jpg'];
                    $pImgRaw = $province->image ?? $province->province_image;
                    $pImg = !empty($pImgRaw) ? asset('images/' . $pImgRaw) : asset($fallbackImgs[$idx % 3]);
                    $pName = $province->name ?? $province->province_name;
                    $hotelCount = $province->hotels ? count($province->hotels) : 0;
                @endphp
                <div class="col-lg-4 col-md-6" data-reveal style="--delay: {{ ($idx % 3) * 80 }}ms">
                    <div class="room-item rounded overflow-hidden h-100 d-flex flex-column justify-content-between bg-white">
                        <div class="position-relative" style="height: 230px; overflow: hidden;">
                            <a href="{{ route('search.province', $province->id) }}">
                                <img src="{{ $pImg }}" onerror="this.onerror=null;this.src='{{ asset('hotelier/img/room-1.jpg') }}';" alt="{{ $pName }}" class="w-100 h-100" style="object-fit: cover;">
                            </a>
                            <span class="room-badge-price">{{ $pName }}</span>
                            <span class="room-badge-avail badge-avail-ok tabular-nums">{{ $hotelCount }} khách sạn</span>
                        </div>
                        <div class="p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="h5 mb-1">
                                    <a href="{{ route('search.province', $province->id) }}" class="text-dark">{{ $pName }}</a>
                                </h3>
                                <span class="text-muted small tabular-nums">{{ $hotelCount }} cơ sở lưu trú đang hoạt động</span>
                            </div>
                            <a href="{{ route('search.province', $province->id) }}" class="btn btn-sm btn-primary py-2 px-3">
                                Khám Phá
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="bg-white rounded p-5 text-center">
                        <h3 class="h5 mb-2">Chưa có tỉnh/thành phố nào thuộc quốc gia này</h3>
                        <p class="text-muted mb-3">Vui lòng khám phá danh sách phòng trống trên toàn hệ thống.</p>
                        <a href="{{ route('search.index') }}" class="btn btn-primary py-2 px-4">Xem Tất Cả Phòng Trống</a>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $provinces->links() }}
        </div>
    </div>
</section>
@endsection
