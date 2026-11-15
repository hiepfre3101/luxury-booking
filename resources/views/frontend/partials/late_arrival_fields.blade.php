{{--
    Ô "Check-in muộn" trong modal Yêu cầu đặc biệt.
    Tham số: $lateBooking (BookingModel)
--}}
@php
    $laId = 'lateArrival' . $lateBooking->id;
    $laStatus = $lateBooking->late_arrival_status;
    $laCheckIn = \Carbon\Carbon::parse($lateBooking->check_in_date);
@endphp

@if($laStatus === \App\Models\Frontend\BookingModel::LATE_ARRIVAL_CONFIRMED)
    <div class="alert alert-success small py-2 mb-3">
        <i class="fa fa-check-circle me-1"></i>
        Khách sạn đã xác nhận check-in muộn: giữ phòng đến ngày
        <strong class="tabular-nums">{{ \Carbon\Carbon::parse($lateBooking->expected_arrival_date)->format('d/m/Y') }}</strong>.
        @if($lateBooking->held_nights > 0)
            {{ $lateBooking->held_nights }} đêm giữ phòng vẫn được tính theo giá đã đặt.
        @endif
    </div>
@elseif($laStatus === \App\Models\Frontend\BookingModel::LATE_ARRIVAL_REQUESTED)
    <div class="alert alert-warning small py-2 mb-3">
        <i class="fa fa-clock me-1"></i>
        Yêu cầu check-in muộn (dự kiến đến <strong class="tabular-nums">{{ \Carbon\Carbon::parse($lateBooking->expected_arrival_date)->format('d/m/Y') }}</strong>) đang chờ khách sạn xác nhận. Quý khách có thể gửi lại để đổi ngày.
    </div>
@elseif($laStatus === \App\Models\Frontend\BookingModel::LATE_ARRIVAL_REJECTED)
    <div class="alert alert-danger small py-2 mb-3">
        <i class="fa fa-times-circle me-1"></i>
        Yêu cầu check-in muộn trước đó không được chấp nhận. Vui lòng nhận phòng đúng ngày {{ $laCheckIn->format('d/m/Y') }} hoặc liên hệ Hotline.
    </div>
@endif

@if($lateBooking->canRequestLateArrival())
    @php [$laMin, $laMax] = $lateBooking->late_arrival_date_range; @endphp
    <div class="form-check mb-2">
        <input type="checkbox" class="form-check-input" name="late_arrival" value="1" id="{{ $laId }}Check"
               onchange="var w=document.getElementById('{{ $laId }}Wrap');w.classList.toggle('d-none',!this.checked);w.querySelector('input').required=this.checked;var n=this.form.querySelector('textarea[name=note]');if(n){n.required=!this.checked;}">
        <label class="form-check-label fw-bold" for="{{ $laId }}Check">Check-in muộn</label>
    </div>
    <div id="{{ $laId }}Wrap" class="d-none mb-3 p-3 rounded" style="background-color: var(--light);">
        <label class="form-label fw-bold" for="{{ $laId }}Date">Ngày dự kiến đến nhận phòng <span class="text-danger">*</span></label>
        <input type="date" name="expected_arrival_date" id="{{ $laId }}Date" class="form-control tabular-nums"
               value="{{ $laMin->format('Y-m-d') }}" min="{{ $laMin->format('Y-m-d') }}" max="{{ $laMax->format('Y-m-d') }}">
        <p class="small text-muted mt-2 mb-0">
            Ngày nhận/trả phòng và tổng tiền của đơn giữ nguyên. Nếu Quý khách đến sau ngày {{ $laCheckIn->format('d/m/Y') }},
            các đêm khách sạn giữ phòng chờ Quý khách vẫn được tính theo giá phòng đã đặt
            (khoảng {{ number_format($lateBooking->nightly_rate, 0, ',', '.') }} VNĐ/đêm).
            Yêu cầu chỉ có hiệu lực sau khi khách sạn xác nhận.
        </p>
    </div>
@endif
