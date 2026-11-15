@extends('frontend.layouts.app')

@section('title', 'Lịch sử đặt phòng của tôi - Hotelier')

@section('content')
@php
    $currentGuestId = Auth::id() ?: Auth::guard('guest')->id();
    $currentStatus = $statusFilter ?? request('booking_status', request('status', ''));
    $statusCounts = [];
    $totalAllCount = 0;
    if ($currentGuestId) {
        $rawCounts = \App\Models\Frontend\BookingModel::where('guest_id', $currentGuestId)
            ->selectRaw('booking_status, COUNT(*) as aggregate')
            ->groupBy('booking_status')
            ->pluck('aggregate', 'booking_status')
            ->toArray();
        $statusCounts = $rawCounts;
        $totalAllCount = array_sum($rawCounts);
    }
    $statusTabs = [
        '' => 'Tất cả đơn (' . $totalAllCount . ')',
        'pending' => 'Chờ xác nhận (' . ($statusCounts['pending'] ?? 0) . ')',
        'confirmed' => 'Đã xác nhận (' . ($statusCounts['confirmed'] ?? 0) . ')',
        'checked_in' => 'Đã nhận phòng (' . ($statusCounts['checked_in'] ?? 0) . ')',
        'checked_out' => 'Đã trả phòng (' . ($statusCounts['checked_out'] ?? 0) . ')',
        'cancelled' => 'Đã hủy (' . ($statusCounts['cancelled'] ?? 0) . ')',
    ];
@endphp

