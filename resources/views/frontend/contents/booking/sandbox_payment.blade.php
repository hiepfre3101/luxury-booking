@extends('frontend.layouts.app')

@section('title', 'Cổng Thanh Toán Trực Tuyến Sandbox - VNPay / Ngân Hàng')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-4 p-0" style="background-image: url({{ asset('hotelier/img/carousel-2.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-4">
            <h1 class="text-white mb-3">Cổng Thanh Toán Sandbox</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Thanh toán đơn {{ $booking->booking_code }}</li>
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
                <span>Chọn Phòng</span>
            </div>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <div class="booking-step-item completed">
                <span class="step-num"><i class="fa fa-check"></i></span>
                <span>Thông Tin &amp; Ưu Đãi</span>
            </div>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <div class="booking-step-item active">
                <span class="step-num">3</span>
                <span>Xác Thực Thanh Toán Sandbox</span>
            </div>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <div class="booking-step-item">
                <span class="step-num">4</span>
                <span>Hoàn Tất Đặt Phòng</span>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-6" data-reveal>
                <div class="bg-white rounded overflow-hidden">
                    <div class="p-4 text-center bg-dark text-white">
                        <h2 class="h5 mb-1 text-white">Cổng Thanh Toán Thử Nghiệm (Sandbox)</h2>
                        <p class="text-white mb-2">Môi trường mô phỏng thanh toán an toàn — Không thu phí thật</p>
                        <span class="badge bg-primary text-dark py-1 px-3 tabular-nums">
                            <i class="fa fa-clock me-1"></i>Thời gian giữ phiên thanh toán: <strong id="sandboxCountdownTimer">15:00</strong>
                        </span>
                    </div>
                    <div class="p-4 bg-white">
                        <div class="p-3 mb-4 rounded" style="background-color: var(--light);">
                            <span class="d-block text-muted">
                                Đây là cổng thanh toán môi trường <strong>Sandbox</strong> phục vụ kiểm thử khóa luận. Hệ thống không lưu thông tin thẻ nhạy cảm và chống ghi nhận thanh toán trùng lặp.
                            </span>
                        </div>

                        <div class="p-3 mb-4 rounded" style="background-color: var(--light);">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Mã đặt phòng:</span>
                                <strong class="text-primary tabular-nums">
                                    @if(isset($batchBookings) && count($batchBookings) > 1)
                                        {{ $batchBookings->pluck('booking_code')->implode(', ') }}
                                    @else
                                        {{ $booking->booking_code }}
                                    @endif
                                </strong>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted d-block mb-1">Chi tiết hạng phòng thanh toán:</span>
                                @if(isset($batchBookings) && count($batchBookings) > 0)
                                    @foreach($batchBookings as $bItem)
                                        <div class="d-flex justify-content-between small py-1">
                                            <strong>{{ optional($bItem->room)->name ?? ('Phòng #' . $bItem->room_id) }} ({{ $bItem->room_number ?? 1 }} phòng × {{ $bItem->nights ?? 1 }} đêm)</strong>
                                            <span class="tabular-nums fw-bold">{{ number_format($bItem->total_price, 0, ',', '.') }} VNĐ</span>
                                        </div>
                                    @endforeach
                                @else
                                    <strong>{{ optional($booking->room)->name ?? ('Phòng #' . $booking->room_id) }}</strong>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Khách hàng:</span>
                                <strong>{{ $booking->name }} (<span class="tabular-nums">{{ $booking->phone_number }}</span>)</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Phương thức:</span>
                                <strong>{{ optional($booking->payment)->name ?? 'Thanh toán trực tuyến Sandbox' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between align-items-center p-3 rounded" style="background-color: #FFFFFF;">
                                <strong class="text-dark">SỐ TIỀN THANH TOÁN:</strong>
                                <span class="h4 text-primary fw-bold tabular-nums mb-0">{{ number_format($totalPrice ?? $booking->total_price, 0, ',', '.') }} VNĐ</span>
                            </div>
                        </div>

                        {{-- Khung chọn Phương thức thanh toán Sandbox 3 Tab trực quan --}}
                        <ul class="nav nav-pills nav-fill mb-3 gap-2" id="sandboxMethodTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active py-2 small fw-bold" id="tab-qr-btn" data-bs-toggle="pill" data-bs-target="#tab-qr-pane" type="button" role="tab">
                                    <i class="fa fa-qrcode me-1"></i>1. Quét Mã VietQR
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link py-2 small fw-bold" id="tab-ncb-btn" data-bs-toggle="pill" data-bs-target="#tab-ncb-pane" type="button" role="tab">
                                    <i class="fa fa-credit-card me-1"></i>2. Thẻ ATM NCB
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link py-2 small fw-bold" id="tab-visa-btn" data-bs-toggle="pill" data-bs-target="#tab-visa-pane" type="button" role="tab">
                                    <i class="fab fa-cc-visa me-1"></i>3. Quốc Tế Visa/MC
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content mb-3 p-3 rounded" style="background-color: var(--light);">
                            {{-- Tab 1: VietQR / VNPay QR --}}
                            <div class="tab-pane fade show active" id="tab-qr-pane" role="tabpanel">
                                <div class="row g-3 align-items-center">
                                    <div class="col-sm-4 text-center">
                                        <div class="bg-white p-2 rounded d-inline-block">
                                            <svg width="110" height="110" viewBox="0 0 110 110" xmlns="http://www.w3.org/2000/svg" aria-label="Mã QR Sandbox">
                                                <rect width="110" height="110" fill="#FFFFFF"/>
                                                <rect x="8" y="8" width="28" height="28" fill="#0F172B"/>
                                                <rect x="13" y="13" width="18" height="18" fill="#FFFFFF"/>
                                                <rect x="17" y="17" width="10" height="10" fill="#FEA116"/>
                                                <rect x="74" y="8" width="28" height="28" fill="#0F172B"/>
                                                <rect x="79" y="13" width="18" height="18" fill="#FFFFFF"/>
                                                <rect x="83" y="17" width="10" height="10" fill="#0F172B"/>
                                                <rect x="8" y="74" width="28" height="28" fill="#0F172B"/>
                                                <rect x="13" y="79" width="18" height="18" fill="#FFFFFF"/>
                                                <rect x="17" y="83" width="10" height="10" fill="#0F172B"/>
                                                <rect x="44" y="12" width="8" height="8" fill="#0F172B"/>
                                                <rect x="56" y="20" width="8" height="16" fill="#0F172B"/>
                                                <rect x="44" y="44" width="22" height="22" fill="#0F172B"/>
                                                <rect x="50" y="50" width="10" height="10" fill="#FEA116"/>
                                                <rect x="14" y="46" width="20" height="8" fill="#0F172B"/>
                                                <rect x="74" y="48" width="24" height="8" fill="#0F172B"/>
                                                <rect x="44" y="76" width="12" height="18" fill="#0F172B"/>
                                                <rect x="64" y="74" width="16" height="12" fill="#0F172B"/>
                                                <rect x="84" y="82" width="18" height="18" fill="#0F172B"/>
                                            </svg>
                                        </div>
                                        <small class="d-block text-muted mt-1">VietQR / VNPAY Sandbox</small>
                                    </div>
                                    <div class="col-sm-8 small">
                                        <div class="mb-2">
                                            <span class="text-muted d-block">Ngân hàng thụ hưởng:</span>
                                            <strong class="text-dark">Vietcombank — CN Sở Giao Dịch (STK: 0011009998888)</strong>
                                        </div>
                                        <div class="mb-2">
                                            <span class="text-muted d-block">Chủ tài khoản:</span>
                                            <strong class="text-dark">CONG TY CP KHACH SAN HOTELIER PACIFIC</strong>
                                        </div>
                                        <div>
                                            <span class="text-muted d-block">Nội dung chuyển khoản tự động:</span>
                                            <strong class="text-primary tabular-nums">THANHTOAN {{ $booking->booking_code }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Tab 2: Thẻ ATM Nội địa NCB Sandbox --}}
                            <div class="tab-pane fade" id="tab-ncb-pane" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong class="small text-dark">Thẻ ATM Nội Địa (Ngân hàng NCB Sandbox)</strong>
                                    <button type="button" class="btn btn-sm btn-dark py-1 px-2" id="btnFillNcbTestCard">
                                        <i class="fa fa-magic text-primary me-1"></i>Điền nhanh thẻ test NCB
                                    </button>
                                </div>
                                <div class="row g-2 small">
                                    <div class="col-12">
                                        <label class="form-label mb-1">Số thẻ ATM NCB</label>
                                        <input type="text" id="ncbCardNumber" class="form-control form-control-sm tabular-nums" value="9704198526191432198">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label mb-1">Tên chủ thẻ</label>
                                        <input type="text" id="ncbCardHolder" class="form-control form-control-sm text-uppercase" value="NGUYEN VAN A">
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label mb-1">Ngày phát hành</label>
                                        <input type="text" id="ncbCardDate" class="form-control form-control-sm tabular-nums" value="07/15">
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label mb-1">Mã OTP Test</label>
                                        <input type="text" id="ncbCardOtp" class="form-control form-control-sm tabular-nums" value="123456">
                                    </div>
                                </div>
                            </div>

                            {{-- Tab 3: Thẻ Quốc Tế Visa / MasterCard --}}
                            <div class="tab-pane fade" id="tab-visa-pane" role="tabpanel">
                                <strong class="small text-dark d-block mb-2">Thẻ Tín Dụng / Ghi Nợ Quốc Tế (3D-Secure Sandbox)</strong>
                                <div class="row g-2 small">
                                    <div class="col-12">
                                        <label class="form-label mb-1">Số thẻ Visa / MasterCard</label>
                                        <input type="text" class="form-control form-control-sm tabular-nums" value="4111 1111 1111 1111">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label mb-1">Hiệu lực (MM/YY)</label>
                                        <input type="text" class="form-control form-control-sm tabular-nums" value="12/28">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label mb-1">Mã bảo mật CVV</label>
                                        <input type="password" class="form-control form-control-sm tabular-nums" value="123">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="sandboxExpiredNotice" class="p-3 mb-3 rounded text-danger fw-bold d-none" style="background-color: #FEE2E2;">
                            <i class="fa fa-exclamation-triangle me-2"></i>Phiên thanh toán trực tuyến 15 phút đã hết hạn. Vui lòng tải lại trang hoặc chọn Hủy giao dịch để tạo phiên mới.
                        </div>

                        <form action="{{ route('payment.sandbox.process', $booking->id) }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                            <input type="hidden" name="booking_ids" value="{{ $bookingIds ?? $booking->id }}">
                            @if(!empty($sandboxSignature))
                                <input type="hidden" name="sandbox_signature" value="{{ $sandboxSignature }}">
                            @endif
                            <div class="row g-2">
                                <div class="col-sm-7">
                                    <button type="submit" name="action" value="success" id="btnSandboxConfirmSuccess" class="btn btn-primary w-100 py-3">
                                        Xác nhận thanh toán thành công
                                    </button>
                                </div>
                                <div class="col-sm-5">
                                    <button type="submit" name="action" value="cancel" class="btn btn-danger w-100 py-3">
                                        Hủy giao dịch
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')
<script>
    (function () {
        var timerEl = document.getElementById('sandboxCountdownTimer');
        var btnConfirm = document.getElementById('btnSandboxConfirmSuccess');
        var expiredNotice = document.getElementById('sandboxExpiredNotice');
        if (!timerEl) return;
        var remaining = 15 * 60;
        var interval = setInterval(function () {
            remaining--;
            if (remaining <= 0) {
                clearInterval(interval);
                timerEl.textContent = '00:00';
                if (btnConfirm) {
                    btnConfirm.disabled = true;
                    btnConfirm.className = 'btn btn-secondary w-100 py-3';
                    btnConfirm.textContent = 'Phiên thanh toán đã hết hạn';
                }
                if (expiredNotice) {
                    expiredNotice.classList.remove('d-none');
                }
                return;
            }
            var m = Math.floor(remaining / 60);
            var s = remaining % 60;
            timerEl.textContent = (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
        }, 1000);

        var btnFillNcb = document.getElementById('btnFillNcbTestCard');
        if (btnFillNcb) {
            btnFillNcb.addEventListener('click', function () {
                document.getElementById('ncbCardNumber').value = '9704198526191432198';
                document.getElementById('ncbCardHolder').value = 'NGUYEN VAN A';
                document.getElementById('ncbCardDate').value = '07/15';
                document.getElementById('ncbCardOtp').value = '123456';
                if (window.showHallmarkToast) {
                    window.showHallmarkToast('Đã điền thẻ test chuẩn VNPay Sandbox NCB!');
                }
            });
        }
    })();
</script>
@endsection
