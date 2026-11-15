@extends('frontend.layouts.dashboard')

@section('title', 'Danh sách phòng — Hotelier Pacific Hệ Thống Đặt Phòng Khách Sạn Trực Tuyến')

@section('content')
<!-- Booking Start -->
<div class="container-fluid booking pb-5" id="booking-search">
    <div class="container" data-reveal>
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-3">
            <div>
                <h2 class="h4 mb-1">Tra Cứu Phòng Trống &amp; Ước Tính Chi Phí</h2>
                <p class="text-muted mb-0">Chọn điểm đến và ngày lưu trú để kiểm tra phòng trống và nhận báo giá tốt nhất.</p>
            </div>
            <span class="small text-muted tabular-nums">
                <i class="fa fa-shield-alt text-primary me-1"></i>Xác nhận tức thì · Đảm bảo giữ phòng · Hủy miễn phí trước 24h
            </span>
        </div>
        <div class="p-4 rounded" style="background-color: var(--surface);">
            <form action="{{ route('search.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-dark mb-1" for="homePlaceInput">Điểm đến / Khách sạn</label>
                        <input type="text" class="form-control" name="place" id="homePlaceInput" list="homePlaceSuggestions" autocomplete="off" placeholder="VD: Hạ Long, Đà Nẵng, Suite..." />
                        <datalist id="homePlaceSuggestions">
                            @if(isset($provinces))
                                @foreach($provinces as $prov)
                                    <option value="{{ $prov->name }}">Điểm đến: {{ $prov->name }}</option>
                                @endforeach
                            @endif
                            @if(isset($featuredHotels))
                                @foreach($featuredHotels as $ht)
                                    <option value="{{ $ht->name }}">Khách sạn: {{ $ht->name }}</option>
                                @endforeach
                            @endif
                            @if(isset($roomTypes))
                                @foreach($roomTypes as $rt)
                                    <option value="{{ $rt->name }}">Hạng phòng: {{ $rt->name }}</option>
                                @endforeach
                            @endif
                        </datalist>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <label class="form-label fw-bold text-dark mb-1" for="homeCheckin">Ngày nhận phòng</label>
                        <input type="date" class="form-control tabular-nums" name="checkin" id="homeCheckin" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" title="Ngày nhận phòng" />
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <label class="form-label fw-bold text-dark mb-1" for="homeCheckout">Ngày trả phòng</label>
                        <input type="date" class="form-control tabular-nums" name="checkout" id="homeCheckout" value="{{ date('Y-m-d', strtotime('+1 day')) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" title="Ngày trả phòng" />
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="form-label fw-bold text-dark mb-1" for="homeRoomType">Hạng phòng</label>
                        <select class="form-select" name="room_type_id" id="homeRoomType">
                            <option value="" data-rate="1200000" selected>Tất cả hạng phòng</option>
                            @if(isset($roomTypes))
                                @foreach($roomTypes as $rt)
                                    <option value="{{ $rt->id }}" data-rate="{{ $rt->base_price ?? 1500000 }}">{{ $rt->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-lg-1 col-md-2 col-6">
                        <label class="form-label fw-bold text-dark mb-1 text-nowrap" for="homeAdultNumber">Người lớn</label>
                        <input type="number" class="form-control tabular-nums" name="adult_number" id="homeAdultNumber" value="2" min="1" max="20" step="1" required title="Số người lớn" />
                    </div>
                    <div class="col-lg-1 col-md-2 col-6">
                        <label class="form-label fw-bold text-dark mb-1 text-nowrap" for="homeChildrenNumber">Trẻ em</label>
                        <input type="number" class="form-control tabular-nums" name="children_number" id="homeChildrenNumber" value="0" min="0" max="10" step="1" title="Số trẻ em" />
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <button type="submit" class="btn btn-primary w-100" style="min-height: 46px;">
                            <i class="fa fa-search me-1"></i>Tìm Phòng
                        </button>
                    </div>
                </div>
            </form>

            {{-- Taste-Skill One Live Thing: Interactive Stay & Coupon Cost Estimator --}}
            <div class="live-estimate-strip">
                <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                    <span class="live-estimate-pill">
                        <i class="fa fa-moon text-primary me-2"></i>Kỳ nghỉ: <strong id="liveNightsText" class="ms-1 tabular-nums">1 đêm</strong>
                    </span>
                    <span class="live-estimate-pill">
                        <i class="fa fa-calculator text-primary me-2"></i>Ước tính từ: <strong id="liveEstimateTotal" class="ms-1 text-primary tabular-nums">1.080.000 VNĐ</strong>
                        <span id="liveBestCouponHint" class="text-muted ms-1">(đã trừ 10% mã <strong>WELCOME10</strong>)</span>
                    </span>
                </div>
                <a href="#coupons-section" class="small fw-bold text-dark">
                    Xem bảng mã đặc quyền <i class="fa fa-arrow-right text-primary ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Booking End -->

<!-- About Start (Editorial Specification Ledger — zero centered icon boxes) -->
<div class="container-fluid py-5" id="about-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <h2 class="mb-3">Hệ Thống Khách Sạn Hotelier</h2>
                <p class="mb-4" style="max-width: 56ch;">
                    Hệ thống đặt phòng khách sạn &amp; khu nghỉ dưỡng trực tuyến tại 6 điểm đến du lịch hàng đầu Việt Nam. Cập nhật tình trạng phòng trống theo thời gian thực, xác nhận giữ phòng tức thì và tự động áp dụng mã ưu đãi tốt nhất cho kỳ nghỉ của bạn.
                </p>
                <ul class="row g-3 list-unstyled pb-4 mb-0">
                    <li class="col-4">
                        <div class="p-3 rounded h-100" style="background-color: var(--surface);">
                            <div class="h2 mb-1 fw-bold text-dark tabular-nums" data-toggle="counter-up">{{ $stats['total_rooms'] ?? 18 }}</div>
                            <div class="small text-muted">Hạng phòng &amp; Suite</div>
                        </div>
                    </li>
                    <li class="col-4">
                        <div class="p-3 rounded h-100" style="background-color: var(--surface);">
                            <div class="h2 mb-1 fw-bold text-dark tabular-nums" data-toggle="counter-up">{{ $stats['total_hotels'] ?? 6 }}</div>
                            <div class="small text-muted">Điểm đến toàn quốc</div>
                        </div>
                    </li>
                    <li class="col-4">
                        <div class="p-3 rounded h-100" style="background-color: var(--surface);">
                            <div class="h2 mb-1 fw-bold text-dark tabular-nums" data-toggle="counter-up">{{ $stats['happy_guests'] ?? 1250 }}</div>
                            <div class="small text-muted">Lượt lưu trú xác thực</div>
                        </div>
                    </li>
                </ul>
                <a class="btn btn-primary py-3 px-5" href="{{ route('search.index') }}">Khám Phá Hạng Phòng</a>
            </div>
            <div class="col-lg-6" data-reveal style="--delay: 100ms;">
                <div class="row g-3">
                    <div class="col-7">
                        <img class="img-fluid rounded w-100" src="{{ asset('hotelier/img/about-1.jpg') }}" style="height: 320px; object-fit: cover;" alt="Khu nghỉ dưỡng ven biển Hotelier">
                    </div>
                    <div class="col-5 d-flex flex-column justify-content-between gap-3">
                        <img class="img-fluid rounded w-100" src="{{ asset('hotelier/img/about-2.jpg') }}" style="height: 152px; object-fit: cover;" alt="Hồ bơi vô cực Hotelier">
                        <img class="img-fluid rounded w-100" src="{{ asset('hotelier/img/about-4.jpg') }}" style="height: 152px; object-fit: cover;" alt="Khuôn viên nhiệt đới Hotelier">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Recently Viewed Rooms Start (Dynamic via localStorage) -->
<div class="container-fluid py-4 d-none" id="homeRecentlyViewedSection">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="h5 mb-0"><i class="fa fa-history text-primary me-2"></i>Phòng Bạn Vừa Xem Gần Đây</h3>
                <small class="text-muted">Tiếp tục xem hoặc đặt nhanh các phòng bạn đã quan tâm</small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.clearRecentlyViewedRooms && window.clearRecentlyViewedRooms();">
                <i class="fa fa-trash-alt me-1"></i>Xóa lịch sử xem
            </button>
        </div>
        <div class="row g-3" id="homeRecentlyViewedGrid"></div>
    </div>
</div>
<!-- Recently Viewed Rooms End -->

<!-- Room Start -->
<div class="container-fluid py-5" id="featured-rooms" style="background-color: var(--light);">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-5" data-reveal>
            <div>
                <h2 class="mb-2">Hạng Phòng Nổi Bật</h2>
                <p class="text-muted mb-0">Số lượng phòng trống thực tế hôm nay ({{ date('d/m/Y') }} – {{ date('d/m/Y', strtotime('+1 day')) }}) được cập nhật trực tiếp.</p>
            </div>
            <a href="{{ route('search.index') }}" class="btn btn-dark py-2 px-4 mt-3 mt-md-0">Xem Tất Cả Phòng</a>
        </div>
        <div class="row g-4">
            @if(isset($featuredRooms) && count($featuredRooms) > 0)
                @foreach($featuredRooms as $idx => $room)
                    @php
                        $fallbackRoomImgs = ['hotelier/img/room-1.jpg', 'hotelier/img/room-2.jpg', 'hotelier/img/room-3.jpg'];
                        $roomImg = !empty($room->image) ? asset('images/' . $room->image) : asset($fallbackRoomImgs[$idx % 3]);
                        $availQty = isset($room->available_quantity) ? (int)$room->available_quantity : (int)$room->quantity;
                        $isAvailable = $availQty > 0 && ($room->availability_status ?? 'available') === 'available';
                    @endphp
                    <div class="col-lg-4 col-md-6" data-reveal style="--delay: {{ ($idx % 3) * 80 }}ms;">
                        <div class="room-item rounded overflow-hidden h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="position-relative" style="height: 250px; overflow: hidden;">
                                    <a href="{{ route('room.detail', $room->id) }}" class="js-room-context-link" data-base-href="{{ route('room.detail', $room->id) }}">
                                        <img class="img-fluid w-100 h-100" src="{{ $roomImg }}" alt="{{ $room->name }}" style="object-fit: cover;">
                                    </a>
                                    <span class="room-badge-price tabular-nums">
                                        @if(($room->discount_percent ?? 0) > 0 && $room->price > $room->final_price)
                                            <span class="text-decoration-line-through me-1 opacity-75">{{ number_format($room->price, 0, ',', '.') }}đ</span>
                                        @endif
                                        {{ number_format($room->final_price ?? $room->price, 0, ',', '.') }}đ / Đêm
                                    </span>
                                    @if($isAvailable)
                                        <span class="room-badge-avail badge-avail-ok tabular-nums">
                                            Còn {{ $availQty }} phòng
                                        </span>
                                    @else
                                        <span class="room-badge-avail badge-avail-out">
                                            Tạm hết phòng
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4 pb-0">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                        <h4 class="h5 mb-0">
                                            <a href="{{ route('room.detail', $room->id) }}" class="text-dark js-room-context-link" data-base-href="{{ route('room.detail', $room->id) }}">{{ $room->name }}</a>
                                        </h4>
                                        @php
                                            $avgRating = $room->average_rating ?? 4.9;
                                            $revCount = $room->review_count_display ?? 0;
                                            $filledStars = (int)round($avgRating);
                                        @endphp
                                        <div class="ps-2 text-nowrap text-end">
                                            <div>
                                                @for($s = 1; $s <= 5; $s++)
                                                    <small class="fa fa-star {{ $s <= $filledStars ? 'text-primary' : 'text-muted' }}"></small>
                                                @endfor
                                            </div>
                                            <small class="text-muted tabular-nums">
                                                {{ number_format($avgRating, 1) }}/5{{ $revCount > 0 ? ' (' . $revCount . ' đánh giá)' : '' }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-3 mb-3">
                                        <small><i class="fa fa-bed text-primary me-2"></i>{{ optional($room->roomType)->name ?? 'Suite' }}</small>
                                        <small class="tabular-nums"><i class="fa fa-users text-primary me-2"></i>{{ ($room->number_people ?? 2) + ($room->max_children ?? 0) }} Khách</small>
                                        <small class="tabular-nums"><i class="fa fa-wifi text-primary me-2"></i>{{ $room->area ?? 32 }} m²</small>
                                    </div>
                                    <div class="text-body mb-2">
                                        <i class="fa fa-map-marker-alt text-primary me-2"></i>{{ optional($room->hotel)->name ?? 'Hotelier Resort' }}
                                        @if(optional(optional($room->hotel)->province)->name)
                                            — <strong>{{ $room->hotel->province->name }}</strong>
                                        @endif
                                    </div>
                                    @php
                                        $homeRoomFacs = ($room->facilities && count($room->facilities) > 0) ? $room->facilities : ($room->facility_objects ?? collect());
                                    @endphp
                                    @if($homeRoomFacs && count($homeRoomFacs) > 0)
                                        <div class="mb-3">
                                            @foreach($homeRoomFacs->take(3) as $fac)
                                                <span class="facility-pill">{{ $fac->name }}</span>
                                            @endforeach
                                            @if(count($homeRoomFacs) > 3)
                                                <span class="facility-pill tabular-nums">+{{ count($homeRoomFacs) - 3 }} tiện nghi</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="p-4 pt-2 d-flex flex-wrap justify-content-between gap-2">
                                <a class="btn btn-sm btn-primary rounded py-2 px-4 js-room-context-link" href="{{ route('room.detail', $room->id) }}" data-base-href="{{ route('room.detail', $room->id) }}">Xem Chi Tiết</a>
                                @if($isAvailable)
                                    <a class="btn btn-sm btn-dark rounded py-2 px-4 js-room-context-link" href="{{ route('room.booking', $room->id) }}" data-base-href="{{ route('room.booking', $room->id) }}">Đặt Ngay</a>
                                @else
                                    <button type="button" class="btn btn-sm btn-secondary rounded py-2 px-4" disabled>Hết Phòng</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
<!-- Room End -->

<!-- Architectural Feature Split Start -->
<div class="container-fluid py-5 bg-dark" data-reveal>
    <div class="container py-2">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="text-white mb-3">Khu Nghỉ Dưỡng Đẳng Cấp 5 Sao</h2>
                <p class="text-white mb-4" style="max-width: 54ch;">
                    Trải nghiệm không gian lưu trú sang trọng tại Hà Nội, Đà Nẵng, Nha Trang, Phú Quốc, Hạ Long và Đà Lạt. Đặt phòng trực tuyến chỉ trong 60 giây với xác nhận tức thì và cam kết giữ phòng an toàn.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('search.index') }}" class="btn btn-primary py-3 px-4">Xem Tất Cả Phòng</a>
                    <a href="#coupons-section" class="btn btn-light py-3 px-4">Nhận Mã Ưu Đãi</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('hotelier/img/video.jpg') }}" alt="Không gian nghỉ dưỡng hạng sang Hotelier" class="img-fluid rounded w-100" style="height: 360px; object-fit: cover;">
            </div>
        </div>
    </div>
