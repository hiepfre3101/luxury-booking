<?php

namespace App\Services;

use App\Mail\BookingStatusMail;
use App\Models\Admin\CouponModel;
use App\Models\Admin\RoomModel;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\BookingStatusHistoryModel;
use App\Models\Frontend\UserNotificationModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class BookingService
{
    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_CHECKED_IN = 'checked_in';
    const STATUS_CHECKED_OUT = 'checked_out';
    const STATUS_CANCELLED = 'cancelled';

    public static function statusLabel(?string $status): string
    {
        return BookingModel::STATUS_LABELS[$status ?? 'pending'] ?? 'Chờ xác nhận';
    }

    public function calculateNights(string $checkIn, string $checkOut): int
    {
        $checkInDate = Carbon::parse($checkIn)->startOfDay();
        $checkOutDate = Carbon::parse($checkOut)->startOfDay();
        if ($checkInDate->gte($checkOutDate)) {
            throw new \RuntimeException('Ngày nhận phòng phải nhỏ hơn ngày trả phòng ít nhất 1 đêm.');
        }
        return max(1, $checkInDate->diffInDays($checkOutDate));
    }

    public function getAvailableRoomQuantity($roomOrId, string $checkIn, string $checkOut, ?int $ignoreBookingId = null): int
    {
        $roomId = $roomOrId instanceof RoomModel ? (int)$roomOrId->id : (int)$roomOrId;
        $avail = $this->checkRoomAvailability($roomId, $checkIn, $checkOut, 1, $ignoreBookingId);
        return (int)($avail['available_qty'] ?? 0);
    }

    /**
     * Tính số lượng phòng đã đặt cao nhất theo từng đêm (Per-Night Peak Occupancy)
     * trong khoảng [checkInDate, checkOutDate).
     * Quy tắc PMS chuẩn: Nếu Đơn 1 ở [10/05 -> 12/05) và Đơn 2 ở [12/05 -> 14/05),
     * thì vào bất kỳ đêm nào trong [10/05 -> 14/05) chỉ có tối đa 1 phòng bận (không cộng dồn thành 2).
     */
    public function calculatePeakBookedQuantity($overlappingRows, Carbon $checkInDate, Carbon $checkOutDate): int
    {
        if (empty($overlappingRows) || (is_object($overlappingRows) && method_exists($overlappingRows, 'isEmpty') && $overlappingRows->isEmpty())) {
            return 0;
        }

        $nights = max(1, $checkInDate->diffInDays($checkOutDate));
        $nightsToCheck = min($nights, 366);
        $peakBooked = 0;

        for ($i = 0; $i < $nightsToCheck; $i++) {
            $nightStart = (clone $checkInDate)->addDays($i)->format('Y-m-d');
            $nightEnd = (clone $checkInDate)->addDays($i + 1)->format('Y-m-d');
            $bookedOnNight = 0;

            foreach ($overlappingRows as $row) {
                $bIn = substr((string)$row->check_in_date, 0, 10);
                $bOut = substr((string)$row->check_out_date, 0, 10);
                if ($bIn < $nightEnd && $bOut > $nightStart) {
                    $bookedOnNight += max(1, (int)($row->room_number ?: $row->quantity ?: $row->number_room ?: 1));
                }
            }

            if ($bookedOnNight > $peakBooked) {
                $peakBooked = $bookedOnNight;
            }
        }

        return $peakBooked;
    }

    /**
     * Tính toán tình trạng phòng trống hàng loạt cho danh sách phòng chỉ với 1 truy vấn SQL duy nhất (Zero N+1 Query).
     */
    public function attachBatchAvailability($rooms, string $checkIn, string $checkOut)
    {
        if ($rooms->isEmpty()) {
            return $rooms;
        }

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

        $nights = max(1, $checkInDate->diffInDays($checkOutDate));
        $roomIds = $rooms->pluck('id')->map(function ($id) {
            return (int)$id;
        })->all();

        $overlappingRows = BookingModel::whereIn('room_id', $roomIds)
            ->where(function ($q) {
                $q->whereIn('status', BookingModel::ACTIVE_STATUSES)
                    ->orWhereIn('booking_status', BookingModel::ACTIVE_STATUSES);
            })
            ->where('check_in_date', '<', $checkOutDate->format('Y-m-d 00:00:00'))
            ->where('check_out_date', '>=', (clone $checkInDate)->addDay()->format('Y-m-d 00:00:00'))
            ->get(['room_id', 'check_in_date', 'check_out_date', 'room_number', 'quantity', 'number_room']);

        $rowsGroupedByRoom = $overlappingRows->groupBy(function ($row) {
            return (int)$row->room_id;
        });

        foreach ($rooms as $room) {
            $totalQty = max(1, (int)$room->quantity);
            $isMaintenance = in_array($room->status, [RoomModel::STATUS_MAINTENANCE, RoomModel::STATUS_INACTIVE], true);
            $roomBookings = $rowsGroupedByRoom->get((int)$room->id, collect());
            $bookedQty = $this->calculatePeakBookedQuantity($roomBookings, $checkInDate, $checkOutDate);
            $availQty = $isMaintenance ? 0 : max(0, $totalQty - $bookedQty);
            $isAvail = !$isMaintenance && $availQty >= 1;

            $room->available_qty = $availQty;
            $room->available_quantity = $availQty;
            $room->booked_qty = $bookedQty;
            $room->nights = $nights;
            $room->is_available_in_range = $isAvail;
            $room->is_available_now = $isAvail;
            $room->is_bookable = $isAvail;
            $room->availability_message = $isAvail
                ? "Còn {$availQty} phòng trống trong khoảng thời gian đã chọn."
                : ($isMaintenance ? 'Phòng đang bảo trì hoặc tạm ngừng kinh doanh.' : 'Phòng đã kín lịch trong khoảng thời gian này.');
        }

        return $rooms;
    }

    /**
     * Gợi ý thông minh: Tìm mã giảm giá mang lại mức chiết khấu cao nhất cho giá trị đơn hàng hiện tại.
     */
    public function findBestCouponForSubtotal(float $subtotal): ?array
    {
        $activeCoupons = CouponModel::where('is_active', 1)->get();
        $best = null;

        foreach ($activeCoupons as $coupon) {
            list($valid, $msg, $discount) = $coupon->validateForOrder($subtotal);
            if ($valid && $discount > 0) {
                if ($best === null || $discount > $best['discount_amount']) {
                    $best = [
                        'code' => $coupon->code,
                        'name' => $coupon->name,
                        'discount_amount' => (int)$discount,
                        'min_order_amount' => (int)$coupon->min_order_amount,
                    ];
                }
            }
        }

        return $best;
    }

    /**
     * Xây dựng lịch phòng trống trong $days ngày tới chỉ với 1 truy vấn SQL duy nhất (chống N+1 query).
     */
    public function getRoomAvailabilityCalendar(RoomModel $room, Carbon $startDate, int $days = 21): array
    {
        $start = (clone $startDate)->startOfDay();
        $end = (clone $start)->addDays($days)->startOfDay();
        $totalQty = max(1, (int)$room->quantity);
        $isRoomActive = !in_array($room->status, [RoomModel::STATUS_MAINTENANCE, RoomModel::STATUS_INACTIVE], true);

        $bookings = [];
        if ($isRoomActive) {
            $bookings = BookingModel::where('room_id', $room->id)
                ->where(function ($q) {
                    $q->whereIn('status', BookingModel::ACTIVE_STATUSES)
                        ->orWhereIn('booking_status', BookingModel::ACTIVE_STATUSES);
                })
                ->where('check_in_date', '<', $end->format('Y-m-d 00:00:00'))
                ->where('check_out_date', '>=', (clone $start)->addDay()->format('Y-m-d 00:00:00'))
                ->get(['id', 'check_in_date', 'check_out_date', 'room_number', 'quantity', 'number_room']);
        }

        $calendar = [];
        for ($i = 0; $i < $days; $i++) {
            $dayObj = (clone $start)->addDays($i);
            $dayStr = $dayObj->format('Y-m-d');
            $nextDayStr = (clone $dayObj)->addDay()->format('Y-m-d');

            $bookedQty = 0;
            if ($isRoomActive) {
                foreach ($bookings as $b) {
                    $bIn = substr((string)$b->check_in_date, 0, 10);
                    $bOut = substr((string)$b->check_out_date, 0, 10);
                    if ($bIn < $nextDayStr && $bOut > $dayStr) {
                        $bookedQty += max(1, (int)($b->room_number ?: $b->quantity ?: $b->number_room ?: 1));
                    }
                }
            }

            $availQty = $isRoomActive ? max(0, $totalQty - $bookedQty) : 0;
            $calendar[] = [
                'date' => $dayStr,
                'display' => $dayObj->format('d/m'),
                'label' => $dayObj->format('d/m'),
                'day_name' => $dayObj->dayOfWeek === 0 ? 'CN' : ('T' . ($dayObj->dayOfWeek + 1)),
                'available_qty' => $availQty,
                'available' => $availQty,
                'total_qty' => $totalQty,
                'total' => $totalQty,
                'is_available' => $availQty > 0,
            ];
        }

        return $calendar;
    }
    /**
     * Kiểm tra tình trạng phòng còn trống trong khoảng thời gian [checkIn, checkOut).
     * Quy tắc: Phòng trả vào ngày X có thể nhận khách mới từ ngày X.
     * Công thức giao nhau: existing.check_in_date < new.check_out_date AND existing.check_out_date > new.check_in_date.
     */
    public function checkRoomAvailability(
        int $roomId,
        string $checkIn,
        string $checkOut,
        int $requestedRooms = 1,
        ?int $ignoreBookingId = null
    ): array {
        try {
            $checkInDate = Carbon::parse($checkIn)->startOfDay();
            $checkOutDate = Carbon::parse($checkOut)->startOfDay();
        } catch (\Throwable $e) {
            return [
                'available' => false,
                'available_qty' => 0,
                'booked_qty' => 0,
                'total_qty' => 0,
                'nights' => 0,
                'message' => 'Định dạng ngày nhận hoặc trả phòng không hợp lệ.',
            ];
        }

        if ($checkInDate->gte($checkOutDate)) {
            return [
                'available' => false,
                'available_qty' => 0,
                'booked_qty' => 0,
                'total_qty' => 0,
                'nights' => 0,
                'message' => 'Ngày trả phòng phải lớn hơn ngày nhận phòng ít nhất 1 đêm.',
            ];
        }

        $room = RoomModel::find($roomId);
        if (!$room) {
            return [
                'available' => false,
                'available_qty' => 0,
                'booked_qty' => 0,
                'total_qty' => 0,
                'nights' => 0,
                'message' => 'Không tìm thấy thông tin phòng.',
            ];
        }

        if (in_array($room->status, [RoomModel::STATUS_MAINTENANCE, RoomModel::STATUS_INACTIVE], true)) {
            return [
                'available' => false,
                'available_qty' => 0,
                'booked_qty' => 0,
                'total_qty' => max(1, (int)$room->quantity),
                'nights' => $checkInDate->diffInDays($checkOutDate),
                'message' => 'Phòng hiện đang bảo trì hoặc tạm ngừng kinh doanh.',
            ];
        }

        $query = BookingModel::where('room_id', $room->id)
            ->where(function ($q) {
                $q->whereIn('status', BookingModel::ACTIVE_STATUSES)
                    ->orWhereIn('booking_status', BookingModel::ACTIVE_STATUSES);
            })
            ->where('check_in_date', '<', $checkOutDate->format('Y-m-d 00:00:00'))
            ->where('check_out_date', '>=', (clone $checkInDate)->addDay()->format('Y-m-d 00:00:00'));

        if ($ignoreBookingId) {
            $query->where('id', '!=', $ignoreBookingId);
        }

        $overlappingRows = $query->get();
        $bookedQty = $this->calculatePeakBookedQuantity($overlappingRows, $checkInDate, $checkOutDate);
        $totalQty = max(1, (int)$room->quantity);
        $availableQty = max(0, $totalQty - $bookedQty);
        $nights = max(1, $checkInDate->diffInDays($checkOutDate));
        $requestedRooms = max(1, $requestedRooms);

        $isAvailable = $availableQty >= $requestedRooms;

        return [
            'available' => $isAvailable,
            'available_qty' => $availableQty,
            'booked_qty' => $bookedQty,
            'total_qty' => $totalQty,
            'nights' => $nights,
            'message' => $isAvailable
                ? "Còn {$availableQty} phòng trống trong khoảng thời gian đã chọn."
                : ($availableQty > 0
                    ? "Chỉ còn {$availableQty} phòng trống (bạn yêu cầu {$requestedRooms} phòng)."
                    : 'Phòng đã kín lịch trong khoảng thời gian này.'),
        ];
    }

    /**
     * Tính toán chi tiết giá phòng, số đêm và mã giảm giá.
     * Hỗ trợ truyền $orderSubtotalForCoupon cho đơn đặt theo đoàn (Multi-Room Group Booking).
     */
    public function calculatePricing(
        RoomModel $room,
        string $checkIn,
        string $checkOut,
        int $roomNumber = 1,
        ?string $couponCode = null,
        ?int $guestId = null,
        ?string $guestEmail = null,
        ?float $orderSubtotalForCoupon = null
    ): array {
        $checkInDate = Carbon::parse($checkIn)->startOfDay();
        $checkOutDate = Carbon::parse($checkOut)->startOfDay();
        $nights = max(1, $checkInDate->diffInDays($checkOutDate));
        $roomNumber = max(1, $roomNumber);

        $unitPrice = (float)$room->final_price;
        $subtotal = $unitPrice * $nights * $roomNumber;
        $effectiveSubtotalForCoupon = ($orderSubtotalForCoupon !== null && $orderSubtotalForCoupon > 0)
            ? max($subtotal, (float)$orderSubtotalForCoupon)
            : $subtotal;

        $discountAmount = 0.0;
        $appliedCoupon = null;
        $couponError = null;

        if (!empty($couponCode)) {
            $code = strtoupper(trim($couponCode));
            $coupon = CouponModel::where('code', $code)->first();
            if (!$coupon) {
                $couponError = 'Mã giảm giá không tồn tại.';
            } else {
                list($valid, $msg) = $coupon->validateForOrder($effectiveSubtotalForCoupon, $guestId, $guestEmail);
                if (!$valid) {
                    $couponError = $msg;
                } else {
                    $totalOrderDiscount = (float)$coupon->calculateDiscount($effectiveSubtotalForCoupon);
                    if ($effectiveSubtotalForCoupon > $subtotal && $effectiveSubtotalForCoupon > 0) {
                        $discountAmount = min($subtotal, round($totalOrderDiscount * ($subtotal / $effectiveSubtotalForCoupon)));
                    } else {
                        $discountAmount = min($subtotal, $totalOrderDiscount);
                    }
                    $appliedCoupon = $coupon;
                }
            }
        }

        $totalPrice = max(0, $subtotal - $discountAmount);

        return [
            'nights' => $nights,
            'room_number' => $roomNumber,
            'unit_price' => $unitPrice,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total_price' => $totalPrice,
            'coupon' => $appliedCoupon,
            'coupon_error' => $couponError,
        ];
    }

    /**
     * Tạo mới đơn đặt phòng an toàn với Database Transaction + Pessimistic Row Locking (lockForUpdate)
     * để chống đặt trùng lịch (Anti-Overbooking) ngay cả khi 2 khách đặt đồng thời.
     */
    public function createBooking(array $data, string $actorType = 'guest', ?int $actorId = null): BookingModel
    {
        $booking = DB::transaction(function () use ($data, $actorType, $actorId) {
            $roomId = (int)($data['room_id'] ?? 0);

            // 1. Khóa bản ghi phòng (Pessimistic Write Lock) để tuần tự hóa các yêu cầu đặt cùng 1 phòng
            $room = RoomModel::where('id', $roomId)->lockForUpdate()->first();
            if (!$room) {
                throw ValidationException::withMessages([
                    'room_id' => ['Phòng bạn chọn không tồn tại trong hệ thống.'],
                ]);
            }

            if (in_array($room->status, [RoomModel::STATUS_MAINTENANCE, RoomModel::STATUS_INACTIVE], true)) {
                throw ValidationException::withMessages([
                    'room_id' => ['Phòng hiện đang bảo trì hoặc ngừng kinh doanh, không thể đặt.'],
                ]);
            }

            // 2. Kiểm tra ngày nhận / trả phòng hợp lệ
            try {
                $checkInDate = Carbon::parse($data['check_in_date'])->startOfDay();
                $checkOutDate = Carbon::parse($data['check_out_date'])->startOfDay();
            } catch (\Throwable $e) {
                throw ValidationException::withMessages([
                    'check_in_date' => ['Ngày nhận hoặc trả phòng không đúng định dạng.'],
                ]);
            }

            if ($checkInDate->gte($checkOutDate)) {
                throw ValidationException::withMessages([
                    'check_out_date' => ['Ngày trả phòng phải lớn hơn ngày nhận phòng ít nhất 1 đêm.'],
                ]);
            }

            if ($actorType === 'guest' && $checkInDate->gt(Carbon::today()->addDays(365))) {
                throw ValidationException::withMessages([
                    'check_in_date' => ['Hệ thống chỉ hỗ trợ đặt phòng trước tối đa 365 ngày kể từ hôm nay.'],
                ]);
            }

            if ($checkInDate->diffInDays($checkOutDate) > 30) {
                throw ValidationException::withMessages([
                    'check_out_date' => ['Thời gian lưu trú trực tuyến tối đa là 30 đêm cho mỗi đơn đặt phòng. Vui lòng liên hệ bộ phận hỗ trợ nếu Quý khách có nhu cầu thuê dài hạn.'],
                ]);
            }

            $roomNumber = max(1, (int)($data['room_number'] ?? 1));
            $adultNumber = max(1, (int)($data['adult_number'] ?? 1));
            $childrenNumber = max(0, (int)($data['children_number'] ?? 0));

            // 3. Kiểm tra sức chứa: người lớn không vượt sức chứa tiêu chuẩn, tổng khách không vượt sức chứa + trẻ em tối đa
            $maxAdults = max(1, (int)$room->max_capacity) * $roomNumber;
            $maxTotalGuests = max(1, (int)$room->max_guests) * $roomNumber;
            if ($adultNumber > $maxAdults) {
                throw ValidationException::withMessages([
                    'adult_number' => ["Số lượng người lớn ({$adultNumber} người) vượt quá sức chứa tối đa của {$roomNumber} phòng ({$maxAdults} người). Vui lòng đặt thêm phòng."],
                ]);
            }
            if ($adultNumber + $childrenNumber > $maxTotalGuests) {
                throw ValidationException::withMessages([
                    'children_number' => ["Tổng số khách (" . ($adultNumber + $childrenNumber) . " người) vượt quá giới hạn của {$roomNumber} phòng ({$maxTotalGuests} người gồm cả trẻ em). Vui lòng đặt thêm phòng."],
                ]);
            }

            // 4. Khóa các đơn đặt phòng đang hoạt động của phòng này & kiểm tra giao lịch theo từng đêm (Per-Night Peak Occupancy)
            $overlappingBookings = BookingModel::where('room_id', $room->id)
                ->where(function ($q) {
                    $q->whereIn('status', BookingModel::ACTIVE_STATUSES)
                        ->orWhereIn('booking_status', BookingModel::ACTIVE_STATUSES);
                })
                ->where('check_in_date', '<', $checkOutDate->format('Y-m-d 00:00:00'))
                ->where('check_out_date', '>=', (clone $checkInDate)->addDay()->format('Y-m-d 00:00:00'))
                ->lockForUpdate()
                ->get();

            $bookedQty = $this->calculatePeakBookedQuantity($overlappingBookings, $checkInDate, $checkOutDate);
            $totalRoomQty = max(1, (int)$room->quantity);
            $availableQty = max(0, $totalRoomQty - $bookedQty);

            if ($availableQty < $roomNumber) {
                $msg = $availableQty <= 0
                    ? 'Rất tiếc, phòng này đã có khách đặt trong khoảng thời gian bạn chọn. Vui lòng chọn ngày khác hoặc loại phòng khác.'
                    : "Chỉ còn {$availableQty} phòng trống trong khoảng thời gian này (bạn chọn {$roomNumber} phòng).";

                throw ValidationException::withMessages([
                    'check_in_date' => [$msg],
                ]);
            }

            // Tự động gắn kết tài khoản thành viên nếu khách quên đăng nhập nhưng dùng đúng Email thành viên (Guest Account Linking)
            $resolvedGuestId = !empty($data['guest_id']) ? (int)$data['guest_id'] : null;
            $normalizedEmail = !empty($data['email']) ? strtolower(trim((string)$data['email'])) : null;
            if (!$resolvedGuestId && $normalizedEmail) {
                $matchedGuest = \App\Models\Frontend\GuestModel::whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();
                if ($matchedGuest) {
                    $resolvedGuestId = (int)$matchedGuest->id;
                }
            }

            // 5. Tính giá & kiểm tra mã giảm giá (nếu có) với khóa dòng coupon
            $nights = max(1, $checkInDate->diffInDays($checkOutDate));
            $unitPrice = (float)$room->final_price;
            $subtotal = $unitPrice * $nights * $roomNumber;
            $discountAmount = 0.0;
            $couponCode = !empty($data['coupon_code']) ? strtoupper(trim($data['coupon_code'])) : null;
            $orderSubtotalForCoupon = isset($data['order_subtotal_for_coupon']) && (float)$data['order_subtotal_for_coupon'] > 0
                ? (float)$data['order_subtotal_for_coupon']
                : $subtotal;

            if ($couponCode) {
                $coupon = CouponModel::where('code', $couponCode)->lockForUpdate()->first();
                if (!$coupon) {
                    throw ValidationException::withMessages([
                        'coupon_code' => ['Mã giảm giá không tồn tại.'],
                    ]);
                }
                $checkCustomerId = empty($data['skip_coupon_increment']) ? $resolvedGuestId : null;
                $checkCustomerEmail = empty($data['skip_coupon_increment']) ? $normalizedEmail : null;
                list($valid, $couponMsg) = $coupon->validateForOrder($orderSubtotalForCoupon, $checkCustomerId, $checkCustomerEmail);
                if (!$valid) {
                    throw ValidationException::withMessages([
                        'coupon_code' => [$couponMsg],
                    ]);
                }
                if (isset($data['override_discount_amount'])) {
                    $discountAmount = min($subtotal, max(0.0, (float)$data['override_discount_amount']));
                } else {
                    $discountAmount = min($subtotal, (float)$coupon->calculateDiscount($orderSubtotalForCoupon));
                }
                if (empty($data['skip_coupon_increment'])) {
                    $coupon->increment('used_count');
                }
            }

            $totalPrice = max(0, $subtotal - $discountAmount);
            $initialStatus = $data['status'] ?? BookingModel::STATUS_PENDING;
            if (!array_key_exists($initialStatus, BookingModel::STATUS_LABELS)) {
                $initialStatus = BookingModel::STATUS_PENDING;
            }

            $paymentStatus = $data['payment_status'] ?? BookingModel::PAYMENT_UNPAID;

            // 6. Tạo bản ghi đặt phòng (chuẩn hóa số điện thoại loại bỏ khoảng trắng/dấu gạch ngang)
            $rawPhoneVal = trim((string)($data['phone'] ?? ($data['phone_number'] ?? '')));
            $phoneVal = preg_replace('/[\s\.\-]+/', '', $rawPhoneVal);
            if (strpos($phoneVal, '+84') === 0) {
                $phoneVal = '0' . substr($phoneVal, 3);
            }
            $booking = BookingModel::create([
                'booking_code' => BookingModel::generateBookingCode(),
                'guest_id' => $resolvedGuestId,
                'hotel_id' => $data['hotel_id'] ?? $room->hotel_id,
                'room_id' => $room->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $phoneVal,
                'phone_number' => $phoneVal,
                'address' => $data['address'] ?? '',
                'quantity' => $roomNumber,
                'room_number' => $roomNumber,
                'number_room' => $roomNumber,
                'adults' => $adultNumber,
                'adult_number' => $adultNumber,
                'children' => $childrenNumber,
                'children_number' => $childrenNumber,
                'guests_count' => $adultNumber + $childrenNumber,
                'message' => $data['message'] ?? ($data['note'] ?? null),
                'note' => $data['note'] ?? ($data['message'] ?? null),
                'booking_note' => $data['message'] ?? ($data['note'] ?? null),
                'admin_note' => $data['admin_note'] ?? null,
                'payment_id' => $data['payment_id'] ?? 1,
                'is_payment' => $paymentStatus === BookingModel::PAYMENT_PAID ? 1 : 0,
                'payment_status' => $paymentStatus,
                'payment_reference' => $data['payment_reference'] ?? null,
                'transaction_ref' => $data['transaction_ref'] ?? null,
                'paid_at' => $paymentStatus === BookingModel::PAYMENT_PAID ? now() : null,
                'coupon_id' => isset($coupon) && $coupon ? $coupon->id : null,
                'coupon_code' => $couponCode,
                'discount_amount' => $discountAmount,
                'room_price_per_night' => $unitPrice,
                'subtotal_price' => $subtotal,
                'total_price' => $totalPrice,
                'nights' => $nights,
                'nights_count' => $nights,
                'total_nights' => $nights,
                'status' => $initialStatus,
                'booking_status' => $initialStatus,
                'booking_date' => now(),
                'check_in_date' => $checkInDate->format('Y-m-d 14:00:00'),
                'check_out_date' => $checkOutDate->format('Y-m-d 12:00:00'),
                'confirmed_at' => $initialStatus === BookingModel::STATUS_CONFIRMED ? now() : null,
                'checked_in_at' => $initialStatus === BookingModel::STATUS_CHECKED_IN ? now() : null,
            ]);

            // 7. Lưu lịch sử trạng thái
            BookingStatusHistoryModel::create([
                'booking_id' => $booking->id,
                'from_status' => null,
                'to_status' => $booking->status,
                'changed_by_type' => $actorType,
                'changed_by_id' => $actorId ?? ($booking->guest_id ?: null),
                'note' => 'Tạo yêu cầu đặt phòng mới (' . $booking->booking_code . ')',
            ]);

            // 8. Đồng bộ trạng thái phòng vật lý nếu nhận phòng ngay
            $this->syncRoomOccupancyStatus($room->id);

            // 9. Tạo thông báo trong ứng dụng cho khách hàng
            if ($booking->guest_id) {
                UserNotificationModel::create([
                    'guest_id' => $booking->guest_id,
                    'booking_id' => $booking->id,
                    'title' => 'Đặt phòng thành công #' . $booking->booking_code,
                    'message' => sprintf(
                        'Yêu cầu đặt phòng %s từ %s đến %s đã được ghi nhận. Tổng thanh toán: %s VNĐ.',
                        $room->display_name,
                        $checkInDate->format('d/m/Y'),
                        $checkOutDate->format('d/m/Y'),
                        number_format($booking->total_price)
                    ),
                    'type' => 'booking_created',
                    'is_read' => false,
                ]);
            }

            return $booking;
        });

        // 10. Gửi email thông báo tự động chỉ sau khi toàn bộ DB Transaction ngoài cùng đã commit hoàn tất
        if (empty($data['defer_email']) && DB::transactionLevel() === 0) {
            $this->sendBookingEmail($booking, 'created');
        }

        return $booking;
    }

    /**
     * Gửi email xác nhận khởi tạo đơn đặt phòng sau khi giao dịch tổng (Multi-Room Transaction) đã commit.
     */
    public function sendBookingCreatedEmail(BookingModel $booking): void
    {
        $this->sendBookingEmail($booking, 'created');
    }

    /**
     * Chuyển trạng thái đơn đặt phòng theo quy tắc State Machine rõ ràng.
     */
    public function transitionStatus(
        BookingModel $booking,
        string $newStatus,
        ?string $note = null,
        string $actorType = 'admin',
        ?int $actorId = null,
        ?string $targetPaymentStatus = null
    ): BookingModel {
        $shouldSendEmail = false;
        $emailNote = $note;

        $updatedBooking = DB::transaction(function () use ($booking, $newStatus, $note, $actorType, $actorId, $targetPaymentStatus, &$shouldSendEmail, &$emailNote) {
            $lockedBooking = BookingModel::where('id', $booking->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $lockedBooking->status;

            if ($oldStatus === $newStatus) {
                if ($note !== null && $note !== '') {
                    $lockedBooking->admin_note = $note;
                    $lockedBooking->save();
                }
                return $lockedBooking;
            }

            if (!$lockedBooking->canTransitionTo($newStatus)) {
                $oldLabel = BookingModel::STATUS_LABELS[$oldStatus] ?? $oldStatus;
                $newLabel = BookingModel::STATUS_LABELS[$newStatus] ?? $newStatus;
                throw ValidationException::withMessages([
                    'status' => ["Không thể chuyển trạng thái từ \"{$oldLabel}\" sang \"{$newLabel}\" theo quy tắc nghiệp vụ."],
                ]);
            }

            // Chỉ ghi nhận No-Show sau giờ chốt (qua nửa đêm ngày nhận phòng, hoặc ngày dự kiến đến nếu đã xác nhận check-in muộn)
            if ($newStatus === BookingModel::STATUS_NO_SHOW && !$lockedBooking->canBeMarkedNoShow()) {
                $deadline = $lockedBooking->arrival_deadline_date;
                throw ValidationException::withMessages([
                    'status' => [
                        'Chưa thể ghi nhận vắng mặt: khách vẫn có thể đến nhận phòng đến hết ngày '
                        . ($deadline ? $deadline->format('d/m/Y') : 'nhận phòng')
                        . ($lockedBooking->hasConfirmedLateArrival() ? ' (ngày dự kiến đến đã xác nhận check-in muộn).' : '.')
                    ],
                ]);
            }

            // Chặn làm thủ tục Check-in cho các đơn có ngày nhận phòng ở tương lai xa (> 7 ngày)
            if ($newStatus === BookingModel::STATUS_CHECKED_IN && !empty($lockedBooking->check_in_date)) {
                $scheduledCheckIn = Carbon::parse($lockedBooking->check_in_date)->startOfDay();
                if ($scheduledCheckIn->gt(Carbon::today()->addDays(7))) {
                    throw ValidationException::withMessages([
                        'status' => [
                            'Chưa thể làm thủ tục Check-in cho đơn đặt phòng có ngày nhận phòng cách hiện tại quá 7 ngày ('
                            . $scheduledCheckIn->format('d/m/Y')
                            . '). Nếu khách đến nhận phòng sớm, vui lòng cập nhật lại Ngày nhận phòng trước khi Check-in.'
                        ],
                    ]);
                }
            }

            // Nếu xác nhận hoặc check-in, kiểm tra lại phòng không bị vượt số lượng
            if (in_array($newStatus, [BookingModel::STATUS_CONFIRMED, BookingModel::STATUS_CHECKED_IN], true)) {
                $availability = $this->checkRoomAvailability(
                    (int)$lockedBooking->room_id,
                    Carbon::parse($lockedBooking->check_in_date)->format('Y-m-d'),
                    Carbon::parse($lockedBooking->check_out_date)->format('Y-m-d'),
                    (int)$lockedBooking->room_number,
                    (int)$lockedBooking->id
                );

                if (!$availability['available']) {
                    throw ValidationException::withMessages([
                        'status' => ['Không thể xác nhận/check-in vì phòng đã kín lịch bởi một đơn đặt phòng khác.'],
                    ]);
                }
            }

            $lockedBooking->status = $newStatus;
            $lockedBooking->booking_status = $newStatus;

            if ($newStatus === BookingModel::STATUS_CONFIRMED) {
                $lockedBooking->confirmed_at = now();
            } elseif ($newStatus === BookingModel::STATUS_CHECKED_IN) {
                $lockedBooking->checked_in_at = now();
                if (!$lockedBooking->confirmed_at) {
                    $lockedBooking->confirmed_at = now();
                }
            } elseif ($newStatus === BookingModel::STATUS_CHECKED_OUT) {
                $lockedBooking->checked_out_at = now();
                // Đối soát trạng thái thanh toán khi trả phòng (Check-out):
                // Nếu quản trị viên truyền tường minh trạng thái thanh toán thì áp dụng theo lựa chọn;
                // mặc định đối với đơn thanh toán tại khách sạn chưa thu tiền sẽ xác nhận tất toán tại quầy và ghi nhận vào nhật ký kiểm toán.
                if ($targetPaymentStatus !== null && $targetPaymentStatus !== '') {
                    $lockedBooking->payment_status = $targetPaymentStatus;
                    $lockedBooking->is_payment = ($targetPaymentStatus === BookingModel::PAYMENT_PAID) ? 1 : 0;
                    if ($targetPaymentStatus === BookingModel::PAYMENT_PAID && !$lockedBooking->paid_at) {
                        $lockedBooking->paid_at = now();
                    }
                } elseif ($lockedBooking->payment_status === BookingModel::PAYMENT_UNPAID) {
                    $lockedBooking->payment_status = BookingModel::PAYMENT_PAID;
                    $lockedBooking->is_payment = 1;
                    $lockedBooking->paid_at = now();
                    if (empty($lockedBooking->payment_reference)) {
                        $lockedBooking->payment_reference = 'POS-CHECKOUT-' . date('YmdHis');
                    }
                    $note = trim(($note ? $note . ' ' : '') . '(Đã đối soát và xác nhận thu đủ thanh toán khi trả phòng)');
                }
            } elseif ($newStatus === BookingModel::STATUS_CANCELLED) {
                // Kiểm tra chính sách hủy phòng trực tuyến trước 24h so với giờ nhận phòng tiêu chuẩn (14:00) đối với khách hàng
                if ($actorType === 'guest' && in_array($oldStatus, [BookingModel::STATUS_PENDING, BookingModel::STATUS_CONFIRMED], true)) {
                    $deadline = $lockedBooking->free_cancel_deadline;
                    if ($deadline && Carbon::now()->gt($deadline)) {
                        throw ValidationException::withMessages([
                            'status' => [
                                'Theo chính sách khách sạn, khách hàng chỉ được tự hủy miễn phí trực tuyến trước 24 giờ so với giờ nhận phòng tiêu chuẩn (14:00). Vui lòng liên hệ Hotline khách sạn để được hỗ trợ.'
                            ],
                        ]);
                    }
                }
                $lockedBooking->cancelled_at = now();
                $lockedBooking->cancel_reason = $note ?: ($actorType === 'guest' ? 'Khách hàng chủ động hủy đặt phòng' : 'Quản trị viên hủy đặt phòng');

                if ($lockedBooking->payment_status === BookingModel::PAYMENT_PAID) {
                    $lockedBooking->payment_status = BookingModel::PAYMENT_REFUNDED;
                    $lockedBooking->is_payment = 0;
                    $note = ($note ?: $lockedBooking->cancel_reason) . ' (Đã chuyển trạng thái thanh toán sang Hoàn tiền - Refunded)';
                }

                // Xử lý hoàn trả lượt dùng Coupon & chống trục lợi hủy 1 phần trên đơn đặt gộp nhiều phòng (Multi-Room Group Booking)
                if (!empty($lockedBooking->coupon_code)) {
                    $coupon = CouponModel::where('code', $lockedBooking->coupon_code)->lockForUpdate()->first();
                    $isGroupOrder = !empty($lockedBooking->transaction_ref) && strpos((string)$lockedBooking->transaction_ref, 'GRP-') === 0;

                    if ($isGroupOrder) {
                        $activeSiblings = BookingModel::where('transaction_ref', $lockedBooking->transaction_ref)
                            ->where('id', '!=', $lockedBooking->id)
                            ->whereIn('status', BookingModel::ACTIVE_STATUSES)
                            ->lockForUpdate()
                            ->get();

                        if ($activeSiblings->isEmpty()) {
                            if ($coupon && $coupon->used_count > 0) {
                                $coupon->decrement('used_count');
                            }
                        } elseif ($coupon) {
                            $remainingSubtotal = (float)$activeSiblings->sum(function ($sib) {
                                return (float)($sib->subtotal_price ?: ($sib->total_price + $sib->discount_amount));
                            });

                            // Nếu các phòng còn lại không còn đủ điều kiện tối thiểu của mã giảm giá -> Thu hồi chiết khấu chống trục lợi!
                            if ($remainingSubtotal < (float)$coupon->min_order_amount) {
                                foreach ($activeSiblings as $sib) {
                                    $sibSubtotal = (float)($sib->subtotal_price ?: ($sib->total_price + $sib->discount_amount));
                                    $sib->discount_amount = 0;
                                    $sib->total_price = $sibSubtotal;
                                    $sib->coupon_id = null;
                                    $sib->coupon_code = null;
                                    $sib->save();
                                }
                                if ($coupon->used_count > 0) {
                                    $coupon->decrement('used_count');
                                }
                            } else {
                                // Tính lại tổng chiết khấu hợp lệ trên giá trị các phòng còn lại và phân bổ lại theo tỷ lệ
                                $recalculatedDiscount = (float)$coupon->calculateDiscount($remainingSubtotal);
                                $remDisc = $recalculatedDiscount;
                                $sibValues = $activeSiblings->values();
                                foreach ($sibValues as $sIdx => $sib) {
                                    $sibSub = (float)($sib->subtotal_price ?: ($sib->total_price + $sib->discount_amount));
                                    if ($sIdx === $sibValues->count() - 1) {
                                        $newSibDisc = min($sibSub, max(0.0, $remDisc));
                                    } else {
                                        $ratio = $remainingSubtotal > 0 ? ($sibSub / $remainingSubtotal) : 0;
                                        $newSibDisc = min($sibSub, round($recalculatedDiscount * $ratio));
                                        $remDisc -= $newSibDisc;
                                    }
                                    $sib->discount_amount = $newSibDisc;
                                    $sib->total_price = max(0, $sibSub - $newSibDisc);
                                    $sib->save();
                                }
                            }
                        }
                    } else {
                        if ($coupon && $coupon->used_count > 0) {
                            $coupon->decrement('used_count');
                        }
                    }
                }
            } elseif ($newStatus === BookingModel::STATUS_NO_SHOW) {
                $lockedBooking->cancelled_at = now();
                $lockedBooking->cancel_reason = $note ?: 'Khách hàng vắng mặt, không đến nhận phòng';

                // Phí No-Show = số đêm đã giữ phòng (check-in muộn đã xác nhận) + đêm của ngày phải có mặt; mặc định 1 đêm
                $chargeNights = $lockedBooking->no_show_charge_nights;
                $fee = round($lockedBooking->nightly_rate * $chargeNights);
                $lockedBooking->no_show_fee = $fee;

                // Hướng dẫn đối soát cho lễ tân (trạng thái thanh toán vẫn do lễ tân cập nhật thủ công)
                if ($lockedBooking->payment_status === BookingModel::PAYMENT_PAID) {
                    $refundAmount = max(0, (float)$lockedBooking->total_price - $fee);
                    $settlement = $refundAmount > 0
                        ? 'Khách đã thanh toán ' . number_format((float)$lockedBooking->total_price, 0, ',', '.') . ' VNĐ: cần hoàn lại '
                            . number_format($refundAmount, 0, ',', '.') . ' VNĐ (= tổng tiền − phí vắng mặt), khách sạn giữ lại phí vắng mặt.'
                        : 'Khách đã thanh toán, phí vắng mặt bằng toàn bộ giá trị đơn: không hoàn tiền.';
                } else {
                    $settlement = 'Khách chưa thanh toán: cần thu phí vắng mặt ' . number_format($fee, 0, ',', '.')
                        . ' VNĐ qua tiền cọc hoặc thẻ bảo lãnh.';
                }

                $note = trim(($note ? $note . ' ' : '')
                    . '(Đã ghi nhận khách vắng mặt và giải phóng quỹ phòng. Phí vắng mặt: '
                    . number_format($fee, 0, ',', '.') . " VNĐ cho {$chargeNights} đêm"
                    . ($lockedBooking->held_nights > 0 ? ", gồm {$lockedBooking->held_nights} đêm giữ phòng check-in muộn" : '')
                    . '. ' . $settlement . ')');
            }

            if ($actorType === 'admin' && !empty($note)) {
                $lockedBooking->admin_note = $note;
            }

            $lockedBooking->save();

            BookingStatusHistoryModel::create([
                'booking_id' => $lockedBooking->id,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'changed_by_type' => $actorType,
                'changed_by_id' => $actorId,
                'note' => $note ?: ('Chuyển trạng thái sang ' . $lockedBooking->status_label),
            ]);

            if ($lockedBooking->room_id) {
                $this->syncRoomOccupancyStatus((int)$lockedBooking->room_id);
            }

            if ($lockedBooking->guest_id) {
                UserNotificationModel::create([
                    'guest_id' => $lockedBooking->guest_id,
                    'booking_id' => $lockedBooking->id,
                    'title' => "Cập nhật đơn #{$lockedBooking->booking_code}: {$lockedBooking->status_label}",
                    'message' => sprintf(
                        'Đơn đặt phòng #%s đã chuyển sang trạng thái "%s".%s',
                        $lockedBooking->booking_code,
                        $lockedBooking->status_label,
                        $note ? " Ghi chú: {$note}" : ''
                    ),
                    'type' => 'booking_' . $newStatus,
                    'is_read' => false,
                ]);
            }

            $shouldSendEmail = true;
            $emailNote = $note;

            return $lockedBooking;
        });

        if ($shouldSendEmail) {
            $this->sendBookingEmail($updatedBooking, $newStatus, $emailNote);
        }

        return $updatedBooking;
    }

    /**
     * Nghiệp vụ Đổi phòng tại chỗ (Room Relocation / Swap) dành cho Quản trị viên
     * khi phòng gặp sự cố kỹ thuật (điều hòa, điện nước...) hoặc khách có nhu cầu đổi phòng.
     */
    public function relocateRoom(
        BookingModel $booking,
        int $newRoomId,
        ?string $adminNote = null,
        ?int $adminId = null,
        ?string $adminName = null
    ): BookingModel {
        return DB::transaction(function () use ($booking, $newRoomId, $adminNote, $adminId, $adminName) {
            $lockedBooking = BookingModel::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            if (!in_array($lockedBooking->status, [BookingModel::STATUS_PENDING, BookingModel::STATUS_CONFIRMED, BookingModel::STATUS_CHECKED_IN], true)) {
                throw ValidationException::withMessages([
                    'room_id' => ['Chỉ có thể đổi phòng cho các đơn đặt phòng đang hoạt động (Chờ xác nhận, Đã xác nhận hoặc Đang nhận phòng).'],
                ]);
            }

            if ((int)$lockedBooking->room_id === (int)$newRoomId) {
                throw ValidationException::withMessages([
                    'room_id' => ['Phòng mới được chọn trùng với phòng hiện tại của đơn đặt phòng.'],
                ]);
            }

            $newRoom = RoomModel::with('hotel')->findOrFail($newRoomId);

            // Kiểm tra phòng mới có đủ chỗ trống trong khoảng thời gian nhận - trả phòng không
            $availability = $this->checkRoomAvailability(
                (int)$newRoom->id,
                Carbon::parse($lockedBooking->check_in_date)->format('Y-m-d'),
                Carbon::parse($lockedBooking->check_out_date)->format('Y-m-d'),
                (int)$lockedBooking->room_number,
                (int)$lockedBooking->id
            );

            if (!$availability['available']) {
                throw ValidationException::withMessages([
                    'room_id' => ["Phòng mới \"{$newRoom->display_name}\" không đủ quỹ phòng trống trong khoảng thời gian lưu trú của khách."],
                ]);
            }

            $oldRoomName = optional($lockedBooking->room)->display_name ?: ('Phòng #' . $lockedBooking->room_id);
            $newRoomName = $newRoom->display_name;

            $lockedBooking->room_id = $newRoom->id;
            if ($newRoom->hotel_id) {
                $lockedBooking->hotel_id = $newRoom->hotel_id;
            }

            $swapLog = "Đổi phòng: từ \"{$oldRoomName}\" sang \"{$newRoomName}\"." . ($adminNote ? " Lý do: {$adminNote}" : '');
            $lockedBooking->admin_note = trim(($lockedBooking->admin_note ? $lockedBooking->admin_note . "\n" : '') . "[" . now()->format('d/m/Y H:i') . "] " . $swapLog);
            $lockedBooking->save();

            BookingStatusHistoryModel::create([
                'booking_id' => $lockedBooking->id,
                'from_status' => $lockedBooking->status,
                'to_status' => $lockedBooking->status,
                'changed_by_type' => 'admin',
                'changed_by_id' => $adminId,
                'changed_by_name' => $adminName ?: 'Quản trị viên',
                'note' => $swapLog,
            ]);

            return $lockedBooking;
        });
    }

    /**
     * Khách hàng gửi yêu cầu Check-in muộn kèm ngày dự kiến đến.
     * Đơn giữ nguyên ngày nhận/trả phòng và tổng tiền: các đêm trước ngày dự kiến đến là đêm giữ phòng (tính 100% giá).
     * Yêu cầu chỉ có hiệu lực (chặn No-Show) sau khi quản trị viên xác nhận.
     */
    public function requestLateArrival(
        BookingModel $booking,
        string $expectedArrivalDate,
        ?string $note = null,
        ?int $guestId = null,
        ?string $guestName = null
    ): BookingModel {
        return DB::transaction(function () use ($booking, $expectedArrivalDate, $note, $guestId, $guestName) {
            $locked = BookingModel::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            if (!$locked->canRequestLateArrival()) {
                throw ValidationException::withMessages([
                    'expected_arrival_date' => ['Đơn đặt phòng này không thể gửi yêu cầu check-in muộn (đơn đã kết thúc, đã nhận phòng hoặc đã được xác nhận check-in muộn).'],
                ]);
            }

            $arrival = $this->validateExpectedArrivalDate($locked, $expectedArrivalDate);
            $note = trim((string)$note);

            $locked->late_arrival_status = BookingModel::LATE_ARRIVAL_REQUESTED;
            $locked->expected_arrival_date = $arrival->format('Y-m-d');
            $locked->late_arrival_note = $note !== '' ? mb_substr($note, 0, 500) : null;
            $locked->late_arrival_requested_at = now();
            $locked->late_arrival_confirmed_at = null;
            $locked->late_arrival_confirmed_by = null;
            $locked->save();

            $heldNights = Carbon::parse($locked->check_in_date)->startOfDay()->diffInDays($arrival);
            BookingStatusHistoryModel::create([
                'booking_id' => $locked->id,
                'from_status' => $locked->status,
                'to_status' => $locked->status,
                'changed_by_type' => 'guest',
                'changed_by_id' => $guestId,
                'changed_by_name' => $guestName ?: ($locked->name ?: 'Khách hàng'),
                'note' => 'Khách yêu cầu check-in muộn, dự kiến đến ngày ' . $arrival->format('d/m/Y')
                    . ($heldNights > 0 ? " ({$heldNights} đêm giữ phòng)" : '')
                    . ($note !== '' ? ". Ghi chú: {$note}" : ''),
            ]);

            return $locked;
        });
    }

    /**
     * Quản trị viên xác nhận hoặc từ chối Check-in muộn. Có thể xác nhận trực tiếp
     * (khách báo qua điện thoại) dù khách chưa gửi yêu cầu trên hệ thống.
     */
    public function reviewLateArrival(
        BookingModel $booking,
        bool $approve,
        ?string $expectedArrivalDate = null,
        ?string $adminNote = null,
        ?int $adminId = null,
        ?string $adminName = null
    ): BookingModel {
        return DB::transaction(function () use ($booking, $approve, $expectedArrivalDate, $adminNote, $adminId, $adminName) {
            $locked = BookingModel::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            if (!in_array($locked->booking_status, [BookingModel::STATUS_PENDING, BookingModel::STATUS_CONFIRMED], true)) {
                throw ValidationException::withMessages([
                    'late_arrival' => ['Chỉ xử lý check-in muộn cho đơn đang Chờ xác nhận hoặc Đã xác nhận.'],
                ]);
            }

            $adminNote = trim((string)$adminNote);

            if ($approve) {
                $arrival = $this->validateExpectedArrivalDate($locked, (string)($expectedArrivalDate ?: $locked->expected_arrival_date), false);
                $locked->late_arrival_status = BookingModel::LATE_ARRIVAL_CONFIRMED;
                $locked->expected_arrival_date = $arrival->format('Y-m-d');
                $locked->late_arrival_confirmed_at = now();
                $locked->late_arrival_confirmed_by = $adminId;
                if (empty($locked->late_arrival_requested_at)) {
                    $locked->late_arrival_requested_at = now();
                }
                $locked->save();

                $held = $locked->held_nights;
                $logNote = 'Xác nhận check-in muộn: khách dự kiến đến ngày ' . $arrival->format('d/m/Y')
                    . ($held > 0
                        ? ". Giữ phòng {$held} đêm (" . number_format(round($locked->nightly_rate * $held), 0, ',', '.') . ' VNĐ, đã nằm trong tổng tiền đơn)'
                        : '')
                    . ($adminNote !== '' ? ". Ghi chú: {$adminNote}" : '');
                $title = "Đơn #{$locked->booking_code}: Đã xác nhận check-in muộn";
                $message = 'Khách sạn đã xác nhận giữ phòng đến ngày ' . $arrival->format('d/m/Y') . '.'
                    . ($held > 0 ? " Các đêm giữ phòng ({$held} đêm) vẫn được tính theo giá phòng đã đặt." : '');
            } else {
                if ($locked->late_arrival_status !== BookingModel::LATE_ARRIVAL_REQUESTED) {
                    throw ValidationException::withMessages([
                        'late_arrival' => ['Không có yêu cầu check-in muộn nào đang chờ xử lý.'],
                    ]);
                }
                $locked->late_arrival_status = BookingModel::LATE_ARRIVAL_REJECTED;
                $locked->late_arrival_confirmed_at = null;
                $locked->late_arrival_confirmed_by = $adminId;
                $locked->save();

                $logNote = 'Từ chối yêu cầu check-in muộn' . ($adminNote !== '' ? ". Lý do: {$adminNote}" : '');
                $title = "Đơn #{$locked->booking_code}: Yêu cầu check-in muộn không được chấp nhận";
                $message = 'Khách sạn không thể giữ phòng theo ngày dự kiến đến của Quý khách. Vui lòng đến nhận phòng đúng ngày '
                    . Carbon::parse($locked->check_in_date)->format('d/m/Y') . ' hoặc liên hệ Hotline để được hỗ trợ.'
                    . ($adminNote !== '' ? " Lý do: {$adminNote}" : '');
            }

            BookingStatusHistoryModel::create([
                'booking_id' => $locked->id,
                'from_status' => $locked->status,
                'to_status' => $locked->status,
                'changed_by_type' => 'admin',
                'changed_by_id' => $adminId,
                'changed_by_name' => $adminName ?: 'Quản trị viên',
                'note' => $logNote,
            ]);

            if ($locked->guest_id) {
                UserNotificationModel::create([
                    'guest_id' => $locked->guest_id,
                    'booking_id' => $locked->id,
                    'title' => $title,
                    'message' => $message,
                    'type' => 'booking_late_arrival_' . ($approve ? 'confirmed' : 'rejected'),
                    'is_read' => false,
                ]);
            }

            return $locked;
        });
    }

    /**
     * Ngày dự kiến đến phải nằm trong [ngày nhận phòng, ngày trả phòng - 1] và (với khách) không ở quá khứ.
     */
    protected function validateExpectedArrivalDate(BookingModel $booking, string $rawDate, bool $disallowPast = true): Carbon
    {
        try {
            $arrival = Carbon::parse($rawDate)->startOfDay();
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'expected_arrival_date' => ['Ngày dự kiến đến không hợp lệ.'],
            ]);
        }

        $checkIn = Carbon::parse($booking->check_in_date)->startOfDay();
        $lastNight = Carbon::parse($booking->check_out_date)->startOfDay()->subDay();

        if ($arrival->lt($checkIn) || $arrival->gt($lastNight)) {
            throw ValidationException::withMessages([
                'expected_arrival_date' => [
                    'Ngày dự kiến đến phải nằm trong khoảng từ ' . $checkIn->format('d/m/Y') . ' đến ' . $lastNight->format('d/m/Y') . ' (trước ngày trả phòng ít nhất 1 đêm).'
                ],
            ]);
        }

        if ($disallowPast && $arrival->lt(Carbon::today())) {
            throw ValidationException::withMessages([
                'expected_arrival_date' => ['Ngày dự kiến đến không được ở trong quá khứ.'],
            ]);
        }

        return $arrival;
    }

    /**
     * Kiểm toán đêm (Night Audit): tự động ghi nhận No-Show cho các đơn Đã xác nhận mà khách không đến
     * khi đã qua ngày phải có mặt (ngày nhận phòng hoặc ngày dự kiến đến đã xác nhận check-in muộn).
     * Bỏ qua đơn có yêu cầu check-in muộn đang chờ duyệt để lễ tân xử lý thủ công, tránh đánh No-Show nhầm.
     */
    public function markNoShowBookings(): array
    {
        $today = Carbon::today()->format('Y-m-d');

        $candidates = BookingModel::where(function ($q) {
                $q->where('status', BookingModel::STATUS_CONFIRMED)
                    ->orWhere('booking_status', BookingModel::STATUS_CONFIRMED);
            })
            ->where('check_in_date', '<', $today)
            ->get();

        $result = ['marked' => 0, 'skipped_pending_review' => 0];

        foreach ($candidates as $booking) {
            if ($booking->late_arrival_status === BookingModel::LATE_ARRIVAL_REQUESTED) {
                $result['skipped_pending_review']++;
                continue;
            }
            if (!$booking->canBeMarkedNoShow()) {
                continue;
            }

            try {
                $this->transitionStatus(
                    $booking,
                    BookingModel::STATUS_NO_SHOW,
                    'Kiểm toán đêm: Hệ thống tự động ghi nhận khách không đến nhận phòng.',
                    'system',
                    null
                );
                $result['marked']++;
            } catch (\Throwable $e) {
                Log::warning("Auto no-show booking #{$booking->id} skipped: " . $e->getMessage());
            }
        }

        return $result;
    }

    /**
     * Tự động hủy các đơn đặt phòng thanh toán trực tuyến quá hạn chưa thanh toán (Pending Timeout)
     * để giải phóng quỹ phòng bị giữ ảo.
     */
    public function cleanupExpiredPendingBookings(int $timeoutMinutes = 30): int
    {
        $timeoutMinutes = max(5, $timeoutMinutes);
        $cutoff = Carbon::now()->subMinutes($timeoutMinutes);

        $expiredBookings = BookingModel::where(function ($q) {
                $q->where('booking_status', BookingModel::STATUS_PENDING)
                    ->orWhere('status', BookingModel::STATUS_PENDING);
            })
            ->where('payment_status', BookingModel::PAYMENT_UNPAID)
            ->where('payment_id', '!=', 1)
            ->where('created_at', '<=', $cutoff)
            ->get();

        $cancelledCount = 0;
        foreach ($expiredBookings as $expired) {
            try {
                $this->transitionStatus(
                    $expired,
                    BookingModel::STATUS_CANCELLED,
                    "Hệ thống tự động hủy đơn thanh toán trực tuyến quá hạn {$timeoutMinutes} phút chưa hoàn tất thanh toán.",
                    'system',
                    null
                );
                $cancelledCount++;
            } catch (\Throwable $e) {
                Log::warning("Cleanup expired booking #{$expired->id} skipped: " . $e->getMessage());
            }
        }

        return $cancelledCount;
    }

    /**
     * Đồng bộ trạng thái vật lý cho toàn bộ danh sách phòng trong hệ thống.
     */
    public function syncAllRoomsOccupancyStatus(): int
    {
        $roomIds = RoomModel::pluck('id');
        foreach ($roomIds as $rId) {
            $this->syncRoomOccupancyStatus((int)$rId);
        }
        return $roomIds->count();
    }

    /**
     * Đồng bộ trạng thái phòng vật lý dựa trên các đơn đang check-in hiện tại.
     */
    public function syncRoomOccupancyStatus(int $roomId): void
    {
        $room = RoomModel::find($roomId);
        if (!$room || in_array($room->status, [RoomModel::STATUS_MAINTENANCE, RoomModel::STATUS_INACTIVE], true)) {
            return;
        }

        $checkedInRooms = (int)BookingModel::where('room_id', $roomId)
            ->where('status', BookingModel::STATUS_CHECKED_IN)
            ->sum('room_number');

        if ($checkedInRooms >= max(1, (int)$room->quantity)) {
            $room->status = RoomModel::STATUS_OCCUPIED;
        } else {
            $room->status = RoomModel::STATUS_AVAILABLE;
        }

        $room->save();
    }

    /**
     * Gửi email thông báo an toàn (không làm gián đoạn giao dịch nếu SMTP chưa cấu hình).
     */
    public function sendBookingEmail(BookingModel $booking, string $eventType, ?string $note = null): void
    {
        if (empty($booking->email)) {
            return;
        }

        try {
            Mail::to($booking->email)->send(new BookingStatusMail($booking, $eventType, $note));
        } catch (\Throwable $e) {
            Log::info('Booking notification email logged/skipped: ' . $e->getMessage());
        }
    }
}
