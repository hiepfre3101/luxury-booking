<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\CouponModel;
use App\Models\Admin\HotelModel;
use App\Models\Admin\RoomModel;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\GuestModel;
use App\Models\Frontend\PaymentModel;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingManagerController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Danh sách đặt phòng với tìm kiếm theo mã đặt phòng, khách hàng, ngày, trạng thái.
     */
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));
        $status = $request->input('status');
        $paymentStatus = $request->input('payment_status');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $hotelId = $request->input('hotel_id');

        $query = BookingModel::with(['hotel', 'room.roomType', 'guest', 'payment'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(!empty($status), function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when(!empty($paymentStatus), function ($q) use ($paymentStatus) {
                $q->where('payment_status', $paymentStatus);
            })
            ->when(!empty($hotelId), function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            })
            ->when(!empty($dateFrom), function ($q) use ($dateFrom) {
                $q->whereDate('check_in_date', '>=', $dateFrom);
            })
            ->when(!empty($dateTo), function ($q) use ($dateTo) {
                $q->whereDate('check_out_date', '<=', $dateTo);
            })
            ->orderByDesc('id');

        $bookings = $query->paginate(10)->appends($request->query());
        $hotels = HotelModel::orderBy('name')->get();

        // Thống kê nhanh theo trạng thái
        $statusSummary = [
            'all' => BookingModel::count(),
            'pending' => BookingModel::where('status', BookingModel::STATUS_PENDING)->count(),
            'confirmed' => BookingModel::where('status', BookingModel::STATUS_CONFIRMED)->count(),
            'checked_in' => BookingModel::where('status', BookingModel::STATUS_CHECKED_IN)->count(),
            'checked_out' => BookingModel::where('status', BookingModel::STATUS_CHECKED_OUT)->count(),
            'cancelled' => BookingModel::where('status', BookingModel::STATUS_CANCELLED)->count(),
        ];

        return view('admin.contents.booking.index', compact(
            'bookings',
            'hotels',
            'statusSummary',
            'search',
            'status',
            'paymentStatus',
            'dateFrom',
            'dateTo',
            'hotelId'
        ));
    }

    /**
     * Form thêm mới đơn đặt phòng từ trang quản trị.
     */
    public function create()
    {
        $hotels = HotelModel::where('is_active', 1)->orderBy('name')->get();
        $rooms = RoomModel::with(['hotel', 'roomType'])->orderBy('hotel_id')->get();
        $guests = GuestModel::orderBy('user_name')->get();
        $payments = PaymentModel::orderBy('id')->get();
        $coupons = CouponModel::where('is_active', 1)
            ->orderBy('code')
            ->get()
            ->filter(function (CouponModel $c) {
                return $c->isValidNow();
            })
            ->values();

        return view('admin.contents.booking.create', compact('hotels', 'rooms', 'guests', 'payments', 'coupons'));
    }

    /**
     * Lưu đơn đặt phòng mới từ Admin (vẫn áp dụng đầy đủ cơ chế chống đặt trùng lịch).
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|integer|exists:room,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'room_number' => 'required|integer|min:1',
            'adult_number' => 'required|integer|min:1',
        ], [
            'room_id.required' => 'Vui lòng chọn phòng.',
            'name.required' => 'Vui lòng nhập họ tên khách hàng.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'check_in_date.required' => 'Vui lòng chọn ngày nhận phòng.',
            'check_out_date.required' => 'Vui lòng chọn ngày trả phòng.',
            'check_out_date.after' => 'Ngày trả phòng phải sau ngày nhận phòng ít nhất 1 đêm.',
        ]);

        $room = RoomModel::findOrFail($request->room_id);
        $adminId = Auth::guard('admin')->id();

        try {
            $booking = $this->bookingService->createBooking([
                'guest_id' => $request->input('guest_id') ?: null,
                'hotel_id' => $room->hotel_id,
                'room_id' => $room->id,
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'address' => $request->input('address'),
                'room_number' => (int)$request->input('room_number', 1),
                'adult_number' => (int)$request->input('adult_number', 2),
                'children_number' => (int)$request->input('children_number', 0),
                'message' => $request->input('message'),
                'admin_note' => $request->input('admin_note'),
                'payment_id' => (int)$request->input('payment_id', 1),
                'payment_status' => $request->input('payment_status', BookingModel::PAYMENT_UNPAID),
                'coupon_code' => $request->input('coupon_code'),
                'status' => $request->input('status', BookingModel::STATUS_CONFIRMED),
                'check_in_date' => $request->input('check_in_date'),
                'check_out_date' => $request->input('check_out_date'),
            ], 'admin', $adminId);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            $firstErr = collect($ve->errors())->flatten()->first() ?: 'Không thể tạo đơn đặt phòng do trùng lịch hoặc dữ liệu không hợp lệ.';
            return redirect()->back()->withInput()->with('error', $firstErr)->withErrors($ve->errors());
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.booking.show', $booking->id)
            ->with('success', 'Đã tạo đơn đặt phòng #' . $booking->booking_code . ' thành công!');
    }

    /**
     * Xem thông tin chi tiết đơn đặt phòng & lịch sử xử lý (kèm danh sách phòng cùng đoàn nếu có).
     */
    public function show($id)
    {
        $booking = BookingModel::with([
            'hotel',
            'room.roomType',
            'guest',
            'payment',
            'statusHistories',
            'starRating',
        ])->findOrFail($id);

        $siblingBookings = collect();
        if (!empty($booking->transaction_ref) && strpos((string)$booking->transaction_ref, 'GRP-') === 0) {
            $siblingBookings = BookingModel::with(['hotel', 'room.roomType'])
                ->where('transaction_ref', $booking->transaction_ref)
                ->orderBy('id')
                ->get();
        }

        $otherRooms = RoomModel::with(['hotel', 'roomType'])
            ->where('id', '!=', $booking->room_id)
            ->where('status', '!=', RoomModel::STATUS_INACTIVE)
            ->orderByRaw('CASE WHEN hotel_id = ? THEN 0 ELSE 1 END', [(int)$booking->hotel_id])
            ->get();

        return view('admin.contents.booking.show', compact('booking', 'siblingBookings', 'otherRooms'));
    }

    /**
     * Form chỉnh sửa thông tin đơn đặt phòng.
     */
    public function edit($id)
    {
        $booking = BookingModel::with(['hotel', 'room.roomType', 'guest', 'payment'])->findOrFail($id);
        $hotels = HotelModel::orderBy('name')->get();
        $rooms = RoomModel::with(['hotel', 'roomType'])->orderBy('hotel_id')->get();
        $guests = GuestModel::orderBy('user_name')->get();
        $payments = PaymentModel::orderBy('id')->get();

        return view('admin.contents.booking.edit', compact('booking', 'hotels', 'rooms', 'guests', 'payments'));
    }

    /**
     * Cập nhật thông tin đơn đặt phòng & chuyển trạng thái nếu có thay đổi.
     * Bọc trong DB::transaction + lockForUpdate() và bảo toàn chiết khấu đoàn GRP-...
     */
    public function update(Request $request, $id)
    {
        $booking = BookingModel::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'room_id' => 'required|integer|exists:room,id',
            'room_number' => 'required|integer|min:1',
            'adult_number' => 'required|integer|min:1',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
        ], [
            'check_out_date.after' => 'Ngày trả phòng phải sau ngày nhận phòng ít nhất 1 đêm.',
        ]);

        $targetStatus = $request->input('status', $booking->status);
        $qtyVal = (int)$request->input('room_number', 1);
        $adultVal = (int)$request->input('adult_number', 1);
        $childVal = (int)$request->input('children_number', 0);
        $payStatus = $request->input('payment_status', $booking->payment_status);

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($request, $booking, $targetStatus, $qtyVal, $adultVal, $childVal, $payStatus) {
                $room = RoomModel::where('id', (int)$request->input('room_id'))->lockForUpdate()->firstOrFail();

                // Kiểm tra sức chứa tối đa của phòng
                $maxAllowedAdults = max(1, (int)$room->max_capacity) * $qtyVal;
                if ($adultVal > $maxAllowedAdults) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'adult_number' => ["Số lượng người lớn ({$adultVal} người) vượt quá sức chứa tối đa của {$qtyVal} phòng ({$maxAllowedAdults} người)."],
                    ]);
                }
                $maxAllowedGuests = max(1, (int)$room->max_guests) * $qtyVal;
                if ($adultVal + $childVal > $maxAllowedGuests) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'children_number' => ["Tổng số khách vượt quá giới hạn của {$qtyVal} phòng ({$maxAllowedGuests} người gồm cả trẻ em)."],
                    ]);
                }

                // Kiểm tra phòng trống & trạng thái bảo trì nếu đơn đang ở trạng thái hoạt động
                if (in_array($targetStatus, BookingModel::ACTIVE_STATUSES, true)) {
                    $availability = $this->bookingService->checkRoomAvailability(
                        (int)$room->id,
                        $request->input('check_in_date'),
                        $request->input('check_out_date'),
                        $qtyVal,
                        (int)$booking->id
                    );

                    if (!$availability['available']) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'check_in_date' => [$availability['message']],
                        ]);
                    }
                }

                // Bảo toàn tổng giá trị đơn gộp GRP-... khi tính lại mã giảm giá
                $orderSubtotalForCoupon = null;
                if (!empty($booking->transaction_ref) && strpos((string)$booking->transaction_ref, 'GRP-') === 0) {
                    $otherSiblingsSubtotal = (float)BookingModel::where('transaction_ref', $booking->transaction_ref)
                        ->where('id', '!=', $booking->id)
                        ->whereIn('status', BookingModel::ACTIVE_STATUSES)
                        ->get()
                        ->sum(function ($sib) {
                            return (float)($sib->subtotal_price ?: ($sib->total_price + $sib->discount_amount));
                        });
                    $nightsTmp = max(1, \Carbon\Carbon::parse($request->input('check_in_date'))->startOfDay()->diffInDays(\Carbon\Carbon::parse($request->input('check_out_date'))->startOfDay()));
                    $thisRoomSubtotal = (float)$room->final_price * $nightsTmp * $qtyVal;
                    $orderSubtotalForCoupon = $otherSiblingsSubtotal + $thisRoomSubtotal;
                }

                $pricing = $this->bookingService->calculatePricing(
                    $room,
                    $request->input('check_in_date'),
                    $request->input('check_out_date'),
                    $qtyVal,
                    $booking->coupon_code,
                    $booking->guest_id ? (int)$booking->guest_id : null,
                    $request->input('email', $booking->email),
                    $orderSubtotalForCoupon
                );

                $rawPhone = trim((string)$request->input('phone', ''));
                $normalizedPhone = preg_replace('/[\s\.\-]+/', '', $rawPhone);
                if (strpos($normalizedPhone, '+84') === 0) {
                    $normalizedPhone = '0' . substr($normalizedPhone, 3);
                }

                $booking->update([
                    'guest_id' => $request->input('guest_id') ?: $booking->guest_id,
                    'hotel_id' => $room->hotel_id,
                    'room_id' => $room->id,
                    'name' => $request->input('name'),
                    'email' => $request->input('email'),
                    'phone' => $normalizedPhone,
                    'phone_number' => $normalizedPhone,
                    'address' => $request->input('address'),
                    'quantity' => $qtyVal,
                    'room_number' => $qtyVal,
                    'number_room' => $qtyVal,
                    'adults' => $adultVal,
                    'adult_number' => $adultVal,
                    'children' => $childVal,
                    'children_number' => $childVal,
                    'guests_count' => $adultVal + $childVal,
                    'check_in_date' => \Carbon\Carbon::parse($request->input('check_in_date'))->format('Y-m-d 14:00:00'),
                    'check_out_date' => \Carbon\Carbon::parse($request->input('check_out_date'))->format('Y-m-d 12:00:00'),
                    'nights' => $pricing['nights'],
                    'nights_count' => $pricing['nights'],
                    'total_nights' => $pricing['nights'],
                    'subtotal_price' => $pricing['subtotal'],
                    'discount_amount' => $pricing['discount_amount'],
                    'total_price' => $request->filled('total_price') ? (float)$request->input('total_price') : $pricing['total_price'],
                    'payment_id' => (int)$request->input('payment_id', $booking->payment_id ?: 1),
                    'is_payment' => $payStatus === BookingModel::PAYMENT_PAID ? 1 : 0,
                    'payment_status' => $payStatus,
                    'paid_at' => $payStatus === BookingModel::PAYMENT_PAID ? ($booking->paid_at ?: now()) : $booking->paid_at,
                    'message' => $request->input('message'),
                    'note' => $request->input('message'),
                    'booking_note' => $request->input('message'),
                    'admin_note' => $request->input('admin_note'),
                ]);
            });
        } catch (\Illuminate\Validation\ValidationException $ve) {
            $firstErr = collect($ve->errors())->flatten()->first() ?: 'Không thể cập nhật đơn đặt phòng do dữ liệu không hợp lệ.';
            return redirect()->back()->withInput()->with('error', $firstErr)->withErrors($ve->errors());
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        if ($targetStatus !== $booking->status) {
            try {
                $this->bookingService->transitionStatus(
                    $booking,
                    $targetStatus,
                    $request->input('admin_note'),
                    'admin',
                    Auth::guard('admin')->id()
                );
            } catch (\Illuminate\Validation\ValidationException $ve) {
                $firstErr = collect($ve->errors())->flatten()->first() ?: 'Không thể chuyển trạng thái đơn.';
                return redirect()->back()->withInput()->with('error', $firstErr);
            }
        }

        return redirect()->route('admin.booking.show', $booking->id)
            ->with('success', 'Cập nhật đơn đặt phòng #' . $booking->booking_code . ' thành công!');
    }

    /**
     * Xử lý chuyển trạng thái nhanh: Xác nhận, Check-in, Check-out, Hủy đơn.
     * Hỗ trợ nghiệp vụ Quản trị: Gán số phòng vật lý & Ghi nhận phụ thu Minibar / Dịch vụ phát sinh.
     */
    public function updateStatus(Request $request, $id)
    {
        $booking = BookingModel::findOrFail($id);
        $newStatus = $request->input('status');
        $originalStatus = $booking->status;
        $note = $request->input('admin_note', '');

        // Trích xuất và cấu trúc hóa thông tin gán số phòng & phụ thu Minibar (không thêm table)
        $extraMeta = [];
        if ($request->filled('allocated_rooms')) {
            $extraMeta[] = '[Phòng gán: ' . trim($request->input('allocated_rooms')) . ']';
        }
        if ($request->filled('extra_charges') && (int)$request->input('extra_charges') > 0) {
            $chargeVal = (int)$request->input('extra_charges');
            $chargeDetail = trim((string)$request->input('extra_charges_detail', 'Phụ thu Minibar / Dịch vụ'));
            $extraMeta[] = '[Phụ thu: +' . number_format($chargeVal, 0, ',', '.') . ' VNĐ]';
            if ($chargeDetail !== '') {
                $extraMeta[] = '[Chi tiết phụ thu: ' . $chargeDetail . ']';
            }
        }
        if (!empty($extraMeta)) {
            $appendStr = implode(' ', $extraMeta);
            $note = trim(($note ? $note . "\n" : '') . $appendStr);
        }

        // Form luôn gửi kèm trạng thái thanh toán (chọn sẵn giá trị hiện tại). Chỉ coi là lựa chọn của quản trị viên
        // khi giá trị thực sự thay đổi; nếu không, để BookingService tự xử lý (hoàn tiền khi hủy, tất toán khi trả phòng...).
        $explicitPaymentStatus = ($request->filled('payment_status') && $request->input('payment_status') !== $booking->payment_status)
            ? $request->input('payment_status')
            : null;

        try {
            $this->bookingService->transitionStatus(
                $booking,
                $newStatus,
                $note,
                'admin',
                Auth::guard('admin')->id(),
                $explicitPaymentStatus
            );
        } catch (\Illuminate\Validation\ValidationException $ve) {
            $firstErr = collect($ve->errors())->flatten()->first() ?: 'Không thể chuyển trạng thái đơn.';
            return redirect()->back()->with('error', $firstErr);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        $statusUnchanged = $newStatus === $originalStatus;

        if ($explicitPaymentStatus !== null) {
            $booking = $booking->fresh();
            $oldPaymentLabel = $booking->payment_status_label;
            $booking->payment_status = $explicitPaymentStatus;
            if ($booking->payment_status === BookingModel::PAYMENT_PAID && !$booking->paid_at) {
                $booking->paid_at = now();
            }
            $booking->save();

            \App\Models\Frontend\BookingStatusHistoryModel::create([
                'booking_id' => $booking->id,
                'from_status' => $booking->status,
                'to_status' => $booking->status,
                'changed_by_type' => 'admin',
                'changed_by_id' => Auth::guard('admin')->id(),
                'note' => 'Cập nhật trạng thái thanh toán: "' . $oldPaymentLabel . '" → "' . $booking->payment_status_label . '"',
            ]);
        }

        if ($statusUnchanged) {
            return redirect()->back()
                ->with('success', 'Đã cập nhật đơn #' . $booking->booking_code . ($explicitPaymentStatus !== null ? ' (trạng thái thanh toán: "' . $booking->payment_status_label . '").' : '.'));
        }

        return redirect()->back()
            ->with('success', 'Đã chuyển trạng thái đơn #' . $booking->booking_code . ' sang "' . $booking->fresh()->status_label . '".');
    }

    /**
     * Xóa đơn đặt phòng (chỉ cho phép xóa đơn đã hủy hoặc đã trả phòng để bảo toàn lịch đặt đang hiệu lực).
     */
    public function destroy($id)
    {
        $booking = BookingModel::findOrFail($id);

        if (in_array($booking->status, [BookingModel::STATUS_CONFIRMED, BookingModel::STATUS_CHECKED_IN], true)) {
            return redirect()->back()
                ->with('error', 'Không thể xóa đơn đặt phòng đang ở trạng thái "' . $booking->status_label . '". Vui lòng hủy hoặc hoàn tất lưu trú trước.');
        }

        $code = $booking->booking_code;
        $booking->delete();

        return redirect()->route('admin.booking')
            ->with('success', 'Đã xóa đơn đặt phòng #' . $code . ' thành công!');
    }

    /**
     * Nghiệp vụ Đổi phòng tại chỗ (Room Relocation) khi phòng gặp sự cố hoặc khách đổi phòng.
     */
    public function relocate(Request $request, $id)
    {
        $booking = BookingModel::findOrFail($id);
        $request->validate([
            'new_room_id' => 'required|integer',
            'relocate_reason' => 'nullable|string|max:500',
        ], [
            'new_room_id.required' => 'Vui lòng chọn phòng mới cần đổi đến.',
        ]);

        try {
            $currentAdmin = Auth::guard('admin')->user();
            $this->bookingService->relocateRoom(
                $booking,
                (int)$request->input('new_room_id'),
                $request->input('relocate_reason', 'Quản trị viên đổi phòng tại quầy'),
                $currentAdmin ? (int)$currentAdmin->id : null,
                $currentAdmin ? ($currentAdmin->name ?: $currentAdmin->user_name) : 'Quản trị viên'
            );
        } catch (\Illuminate\Validation\ValidationException $ve) {
            $firstErr = collect($ve->errors())->flatten()->first() ?: 'Không thể đổi phòng.';
            return redirect()->back()->with('error', $firstErr);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Đã đổi sang phòng mới thành công cho đơn #' . $booking->booking_code . '!');
    }

    /**
     * Xác nhận / từ chối yêu cầu Check-in muộn (hoặc xác nhận trực tiếp khi khách báo qua điện thoại).
     */
    public function reviewLateArrival(Request $request, $id)
    {
        $booking = BookingModel::findOrFail($id);
        $request->validate([
            'decision' => 'required|in:approve,reject',
            'expected_arrival_date' => 'required_if:decision,approve|nullable|date',
            'late_arrival_admin_note' => 'nullable|string|max:500',
        ], [
            'expected_arrival_date.required_if' => 'Vui lòng chọn ngày khách dự kiến đến.',
        ]);

        $approve = $request->input('decision') === 'approve';

        try {
            $currentAdmin = Auth::guard('admin')->user();
            $this->bookingService->reviewLateArrival(
                $booking,
                $approve,
                $request->input('expected_arrival_date'),
                $request->input('late_arrival_admin_note'),
                $currentAdmin ? (int)$currentAdmin->id : null,
                $currentAdmin ? ($currentAdmin->name ?: $currentAdmin->user_name) : 'Quản trị viên'
            );
        } catch (\Illuminate\Validation\ValidationException $ve) {
            $firstErr = collect($ve->errors())->flatten()->first() ?: 'Không thể xử lý yêu cầu check-in muộn.';
            return redirect()->back()->with('error', $firstErr);
        }

        return redirect()->back()->with('success', $approve
            ? 'Đã xác nhận check-in muộn cho đơn #' . $booking->booking_code . '.'
            : 'Đã từ chối yêu cầu check-in muộn của đơn #' . $booking->booking_code . '.');
    }
}
