<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\CountryModel;
use App\Models\Admin\HotelModel;
use App\Models\Admin\RoomModel;
use App\Models\Admin\RoomTypeModel;
use App\Models\Frontend\BookingModel;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RoomDetailController extends Controller
{
    /**
     * Lịch đặt phòng trực quan theo Ngày / Tuần / Tháng.
     * Hỗ trợ lọc theo Khách sạn, Loại phòng, Phòng cụ thể và phân biệt trạng thái bằng màu sắc.
     */
    public function index(Request $request)
    {
        $hotelId = $request->input('hotel_id', $request->input('hotel'));
        $roomTypeId = $request->input('room_type_id');
        $roomId = $request->input('room_id');
        $statusFilter = $request->input('status');
        $viewMode = $request->input('view_mode', 'month'); // month, week, day
        $focusDateStr = $request->input('focus_date', Carbon::today()->format('Y-m-d'));

        try {
            $focusDate = Carbon::parse($focusDateStr);
        } catch (\Throwable $e) {
            $focusDate = Carbon::today();
        }

        $hotels = HotelModel::orderBy('name')->get();
        $roomTypes = RoomTypeModel::orderBy('name')->get();
        $countries = CountryModel::orderBy('name')->get();

        $roomsQuery = RoomModel::with(['hotel', 'roomType'])
            ->when(!empty($hotelId), function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            })
            ->when(!empty($roomTypeId), function ($q) use ($roomTypeId) {
                $q->where('room_type_id', $roomTypeId);
            })
            ->when(!empty($roomId), function ($q) use ($roomId) {
                $q->where('id', $roomId);
            })
            ->orderBy('hotel_id')
            ->orderBy('id');

        $rooms = $roomsQuery->get();
        $allRoomsForSelect = RoomModel::with('hotel')->orderBy('hotel_id')->orderBy('id')->get();

        $bookingsQuery = BookingModel::with(['hotel', 'room.roomType', 'guest'])
            ->when(!empty($hotelId), function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            })
            ->when(!empty($roomId), function ($q) use ($roomId) {
                $q->where('room_id', $roomId);
            })
            ->when(!empty($roomTypeId), function ($q) use ($roomTypeId) {
                $q->whereHas('room', function ($rq) use ($roomTypeId) {
                    $rq->where('room_type_id', $roomTypeId);
                });
            })
            ->when(!empty($statusFilter), function ($q) use ($statusFilter) {
                $q->where('status', $statusFilter);
            })
            ->orderBy('check_in_date');

        $bookings = $bookingsQuery->get();

        // Chuẩn bị danh sách sự kiện JSON cho FullCalendar / Lịch trực quan
        $colorMap = [
            BookingModel::STATUS_PENDING => '#f6c23e',     // Vàng cam - Chờ xác nhận
            BookingModel::STATUS_CONFIRMED => '#4e73df',   // Xanh dương - Đã xác nhận
            BookingModel::STATUS_CHECKED_IN => '#1cc88a',  // Xanh lá - Đã nhận phòng
            BookingModel::STATUS_CHECKED_OUT => '#858796', // Xám - Đã trả phòng
            BookingModel::STATUS_CANCELLED => '#e74a3b',   // Đỏ - Đã hủy
        ];

        $calendarEvents = $bookings->map(function (BookingModel $b) use ($colorMap) {
            return [
                'id' => $b->id,
                'booking_code' => $b->booking_code ?: ('BK-' . $b->id),
                'title' => sprintf(
                    '[%s] %s - %s',
                    $b->booking_code ?: ('#' . $b->id),
                    optional($b->room)->display_name ?: 'Phòng',
                    $b->name
                ),
                'start' => Carbon::parse($b->check_in_date)->format('Y-m-d'),
                'end' => Carbon::parse($b->check_out_date)->format('Y-m-d'),
                'check_in_display' => Carbon::parse($b->check_in_date)->format('d/m/Y 14:00'),
                'check_out_display' => Carbon::parse($b->check_out_date)->format('d/m/Y 12:00'),
                'color' => $colorMap[$b->status] ?? '#4e73df',
                'status' => $b->status,
                'status_label' => $b->status_label,
                'status_badge' => $b->status_badge_class,
                'guest_name' => $b->name,
                'guest_phone' => $b->phone ?: 'Chưa cập nhật',
                'guest_email' => $b->email,
                'hotel_name' => optional($b->hotel)->name ?: 'N/A',
                'room_name' => optional($b->room)->display_name ?: 'N/A',
                'room_code' => optional($b->room)->room_code ?: ('RM-' . $b->room_id),
                'room_number' => $b->room_number,
                'nights' => $b->nights,
                'total_price' => number_format((float)$b->total_price) . ' VNĐ',
                'payment_status_label' => $b->payment_status_label,
                'detail_url' => route('admin.booking.show', $b->id),
            ];
        })->values();

        return view('admin.contents.room_detail.index', compact(
            'hotels',
            'roomTypes',
            'countries',
            'rooms',
            'allRoomsForSelect',
            'bookings',
            'calendarEvents',
            'hotelId',
            'roomTypeId',
            'roomId',
            'statusFilter',
            'viewMode',
            'focusDate'
        ));
    }

    public function getHotels(Request $request)
    {
        $hotels = HotelModel::where('province_id', $request->province_id)->orderBy('name')->get();
        return response()->json($hotels);
    }

    public function getRooms(Request $request)
    {
        return $this->index($request);
    }
}