</div>
<!-- Architectural Feature Split End -->

<!-- Destinations & Coupons Start -->
<div class="container-fluid py-5" id="coupons-section">
    <div class="container">
        <div class="mb-5" data-reveal>
            <h2 class="mb-2">Điểm Đến &amp; Mã Ưu Đãi</h2>
            <p class="text-muted mb-0">Chọn điểm đến du lịch hoặc sao chép mã đặc quyền để tự động áp dụng khi thanh toán.</p>
        </div>

        {{-- Điểm đến tỉnh thành --}}
        <div class="row g-4 mb-5">
            @foreach($provinces->take(6) as $pIdx => $province)
                @php
                    $provImg = !empty($province->image) ? asset('images/' . $province->image) : asset('hotelier/img/room-' . (($pIdx % 3) + 1) . '.jpg');
                @endphp
                <div class="col-lg-4 col-md-6" data-reveal style="--delay: {{ ($pIdx % 3) * 80 }}ms;">
                    <a href="{{ route('search.province', $province->id) }}" class="d-block position-relative rounded overflow-hidden">
                        <img src="{{ $provImg }}" alt="Điểm đến {{ $province->name }}" class="img-fluid w-100" style="height: 220px; object-fit: cover;">
                        <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-dark" style="background-color: rgba(15, 23, 43, 0.88) !important;">
                            <h4 class="h5 text-white mb-1">{{ $province->name }}</h4>
                            <span class="text-primary fw-bold">Xem khách sạn &amp; phòng trống <i class="fa fa-arrow-right ms-1"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Mã giảm giá trực tuyến (Printed Privilege Voucher Slips — no fake progress bars) --}}
        @if(isset($activeCoupons) && count($activeCoupons) > 0)
            <ul class="row g-4 list-unstyled mb-0">
                @foreach($activeCoupons as $cIdx => $coupon)
                    @php
                        $limit = (int)($coupon->usage_limit ?? 100);
                        $used = (int)($coupon->used_count ?? 0);
                        $remain = max(0, $limit - $used);
                    @endphp
                    <li class="col-lg-4 col-md-6" data-reveal style="--delay: {{ ($cIdx % 3) * 80 }}ms;">
                        <div class="p-4 rounded h-100 d-flex flex-column justify-content-between" style="background-color: var(--surface);">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge bg-primary py-2 px-3">{{ $coupon->code }}</span>
                                    <strong class="text-primary tabular-nums">
                                        @if($coupon->discount_type === 'percent')
                                            Giảm {{ number_format($coupon->discount_value, 0) }}%
                                        @else
                                            Giảm {{ number_format($coupon->discount_value, 0, ',', '.') }}đ
                                        @endif
                                    </strong>
                                </div>
                                <h4 class="h5 mb-2">{{ $coupon->name }}</h4>
                                <div class="text-body mb-3">
                                    {{ $coupon->description ?: 'Áp dụng cho đơn đặt phòng trực tuyến đủ điều kiện.' }}
                                </div>
                                <div class="d-flex justify-content-between small text-muted mb-3 tabular-nums">
                                    <span>Đơn tối thiểu: <strong class="text-dark">{{ number_format($coupon->min_order_amount ?? 0, 0, ',', '.') }}đ</strong></span>
                                    <span>Còn <strong class="text-dark">{{ $remain }}</strong>/{{ $limit }} mã</span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2">
                                <small class="text-muted tabular-nums">HSD: {{ $coupon->end_date ? $coupon->end_date->format('d/m/Y') : 'Không giới hạn' }}</small>
                                <button type="button"
                                        class="btn btn-sm btn-dark rounded py-1 px-3"
                                        onclick="window.copyHotelierCoupon('{{ $coupon->code }}', this);">
                                    <i class="fa fa-copy me-1"></i>Sao chép mã
                                </button>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
