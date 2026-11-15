@extends('frontend.layouts.app')

@section('title', 'Tra cứu đơn đặt phòng - Hotelier')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ asset('hotelier/img/carousel-1.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="text-white mb-3">Tra Cứu Đơn Đặt Phòng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Kiểm tra trạng thái &amp; Quản lý đơn</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8" data-reveal>
                <div class="bg-white rounded overflow-hidden">
                    <div class="p-4 bg-dark text-white">
                        <h2 class="h5 text-white mb-1">Xác Thực &amp; Tra Cứu Mã Đặt Phòng</h2>
                        <p class="text-white mb-0">Nhập Mã đặt phòng cùng Email hoặc Số điện thoại đã đăng ký để xem chi tiết, thanh toán hoặc hủy đơn.</p>
                    </div>
                    <div class="p-4">
                        <form action="{{ route('booking.lookup') }}" method="GET">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label fw-bold" for="lookup_code">Mã đặt phòng <span class="text-danger">*</span></label>
                                    <input type="text" name="booking_code" id="lookup_code" class="form-control text-uppercase tabular-nums"
                                           value="{{ $bookingCode ?? '' }}" placeholder="VD: BK-20261024-ABC12" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold" for="lookup_contact">Email hoặc Số điện thoại <span class="text-danger">*</span></label>
                                    <input type="text" name="contact" id="lookup_contact" class="form-control"
                                           value="{{ $contact ?? '' }}" placeholder="Email hoặc SĐT đặt phòng" required>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100 py-2">
                                        <i class="fa fa-search me-2"></i>Tra Cứu
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- Lịch sử mã đơn vừa đặt / tra cứu trên trình duyệt này --}}
                        <div id="recentLookupHistoryBox" class="mt-3 p-3 rounded d-none no-print" style="background-color: var(--light);">
                            <span class="small text-muted me-2"><i class="fa fa-history text-primary me-1"></i>Đơn vừa lưu trên thiết bị này:</span>
                            <div id="recentLookupPills" class="d-inline-flex flex-wrap gap-2 mt-1"></div>
                        </div>

                        @if(!empty($lookupError))
                            <div class="mt-4 p-3 rounded text-danger fw-bold" style="background-color: var(--light);">
                                <i class="fa fa-exclamation-circle me-2"></i>{{ $lookupError }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if(!empty($foundBooking))
            @php
                $bStatus = $foundBooking->booking_status ?? 'pending';
                $pStatus = $foundBooking->payment_status ?? 'unpaid';
                $canCancelLookup = $foundBooking->canBeCancelledByGuest();
                $verifiedContact = $contact ?: $foundBooking->email;
            @endphp
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8" data-reveal>
                    <div class="bg-white rounded p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center p-3 mb-4 rounded" style="background-color: var(--light);">
                            <div>
                                <span class="text-muted d-block">Mã đặt phòng chính thức</span>
                                <div class="d-flex align-items-center gap-2">
                                    <h2 class="h4 text-primary tabular-nums mb-0">{{ $foundBooking->booking_code }}</h2>
                                    <button type="button" class="btn btn-sm btn-light"
                                            onclick="navigator.clipboard && navigator.clipboard.writeText('{{ $foundBooking->booking_code }}'); if(window.showHallmarkToast) window.showHallmarkToast('Đã sao chép mã đặt phòng {{ $foundBooking->booking_code }}');">
                                        <i class="fa fa-copy me-1"></i>Sao chép
                                    </button>
                                </div>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <span class="badge bg-primary py-2 px-3 me-1">{{ \App\Services\BookingService::statusLabel($bStatus) }}</span>
                                <span class="badge {{ $pStatus === 'paid' ? 'bg-success text-white' : 'bg-dark text-white' }} py-2 px-3">
                                    {{ \App\Models\Frontend\BookingModel::PAYMENT_LABELS[$pStatus] ?? 'Chưa thanh toán' }}
                                </span>
                            </div>
                        </div>

                        {{-- Thanh tiến trình trạng thái trực quan (4-Step Visual Status Stepper) --}}
                        @php
                            $stepRankMap = ['pending' => 1, 'confirmed' => 2, 'checked_in' => 3, 'checked_out' => 4, 'cancelled' => 0];
                            $curRank = $stepRankMap[$bStatus] ?? 1;
                        @endphp
                        @if($bStatus === 'cancelled')
                            <div class="p-3 mb-4 rounded text-danger fw-bold" style="background-color: #FEE2E2;">
                                <i class="fa fa-ban me-2"></i>Đơn đặt phòng này đã hủy — {{ $foundBooking->cancel_reason ?: 'Theo yêu cầu của khách hàng hoặc quản trị viên.' }}
                            </div>
                        @else
                            <div class="booking-stepper mb-4">
                                <div class="booking-step-item {{ $curRank > 1 ? 'completed' : ($curRank === 1 ? 'active' : '') }}">
                                    <span class="step-num">{!! $curRank > 1 ? '<i class="fa fa-check"></i>' : '1' !!}</span>
                                    <span>Tiếp Nhận Đơn</span>
                                </div>
                                <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
                                <div class="booking-step-item {{ $curRank > 2 ? 'completed' : ($curRank === 2 ? 'active' : '') }}">
                                    <span class="step-num">{!! $curRank > 2 ? '<i class="fa fa-check"></i>' : '2' !!}</span>
                                    <span>Đã Xác Nhận Giữ Phòng</span>
                                </div>
                                <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
                                <div class="booking-step-item {{ $curRank > 3 ? 'completed' : ($curRank === 3 ? 'active' : '') }}">
                                    <span class="step-num">{!! $curRank > 3 ? '<i class="fa fa-check"></i>' : '3' !!}</span>
                                    <span>Đã Nhận Phòng</span>
                                </div>
                                <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
                                <div class="booking-step-item {{ $curRank >= 4 ? 'completed' : '' }}">
                                    <span class="step-num">{!! $curRank >= 4 ? '<i class="fa fa-check"></i>' : '4' !!}</span>
                                    <span>Hoàn Tất Lưu Trú</span>
                                </div>
                            </div>
                        @endif

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <p class="mb-2"><strong>Hạng phòng:</strong> {{ optional($foundBooking->room)->name ?? ('Phòng #' . $foundBooking->room_id) }}</p>
                                <p class="mb-2"><strong>Khách sạn:</strong> {{ optional($foundBooking->hotel)->name ?? optional(optional($foundBooking->room)->hotel)->name ?? 'Hotelier Resort' }}</p>
                                <p class="mb-2"><strong>Khách hàng:</strong> {{ $foundBooking->name }}</p>
                                <p class="mb-0"><strong>Liên hệ:</strong> {{ $foundBooking->email }} · <span class="tabular-nums">{{ $foundBooking->phone_number }}</span></p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-2"><strong>Ngày nhận phòng:</strong> <span class="tabular-nums">{{ date('d/m/Y', strtotime($foundBooking->check_in_date)) }}</span></p>
                                <p class="mb-2"><strong>Ngày trả phòng:</strong> <span class="tabular-nums">{{ date('d/m/Y', strtotime($foundBooking->check_out_date)) }}</span></p>
                                <p class="mb-2"><strong>Quy mô:</strong> <span class="tabular-nums">{{ $foundBooking->total_nights ?? 1 }} đêm · {{ $foundBooking->quantity ?? 1 }} phòng</span></p>
                                <p class="mb-0"><strong>Tổng thanh toán:</strong> <strong class="text-primary tabular-nums">{{ number_format($foundBooking->total_price ?? 0, 0, ',', '.') }} VNĐ</strong></p>
                            </div>
                        </div>

                        @if($foundBooking->note || $foundBooking->message)
                            <div class="p-3 mb-4 rounded" style="background-color: var(--light);">
                                <strong class="text-dark d-block mb-1"><i class="fa fa-comment-dots text-primary me-2"></i>Ghi chú &amp; Yêu cầu của Quý khách:</strong>
                                <div class="text-muted small" style="white-space: pre-line;">{{ $foundBooking->note ?: $foundBooking->message }}</div>
                            </div>
                        @endif

                        @if(isset($siblingBookings) && $siblingBookings->count() > 1)
                            <div class="p-3 mb-4 rounded" style="background-color: var(--light);">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-dark">
                                        <i class="fa fa-layer-group text-primary me-1"></i>Đơn đặt gộp nhiều phòng ({{ $siblingBookings->count() }} hạng phòng · Mã nhóm: <code class="tabular-nums">{{ $foundBooking->transaction_ref }}</code>)
                                    </span>
                                    <span class="small fw-bold text-primary tabular-nums">
                                        Tổng nhóm còn hiệu lực: {{ number_format($siblingBookings->where('status', '!=', 'cancelled')->sum('total_price'), 0, ',', '.') }} VNĐ
                                    </span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm bg-white mb-0 align-middle">
                                        <thead class="small text-muted">
                                            <tr>
                                                <th>Mã phòng đơn</th>
                                                <th>Hạng phòng</th>
                                                <th>SL</th>
                                                <th>Thành tiền</th>
                                                <th>Trạng thái</th>
                                                <th class="text-end">Xem</th>
                                            </tr>
                                        </thead>
                                        <tbody class="small">
                                            @foreach($siblingBookings as $sib)
                                                <tr class="{{ $sib->id === $foundBooking->id ? 'table-warning' : '' }}">
                                                    <td class="fw-bold tabular-nums">#{{ $sib->booking_code }}</td>
                                                    <td>{{ optional($sib->room)->display_name ?? ('Phòng #' . $sib->room_id) }}</td>
                                                    <td class="tabular-nums">{{ $sib->room_number }} phòng</td>
                                                    <td class="fw-bold text-primary tabular-nums">{{ number_format($sib->total_price, 0, ',', '.') }} VNĐ</td>
                                                    <td><span class="badge bg-{{ $sib->status_badge }}">{{ $sib->status_label }}</span></td>
                                                    <td class="text-end">
                                                        @if($sib->id !== $foundBooking->id)
                                                            <a href="{{ route('booking.lookup', ['booking_code' => $sib->booking_code, 'contact' => $verifiedContact]) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Chi tiết</a>
                                                        @else
                                                            <span class="badge bg-dark">Đang xem</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 no-print" style="background-color: var(--light); padding: 16px; border-radius: 4px;">
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-dark py-2 px-3" onclick="window.print();">
                                    <i class="fa fa-print me-2"></i>In Phiếu Xác Nhận
                                </button>
                                @if(in_array($bStatus, ['pending', 'confirmed'], true))
                                    <button type="button" class="btn btn-outline-secondary py-2 px-3" data-bs-toggle="modal" data-bs-target="#lookupSpecialReqModal">
                                        <i class="fa fa-comment-dots me-1"></i>Gửi Yêu Cầu Đặc Biệt
                                    </button>
                                @endif
                                @if($foundBooking->room_id)
                                    <a href="{{ route('room.booking', $foundBooking->room_id) }}" class="btn btn-light py-2 px-3">
                                        <i class="fa fa-redo me-1"></i>Đặt Lại Phòng Này
                                    </a>
                                @endif
                            </div>

                            @if($pStatus !== 'paid' && in_array($bStatus, ['pending', 'confirmed'], true))
                                <a href="{{ route('payment.sandbox', ['booking_id' => $foundBooking->id, 'booking_code' => $foundBooking->booking_code]) }}"
                                   class="btn btn-primary py-2 px-4">
                                    <i class="fa fa-credit-card me-2"></i>Thanh Toán Trực Tuyến
                                </a>
                            @elseif($bStatus === 'checked_out' && $foundBooking->room_id)
                                <a href="{{ route('room.detail', $foundBooking->room_id) }}" class="btn btn-primary py-2 px-4">
                                    <i class="fa fa-star me-2"></i>Xem &amp; Đánh Giá Hạng Phòng
                                </a>
                            @endif
                        </div>

                        @if($canCancelLookup)
                            <div class="mt-4 p-3 rounded" style="background-color: var(--light);">
                                <h3 class="h5 mb-2">Yêu Cầu Hủy Đặt Phòng</h3>
                                <p class="text-muted mb-3">
                                    Đơn đặt phòng đang ở trạng thái được phép hủy miễn phí trước 24 giờ so với giờ nhận phòng tiêu chuẩn (14:00).
                                    @if($foundBooking->free_cancel_deadline)
                                        <strong class="text-success d-block mt-1 small">
                                            <i class="fa fa-clock me-1"></i>Hạn chót hủy miễn phí: {{ $foundBooking->free_cancel_deadline->format('H:i \n\g\à\y d/m/Y') }}
                                        </strong>
                                    @endif
                                </p>
                                <form action="{{ route('booking.lookup.cancel') }}" method="POST" onsubmit="return confirm('Xác nhận hủy đơn đặt phòng #{{ $foundBooking->booking_code }}?');">
                                    @csrf
                                    <input type="hidden" name="booking_code" value="{{ $foundBooking->booking_code }}">
                                    <input type="hidden" name="contact" value="{{ $verifiedContact }}">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-md-8">
                                            <input type="text" name="cancel_reason" class="form-control" value="Thay đổi lịch trình cá nhân" placeholder="Nhập lý do hủy đơn..." required>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-danger w-100 py-2">
                                                Hủy Đơn Đặt Phòng
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Hình ảnh không gian nghỉ dưỡng Hotelier --}}
        <div class="row g-3 mt-2 no-print" data-reveal>
            <div class="col-md-3 col-6">
                <img src="{{ asset('hotelier/img/room-1.jpg') }}" alt="Không gian phòng Deluxe" class="w-100 rounded" style="height: 160px; object-fit: cover;">
            </div>
            <div class="col-md-3 col-6">
                <img src="{{ asset('hotelier/img/room-2.jpg') }}" alt="Không gian phòng Suite" class="w-100 rounded" style="height: 160px; object-fit: cover;">
            </div>
            <div class="col-md-3 col-6">
                <img src="{{ asset('hotelier/img/room-3.jpg') }}" alt="Không gian phòng Family" class="w-100 rounded" style="height: 160px; object-fit: cover;">
            </div>
            <div class="col-md-3 col-6">
                <img src="{{ asset('hotelier/img/about-1.jpg') }}" alt="Khu nghỉ dưỡng Hotelier" class="w-100 rounded" style="height: 160px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')
