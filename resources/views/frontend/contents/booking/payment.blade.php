@extends('frontend.layouts.app')

@section('title', 'Đặt phòng thành công - Mã đặt phòng của bạn')

@section('content')
@php
    $firstBooking = (isset($createdBookings) && count($createdBookings) > 0) ? $createdBookings[0] : ($booking ?? null);
    if (!isset($createdBookings) && isset($booking)) {
        $createdBookings = [$booking];
    }
    $guestId = Auth::id() ?: Auth::guard('guest')->id();
    $allCodes = isset($createdBookings) ? collect($createdBookings)->pluck('booking_code')->implode(', ') : '';
@endphp

<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ asset('hotelier/img/carousel-1.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="text-white mb-3">ĐẶT PHÒNG THÀNH CÔNG!</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Phiếu xác nhận đặt phòng {{ $firstBooking ? $firstBooking->booking_code : '' }}</li>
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
                <span>1. Chọn Phòng</span>
            </div>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <div class="booking-step-item completed">
                <span class="step-num"><i class="fa fa-check"></i></span>
                <span>2. Thông Tin &amp; Ưu Đãi</span>
            </div>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <div class="booking-step-item completed">
                <span class="step-num"><i class="fa fa-check"></i></span>
                <span>3. Xác Nhận Đơn</span>
            </div>
            <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
            <div class="booking-step-item active">
                <span class="step-num">4</span>
                <span>4. Nhận Mã Đặt Phòng Chính Thức</span>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9" data-reveal>
                <div class="bg-white rounded overflow-hidden">
                    <div class="p-4 p-md-5 text-center bg-dark text-white">
                        <i class="fa fa-check-circle fa-3x text-primary mb-3"></i>
                        <h2 class="h3 text-white mb-2">Phiếu Xác Nhận Đặt Phòng Chính Thức</h2>
                        <p class="text-white mb-0">
                            Yêu cầu đặt phòng của quý khách đã được ghi nhận vào hệ thống và gửi thông báo xác nhận.
                        </p>
                    </div>
                    <div class="p-4 p-md-5 bg-white">
                        @if(isset($createdBookings) && count($createdBookings) > 0)
                            <div class="p-4 mb-4 rounded d-flex flex-wrap justify-content-between align-items-center" style="background-color: var(--light);">
                                <div>
                                    <span class="d-block text-muted">Mã đặt phòng chính thức của bạn (Vui lòng lưu lại để tra cứu):</span>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                        <h3 class="h4 mb-0 text-primary tabular-nums">
                                            @foreach($createdBookings as $bk)
                                                <span class="me-2">{{ $bk->booking_code }}</span>
                                            @endforeach
                                        </h3>
                                        <button type="button" class="btn btn-sm btn-primary"
                                                onclick="navigator.clipboard && navigator.clipboard.writeText('{{ $allCodes }}'); if(window.showHallmarkToast) window.showHallmarkToast('Đã sao chép mã đặt phòng: {{ $allCodes }}');">
                                            <i class="fa fa-copy me-1"></i>Sao chép mã
                                        </button>
                                    </div>
                                </div>
                                <span class="badge bg-primary py-2 px-3 mt-2 mt-sm-0">
                                    {{ \App\Services\BookingService::statusLabel($firstBooking->booking_status ?? 'pending') }}
                                </span>
                            </div>

                            <h3 class="h5 mb-3">Thông Tin Chi Tiết Đơn Đặt Phòng</h3>
                            <div class="table-responsive mb-4">
                                <table class="table align-middle">
                                    <thead style="background-color: var(--light);">
                                        <tr>
                                            <th>Mã đơn</th>
                                            <th>Phòng</th>
                                            <th>Nhận - Trả phòng</th>
                                            <th class="text-end">Giảm giá</th>
                                            <th class="text-end">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $sumFinal = 0; @endphp
                                        @foreach($createdBookings as $bk)
                                            @php $sumFinal += ($bk->total_price ?? 0); @endphp
                                            <tr>
                                                <td class="fw-bold text-primary tabular-nums">{{ $bk->booking_code }}</td>
                                                <td>{{ optional($bk->room)->name ?? ('Phòng #' . $bk->room_id) }}</td>
                                                <td class="tabular-nums">{{ date('d/m/Y', strtotime($bk->check_in_date)) }} → {{ date('d/m/Y', strtotime($bk->check_out_date)) }} ({{ $bk->total_nights ?? 1 }} đêm)</td>
                                                <td class="text-end text-primary tabular-nums">-{{ number_format($bk->discount_amount ?? 0, 0, ',', '.') }}đ</td>
                                                <td class="text-end fw-bold text-dark tabular-nums">{{ number_format($bk->total_price ?? 0, 0, ',', '.') }} VNĐ</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot style="background-color: var(--light);">
                                        <tr>
                                            <th colspan="4" class="text-end">TỔNG THANH TOÁN:</th>
                                            <th class="text-end text-primary tabular-nums">{{ number_format($sumFinal, 0, ',', '.') }} VNĐ</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="row align-items-center mb-4 p-3 mx-0 rounded" style="background-color: var(--light);">
                                <div class="col-sm-5">
                                    <p class="mb-1"><strong>Khách hàng:</strong> {{ $firstBooking->name }}</p>
                                    <p class="mb-1"><strong>Email:</strong> {{ $firstBooking->email }}</p>
                                    <p class="mb-0"><strong>Số điện thoại:</strong> <span class="tabular-nums">{{ $firstBooking->phone_number }}</span></p>
                                </div>
                                <div class="col-sm-4 mt-2 mt-sm-0">
                                    <p class="mb-1"><strong>Trạng thái thanh toán:</strong></p>
                                    @if(($firstBooking->payment_status ?? 'unpaid') === 'paid')
                                        <span class="badge bg-success text-white py-1 px-2">Đã thanh toán (Sandbox)</span>
                                    @else
                                        <span class="badge bg-dark text-white py-1 px-2">Thanh toán khi nhận phòng</span>
                                    @endif
                                    <small class="d-block text-muted mt-1">Nhận phòng: từ 14:00 · Trả phòng: trước 12:00</small>
                                </div>
                                <div class="col-sm-3 text-sm-end text-center mt-3 mt-sm-0">
                                    <div class="bg-white p-2 rounded d-inline-block text-center">
                                        <svg width="78" height="78" viewBox="0 0 110 110" xmlns="http://www.w3.org/2000/svg" aria-label="QR Check-in">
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
                                            <rect x="44" y="44" width="22" height="22" fill="#0F172B"/>
                                            <rect x="50" y="50" width="10" height="10" fill="#FEA116"/>
                                            <rect x="44" y="14" width="18" height="10" fill="#0F172B"/>
                                            <rect x="44" y="78" width="24" height="12" fill="#0F172B"/>
                                            <rect x="78" y="78" width="20" height="20" fill="#0F172B"/>
                                        </svg>
                                        <small class="d-block fw-bold text-dark small tabular-nums">QR CHECK-IN</small>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap justify-content-center gap-2 no-print">
                                <button type="button" class="btn btn-light py-2 px-4" onclick="window.print();">
                                    <i class="fa fa-print me-2"></i>In Phiếu Xác Nhận
                                </button>
                                @if($firstBooking)
                                    <button type="button" class="btn btn-outline-primary py-2 px-4"
                                            onclick="window.downloadStayIcs && window.downloadStayIcs({ code: @json($firstBooking->booking_code), hotel: @json(optional(optional($firstBooking->room)->hotel)->name ?? 'Hotelier Pacific Resort'), room: @json(optional($firstBooking->room)->name ?? 'Phòng nghỉ'), address: @json(optional(optional($firstBooking->room)->hotel)->address ?? 'Việt Nam'), checkin: @json(date('Y-m-d', strtotime($firstBooking->check_in_date))), checkout: @json(date('Y-m-d', strtotime($firstBooking->check_out_date))) });">
                                        <i class="fa fa-calendar-plus me-2"></i>Lưu Vào Lịch (.ics)
                                    </button>
                                @endif
                                @if($firstBooking && $guestId)
                                    <a href="{{ route('user.booking.detail', $firstBooking->id) }}" class="btn btn-primary py-2 px-4">
                                        Theo dõi trạng thái đơn {{ $firstBooking->booking_code }}
                                    </a>
                                @elseif($firstBooking)
                                    <a href="{{ route('booking.lookup', ['booking_code' => $firstBooking->booking_code, 'contact' => $firstBooking->email]) }}" class="btn btn-primary py-2 px-4">
                                        Tra cứu đơn {{ $firstBooking->booking_code }}
                                    </a>
                                @endif
                                @if($guestId)
                                    <a href="{{ route('user.booking', $guestId) }}" class="btn btn-light py-2 px-4">
                                        Xem lịch sử đặt phòng
                                    </a>
                                @endif
                                <a href="{{ route('homepage.index') }}" class="btn btn-dark py-2 px-4">
                                    Về danh sách phòng
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@if(isset($firstBooking) && $firstBooking)
@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.saveRecentBookingLookup) {
            @foreach($createdBookings as $bk)
                window.saveRecentBookingLookup(@json($bk->booking_code), @json($bk->email ?: $bk->phone_number));
            @endforeach
        }
    });
</script>
@endsection
@endif