<!-- Destinations & Coupons End -->

<!-- Service Start (Direction: The printed menu sheet — zero icon-topped cards) -->
<div class="container-fluid py-5" id="services-section" style="background-color: var(--light);">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4" data-reveal>
                <h2 class="mb-3">Dịch Vụ &amp; Tiện Ích</h2>
                <p class="text-muted mb-4">
                    Hệ sinh thái nghỉ dưỡng, ẩm thực và chăm sóc sức khỏe tiêu chuẩn 5 sao dành riêng cho khách lưu trú tại hệ thống Hotelier Pacific.
                </p>
                <img src="{{ asset('hotelier/img/about-3.jpg') }}" alt="Không gian dịch vụ nghỉ dưỡng Hotelier Pacific" class="img-fluid rounded w-100" style="height: 290px; object-fit: cover;">
            </div>
            <div class="col-lg-8" data-reveal style="--delay: 90ms;">
                <ul class="row g-3 list-unstyled mb-0">
                    <li class="col-md-6">
                        <a href="{{ route('search.index') }}" class="d-block p-4 rounded h-100 bg-white">
                            <div class="d-flex justify-content-between align-items-baseline mb-2">
                                <strong class="h5 mb-0 text-dark">Phòng Nghỉ &amp; Căn Hộ</strong>
                                <span class="small fw-bold text-primary tabular-nums">18 hạng phòng</span>
                            </div>
                            <span class="d-block text-body">Hệ thống phòng Deluxe, Suite, Family và Penthouse với tầm nhìn toàn cảnh biển và thành phố.</span>
                        </a>
                    </li>
                    <li class="col-md-6">
                        <a href="{{ route('search.index') }}" class="d-block p-4 rounded h-100 bg-white">
                            <div class="d-flex justify-content-between align-items-baseline mb-2">
                                <strong class="h5 mb-0 text-dark">Ẩm Thực &amp; Nhà Hàng</strong>
                                <span class="small fw-bold text-primary tabular-nums">06:00 – 22:30</span>
                            </div>
                            <span class="d-block text-body">Thực đơn buffet sáng Á – Âu và hải sản tươi sống theo mùa do đội ngũ bếp trưởng 5 sao chế biến.</span>
                        </a>
                    </li>
                    <li class="col-md-6">
                        <a href="{{ route('search.index') }}" class="d-block p-4 rounded h-100 bg-white">
                            <div class="d-flex justify-content-between align-items-baseline mb-2">
                                <strong class="h5 mb-0 text-dark">Spa &amp; Trị Liệu Thảo Dược</strong>
                                <span class="small fw-bold text-primary tabular-nums">09:00 – 21:00</span>
                            </div>
                            <span class="d-block text-body">Liệu trình chăm sóc cơ thể chuyên sâu bằng thảo mộc bản địa và phòng xông hơi đá muối Himalaya.</span>
                        </a>
                    </li>
                    <li class="col-md-6">
                        <a href="{{ route('search.index') }}" class="d-block p-4 rounded h-100 bg-white">
                            <div class="d-flex justify-content-between align-items-baseline mb-2">
                                <strong class="h5 mb-0 text-dark">Bể Bơi Vô Cực Bốn Mùa</strong>
                                <span class="small fw-bold text-primary">Đã bao gồm</span>
                            </div>
                            <span class="d-block text-body">Hồ bơi nước ấm ngoài trời hướng vịnh biển kèm khu vực thư giãn riêng biệt cho gia đình.</span>
                        </a>
                    </li>
                    <li class="col-md-6">
                        <a href="{{ route('search.index') }}" class="d-block p-4 rounded h-100 bg-white">
                            <div class="d-flex justify-content-between align-items-baseline mb-2">
                                <strong class="h5 mb-0 text-dark">Sự Kiện &amp; Hội Nghị</strong>
                                <span class="small fw-bold text-primary tabular-nums">Tới 500 khách</span>
                            </div>
                            <span class="d-block text-body">Khán phòng đại tiệc và phòng họp tiêu chuẩn quốc tế trang bị hệ thống âm thanh ánh sáng đồng bộ.</span>
                        </a>
                    </li>
                    <li class="col-md-6">
                        <a href="{{ route('search.index') }}" class="d-block p-4 rounded h-100 bg-white">
                            <div class="d-flex justify-content-between align-items-baseline mb-2">
                                <strong class="h5 mb-0 text-dark">Fitness &amp; Yoga Bình Minh</strong>
                                <span class="small fw-bold text-primary tabular-nums">Mở cửa 24/7</span>
                            </div>
                            <span class="d-block text-body">Phòng tập thể hình trang bị máy Technogym thế hệ mới và lớp Yoga đón nắng sớm trên sân thượng.</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- Service End -->

