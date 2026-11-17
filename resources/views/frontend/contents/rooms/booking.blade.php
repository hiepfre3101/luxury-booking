@extends('frontend.layouts.app')

@section('title', 'Đặt phòng ' . $room->name . ' - Hotelier')

@section('content')
@php
    $mainImg = !empty($room->image) ? asset('images/' . $room->image) : asset('hotelier/img/room-1.jpg');
    $galleryList = [$mainImg];
    if (!empty($room->images) && is_array($room->images)) {
        foreach ($room->images as $gImg) {
            if (!empty($gImg)) {
                $galleryList[] = asset('images/' . $gImg);
            }
        }
    }
    if (count($galleryList) < 4) {
        $galleryList[] = asset('hotelier/img/room-2.jpg');
        $galleryList[] = asset('hotelier/img/room-3.jpg');
        $galleryList[] = asset('hotelier/img/about-1.jpg');
    }
    $galleryList = array_slice(array_values(array_unique($galleryList)), 0, 4);
    $isRoomBookable = ($availableQty ?? 0) > 0 && ($room->availability_status ?? 'available') === 'available';
    $guestUser = Auth::user() ?: Auth::guard('guest')->user();
@endphp

<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ $mainImg }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="text-white mb-3">Đặt Phòng Trực Tuyến</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('room.detail', ['id' => $room->id, 'checkin' => $checkin, 'checkout' => $checkout]) }}">
                            {{ $room->name }}
                        </a>
                    </li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Điền thông tin đặt phòng</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<section class="py-4">
    <div class="container">
        {{-- Hallmark Concierge 4-Step Booking Progress Bar --}}
        <div class="booking-stepper mb-4">
            <a href="{{ route('room.detail', ['id' => $room->id, 'checkin' => $checkin, 'checkout' => $checkout]) }}" class="booking-step-item completed text-decoration-none">
                <span class="step-num"><i class="fa fa-check"></i></span>
                <span>Xem Chi Tiết Phòng</span>
            </a>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <div class="booking-step-item active">
                <span class="step-num">2</span>
                <span>Điền Thông Tin &amp; Mã Ưu Đãi</span>
            </div>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <div class="booking-step-item">
                <span class="step-num">3</span>
                <span>Thanh Toán Bảo Mật</span>
            </div>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <div class="booking-step-item">
                <span class="step-num">4</span>
                <span>Nhận Mã Đặt Phòng</span>
            </div>
        </div>

        <form action="{{ route('booking.store.single') }}" method="POST" id="singleRoomBookingForm">
            @csrf
            <input type="hidden" name="room_id" id="bf_room_id" value="{{ $room->id }}">

            <div class="row g-4">
                {{-- Cột Trái (7 cột): Form Nhập Thông Tin Đặt Phòng --}}
                <div class="col-lg-7" data-reveal>
                    <div class="bg-white rounded overflow-hidden">
                        <div class="p-4 bg-dark text-white d-flex flex-wrap justify-content-between align-items-center">
                            <div>
                                <h2 class="h5 text-white mb-1">Thông Tin Đặt Phòng</h2>
                                <p class="text-white mb-0">Điền thông tin lưu trú và người nhận phòng để giữ chỗ tức thì.</p>
                            </div>
                            <a href="{{ route('room.detail', ['id' => $room->id, 'checkin' => $checkin, 'checkout' => $checkout]) }}"
                               class="btn btn-sm btn-light mt-2 mt-sm-0">
                                <i class="fa fa-arrow-left me-1"></i>Xem chi tiết phòng
                            </a>
                        </div>

                        <div class="p-4">
                            <h3 class="h5 mb-3">1. Thời Gian Lưu Trú &amp; Số Lượng Khách</h3>
                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold" for="bf_checkin">Ngày nhận phòng <span class="text-danger">*</span></label>
                                    <input type="date" name="checkin" id="bf_checkin" class="form-control"
                                           value="{{ old('checkin', $checkin ?? date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold" for="bf_checkout">Ngày trả phòng <span class="text-danger">*</span></label>
                                    <input type="date" name="checkout" id="bf_checkout" class="form-control"
                                           value="{{ old('checkout', $checkout ?? date('Y-m-d', strtotime('+1 day'))) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-2">
                                <div class="col-sm-4">
                                    <label class="form-label fw-bold" for="bf_quantity">Số lượng phòng</label>
                                    <input type="number" name="quantity" id="bf_quantity" class="form-control tabular-nums"
                                           data-base-adults="{{ (int)($room->max_guests ?? $room->number_people ?? 2) }}"
                                           data-base-children="{{ (int)($room->max_children ?? 1) }}"
                                           value="{{ old('quantity', $roomNumber ?? 1) }}" min="1" max="{{ max(1, $availableQty ?? $room->quantity) }}" required>
                                </div>
                                <div class="col-sm-4">
                                    <label class="form-label fw-bold" for="bf_adults">Người lớn <small class="text-muted fw-normal">(Tối đa <span id="lblMaxAdults">{{ (int)($room->max_guests ?? $room->number_people ?? 2) * ($roomNumber ?? 1) }}</span>)</small></label>
                                    <input type="number" name="adults" id="bf_adults" class="form-control tabular-nums"
                                           value="{{ old('adults', $adultNumber ?? min(2, $room->max_guests ?? $room->number_people ?? 2)) }}" min="1" max="{{ (int)($room->max_guests ?? $room->number_people ?? 2) * ($roomNumber ?? 1) }}" required>
                                </div>
                                <div class="col-sm-4">
                                    <label class="form-label fw-bold" for="bf_children">Trẻ em</label>
                                    <input type="number" name="children_number" id="bf_children" class="form-control tabular-nums"
                                           value="{{ old('children_number', old('children', $childrenNumber ?? 0)) }}" min="0" max="10">
                                </div>
                            </div>
                            <p id="capacityHint" class="text-muted mb-2">
                                Sức chứa tiêu chuẩn cho <strong id="capRoomCount" class="tabular-nums">{{ $roomNumber ?? 1 }}</strong> phòng:
                                <strong id="capMaxAdults" class="text-primary tabular-nums">{{ (int)($room->number_people ?? 2) * ($roomNumber ?? 1) }}</strong> người lớn
                                + <strong id="capMaxChildren" class="text-primary tabular-nums">{{ (int)($room->max_children ?? 1) * ($roomNumber ?? 1) }}</strong> trẻ em.
                            </p>
                            <div id="capacitySmartAlert" class="p-3 rounded mb-4 d-none" style="background-color: #FEF3C7; color: #92400E;">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <span id="capacitySmartAlertText" class="small fw-bold"></span>
                                    <button type="button" id="btnAutoIncreaseRooms" class="btn btn-sm btn-primary py-1 px-3">
                                        Tự động tăng số phòng
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                <h3 class="h5 mb-0">2. Thông Tin Người Liên Hệ Nhận Phòng</h3>
                                <span id="guestContactSavedNotice" class="badge text-dark d-none" style="background-color: var(--surface);">
                                    <i class="fa fa-history text-primary me-1"></i>Đã điền thông tin liên hệ gần nhất
                                    <a href="javascript:void(0)" id="btnClearSavedContact" class="text-danger ms-1 text-decoration-none">× Xóa</a>
                                </span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Họ và tên người nhận phòng <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="bf_guest_name" class="form-control"
                                       value="{{ old('name', optional($guestUser)->name) }}" placeholder="Nguyễn Văn A" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold">Email nhận mã đặt phòng <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="bf_guest_email" class="form-control"
                                           value="{{ old('email', optional($guestUser)->email) }}" placeholder="email@example.com" required>
                                    <small id="bfEmailInlineFeedback" class="d-block mt-1 d-none"></small>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold">Số điện thoại liên hệ <span class="text-danger">*</span></label>
                                    <input type="text" name="phone_number" id="bf_guest_phone" class="form-control tabular-nums"
                                           value="{{ old('phone_number', optional($guestUser)->phone_number) }}" placeholder="0987654321" required>
                                    <small id="bfPhoneInlineFeedback" class="d-block mt-1 d-none"></small>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Địa chỉ liên hệ</label>
                                <input type="text" name="address" id="bf_guest_address" class="form-control"
                                       value="{{ old('address', optional($guestUser)->address ?? 'Việt Nam') }}" placeholder="Số nhà, đường, quận/huyện, tỉnh/thành phố">
                            </div>

                            <h3 class="h5 mb-3">3. Ưu Đãi &amp; Phương Thức Thanh Toán</h3>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="bf_coupon_code">Mã giảm giá / Khuyến mãi (nếu có)</label>
                                <div class="input-group">
                                    <input type="text" name="coupon_code" id="bf_coupon_code" class="form-control text-uppercase"
                                           value="{{ old('coupon_code', $couponCode ?? '') }}" placeholder="Nhập mã VD: WELCOME10, LUXURY20">
                                    <button type="button" class="btn btn-primary px-4" id="btnApplyCoupon">
                                        Áp dụng mã
                                    </button>
                                </div>
                                <div id="couponFeedback" class="mt-1"></div>
                                <div id="smartCouponHint" class="mt-2 p-3 rounded d-none" style="background-color: var(--light);"></div>

                                @if(isset($activeCoupons) && count($activeCoupons) > 0)
                                    <div class="mt-2 d-flex flex-wrap align-items-center gap-2">
                                        <span class="text-muted">Chọn nhanh mã đang mở:</span>
                                        @foreach($activeCoupons as $cp)
                                            <button type="button" class="btn btn-sm py-1 px-2 tabular-nums"
                                                    style="background-color: var(--surface); color: var(--dark); font-weight: 700;"
                                                    onclick="document.getElementById('bf_coupon_code').value='{{ $cp->code }}'; document.getElementById('btnApplyCoupon').click();">
                                                <i class="fa fa-tag text-primary me-1"></i>{{ $cp->code }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Phương thức thanh toán <span class="text-danger">*</span></label>
                                <select name="payment" class="form-select" required>
                                    @if(isset($payments) && count($payments) > 0)
                                        @foreach($payments as $pm)
                                            <option value="{{ $pm->id }}">{{ $pm->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="1">Thanh toán tại khách sạn khi nhận phòng</option>
                                    @endif
                                </select>
                            </div>

                            <div class="mb-0">
                                <label class="form-label fw-bold">Yêu cầu đặc biệt (Ghi chú)</label>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    @foreach(['Phòng tầng cao, thoáng mát', 'Phòng không hút thuốc', 'Nhận phòng sớm (nếu trống)', 'Ưu tiên giường đôi lớn', 'Chuẩn bị kỷ niệm / Sinh nhật'] as $qTag)
                                        <button type="button" class="btn btn-sm btn-light py-1 px-2 js-quick-note-tag" data-tag="{{ $qTag }}">
                                            + {{ $qTag }}
                                        </button>
                                    @endforeach
                                </div>
                                <textarea name="note" id="bf_note" rows="2" class="form-control" placeholder="Ví dụ: Nhận phòng tầng cao, phòng không hút thuốc, thêm gối...">{{ old('note') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cột Phải (5 cột): Tóm Tắt Hạng Phòng & Tổng Chi Phí Thanh Toán --}}
                <div class="col-lg-5" data-reveal style="--delay: 90ms">
                    <div class="bg-white rounded overflow-hidden sticky-top" style="top: 24px;">
                        <div class="position-relative" style="height: 210px; overflow: hidden;">
                            <img id="bookingMainRoomImg" src="{{ $mainImg }}" alt="{{ $room->name }}" class="w-100 h-100" style="object-fit: cover;">
                            <span class="room-badge-price tabular-nums">
                                @if(($room->discount_percent ?? 0) > 0 && $room->price > ($room->final_price ?? $room->price))
                                    <span class="text-decoration-line-through me-1">{{ number_format($room->price, 0, ',', '.') }}đ</span>
                                @endif
                                {{ number_format($room->final_price ?? $room->price, 0, ',', '.') }} VNĐ / đêm
                            </span>
                            @if($isRoomBookable)
                                <span class="room-badge-avail badge-avail-ok tabular-nums" id="bookingAvailBadge">
                                    Trống {{ $availableQty }}/{{ $room->quantity }} phòng
                                </span>
                            @else
                                <span class="room-badge-avail badge-avail-out" id="bookingAvailBadge">
                                    Hết phòng ngày chọn
                                </span>
                            @endif
                        </div>

                        <div class="p-4">
                            <div class="row g-2 mb-3">
                                @foreach($galleryList as $idx => $gUrl)
                                    <div class="col-6">
                                        <div class="gallery-thumb-item {{ $idx === 0 ? 'active-thumb' : '' }}"
                                             style="height: 96px; background-image: url({{ $gUrl }});"
                                             onclick="document.getElementById('bookingMainRoomImg').src='{{ $gUrl }}'; document.querySelectorAll('.gallery-thumb-item').forEach(el => el.classList.remove('active-thumb')); this.classList.add('active-thumb');"></div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary py-1 px-2">{{ optional($room->roomType)->name ?? 'Hạng Phòng Tiêu Chuẩn' }}</span>
                                <span class="text-muted tabular-nums">Mã: {{ $room->room_code ?: ('RM-' . str_pad($room->id, 3, '0', STR_PAD_LEFT)) }}</span>
                            </div>

                            <h3 class="h5 mb-1">{{ $room->name }}</h3>
                            <p class="text-muted mb-3">
                                <i class="fa fa-map-marker-alt text-primary me-1"></i>{{ optional($room->hotel)->name ?? 'Hotelier Resort' }}
                                @if(optional(optional($room->hotel)->province)->name)
                                    — {{ $room->hotel->province->name }}
                                @endif
                            </p>

                            <div class="row g-2 text-center p-3 mb-3 rounded" style="background-color: var(--light);">
                                <div class="col-4">
                                    <span class="text-muted d-block">Diện tích</span>
                                    <strong class="tabular-nums">{{ $room->area ?? 32 }} m²</strong>
                                </div>
                                <div class="col-4">
                                    <span class="text-muted d-block">Sức chứa</span>
                                    <strong class="tabular-nums">{{ $room->number_people ?? 2 }} NL + {{ $room->max_children ?? 1 }} TE</strong>
                                </div>
                                <div class="col-4">
                                    <span class="text-muted d-block">Số đêm</span>
                                    <strong class="text-primary tabular-nums" id="summaryNightsBadge">{{ $nights ?? 1 }} đêm</strong>
                                </div>
                            </div>

                            <div class="p-3 mb-4 rounded" style="background-color: var(--light);">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Đơn giá mỗi đêm:</span>
                                    <strong class="tabular-nums">{{ number_format($room->final_price ?? $room->price, 0, ',', '.') }} VNĐ</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Thời gian lưu trú:</span>
                                    <strong class="tabular-nums" id="summaryNights">{{ $nights ?? 1 }} đêm</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Tạm tính:</span>
                                    <strong class="tabular-nums" id="summarySubtotal">{{ number_format($pricing['subtotal'] ?? (($room->final_price ?? $room->price) * ($nights ?? 1)), 0, ',', '.') }} VNĐ</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3 text-primary">
                                    <span>Giảm giá ưu đãi:</span>
                                    <strong class="tabular-nums" id="summaryDiscount">-{{ number_format($pricing['discount_amount'] ?? 0, 0, ',', '.') }} VNĐ</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2">
                                    <strong class="text-dark">TỔNG THANH TOÁN:</strong>
                                    <span class="h4 text-primary fw-bold tabular-nums mb-0" id="summaryFinalTotal">
                                        {{ number_format($pricing['total_price'] ?? (($room->final_price ?? $room->price) * ($nights ?? 1)), 0, ',', '.') }} VNĐ
                                    </span>
                                </div>
                            </div>

                            <div class="form-check mb-3 small">
                                <input class="form-check-input" type="checkbox" id="agreeHotelPolicyCheck" checked required>
                                <label class="form-check-label text-muted" for="agreeHotelPolicyCheck">
                                    Tôi đồng ý với <strong>Quy định lưu trú</strong> (Check-in từ 14:00, Check-out trước 12:00) &amp; <strong>Chính sách hủy miễn phí trước 24h</strong>.
                                </label>
                            </div>

                            @if($isRoomBookable)
                                <button type="submit" class="btn btn-primary w-100 py-3" id="btnSubmitBooking">
                                    <i class="fa fa-check-circle me-2"></i>Xác Nhận Đặt Phòng Ngay
                                </button>
                            @else
                                <button type="button" class="btn btn-secondary w-100 py-3" id="btnSubmitBooking" disabled>
                                    Hết phòng trong ngày đã chọn
                                </button>
                            @endif

                            {{-- Hộp gợi ý phòng trống thay thế thông minh khi ngày chọn hết chỗ --}}
                            <div id="smartAlternativeBox" class="mt-3 p-3 rounded d-none" style="background-color: var(--light);">
                                <strong class="d-block text-primary mb-2">
                                    Gợi ý phòng tương đương còn trống trong ngày bạn chọn:
                                </strong>
                                <div id="smartAlternativeList"></div>
                            </div>

                            <div class="mt-3 text-center">
                                <span class="text-muted">
                                    <i class="fa fa-shield-alt text-primary me-1"></i>Đảm bảo giữ phòng an toàn · Xác nhận tức thì
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@section('js')
<script>
    (function () {
        var roomId = document.getElementById('bf_room_id').value;
        var checkinEl = document.getElementById('bf_checkin');
        var checkoutEl = document.getElementById('bf_checkout');
        var quantityEl = document.getElementById('bf_quantity');
        var couponEl = document.getElementById('bf_coupon_code');
        var btnCoupon = document.getElementById('btnApplyCoupon');
        var feedbackEl = document.getElementById('couponFeedback');

        function formatVnd(amount) {
            return new Intl.NumberFormat('vi-VN').format(Math.round(amount || 0)) + ' VNĐ';
        }

        function updateCapacityDisplay() {
            if (!quantityEl) return;
            var qty = Math.max(1, parseInt(quantityEl.value || '1', 10));
            var baseAdults = Math.max(1, parseInt(quantityEl.getAttribute('data-base-adults') || '2', 10));
            var baseChildren = Math.max(0, parseInt(quantityEl.getAttribute('data-base-children') || '1', 10));
            var countEl = document.getElementById('capRoomCount');
            var maxAdultsEl = document.getElementById('capMaxAdults');
            var lblMaxAdultsEl = document.getElementById('lblMaxAdults');
            var maxChildrenEl = document.getElementById('capMaxChildren');
            if (countEl) countEl.textContent = qty;
            if (maxAdultsEl) maxAdultsEl.textContent = qty * baseAdults;
            if (lblMaxAdultsEl) lblMaxAdultsEl.textContent = qty * baseAdults;
            if (maxChildrenEl) maxChildrenEl.textContent = qty * baseChildren;

            var adultsInput = document.getElementById('bf_adults');
            if (adultsInput) {
                adultsInput.setAttribute('max', String(qty * baseAdults));
            }
            var childrenInput = document.getElementById('bf_children');
            var alertBox = document.getElementById('capacitySmartAlert');
            var alertText = document.getElementById('capacitySmartAlertText');
            var btnInc = document.getElementById('btnAutoIncreaseRooms');
            if (adultsInput && alertBox && alertText) {
                var curAdults = Math.max(1, parseInt(adultsInput.value || '1', 10));
                var curChildren = childrenInput ? Math.max(0, parseInt(childrenInput.value || '0', 10)) : 0;
                var neededByAdults = Math.ceil(curAdults / baseAdults);
                var neededByChildren = baseChildren > 0 ? Math.ceil(curChildren / baseChildren) : 1;
                var neededRooms = Math.max(neededByAdults, neededByChildren);

                if (neededRooms > qty) {
                    alertBox.classList.remove('d-none');
                    alertText.textContent = 'Đoàn ' + curAdults + ' người lớn' + (curChildren > 0 ? (' + ' + curChildren + ' trẻ em') : '') + ' vượt sức chứa của ' + qty + ' phòng. Gợi ý đặt ' + neededRooms + ' phòng:';
                    if (btnInc) {
                        btnInc.setAttribute('data-needed', String(neededRooms));
                        btnInc.textContent = 'Tăng lên ' + neededRooms + ' phòng ngay';
                    }
                } else {
                    alertBox.classList.add('d-none');
                }
            }
        }

        function updateLivePricing() {
            updateCapacityDisplay();
            var url = "{{ route('booking.preview.pricing') }}"
                + "?room_id=" + encodeURIComponent(roomId)
                + "&checkin=" + encodeURIComponent(checkinEl.value)
                + "&checkout=" + encodeURIComponent(checkoutEl.value)
                + "&quantity=" + encodeURIComponent(quantityEl.value)
                + "&coupon_code=" + encodeURIComponent(couponEl.value || '');

            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (!data) return;
                    var nightsText = (data.nights || 1) + ' đêm';
                    document.getElementById('summaryNights').textContent = nightsText;
                    var nightsBadge = document.getElementById('summaryNightsBadge');
                    if (nightsBadge) nightsBadge.textContent = nightsText;
                    document.getElementById('summarySubtotal').textContent = formatVnd(data.subtotal || 0);
                    document.getElementById('summaryDiscount').textContent = '-' + formatVnd(data.discount_amount || 0);
                    document.getElementById('summaryFinalTotal').textContent = formatVnd(data.final_total || 0);

                    if (couponEl.value.trim() !== '') {
                        if (data.coupon_error) {
                            feedbackEl.className = 'mt-1 text-danger fw-bold';
                            feedbackEl.textContent = data.coupon_error;
                        } else if (data.discount_amount > 0) {
                            feedbackEl.className = 'mt-1 text-primary fw-bold';
                            feedbackEl.textContent = 'Đã áp dụng mã ưu đãi! Giảm ' + formatVnd(data.discount_amount);
                        }
                    } else {
                        feedbackEl.textContent = '';
                    }

                    var smartHintEl = document.getElementById('smartCouponHint');
                    if (smartHintEl) {
                        if (couponEl.value.trim() === '' && data.best_coupon && data.best_coupon.discount_amount > 0) {
                            smartHintEl.classList.remove('d-none');
                            smartHintEl.innerHTML = '<span><strong>Đề xuất thông minh:</strong> Đơn đủ điều kiện áp mã <strong class="text-primary">'
                                + data.best_coupon.code + '</strong> (Tiết kiệm <strong class="tabular-nums">' + formatVnd(data.best_coupon.discount_amount) + '</strong>) — '
                                + '<a href="javascript:void(0)" class="fw-bold text-primary" onclick="document.getElementById(\'bf_coupon_code\').value=\''
                                + data.best_coupon.code + '\'; document.getElementById(\'btnApplyCoupon\').click();">Áp dụng ngay</a></span>';
                        } else {
                            smartHintEl.classList.add('d-none');
                        }
                    }

                    var altBoxEl = document.getElementById('smartAlternativeBox');
                    var altListEl = document.getElementById('smartAlternativeList');
                    var submitBtn = document.getElementById('btnSubmitBooking');
                    // Cập nhật giới hạn số phòng theo khoảng ngày vừa chọn (không giữ max của ngày lúc tải trang)
                    if (data.available_qty !== undefined) {
                        quantityEl.max = Math.max(1, parseInt(data.available_qty, 10) || 0);
                    }
                    if (submitBtn) {
                        if (data.available_qty !== undefined && parseInt(quantityEl.value, 10) > parseInt(data.available_qty, 10)) {
                            submitBtn.type = 'button';
                            submitBtn.disabled = true;
                            submitBtn.className = 'btn btn-secondary w-100 py-3';
                            submitBtn.textContent = data.available_qty > 0 ? ('Chỉ còn ' + data.available_qty + ' phòng trống') : 'Hết phòng trong khoảng ngày chọn';

                            if (altBoxEl && altListEl && data.alternative_rooms && data.alternative_rooms.length > 0) {
                                altBoxEl.classList.remove('d-none');
                                var html = '';
                                data.alternative_rooms.forEach(function (rm) {
                                    var bookUrl = '/room/' + rm.id + '/booking?checkin=' + encodeURIComponent(checkinEl.value) + '&checkout=' + encodeURIComponent(checkoutEl.value);
                                    html += '<div class="d-flex justify-content-between align-items-center py-2">'
                                        + '<span><strong>' + rm.name + '</strong> <span class="text-muted">(' + rm.price_formatted + ' — Trống ' + rm.available_qty + 'p)</span></span>'
                                        + '<a href="' + bookUrl + '" class="btn btn-sm btn-primary">Đặt phòng này</a>'
                                        + '</div>';
                                });
                                altListEl.innerHTML = html;
                            }
                        } else {
                            // Nút được render type="button" nếu ngày lúc tải trang hết phòng -> phải đổi lại thành submit
                            submitBtn.type = 'submit';
                            submitBtn.disabled = false;
                            submitBtn.className = 'btn btn-primary w-100 py-3';
                            submitBtn.innerHTML = '<i class="fa fa-check-circle me-2"></i>Xác Nhận Đặt Phòng Ngay';
                            if (altBoxEl) {
                                altBoxEl.classList.add('d-none');
                            }
                        }
                    }
                })
                .catch(function () {});
        }

        checkinEl.addEventListener('change', function () {
            if (checkinEl.value) {
                var nextDay = new Date(checkinEl.value);
                nextDay.setDate(nextDay.getDate() + 1);
                var nextStr = nextDay.toISOString().split('T')[0];
                checkoutEl.min = nextStr;
                if (checkoutEl.value <= checkinEl.value) {
                    checkoutEl.value = nextStr;
                }
            }
            updateLivePricing();
        });
        checkoutEl.addEventListener('change', updateLivePricing);
        quantityEl.addEventListener('change', updateLivePricing);
        var adultsEl = document.getElementById('bf_adults');
        var childrenEl = document.getElementById('bf_children');
        var btnIncRooms = document.getElementById('btnAutoIncreaseRooms');
        if (adultsEl) adultsEl.addEventListener('input', updateCapacityDisplay);
        if (childrenEl) childrenEl.addEventListener('input', updateCapacityDisplay);
        if (btnIncRooms) {
            btnIncRooms.addEventListener('click', function () {
                var targetQty = parseInt(this.getAttribute('data-needed') || '2', 10);
                var maxAvail = parseInt(quantityEl.getAttribute('max') || '10', 10);
                quantityEl.value = String(Math.min(maxAvail, targetQty));
                updateLivePricing();
            });
        }

        // Gắn thẻ chọn nhanh yêu cầu đặc biệt
        var noteEl = document.getElementById('bf_note');
        document.querySelectorAll('.js-quick-note-tag').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!noteEl) return;
                var tag = this.getAttribute('data-tag');
                var cur = noteEl.value.trim();
                if (cur.indexOf(tag) === -1) {
                    noteEl.value = cur ? (cur + ', ' + tag) : tag;
                }
            });
        });

        // Tự động ghi nhớ & điền thông tin khách vãng lai + Kiểm tra hợp lệ tức thì (Real-time Validation)
        var nameInput = document.getElementById('bf_guest_name');
        var emailInput = document.getElementById('bf_guest_email');
        var phoneInput = document.getElementById('bf_guest_phone');
        var addrInput = document.getElementById('bf_guest_address');
        var savedNotice = document.getElementById('guestContactSavedNotice');
        var btnClearContact = document.getElementById('btnClearSavedContact');
        var emailFeedback = document.getElementById('bfEmailInlineFeedback');
        var phoneFeedback = document.getElementById('bfPhoneInlineFeedback');

        try {
            var draftRaw = localStorage.getItem('hotelier_guest_contact_draft');
            if (draftRaw && nameInput && !nameInput.value.trim()) {
                var draft = JSON.parse(draftRaw);
                if (draft && draft.name) {
                    nameInput.value = draft.name || '';
                    if (emailInput && !emailInput.value) emailInput.value = draft.email || '';
                    if (phoneInput && !phoneInput.value) phoneInput.value = draft.phone || '';
                    if (addrInput && (!addrInput.value || addrInput.value === 'Việt Nam')) addrInput.value = draft.address || 'Việt Nam';
                    if (savedNotice) savedNotice.classList.remove('d-none');
                }
            }
        } catch (e) {}

        if (btnClearContact) {
            btnClearContact.addEventListener('click', function () {
                try { localStorage.removeItem('hotelier_guest_contact_draft'); } catch (e) {}
                if (nameInput) nameInput.value = '';
                if (emailInput) emailInput.value = '';
                if (phoneInput) phoneInput.value = '';
                if (savedNotice) savedNotice.classList.add('d-none');
            });
        }

        function validatePhoneRealtime() {
            if (!phoneInput || !phoneFeedback) return true;
            var val = phoneInput.value.replace(/\s+/g, '');
            if (!val) {
                phoneFeedback.classList.add('d-none');
                return false;
            }
            var vnMobileRegex = /^(0[35789])[0-9]{8}$/;
            phoneFeedback.classList.remove('d-none');
            if (vnMobileRegex.test(val)) {
                phoneFeedback.className = 'd-block mt-1 text-success fw-bold';
                phoneFeedback.innerHTML = '<i class="fa fa-check-circle me-1"></i>Số điện thoại di động hợp lệ';
                return true;
            } else {
                phoneFeedback.className = 'd-block mt-1 text-danger';
                phoneFeedback.innerHTML = '<i class="fa fa-exclamation-circle me-1"></i>Vui lòng nhập SĐT di động VN 10 số (đầu 03, 05, 07, 08, 09)';
                return false;
            }
        }

        function validateEmailRealtime() {
            if (!emailInput || !emailFeedback) return true;
            var val = emailInput.value.trim();
            if (!val) {
                emailFeedback.classList.add('d-none');
                return false;
            }
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            emailFeedback.classList.remove('d-none');
            if (emailRegex.test(val)) {
                emailFeedback.className = 'd-block mt-1 text-success fw-bold';
                emailFeedback.innerHTML = '<i class="fa fa-check-circle me-1"></i>Địa chỉ Email hợp lệ';
                return true;
            } else {
                emailFeedback.className = 'd-block mt-1 text-danger';
                emailFeedback.innerHTML = '<i class="fa fa-exclamation-circle me-1"></i>Định dạng Email chưa đúng (VD: ten@gmail.com)';
                return false;
            }
        }

        if (phoneInput) phoneInput.addEventListener('input', validatePhoneRealtime);
        if (emailInput) emailInput.addEventListener('input', validateEmailRealtime);

        // Chống bấm đúp (Anti-Double-Submit) + Lưu thông tin liên hệ
        var bookingForm = document.getElementById('singleRoomBookingForm');
        if (bookingForm) {
            bookingForm.addEventListener('submit', function () {
                try {
                    if (nameInput && nameInput.value.trim()) {
                        localStorage.setItem('hotelier_guest_contact_draft', JSON.stringify({
                            name: nameInput.value.trim(),
                            email: emailInput ? emailInput.value.trim() : '',
                            phone: phoneInput ? phoneInput.value.trim() : '',
                            address: addrInput ? addrInput.value.trim() : 'Việt Nam'
                        }));
                    }
                } catch (e) {}
                var submitBtn = document.getElementById('btnSubmitBooking');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Đang giữ phòng & xử lý giao dịch...';
                }
            });
        }

        if (btnCoupon) {
            btnCoupon.addEventListener('click', updateLivePricing);
        }
        updateLivePricing();
    })();
</script>
@endsection
