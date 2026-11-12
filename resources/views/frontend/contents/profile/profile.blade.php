@extends('frontend.layouts.app')

@section('title', 'Hồ sơ cá nhân & Thông báo của tôi - Hotelier')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-4 p-0" style="background-image: url({{ asset('hotelier/img/carousel-2.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-4">
            <h1 class="text-white mb-3">Hồ Sơ Tài Khoản</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">{{ $guest->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            {{-- Thông tin cá nhân & Hạng thành viên (Trái - 5 cột) --}}
            <div class="col-lg-5" data-reveal>
                @php
                    $guestBookings = \App\Models\Frontend\BookingModel::where('guest_id', $guest->id)->get();
                    $validBookings = $guestBookings->whereIn('status', ['confirmed', 'checked_in', 'checked_out']);
                    $totalSpent = (float)$validBookings->sum('total_price');
                    $totalNights = (int)$validBookings->sum(function ($b) { return max(1, (int)$b->nights); });
                    if ($totalSpent >= 10000000) {
                        $tierName = 'Platinum VIP';
                        $nextTierLabel = 'Đã đạt hạng cao nhất (Ưu đãi 20% mọi kỳ nghỉ)';
                        $tierPct = 100;
                    } elseif ($totalSpent >= 5000000) {
                        $tierName = 'Gold VIP';
                        $nextTierLabel = 'Còn ' . number_format(10000000 - $totalSpent, 0, ',', '.') . 'đ để lên hạng Platinum VIP';
                        $tierPct = round(($totalSpent / 10000000) * 100);
                    } elseif ($totalSpent >= 2000000) {
                        $tierName = 'Silver Member';
                        $nextTierLabel = 'Còn ' . number_format(5000000 - $totalSpent, 0, ',', '.') . 'đ để lên hạng Gold VIP';
                        $tierPct = round(($totalSpent / 5000000) * 100);
                    } else {
                        $tierName = 'Member';
                        $nextTierLabel = 'Còn ' . number_format(max(0, 2000000 - $totalSpent), 0, ',', '.') . 'đ để lên hạng Silver Member';
                        $tierPct = round(($totalSpent / 2000000) * 100);
                    }
                @endphp
                <div class="bg-white rounded p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h5 mb-0">{{ $guest->name }}</h2>
                        <span class="badge bg-primary text-dark py-2 px-3"><i class="fa fa-crown me-1"></i>{{ $tierName }}</span>
                    </div>
                    <p class="text-muted mb-3">{{ $guest->email }}</p>

                    {{-- Thẻ Tích Lũy Hạng Thành Viên Thông Minh --}}
                    <div class="p-3 mb-3 rounded bg-dark text-white">
                        <div class="row text-center g-2 mb-2">
                            <div class="col-4">
                                <span class="d-block small text-white-50">Tổng đơn</span>
                                <strong class="h6 text-primary tabular-nums mb-0">{{ $guestBookings->count() }}</strong>
                            </div>
                            <div class="col-4">
                                <span class="d-block small text-white-50">Đêm lưu trú</span>
                                <strong class="h6 text-primary tabular-nums mb-0">{{ $totalNights }} đêm</strong>
                            </div>
                            <div class="col-4">
                                <span class="d-block small text-white-50">Tích lũy</span>
                                <strong class="h6 text-primary tabular-nums mb-0">{{ number_format($totalSpent, 0, ',', '.') }}đ</strong>
                            </div>
                        </div>
                        <div class="progress mb-1" style="height: 6px; background-color: #334155;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $tierPct }}%;"></div>
                        </div>
                        <small class="text-white-50 d-block tabular-nums">{{ $nextTierLabel }}</small>
                    </div>

                    <div class="p-3 mb-4 rounded" style="background-color: var(--light);">
                        <p class="mb-2"><strong>Số điện thoại:</strong> <span class="tabular-nums">{{ $guest->phone_number ?: 'Chưa cập nhật' }}</span></p>
                        <p class="mb-2"><strong>Địa chỉ:</strong> {{ $guest->address ?: 'Chưa cập nhật' }}</p>
                        <p class="mb-0"><strong>Quốc gia:</strong>
                            @if(isset($countries))
                                @foreach($countries as $ct)
                                    @if($ct->id == $guest->country_id) {{ $ct->name }} @endif
                                @endforeach
                            @else
                                Việt Nam
                            @endif
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('user.edit', $guest->id) }}" class="btn btn-primary">
                            Cập nhật hồ sơ
                        </a>
                        <a href="{{ route('user.change.password') }}" class="btn btn-dark">
                            Đổi mật khẩu
                        </a>
                        <a href="{{ route('user.booking', $guest->id) }}" class="btn btn-outline-primary">
                            Lịch sử đặt phòng
                        </a>
                    </div>
                </div>
            </div>

            {{-- Khu vực Thông báo tự động của Khách hàng (Phải - 7 cột) --}}
            <div class="col-lg-7" data-reveal style="--delay: 80ms">
                <div class="bg-white rounded p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                        <h2 class="h5 mb-0">Thông Báo Đặt Phòng &amp; Hệ Thống</h2>
                        @if(isset($notifications) && count($notifications) > 0)
                            <form action="{{ route('user.notifications.read', $guest->id) }}" method="POST" class="mb-0 mt-2 mt-sm-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                    Đánh dấu đã đọc tất cả
                                </button>
                            </form>
                        @endif
                    </div>

                    @if(isset($notifications) && count($notifications) > 0)
                        @foreach($notifications as $notif)
                            <div class="p-3 mb-3 rounded" style="background-color: var(--light);">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        @if(!$notif->is_read)
                                            <span class="badge bg-primary me-2 py-1 px-2">Mới</span>
                                        @endif
                                        <strong class="text-dark">{{ $notif->title }}</strong>
                                        <p class="mb-1 text-muted mt-1">{{ $notif->message }}</p>
                                        @if($notif->booking_id)
                                            <a href="{{ route('user.booking.detail', $notif->booking_id) }}" class="fw-bold text-primary">
                                                Xem chi tiết đơn đặt phòng &rarr;
                                            </a>
                                        @endif
                                    </div>
                                    <span class="text-muted text-nowrap ms-3 tabular-nums">
                                        {{ $notif->created_at ? date('d/m/Y H:i', strtotime($notif->created_at)) : '' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="p-4 text-center text-muted rounded" style="background-color: var(--light);">
                            <p class="mb-0">Hiện chưa có thông báo mới nào.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