<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ asset('hotelier/img/carousel-2.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="text-white mb-3">Lịch Sử Đặt Phòng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Quản lý đơn đặt phòng cá nhân</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<div class="container-fluid booking pb-3">
    <div class="container">
        <div class="bg-white rounded p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex flex-wrap align-items-center">
                @foreach($statusTabs as $stKey => $stLabel)
                    <a href="{{ route('user.booking', ['id' => $currentGuestId, 'booking_status' => $stKey]) }}"
                       class="btn btn-sm {{ (string)$currentStatus === (string)$stKey ? 'btn-primary' : 'btn-outline-dark' }} me-2 mb-1">
                        {{ $stLabel }}
                    </a>
                @endforeach
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form action="{{ route('user.booking', $currentGuestId) }}" method="GET" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="booking_status" value="{{ $currentStatus }}">
                    <input type="text" name="booking_code" value="{{ request('booking_code') }}" class="form-control form-control-sm text-uppercase tabular-nums" placeholder="Tìm mã BK-..." style="width: 170px; min-height: 36px;">
                    <button type="submit" class="btn btn-dark btn-sm py-2 px-3">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
                <a href="{{ route('search.index') }}" class="btn btn-primary btn-sm py-2 px-3">
                    <i class="fa fa-plus me-1"></i>Đặt thêm phòng mới
                </a>
            </div>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        @if(isset($bookings) && count($bookings) > 0)
            @foreach($bookings as $idx => $booking)
                @php
                    $bStatus = $booking->booking_status ?? ($booking->status ?? 'pending');
                    $canCancel = $booking->canBeCancelledByGuest();
                    $hasReviewed = !empty($booking->starRating);
                    $canReview = ($bStatus === 'checked_out') && !$hasReviewed;
                    $roomObj = $booking->room;
                    $hotelObj = $booking->hotel ?: optional($roomObj)->hotel;
                    $rName = optional($roomObj)->name ?? ($booking->room_name ?? ('Phòng #' . $booking->room_id));
                    $hName = optional($hotelObj)->name ?? ($booking->hotel_name ?? 'Hotelier Resort');
                    $rImgRaw = optional($roomObj)->image ?? $booking->room_image;
                    if ($roomObj && !empty($roomObj->main_image_url)) {
                        $roomImg = $roomObj->main_image_url;
                    } elseif (!empty($rImgRaw) && file_exists(public_path('Frontend/images/' . $rImgRaw))) {
                        $roomImg = asset('Frontend/images/' . $rImgRaw);
                    } elseif (!empty($rImgRaw) && file_exists(public_path('images/' . $rImgRaw))) {
                        $roomImg = asset('images/' . $rImgRaw);
                    } else {
                        $roomImg = asset('hotelier/img/room-1.jpg');
                    }
                @endphp
                <div class="bg-white rounded p-4 mb-4" data-reveal style="--delay: {{ ($idx % 4) * 60 }}ms">
                    <div class="d-flex flex-wrap justify-content-between align-items-center p-3 mb-3 rounded" style="background-color: var(--light);">
                        <div>
                            <strong class="text-primary me-3 tabular-nums">Mã đơn: {{ $booking->booking_code ?: ('BK-' . $booking->id) }}</strong>
                            <span class="text-muted tabular-nums">Ngày đặt: {{ $booking->created_at ? date('d/m/Y H:i', strtotime($booking->created_at)) : '' }}</span>
                        </div>
                        <div class="mt-2 mt-sm-0">
                            <span class="badge {{ $bStatus === 'cancelled' ? 'bg-danger text-white' : 'bg-primary' }} py-1 px-2">
                                {{ \App\Services\BookingService::statusLabel($bStatus) }}
                            </span>
                            @if(($booking->payment_status ?? 'unpaid') === 'paid')
                                <span class="badge bg-success text-white ms-1 py-1 px-2">Đã thanh toán</span>
                            @else
                                <span class="badge bg-dark text-white ms-1 py-1 px-2">Thanh toán tại quầy</span>
                            @endif
                        </div>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-md-3 mb-3 mb-md-0">
                            <img src="{{ $roomImg }}" onerror="this.onerror=null;this.src='{{ asset('hotelier/img/room-1.jpg') }}';" alt="{{ $rName }}" class="rounded w-100" style="height: 130px; object-fit: cover;">
                        </div>
                        <div class="col-md-5 mb-3 mb-md-0">
                            <h2 class="h5 mb-1">
                                <a href="{{ route('room.detail', $booking->room_id) }}" class="text-dark">{{ $rName }}</a>
                            </h2>
                            <p class="text-muted mb-2">{{ $hName }}</p>
                            <span class="d-block text-dark tabular-nums">
                                Nhận phòng: <strong>{{ date('d/m/Y', strtotime($booking->check_in_date)) }}</strong>
                                · Trả phòng: <strong>{{ date('d/m/Y', strtotime($booking->check_out_date)) }}</strong>
                                ({{ $booking->total_nights ?? 1 }} đêm · {{ $booking->room_number ?? ($booking->quantity ?? 1) }} phòng)
                            </span>
                            @if($hasReviewed && !empty($booking->starRating->admin_reply))
                                <div class="p-2 mt-2 rounded small" style="background-color: var(--light);">
                                    <strong class="text-dark"><i class="fa fa-reply text-primary me-1"></i>Phản hồi từ Khách sạn:</strong>
                                    <span class="text-muted">{{ $booking->starRating->admin_reply }}</span>
                                </div>
                            @endif
                            @if($booking->note || $booking->message)
                                <div class="p-2 mt-2 rounded small" style="background-color: var(--light);">
                                    <strong class="text-dark"><i class="fa fa-comment-dots text-primary me-1"></i>Yêu cầu của Quý khách:</strong>
                                    <span class="text-muted">{{ $booking->note ?: $booking->message }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="small text-muted mb-1 tabular-nums">
                                Tiền phòng ({{ $booking->total_nights ?? 1 }} đêm): <strong>{{ number_format($booking->subtotal_price ?: ($booking->total_price + ($booking->discount_amount ?? 0)), 0, ',', '.') }}đ</strong>
                            </div>
                            <div class="small text-muted mb-1">
                                <i class="fa fa-check-circle text-success me-1"></i>Đã gồm Thuế VAT &amp; Phí dịch vụ
                            </div>
                            @if(($booking->discount_amount ?? 0) > 0)
                                <span class="text-primary d-block small tabular-nums mb-1">
                                    <i class="fa fa-tag me-1"></i>Đã giảm ({{ $booking->coupon_code }}): -{{ number_format($booking->discount_amount, 0, ',', '.') }}đ
                                </span>
                            @endif
                            <h3 class="h4 text-primary tabular-nums mb-3">
                                {{ number_format($booking->total_price ?? $booking->room_price, 0, ',', '.') }} VNĐ
                            </h3>

                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                <a href="{{ route('user.booking.detail', $booking->id) }}" class="btn btn-outline-primary btn-sm">
                                    Chi tiết
                                </a>

                                @if(in_array($bStatus, ['pending', 'confirmed'], true))
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#requestModal{{ $booking->id }}">
                                        <i class="fa fa-comment-dots me-1"></i>Yêu cầu thêm
                                    </button>
                                @endif

                                @if(($booking->payment_status ?? 'unpaid') !== 'paid' && in_array($bStatus, ['pending', 'confirmed'], true))
                                    <a href="{{ route('payment.sandbox', ['booking_id' => $booking->id, 'booking_code' => $booking->booking_code]) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-credit-card me-1"></i>Thanh toán
                                    </a>
                                @endif

                                @if($booking->room_id && in_array($bStatus, ['checked_out', 'cancelled'], true))
                                    <a href="{{ route('room.booking', $booking->room_id) }}" class="btn btn-dark btn-sm">
                                        <i class="fa fa-redo me-1"></i>Đặt lại
                                    </a>
                                @endif

                                @if($canCancel)
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $booking->id }}">
                                        Hủy phòng
                                    </button>
                                @endif

                                @if($canReview)
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#reviewModal{{ $booking->id }}">
                                        <i class="fa fa-star me-1"></i>Đánh giá phòng
                                    </button>
                                @elseif($hasReviewed)
                                    <span class="badge bg-light text-dark py-2 px-3">
                                        <i class="fa fa-star text-primary me-1"></i>Đã đánh giá ({{ $booking->starRating->rating ?? ($booking->starRating->level ?? 5) }}/5)
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Hủy đặt phòng (Bootstrap 5) --}}
                @if($canCancel)
                    <div class="modal fade" id="cancelModal{{ $booking->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('user.booking.cancel', $booking->id) }}" method="POST" class="modal-content">
                                @csrf
                                <div class="modal-header bg-dark text-white">
                                    <h3 class="h5 modal-title text-white mb-0">Xác nhận hủy đặt phòng {{ $booking->booking_code }}</h3>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Bạn có chắc chắn muốn hủy đơn đặt phòng <strong>{{ $booking->booking_code }}</strong> ({{ $rName }})?</p>
                                    <div class="mb-0">
                                        <label class="form-label fw-bold">Lý do hủy phòng:</label>
                                        <textarea name="cancel_reason" rows="3" class="form-control" required>Thay đổi kế hoạch cá nhân</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                    <button type="submit" class="btn btn-danger">Xác nhận hủy đơn</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                {{-- Modal Gửi yêu cầu đặc biệt / Bổ sung ghi chú (Bootstrap 5) --}}
                @if(in_array($bStatus, ['pending', 'confirmed'], true))
                    <div class="modal fade" id="requestModal{{ $booking->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('booking.special_request', $booking->id) }}" method="POST" class="modal-content">
                                @csrf
                                <div class="modal-header bg-dark text-white">
                                    <h3 class="h5 modal-title text-white mb-0">Yêu cầu đặc biệt cho đơn #{{ $booking->booking_code }}</h3>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="text-muted small mb-3">Khách sạn sẽ tiếp nhận yêu cầu và chuẩn bị chu đáo trước giờ Quý khách nhận phòng (ví dụ: giờ đến trễ, cần phòng tầng cao, kê thêm giường...).</p>
                                    @include('frontend.partials.late_arrival_fields', ['lateBooking' => $booking])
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

                {{-- Modal Đánh giá phòng 1-5 sao (Bootstrap 5) --}}
                @if($canReview)
                    <div class="modal fade" id="reviewModal{{ $booking->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('rating') }}" method="POST" class="modal-content">
                                @csrf
                                <input type="hidden" name="hotel_id" value="{{ $booking->hotel_id }}">
                                <input type="hidden" name="room_id" value="{{ $booking->room_id }}">
                                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                <input type="hidden" name="guest_id" value="{{ $currentGuestId }}">
                                <div class="modal-header bg-dark text-white">
                                    <h3 class="h5 modal-title text-white mb-0">Đánh giá kỳ lưu trú: {{ $rName }}</h3>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3 text-center p-3 rounded" style="background-color: var(--light);">
                                        <label class="form-label fw-bold d-block mb-2">Chấm điểm trải nghiệm lưu trú của bạn:</label>
                                        <input type="hidden" name="rating" id="ratingInput{{ $booking->id }}" value="5">
                                        <div class="d-inline-flex gap-2 fs-3 mb-1 js-star-picker-group" data-target-input="ratingInput{{ $booking->id }}" data-target-label="ratingLabel{{ $booking->id }}">
                                            @for($st = 1; $st <= 5; $st++)
                                                <i class="fa fa-star text-primary js-star-picker-item" data-val="{{ $st }}" style="cursor: pointer;"></i>
                                            @endfor
                                        </div>
                                        <div class="small fw-bold text-primary" id="ratingLabel{{ $booking->id }}">5/5 Sao — Tuyệt vời, rất hài lòng</div>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label fw-bold">Nội dung nhận xét thực tế:</label>
                                        <div class="d-flex flex-wrap gap-1 mb-2">
                                            @foreach(['Phòng sạch sẽ, view đẹp', 'Nhân viên phục vụ nhiệt tình', 'Giường êm, cách âm tốt', 'Vị trí thuận tiện đi lại'] as $rvTag)
                                                <button type="button" class="btn btn-sm btn-light py-1 px-2 js-quick-review-chip"
                                                        data-target="reviewText{{ $booking->id }}" data-tag="{{ $rvTag }}">
                                                    + {{ $rvTag }}
                                                </button>
                                            @endforeach
                                        </div>
                                        <textarea name="description" id="reviewText{{ $booking->id }}" rows="3" class="form-control" placeholder="Chia sẻ trải nghiệm của bạn về phòng nghỉ, vệ sinh, thái độ phục vụ..." required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                    <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach

            <div class="mt-4">
                {{ $bookings->links() }}
            </div>
        @else
            <div class="bg-white rounded p-5 text-center" data-reveal>
                <h2 class="h4 mb-2">Bạn chưa có đơn đặt phòng nào trong mục này</h2>
                <p class="text-muted mb-4">Hãy khám phá các hạng phòng khách sạn đang có ưu đãi hấp dẫn ngay hôm nay.</p>
                <a href="{{ route('search.index') }}" class="btn btn-primary py-2 px-4">Tìm &amp; Đặt Phòng Ngay</a>
            </div>
        @endif
    </div>
