@extends('frontend.layouts.app')

@section('title', $room->name . ' - Thông tin chi tiết hạng phòng')

@section('content')
@php
    $mainImg = !empty($room->image) ? asset('images/' . $room->image) : asset('hotelier/img/room-1.jpg');
    $galleryList = [];
    if (!empty($room->gallery_images)) {
        $decoded = is_array($room->gallery_images) ? $room->gallery_images : json_decode($room->gallery_images, true);
        if (is_array($decoded)) {
            $galleryList = $decoded;
        }
    }
    if (empty($galleryList)) {
        $galleryList = ['hotel-resto-1.jpg', 'hotel-resto-2.jpg', 'hotel-resto-3.jpg', 'room-1.jpg'];
    }
    $isRoomBookable = ($availableQty ?? 0) > 0 && ($room->availability_status ?? 'available') === 'available';
    $displayUnitPrice = (int)($room->final_price ?? $room->price);
@endphp

<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ $mainImg }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="text-white mb-3">{{ $room->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    @if($room->hotel)
                        <li class="breadcrumb-item"><a href="{{ route('hotel.index', $room->hotel->id) }}">{{ $room->hotel->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item text-white active" aria-current="page">{{ optional($room->roomType)->name ?? 'Chi tiết phòng' }} ({{ $room->room_code ?: ('RM-' . str_pad($room->id, 3, '0', STR_PAD_LEFT)) }})</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<div class="container-fluid booking pb-4">
    <div class="container">
        <div class="bg-white rounded p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="badge bg-primary py-2 px-3">{{ optional($room->roomType)->name ?? 'Hạng Phòng Tiêu Chuẩn' }}</span>
                <span class="text-dark tabular-nums"><i class="fa fa-expand-arrows-alt text-primary me-1"></i>Diện tích: <strong>{{ $room->area ?? 32 }} m²</strong></span>
                <span class="text-dark tabular-nums"><i class="fa fa-users text-primary me-1"></i>Sức chứa: <strong>{{ $room->number_people ?? 2 }} NL + {{ $room->max_children ?? 1 }} TE</strong></span>
                <span class="text-primary fw-bold tabular-nums">
                    <i class="fa fa-tag me-1"></i>
                    @if(($room->discount_percent ?? 0) > 0 && $room->price > $displayUnitPrice)
                        <span class="text-muted text-decoration-line-through me-1">{{ number_format($room->price, 0, ',', '.') }}đ</span>
                    @endif
                    {{ number_format($displayUnitPrice, 0, ',', '.') }} VNĐ / đêm
                </span>
            </div>
            <a href="{{ route('room.booking', ['id' => $room->id, 'checkin' => $checkin, 'checkout' => $checkout] + ($guestQuery ?? [])) }}"
               class="btn btn-primary py-2 px-4">
                Đặt Phòng Này Ngay<i class="fa fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</div>

<section class="py-4">
    <div class="container">
        {{-- Hallmark Concierge 4-Step Booking Progress Bar --}}
        <div class="booking-stepper mb-4">
            <div class="booking-step-item active">
                <span class="step-num">1</span>
                <span>Xem Chi Tiết &amp; Lịch Trống</span>
            </div>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <a href="{{ route('room.booking', ['id' => $room->id, 'checkin' => $checkin, 'checkout' => $checkout] + ($guestQuery ?? [])) }}" class="booking-step-item text-decoration-none">
                <span class="step-num">2</span>
                <span>Điền Thông Tin &amp; Mã Ưu Đãi</span>
            </a>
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

        <div class="row g-4">
            {{-- Cột Trái (8 cột): Thông Tin Chi Tiết Phòng, Thư Viện Ảnh, Tiện Nghi, Lịch Trống & Đánh Giá --}}
            <div class="col-lg-8">
                <div class="bg-white rounded overflow-hidden mb-4" data-reveal>
                    {{-- Ảnh đại diện & Bộ sưu tập hình ảnh --}}
                    <div class="position-relative" style="height: 400px; overflow: hidden;">
                        <img id="roomHeroPreviewImg" src="{{ $mainImg }}" alt="{{ $room->name }}"
                             width="900" height="520"
                             style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;"
                             onclick="window.openRoomLightbox && window.openRoomLightbox(0);">
                        <span class="room-badge-price tabular-nums">
                            @if(($room->discount_percent ?? 0) > 0 && $room->price > $displayUnitPrice)
                                <span class="text-decoration-line-through me-1">{{ number_format($room->price, 0, ',', '.') }}đ</span>
                            @endif
                            {{ number_format($displayUnitPrice, 0, ',', '.') }} VNĐ / đêm
                        </span>
                        <button type="button" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 m-3 py-1 px-3"
                                onclick="window.openRoomLightbox && window.openRoomLightbox(0);">
                            <i class="fa fa-search-plus me-1 text-primary"></i>Phóng to bộ ảnh ({{ count(array_slice($galleryList, 0, 4)) }} ảnh)
                        </button>
                        @if($isRoomBookable)
                            <span class="room-badge-avail badge-avail-ok tabular-nums">
                                Đang trống {{ $availableQty }}/{{ $room->quantity }} phòng
                            </span>
                        @else
                            <span class="room-badge-avail badge-avail-out">
                                Hết phòng trong khoảng ngày chọn
                            </span>
                        @endif
                    </div>

                    {{-- Thumbnail bộ sưu tập ảnh (Interactive click-to-preview + Double-click Lightbox) --}}
                    <div class="p-3" style="background-color: var(--light);">
                        <div class="row g-2">
                            @foreach(array_slice($galleryList, 0, 4) as $idx => $gImg)
                                @php
                                    $thumbUrl = asset('images/' . $gImg);
                                @endphp
                                <div class="col-6 col-sm-3">
                                    <div class="gallery-thumb-item {{ $idx === 0 ? 'active-thumb' : '' }}"
                                         data-img-src="{{ $thumbUrl }}"
                                         data-img-index="{{ $idx }}"
                                         style="height: 120px; cursor: pointer;"
                                         onclick="window.selectGalleryThumb && window.selectGalleryThumb({{ $idx }}, '{{ $thumbUrl }}', this);"
                                         title="Nhấn để đổi ảnh, nhấn vào nút Phóng to để xem toàn màn hình">
                                        <img src="{{ $thumbUrl }}" alt="Không gian phòng {{ $idx + 1 }}" width="320" height="200" style="width: 100%; height: 120px; object-fit: cover;">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="badge bg-primary me-2 py-1 px-2">{{ optional($room->roomType)->name ?? 'Hạng Phòng Tiêu Chuẩn' }}</span>
                                <span class="badge bg-light text-dark tabular-nums py-1 px-2">Mã phòng: {{ $room->room_code ?: ('RM-' . str_pad($room->id, 3, '0', STR_PAD_LEFT)) }}</span>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                @if(($room->availability_status ?? 'available') === 'available')
                                    <span class="badge bg-primary py-1 px-2">Đang hoạt động</span>
                                @elseif($room->availability_status === 'maintenance')
                                    <span class="badge bg-warning py-1 px-2">Đang bảo trì</span>
                                @else
                                    <span class="badge bg-secondary py-1 px-2">Tạm ngưng</span>
                                @endif
                            </div>
                        </div>

                        {{-- Thông số kỹ thuật phòng --}}
                        <div class="row text-center p-3 mb-4 mx-0 rounded" style="background-color: var(--light);">
                            <div class="col-6 col-sm-3 mb-2 mb-sm-0">
                                <span class="text-muted d-block">Diện tích</span>
                                <strong class="tabular-nums">{{ $room->area ?? 32 }} m²</strong>
                            </div>
                            <div class="col-6 col-sm-3 mb-2 mb-sm-0">
                                <span class="text-muted d-block">Sức chứa / phòng</span>
                                <strong class="tabular-nums">{{ $room->number_people ?? 2 }} NL + {{ $room->max_children ?? 1 }} TE</strong>
                            </div>
                            <div class="col-6 col-sm-3">
                                <span class="text-muted d-block">Tổng số phòng</span>
                                <strong class="tabular-nums">{{ $room->quantity }} phòng</strong>
                            </div>
                            <div class="col-6 col-sm-3">
                                <span class="text-muted d-block">Giá mỗi đêm</span>
                                <strong class="text-primary tabular-nums">{{ number_format($displayUnitPrice, 0, ',', '.') }}đ</strong>
                            </div>
                        </div>

                        {{-- Mô tả chi tiết --}}
                        <h2 class="h5 mb-2">Mô Tả Chi Tiết Hạng Phòng</h2>
                        <p class="text-dark mb-4">
                            {{ $room->description ?: 'Phòng nghỉ được thiết kế sang trọng, đầy đủ ánh sáng tự nhiên, trang bị nội thất tiêu chuẩn quốc tế, mang lại trải nghiệm lưu trú thoải mái cho cả chuyến công tác và kỳ nghỉ gia đình.' }}
                        </p>

                        {{-- Tiện nghi phòng --}}
                        <h2 class="h5 mb-3">Tiện Nghi Đi Kèm</h2>
                        <div class="row g-2 mb-4">
                            @php
                                $detailFacList = ($room->facilities && count($room->facilities) > 0) ? $room->facilities : ($room->facility_objects ?? collect());
                            @endphp
                            @if($detailFacList && count($detailFacList) > 0)
                                @foreach($detailFacList as $fac)
                                    <div class="col-sm-6 col-md-4">
                                        <div class="p-2 rounded" style="background-color: var(--light);">
                                            <i class="fa fa-check text-primary me-2"></i><strong class="text-dark">{{ $fac->name }}</strong>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12 text-muted">Trang bị đầy đủ Wifi tốc độ cao, Điều hòa 2 chiều, Tivi Smart 4K, Phòng tắm riêng.</div>
                            @endif
                        </div>

                        {{-- Lịch Phòng Còn Trống Trực Quan (21 ngày tới) --}}
                        <h2 class="h5 mb-2">Lịch Phòng Trống (21 Ngày Tới)</h2>
                        <p class="text-muted mb-3">
                            <span class="badge bg-primary me-2">Còn trống</span>
                            <span class="badge bg-danger text-white me-2">Kín lịch</span>
                            <span id="calendarSelectionHint">Nhấn lần 1 chọn ngày Nhận phòng, nhấn lần 2 chọn ngày Trả phòng.</span>
                        </p>
                        <div class="row g-2 p-2 rounded" style="background-color: var(--light);">
                            @if(isset($availabilityCalendar))
                                @foreach($availabilityCalendar as $dayItem)
                                    <div class="col-4 col-sm-3 col-md-2">
                                        <div class="calendar-cell {{ $dayItem['is_available'] ? 'available' : 'full' }}"
                                             data-date="{{ $dayItem['date'] }}"
                                             data-available="{{ $dayItem['is_available'] ? '1' : '0' }}"
                                             onclick="window.selectCalendarDateRange && window.selectCalendarDateRange(this);">
                                            <span class="d-block fw-bold tabular-nums">{{ $dayItem['label'] }}</span>
                                            <span class="d-block tabular-nums">
                                                @if($dayItem['is_available'])
                                                    Trống {{ $dayItem['available'] }}/{{ $dayItem['total'] }}
                                                @else
                                                    Hết phòng
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Đánh giá của khách hàng & Biểu đồ phân bổ số sao --}}
                <div id="reviews" class="bg-white rounded p-4" data-reveal>
                    @php
                        $revCollection = isset($reviews) ? collect($reviews) : collect();
                        $revTotal = $revCollection->count();
                        $avgScore = $revTotal > 0 ? round($revCollection->avg(function ($r) { return (float)($r->rating ?? 5); }), 1) : 5.0;
                    @endphp
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">
                            Đánh Giá Từ Khách Đã Lưu Trú ({{ $revTotal }})
                        </h2>
                        <span class="badge bg-primary text-dark py-2 px-3 tabular-nums">
                            <i class="fa fa-star me-1"></i>{{ number_format($avgScore, 1) }} / 5.0 — Xuất sắc
                        </span>
                    </div>

                    @if($revTotal > 0)
                        <div class="p-3 mb-4 rounded" style="background-color: var(--light);">
                            <div class="row align-items-center g-3">
                                <div class="col-sm-4 text-center">
                                    <div class="display-6 fw-bold text-dark tabular-nums">{{ number_format($avgScore, 1) }}</div>
                                    <div class="mb-1">
                                        @for($st = 1; $st <= 5; $st++)
                                            <i class="fa fa-star {{ $st <= round($avgScore) ? 'text-primary' : 'text-muted' }}"></i>
                                        @endfor
                                    </div>
                                    <small class="text-muted tabular-nums">Dựa trên {{ $revTotal }} nhận xét xác thực</small>
                                </div>
                                <div class="col-sm-8">
                                    @for($starLevel = 5; $starLevel >= 1; $starLevel--)
                                        @php
                                            $starCnt = $revCollection->filter(function ($r) use ($starLevel) {
                                                return (int)($r->rating ?? 5) === $starLevel;
                                            })->count();
                                            $starPct = $revTotal > 0 ? round(($starCnt / $revTotal) * 100) : 0;
                                        @endphp
                                        <div class="d-flex align-items-center mb-1 small tabular-nums">
                                            <span style="width: 52px;">{{ $starLevel }} sao</span>
                                            <div class="progress flex-grow-1 mx-2" style="height: 8px; background-color: #E2E8F0;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $starPct }}%;"></div>
                                            </div>
                                            <span class="text-muted text-end" style="width: 36px;">{{ $starCnt }}</span>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        @foreach($reviews as $rev)
                            <div class="p-3 mb-3 rounded" style="background-color: var(--light);">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong>{{ optional($rev->guest)->name ?? (optional($rev->guest)->user_name ?? 'Khách hàng xác thực') }}</strong>
                                    <span class="text-primary fw-bold tabular-nums">
                                        {{ $rev->rating ?? 5 }}/5 sao
                                    </span>
                                </div>
                                <p class="mb-1 text-dark">{{ $rev->description ?: $rev->comment }}</p>
                                @if(!empty($rev->admin_reply))
                                    <div class="p-2 mt-2 mb-1 rounded small" style="background-color: var(--surface);">
                                        <strong class="text-dark"><i class="fa fa-reply text-primary me-1"></i>Phản hồi từ Khách sạn:</strong>
                                        <span class="text-muted">{{ $rev->admin_reply }}</span>
                                    </div>
                                @endif
                                <span class="text-muted small tabular-nums">{{ $rev->created_at ? date('d/m/Y H:i', strtotime($rev->created_at)) : '' }}</span>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted mb-0">Chưa có đánh giá nào cho hạng phòng này. Quý khách có thể gửi đánh giá sau khi hoàn tất kỳ lưu trú (Check-out).</p>
                    @endif
                </div>
            </div>

            {{-- Cột Phải (4 cột): Hộp Kiểm Tra Nhanh & Chuyển Sang Trang Đặt Phòng Riêng --}}
            <div class="col-lg-4" data-reveal style="--delay: 90ms">
                <div class="bg-white rounded overflow-hidden sticky-top" style="top: 24px;">
                    <div class="p-4 bg-dark text-white">
                        <h2 class="h5 mb-1 text-white">Kiểm Tra &amp; Đặt Phòng</h2>
                        <p class="text-white mb-0">Chọn ngày lưu trú để chuyển sang form đặt phòng</p>
                    </div>

                    <div class="p-4">
                        <form action="{{ route('room.booking', $room->id) }}" method="GET" id="quickCheckRoomForm">
                            <input type="hidden" id="qf_room_id" value="{{ $room->id }}">
                            <input type="hidden" name="adult_number" value="{{ $adultNumber ?? 2 }}">
                            <input type="hidden" name="children_number" value="{{ $childrenNumber ?? 0 }}">

                            <div class="mb-3">
                                <label class="form-label fw-bold" for="qf_checkin">Ngày nhận phòng</label>
                                <input type="date" name="checkin" id="qf_checkin" class="form-control"
                                       value="{{ $checkin ?? date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold" for="qf_checkout">Ngày trả phòng</label>
                                <input type="date" name="checkout" id="qf_checkout" class="form-control"
                                       value="{{ $checkout ?? date('Y-m-d', strtotime('+1 day')) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold" for="qf_quantity">Số lượng phòng cần đặt</label>
                                <input type="number" name="quantity" id="qf_quantity" class="form-control tabular-nums"
                                       value="{{ $roomNumber ?? 1 }}" min="1" max="{{ max(1, $availableQty ?? $room->quantity) }}" required>
                            </div>

                            {{-- Bảng tóm tắt chi phí tạm tính minh bạch --}}
                            <div class="p-3 mb-4 rounded" style="background-color: var(--light);">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Đơn giá mỗi đêm:</span>
                                    <strong class="tabular-nums" id="qfBasePriceLabel" data-price="{{ $displayUnitPrice }}">{{ number_format($displayUnitPrice, 0, ',', '.') }} VNĐ</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Công thức tính:</span>
                                    <small class="text-dark fw-bold tabular-nums" id="qfPriceFormula">
                                        {{ number_format($displayUnitPrice, 0, ',', '.') }}đ × {{ $nights ?? 1 }} đêm × {{ $roomNumber ?? 1 }} phòng
                                    </small>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Số đêm lưu trú:</span>
                                    <strong class="tabular-nums" id="qfSummaryNights">{{ $nights ?? 1 }} đêm</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2">
                                    <strong class="text-dark">Tạm tính:</strong>
                                    <span class="h5 text-primary fw-bold tabular-nums mb-0" id="qfSummarySubtotal">
                                        {{ number_format($displayUnitPrice * ($nights ?? 1) * ($roomNumber ?? 1), 0, ',', '.') }} VNĐ
                                    </span>
                                </div>
                                <div id="qfBestCouponBox" class="mt-2 p-2 rounded d-flex justify-content-between align-items-center small" style="background-color: #FFFFFF;">
                                    <span class="text-muted" id="qfBestCouponLabel">
                                        <i class="fa fa-gift text-primary me-1"></i>Sau ưu đãi tự động:
                                    </span>
                                    <strong class="text-success tabular-nums" id="qfSummaryAfterCoupon">
                                        {{ number_format(round($displayUnitPrice * ($nights ?? 1) * ($roomNumber ?? 1) * 0.9), 0, ',', '.') }} VNĐ
                                    </strong>
                                </div>
                                <div class="mt-2 pt-2 small text-success">
                                    <i class="fa fa-check-circle me-1"></i><span id="qfFreeCancelDeadline">Hủy miễn phí trước 14:00 ngày {{ date('d/m/Y', strtotime(($checkin ?? date('Y-m-d')) . ' -1 day')) }}</span>
                                </div>
                            </div>

                            @if($isRoomBookable)
                                <button type="submit" class="btn btn-primary w-100 py-3 mb-3" id="btnProceedToBooking">
                                    Tiến Hành Đặt Phòng Này<i class="fa fa-arrow-right ms-2"></i>
                                </button>
                            @else
                                <button type="button" class="btn btn-secondary w-100 py-3 mb-3" id="btnProceedToBooking" disabled>
                                    Hết phòng trong ngày đã chọn
                                </button>
                            @endif

                            @if($room->hotel)
                                <a href="{{ route('hotel.index', $room->hotel->id) }}" class="btn btn-dark w-100 py-2">
                                    Xem Tất Cả Phòng Tại {{ $room->hotel->name }}
                                </a>
                            @endif

                            {{-- Hộp gợi ý phòng trống thay thế thông minh khi ngày chọn hết chỗ --}}
                            <div id="qfAlternativeBox" class="mt-3 p-3 rounded d-none" style="background-color: var(--light);">
                                <strong class="d-block text-primary mb-2">
                                    Gợi ý phòng còn trống trong ngày bạn chọn:
                                </strong>
                                <div id="qfAlternativeList"></div>
                            </div>
                        </form>

                        <div class="mt-4 pt-3">
                            <h3 class="h6 mb-2">Chính Sách Lưu Trú</h3>
                            <ul class="list-unstyled text-muted mb-0">
                                <li class="mb-1"><i class="fa fa-clock text-primary me-2"></i>Nhận phòng: từ 14:00 · Trả phòng: trước 12:00</li>
                                <li class="mb-1"><i class="fa fa-shield-alt text-primary me-2"></i>Hủy phòng miễn phí trước 24 giờ</li>
                                <li><i class="fa fa-tag text-primary me-2"></i>Áp dụng mã ưu đãi ở bước đặt phòng tiếp theo</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Các phòng cùng khách sạn --}}
        @if(isset($relatedRooms) && count($relatedRooms) > 0)
            <div class="mt-5" data-reveal>
                <h2 class="mb-4">Hạng Phòng Khác Cùng Khách Sạn</h2>
                <div class="row g-4">
                    @foreach($relatedRooms as $idx => $relRoom)
                        @php
                            $relImg = !empty($relRoom->image) ? asset('images/' . $relRoom->image) : asset('hotelier/img/room-' . (($idx % 3) + 1) . '.jpg');
                        @endphp
                        <div class="col-md-4" data-reveal style="--delay: {{ $idx * 80 }}ms">
                            <div class="room-item rounded overflow-hidden h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="position-relative">
                                        <a href="{{ route('room.detail', $relRoom->id) }}" class="d-block">
                                            <img src="{{ $relImg }}" alt="{{ $relRoom->name }}" class="img-fluid w-100" style="height: 220px; object-fit: cover;" loading="lazy">
                                        </a>
                                        <span class="room-badge-price tabular-nums">
                                            @if(($relRoom->discount_percent ?? 0) > 0 && $relRoom->price > ($relRoom->final_price ?? $relRoom->price))
                                                <span class="text-decoration-line-through me-1">{{ number_format($relRoom->price, 0, ',', '.') }}đ</span>
                                            @endif
                                            {{ number_format($relRoom->final_price ?? $relRoom->price, 0, ',', '.') }} VNĐ/đêm
                                        </span>
                                    </div>
                                    <div class="p-4 pb-2">
                                        <h3 class="h5 mb-1"><a href="{{ route('room.detail', $relRoom->id) }}" class="text-dark">{{ $relRoom->name }}</a></h3>
                                        <p class="text-muted tabular-nums mb-2">Sức chứa: {{ $relRoom->number_people }} người — {{ $relRoom->area ?? 30 }} m²</p>
                                    </div>
                                </div>
                                <div class="p-4 pt-2 d-flex justify-content-between">
                                    <a href="{{ route('room.detail', $relRoom->id) }}" class="btn btn-sm btn-primary py-2 px-3">Xem Chi Tiết</a>
                                    <a href="{{ route('room.booking', ['id' => $relRoom->id, 'checkin' => $checkin, 'checkout' => $checkout] + ($guestQuery ?? [])) }}" class="btn btn-sm btn-dark py-2 px-3">Đặt Ngay</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- Modal Phóng To Bộ Sưu Tập Ảnh Phòng (Lightbox Gallery Modal) --}}
