<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Admin\RoomModel;
use App\Models\Frontend\BookingModel;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * API / AJAX kiểm tra mã giảm giá và tính lại tổng tiền (Hỗ trợ cả đơn 1 phòng và đơn đặt gộp nhiều phòng).
     */
    public function previewPricing(Request $request)
    {
        $checkIn = $request->input('check_in_date', $request->input('checkin'));
        $checkOut = $request->input('check_out_date', $request->input('checkout'));
        $couponCode = $request->input('coupon_code');
        $guestUser = Auth::user() ?: Auth::guard('guest')->user();
        $previewGuestId = $guestUser ? (int)$guestUser->id : null;
        $previewGuestEmail = $request->input('email') ?: ($guestUser ? $guestUser->email : null);

        // Trường hợp đặt gộp nhiều phòng (multi-room checkout)
        if ($request->filled('room_ids')) {
            $rawIds = $request->input('room_ids');
            $rawQtys = $request->input('quantities', $request->input('number_room', []));
            $rIds = is_array($rawIds) ? $rawIds : explode(',', (string)$rawIds);
            $rQtys = is_array($rawQtys) ? $rawQtys : explode(',', (string)$rawQtys);

            $nights = $this->bookingService->calculateNights($checkIn, $checkOut);
            $combinedSubtotal = 0.0;
            foreach (array_values($rIds) as $idx => $rid) {
                $rm = RoomModel::find((int)$rid);
                if ($rm) {
                    $qty = max(1, (int)($rQtys[$idx] ?? 1));
                    $combinedSubtotal += (float)$rm->final_price * $nights * $qty;
                }
            }

            $discountAmount = 0;
            $couponError = null;
            if (!empty($couponCode)) {
                $code = strtoupper(trim($couponCode));
                $coupon = \App\Models\Admin\CouponModel::where('code', $code)->first();
                if (!$coupon) {
                    $couponError = 'Mã giảm giá không tồn tại.';
                } else {
                    list($valid, $msg) = $coupon->validateForOrder($combinedSubtotal, $previewGuestId, $previewGuestEmail);
                    if (!$valid) {
                        $couponError = $msg;
                    } else {
                        $discountAmount = (int)$coupon->calculateDiscount($combinedSubtotal);
                    }
                }
            }

            $bestCoupon = $this->bookingService->findBestCouponForSubtotal($combinedSubtotal);
            $finalTotal = max(0, (int)$combinedSubtotal - $discountAmount);

            return response()->json([
                'nights' => $nights,
                'subtotal' => (int)$combinedSubtotal,
                'discount_amount' => $discountAmount,
                'final_total' => $finalTotal,
                'coupon_error' => $couponError,
                'best_coupon' => $bestCoupon,
            ]);
        }

        $room = RoomModel::findOrFail($request->input('room_id'));
        $roomNumber = max(1, (int)$request->input('room_number', $request->input('quantity', 1)));
        $ignoreBookingId = $request->filled('ignore_booking_id') ? (int)$request->input('ignore_booking_id') : null;

        $availability = $this->bookingService->checkRoomAvailability($room->id, $checkIn, $checkOut, $roomNumber, $ignoreBookingId);
        $pricing = $this->bookingService->calculatePricing($room, $checkIn, $checkOut, $roomNumber, $couponCode, $previewGuestId, $previewGuestEmail);
        $bestCoupon = $this->bookingService->findBestCouponForSubtotal((float)$pricing['subtotal']);

        $alternativeRooms = [];
        if (!$availability['available']) {
            $candidates = RoomModel::with(['hotel', 'roomType'])
                ->where('id', '!=', $room->id)
                ->where('status', '!=', RoomModel::STATUS_INACTIVE)
                ->orderByRaw('CASE WHEN hotel_id = ? THEN 0 ELSE 1 END', [(int)$room->hotel_id])
                ->limit(6)
                ->get();
            $this->bookingService->attachBatchAvailability($candidates, $checkIn, $checkOut);
            foreach ($candidates as $cand) {
                if ($cand->available_qty >= $roomNumber) {
                    $alternativeRooms[] = [
                        'id' => $cand->id,
                        'name' => $cand->display_name,
                        'hotel_name' => optional($cand->hotel)->name,
                        'price_formatted' => number_format($cand->final_price, 0, ',', '.') . ' VNĐ/đêm',
                        'available_qty' => $cand->available_qty,
                        'url' => route('room.detail', ['id' => $cand->id, 'checkin' => $checkIn, 'checkout' => $checkOut]),
                    ];
                }
                if (count($alternativeRooms) >= 3) {
                    break;
                }
            }
        }

        return response()->json([
            'availability' => $availability,
            'pricing' => $pricing,
            'available_qty' => $availability['available_qty'],
            'nights' => $pricing['nights'],
            'subtotal' => (int)$pricing['subtotal'],
            'discount_amount' => (int)$pricing['discount_amount'],
            'final_total' => (int)$pricing['total_price'],
            'coupon_error' => $pricing['coupon_error'],
            'best_coupon' => $bestCoupon,
            'alternative_rooms' => $alternativeRooms,
        ]);
    }

    /**
     * Xử lý lưu đơn đặt phòng từ khách hàng (Hỗ trợ cả form đặt 1 phòng chi tiết và form đặt nhiều phòng).
     * Sử dụng BookingService với Database Transaction + lockForUpdate() chống đặt trùng lịch.
     */
    public function store(Request $request)
    {
        if (!$request->filled('check_in_date') && $request->filled('checkin')) {
            $request->merge(['check_in_date' => $request->input('checkin')]);
        }
        if (!$request->filled('check_out_date') && $request->filled('checkout')) {
            $request->merge(['check_out_date' => $request->input('checkout')]);
        }
        if (!$request->filled('room_id') && $request->filled('room')) {
            $request->merge(['room_id' => $request->input('room')]);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'room_id' => 'required',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên người liên hệ.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'check_in_date.required' => 'Vui lòng chọn ngày nhận phòng.',
            'check_in_date.after_or_equal' => 'Ngày nhận phòng không được nhỏ hơn ngày hôm nay.',
            'check_out_date.required' => 'Vui lòng chọn ngày trả phòng.',
            'check_out_date.after' => 'Ngày trả phòng phải lớn hơn ngày nhận phòng ít nhất 1 đêm.',
            'room_id.required' => 'Vui lòng chọn phòng cần đặt.',
        ]);

        $rawRoomIds = $request->input('room_id');
        $rawRoomNumbers = $request->input('number_room', $request->input('room_number', $request->input('quantity', 1)));
        $roomIds = is_array($rawRoomIds) ? $rawRoomIds : [$rawRoomIds];
        $roomNumbers = is_array($rawRoomNumbers) ? $rawRoomNumbers : [$rawRoomNumbers];

        $guestId = Auth::id() ?: (Auth::guard('guest')->id() ?: $request->input('guest_id'));
        $paymentId = (int)$request->input('payment_id', $request->input('payment', 1));
        $couponCode = $request->input('coupon_code');
        $phone = $request->input('phone', $request->input('phone_number'));

        $createdBookings = [];
        $grandTotal = 0;

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use (
                $roomIds,
                $roomNumbers,
                $guestId,
                $request,
                $phone,
                $paymentId,
                $couponCode,
                &$createdBookings,
                &$grandTotal
            ) {
                $isMultiRoom = count($roomIds) > 1;
                $groupTransactionRef = $isMultiRoom
                    ? ('GRP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5)))
                    : null;
                $nights = $this->bookingService->calculateNights(
                    $request->input('check_in_date'),
                    $request->input('check_out_date')
                );
                $combinedSubtotal = 0.0;
                $lineSubtotals = [];
                $loadedRooms = [];

                foreach (array_values($roomIds) as $idx => $rId) {
                    $qty = max(1, (int)($roomNumbers[$idx] ?? 1));
                    $rmObj = RoomModel::find((int)$rId);
                    $loadedRooms[$idx] = $rmObj;
                    $lineSub = $rmObj ? ((float)$rmObj->final_price * $nights * $qty) : 0.0;
                    $lineSubtotals[$idx] = $lineSub;
                    $combinedSubtotal += $lineSub;
                }

                $totalOrderDiscount = 0.0;
                if (!empty($couponCode) && $isMultiRoom) {
                    $cpObj = \App\Models\Admin\CouponModel::where('code', strtoupper(trim($couponCode)))->first();
                    if ($cpObj) {
                        list($cpValid, ) = $cpObj->validateForOrder($combinedSubtotal, $guestId, $request->input('email'));
                        if ($cpValid) {
                            $totalOrderDiscount = (float)$cpObj->calculateDiscount($combinedSubtotal);
                        }
                    }
                }
                $remainingDiscount = $totalOrderDiscount;

                // Tổng số khách người dùng nhập cho cả đơn; với đơn nhiều phòng sẽ được chia lần lượt cho từng hạng phòng
                $rawAdults = max(1, (int)$request->input('adult_number', $request->input('adults', $request->input('person_number', 2))));
                $rawChildren = max(0, (int)$request->input('children_number', $request->input('children', 0)));
                $adultsLeft = $rawAdults;
                $childrenLeft = $rawChildren;
                $lineCount = count($roomIds);

                foreach (array_values($roomIds) as $index => $roomId) {
                    $qty = max(1, (int)($roomNumbers[$index] ?? 1));
                    $rmObj = $loadedRooms[$index] ?? null;

                    if ($isMultiRoom && $rmObj) {
                        $isLastLine = $index === $lineCount - 1;
                        // Mỗi dòng giữ lại ít nhất 1 người lớn cho các dòng phía sau
                        $reserveForRest = $lineCount - $index - 1;
                        $adultCap = max(1, (int)$rmObj->max_capacity * $qty);
                        $childCap = max(0, (int)($rmObj->max_children ?? 2) * $qty);
                        $lineAdults = $isLastLine
                            ? max(1, $adultsLeft)
                            : max(1, min($adultCap, $adultsLeft - $reserveForRest));
                        $lineChildren = $isLastLine ? $childrenLeft : min($childCap, $childrenLeft);
                        $adultsLeft = max(0, $adultsLeft - $lineAdults);
                        $childrenLeft = max(0, $childrenLeft - $lineChildren);
                    } else {
                        $lineAdults = $rawAdults;
                        $lineChildren = $rawChildren;
                    }

                    $lineDiscountOverride = null;
                    if ($isMultiRoom && !empty($couponCode)) {
                        if ($index === count($roomIds) - 1) {
                            $lineDiscountOverride = max(0.0, $remainingDiscount);
                        } else {
                            $ratio = $combinedSubtotal > 0 ? ($lineSubtotals[$index] / $combinedSubtotal) : 0;
                            $lineDiscountOverride = round($totalOrderDiscount * $ratio);
                            $remainingDiscount -= $lineDiscountOverride;
                        }
                    }

                    $bookingPayload = [
                        'guest_id' => $guestId,
                        'room_id' => (int)$roomId,
                        'name' => $request->input('name'),
                        'email' => $request->input('email'),
                        'phone' => $phone,
                        'phone_number' => $phone,
                        'address' => $request->input('address'),
                        'room_number' => $qty,
                        'adult_number' => $lineAdults,
                        'children_number' => $lineChildren,
                        'message' => $request->input('booking_note', $request->input('message', $request->input('note'))),
                        'payment_id' => $paymentId,
                        'payment_status' => BookingModel::PAYMENT_UNPAID,
                        'transaction_ref' => $groupTransactionRef,
                        'coupon_code' => ($isMultiRoom ? ($lineDiscountOverride > 0 || $index === 0 ? $couponCode : null) : ($index === 0 ? $couponCode : null)),
                        'order_subtotal_for_coupon' => $combinedSubtotal,
                        'skip_coupon_increment' => $index > 0,
                        'defer_email' => true,
                        'status' => BookingModel::STATUS_PENDING,
                        'check_in_date' => $request->input('check_in_date'),
                        'check_out_date' => $request->input('check_out_date'),
                    ];
                    if ($lineDiscountOverride !== null) {
                        $bookingPayload['override_discount_amount'] = $lineDiscountOverride;
                    }

                    $booking = $this->bookingService->createBooking($bookingPayload, 'guest', $guestId ? (int)$guestId : null);

                    $createdBookings[] = $booking;
                    $grandTotal += (float)$booking->total_price;
                }
            });
        } catch (ValidationException $ve) {
            $firstErr = collect($ve->errors())->flatten()->first() ?: 'Không thể đặt phòng do trùng lịch hoặc dữ liệu không hợp lệ.';
            return redirect()->back()->withInput()->with('error', $firstErr)->withErrors($ve->errors());
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        // Gửi email xác nhận chỉ sau khi toàn bộ giao dịch đặt phòng (kể cả đặt nhiều phòng) đã commit thành công
        foreach ($createdBookings as $createdBooking) {
            $this->bookingService->sendBookingCreatedEmail($createdBooking);
        }

        $primaryBooking = $createdBookings[0];
        $allBookingIds = collect($createdBookings)->pluck('id')->implode(',');
        $sandboxSig = \App\Http\Controllers\PaymentController::generateSandboxSignature(
            (int)$primaryBooking->id,
            $allBookingIds,
            (float)$grandTotal
        );
        session([
            'last_booking_id' => $primaryBooking->id,
            'last_booking_ids' => $allBookingIds,
            'last_booking_code' => $primaryBooking->booking_code,
            'last_booking_email' => $primaryBooking->email,
            'last_booking_phone' => $primaryBooking->phone,
            'sandbox_sig_' . $primaryBooking->id => $sandboxSig,
        ]);

        if ($paymentId === 2) {
            return redirect()->route('payment.sandbox', [
                'booking_id' => $primaryBooking->id,
                'booking_ids' => $allBookingIds,
                'booking_code' => $primaryBooking->booking_code,
                'total_price' => $grandTotal,
            ]);
        }

        return view('frontend.contents.booking.payment', [
            'createdBookings' => $createdBookings,
            'booking' => $primaryBooking,
        ]);
    }

    /**
     * Khách hàng tự phục vụ: Gửi yêu cầu đặc biệt / Bổ sung ghi chú cho đơn đặt phòng.
     * Áp dụng cho cả khách thành viên và khách tra cứu đơn qua mã BK-...
     */
    public function addSpecialRequest(Request $request, $id)
    {
        $isLateArrival = $request->boolean('late_arrival');
        $request->validate([
            'note' => ($isLateArrival ? 'nullable' : 'required') . '|string|max:500',
            'expected_arrival_date' => $isLateArrival ? 'required|date' : 'nullable',
        ], [
            'note.required' => 'Vui lòng nhập nội dung yêu cầu đặc biệt của Quý khách.',
            'expected_arrival_date.required' => 'Vui lòng chọn ngày dự kiến đến nhận phòng.',
            'expected_arrival_date.date' => 'Ngày dự kiến đến không hợp lệ.',
        ]);

        $booking = BookingModel::findOrFail($id);

        // Xác thực quyền: Khách đã đăng nhập hoặc khách vãng lai khớp thông tin
        $currentGuestId = Auth::id() ?: Auth::guard('guest')->id();
        $isAuthorized = false;

        if ($currentGuestId && (int)$booking->guest_id === (int)$currentGuestId) {
            $isAuthorized = true;
        } else {
            $code = trim((string)$request->input('booking_code', session('last_booking_code')));
            $email = trim((string)$request->input('email', session('last_booking_email')));
            $sessionBookingId = (int)session('last_booking_id', 0);
            if ($sessionBookingId === (int)$booking->id || ($code && strcasecmp($code, (string)$booking->booking_code) === 0 && $email && strcasecmp($email, (string)$booking->email) === 0)) {
                $isAuthorized = true;
            }
        }

        if (!$isAuthorized && !Auth::guard('admin')->check()) {
            return redirect()->back()->with('error', 'Quý khách không có quyền gửi yêu cầu cho đơn đặt phòng này.');
        }

        $newNote = trim((string)$request->input('note'));

        if ($isLateArrival) {
            try {
                $this->bookingService->requestLateArrival(
                    $booking,
                    (string)$request->input('expected_arrival_date'),
                    $newNote,
                    $currentGuestId ?: null,
                    $booking->name
                );
            } catch (\Illuminate\Validation\ValidationException $ve) {
                $firstErr = collect($ve->errors())->flatten()->first() ?: 'Không thể gửi yêu cầu check-in muộn.';
                return redirect()->back()->with('error', $firstErr);
            }

            // Ghi chú đã được lưu kèm yêu cầu check-in muộn & lịch sử xử lý
            return redirect()->back()->with('success', 'Đã gửi yêu cầu check-in muộn. Khách sạn sẽ xác nhận và thông báo lại cho Quý khách.');
        }

        $timestamp = now()->format('d/m/Y H:i');
        $appendStr = "[{$timestamp} Khách yêu cầu]: {$newNote}";
        $booking->note = trim(($booking->note ? $booking->note . "\n" : '') . $appendStr);
        $booking->message = $booking->note;
        $booking->save();

        // Tạo thông báo lịch sử cho quản trị viên theo dõi
        \App\Models\Frontend\BookingStatusHistoryModel::create([
            'booking_id' => $booking->id,
            'from_status' => $booking->status,
            'to_status' => $booking->status,
            'changed_by_type' => 'guest',
            'changed_by_id' => $currentGuestId,
            'changed_by_name' => $booking->name ?: 'Khách hàng',
            'note' => "Khách hàng bổ sung yêu cầu: {$newNote}",
        ]);

        return redirect()->back()->with('success', 'Đã gửi yêu cầu đặc biệt tới khách sạn thành công!');
    }
}