</section>
@endsection

@section('js')
<script>
    (function () {
        var starLabels = {
            5: '5/5 Sao — Tuyệt vời, rất hài lòng',
            4: '4/5 Sao — Rất tốt, đáng tiền',
            3: '3/5 Sao — Hài lòng, đúng tiêu chuẩn',
            2: '2/5 Sao — Trung bình, cần khắc phục',
            1: '1/5 Sao — Chưa hài lòng'
        };

        document.querySelectorAll('.js-star-picker-group').forEach(function (group) {
            var inputId = group.getAttribute('data-target-input');
            var labelId = group.getAttribute('data-target-label');
            var stars = group.querySelectorAll('.js-star-picker-item');
            stars.forEach(function (star) {
                star.addEventListener('click', function () {
                    var val = parseInt(this.getAttribute('data-val') || '5', 10);
                    var inp = document.getElementById(inputId);
                    var lbl = document.getElementById(labelId);
                    if (inp) inp.value = String(val);
                    if (lbl) lbl.textContent = starLabels[val] || (val + '/5 Sao');
                    stars.forEach(function (s) {
                        var sVal = parseInt(s.getAttribute('data-val') || '1', 10);
                        s.className = 'fa fa-star js-star-picker-item ' + (sVal <= val ? 'text-primary' : 'text-muted');
                    });
                });
            });
        });

        document.querySelectorAll('.js-quick-review-chip').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = this.getAttribute('data-target');
                var tag = this.getAttribute('data-tag');
                var area = document.getElementById(targetId);
                if (!area || !tag) return;
                var cur = area.value.trim();
                if (cur.indexOf(tag) === -1) {
                    area.value = cur ? (cur + '. ' + tag) : tag;
                }
            });
        });
    })();
</script>
@endsection
