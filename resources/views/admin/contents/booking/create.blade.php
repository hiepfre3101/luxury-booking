@extends('admin.layouts.dashboard')
@section('title', 'Tạo Đơn Đặt Phòng Mới - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Tạo Đơn Đặt Phòng Mới (Tại Quầy / Điện Thoại)</h1>
    <a href="{{ route('admin.booking') }}" class="btn btn-sm btn-secondary ">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Quay Lại Danh Sách
    </a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thông Tin Đặt Phòng (Tự Động Kiểm Tra Quỹ Phòng Trống)</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.booking.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Chọn Phòng <span class="text-danger">*</span></label>
                    <select name="room_id" id="admCreateRoomId" class="form-control" required>
                        <option value="">-- Chọn phòng cần đặt --</option>
                        @foreach($rooms as $r)
                            @php $isRoomMaint = in_array($r->status, ['maintenance', 'inactive'], true); @endphp
                            <option value="{{ $r->id }}" data-price="{{ $r->final_price }}" {{ (int)old('room_id', request('room_id')) === (int)$r->id ? 'selected' : '' }} {{ $isRoomMaint ? 'disabled' : '' }}>
                                [{{ optional($r->hotel)->name }}] {{ $r->room_code }} - {{ $r->display_name }} ({{ number_format($r->final_price) }}đ/đêm - Quỹ: {{ $r->quantity }} phòng){{ $isRoomMaint ? ' — [ĐANG BẢO TRÌ / NGỪNG KD]' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Tài Khoản Khách Hàng (Tự động điền thông tin)</label>
                    <select name="guest_id" id="admCreateGuestSelect" class="form-control">
                        <option value="">-- Khách vãng lai (Không cần tài khoản) --</option>
                        @foreach($guests as $g)
                            <option value="{{ $g->id }}"
                                    data-name="{{ $g->display_name }}"
                                    data-email="{{ $g->email }}"
                                    data-phone="{{ $g->phone ?: $g->phone_number }}"
                                    {{ old('guest_id') == $g->id ? 'selected' : '' }}>
                                {{ $g->display_name }} ({{ $g->email }} - {{ $g->phone ?: $g->phone_number }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Ngày nhận phòng <span class="text-danger">*</span></label>
                    <input type="date" name="check_in_date" id="admCreateCheckin" value="{{ old('check_in_date', request('checkin', \Carbon\Carbon::tomorrow()->format('Y-m-d'))) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Ngày trả phòng <span class="text-danger">*</span></label>
                    <input type="date" name="check_out_date" id="admCreateCheckout" value="{{ old('check_out_date', request('checkout', \Carbon\Carbon::tomorrow()->addDays(2)->format('Y-m-d'))) }}" class="form-control" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số lượng phòng đặt <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="room_number" id="admCreateQty" value="{{ old('room_number', 1) }}" min="1" max="10" class="form-control" required>
                        <div class="input-group-append"><span class="input-group-text">phòng</span></div>
                    </div>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số lượng Người lớn <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="adult_number" value="{{ old('adult_number', 2) }}" min="1" max="20" class="form-control" required>
                        <div class="input-group-append"><span class="input-group-text">người</span></div>
                    </div>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số lượng Trẻ em (&lt; 12 tuổi)</label>
                    <div class="input-group">
                        <input type="number" name="children_number" value="{{ old('children_number', 0) }}" min="0" max="10" class="form-control">
                        <div class="input-group-append"><span class="input-group-text">bé</span></div>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Họ và tên khách hàng <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="admCreateName" value="{{ old('name') }}" class="form-control" placeholder="Nhập họ tên người nhận phòng" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Địa chỉ Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="admCreateEmail" value="{{ old('email') }}" class="form-control" placeholder="khachhang@gmail.com" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số điện thoại</label>
                    <input type="text" name="phone" id="admCreatePhone" value="{{ old('phone') }}" class="form-control" placeholder="0901234567">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Mã giảm giá (Nếu có)</label>
                    <select name="coupon_code" id="admCreateCoupon" class="form-control">
                        <option value="">-- Không áp dụng --</option>
                        @foreach($coupons as $c)
                            <option value="{{ $c->code }}" {{ old('coupon_code') === $c->code ? 'selected' : '' }}>
                                {{ $c->code }} - {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Phương thức thanh toán</label>
                    <select name="payment_id" class="form-control">
                        @foreach($payments as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Trạng thái thanh toán</label>
                    <select name="payment_status" class="form-control">
                        @foreach(\App\Models\Frontend\BookingModel::PAYMENT_LABELS as $pKey => $pLabel)
                            <option value="{{ $pKey }}">{{ $pLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Trạng thái đơn ban đầu</label>
                    <select name="status" class="form-control">
                        <option value="confirmed">Đã xác nhận</option>
                        <option value="pending">Chờ xác nhận</option>
                        <option value="checked_in">Đã nhận phòng</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Yêu cầu của khách hàng</label>
                    <textarea name="message" rows="2" class="form-control">{{ old('message') }}</textarea>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Ghi chú nội bộ Admin</label>
                    <textarea name="admin_note" rows="2" class="form-control">{{ old('admin_note') }}</textarea>
                </div>
            </div>

            <!-- Hộp Báo Giá & Tồn Kho Trực Tiếp Cho Quản Trị Viên -->
            <div id="adminBookingLiveQuoteBox" class="alert alert-info d-none mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-calculator mr-1"></i>
                        <strong>Kiểm tra tồn kho &amp; Tạm tính:</strong>
                        <span id="admQuoteStatusText" class="ml-1"></span>
                    </div>
                    <div class="font-weight-bold text-danger" style="font-size: 1.05rem;" id="admQuoteTotalText"></div>
                </div>
            </div>

            <div class="text-right">
                <a href="{{ route('admin.booking') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" id="admCreateSubmitBtn" class="btn btn-primary font-weight-bold">
                    <i class="fas fa-save mr-1"></i> Lưu Đơn Đặt Phòng
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('js')
<script>
    $(document).ready(function () {
        $('#admCreateGuestSelect').on('change', function () {
            var opt = $(this).find('option:selected');
            if (opt.val()) {
                $('#admCreateName').val(opt.data('name') || '');
                $('#admCreateEmail').val(opt.data('email') || '');
                $('#admCreatePhone').val(opt.data('phone') || '');
            }
        });

        function refreshAdminQuote() {
            var roomId = $('#admCreateRoomId').val();
            var ci = $('#admCreateCheckin').val();
            var co = $('#admCreateCheckout').val();
            var qty = $('#admCreateQty').val() || 1;
            var coupon = $('#admCreateCoupon').val() || '';
            if (!roomId || !ci || !co) {
                $('#adminBookingLiveQuoteBox').addClass('d-none');
                return;
            }
            $.getJSON("{{ route('booking.preview.pricing') }}", {
                room_id: roomId,
                checkin: ci,
                checkout: co,
                quantity: qty,
                coupon_code: coupon
            }, function (res) {
                if (!res) return;
                $('#adminBookingLiveQuoteBox').removeClass('d-none');
                var avail = parseInt(res.available_qty || 0, 10);
                var reqQty = parseInt(qty || 1, 10);
                var statusMsg = res.nights + ' đêm | Trống ' + avail + ' phòng';
                if (res.discount_amount > 0) {
                    statusMsg += ' | Đã giảm ' + Number(res.discount_amount).toLocaleString('vi-VN') + 'đ';
                }
                $('#admQuoteStatusText').text(statusMsg);
                $('#admQuoteTotalText').text('Tổng cộng: ' + Number(res.final_total || 0).toLocaleString('vi-VN') + ' VNĐ');
                if (reqQty > avail) {
                    $('#adminBookingLiveQuoteBox').removeClass('alert-info').addClass('alert-danger');
                    $('#admCreateSubmitBtn').prop('disabled', true);
                } else {
                    $('#adminBookingLiveQuoteBox').removeClass('alert-danger').addClass('alert-info');
                    $('#admCreateSubmitBtn').prop('disabled', false);
                }
            });
        }

        $('#admCreateCheckin').on('change', function () {
            var ciVal = $(this).val();
            if (ciVal) {
                var d = new Date(ciVal);
                d.setDate(d.getDate() + 1);
                var nextStr = d.toISOString().split('T')[0];
                $('#admCreateCheckout').attr('min', nextStr);
                if ($('#admCreateCheckout').val() <= ciVal) {
                    $('#admCreateCheckout').val(nextStr);
                }
            }
        });

        $('#admCreateRoomId, #admCreateCheckin, #admCreateCheckout, #admCreateQty, #admCreateCoupon').on('change input', refreshAdminQuote);
        refreshAdminQuote();
    });
</script>
@endsection