<!-- Testimonial Start (Direction: Portrait and offset quotation) -->
<div class="container-fluid testimonial my-5 py-5 bg-dark" data-reveal>
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4">
                <h2 class="text-white mb-3">Đánh Giá Từ Khách Lưu Trú</h2>
                <p class="text-white-50 mb-4">
                    Phản hồi xác thực từ khách hàng đã hoàn tất kỳ nghỉ tại hệ thống khách sạn và khu nghỉ dưỡng Hotelier Pacific.
                </p>
                <div class="p-4 rounded" style="background-color: #16223B;">
                    <div class="h2 text-primary fw-bold mb-1 tabular-nums">4.9 / 5.0</div>
                    <div class="small text-white">Điểm hài lòng trung bình từ các đơn lưu trú đã hoàn tất thanh toán.</div>
                </div>
            </div>
            <div class="col-lg-8">
                <ul class="row g-4 list-unstyled mb-0">
                    @if(isset($ratings) && count($ratings) > 0)
                        @foreach($ratings->take(3) as $rIdx => $rating)
                            @php
                                $testiImg = asset('hotelier/img/testimonial-' . (($rIdx % 3) + 1) . '.jpg');
                            @endphp
                            <li class="col-md-4">
                                <div class="bg-white rounded p-4 h-100 d-flex flex-column justify-content-between">
                                    <div class="text-dark mb-4">“{{ $rating->description }}”</div>
                                    <div class="d-flex align-items-center">
                                        <img class="img-fluid flex-shrink-0 rounded" src="{{ $testiImg }}" style="width: 48px; height: 48px; object-fit: cover;" alt="Khách hàng {{ optional($rating->guest)->name ?? 'Hotelier' }}">
                                        <div class="ps-3">
                                            <strong class="d-block mb-1 text-dark">{{ optional($rating->guest)->name ?? 'Khách hàng thân thiết' }}</strong>
                                            <small class="text-muted tabular-nums">{{ optional($rating->hotel)->name ?? 'Đã hoàn tất lưu trú' }} ({{ $rating->rating ?? 5 }}/5)</small>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- Testimonial End -->