<div class="modal fade" id="roomLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark text-white border-0">
            <div class="modal-header border-secondary py-2">
                <h3 class="h6 modal-title text-white mb-0">
                    <i class="fa fa-images text-primary me-2"></i>{{ $room->name }} — Ảnh <span id="lightboxCounter" class="tabular-nums">1/4</span>
                </h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 position-relative text-center bg-black">
                <img id="lightboxMainImg" src="{{ $mainImg }}" alt="{{ $room->name }}" class="img-fluid" style="max-height: 72vh; object-fit: contain;">
                <button type="button" class="btn btn-dark position-absolute top-50 start-0 translate-middle-y ms-2 rounded-circle"
                        onclick="window.stepRoomLightbox && window.stepRoomLightbox(-1);" aria-label="Ảnh trước">
                    <i class="fa fa-chevron-left"></i>
                </button>
                <button type="button" class="btn btn-dark position-absolute top-50 end-0 translate-middle-y me-2 rounded-circle"
                        onclick="window.stepRoomLightbox && window.stepRoomLightbox(1);" aria-label="Ảnh tiếp">
                    <i class="fa fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    (function () {
        var roomId = document.getElementById('qf_room_id').value;
        var checkinEl = document.getElementById('qf_checkin');
        var checkoutEl = document.getElementById('qf_checkout');
        var quantityEl = document.getElementById('qf_quantity');

        function formatVnd(amount) {
            return new Intl.NumberFormat('vi-VN').format(Math.round(amount || 0)) + ' VNĐ';
        }

        // Lưu tự động phòng này vào danh sách Phòng Vừa Xem Gần Đây (localStorage)
        if (window.saveRecentlyViewedRoom) {
            window.saveRecentlyViewedRoom({
                id: "{{ $room->id }}",
                name: @json($room->name),
                hotel: @json(optional($room->hotel)->name ?? 'Hotelier Resort'),
                province: @json(optional(optional($room->hotel)->province)->name ?? ''),
                price: {{ (int)$displayUnitPrice }},
                image: @json($mainImg),
                url: "{{ route('room.detail', $room->id) }}",
                capacity: {{ (int)($room->number_people ?? 2) }},
                area: {{ (int)($room->area ?? 32) }}
            });
        }

        // Lightbox bộ sưu tập ảnh phòng
        var galleryUrls = [];
        document.querySelectorAll('.gallery-thumb-item').forEach(function (el) {
            var s = el.getAttribute('data-img-src');
            if (s) galleryUrls.push(s);
        });
        if (galleryUrls.length === 0) galleryUrls.push(@json($mainImg));
        var currentImgIdx = 0;

        window.selectGalleryThumb = function (idx, url, thumbEl) {
            currentImgIdx = idx;
            var hero = document.getElementById('roomHeroPreviewImg');
            if (hero) hero.src = url;
            document.querySelectorAll('.gallery-thumb-item').forEach(function (el) {
                el.classList.remove('active-thumb');
            });
            if (thumbEl) thumbEl.classList.add('active-thumb');
        };

        function updateLightboxModalView() {
            var lbImg = document.getElementById('lightboxMainImg');
            var lbCount = document.getElementById('lightboxCounter');
            if (lbImg && galleryUrls[currentImgIdx]) {
                lbImg.src = galleryUrls[currentImgIdx];
            }
            if (lbCount) {
                lbCount.textContent = (currentImgIdx + 1) + '/' + galleryUrls.length;
            }
        }

        window.openRoomLightbox = function (idx) {
            if (typeof idx === 'number') currentImgIdx = idx;
            updateLightboxModalView();
            var modalEl = document.getElementById('roomLightboxModal');
            if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                var m = window.bootstrap.Modal.getOrCreateInstance
                    ? window.bootstrap.Modal.getOrCreateInstance(modalEl)
                    : new window.bootstrap.Modal(modalEl);
                m.show();
            }
        };

        window.stepRoomLightbox = function (delta) {
            currentImgIdx = (currentImgIdx + delta + galleryUrls.length) % galleryUrls.length;
            updateLightboxModalView();
        };

        function updateFreeCancelText() {
            var cancelEl = document.getElementById('qfFreeCancelDeadline');
            if (!cancelEl || !checkinEl.value) return;
            var d = new Date(checkinEl.value);
            d.setDate(d.getDate() - 1);
            var dd = ('0' + d.getDate()).slice(-2);
            var mm = ('0' + (d.getMonth() + 1)).slice(-2);
            var yyyy = d.getFullYear();
            cancelEl.textContent = 'Hủy miễn phí trước 14:00 ngày ' + dd + '/' + mm + '/' + yyyy;
        }

        function updateQuickQuote() {
            var url = "{{ route('booking.preview.pricing') }}"
                + "?room_id=" + encodeURIComponent(roomId)
                + "&checkin=" + encodeURIComponent(checkinEl.value)
                + "&checkout=" + encodeURIComponent(checkoutEl.value)
                + "&quantity=" + encodeURIComponent(quantityEl.value);

            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (!data) return;
                    document.getElementById('qfSummaryNights').textContent = (data.nights || 1) + ' đêm';
                    document.getElementById('qfSummarySubtotal').textContent = formatVnd(data.subtotal || 0);
                    var formulaEl = document.getElementById('qfPriceFormula');
                    var basePriceEl = document.getElementById('qfBasePriceLabel');
                    if (formulaEl && basePriceEl) {
                        var unitPrice = parseInt(basePriceEl.getAttribute('data-price') || '0', 10);
                        formulaEl.textContent = new Intl.NumberFormat('vi-VN').format(unitPrice) + 'đ × ' + (data.nights || 1) + ' đêm × ' + (quantityEl.value || 1) + ' phòng';
                    }
                    updateFreeCancelText();
                    var bestCouponBox = document.getElementById('qfBestCouponBox');
                    var bestCouponLabel = document.getElementById('qfBestCouponLabel');
                    var afterCouponEl = document.getElementById('qfSummaryAfterCoupon');
                    if (bestCouponBox && afterCouponEl) {
                        if (data.best_coupon && data.best_coupon.discount_amount > 0) {
                            bestCouponBox.classList.remove('d-none');
                            bestCouponLabel.innerHTML = '<i class="fa fa-gift text-primary me-1"></i>Áp mã <strong>' + data.best_coupon.code + '</strong> còn:';
                            afterCouponEl.textContent = formatVnd(Math.max(0, (data.subtotal || 0) - data.best_coupon.discount_amount));
                        } else {
                            bestCouponBox.classList.add('d-none');
                        }
                    }

                    var altBoxEl = document.getElementById('qfAlternativeBox');
                    var altListEl = document.getElementById('qfAlternativeList');
                    var proceedBtn = document.getElementById('btnProceedToBooking');
                    // Cập nhật giới hạn số phòng theo khoảng ngày vừa chọn (không giữ max của ngày lúc tải trang)
                    if (data.available_qty !== undefined) {
                        quantityEl.max = Math.max(1, parseInt(data.available_qty, 10) || 0);
                    }
                    if (proceedBtn) {
                        if (data.available_qty !== undefined && parseInt(quantityEl.value, 10) > parseInt(data.available_qty, 10)) {
                            proceedBtn.type = 'button';
                            proceedBtn.disabled = true;
                            proceedBtn.className = 'btn btn-secondary w-100 py-3 mb-3';
                            proceedBtn.textContent = data.available_qty > 0 ? ('Chỉ còn ' + data.available_qty + ' phòng trống') : 'Hết phòng trong ngày đã chọn';

                            if (altBoxEl && altListEl && data.alternative_rooms && data.alternative_rooms.length > 0) {
                                altBoxEl.classList.remove('d-none');
                                var html = '';
                                data.alternative_rooms.forEach(function (rm) {
                                    html += '<div class="d-flex justify-content-between align-items-center py-2">'
                                        + '<span><strong>' + rm.name + '</strong> <span class="text-muted">(' + rm.price_formatted + ')</span></span>'
                                        + '<a href="' + rm.url + '" class="btn btn-sm btn-primary">Xem phòng</a>'
                                        + '</div>';
                                });
                                altListEl.innerHTML = html;
                            }
                        } else {
                            // Nút được render type="button" nếu ngày lúc tải trang hết phòng -> phải đổi lại thành submit
                            proceedBtn.type = 'submit';
                            proceedBtn.disabled = false;
                            proceedBtn.className = 'btn btn-primary w-100 py-3 mb-3';
                            proceedBtn.innerHTML = 'Tiến Hành Đặt Phòng Này<i class="fa fa-arrow-right ms-2"></i>';
                            if (altBoxEl) {
                                altBoxEl.classList.add('d-none');
                            }
                        }
                    }
                })
                .catch(function () {});
        }

        var rangeStep = 0;

        function highlightSelectedRange() {
            var ciVal = checkinEl.value;
            var coVal = checkoutEl.value;
            document.querySelectorAll('.calendar-cell').forEach(function (cell) {
                var d = cell.getAttribute('data-date');
                if (d && ciVal && coVal && d >= ciVal && d < coVal) {
                    cell.classList.add('selected-date');
                } else {
                    cell.classList.remove('selected-date');
                }
            });
        }

        window.selectCalendarDateRange = function (cellEl) {
            if (!cellEl || cellEl.getAttribute('data-available') !== '1') return;
            var clickedDate = cellEl.getAttribute('data-date');
            if (!clickedDate) return;

            if (rangeStep === 0 || clickedDate <= checkinEl.value) {
                checkinEl.value = clickedDate;
                var nextD = new Date(clickedDate);
                nextD.setDate(nextD.getDate() + 1);
                checkoutEl.value = nextD.toISOString().split('T')[0];
                rangeStep = 1;
                if (window.showHallmarkToast) {
                    window.showHallmarkToast('Đã chọn ngày nhận phòng: ' + clickedDate + ' — Nhấn ngày tiếp theo để chọn ngày trả phòng');
                }
            } else {
                // Kiểm tra xem khoảng ngày giữa checkinEl.value và clickedDate có ngày nào hết phòng không
                var hasSoldOutBetween = false;
                var soldOutDateLabel = '';
                document.querySelectorAll('.calendar-cell').forEach(function (c) {
                    var cd = c.getAttribute('data-date');
                    if (cd && cd >= checkinEl.value && cd <= clickedDate && c.getAttribute('data-available') !== '1') {
                        hasSoldOutBetween = true;
                        soldOutDateLabel = cd;
                    }
                });

                if (hasSoldOutBetween) {
                    checkinEl.value = clickedDate;
                    var nextAfterSoldOut = new Date(clickedDate);
                    nextAfterSoldOut.setDate(nextAfterSoldOut.getDate() + 1);
                    checkoutEl.value = nextAfterSoldOut.toISOString().split('T')[0];
                    rangeStep = 1;
                    if (window.showHallmarkToast) {
                        window.showHallmarkToast('Ngày ' + soldOutDateLabel + ' ở giữa đã kín lịch! Đã chuyển ngày nhận phòng sang ' + clickedDate);
                    }
                } else {
                    var endD = new Date(clickedDate);
                    endD.setDate(endD.getDate() + 1);
                    checkoutEl.value = endD.toISOString().split('T')[0];
                    rangeStep = 0;
                    if (window.showHallmarkToast) {
                        window.showHallmarkToast('Đã chọn kỳ lưu trú: ' + checkinEl.value + ' → ' + checkoutEl.value);
                    }
                }
            }
            highlightSelectedRange();
            updateQuickQuote();
        };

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
            highlightSelectedRange();
            updateQuickQuote();
        });
        checkoutEl.addEventListener('change', function () {
            highlightSelectedRange();
            updateQuickQuote();
        });
        quantityEl.addEventListener('change', updateQuickQuote);
        highlightSelectedRange();
    })();
</script>
@endsection
