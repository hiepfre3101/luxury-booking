@extends('frontend.layouts.app')

@section('title', 'Xác nhận thông tin đặt phòng - Hotelier')

@section('content')
@php
    $guestUser = Auth::user() ?: Auth::guard('guest')->user();
    $roomIdList = isset($rooms) ? collect($rooms)->pluck('id')->implode(',') : '';
    $roomQtyList = isset($quantity) ? implode(',', $quantity) : '1';
@endphp
<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ asset('hotelier/img/carousel-1.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="text-white mb-3">Hoàn Tất Đặt Phòng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Xác nhận đặt phòng &amp; Mã ưu đãi</li>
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
            <div class="booking-step-item completed">
                <span class="step-num"><i class="fa fa-check"></i></span>
                <span>Đã Chọn Phòng &amp; Ngày Lưu Trú</span>
            </div>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <div class="booking-step-item active">
                <span class="step-num">2</span>
                <span>Thông Tin Khách Hàng &amp; Mã Ưu Đãi</span>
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

        <form action="{{ route('payment.index') }}" method="POST" id="multiRoomBookingForm">
            @csrf
            <input type="hidden" name="checkin" id="mf_checkin" value="{{ $checkin }}">
            <input type="hidden" name="checkout" id="mf_checkout" value="{{ $checkout }}">
            <input type="hidden" id="mf_room_ids" value="{{ $roomIdList }}">
            <input type="hidden" id="mf_quantities" value="{{ $roomQtyList }}">

            <div class="row g-4">
                {{-- Thông tin khách hàng (Trái - 7 cột) --}}
                <div class="col-lg-7" data-reveal>
                    <div class="bg-white rounded p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <h2 class="h5 mb-0">Thông Tin Khách Hàng &amp; Liên Hệ Nhận Phòng</h2>
                            <span id="mfGuestContactSavedNotice" class="badge text-dark d-none" style="background-color: var(--surface);">
                                <i class="fa fa-history text-primary me-1"></i>Đã điền thông tin liên hệ gần nhất
                                <a href="javascript:void(0)" id="mfBtnClearSavedContact" class="text-danger ms-1 text-decoration-none">× Xóa</a>
                            </span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Họ và tên người nhận phòng <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="mf_guest_name" class="form-control"
                                   value="{{ old('name', optional($guestUser)->name) }}" placeholder="Nguyễn Văn A" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email nhận xác nhận <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="mf_guest_email" class="form-control"
                                       value="{{ old('email', optional($guestUser)->email) }}" placeholder="email@example.com" required>
                                <small id="mfEmailInlineFeedback" class="d-block mt-1 d-none"></small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="phone_number" id="mf_guest_phone" class="form-control tabular-nums"
                                       value="{{ old('phone_number', optional($guestUser)->phone_number) }}" placeholder="0987654321" required>
                                <small id="mfPhoneInlineFeedback" class="d-block mt-1 d-none"></small>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Địa chỉ liên hệ <span class="text-danger">*</span></label>
                                <input type="text" name="address" id="mf_guest_address" class="form-control"
                                       value="{{ old('address', optional($guestUser)->address ?? 'Việt Nam') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Quốc gia</label>
                                <select name="country" class="form-select">
                                    @if(isset($countries) && count($countries) > 0)
                                        @foreach($countries as $ct)
                                            <option value="{{ $ct->id }}">{{ $ct->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="1">Việt Nam</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" for="multi_coupon_code">Mã giảm giá / Khuyến mãi (Áp dụng trên tổng đơn gộp)</label>
                            <div class="input-group">
                                <input type="text" name="coupon_code" id="multi_coupon_code" class="form-control text-uppercase"
                                       value="{{ old('coupon_code') }}" placeholder="Nhập mã ưu đãi VD: LUXURY20, WELCOME10">
                                <button type="button" class="btn btn-primary px-4" id="btnApplyMultiCoupon">
                                    Áp dụng mã
                                </button>
                            </div>
                            <div id="multiCouponFeedback" class="mt-1"></div>

                            @if(!empty($bestCoupon) && ($bestCoupon['discount_amount'] ?? 0) > 0)
                                <div class="mt-2 p-2 rounded" id="multiSmartCouponHint" style="background-color: var(--light);">
                                    <span>
                                        <strong>Đề xuất thông minh:</strong> Tổng đơn đủ điều kiện áp mã
                                        <strong class="text-primary">{{ $bestCoupon['code'] }}</strong>
                                        (Tiết kiệm <strong class="tabular-nums">{{ number_format($bestCoupon['discount_amount'], 0, ',', '.') }} VNĐ</strong>) —
                                        <a href="javascript:void(0)" class="fw-bold text-primary"
                                           onclick="document.getElementById('multi_coupon_code').value='{{ $bestCoupon['code'] }}'; document.getElementById('btnApplyMultiCoupon').click();">
                                            Áp dụng ngay
                                        </a>
                                    </span>
                                </div>
                            @endif

                            @if(isset($coupons) && count($coupons) > 0)
                                <div class="mt-2 d-flex flex-wrap align-items-center gap-2">
                                    <span class="text-muted">Chọn nhanh mã:</span>
                                    @foreach($coupons as $cp)
                                        <button type="button" class="btn btn-sm btn-dark py-1 px-2"
                                                onclick="document.getElementById('multi_coupon_code').value='{{ $cp->code }}'; document.getElementById('btnApplyMultiCoupon').click();">
                                            {{ $cp->code }}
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
                                    <option value="1">Thanh toán tiền mặt khi nhận phòng</option>
                                @endif
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold" for="mf_adults">Tổng số người lớn <span class="text-danger">*</span></label>
                                <input type="number" name="adult_number" id="mf_adults" class="form-control tabular-nums"
                                       value="{{ old('adult_number', $adultNumber ?? 2) }}" min="1" max="100" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold" for="mf_children">Tổng số trẻ em</label>
                                <input type="number" name="children_number" id="mf_children" class="form-control tabular-nums"
                                       value="{{ old('children_number', $childrenNumber ?? 0) }}" min="0" max="100">
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold">Ghi chú yêu cầu đặc biệt</label>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                @foreach(['Các phòng xếp cạnh nhau / cùng tầng', 'Phòng không hút thuốc', 'Nhận phòng sớm (nếu trống)', 'Xuất hóa đơn VAT công ty'] as $mTag)
                                    <button type="button" class="btn btn-sm btn-light py-1 px-2 js-multi-quick-note-tag" data-tag="{{ $mTag }}">
                                        + {{ $mTag }}
                                    </button>
                                @endforeach
                            </div>
                            <textarea name="note" id="mf_note" rows="2" class="form-control" placeholder="Yêu cầu nhận phòng sớm, phòng không hút thuốc...">{{ old('note') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Tóm tắt đơn đặt phòng (Phải - 5 cột) --}}
                <div class="col-lg-5" data-reveal style="--delay: 90ms">
                    <div class="bg-white rounded overflow-hidden sticky-top" style="top: 24px;">
                        <div class="p-4 bg-dark text-white">
                            <h2 class="h5 mb-0 text-white">Chi Tiết Các Phòng Đã Chọn</h2>
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Ngày nhận phòng:</span>
                                <strong class="tabular-nums">{{ date('d/m/Y', strtotime($checkin)) }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Ngày trả phòng:</span>
                                <strong class="tabular-nums">{{ date('d/m/Y', strtotime($checkout)) }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3 pb-2">
                                <span class="text-muted">Số đêm lưu trú:</span>
                                <strong class="text-primary tabular-nums" id="multiSummaryNights">{{ $nights ?? 1 }} đêm</strong>
                            </div>

                            @php $grandTotal = 0; @endphp
                            @if(isset($rooms))
                                @foreach($rooms as $idx => $rm)
                                    @php
                                        $qty = (int)($quantity[$idx] ?? ($number_room[$idx] ?? 1));
                                        $unitPrice = (float)($rm->final_price ?? $rm->price);
                                        $lineTotal = $unitPrice * $qty * ($nights ?? 1);
                                        $grandTotal += $lineTotal;
                                    @endphp
                                    <input type="hidden" name="room[]" value="{{ $rm->id }}">
                                    <input type="hidden" name="quantity[]" value="{{ $qty }}">
                                    <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded" style="background-color: var(--light);">
                                        <div>
                                            <strong class="d-block text-dark">{{ $rm->name }}</strong>
                                            <span class="text-muted tabular-nums d-block">
                                                {{ $qty }} phòng ×
                                                @if(($rm->discount_percent ?? 0) > 0 && $rm->price > $unitPrice)
                                                    <span class="text-decoration-line-through me-1">{{ number_format($rm->price, 0, ',', '.') }}đ</span>
                                                @endif
                                                {{ number_format($unitPrice, 0, ',', '.') }}đ × {{ $nights ?? 1 }} đêm
                                            </span>
                                            <small class="text-muted tabular-nums">
                                                Sức chứa: tối đa {{ ($rm->number_people ?? 2) * $qty }} người lớn + {{ ($rm->max_children ?? 1) * $qty }} trẻ em
                                            </small>
                                        </div>
                                        <strong class="text-primary tabular-nums">{{ number_format($lineTotal, 0, ',', '.') }}đ</strong>
                                    </div>
                                @endforeach
                            @endif

                            <div class="p-3 mt-3 mb-4 rounded" style="background-color: var(--light);">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Tạm tính tất cả phòng:</span>
                                    <strong class="tabular-nums" id="multiSummarySubtotal">{{ number_format($grandTotal, 0, ',', '.') }} VNĐ</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-primary">
                                    <span>Giảm giá mã ưu đãi:</span>
                                    <strong class="tabular-nums" id="multiSummaryDiscount">-0 VNĐ</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2">
                                    <strong class="text-dark">TỔNG THANH TOÁN:</strong>
                                    <span class="h4 text-primary fw-bold tabular-nums mb-0" id="multiSummaryFinalTotal">{{ number_format($grandTotal, 0, ',', '.') }} VNĐ</span>
                                </div>
                            </div>

                            <div class="form-check mb-3 small">
                                <input class="form-check-input" type="checkbox" id="agreeMultiHotelPolicyCheck" checked required>
                                <label class="form-check-label text-muted" for="agreeMultiHotelPolicyCheck">
                                    Tôi đồng ý với <strong>Quy định lưu trú</strong> (Check-in từ 14:00, Check-out trước 12:00) &amp; <strong>Chính sách hủy miễn phí trước 24h</strong>.
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3" id="btnSubmitMultiBooking">
                                <i class="fa fa-check-circle me-2"></i>Xác Nhận Đặt Phòng Ngay
                            </button>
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
        var couponInput = document.getElementById('multi_coupon_code');
        var btnApply = document.getElementById('btnApplyMultiCoupon');
        var feedbackEl = document.getElementById('multiCouponFeedback');
        var roomIdsEl = document.getElementById('mf_room_ids');
        var qtysEl = document.getElementById('mf_quantities');
        var checkinEl = document.getElementById('mf_checkin');
        var checkoutEl = document.getElementById('mf_checkout');

        function formatVnd(amount) {
            return new Intl.NumberFormat('vi-VN').format(Math.round(amount || 0)) + ' VNĐ';
        }

        function updateMultiRoomPricing() {
            if (!roomIdsEl || !couponInput) return;
            var url = "{{ route('booking.preview.pricing') }}"
                + "?room_ids=" + encodeURIComponent(roomIdsEl.value)
                + "&quantities=" + encodeURIComponent(qtysEl ? qtysEl.value : '1')
                + "&checkin=" + encodeURIComponent(checkinEl ? checkinEl.value : '')
                + "&checkout=" + encodeURIComponent(checkoutEl ? checkoutEl.value : '')
                + "&coupon_code=" + encodeURIComponent(couponInput.value || '');

            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (!data) return;
                    var subEl = document.getElementById('multiSummarySubtotal');
                    var discEl = document.getElementById('multiSummaryDiscount');
                    var finalEl = document.getElementById('multiSummaryFinalTotal');
                    if (subEl) subEl.textContent = formatVnd(data.subtotal || 0);
                    if (discEl) discEl.textContent = '-' + formatVnd(data.discount_amount || 0);
                    if (finalEl) finalEl.textContent = formatVnd(data.final_total || 0);

                    if (couponInput.value.trim() !== '') {
                        if (data.coupon_error) {
                            feedbackEl.className = 'mt-1 text-danger fw-bold';
                            feedbackEl.textContent = data.coupon_error;
                        } else if (data.discount_amount > 0) {
                            feedbackEl.className = 'mt-1 text-primary fw-bold';
                            feedbackEl.textContent = 'Đã áp dụng mã ưu đãi cho đơn gộp! Giảm ' + formatVnd(data.discount_amount);
                        }
                    } else {
                        feedbackEl.textContent = '';
                    }
                })
                .catch(function () {});
        }

        if (btnApply) {
            btnApply.addEventListener('click', updateMultiRoomPricing);
        }
        if (couponInput && couponInput.value) {
            updateMultiRoomPricing();
        }

        var mfNote = document.getElementById('mf_note');
        document.querySelectorAll('.js-multi-quick-note-tag').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!mfNote) return;
                var tag = this.getAttribute('data-tag');
                var cur = mfNote.value.trim();
                if (cur.indexOf(tag) === -1) {
                    mfNote.value = cur ? (cur + ', ' + tag) : tag;
                }
            });
        });

        var mfName = document.getElementById('mf_guest_name');
        var mfEmail = document.getElementById('mf_guest_email');
        var mfPhone = document.getElementById('mf_guest_phone');
        var mfAddr = document.getElementById('mf_guest_address');
        var mfNotice = document.getElementById('mfGuestContactSavedNotice');
        var mfClear = document.getElementById('mfBtnClearSavedContact');
        var mfEmailFb = document.getElementById('mfEmailInlineFeedback');
        var mfPhoneFb = document.getElementById('mfPhoneInlineFeedback');

        try {
            var draftRaw = localStorage.getItem('hotelier_guest_contact_draft');
            if (draftRaw && mfName && !mfName.value.trim()) {
                var draft = JSON.parse(draftRaw);
                if (draft && draft.name) {
                    mfName.value = draft.name || '';
                    if (mfEmail && !mfEmail.value) mfEmail.value = draft.email || '';
                    if (mfPhone && !mfPhone.value) mfPhone.value = draft.phone || '';
                    if (mfAddr && (!mfAddr.value || mfAddr.value === 'Việt Nam')) mfAddr.value = draft.address || 'Việt Nam';
                    if (mfNotice) mfNotice.classList.remove('d-none');
                }
            }
        } catch (e) {}

        if (mfClear) {
            mfClear.addEventListener('click', function () {
                try { localStorage.removeItem('hotelier_guest_contact_draft'); } catch (e) {}
                if (mfName) mfName.value = '';
                if (mfEmail) mfEmail.value = '';
                if (mfPhone) mfPhone.value = '';
                if (mfNotice) mfNotice.classList.add('d-none');
            });
        }

        if (mfPhone && mfPhoneFb) {
            mfPhone.addEventListener('input', function () {
                var val = mfPhone.value.replace(/\s+/g, '');
                if (!val) { mfPhoneFb.classList.add('d-none'); return; }
                mfPhoneFb.classList.remove('d-none');
                if (/^(0[35789])[0-9]{8}$/.test(val)) {
                    mfPhoneFb.className = 'd-block mt-1 text-success fw-bold';
                    mfPhoneFb.innerHTML = '<i class="fa fa-check-circle me-1"></i>Số điện thoại di động hợp lệ';
                } else {
                    mfPhoneFb.className = 'd-block mt-1 text-danger';
                    mfPhoneFb.innerHTML = '<i class="fa fa-exclamation-circle me-1"></i>Nhập SĐT di động VN 10 số (đầu 03, 05, 07, 08, 09)';
                }
            });
        }
        if (mfEmail && mfEmailFb) {
            mfEmail.addEventListener('input', function () {
                var val = mfEmail.value.trim();
                if (!val) { mfEmailFb.classList.add('d-none'); return; }
                mfEmailFb.classList.remove('d-none');
                if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                    mfEmailFb.className = 'd-block mt-1 text-success fw-bold';
                    mfEmailFb.innerHTML = '<i class="fa fa-check-circle me-1"></i>Địa chỉ Email hợp lệ';
                } else {
                    mfEmailFb.className = 'd-block mt-1 text-danger';
                    mfEmailFb.innerHTML = '<i class="fa fa-exclamation-circle me-1"></i>Định dạng Email chưa đúng';
                }
            });
        }

        var mfBtnSubmit = document.getElementById('btnSubmitMultiBooking');
        if (mfBtnSubmit && mfBtnSubmit.form) {
            mfBtnSubmit.form.addEventListener('submit', function () {
                try {
                    if (mfName && mfName.value.trim()) {
                        localStorage.setItem('hotelier_guest_contact_draft', JSON.stringify({
                            name: mfName.value.trim(),
                            email: mfEmail ? mfEmail.value.trim() : '',
                            phone: mfPhone ? mfPhone.value.trim() : '',
                            address: mfAddr ? mfAddr.value.trim() : 'Việt Nam'
                        }));
                    }
                } catch (e) {}
                if (!mfBtnSubmit.disabled) {
                    mfBtnSubmit.disabled = true;
                    mfBtnSubmit.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Đang giữ phòng & xử lý giao dịch...';
                }
            });
        }
    })();
</script>
@endsection