<script>
    (function () {
        var codeInput = document.getElementById('lookup_code');
        var contactInput = document.getElementById('lookup_contact');
        var historyBox = document.getElementById('recentLookupHistoryBox');
        var historyPills = document.getElementById('recentLookupPills');

        if (codeInput) {
            codeInput.addEventListener('input', function () {
                this.value = this.value.trim().toUpperCase();
            });
        }

        @if(!empty($foundBooking))
            if (window.saveRecentBookingLookup) {
                window.saveRecentBookingLookup(@json($foundBooking->booking_code), @json($verifiedContact));
            }
        @endif

        try {
            var raw = localStorage.getItem('hotelier_recent_bookings');
            var list = raw ? JSON.parse(raw) : [];
            if (Array.isArray(list) && list.length > 0 && historyBox && historyPills) {
                historyBox.classList.remove('d-none');
                historyPills.innerHTML = list.map(function (item) {
                    var safeCode = (item.code || '').replace(/"/g, '');
                    var safeContact = (item.contact || '').replace(/"/g, '');
                    return '<button type="button" class="btn btn-sm btn-light py-1 px-2 tabular-nums js-fill-recent-lookup" data-code="'
                        + safeCode + '" data-contact="' + safeContact + '">'
                        + '<i class="fa fa-bookmark text-primary me-1"></i>' + safeCode + '</button>';
                }).join('');

                document.querySelectorAll('.js-fill-recent-lookup').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        if (codeInput) codeInput.value = this.getAttribute('data-code') || '';
                        if (contactInput && this.getAttribute('data-contact')) {
                            contactInput.value = this.getAttribute('data-contact');
                        }
                    });
                });
            }
        } catch (e) {}
    })();
</script>

@if(!empty($foundBooking) && in_array($bStatus, ['pending', 'confirmed'], true))
<div class="modal fade" id="lookupSpecialReqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('booking.special_request', $foundBooking->id) }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="booking_code" value="{{ $foundBooking->booking_code }}">
            <input type="hidden" name="email" value="{{ $foundBooking->email }}">
            <div class="modal-header bg-dark text-white">
                <h3 class="h5 modal-title text-white mb-0">Yêu cầu đặc biệt cho đơn #{{ $foundBooking->booking_code }}</h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Khách sạn sẽ tiếp nhận yêu cầu và hỗ trợ chu đáo trước giờ Quý khách nhận phòng (ví dụ: giờ đến trễ, cần phòng tầng cao, giường phụ...).</p>
                @include('frontend.partials.late_arrival_fields', ['lateBooking' => $foundBooking])
                <div class="mb-0">
                    <label class="form-label fw-bold">Nội dung yêu cầu đặc biệt</label>
                    <textarea name="note" rows="3" class="form-control" placeholder="Nhập ghi chú yêu cầu của Quý khách..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane me-1"></i>Gửi yêu cầu</button>
            </div>
        </form>
    </div>
</div>
@endif

@endsection
