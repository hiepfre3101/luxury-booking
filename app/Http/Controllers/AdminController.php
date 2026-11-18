<?php

namespace App\Http\Controllers;

use App\Models\Admin\HotelModel;
use App\Models\Admin\RoomModel;
use App\Models\Admin\RoomTypeModel;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\GuestModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $year = (int)$request->input('year', date('Y'));
        $month = $request->input('month');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $dateType = $request->input('date_type') === 'check_in_date' ? 'check_in_date' : 'booking_date';

        // 1. Thống kê phòng (Tổng số phòng vật lý, đang trống, đang sử dụng, bảo trì)
        $allRooms = RoomModel::all();
        $totalRooms = (int)$allRooms->sum(function ($r) {
            return max(1, (int)$r->quantity);
        });
        $maintenanceRooms = (int)$allRooms->whereIn('status', [RoomModel::STATUS_MAINTENANCE, RoomModel::STATUS_INACTIVE])
            ->sum(function ($r) {
                return max(1, (int)$r->quantity);
            });

        $today = Carbon::today()->format('Y-m-d');
        $occupiedToday = (int)BookingModel::whereIn('status', [BookingModel::STATUS_CONFIRMED, BookingModel::STATUS_CHECKED_IN])
            ->whereRaw('DATE(check_in_date) <= ?', [$today])
            ->whereRaw('DATE(check_out_date) > ?', [$today])
            ->sum('room_number');

        $checkedInRoomsCount = (int)BookingModel::where('status', BookingModel::STATUS_CHECKED_IN)->sum('room_number');
        $occupiedRooms = max($occupiedToday, $checkedInRoomsCount);
        $occupiedRooms = min($occupiedRooms, max(0, $totalRooms - $maintenanceRooms));
        $availableRooms = max(0, $totalRooms - $occupiedRooms - $maintenanceRooms);

        // 2. Bộ lọc thời gian cho thống kê đặt phòng & doanh thu (hỗ trợ lọc theo Ngày tạo đơn hoặc Ngày nhận phòng Check-in)
        $bookingQuery = BookingModel::query();
        if (!empty($dateFrom)) {
            $bookingQuery->whereDate($dateType, '>=', $dateFrom);
        }
        if (!empty($dateTo)) {
            $bookingQuery->whereDate($dateType, '<=', $dateTo);
        }
        if (empty($dateFrom) && empty($dateTo)) {
            if (!empty($month)) {
                $bookingQuery->whereMonth($dateType, (int)$month);
            }
            if (!empty($year)) {
                $bookingQuery->whereYear($dateType, $year);
            }
        }

        // Nếu năm hiện tại chưa có đơn trong trường hợp dữ liệu mẫu thuộc nhiều năm, hiển thị tổng quan toàn hệ thống nếu filter mặc định trống
        $filteredCount = (clone $bookingQuery)->count();
        if ($filteredCount === 0 && !$request->has('year') && !$request->has('month') && !$request->has('date_from')) {
            $bookingQuery = BookingModel::query();
        }

        $totalBookings = (clone $bookingQuery)->count();
        $pendingBookings = (clone $bookingQuery)->where('status', BookingModel::STATUS_PENDING)->count();
        $confirmedBookings = (clone $bookingQuery)->where('status', BookingModel::STATUS_CONFIRMED)->count();
        $checkedInBookings = (clone $bookingQuery)->where('status', BookingModel::STATUS_CHECKED_IN)->count();
        $checkedOutBookings = (clone $bookingQuery)->where('status', BookingModel::STATUS_CHECKED_OUT)->count();
        $cancelledBookings = (clone $bookingQuery)->where('status', BookingModel::STATUS_CANCELLED)->count();

        // Doanh thu ghi nhận từ các đơn hợp lệ (confirmed, checked_in, checked_out)
        $validRevenueStatuses = [
            BookingModel::STATUS_CONFIRMED,
            BookingModel::STATUS_CHECKED_IN,
            BookingModel::STATUS_CHECKED_OUT,
        ];
        // Doanh thu phòng (khách thực sự lưu trú) — dùng cho ADR / RevPAR
        $roomRevenue = (float)(clone $bookingQuery)
            ->whereIn('status', $validRevenueStatuses)
            ->sum('total_price');

        // Phí vắng mặt (No-Show) cũng là doanh thu ghi nhận; đơn No-Show 'paid' = khách sạn đã giữ tiền,
        // đơn 'unpaid' = phí còn phải thu qua cọc / thẻ
        $noShowRevenue = (float)(clone $bookingQuery)
            ->where('status', BookingModel::STATUS_NO_SHOW)
            ->sum('no_show_fee');
        $noShowPaidRevenue = (float)(clone $bookingQuery)
            ->where('status', BookingModel::STATUS_NO_SHOW)
            ->where('payment_status', BookingModel::PAYMENT_PAID)
            ->sum('no_show_fee');

        $recognizedRevenue = $roomRevenue + $noShowRevenue;

        // Tách bạch Doanh thu Thực thu (Đã thanh toán - paid) và Công nợ Chờ thu tại quầy (unpaid)
        $actualPaidRevenue = (float)(clone $bookingQuery)
            ->whereIn('status', $validRevenueStatuses)
            ->where('payment_status', BookingModel::PAYMENT_PAID)
            ->sum('total_price') + $noShowPaidRevenue;

        $pendingCollectionRevenue = max(0.0, $recognizedRevenue - $actualPaidRevenue);

        $totalGuests = GuestModel::count();
        $totalHotels = HotelModel::count();

        // 3. Biểu đồ 1 & 2: Doanh thu theo tháng & Số lượng đặt phòng theo tháng (12 tháng)
        $monthlyRevenue = array_fill(1, 12, 0.0);
        $monthlyBookings = array_fill(1, 12, 0);

        $monthlyRows = BookingModel::select(
            DB::raw('MONTH(booking_date) as m'),
            DB::raw('COUNT(*) as booking_count'),
            DB::raw("SUM(CASE WHEN status IN ('confirmed','checked_in','checked_out') THEN total_price WHEN status = 'no_show' THEN COALESCE(no_show_fee, 0) ELSE 0 END) as revenue")
        )
            ->when($request->filled('year'), function ($q) use ($year) {
                $q->whereYear('booking_date', $year);
            })
            ->whereNotNull('booking_date')
            ->groupBy('m')
            ->get();

        foreach ($monthlyRows as $row) {
            $m = (int)$row->m;
            if ($m >= 1 && $m <= 12) {
                $monthlyRevenue[$m] = (float)$row->revenue;
                $monthlyBookings[$m] = (int)$row->booking_count;
            }
        }

        // 4. Biểu đồ 3: Tỷ lệ sử dụng phòng (Đang trống / Đang sử dụng / Bảo trì)
        $occupancyChartData = [
            'available' => $availableRooms,
            'occupied' => $occupiedRooms,
            'maintenance' => $maintenanceRooms,
        ];

        // 5. Biểu đồ 4: Các loại phòng được đặt nhiều nhất
        $popularRoomTypes = DB::table('booking')
            ->join('room', 'booking.room_id', '=', 'room.id')
            ->join('room_types', 'room.room_type_id', '=', 'room_types.id')
            ->select('room_types.name as type_name', DB::raw('COUNT(booking.id) as total_bookings'), DB::raw('SUM(booking.room_number) as total_rooms_booked'))
            ->groupBy('room_types.id', 'room_types.name')
            ->orderByDesc('total_bookings')
            ->limit(6)
            ->get();

        if ($popularRoomTypes->isEmpty()) {
            $popularRoomTypes = RoomTypeModel::select('name as type_name', DB::raw('0 as total_bookings'), DB::raw('0 as total_rooms_booked'))
                ->limit(5)
                ->get();
        }

        // 6. Đơn đặt phòng mới nhất trên Dashboard (Bảng 5 cột chuẩn SB Admin 2)
        $recentBookings = BookingModel::with(['hotel', 'room.roomType', 'guest'])
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        // 7. Vận hành đơn hôm nay (Arrivals Today, Departures Today, Urgent Pending)
        $arrivalsTodayCount = BookingModel::whereDate('check_in_date', $today)
            ->whereIn('status', [BookingModel::STATUS_PENDING, BookingModel::STATUS_CONFIRMED])
            ->count();
        $departuresTodayCount = BookingModel::whereDate('check_out_date', $today)
            ->where('status', BookingModel::STATUS_CHECKED_IN)
            ->count();
        $urgentPendingCount = BookingModel::where('status', BookingModel::STATUS_PENDING)->count();

        // 8. Các chỉ số hiệu suất chuyên ngành khách sạn (Hospitality KPIs)
        // OCC: Tỷ lệ lấp đầy phòng (%)
        $kpiOccupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0.0;
        // ADR: Giá bán phòng bình quân mỗi lượt đặt hợp lệ (Average Daily Rate)
        $noShowBookings = (clone $bookingQuery)->where('status', BookingModel::STATUS_NO_SHOW)->count();
        $validBookingsCount = max(1, $totalBookings - $cancelledBookings - $noShowBookings);
        // ADR / RevPAR chỉ tính doanh thu phòng có khách lưu trú (không gồm phí No-Show) theo chuẩn ngành
        $kpiAdr = $validBookingsCount > 0 ? round($roomRevenue / $validBookingsCount) : 0;
        // RevPAR: Doanh thu trên mỗi phòng sẵn có (Revenue Per Available Room)
        $kpiRevPar = $totalRooms > 0 ? round($roomRevenue / $totalRooms) : 0;

        // Phân quyền: Nhân viên (staff) chỉ xem số liệu vận hành, không nhận dữ liệu doanh thu
        // (bỏ ngay tại server để số liệu không lộ ra HTML / JavaScript của trang)
        /** @var \App\Models\Admin\AdminModel|null $currentAdmin */
        $currentAdmin = Auth::guard('admin')->user();
        $canViewRevenue = $currentAdmin && $currentAdmin->isManagerOrAbove();
        if (!$canViewRevenue) {
            $recognizedRevenue = $noShowRevenue = $actualPaidRevenue = $pendingCollectionRevenue = null;
            $kpiAdr = $kpiRevPar = null;
            $monthlyRevenue = [];
        }

        return view('admin.dashboard', compact(
            'canViewRevenue',
            'year',
            'month',
            'dateFrom',
            'dateTo',
            'dateType',
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'maintenanceRooms',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'checkedInBookings',
            'checkedOutBookings',
            'cancelledBookings',
            'recognizedRevenue',
            'noShowRevenue',
            'actualPaidRevenue',
            'pendingCollectionRevenue',
            'totalGuests',
            'totalHotels',
            'monthlyRevenue',
            'monthlyBookings',
            'occupancyChartData',
            'popularRoomTypes',
            'recentBookings',
            'arrivalsTodayCount',
            'departuresTodayCount',
            'urgentPendingCount',
            'kpiOccupancyRate',
            'kpiAdr',
            'kpiRevPar',
            'today'
        ));
    }

    /**
     * Xuất báo cáo CSV / Excel từ dữ liệu MySQL thực tế.
     */
    public function exportReport(Request $request)
    {
        $type = $request->input('type', 'bookings'); // bookings, revenue, occupancy
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $status = $request->input('status');

        $filename = 'bao_cao_' . $type . '_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($type, $dateFrom, $dateTo, $status) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM cho Excel tiếng Việt
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            if ($type === 'revenue') {
                fputcsv($out, ['Tháng/Năm', 'Tổng số đơn', 'Đơn hoàn thành/Xác nhận', 'Đơn hủy', 'Tổng giảm giá (VNĐ)', 'Doanh thu ghi nhận (VNĐ)']);

                $rows = BookingModel::select(
                    DB::raw("DATE_FORMAT(booking_date, '%m/%Y') as period"),
                    DB::raw('COUNT(*) as total_orders'),
                    DB::raw("SUM(CASE WHEN status IN ('confirmed','checked_in','checked_out') THEN 1 ELSE 0 END) as valid_orders"),
                    DB::raw("SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_orders"),
                    DB::raw('SUM(discount_amount) as total_discount'),
                    DB::raw("SUM(CASE WHEN status IN ('confirmed','checked_in','checked_out') THEN total_price WHEN status = 'no_show' THEN COALESCE(no_show_fee, 0) ELSE 0 END) as revenue")
                )
                    ->when($dateFrom, function ($q) use ($dateFrom) {
                        $q->whereDate('booking_date', '>=', $dateFrom);
                    })
                    ->when($dateTo, function ($q) use ($dateTo) {
                        $q->whereDate('booking_date', '<=', $dateTo);
                    })
                    ->groupBy('period')
                    ->orderByRaw('MIN(booking_date) DESC')
                    ->get();

                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r->period ?: 'N/A',
                        $r->total_orders,
                        $r->valid_orders,
                        $r->cancelled_orders,
                        number_format((float)$r->total_discount, 0, '.', ''),
                        number_format((float)$r->revenue, 0, '.', ''),
                    ]);
                }
            } elseif ($type === 'occupancy') {
                fputcsv($out, ['Mã phòng', 'Tên phòng', 'Khách sạn', 'Loại phòng', 'Số lượng phòng', 'Giá/Đêm (VNĐ)', 'Trạng thái hiện tại', 'Tổng lượt đặt']);

                $rooms = RoomModel::with(['hotel', 'roomType'])->withCount('bookings')->orderBy('id')->get();
                foreach ($rooms as $room) {
                    fputcsv($out, [
                        $room->room_code ?: ('RM-' . $room->id),
                        $room->display_name,
                        optional($room->hotel)->name ?: 'N/A',
                        optional($room->roomType)->name ?: 'N/A',
                        $room->quantity,
                        $room->final_price,
                        $room->status_label,
                        $room->bookings_count,
                    ]);
                }
            } else {
                fputcsv($out, [
                    'Mã đặt phòng',
                    'Khách hàng',
                    'Email',
                    'Số điện thoại',
                    'Khách sạn',
                    'Phòng',
                    'Số phòng',
                    'Ngày nhận',
                    'Ngày trả',
                    'Số đêm',
                    'Mã giảm giá',
                    'Tổng tiền (VNĐ)',
                    'Trạng thái đơn',
                    'Thanh toán',
                ]);

                $bookings = BookingModel::with(['hotel', 'room.roomType'])
                    ->when($dateFrom, function ($q) use ($dateFrom) {
                        $q->whereDate('check_in_date', '>=', $dateFrom);
                    })
                    ->when($dateTo, function ($q) use ($dateTo) {
                        $q->whereDate('check_out_date', '<=', $dateTo);
                    })
                    ->when($status, function ($q) use ($status) {
                        $q->where('status', $status);
                    })
                    ->orderByDesc('id')
                    ->get();

                foreach ($bookings as $b) {
                    fputcsv($out, [
                        $b->booking_code ?: ('BK-' . $b->id),
                        $b->name,
                        $b->email,
                        $b->phone ?: '',
                        optional($b->hotel)->name ?: '',
                        optional($b->room)->display_name ?: '',
                        $b->room_number,
                        Carbon::parse($b->check_in_date)->format('d/m/Y'),
                        Carbon::parse($b->check_out_date)->format('d/m/Y'),
                        $b->nights,
                        $b->coupon_code ?: '',
                        number_format((float)$b->total_price, 0, '.', ''),
                        $b->status_label,
                        $b->payment_status_label,
                    ]);
                }
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
