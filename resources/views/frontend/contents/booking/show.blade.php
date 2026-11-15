@extends('frontend.layouts.app')

@section('title', 'Chi tiết đơn đặt phòng ' . ($booking->booking_code ?: ('#' . $booking->id)))

@section('content')
@php
    $bStatus = $booking->booking_status ?? 'pending';
    $pStatus = $booking->payment_status ?? 'unpaid';
    $canCancel = $booking->canBeCancelledByGuest();
    $canPaySandbox = in_array($bStatus, ['pending', 'confirmed', 'checked_in'], true) && $pStatus !== 'paid';
    $canReview = ($bStatus === 'checked_out');
    $currentGuestId = Auth::id() ?: Auth::guard('guest')->id();
@endphp
<!-- Page Header Start -->
<div class="container-fluid page-header mb-4 p-0" style="background-image: url({{ asset('hotelier/img/carousel-1.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-4">
            <h1 class="text-white mb-3">Đơn Đặt Phòng {{ $booking->booking_code ?: ('BK-' . $booking->id) }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    @if($currentGuestId)
                        <li class="breadcrumb-item"><a href="{{ route('user.booking', $currentGuestId) }}">Lịch sử đặt phòng</a></li>
                    @endif
                    <li class="breadcrumb-item text-white active" aria-current="page">{{ \App\Services\BookingService::statusLabel($bStatus) }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<section class="py-5">
    <div class="container">
        {{-- Thanh tiến trình trạng thái trực quan (4-Step Visual Status Stepper) --}}
        @php
            $showStepRank = ['pending' => 1, 'confirmed' => 2, 'checked_in' => 3, 'checked_out' => 4, 'cancelled' => 0][$bStatus] ?? 1;
        @endphp
        @if($bStatus !== 'cancelled')
            <div class="booking-stepper mb-4">
                <div class="booking-step-item {{ $showStepRank > 1 ? 'completed' : ($showStepRank === 1 ? 'active' : '') }}">
                    <span class="step-num">{!! $showStepRank > 1 ? '<i class="fa fa-check"></i>' : '1' !!}</span>
                    <span>Tiếp Nhận Đơn</span>
                </div>
                <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
                <div class="booking-step-item {{ $showStepRank > 2 ? 'completed' : ($showStepRank === 2 ? 'active' : '') }}">
                    <span class="step-num">{!! $showStepRank > 2 ? '<i class="fa fa-check"></i>' : '2' !!}</span>
                    <span>Đã Xác Nhận Giữ Phòng</span>
                </div>
                <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
                <div class="booking-step-item {{ $showStepRank > 3 ? 'completed' : ($showStepRank === 3 ? 'active' : '') }}">
                    <span class="step-num">{!! $showStepRank > 3 ? '<i class="fa fa-check"></i>' : '3' !!}</span>
                    <span>Đã Nhận Phòng</span>
                </div>
                <i class="fa fa-chevron-right text-muted d-none d-md-inline"></i>
                <div class="booking-step-item {{ $showStepRank >= 4 ? 'completed' : '' }}">
                    <span class="step-num">{!! $showStepRank >= 4 ? '<i class="fa fa-check"></i>' : '4' !!}</span>
                    <span>Hoàn Tất Lưu Trú</span>
                </div>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white rounded p-4 mb-4" data-reveal>
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                        <h2 class="h5 mb-0">Thông Tin Phòng &amp; Lưu Trú</h2>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            @if(in_array($bStatus, ['pending', 'confirmed'], true))
                                <button type="button" class="btn btn-sm btn-outline-secondary no-print" data-bs-toggle="modal" data-bs-target="#specialReqModal">
                                    <i class="fa fa-comment-dots me-1"></i>Yêu Cầu Thêm
                                </button>
                            @endif
                            <button type="button" class="btn btn-sm btn-light no-print" onclick="window.print();">
                                <i class="fa fa-print me-1"></i>In Voucher Lưu Trú
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-primary no-print"
                                    onclick="window.downloadStayIcs && window.downloadStayIcs({ code: @json($booking->booking_code), hotel: @json(optional(optional($booking->room)->hotel)->name ?? 'Hotelier Pacific Resort'), room: @json(optional($booking->room)->name ?? 'Phòng nghỉ'), address: @json(optional(optional($booking->room)->hotel)->address ?? 'Việt Nam'), checkin: @json(date('Y-m-d', strtotime($booking->check_in_date))), checkout: @json(date('Y-m-d', strtotime($booking->check_out_date))) });">
                                <i class="fa fa-calendar-plus me-1"></i>Lưu Vào Lịch (.ics)
                            </button>
                            @if($booking->room_id)
                                <a href="{{ route('room.booking', $booking->room_id) }}" class="btn btn-sm btn-dark no-print">
                                    <i class="fa fa-redo me-1"></i>Đặt Lại Phòng
                                </a>
                            @endif
                            <span class="badge bg-primary py-2 px-3">{{ \App\Services\BookingService::statusLabel($bStatus) }}</span>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <p class="mb-2"><strong>Hạng phòng:</strong> {{ optional($booking->room)->name ?? ('Phòng #' . $booking->room_id) }}</p>
                            <p class="mb-2"><strong>Mã phòng:</strong> <span class="tabular-nums">{{ optional($booking->room)->room_code ?? ('RM-' . $booking->room_id) }}</span></p>
                            <p class="mb-2"><strong>Khách sạn:</strong> {{ optional(optional($booking->room)->hotel)->name ?? 'Hotelier Resort' }}</p>
                            <p class="mb-2"><strong>Số lượng khách:</strong> <span class="tabular-nums">{{ $booking->adults ?? 2 }} người lớn, {{ $booking->children ?? 0 }} trẻ em</span></p>
                            @if(!empty($booking->allocated_room_numbers))
                                <p class="mb-0"><strong class="text-success"><i class="fa fa-key me-1"></i>Số phòng vật lý đã gán:</strong> <span class="badge bg-success text-white py-1 px-2 tabular-nums">{{ $booking->allocated_room_numbers }}</span></p>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-2"><strong>Ngày nhận phòng:</strong> <span class="tabular-nums">{{ date('d/m/Y', strtotime($booking->check_in_date)) }}</span></p>
                            <p class="mb-2"><strong>Ngày trả phòng:</strong> <span class="tabular-nums">{{ date('d/m/Y', strtotime($booking->check_out_date)) }}</span></p>
                            <p class="mb-2"><strong>Số đêm lưu trú:</strong> <span class="tabular-nums">{{ $booking->total_nights ?? 1 }} đêm ({{ $booking->quantity ?? 1 }} phòng)</span></p>
                            @if(!empty($booking->late_arrival_status))
                                <p class="mb-2">
                                    <strong>Check-in muộn:</strong>
                                    <span class="tabular-nums">dự kiến đến {{ \Carbon\Carbon::parse($booking->expected_arrival_date)->format('d/m/Y') }}</span>
                                    <span class="badge {{ $booking->late_arrival_status === 'confirmed' ? 'bg-success' : ($booking->late_arrival_status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }} py-1 px-2">{{ $booking->late_arrival_label }}</span>
                                    @if($booking->held_nights > 0)
                                        <span class="text-muted d-block small tabular-nums mt-1">Gồm {{ $booking->held_nights }} đêm giữ phòng (tính trong tổng tiền)</span>
                                    @endif
                                </p>
                            @endif
                            <p class="mb-2"><strong>Phương thức thanh toán:</strong> {{ optional($booking->payment)->name ?? 'Thanh toán tại quầy' }}</p>
                            <p class="mb-0">
                                <strong>Trạng thái thanh toán:</strong>
                                <span class="badge {{ $pStatus === 'paid' ? 'bg-success text-white' : 'bg-dark text-white' }} py-1 px-2">
                                    {{ \App\Models\Frontend\BookingModel::PAYMENT_LABELS[$pStatus] ?? 'Chưa thanh toán' }}
                                </span>
                                @if(!empty($booking->payment_reference))
                                    <span class="text-muted d-block tabular-nums mt-1">Mã GD: {{ $booking->payment_reference }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Thẻ E-Voucher Điện Tử & Mã QR Check-in Tức Thì -->
                    <div class="border border-primary rounded p-3 mb-4 bg-light d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&margin=0&data={{ urlencode($booking->booking_code ?: ('BK-' . $booking->id)) }}"
                                 alt="QR Check-in" class="border rounded p-1 bg-white shadow-sm" width="85" height="85">
                            <div>
                                <h6 class="mb-1 text-primary fw-bold"><i class="fa fa-qrcode me-1"></i>Phiếu Nhận Phòng Điện Tử (E-Voucher)</h6>
                                <p class="small text-muted mb-1">Xuất trình mã này khi làm thủ tục Check-in nhận phòng nhanh chóng.</p>
                                <span class="badge bg-white text-dark border tabular-nums">Mã đơn: {{ $booking->booking_code ?: ('BK-' . $booking->id) }}</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-primary btn-sm no-print" onclick="window.print();">
                                <i class="fa fa-print me-1"></i>In Phiếu Voucher
                            </button>
                        </div>
                    </div>

                    @if($booking->note || $booking->message)
                        <div class="p-3 mb-4 rounded" style="background-color: var(--light);">
                            <strong class="text-dark d-block mb-1"><i class="fa fa-comment-dots text-primary me-2"></i>Ghi chú &amp; Yêu cầu của Quý khách:</strong>
                            <div class="text-muted small" style="white-space: pre-line;">{{ $booking->note ?: $booking->message }}</div>
                        </div>
                    @endif

                    <div class="p-3 rounded" style="background-color: var(--light);">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tạm tính tiền phòng ({{ $booking->total_nights ?? 1 }} đêm):</span>
                            <strong class="tabular-nums">{{ number_format(($booking->total_price ?? 0) + ($booking->discount_amount ?? 0), 0, ',', '.') }} VNĐ</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-muted small">
                            <span>Thuế VAT (8%) &amp; Phí dịch vụ (5%):</span>
                            <span class="text-success"><i class="fa fa-check-circle me-1"></i>Đã bao gồm trong giá phòng</span>
                        </div>
                        @if(($booking->discount_amount ?? 0) > 0)
                            <div class="d-flex justify-content-between mb-2 text-primary">
                                <span>Giảm giá mã ưu đãi ({{ $booking->coupon_code }}):</span>
                                <strong class="tabular-nums">-{{ number_format($booking->discount_amount, 0, ',', '.') }} VNĐ</strong>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <strong class="text-dark">TỔNG TIỀN THANH TOÁN:</strong>
                            <span class="h4 text-primary fw-bold tabular-nums mb-0">{{ number_format($booking->total_price ?? 0, 0, ',', '.') }} VNĐ</span>
                        </div>
                    </div>

                    @if(isset($siblingBookings) && $siblingBookings->count() > 1)
                        <div class="p-3 mt-4 rounded" style="background-color: var(--light);">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-dark">
                                    <i class="fa fa-layer-group text-primary me-1"></i>Đơn đặt gộp nhiều phòng ({{ $siblingBookings->count() }} hạng phòng · Mã nhóm: <code class="tabular-nums">{{ $booking->transaction_ref }}</code>)
                                </span>
                                <span class="small fw-bold text-primary tabular-nums">
                                    Tổng nhóm còn hiệu lực: {{ number_format($siblingBookings->where('status', '!=', 'cancelled')->sum('total_price'), 0, ',', '.') }} VNĐ
                                </span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm bg-white mb-0 align-middle">
                                    <thead class="small text-muted">
                                        <tr>
                                            <th>Mã đơn</th>
                                            <th>Hạng phòng</th>
                                            <th>SL</th>
                                            <th>Thành tiền</th>
                                            <th>Trạng thái</th>
                                            <th class="text-end">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody class="small">
                                        @foreach($siblingBookings as $sib)
                                            <tr class="{{ $sib->id === $booking->id ? 'table-warning' : '' }}">
                                                <td class="fw-bold tabular-nums">#{{ $sib->booking_code }}</td>
                                                <td>{{ optional($sib->room)->display_name ?? ('Phòng #' . $sib->room_id) }}</td>
                                                <td class="tabular-nums">{{ $sib->room_number }} phòng</td>
                                                <td class="fw-bold text-primary tabular-nums">{{ number_format($sib->total_price, 0, ',', '.') }} VNĐ</td>
                                                <td><span class="badge bg-{{ $sib->status_badge }}">{{ $sib->status_label }}</span></td>
                                                <td class="text-end">
                                                    @if($sib->id !== $booking->id)
                                                        <a href="{{ route('user.booking.detail', $sib->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Xem đơn</a>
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
                </div>

                {{-- Nhật ký chuyển trạng thái --}}
                <div class="bg-white rounded p-4" data-reveal>
                    <h2 class="h5 mb-3">Lịch Sử Xử Lý Đơn Đặt Phòng</h2>
                    @if($booking->statusHistories && count($booking->statusHistories) > 0)
                        @foreach($booking->statusHistories as $hist)
                            <div class="p-3 mb-2 rounded d-flex justify-content-between align-items-center" style="background-color: var(--light);">
                                <div>
                                    <span class="badge bg-primary me-2 py-1 px-2">{{ \App\Services\BookingService::statusLabel($hist->to_status) }}</span>
                                    <span class="text-dark">{{ $hist->note }}</span>
                                </div>
                                <span class="text-muted tabular-nums">{{ $hist->created_at ? date('d/m/Y H:i', strtotime($hist->created_at)) : '' }}</span>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted mb-0">Đơn đặt phòng đang được xử lý.</p>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white rounded p-4 mb-4 text-center" data-reveal style="--delay: 50ms">
                    <h2 class="h6 text-muted mb-2">Mã QR Check-In Nhận Phòng</h2>
                    <div class="p-2 rounded d-inline-block mb-2" style="background-color: var(--light);">
                        <svg width="96" height="96" viewBox="0 0 110 110" xmlns="http://www.w3.org/2000/svg" aria-label="QR Check-in">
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
                    </div>
                    <strong class="d-block text-primary tabular-nums">{{ $booking->booking_code ?: ('BK-' . $booking->id) }}</strong>
                    <small class="text-muted">Xuất trình mã này khi làm thủ tục nhận phòng (từ 14:00)</small>
                </div>

                <div class="bg-white rounded p-4 mb-4" data-reveal style="--delay: 80ms">
                    <h2 class="h5 mb-3">Thông Tin Người Liên Hệ</h2>
                    <p class="mb-2"><strong>Họ tên:</strong> {{ $booking->name }}</p>
                    <p class="mb-2"><strong>Email:</strong> {{ $booking->email }}</p>
                    <p class="mb-2"><strong>Điện thoại:</strong> <span class="tabular-nums">{{ $booking->phone_number }}</span></p>
                    <p class="mb-0"><strong>Địa chỉ:</strong> {{ $booking->address }}</p>
                </div>

                @if($canPaySandbox)
                    <div class="bg-white rounded p-4 mb-4" data-reveal style="--delay: 140ms">
                        <h2 class="h5 mb-2">Thanh Toán Trực Tuyến</h2>
                        <p class="text-muted mb-3">Đơn đặt phòng này hiện chưa thanh toán trực tuyến. Quý khách có thể thực hiện thanh toán qua cổng Sandbox VNPay ngay dưới đây:</p>
                        <a href="{{ route('payment.sandbox', ['booking_id' => $booking->id, 'booking_code' => $booking->booking_code, 'total_price' => $booking->total_price]) }}"
                           class="btn btn-primary w-100 py-2">
                            Thanh Toán Sandbox ({{ number_format($booking->total_price ?? 0, 0, ',', '.') }} VNĐ)
                        </a>
                    </div>
                @endif

                @if($canReview)
                    <div class="bg-white rounded p-4 mb-4" data-reveal style="--delay: 180ms">
                        <h2 class="h5 mb-3">Đánh Giá Trải Nghiệm Lưu Trú</h2>
                        @if($booking->starRating && !empty($booking->starRating->admin_reply))
                            <div class="p-3 mb-3 rounded small" style="background-color: var(--light);">
                                <strong class="d-block text-dark mb-1"><i class="fa fa-reply text-primary me-1"></i>Phản hồi từ Ban quản lý khách sạn:</strong>
                                <span class="text-muted">{{ $booking->starRating->admin_reply }}</span>
                            </div>
                        @endif
                        <form action="{{ route('rating') }}" method="POST">
                            @csrf
                            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Mức độ hài lòng (1 - 5 sao):</label>
                                <select name="rating" class="form-select">
                                    @for($star = 5; $star >= 1; $star--)
                                        <option value="{{ $star }}" {{ (int)optional($booking->starRating)->rating === $star ? 'selected' : '' }}>
                                            {{ $star }} Sao ({{ $star === 5 ? 'Tuyệt vời' : ($star === 4 ? 'Rất tốt' : ($star === 3 ? 'Hài lòng' : 'Cần cải thiện')) }})
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nhận xét của Quý khách:</label>
                                <textarea name="comment" rows="3" class="form-control" placeholder="Chia sẻ cảm nhận về phòng và dịch vụ..." required>{{ optional($booking->starRating)->description ?: optional($booking->starRating)->comment }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2">
                                {{ $booking->starRating ? 'Cập nhật đánh giá' : 'Gửi đánh giá phòng' }}
                            </button>
                        </form>
                    </div>
                @endif

                @if($canCancel)
                    <div class="bg-white rounded p-4 mb-4" data-reveal style="--delay: 220ms">
                        <h2 class="h5 mb-2">Hủy Đặt Phòng Theo Chính Sách</h2>
                        <p class="text-muted mb-2">
                            Đơn được hỗ trợ hủy miễn phí trực tuyến trước 24 giờ so với giờ nhận phòng tiêu chuẩn (14:00).
                            @if($booking->free_cancel_deadline)
                                <span class="d-block mt-1 text-success fw-bold small">
                                    <i class="fa fa-clock me-1"></i>Hạn chót hủy miễn phí: {{ $booking->free_cancel_deadline->format('H:i \n\g\à\y d/m/Y') }}
                                </span>
                            @endif
                        </p>
                        <form action="{{ route('user.booking.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Xác nhận hủy đơn đặt phòng này?');">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Lý do hủy:</label>
                                <textarea name="cancel_reason" rows="2" class="form-control" required>Thay đổi lịch trình công tác</textarea>
                            </div>
                            <button type="submit" class="btn btn-danger w-100 py-2">
                                Xác Nhận Hủy Đặt Phòng
                            </button>
                        </form>
                    </div>
                @elseif(in_array($booking->booking_status, ['pending', 'confirmed'], true) && $booking->free_cancel_deadline)
                    <div class="bg-white rounded p-4 mb-4" data-reveal style="--delay: 220ms">
                        <h2 class="h6 fw-bold mb-1 text-dark"><i class="fa fa-info-circle text-warning me-1"></i>Đã Quá Hạn Tự Hủy Trực Tuyến (SLA 24h)</h2>
                        <p class="small text-muted mb-0">
                            Hạn chót hủy trực tuyến miễn phí (<span class="tabular-nums">{{ $booking->free_cancel_deadline->format('H:i d/m/Y') }}</span>) đã qua. Quý khách cần hỗ trợ đổi lịch hoặc hủy đơn khẩn cấp vui lòng liên hệ qua Hotline <strong class="tabular-nums">+84 1900 6868</strong>.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Modal Gửi yêu cầu đặc biệt / Bổ sung ghi chú --}}
@if(in_array($bStatus, ['pending', 'confirmed'], true))
<div class="modal fade" id="specialReqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('booking.special_request', $booking->id) }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="booking_code" value="{{ $booking->booking_code }}">
            <input type="hidden" name="email" value="{{ $booking->email }}">
            <div class="modal-header bg-dark text-white">
                <h3 class="h5 modal-title text-white mb-0">Yêu cầu đặc biệt cho đơn #{{ $booking->booking_code }}</h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Khách sạn sẽ tiếp nhận yêu cầu và chuẩn bị chu đáo trước giờ Quý khách nhận phòng (ví dụ: giờ đến trễ, cần phòng tầng cao, giường phụ...).</p>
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

@endsection
