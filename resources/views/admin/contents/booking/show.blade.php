@extends('admin.layouts.dashboard')

@section('title', 'Chi Tiết & Xử Lý Đơn Đặt Phòng #' . ($booking->booking_code ?: $booking->id))

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <div>

        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">

            Đơn Đặt Phòng #{{ $booking->booking_code ?: ('BK-' . $booking->id) }}

            <span class="badge badge-{{ $booking->status_badge_class }} ml-2" style="font-size: 0.9rem;">{{ $booking->status_label }}</span>

        </h1>

        <p class="mb-0 text-muted small">Ngày tạo yêu cầu: {{ \Carbon\Carbon::parse($booking->booking_date ?: $booking->created_at)->format('d/m/Y H:i') }}</p>

    </div>

    <div class="d-flex flex-wrap align-items-center mt-2 mt-sm-0" style="gap: 0.5rem;">

        @if(in_array($booking->status, ['pending', 'confirmed', 'checked_in'], true) && isset($otherRooms) && $otherRooms->isNotEmpty())

            <button type="button" class="btn btn-sm btn-warning text-dark font-weight-bold shadow-sm mb-1" data-toggle="modal" data-target="#relocateModal">

                <i class="fas fa-exchange-alt mr-1"></i> Đổi Phòng Tại Chỗ

            </button>

        @endif

        <button type="button" class="btn btn-sm btn-dark shadow-sm mb-1" onclick="window.print();">

            <i class="fas fa-print fa-sm mr-1"></i> In Hóa Đơn &amp; Phiếu Lưu Trú

        </button>

        <a href="{{ route('admin.booking.edit', $booking->id) }}" class="btn btn-sm btn-primary shadow-sm mb-1">

            <i class="fas fa-edit fa-sm mr-1"></i> Sửa Thông Tin Đơn

        </a>

        <a href="{{ route('admin.booking') }}" class="btn btn-sm btn-secondary shadow-sm mb-1">

            <i class="fas fa-arrow-left fa-sm mr-1"></i> Quay Lại Danh Sách

        </a>

    </div>

</div>