@endsection

@section('js')
<script>
    (function () {
        var checkinEl = document.getElementById('homeCheckin');
        var checkoutEl = document.getElementById('homeCheckout');
        var roomTypeEl = document.getElementById('homeRoomType');
        var nightsTextEl = document.getElementById('liveNightsText');
        var estimateTotalEl = document.getElementById('liveEstimateTotal');

        function updateLiveEstimate() {
            if (!checkinEl || !checkoutEl || !nightsTextEl || !estimateTotalEl) return;
            var ci = new Date(checkinEl.value);
            var co = new Date(checkoutEl.value);
            var diffDays = Math.round((co - ci) / (1000 * 60 * 60 * 24));
            if (isNaN(diffDays) || diffDays < 1) {
                diffDays = 1;
            }
            var selectedOption = roomTypeEl && roomTypeEl.options[roomTypeEl.selectedIndex];
            var baseRate = selectedOption ? parseInt(selectedOption.getAttribute('data-rate') || '1200000', 10) : 1200000;
            var rawSubtotal = baseRate * diffDays;
            var bestCode = 'WELCOME10';
            var bestLabel = 'đã trừ 10% mã <strong>WELCOME10</strong>';
            var discountAmt = Math.min(500000, Math.round(rawSubtotal * 0.10));

            if (rawSubtotal >= 3000000 || diffDays >= 3) {
                var holidayDisc = Math.min(1000000, Math.round(rawSubtotal * 0.20));
                if (holidayDisc >= discountAmt) {
                    discountAmt = holidayDisc;
                    bestCode = 'HOLIDAY20';
                    bestLabel = 'đã trừ 20% mã <strong>HOLIDAY20</strong> cho kỳ nghỉ dài ngày';
                }
            } else if (rawSubtotal >= 2000000) {
                var summerDisc = 300000;
                if (summerDisc >= discountAmt) {
                    discountAmt = summerDisc;
                    bestCode = 'SUMMER300K';
                    bestLabel = 'đã trừ 300.000đ mã <strong>SUMMER300K</strong>';
                }
            }

            var discountedTotal = Math.max(0, rawSubtotal - discountAmt);
            nightsTextEl.textContent = diffDays + ' đêm';
            estimateTotalEl.textContent = discountedTotal.toLocaleString('vi-VN') + ' VNĐ';
            var hintEl = document.getElementById('liveBestCouponHint');
            if (hintEl) {
                hintEl.innerHTML = '(' + bestLabel + ')';
            }

            // Đồng bộ ngày checkin & checkout xuống toàn bộ thẻ phòng nổi bật
            if (checkinEl && checkoutEl && checkinEl.value && checkoutEl.value) {
                var qStr = '?checkin=' + encodeURIComponent(checkinEl.value) + '&checkout=' + encodeURIComponent(checkoutEl.value);
                document.querySelectorAll('.js-room-context-link').forEach(function (link) {
                    var baseHref = link.getAttribute('data-base-href');
                    if (baseHref) {
                        link.setAttribute('href', baseHref + qStr);
                    }
                });
            }
        }

        if (checkinEl && checkoutEl) {
            checkinEl.addEventListener('change', function () {
                if (this.value) {
                    var nextDay = new Date(this.value);
                    nextDay.setDate(nextDay.getDate() + 1);
                    var nextStr = nextDay.toISOString().split('T')[0];
                    checkoutEl.min = nextStr;
                    if (checkoutEl.value <= this.value) {
                        checkoutEl.value = nextStr;
                    }
                }
                updateLiveEstimate();
            });
            checkoutEl.addEventListener('change', updateLiveEstimate);
        }
        if (roomTypeEl) {
            roomTypeEl.addEventListener('change', updateLiveEstimate);
        }
        updateLiveEstimate();
    })();
</script>
@endsection
