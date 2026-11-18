@extends('admin.layouts.dashboard')
@section('title', 'Lịch Đặt Phòng - Quản Trị Khách Sạn')
@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" />
<style>
    .fc-event {
        cursor: pointer;
        padding: 3px 6px;
        font-size: 0.82rem;
        border-radius: 4px;
        border: none;
        color: #fff !important;
        margin-bottom: 2px;
    }
    .legend-dot {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-right: 5px;
    }
</style>
@endsection

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Lịch Đặt Phòng</h1>
        <p class="mb-0 text-muted small">Theo dõi lịch lưu trú từng phòng theo màu sắc trạng thái, nhấn vào lịch để xem chi tiết đơn đặt phòng.</p>
    </div>
    <div>
        <a href="{{ route('admin.booking.create') }}" class="btn btn-sm btn-primary ">
            <i class="fas fa-plus fa-sm mr-1"></i> Tạo Đơn Đặt Phòng Mới
        </a>
    </div>
</div>

<!-- Bộ lọc theo Khách sạn, Loại phòng, Phòng & Trạng thái -->
<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.room.detail') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Khách sạn / Chỗ nghỉ</label>
                <select name="hotel_id" id="adminCalHotelSelect" class="form-control form-control-sm">
                    <option value="">-- Tất cả khách sạn --</option>
                    @foreach($hotels as $h)
                        <option value="{{ $h->id }}" {{ (string)$hotelId === (string)$h->id ? 'selected' : '' }}>{{ $h->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Loại phòng</label>
                <select name="room_type_id" id="adminCalRoomTypeSelect" class="form-control form-control-sm">
                    <option value="">-- Tất cả loại phòng --</option>
                    @foreach($roomTypes as $rt)
                        <option value="{{ $rt->id }}" {{ (string)$roomTypeId === (string)$rt->id ? 'selected' : '' }}>{{ $rt->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Phòng cụ thể</label>
                <select name="room_id" id="adminCalRoomSelect" class="form-control form-control-sm">
                    <option value="">-- Tất cả phòng --</option>
                    @foreach($allRoomsForSelect as $r)
                        <option value="{{ $r->id }}" data-hotel-id="{{ $r->hotel_id }}" data-type-id="{{ $r->room_type_id }}" {{ (string)$roomId === (string)$r->id ? 'selected' : '' }}>
                            {{ $r->room_code ?: ('RM-' . $r->id) }} - {{ $r->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Trạng thái đơn</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="">-- Mọi trạng thái --</option>
                    @foreach(\App\Models\Frontend\BookingModel::STATUS_LABELS as $stKey => $stLabel)
                        <option value="{{ $stKey }}" {{ (string)$statusFilter === (string)$stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2">
                    <i class="fas fa-search mr-1"></i> Lọc Lịch
                </button>
                <a href="{{ route('admin.room.detail') }}" class="btn btn-sm btn-light border" title="Xóa bộ lọc">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>

        <!-- Chú thích màu sắc trạng thái -->
        <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center small">
            <strong class="mr-3 text-gray-700">Chú thích màu trạng thái:</strong>
            <span class="mr-3"><span class="legend-dot" style="background: #f6c23e;"></span>Chờ xác nhận</span>
            <span class="mr-3"><span class="legend-dot" style="background: #4e73df;"></span>Đã xác nhận</span>
            <span class="mr-3"><span class="legend-dot" style="background: #1cc88a;"></span>Đã nhận phòng</span>
            <span class="mr-3"><span class="legend-dot" style="background: #858796;"></span>Đã trả phòng</span>
            <span class="mr-3"><span class="legend-dot" style="background: #e74a3b;"></span>Đã hủy</span>
        </div>
    </div>
</div>

<!-- Khung Lịch Đặt Phòng Trực Quan FullCalendar (Tháng / Tuần / Ngày) -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-calendar-alt mr-1"></i> Biểu Đồ Lịch Đặt Phòng (Nhấn vào sự kiện để xem chi tiết · Nhấn vào ô ngày trống để tạo đơn nhanh)
        </h6>
        <span class="badge badge-info">{{ $calendarEvents->count() }} sự kiện đặt phòng</span>
    </div>
    <div class="card-body">
        <div id="bookingVisualCalendar"></div>
    </div>
</div>

<!-- Bảng Danh Sách Sự Kiện Đặt Phòng Trên Lịch (Chuẩn 5 cột SB Admin 2 tables.html) -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Tra Cứu Lịch Đặt Theo Từng Phòng</h6>
        <a href="{{ route('admin.booking.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus mr-1"></i> Thêm Đặt Phòng
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="min-width: 200px;">Mã Đơn &amp; Khách Hàng</th>
                        <th style="min-width: 200px;">Phòng &amp; Loại Phòng</th>
                        <th style="min-width: 180px;">Thời Gian Nhận - Trả Phòng</th>
                        <th>Trạng Thái &amp; Tổng Tiền</th>
                        <th class="text-center" style="width: 140px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Mã Đơn &amp; Khách Hàng</th>
                        <th>Phòng &amp; Loại Phòng</th>
                        <th>Thời Gian Nhận - Trả Phòng</th>
                        <th>Trạng Thái &amp; Tổng Tiền</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($bookings as $b)
                        <tr>
                            <td>
                                <div class="font-weight-bold text-primary">#{{ $b->booking_code ?: ('BK-' . $b->id) }}</div>
                                <div class="font-weight-bold text-gray-800">{{ $b->name }}</div>
                                <div class="small text-muted">{{ $b->phone ?: $b->email }}</div>
                            </td>
                            <td>
                                <div class="font-weight-bold">{{ optional($b->room)->display_name ?? 'Phòng' }}</div>
                                <div class="small text-muted">
                                    Mã: {{ optional($b->room)->room_code ?: ('RM-' . $b->room_id) }} |
                                    {{ optional($b->hotel)->name ?? 'Khách sạn' }}
                                </div>
                            </td>
                            <td>
                                <div><i class="fas fa-sign-in-alt text-success mr-1"></i> Nhận: <strong>{{ \Carbon\Carbon::parse($b->check_in_date)->format('d/m/Y') }}</strong></div>
                                <div><i class="fas fa-sign-out-alt text-danger mr-1"></i> Trả: <strong>{{ \Carbon\Carbon::parse($b->check_out_date)->format('d/m/Y') }}</strong> ({{ $b->nights }} đêm)</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $b->status_badge_class }} badge-pill-status">{{ $b->status_label }}</span>
                                <div class="font-weight-bold text-danger mt-1">{{ number_format($b->total_price) }} VNĐ</div>
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.booking.show', $b->id) }}" class="btn btn-info btn-sm" title="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.booking.edit', $b->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @manager
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.booking.destroy', $b->id) }}"
                                        data-name="đơn #{{ $b->booking_code ?: $b->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endmanager
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Không có lịch đặt phòng nào khớp với bộ lọc hiện tại.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Chi Tiết Sự Kiện Khi Nhấn Vào Lịch -->
<div class="modal fade" id="calendarEventModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-info-circle mr-1"></i> Chi Tiết Lịch Đặt Phòng <span id="modalBookingCode"></span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-sm table-bordered mb-0">
                    <tr>
                        <th class="bg-light" style="width: 38%;">Khách hàng:</th>
                        <td id="modalGuestName" class="font-weight-bold"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Liên hệ:</th>
                        <td id="modalGuestContact"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Khách sạn:</th>
                        <td id="modalHotelName"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Phòng:</th>
                        <td id="modalRoomName" class="font-weight-bold text-primary"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Nhận phòng:</th>
                        <td id="modalCheckIn"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Trả phòng:</th>
                        <td id="modalCheckOut"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tổng thanh toán:</th>
                        <td id="modalTotalPrice" class="font-weight-bold text-danger"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Trạng thái:</th>
                        <td><span id="modalStatusLabel" class="badge badge-pill-status"></span></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                <a href="#" id="modalDetailLink" class="btn btn-primary">
                    <i class="fas fa-external-link-alt mr-1"></i> Mở Trang Xử Lý Đơn
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/locale/vi.js"></script>
<script>
    $(document).ready(function () {
        var eventsData = @json($calendarEvents);

        $('#bookingVisualCalendar').fullCalendar({
            locale: 'vi',
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay,listMonth'
            },
            buttonText: {
                today: 'Hôm nay',
                month: 'Tháng',
                week: 'Tuần',
                day: 'Ngày',
                list: 'Danh sách'
            },
            defaultView: 'month',
            editable: false,
            eventLimit: true,
            events: eventsData,
            dayClick: function (date) {
                var clickedDate = date.format('YYYY-MM-DD');
                var nextDate = moment(clickedDate).add(1, 'days').format('YYYY-MM-DD');
                var selectedRoomId = $('#adminCalRoomSelect').val() || '';
                var createUrl = "{{ route('admin.booking.create') }}"
                    + "?checkin=" + encodeURIComponent(clickedDate)
                    + "&checkout=" + encodeURIComponent(nextDate)
                    + (selectedRoomId ? ("&room_id=" + encodeURIComponent(selectedRoomId)) : "");
                if (confirm('Tạo đơn đặt phòng mới nhận phòng ngày ' + date.format('DD/MM/YYYY') + '?')) {
                    window.location.href = createUrl;
                }
            },
            eventClick: function (calEvent) {
                $('#modalBookingCode').text('#' + calEvent.booking_code);
                $('#modalGuestName').text(calEvent.guest_name);
                $('#modalGuestContact').text(calEvent.guest_phone + ' | ' + calEvent.guest_email);
                $('#modalHotelName').text(calEvent.hotel_name);
                $('#modalRoomName').text(calEvent.room_name + ' (' + calEvent.room_code + ' - x' + calEvent.room_number + ' phòng)');
                $('#modalCheckIn').text(calEvent.check_in_display);
                $('#modalCheckOut').text(calEvent.check_out_display + ' (' + calEvent.nights + ' đêm)');
                $('#modalTotalPrice').text(calEvent.total_price + ' (' + calEvent.payment_status_label + ')');
                $('#modalStatusLabel')
                    .attr('class', 'badge badge-pill-status badge-' + calEvent.status_badge)
                    .text(calEvent.status_label);
                $('#modalDetailLink').attr('href', calEvent.detail_url);
                $('#calendarEventModal').modal('show');
            }
        });

        // Bộ lọc phụ thuộc Khách sạn / Loại phòng -> Phòng cụ thể
        function filterAdminCalendarRooms() {
            var hId = $('#adminCalHotelSelect').val();
            var tId = $('#adminCalRoomTypeSelect').val();
            $('#adminCalRoomSelect option').each(function () {
                var val = $(this).val();
                if (!val) return;
                var optH = String($(this).data('hotel-id') || '');
                var optT = String($(this).data('type-id') || '');
                var matchH = !hId || optH === String(hId);
                var matchT = !tId || optT === String(tId);
                $(this).prop('hidden', !(matchH && matchT));
            });
        }
        $('#adminCalHotelSelect, #adminCalRoomTypeSelect').on('change', filterAdminCalendarRooms);
        filterAdminCalendarRooms();
    });
</script>
@endsection