<div class="row">

    <!-- Cột trái: Thông tin chi tiết khách hàng, phòng, thanh toán -->

    <div class="col-lg-7">

        <div class="card mb-4">

            <div class="card-header py-3">

                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle mr-1"></i> Thông Tin Chi Tiết Đặt Phòng</h6>

            </div>

            <div class="card-body">

                <div class="row mb-3">

                    <div class="col-sm-6">

                        <h6 class="font-weight-bold text-gray-800 border-bottom pb-2">Thông Tin Khách Hàng</h6>

                        <p class="mb-1"><strong>Họ tên:</strong> {{ $booking->name }}</p>

                        <p class="mb-1"><strong>Email:</strong> {{ $booking->email }}</p>

                        <p class="mb-1"><strong>Số điện thoại:</strong> {{ $booking->phone ?: 'Chưa cập nhật' }}</p>

                        <p class="mb-1"><strong>Địa chỉ:</strong> {{ $booking->address ?: 'Chưa cập nhật' }}</p>

                        @if($booking->guest)

                            <p class="mb-0"><a href="{{ route('admin.guest.show', $booking->guest->id) }}" class="small font-weight-bold">Xem hồ sơ tài khoản khách hàng &rarr;</a></p>

                        @endif

                    </div>

                    <div class="col-sm-6">

                        <h6 class="font-weight-bold text-gray-800 border-bottom pb-2">Thông Tin Phòng & Lưu Trú</h6>

                        <p class="mb-1"><strong>Khách sạn:</strong> {{ optional($booking->hotel)->name ?? 'Luxury Hotel' }}</p>

                        <p class="mb-1"><strong>Phòng:</strong> {{ optional($booking->room)->display_name ?? 'Phòng tiêu chuẩn' }} ({{ optional($booking->room)->room_code }})</p>

                        <p class="mb-1"><strong>Số lượng:</strong> {{ $booking->room_number }} phòng ({{ $booking->adult_number }} người lớn, {{ $booking->children_number }} trẻ em)</p>

                        @if(!empty($booking->allocated_room_numbers))

                            <p class="mb-1"><strong>Phòng vật lý đã gán:</strong> <span class="badge badge-success font-weight-bold p-1"><i class="fas fa-key mr-1"></i>{{ $booking->allocated_room_numbers }}</span></p>

                        @endif

                        <p class="mb-1"><strong>Nhận phòng:</strong> <span class="text-success font-weight-bold">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d/m/Y 14:00') }}</span></p>

                        <p class="mb-0"><strong>Trả phòng:</strong> <span class="text-danger font-weight-bold">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d/m/Y 12:00') }}</span> ({{ $booking->nights }} đêm)</p>

                    </div>

                </div>

                <!-- Chi Tiết Thanh Toán & Quyết Toán (Bảng full-width hiển thị rõ ràng, không bị ngắt dòng) -->
                <div class="pt-3 mt-3 border-top">
                    <h6 class="font-weight-bold text-gray-800 mb-3">
                        <i class="fas fa-file-invoice-dollar mr-1 text-primary"></i> Chi Tiết Thanh Toán & Quyết Toán
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered bg-light mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted font-weight-bold" style="width: 38%;">Phương thức thanh toán:</td>
                                    <td class="font-weight-bold text-gray-800">
                                        <i class="fas fa-wallet mr-1 text-secondary"></i> {{ optional($booking->payment)->name ?? 'Thanh toán tại quầy' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted font-weight-bold">Trạng thái thanh toán:</td>
                                    <td>
                                        <span class="badge badge-{{ $booking->payment_badge_class }} px-2 py-1 font-weight-bold">{{ $booking->payment_status_label }}</span>
                                        @if(!empty($booking->paid_at))
                                            <span class="small text-muted ml-2">(Thời điểm TT: {{ \Carbon\Carbon::parse($booking->paid_at)->format('d/m/Y H:i') }})</span>
                                        @endif
                                    </td>
                                </tr>
                                @if(!empty($booking->payment_reference))
                                <tr>
                                    <td class="text-muted font-weight-bold">Mã giao dịch / Tham chiếu:</td>
                                    <td><code>{{ $booking->payment_reference }}</code></td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="text-muted font-weight-bold">Tạm tính ({{ $booking->nights }} đêm &times; {{ $booking->room_number }} phòng):</td>
                                    <td class="font-weight-bold text-nowrap">{{ number_format($booking->subtotal_price ?: $booking->total_price) }} VNĐ</td>
                                </tr>
                                @if($booking->held_nights > 0)
                                @php
                                    $laSubtotal = (float)($booking->subtotal_price ?: $booking->total_price);
                                    $laHeldAmount = round($laSubtotal / max(1, (int)$booking->nights) * $booking->held_nights);
                                @endphp
                                <tr class="text-muted">
                                    <td class="pl-4 small">
                                        Trong đó: {{ $booking->held_nights }} đêm giữ phòng check-in muộn
                                        ({{ \Carbon\Carbon::parse($booking->check_in_date)->format('d/m') }} – {{ \Carbon\Carbon::parse($booking->expected_arrival_date)->subDay()->format('d/m') }})
                                    </td>
                                    <td class="small text-nowrap">{{ number_format($laHeldAmount) }} VNĐ</td>
                                </tr>
                                <tr class="text-muted">
                                    <td class="pl-4 small">Trong đó: {{ $booking->nights - $booking->held_nights }} đêm lưu trú thực tế</td>
                                    <td class="small text-nowrap">{{ number_format($laSubtotal - $laHeldAmount) }} VNĐ</td>
                                </tr>
                                @endif
                                @if($booking->status === 'no_show' && $booking->no_show_fee !== null)
                                <tr class="table-dark font-weight-bold">
                                    <td>Phí vắng mặt — {{ $booking->no_show_charge_nights }} đêm:</td>
                                    <td class="text-nowrap">{{ number_format($booking->no_show_fee) }} VNĐ</td>
                                </tr>
                                @php $nsRefund = max(0, (float)$booking->total_price - (float)$booking->no_show_fee); @endphp
                                @if($booking->payment_status === 'paid')
                                <tr class="table-warning font-weight-bold">
                                    <td>
                                        Cần hoàn lại cho khách (tổng tiền − phí vắng mặt):
                                        <div class="font-weight-normal text-muted small mt-1">Khách đã thanh toán {{ number_format($booking->total_price) }} VNĐ. Sau khi hoàn, giữ trạng thái "Đã thanh toán" để phí vắng mặt được tính vào thực thu.</div>
                                    </td>
                                    <td class="text-nowrap">{{ number_format($nsRefund) }} VNĐ</td>
                                </tr>
                                @elseif($booking->payment_status === 'unpaid')
                                <tr class="table-warning font-weight-bold">
                                    <td>
                                        Cần thu phí vắng mặt qua tiền cọc / thẻ bảo lãnh:
                                        <div class="font-weight-normal text-muted small mt-1">Sau khi thu, cập nhật trạng thái thanh toán sang "Đã thanh toán".</div>
                                    </td>
                                    <td class="text-nowrap">{{ number_format($booking->no_show_fee) }} VNĐ</td>
                                </tr>
                                @endif
                                @endif
                                @if($booking->discount_amount > 0)
                                <tr class="text-danger font-weight-bold">
                                    <td>Mã giảm giá ({{ $booking->coupon_code }}):</td>
                                    <td class="text-nowrap">-{{ number_format($booking->discount_amount) }} VNĐ</td>
                                </tr>
                                @endif
                                @if($booking->extra_charges > 0)
                                <tr class="text-info font-weight-bold">
                                    <td>
                                        Phụ thu Minibar / Dịch vụ:
                                        @if(!empty($booking->extra_charges_detail))
                                            <div class="font-weight-normal text-muted small mt-1"><em>&bull; {{ $booking->extra_charges_detail }}</em></div>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">+{{ number_format($booking->extra_charges) }} VNĐ</td>
                                </tr>
                                <tr class="table-success font-weight-bold">
                                    <td class="align-middle h6 font-weight-bold text-dark mb-0">QUYẾT TOÁN TẤT CẢ:</td>
                                    <td class="text-success h5 font-weight-bold text-nowrap align-middle mb-0">{{ number_format($booking->final_bill_total) }} VNĐ</td>
                                </tr>
                                @else
                                <tr class="table-warning font-weight-bold">
                                    <td class="align-middle h6 font-weight-bold text-dark mb-0">TỔNG THANH TOÁN:</td>
                                    <td class="text-danger h5 font-weight-bold text-nowrap align-middle mb-0">{{ number_format($booking->total_price) }} VNĐ</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Ghi Chú Khách Hàng & Ghi Chú Xử Lý Nội Bộ -->
                <div class="row pt-3 mt-3 border-top">
                    <div class="col-sm-6">
                        <h6 class="font-weight-bold text-gray-800 mb-2"><i class="fas fa-comment-dots mr-1 text-info"></i> Ghi Chú Của Khách Hàng</h6>
                        <div class="text-muted small bg-light p-3 rounded border" style="min-height: 70px;">
                            {{ $booking->message ?: 'Không có yêu cầu đặc biệt.' }}
                        </div>
                    </div>
                    <div class="col-sm-6 mt-3 mt-sm-0">
                        <h6 class="font-weight-bold text-gray-800 mb-2"><i class="fas fa-clipboard-list mr-1 text-warning"></i> Ghi Chú Xử Lý Nội Bộ</h6>
                        <div class="text-muted small bg-light p-3 rounded border" style="min-height: 70px;">
                            {{ $booking->admin_note ?: 'Chưa có ghi chú xử lý.' }}
                        </div>
                    </div>
                </div>
                @if(isset($siblingBookings) && $siblingBookings->count() > 1)

                    <div class="p-3 mt-4 rounded bg-light border">

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <h6 class="font-weight-bold text-primary mb-0">

                                <i class="fas fa-layer-group mr-1"></i> Đoàn Đặt Nhiều Phòng ({{ $siblingBookings->count() }} phòng · Mã nhóm: <code>{{ $booking->transaction_ref }}</code>)

                            </h6>

                            <span class="small font-weight-bold text-danger">

                                Tổng đoàn (còn hiệu lực): {{ number_format($siblingBookings->where('status', '!=', 'cancelled')->sum('total_price')) }} VNĐ

                            </span>

                        </div>

                        <div class="table-responsive">

                            <table class="table table-sm table-bordered bg-white mb-0">

                                <thead class="thead-light small">

                                    <tr>

                                        <th>Mã đơn</th>

                                        <th>Hạng phòng</th>

                                        <th>SL</th>

                                        <th>Thành tiền</th>

                                        <th>Trạng thái</th>

                                        <th>Chi tiết</th>

                                    </tr>

                                </thead>

                                <tbody class="small">

                                    @foreach($siblingBookings as $sib)

                                        <tr class="{{ $sib->id === $booking->id ? 'table-warning font-weight-bold' : '' }}">

                                            <td>#{{ $sib->booking_code }}</td>

                                            <td>{{ optional($sib->room)->display_name ?? ('Phòng #' . $sib->room_id) }}</td>

                                            <td>{{ $sib->room_number }} phòng</td>

                                            <td class="text-danger font-weight-bold">{{ number_format($sib->total_price) }} VNĐ</td>

                                            <td><span class="badge badge-{{ $sib->status_badge_class }}">{{ $sib->status_label }}</span></td>

                                            <td>

                                                @if($sib->id !== $booking->id)

                                                    <a href="{{ route('admin.booking.show', $sib->id) }}" class="btn btn-xs btn-outline-primary py-0 px-2">Mở đơn</a>

                                                @else

                                                    <span class="badge badge-dark">Đang mở</span>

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

        </div>

    </div>

    <!-- Cột phải: Bảng điều khiển chuyển trạng thái hợp lệ (State Machine) & Lịch sử xử lý -->

    <div class="col-lg-5">

        <div class="card mb-4 border-left-primary">

            <div class="card-header py-3">

                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-exchange-alt mr-1"></i> Xử Lý Quy Trình Đặt Phòng</h6>

            </div>

            <div class="card-body">

                @php

                    $allowedNext = \App\Models\Frontend\BookingModel::ALLOWED_TRANSITIONS[$booking->status] ?? [];
                    // Chỉ cho phép ghi nhận No-Show sau giờ chốt (qua nửa đêm ngày khách phải có mặt).
                    // Trước giờ chốt vẫn hiển thị lựa chọn nhưng khóa lại, kèm ngày được phép ghi nhận.
                    $noShowLockedUntil = null;
                    if (in_array('no_show', $allowedNext, true) && !$booking->canBeMarkedNoShow() && $booking->arrival_deadline_date) {
                        $noShowLockedUntil = $booking->arrival_deadline_date->copy()->addDay();
                    }

                @endphp

                @if(!empty($allowedNext))

                    <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST">

                        @csrf

                        <div class="form-group">

                            <label class="font-weight-bold text-gray-700">Chuyển sang trạng thái tiếp theo <span class="text-danger">*</span></label>

                            <select name="status" class="form-control font-weight-bold" required>

                                @foreach($allowedNext as $nextSt)

                                    @if($nextSt === 'no_show' && $noShowLockedUntil)
                                        <option value="no_show" disabled>
                                            &rarr; {{ \App\Models\Frontend\BookingModel::STATUS_LABELS['no_show'] }} (ghi nhận được từ 00:00 ngày {{ $noShowLockedUntil->format('d/m/Y') }})
                                        </option>
                                    @else
                                        <option value="{{ $nextSt }}">

                                            &rarr; {{ \App\Models\Frontend\BookingModel::STATUS_LABELS[$nextSt] ?? $nextSt }}

                                        </option>
                                    @endif

                                @endforeach

                            </select>

                            <small class="text-muted">Hệ thống chỉ hiển thị các bước chuyển trạng thái hợp lệ theo quy tắc nghiệp vụ.</small>
                            @if($noShowLockedUntil)
                                <small class="d-block text-warning mt-1">
                                    <i class="fas fa-user-clock mr-1"></i>
                                    Khách vẫn có thể đến nhận phòng đến hết ngày {{ $booking->arrival_deadline_date->format('d/m/Y') }}{{ $booking->hasConfirmedLateArrival() ? ' (ngày dự kiến đến đã xác nhận check-in muộn)' : '' }}.
                                    @if($booking->status === 'confirmed' && $booking->late_arrival_status !== \App\Models\Frontend\BookingModel::LATE_ARRIVAL_REQUESTED)
                                        Hệ thống tự ghi nhận vắng mặt lúc 00:30 ngày {{ $noShowLockedUntil->format('d/m/Y') }} nếu khách không đến.
                                    @endif
                                </small>
                            @endif

                        </div>

                        <div class="form-group">

                            <label class="font-weight-bold text-gray-700">Cập nhật trạng thái thanh toán</label>

                            <select name="payment_status" class="form-control">

                                @foreach(\App\Models\Frontend\BookingModel::PAYMENT_LABELS as $pKey => $pLabel)

                                    <option value="{{ $pKey }}" {{ $booking->payment_status === $pKey ? 'selected' : '' }}>{{ $pLabel }}</option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-group">

                            <label class="font-weight-bold text-gray-700">

                                <i class="fas fa-key text-primary mr-1"></i>Gán số phòng vật lý cụ thể

                            </label>

                            <input type="text" name="allocated_rooms" class="form-control"

                                   placeholder="Ví dụ: P.201, P.202..."

                                   value="{{ old('allocated_rooms', $booking->allocated_room_numbers) }}">

                            <small class="text-muted">Nhập số phòng thực tế bàn giao chìa khóa cho khách.</small>

                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-gray-700 mb-1 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-wine-bottle text-warning mr-1"></i>Phụ thu Minibar / Dịch vụ phát sinh</span>
                                <small class="text-muted font-weight-normal">Đơn vị: VNĐ</small>
                            </label>
                            <div class="input-group">
                                <input type="number" name="extra_charges" class="form-control" min="0" step="10000"
                                       placeholder="Ví dụ: 150000"
                                       value="{{ old('extra_charges', $booking->extra_charges ?: '') }}">
                                <div class="input-group-append"><span class="input-group-text font-weight-bold">VNĐ</span></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-gray-700 mb-1">
                                <i class="fas fa-concierge-bell text-secondary mr-1"></i>Chi tiết dịch vụ phát sinh
                            </label>
                            <input type="text" name="extra_charges_detail" class="form-control"
                                   placeholder="Ví dụ: 2 lon bia Minibar, giặt ủi đồ..."
                                   value="{{ old('extra_charges_detail', $booking->extra_charges_detail) }}">
                            <small class="text-muted">Nhập loại dịch vụ để in vào hóa đơn thanh toán cho khách.</small>
                        </div>

                        <div class="form-group">

                            <label class="font-weight-bold text-gray-700">Ghi chú xử lý / Lý do hủy</label>

                            <textarea name="admin_note" rows="3" class="form-control" placeholder="Nhập ghi chú xác nhận, nhận phòng hoặc lý do hủy...">{{ old('admin_note', $booking->admin_note) }}</textarea>

                        </div>

                        <button type="submit" class="btn btn-primary btn-block font-weight-bold">

                            <i class="fas fa-check-circle mr-1"></i> Xác Nhận Chuyển Trạng Thái

                        </button>

                    </form>

                @else

                    <div class="alert alert-secondary mb-0">

                        <i class="fas fa-lock mr-1"></i> Đơn đặt phòng đã ở trạng thái kết thúc (<strong>{{ $booking->status_label }}</strong>), không thể chuyển sang trạng thái khác.

                    </div>

                    @if($booking->status === 'no_show')
                        {{-- Lễ tân cập nhật thủ công trạng thái thanh toán sau khi hoàn tiền / thu phí No-Show (giữ nguyên status) --}}
                        <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" class="mt-3">
                            @csrf
                            <input type="hidden" name="status" value="no_show">
                            <div class="form-group mb-2">
                                <label class="font-weight-bold text-gray-700">Cập nhật trạng thái thanh toán (đối soát phí vắng mặt)</label>
                                <select name="payment_status" class="form-control">
                                    @foreach(\App\Models\Frontend\BookingModel::PAYMENT_LABELS as $pKey => $pLabel)
                                        <option value="{{ $pKey }}" {{ $booking->payment_status === $pKey ? 'selected' : '' }}>{{ $pLabel }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">"Đã thanh toán" = khách sạn đã giữ/thu được phí vắng mặt (tính vào thực thu).</small>
                            </div>
                            <button type="submit" class="btn btn-outline-primary btn-sm btn-block font-weight-bold">
                                <i class="fas fa-save mr-1"></i> Lưu Trạng Thái Thanh Toán
                            </button>
                        </form>
                    @endif

                @endif

            </div>

        </div>

        <!-- Check-in muộn (Late Arrival): xác nhận / từ chối, đơn giữ nguyên status -->
        @if(in_array($booking->status, ['pending', 'confirmed'], true))
            @php
                $laStatus = $booking->late_arrival_status;
                $laMinDate = \Carbon\Carbon::parse($booking->check_in_date)->format('Y-m-d');
                $laMaxDate = \Carbon\Carbon::parse($booking->check_out_date)->subDay()->format('Y-m-d');
                $laValue = $booking->expected_arrival_date
                    ? \Carbon\Carbon::parse($booking->expected_arrival_date)->format('Y-m-d')
                    : $laMinDate;
            @endphp
            <div class="card mb-4 {{ $laStatus === 'requested' ? 'border-left-warning' : 'border-left-info' }}">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-clock mr-1"></i> Check-in Muộn</h6>
                    @if($laStatus)
                        <span class="badge badge-{{ $laStatus === 'confirmed' ? 'success' : ($laStatus === 'rejected' ? 'danger' : 'warning') }} px-2 py-1">{{ $booking->late_arrival_label }}</span>
                    @endif
                </div>
                <div class="card-body">
                    @if($laStatus === 'requested')
                        <div class="alert alert-warning small">
                            Khách yêu cầu check-in muộn, dự kiến đến <strong>{{ \Carbon\Carbon::parse($booking->expected_arrival_date)->format('d/m/Y') }}</strong>
                            (gửi lúc {{ \Carbon\Carbon::parse($booking->late_arrival_requested_at)->format('d/m/Y H:i') }}).
                            @if(!empty($booking->late_arrival_note))
                                <div class="mt-1"><em>Ghi chú: {{ $booking->late_arrival_note }}</em></div>
                            @endif
                            <div class="mt-1">Hệ thống sẽ không tự ghi nhận vắng mặt cho đơn này cho tới khi yêu cầu được xử lý.</div>
                        </div>
                    @elseif($laStatus === 'confirmed')
                        <p class="small mb-3">
                            Đã xác nhận giữ phòng đến <strong>{{ \Carbon\Carbon::parse($booking->expected_arrival_date)->format('d/m/Y') }}</strong>
                            @if($booking->late_arrival_confirmed_at)
                                (lúc {{ \Carbon\Carbon::parse($booking->late_arrival_confirmed_at)->format('d/m/Y H:i') }})
                            @endif.
                            @if($booking->held_nights > 0)
                                <br>Đêm giữ phòng: <strong>{{ $booking->held_nights }} đêm</strong>, đã tính trong tổng tiền.
                            @endif
                            <br>Nếu khách không đến, sau ngày này hệ thống ghi nhận vắng mặt với phí <strong>{{ $booking->no_show_charge_nights }} đêm</strong>
                            (~{{ number_format($booking->nightly_rate * $booking->no_show_charge_nights) }} VNĐ).
                        </p>
                    @else
                        <p class="small text-muted mb-3">Dùng khi khách báo đến muộn qua điện thoại / email. Đơn giữ nguyên ngày nhận - trả phòng và tổng tiền.</p>
                    @endif

                    <form action="{{ route('admin.booking.late_arrival', $booking->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="font-weight-bold text-gray-700">Ngày khách dự kiến đến</label>
                            <input type="date" name="expected_arrival_date" class="form-control"
                                   value="{{ $laValue }}" min="{{ $laMinDate }}" max="{{ $laMaxDate }}">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold text-gray-700">Ghi chú / Lý do</label>
                            <input type="text" name="late_arrival_admin_note" class="form-control" maxlength="500"
                                   placeholder="Ví dụ: Khách báo chuyến bay hoãn, đến khoảng 22:00">
                        </div>
                        <div class="d-flex" style="gap: 0.5rem;">
                            <button type="submit" name="decision" value="approve" class="btn btn-success btn-sm font-weight-bold flex-fill">
                                <i class="fas fa-check mr-1"></i>{{ $laStatus === 'confirmed' ? 'Cập Nhật Ngày Đến' : 'Xác Nhận Check-in Muộn' }}
                            </button>
                            @if($laStatus === 'requested')
                                <button type="submit" name="decision" value="reject" class="btn btn-outline-danger btn-sm font-weight-bold flex-fill"
                                        onclick="return confirm('Từ chối yêu cầu check-in muộn của khách?');">
                                    <i class="fas fa-times mr-1"></i>Từ Chối
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- Nhật ký lịch sử chuyển trạng thái -->

        <div class="card mb-4">

            <div class="card-header py-3">

                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-1"></i> Lịch Sử Trạng Thái Đơn</h6>

            </div>

            <div class="card-body">

                @forelse($booking->statusHistories as $hist)

                    <div class="border-left-info pl-3 mb-3 pb-2 border-bottom">

                        <div class="small text-muted">{{ \Carbon\Carbon::parse($hist->created_at)->format('d/m/Y H:i:s') }} — {{ strtolower($hist->changed_by_type ?? '') === 'guest' ? 'Khách hàng' : 'Quản trị viên' }}</div>

                        <div class="font-weight-bold text-gray-800">

                            {{ $hist->from_status ? (\App\Models\Frontend\BookingModel::STATUS_LABELS[$hist->from_status] ?? $hist->from_status) . ' → ' : '' }}

                            <span class="text-primary">{{ \App\Models\Frontend\BookingModel::STATUS_LABELS[$hist->to_status] ?? $hist->to_status }}</span>

                        </div>

                        @if($hist->note)

                            <div class="small text-gray-600 mt-1">{{ $hist->note }}</div>

                        @endif

                    </div>

                @empty

                    <p class="text-muted small mb-0">Chưa có lịch sử chuyển trạng thái.</p>

                @endforelse

            </div>

        </div>

    </div>

</div>

<!-- Khung Chữ Ký Xác Nhận Khi In Hóa Đơn / Phiếu Đăng Ký Lưu Trú -->

<div class="d-none d-print-block mt-4 pt-4 border-top">

    <div class="row text-center">

        <div class="col-6">

            <strong>ĐẠI DIỆN KHÁCH SẠN / QUẢN TRỊ VIÊN</strong>

            <p class="small text-muted">(Ký, ghi rõ họ tên)</p>

            <div style="height: 70px;"></div>

        </div>

        <div class="col-6">

            <strong>KHÁCH HÀNG LƯU TRÚ</strong>

            <p class="small text-muted">(Ký xác nhận thông tin nhận/trả phòng)</p>

            <div style="height: 70px;"></div>

            <strong>{{ $booking->name }}</strong>

        </div>

    </div>

</div>

<style>

    @media print {

        #accordionSidebar, nav.topbar, footer.sticky-footer, .btn, form {

            display: none !important;

        }

        #content-wrapper, #content, .container-fluid {

            background: #fff !important;

            padding: 0 !important;

            margin: 0 !important;

        }

    }

</style>

@if(isset($otherRooms) && $otherRooms->isNotEmpty())

<div class="modal fade" id="relocateModal" tabindex="-1" role="dialog" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <form action="{{ route('admin.booking.relocate', $booking->id) }}" method="POST" class="modal-content">

            @csrf

            <div class="modal-header bg-warning text-dark">

                <h5 class="modal-title font-weight-bold"><i class="fas fa-bed mr-2"></i>Đổi Phòng Cho Khách (#{{ $booking->booking_code }})</h5>

                <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>

            <div class="modal-body">

                <div class="alert alert-info py-2 small">

                    <i class="fas fa-info-circle mr-1"></i>

                    Phòng hiện tại: <strong>{{ optional($booking->room)->display_name }}</strong> (Khách sạn: {{ optional($booking->hotel)->name }}).

                    Thời gian: <strong>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d/m/Y') }} &rarr; {{ \Carbon\Carbon::parse($booking->check_out_date)->format('d/m/Y') }}</strong> ({{ $booking->room_number }} phòng).

                </div>

                <div class="form-group">

                    <label class="font-weight-bold">Chọn phòng mới muốn chuyển sang <span class="text-danger">*</span></label>

                    <select name="new_room_id" class="form-control" required>

                        @foreach($otherRooms as $orm)

                            <option value="{{ $orm->id }}">

                                {{ $orm->display_name }} &bull; {{ optional($orm->hotel)->name }} (Giá: {{ number_format($orm->final_price) }}đ/đêm)

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="form-group mb-0">

                    <label class="font-weight-bold">Lý do đổi phòng</label>

                    <textarea name="relocate_reason" class="form-control" rows="3" placeholder="Ví dụ: Sự cố điều hòa phòng cũ, khách yêu cầu đổi phòng, nâng hạng phòng..."></textarea>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Đóng</button>

                <button type="submit" class="btn btn-warning btn-sm font-weight-bold text-dark"><i class="fas fa-check mr-1"></i> Xác Nhận Đổi Phòng</button>

            </div>

        </form>

    </div>

</div>

@endif

@endsection

