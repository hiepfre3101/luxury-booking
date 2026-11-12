@extends('admin.layouts.dashboard')
@section('title', 'Chỉnh Sửa Đơn Đặt Phòng #' . ($booking->booking_code ?: $booking->id))
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Chỉnh Sửa Đơn Đặt Phòng #{{ $booking->booking_code ?: ('BK-' . $booking->id) }}</h1>
    <a href="{{ route('admin.booking.show', $booking->id) }}" class="btn btn-sm btn-secondary ">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Xem Chi Tiết Đơn
    </a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Cập Nhật Thông Tin Đặt Phòng</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.booking.update', $booking->id) }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Phòng Đặt <span class="text-danger">*</span></label>
                    <select name="room_id" id="admEditRoomId" class="form-control" required>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}" {{ (int)old('room_id', $booking->room_id) === (int)$r->id ? 'selected' : '' }}>
                                [{{ optional($r->hotel)->name }}] {{ $r->room_code }} - {{ $r->display_name }} ({{ number_format($r->final_price) }}đ/đêm)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Tài Khoản Khách Hàng</label>
                    <select name="guest_id" class="form-control">
                        <option value="">-- Khách vãng lai --</option>
                        @foreach($guests as $g)
                            <option value="{{ $g->id }}" {{ (int)old('guest_id', $booking->guest_id) === (int)$g->id ? 'selected' : '' }}>
                                {{ $g->display_name }} ({{ $g->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Ngày nhận phòng <span class="text-danger">*</span></label>
                    <input type="date" name="check_in_date" id="admEditCheckin" value="{{ old('check_in_date', \Carbon\Carbon::parse($booking->check_in_date)->format('Y-m-d')) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Ngày trả phòng <span class="text-danger">*</span></label>
                    <input type="date" name="check_out_date" id="admEditCheckout" value="{{ old('check_out_date', \Carbon\Carbon::parse($booking->check_out_date)->format('Y-m-d')) }}" class="form-control" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số lượng phòng đặt <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="room_number" id="admEditQty" value="{{ old('room_number', $booking->room_number) }}" min="1" class="form-control" required>
                        <div class="input-group-append"><span class="input-group-text">phòng</span></div>
                    </div>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số lượng Người lớn <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="adult_number" value="{{ old('adult_number', $booking->adult_number) }}" min="1" class="form-control" required>
                        <div class="input-group-append"><span class="input-group-text">người</span></div>
                    </div>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số lượng Trẻ em (&lt; 12 tuổi)</label>
                    <div class="input-group">
                        <input type="number" name="children_number" value="{{ old('children_number', $booking->children_number) }}" min="0" class="form-control">
                        <div class="input-group-append"><span class="input-group-text">bé</span></div>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Họ và tên khách hàng <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $booking->name) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $booking->email) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số điện thoại</label>
                    <input type="text" name="phone" value="{{ old('phone', $booking->phone) }}" class="form-control">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Phương thức thanh toán</label>
                    <select name="payment_id" class="form-control">
                        @foreach($payments as $p)
                            <option value="{{ $p->id }}" {{ (int)$booking->payment_id === (int)$p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Trạng thái thanh toán</label>
                    <select name="payment_status" class="form-control">
                        @foreach(\App\Models\Frontend\BookingModel::PAYMENT_LABELS as $pKey => $pLabel)
                            <option value="{{ $pKey }}" {{ $booking->payment_status === $pKey ? 'selected' : '' }}>{{ $pLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Trạng thái đơn hiện tại: <span class="badge badge-{{ $booking->status_badge_class }}">{{ $booking->status_label }}</span></label>
                    @php
                        $allowedNext = \App\Models\Frontend\BookingModel::ALLOWED_TRANSITIONS[$booking->status] ?? [];
                    @endphp
                    <select name="status" class="form-control">
                        <option value="{{ $booking->status }}">Giữ nguyên ({{ $booking->status_label }})</option>
                        @foreach($allowedNext as $nxt)
                            <option value="{{ $nxt }}">Chuyển sang: {{ \App\Models\Frontend\BookingModel::STATUS_LABELS[$nxt] ?? $nxt }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Ghi chú của khách</label>
                    <textarea name="message" rows="2" class="form-control">{{ old('message', $booking->message) }}</textarea>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Ghi chú xử lý của Admin</label>
                    <textarea name="admin_note" rows="2" class="form-control">{{ old('admin_note', $booking->admin_note) }}</textarea>
                </div>
            </div>

            <!-- Hộp Báo Giá & Kiểm Tra Tồn Kho Trực Tiếp Khi Đổi Lịch / Đổi Phòng -->
            <div id="adminEditBookingLiveQuoteBox" class="alert alert-info mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-calculator mr-1"></i>
                        <strong>Kiểm tra tồn kho &amp; Tính lại giá tự động:</strong>
                        <span id="admEditQuoteStatusText" class="ml-1">Đang tải thông tin...</span>
                    </div>
                    <div class="font-weight-bold text-danger" style="font-size: 1.05rem;" id="admEditQuoteTotalText">
                        {{ number_format($booking->total_price) }} VNĐ
                    </div>
                </div>
            </div>

            <div class="text-right">
                <a href="{{ route('admin.booking') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" id="admEditSubmitBtn" class="btn btn-primary font-weight-bold">
                    <i class="fas fa-save mr-1"></i> Cập Nhật Đơn Đặt Phòng
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('js')
<script>
    $(document).ready(function () {
        function refreshEditBookingQuote() {
            var roomId = $('#admEditRoomId').val();
            var ci = $('#admEditCheckin').val();
            var co = $('#admEditCheckout').val();
            var qty = $('#admEditQty').val() || 1;
            if (!roomId || !ci || !co) return;
            $.getJSON("{{ route('booking.preview.pricing') }}", {
                room_id: roomId,
                checkin: ci,
                checkout: co,
                quantity: qty,
                ignore_booking_id: {{ (int)$booking->id }},
                coupon_code: @json($booking->coupon_code ?? '')
            }, function (res) {
                if (!res) return;
                var avail = parseInt(res.available_qty || 0, 10);
                var reqQty = parseInt(qty || 1, 10);
                $('#admEditQuoteStatusText').text(res.nights + ' đêm | Quỹ phòng khả dụng (đã tính cả đơn hiện tại): ' + avail + ' phòng');
                $('#admEditQuoteTotalText').text('Tổng tính lại: ' + Number(res.final_total || 0).toLocaleString('vi-VN') + ' VNĐ');
                if (reqQty > avail) {
                    $('#adminEditBookingLiveQuoteBox').removeClass('alert-info').addClass('alert-danger');
                    $('#admEditSubmitBtn').prop('disabled', true);
                    $('#admEditQuoteStatusText').html('<strong class="text-danger"><i class="fas fa-exclamation-triangle mr-1"></i>Hết phòng trống:</strong> Yêu cầu ' + reqQty + ' phòng nhưng chỉ còn ' + avail + ' phòng khả dụng trong khoảng thời gian này.');
                } else {
                    $('#adminEditBookingLiveQuoteBox').removeClass('alert-danger').addClass('alert-info');
                    $('#admEditSubmitBtn').prop('disabled', false);
                }
            });
        }
        $('#admEditCheckin').on('change', function () {
            var ciVal = $(this).val();
            if (ciVal) {
                var d = new Date(ciVal);
                d.setDate(d.getDate() + 1);
                var nextStr = d.toISOString().split('T')[0];
                $('#admEditCheckout').attr('min', nextStr);
                if ($('#admEditCheckout').val() <= ciVal) {
                    $('#admEditCheckout').val(nextStr);
                }
            }
        });
        $('#admEditRoomId, #admEditCheckin, #admEditCheckout, #admEditQty').on('change input', refreshEditBookingQuote);
        refreshEditBookingQuote();
    });
</script>
@endsection
