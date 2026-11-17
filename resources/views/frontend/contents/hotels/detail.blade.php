@extends('frontend.layouts.app')

@section('title', $hotel->name . ' - Danh sách phòng & Đặt phòng')

@section('content')
@php
    $hotelImg = !empty($hotel->image) ? asset('images/' . $hotel->image) : asset('hotelier/img/carousel-1.jpg');
@endphp

<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ $hotelImg }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="text-white mb-3">{{ $hotel->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">{{ optional($hotel->category)->name ?? 'Khách sạn 5 Sao' }} — {{ $hotel->address }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<div class="container-fluid booking pb-4">
    <div class="container">
        <div class="bg-white rounded p-4" data-reveal>
            <form action="{{ route('hotel.index', $hotel->id) }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold" for="ht_checkin">Ngày nhận phòng</label>
                        <input type="date" name="checkin" id="ht_checkin" class="form-control tabular-nums" value="{{ $checkin ?? date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold" for="ht_checkout">Ngày trả phòng</label>
                        <input type="date" name="checkout" id="ht_checkout" class="form-control tabular-nums" value="{{ $checkout ?? date('Y-m-d', strtotime('+1 day')) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="fa fa-calendar-check me-2"></i>Kiểm Tra Phòng Trống ({{ $nights ?? 1 }} đêm)
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<section class="py-4">
    <div class="container">
        @if(!empty($hotel->description))
            <div class="bg-white rounded p-4 mb-4" data-reveal>
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <h2 class="mb-2">Giới Thiệu {{ $hotel->name }}</h2>
                        <p class="text-dark mb-0">{{ $hotel->description }}</p>
                    </div>
                    <div class="col-lg-6">
                        <div class="row g-3">
                            <div class="col-6">
                                <img src="{{ asset('hotelier/img/about-1.jpg') }}" alt="Không gian sảnh {{ $hotel->name }}" class="w-100 rounded" style="height: 180px; object-fit: cover;">
                            </div>
                            <div class="col-6">
                                <img src="{{ asset('hotelier/img/about-2.jpg') }}" alt="Tiện ích nghỉ dưỡng {{ $hotel->name }}" class="w-100 rounded" style="height: 180px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3" data-reveal>
            <div>
                <h2 class="mb-1">Danh Sách Hạng Phòng Tại {{ $hotel->name }}</h2>
                <p class="text-muted mb-0">
                    Lưu trú <strong class="text-dark tabular-nums">{{ $nights ?? 1 }} đêm</strong>
                    (<span class="tabular-nums">{{ date('d/m/Y', strtotime($checkin)) }}</span> - <span class="tabular-nums">{{ date('d/m/Y', strtotime($checkout)) }}</span>)
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 p-2 rounded bg-white">
                <label for="groupGuestCountInput" class="small fw-bold text-dark mb-0 ms-2">
                    <i class="fa fa-magic text-primary me-1"></i>Đoàn khách:
                </label>
                <input type="number" id="groupGuestCountInput" class="form-control form-control-sm tabular-nums" value="{{ $person_number ?? 4 }}" min="1" max="30" style="width: 76px; min-height: 36px;">
                <span class="small text-muted">người</span>
                <button type="button" id="btnAutoAllocateRooms" class="btn btn-sm btn-dark py-2 px-3">
                    Gợi Ý Tổ Hợp Phòng Tối Ưu
                </button>
            </div>
        </div>

        <form action="{{ route('booking.index') }}" method="POST" id="hotelMultiRoomForm">
            @csrf
            <input type="hidden" name="checkin" value="{{ $checkin }}">
            <input type="hidden" name="checkout" value="{{ $checkout }}">
            <input type="hidden" id="hotelStayNights" value="{{ $nights ?? 1 }}">
            @foreach(($guestQuery ?? []) as $gKey => $gVal)
                <input type="hidden" name="{{ $gKey }}" value="{{ $gVal }}">
            @endforeach

            <div class="row g-4">
                @foreach($rooms as $idx => $room)
                    @php
                        $fallbackImgs = ['hotelier/img/room-1.jpg', 'hotelier/img/room-2.jpg', 'hotelier/img/room-3.jpg'];
                        $rImg = !empty($room->image) ? asset('images/' . $room->image) : asset($fallbackImgs[$idx % 3]);
                        $avail = (int)($room->available_quantity ?? $room->quantity);
                        $canBook = !empty($room->is_bookable) && $avail > 0;
                    @endphp
                    <div class="col-md-6" data-reveal style="--delay: {{ ($idx % 4) * 75 }}ms">
                        <div class="room-item rounded overflow-hidden h-100 d-flex flex-column justify-content-between bg-white">
                            <div>
                                <div class="position-relative" style="height: 230px; overflow: hidden;">
                                    <a href="{{ route('room.detail', ['id' => $room->id, 'checkin' => $checkin, 'checkout' => $checkout] + ($guestQuery ?? [])) }}">
                                        <img src="{{ $rImg }}" alt="{{ $room->name }}" class="w-100 h-100" style="object-fit: cover;">
                                    </a>
                                    <span class="room-badge-price tabular-nums">
                                        @if(($room->discount_percent ?? 0) > 0 && $room->price > ($room->final_price ?? $room->price))
                                            <span class="text-decoration-line-through me-1">{{ number_format($room->price, 0, ',', '.') }}đ</span>
                                        @endif
                                        {{ number_format($room->final_price ?? $room->price, 0, ',', '.') }} VNĐ / đêm
                                    </span>
                                    @if($canBook)
                                        <span class="room-badge-avail badge-avail-ok tabular-nums">
                                            Còn {{ $avail }}/{{ $room->quantity }} phòng
                                        </span>
                                    @else
                                        <span class="room-badge-avail badge-avail-out">
                                            Hết phòng
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4 pb-2">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary py-1 px-2">{{ optional($room->roomType)->name ?? 'Tiêu chuẩn' }}</span>
                                        <span class="text-muted tabular-nums">Mã: {{ $room->room_code ?: ('RM-' . $room->id) }}</span>
                                    </div>
                                    <h3 class="h5 mb-1">
                                        <a href="{{ route('room.detail', ['id' => $room->id, 'checkin' => $checkin, 'checkout' => $checkout] + ($guestQuery ?? [])) }}" class="text-dark">
                                            {{ $room->name }}
                                        </a>
                                    </h3>
                                    <p class="text-muted mb-0">
                                        Sức chứa: <span class="tabular-nums">{{ $room->number_people }}</span> người lớn + <span class="tabular-nums">{{ $room->max_children ?? 1 }}</span> trẻ em · Diện tích <span class="tabular-nums">{{ $room->area ?? 30 }} m²</span>
                                    </p>
                                </div>
                            </div>

                            <div class="p-4 pt-2">
                                <div class="d-flex flex-wrap justify-content-between align-items-center p-3 rounded" style="background-color: var(--light);">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('room.detail', ['id' => $room->id, 'checkin' => $checkin, 'checkout' => $checkout] + ($guestQuery ?? [])) }}"
                                           class="btn btn-light btn-sm py-2 px-3">
                                            Xem chi tiết
                                        </a>
                                        @if($canBook)
                                            <a href="{{ route('room.booking', ['id' => $room->id, 'checkin' => $checkin, 'checkout' => $checkout] + ($guestQuery ?? [])) }}"
                                               class="btn btn-primary btn-sm py-2 px-3">
                                                Đặt riêng
                                            </a>
                                        @endif
                                    </div>
                                    @if($canBook)
                                        <div class="d-flex align-items-center mt-2 mt-sm-0">
                                            <label class="me-2 fw-bold text-dark mb-0" for="sel_rm_{{ $room->id }}">Đặt gộp:</label>
                                            <select name="select[{{ $room->id }}]" id="sel_rm_{{ $room->id }}"
                                                    class="form-select multi-room-qty-select tabular-nums"
                                                    data-price="{{ (int)($room->final_price ?? $room->price) }}"
                                                    data-capacity="{{ (int)($room->number_people ?? 2) }}"
                                                    data-avail="{{ (int)$avail }}"
                                                    data-name="{{ $room->name }}"
                                                    style="width: 112px;">
                                                <option value="0">0 phòng</option>
                                                @for($i = 1; $i <= $avail; $i++)
                                                    <option value="{{ $i }}">{{ $i }} phòng</option>
                                                @endfor
                                            </select>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white rounded p-4 mt-4 d-flex flex-wrap justify-content-between align-items-center" data-reveal>
                <div>
                    <strong class="d-block text-dark" id="multiRoomSummaryTitle">
                        Chọn số lượng ở từng hạng phòng phía trên để đặt gộp nhiều phòng trong 1 lần thanh toán
                    </strong>
                    <span class="text-muted" id="multiRoomSummarySub">
                        Đã chọn: <strong class="text-primary tabular-nums" id="multiSelectedRoomsCount">0</strong> phòng ·
                        Tạm tính ({{ $nights ?? 1 }} đêm): <strong class="text-primary tabular-nums" id="multiSelectedTotalPrice">0 VNĐ</strong>
                    </span>
                </div>
                <button type="submit" class="btn btn-primary py-2 px-4 mt-2 mt-md-0" id="btnMultiRoomSubmit">
                    <i class="fa fa-layer-group me-2"></i>Đặt Nhiều Phòng Đã Chọn
                </button>
            </div>
        </form>

        {{-- Tiện Ích Chung & Chính Sách Lưu Trú Của Khách Sạn --}}
        <div class="row g-4 mt-2">
            <div class="col-lg-6" data-reveal>
                <div class="bg-white rounded p-4 h-100">
                    <h2 class="h5 mb-3"><i class="fa fa-concierge-bell text-primary me-2"></i>Tiện Nghi &amp; Dịch Vụ Nổi Bật</h2>
                    <div class="d-flex flex-wrap gap-2">
                        @if(isset($facilities) && count($facilities) > 0)
                            @foreach($facilities as $fac)
                                <span class="facility-pill py-2 px-3"><i class="fa fa-check text-primary me-2"></i>{{ $fac->name }}</span>
                            @endforeach
                        @else
                            <span class="facility-pill py-2 px-3">Hồ bơi vô cực</span>
                            <span class="facility-pill py-2 px-3">Wi-Fi tốc độ cao</span>
                            <span class="facility-pill py-2 px-3">Nhà hàng &amp; Sky Bar</span>
                            <span class="facility-pill py-2 px-3">Hỗ trợ 24/7</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-reveal style="--delay: 80ms;">
                <div class="bg-white rounded p-4 h-100">
                    <h2 class="h5 mb-3"><i class="fa fa-clipboard-list text-primary me-2"></i>Chính Sách Lưu Trú &amp; Quy Định Chung</h2>
                    <div class="row g-2 small">
                        <div class="col-sm-6">
                            <div class="p-2 rounded" style="background-color: var(--light);">
                                <strong class="d-block text-dark"><i class="fa fa-clock text-primary me-1"></i>Giờ Nhận Phòng (Check-in)</strong>
                                <span class="tabular-nums">Từ 14:00 chiều hàng ngày</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-2 rounded" style="background-color: var(--light);">
                                <strong class="d-block text-dark"><i class="fa fa-sign-out-alt text-primary me-1"></i>Giờ Trả Phòng (Check-out)</strong>
                                <span class="tabular-nums">Trước 12:00 trưa hàng ngày</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-2 rounded" style="background-color: var(--light);">
                                <strong class="d-block text-dark"><i class="fa fa-child text-primary me-1"></i>Chính Sách Trẻ Em</strong>
                                <span>Miễn phí trẻ em dưới 6 tuổi ngủ chung giường</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-2 rounded" style="background-color: var(--light);">
                                <strong class="d-block text-dark"><i class="fa fa-undo text-primary me-1"></i>Chính Sách Hủy Phòng</strong>
                                <span>Miễn phí hủy trước 24h so với giờ Check-in</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Đánh Giá Của Khách Hàng Về Khách Sạn --}}
        @php
            $hotelRevItems = isset($star_ratings) ? collect(method_exists($star_ratings, 'items') ? $star_ratings->items() : $star_ratings) : collect();
            $hotelRevTotal = isset($totalApprovedReviewsCount) ? (int)$totalApprovedReviewsCount : (isset($star_ratings) && method_exists($star_ratings, 'total') ? $star_ratings->total() : $hotelRevItems->count());
            $hotelAvgScore = isset($hotelAvgScore) ? (float)$hotelAvgScore : ($hotelRevItems->count() > 0 ? round($hotelRevItems->avg(function ($r) { return (float)($r->rating ?? ($r->level ?? 5)); }), 1) : 5.0);
        @endphp
        <div class="bg-white rounded p-4 mt-4" data-reveal>
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h2 class="h5 mb-1"><i class="fa fa-comments text-primary me-2"></i>Đánh Giá Thực Tế Từ Khách Lưu Trú</h2>
                    <span class="badge bg-primary text-dark py-1 px-2 tabular-nums">
                        <i class="fa fa-star me-1"></i>{{ number_format($hotelAvgScore, 1) }} / 5.0 ({{ $hotelRevTotal }} nhận xét)
                    </span>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Lọc đánh giá theo sao">
                    <button type="button" class="btn btn-primary js-hotel-review-filter" data-star="all">Tất cả</button>
                    <button type="button" class="btn btn-outline-secondary js-hotel-review-filter" data-star="5">5 Sao</button>
                    <button type="button" class="btn btn-outline-secondary js-hotel-review-filter" data-star="4">4 Sao</button>
                    <button type="button" class="btn btn-outline-secondary js-hotel-review-filter" data-star="low">1–3 Sao</button>
                </div>
            </div>
            @if(isset($star_ratings) && count($star_ratings) > 0)
                <div class="row g-3" id="hotelReviewsList">
                    @foreach($star_ratings as $rev)
                        @php $revStarVal = (int)($rev->rating ?? ($rev->level ?? 5)); @endphp
                        <div class="col-md-6 js-hotel-review-item" data-star="{{ $revStarVal }}">
                            <div class="p-3 rounded h-100 d-flex flex-column justify-content-between" style="background-color: var(--light);">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong class="text-dark">{{ optional($rev->guest)->name ?? (optional($rev->guest)->user_name ?? 'Khách lưu trú xác thực') }}</strong>
                                        <span class="text-primary tabular-nums">
                                            @for($s = 1; $s <= 5; $s++)
                                                <i class="fa fa-star {{ $s <= $revStarVal ? 'text-primary' : 'text-muted' }}"></i>
                                            @endfor
                                        </span>
                                    </div>
                                    <p class="small text-body mb-2">{{ $rev->description ?: $rev->comment }}</p>
                                    @if(!empty($rev->admin_reply))
                                        <div class="p-2 mb-2 rounded small" style="background-color: var(--surface);">
                                            <strong class="text-dark"><i class="fa fa-reply text-primary me-1"></i>Phản hồi từ Khách sạn:</strong>
                                            <span class="text-muted">{{ $rev->admin_reply }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="d-flex flex-wrap justify-content-between align-items-center small text-muted pt-1">
                                    @if(optional($rev->room)->name)
                                        <span><i class="fa fa-bed me-1"></i>{{ $rev->room->name }}</span>
                                    @else
                                        <span><i class="fa fa-check-circle text-primary me-1"></i>Lưu trú xác thực</span>
                                    @endif
                                    <span class="tabular-nums">{{ $rev->created_at ? date('d/m/Y', strtotime($rev->created_at)) : '' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div id="hotelReviewsEmptyFilterNotice" class="p-3 rounded text-center text-muted small d-none mt-2" style="background-color: var(--light);">
                    Chưa có nhận xét nào ở mức sao này.
                </div>
                @if(method_exists($star_ratings, 'hasPages') && $star_ratings->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $star_ratings->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <p class="text-muted mb-0">Khách sạn đang cập nhật các đánh giá mới nhất từ khách hàng vừa hoàn tất kỳ nghỉ.</p>
            @endif
        </div>
    </div>
</section>

{{-- Thanh Tóm Tắt Đặt Gộp Nổi Cố Định Dưới Đáy (Sticky Bottom Multi-Room Bar) --}}
<div id="stickyMultiRoomBar" class="position-fixed bottom-0 start-0 end-0 bg-dark text-white py-3 px-4 d-none no-print" style="z-index: 1045; border-top: 2px solid #FEA116;">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge bg-primary text-dark me-2">Đặt gộp đoàn</span>
            <span>Đã chọn <strong class="text-primary tabular-nums" id="stickyMultiCount">0</strong> phòng · Tổng tạm tính ({{ $nights ?? 1 }} đêm): <strong class="text-primary fs-5 tabular-nums" id="stickyMultiTotal">0 VNĐ</strong></span>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-light py-2 px-3" id="btnResetMultiSelection">Chọn lại</button>
            <button type="button" class="btn btn-sm btn-primary py-2 px-4 fw-bold" id="btnStickyMultiSubmit">
                <i class="fa fa-check-circle me-1"></i>Tiếp Tục Đặt Các Phòng Đã Chọn
            </button>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    (function () {
        var formEl = document.getElementById('hotelMultiRoomForm');
        var selects = document.querySelectorAll('.multi-room-qty-select');
        var nights = Math.max(1, parseInt((document.getElementById('hotelStayNights') || {}).value || '1', 10));
        var countEl = document.getElementById('multiSelectedRoomsCount');
        var totalEl = document.getElementById('multiSelectedTotalPrice');
        var btnSubmit = document.getElementById('btnMultiRoomSubmit');
        var btnAutoAllocate = document.getElementById('btnAutoAllocateRooms');
        var guestCountInput = document.getElementById('groupGuestCountInput');

        function formatVnd(amount) {
            return new Intl.NumberFormat('vi-VN').format(Math.round(amount || 0)) + ' VNĐ';
        }

        function recalcMultiSelection() {
            var totalRooms = 0;
            var totalPrice = 0;
            var totalCap = 0;
            selects.forEach(function (sel) {
                var qty = parseInt(sel.value || '0', 10);
                var price = parseInt(sel.getAttribute('data-price') || '0', 10);
                var cap = parseInt(sel.getAttribute('data-capacity') || '2', 10);
                if (qty > 0) {
                    totalRooms += qty;
                    totalPrice += qty * price * nights;
                    totalCap += qty * cap;
                }
            });
            if (countEl) countEl.textContent = totalRooms + (totalCap > 0 ? ' (đủ cho ' + totalCap + ' người lớn)' : '');
            if (totalEl) totalEl.textContent = formatVnd(totalPrice);
            if (btnSubmit) {
                if (totalRooms > 0) {
                    btnSubmit.innerHTML = '<i class="fa fa-check-circle me-2"></i>Đặt Gộp ' + totalRooms + ' Phòng (' + formatVnd(totalPrice) + ')';
                } else {
                    btnSubmit.innerHTML = '<i class="fa fa-layer-group me-2"></i>Đặt Nhiều Phòng Đã Chọn';
                }
            }
            var stickyBar = document.getElementById('stickyMultiRoomBar');
            var stickyCount = document.getElementById('stickyMultiCount');
            var stickyTotal = document.getElementById('stickyMultiTotal');
            if (stickyBar) {
                if (totalRooms > 0) {
                    stickyBar.classList.remove('d-none');
                    if (stickyCount) stickyCount.textContent = totalRooms + ' (đủ ' + totalCap + ' khách)';
                    if (stickyTotal) stickyTotal.textContent = formatVnd(totalPrice);
                } else {
                    stickyBar.classList.add('d-none');
                }
            }
            return totalRooms;
        }

        var btnStickySubmit = document.getElementById('btnStickyMultiSubmit');
        var btnResetMulti = document.getElementById('btnResetMultiSelection');
        if (btnStickySubmit && formEl) {
            btnStickySubmit.addEventListener('click', function () {
                formEl.submit();
            });
        }
        if (btnResetMulti) {
            btnResetMulti.addEventListener('click', function () {
                selects.forEach(function (sel) { sel.value = '0'; });
                recalcMultiSelection();
            });
        }

        // Tự động ràng buộc ngày trả phòng > ngày nhận phòng ngay khi chọn
        var htCheckin = document.getElementById('ht_checkin');
        var htCheckout = document.getElementById('ht_checkout');
        if (htCheckin && htCheckout) {
            htCheckin.addEventListener('change', function () {
                if (!this.value) return;
                var d = new Date(this.value);
                d.setDate(d.getDate() + 1);
                var nextStr = d.toISOString().split('T')[0];
                htCheckout.min = nextStr;
                if (htCheckout.value <= this.value) {
                    htCheckout.value = nextStr;
                }
            });
        }

        // Bộ lọc đánh giá khách sạn theo số sao
        document.querySelectorAll('.js-hotel-review-filter').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetStar = this.getAttribute('data-star');
                document.querySelectorAll('.js-hotel-review-filter').forEach(function (b) {
                    b.className = 'btn btn-outline-secondary js-hotel-review-filter';
                });
                this.className = 'btn btn-primary js-hotel-review-filter';
                var visibleCount = 0;
                document.querySelectorAll('.js-hotel-review-item').forEach(function (item) {
                    var st = parseInt(item.getAttribute('data-star') || '5', 10);
                    var matched = (targetStar === 'all')
                        || (targetStar === 'low' && st <= 3)
                        || (String(st) === String(targetStar));
                    if (matched) {
                        item.classList.remove('d-none');
                        visibleCount++;
                    } else {
                        item.classList.add('d-none');
                    }
                });
                var emptyNotice = document.getElementById('hotelReviewsEmptyFilterNotice');
                if (emptyNotice) {
                    if (visibleCount === 0) emptyNotice.classList.remove('d-none');
                    else emptyNotice.classList.add('d-none');
                }
            });
        });

        selects.forEach(function (sel) {
            sel.addEventListener('change', recalcMultiSelection);
        });

        // Tự động phân bổ tổ hợp phòng tối ưu chi phí theo số lượng khách của đoàn
        if (btnAutoAllocate && guestCountInput) {
            btnAutoAllocate.addEventListener('click', function () {
                var targetGuests = Math.max(1, parseInt(guestCountInput.value || '2', 10));
                var candidates = [];
                selects.forEach(function (sel) {
                    sel.value = '0';
                    var price = parseInt(sel.getAttribute('data-price') || '0', 10);
                    var cap = Math.max(1, parseInt(sel.getAttribute('data-capacity') || '2', 10));
                    var avail = parseInt(sel.getAttribute('data-avail') || '0', 10);
                    if (avail > 0) {
                        candidates.push({
                            el: sel,
                            price: price,
                            cap: cap,
                            avail: avail,
                            costPerGuest: price / cap
                        });
                    }
                });

                candidates.sort(function (a, b) {
                    return a.costPerGuest - b.costPerGuest;
                });

                var remaining = targetGuests;
                candidates.forEach(function (item) {
                    if (remaining <= 0) return;
                    var needed = Math.ceil(remaining / item.cap);
                    var assign = Math.min(item.avail, needed);
                    if (assign > 0) {
                        item.el.value = String(assign);
                        remaining -= assign * item.cap;
                    }
                });

                var allocatedRooms = recalcMultiSelection();
                if (allocatedRooms > 0 && window.showHallmarkToast) {
                    window.showHallmarkToast('Đã tự động phân bổ ' + allocatedRooms + ' phòng tối ưu chi phí cho đoàn ' + targetGuests + ' khách!');
                }
            });
        }

        // Chặn submit sớm ngay trên client nếu khách chưa chọn phòng nào
        if (formEl) {
            formEl.addEventListener('submit', function (e) {
                var selectedCount = recalcMultiSelection();
                if (selectedCount <= 0) {
                    e.preventDefault();
                    if (window.showHallmarkToast) {
                        window.showHallmarkToast('Vui lòng chọn số lượng ít nhất 1 phòng hoặc bấm "Gợi Ý Tổ Hợp Phòng Tối Ưu"!');
                    }
                    if (selects.length > 0) {
                        selects[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                        selects[0].focus();
                    }
                }
            });
        }
    })();
</script>
@endsection
