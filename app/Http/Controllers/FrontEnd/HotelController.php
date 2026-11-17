<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Admin\CouponModel;
use App\Models\Admin\FacilityModel;
use App\Models\Admin\HotelModel;
use App\Models\Admin\ProvinceModel;
use App\Models\Admin\RoomModel;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\PaymentModel;
use App\Models\Frontend\StarRatingModel;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HotelController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Trang chi tiết khách sạn & danh sách các hạng phòng kèm số lượng phòng trống thực tế.
     */
    public function hotel(Request $request, $id = null)
    {
        $id = $id ?: $request->input('id');
        if (!$id) {
            $firstHotel = HotelModel::first();
            $id = $firstHotel ? $firstHotel->id : 1;
        }
        $hotel = HotelModel::with(['province', 'category', 'rooms.roomType', 'rooms.facility'])->findOrFail($id);
        $provinces = ProvinceModel::orderBy('name')->get();
        $facilities = FacilityModel::orderBy('name')->get();
        $guest = Auth::user();

        $checkIn = $request->input('check_in_date', $request->input('checkin', Carbon::tomorrow()->format('Y-m-d')));
        $checkOut = $request->input('check_out_date', $request->input('checkout', Carbon::tomorrow()->addDay()->format('Y-m-d')));
        $personNumber = max(1, (int)$request->input('person_number', 2));
        // Giữ lại số khách người dùng đã nhập ở trang tìm kiếm để truyền tiếp sang trang chi tiết / đặt phòng
        $guestQuery = array_filter([
            'adult_number' => $request->input('adult_number', $request->input('adults')),
            'children_number' => $request->input('children_number', $request->input('children')),
        ], function ($v) { return $v !== null && $v !== ''; });

        try {
            $checkInDate = Carbon::parse($checkIn)->startOfDay();
            $checkOutDate = Carbon::parse($checkOut)->startOfDay();
            if ($checkInDate->gte($checkOutDate)) {
                $checkOutDate = (clone $checkInDate)->addDay();
            }
        } catch (\Throwable $e) {
            $checkInDate = Carbon::tomorrow()->startOfDay();
            $checkOutDate = Carbon::tomorrow()->addDay()->startOfDay();
        }

        $check_in_date = $checkInDate->format('Y-m-d');
        $check_out_date = $checkOutDate->format('Y-m-d');
        $checkin = $check_in_date;
        $checkout = $check_out_date;
        $nights = max(1, $checkInDate->diffInDays($checkOutDate));
        $person_number = $personNumber;
        $province_name = optional($hotel->province)->name;

        $rooms = RoomModel::with(['roomType', 'facility', 'roomFacilities', 'approvedReviews'])
            ->where('hotel_id', $hotel->id)
            ->where('status', '!=', RoomModel::STATUS_INACTIVE)
            ->get();

        $this->bookingService->attachBatchAvailability($rooms, $check_in_date, $check_out_date);

        $approvedRatingsQuery = StarRatingModel::where(function ($q) use ($hotel) {
            $q->where('hotel_id', $hotel->id)
                ->orWhereHas('booking', function ($bq) use ($hotel) {
                    $bq->where('hotel_id', $hotel->id);
                });
        })->where('status', 'approved');

        $totalApprovedReviewsCount = (clone $approvedRatingsQuery)->count();
        $hotelAvgScore = $totalApprovedReviewsCount > 0
            ? number_format((float)(clone $approvedRatingsQuery)->avg('rating'), 1)
            : '5.0';

        $star_ratings = (clone $approvedRatingsQuery)
            ->with(['guest', 'room'])
            ->orderByDesc('id')
            ->paginate(5);

        return view('frontend.contents.hotels.detail', compact(
            'hotel',
            'provinces',
            'facilities',
            'guest',
            'rooms',
            'star_ratings',
            'totalApprovedReviewsCount',
            'hotelAvgScore',
            'check_in_date',
            'check_out_date',
            'checkin',
            'checkout',
            'nights',
            'person_number',
            'province_name',
            'guestQuery'
        ));
    }

    /**
     * Trang chi tiết phòng (Mục 3.3):
     * - Tên và mã phòng, Loại phòng, Giá theo đêm
     * - Diện tích, sức chứa, Mô tả và tiện nghi
     * - Bộ sưu tập hình ảnh, Tình trạng phòng
     * - Lịch phòng còn trống 30 ngày tới
     * - Form đặt phòng trực tiếp có tính số đêm, mã giảm giá và kiểm tra phòng trống
     * - Danh sách đánh giá của khách hàng.
     */
    public function roomDetail(Request $request, $id)
    {
        $room = RoomModel::with(['hotel.province', 'hotel.category', 'roomType', 'facility', 'roomFacilities'])->findOrFail($id);
        $hotel = $room->hotel;
        $guest = Auth::user();
        $payments = PaymentModel::where('is_active', 1)->orderBy('id')->get();
        if ($payments->isEmpty()) {
            $payments = PaymentModel::orderBy('id')->get();
        }
        $coupons = CouponModel::where('is_active', 1)
            ->orderBy('code')
            ->get()
            ->filter(function (CouponModel $c) {
                return $c->isValidNow();
            })
            ->values();

        $rawCheckIn = $request->input('check_in_date', $request->input('checkin', Carbon::tomorrow()->format('Y-m-d')));
        $rawCheckOut = $request->input('check_out_date', $request->input('checkout', Carbon::tomorrow()->addDays(2)->format('Y-m-d')));
        $roomNumber = max(1, (int)$request->input('room_number', $request->input('quantity', 1)));
        $adultNumber = max(1, (int)$request->input('adult_number', $request->input('adults', min(2, $room->max_guests))));
        $childrenNumber = max(0, (int)$request->input('children_number', $request->input('children', 0)));
        $guestQuery = ['adult_number' => $adultNumber, 'children_number' => $childrenNumber];
        $couponCode = $request->input('coupon_code');

        try {
            $checkInDate = Carbon::parse($rawCheckIn)->startOfDay();
            $checkOutDate = Carbon::parse($rawCheckOut)->startOfDay();
            if ($checkInDate->gte($checkOutDate)) {
                $checkOutDate = (clone $checkInDate)->addDay();
            }
        } catch (\Throwable $e) {
            $checkInDate = Carbon::tomorrow()->startOfDay();
            $checkOutDate = Carbon::tomorrow()->addDays(2)->startOfDay();
        }

        $check_in_date = $checkInDate->format('Y-m-d');
        $check_out_date = $checkOutDate->format('Y-m-d');
        $checkin = $check_in_date;
        $checkout = $check_out_date;

        $availability = $this->bookingService->checkRoomAvailability($room->id, $check_in_date, $check_out_date, $roomNumber);
        $pricing = $this->bookingService->calculatePricing($room, $check_in_date, $check_out_date, $roomNumber, $couponCode);
        $availableQty = $availability['available_qty'];
        $nights = $pricing['nights'];
        $activeCoupons = $coupons;

        // Xây dựng lịch phòng còn trống 21 ngày tới chỉ bằng 1 câu truy vấn SQL duy nhất (chống N+1 query)
        $availabilityCalendar = $this->bookingService->getRoomAvailabilityCalendar($room, Carbon::today(), 21);

        // Đánh giá đã được duyệt của phòng / khách sạn này
        $reviews = StarRatingModel::with('guest')
            ->where(function ($q) use ($room) {
                $q->where('room_id', $room->id)
                    ->orWhereHas('booking', function ($bq) use ($room) {
                        $bq->where('room_id', $room->id);
                    });
            })
            ->where('status', 'approved')
            ->orderByDesc('id')
            ->get();

        // Các phòng liên quan cùng khách sạn
        $relatedRooms = RoomModel::with(['roomType', 'hotel'])
            ->where('hotel_id', $room->hotel_id)
            ->where('id', '!=', $room->id)
            ->where('status', '!=', RoomModel::STATUS_INACTIVE)
            ->limit(3)
            ->get();

        return view('frontend.contents.rooms.detail', compact(
            'room',
            'hotel',
            'guest',
            'payments',
            'coupons',
            'activeCoupons',
            'check_in_date',
            'check_out_date',
            'checkin',
            'checkout',
            'nights',
            'availableQty',
            'roomNumber',
            'adultNumber',
            'childrenNumber',
            'guestQuery',
            'couponCode',
            'availability',
            'pricing',
            'availabilityCalendar',
            'reviews',
            'relatedRooms'
        ));
    }

    /**
     * Trang Form Đặt Phòng Trực Tuyến (Đã tách riêng khỏi trang Chi tiết phòng):
     * - Nhận room_id từ URL (/room/{id}/booking) cùng checkin, checkout, quantity (nếu có)
     * - Hiển thị form thông tin liên hệ, áp mã giảm giá realtime, chọn phương thức thanh toán và bảng tính tổng chi phí.
     */
    public function roomBooking(Request $request, $id)
    {
        $room = RoomModel::with(['hotel.province', 'hotel.category', 'roomType', 'facility', 'roomFacilities'])->findOrFail($id);
        $hotel = $room->hotel;
        $guest = Auth::user();
        $payments = PaymentModel::where('is_active', 1)->orderBy('id')->get();
        if ($payments->isEmpty()) {
            $payments = PaymentModel::orderBy('id')->get();
        }
        $coupons = CouponModel::where('is_active', 1)
            ->orderBy('code')
            ->get()
            ->filter(function (CouponModel $c) {
                return $c->isValidNow();
            })
            ->values();
        $activeCoupons = $coupons;

        $rawCheckIn = $request->input('check_in_date', $request->input('checkin', Carbon::tomorrow()->format('Y-m-d')));
        $rawCheckOut = $request->input('check_out_date', $request->input('checkout', Carbon::tomorrow()->addDays(2)->format('Y-m-d')));
        $roomNumber = max(1, (int)$request->input('room_number', $request->input('quantity', 1)));
        $adultNumber = max(1, (int)$request->input('adult_number', $request->input('adults', min(2, $room->max_guests))));
        $childrenNumber = max(0, (int)$request->input('children_number', $request->input('children', 0)));
        $couponCode = $request->input('coupon_code');

        try {
            $checkInDate = Carbon::parse($rawCheckIn)->startOfDay();
            $checkOutDate = Carbon::parse($rawCheckOut)->startOfDay();
            if ($checkInDate->gte($checkOutDate)) {
                $checkOutDate = (clone $checkInDate)->addDay();
            }
        } catch (\Throwable $e) {
            $checkInDate = Carbon::tomorrow()->startOfDay();
            $checkOutDate = Carbon::tomorrow()->addDays(2)->startOfDay();
        }

        $check_in_date = $checkInDate->format('Y-m-d');
        $check_out_date = $checkOutDate->format('Y-m-d');
        $checkin = $check_in_date;
        $checkout = $check_out_date;

        $availability = $this->bookingService->checkRoomAvailability($room->id, $check_in_date, $check_out_date, $roomNumber);
        $pricing = $this->bookingService->calculatePricing($room, $check_in_date, $check_out_date, $roomNumber, $couponCode);
        $bestCoupon = $this->bookingService->findBestCouponForSubtotal((float)$pricing['subtotal']);
        $availableQty = $availability['available_qty'];
        $nights = $pricing['nights'];
        $availabilityCalendar = $this->bookingService->getRoomAvailabilityCalendar($room, Carbon::today(), 21);

        return view('frontend.contents.rooms.booking', compact(
            'room',
            'hotel',
            'guest',
            'payments',
            'coupons',
            'activeCoupons',
            'check_in_date',
            'check_out_date',
            'checkin',
            'checkout',
            'nights',
            'availableQty',
            'roomNumber',
            'adultNumber',
            'childrenNumber',
            'couponCode',
            'availability',
            'pricing',
            'bestCoupon',
            'availabilityCalendar'
        ));
    }

    /**
     * Trang xác nhận đặt phòng từ trang khách sạn (Hỗ trợ cả select[room_id] = qty và room_id / number_room).
     */
    public function booking(Request $request)
    {
        $input = $request->all();
        $room_ids = [];
        $number_room = [];

        if (!empty($input['select']) && is_array($input['select'])) {
            foreach ($input['select'] as $rid => $qty) {
                if ((int)$qty > 0) {
                    $room_ids[] = (int)$rid;
                    $number_room[] = (int)$qty;
                }
            }
        } else {
            $ids = $input['room_id'] ?? ($input['room'] ?? '');
            $room_ids = is_array($ids) ? $ids : array_filter(array_map('trim', explode(',', (string)$ids)));
            $rawNumRoom = $input['number_room'] ?? ($input['quantity'] ?? '1');
            $number_room = is_array($rawNumRoom) ? $rawNumRoom : array_map('trim', explode(',', (string)$rawNumRoom));
        }

        if (empty($room_ids)) {
            return redirect()->back()->with('error', 'Vui lòng chọn số lượng ít nhất 1 phòng trước khi đặt.');
        }

        $check_in_date = $input['check_in_date'] ?? ($input['checkin'] ?? Carbon::tomorrow()->format('Y-m-d'));
        $check_out_date = $input['check_out_date'] ?? ($input['checkout'] ?? Carbon::tomorrow()->addDay()->format('Y-m-d'));
        $checkin = $check_in_date;
        $checkout = $check_out_date;
        $person_number = $input['person_number'] ?? 2;
        $adultNumber = max(1, (int)($input['adult_number'] ?? ($input['adults'] ?? $person_number)));
        $childrenNumber = max(0, (int)($input['children_number'] ?? ($input['children'] ?? 0)));

        try {
            $nights = max(1, Carbon::parse($check_in_date)->startOfDay()->diffInDays(Carbon::parse($check_out_date)->startOfDay()));
        } catch (\Throwable $e) {
            $nights = 1;
        }

        $rooms = [];
        $quantity = [];
        $cleanNumberRoom = [];
        $calculatedTotal = 0;
        foreach (array_values($room_ids) as $key => $rid) {
            $roomObj = RoomModel::with(['hotel', 'roomType'])->find($rid);
            if ($roomObj) {
                $qty = max(1, (int)($number_room[$key] ?? 1));
                $pricing = $this->bookingService->calculatePricing($roomObj, $check_in_date, $check_out_date, $qty);
                $calculatedTotal += $pricing['total_price'];
                $rooms[] = $roomObj;
                $cleanNumberRoom[] = $qty;
                $quantity[] = $qty;
            }
        }
        $number_room = $cleanNumberRoom;

        $total_price = $input['total_price'] ?? $calculatedTotal;
        $bestCoupon = $this->bookingService->findBestCouponForSubtotal((float)$calculatedTotal);
        $payments = PaymentModel::where('is_active', 1)->orderBy('id')->get();
        if ($payments->isEmpty()) {
            $payments = PaymentModel::orderBy('id')->get();
        }
        $coupons = CouponModel::where('is_active', 1)
            ->orderBy('code')
            ->get()
            ->filter(function (CouponModel $c) {
                return $c->isValidNow();
            })
            ->values();
        $countries = \App\Models\Admin\CountryModel::orderBy('name')->get();

        return view('frontend.contents.booking.index', compact(
            'rooms',
            'check_in_date',
            'check_out_date',
            'checkin',
            'checkout',
            'nights',
            'person_number',
            'payments',
            'coupons',
            'countries',
            'bestCoupon',
            'total_price',
            'number_room',
            'quantity',
            'adultNumber',
            'childrenNumber'
        ));
    }
}
