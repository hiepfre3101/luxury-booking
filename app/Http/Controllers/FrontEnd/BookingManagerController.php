<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\StarRatingModel;
use App\Models\Frontend\UserNotificationModel;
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
     * Tự động đồng bộ các đơn đặt phòng vãng lai có cùng địa chỉ Email vào tài khoản thành viên đang đăng nhập.
     */
    protected function syncOrphanBookingsForGuest(): ?int
    {
        $guest = Auth::user() ?: Auth::guard('guest')->user();
        if (!$guest) {
            return null;
        }
        if (!empty($guest->email)) {
            BookingModel::whereNull('guest_id')
                ->whereRaw('LOWER(email) = ?', [strtolower(trim((string)$guest->email))])
                ->update(['guest_id' => (int)$guest->id]);
        }
        return (int)$guest->id;
    }

    /**
     * Lịch sử đặt phòng cá nhân của khách hàng.
     */
    public function getBooking(Request $request)
    {
        $guestId = $this->syncOrphanBookingsForGuest() ?: (Auth::id() ?: Auth::guard('guest')->id());
        $statusFilter = $request->input('status', $request->input('booking_status'));
        $searchCode = trim((string)$request->input('booking_code', ''));

        $bookings = BookingModel::with(['hotel', 'room.roomType', 'payment', 'starRating'])
            ->where('guest_id', $guestId)
            ->when(!empty($statusFilter), function ($q) use ($statusFilter) {
                $q->where('status', $statusFilter);
            })
            ->when($searchCode !== '', function ($q) use ($searchCode) {
                $q->where('booking_code', 'like', "%{$searchCode}%");
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        $complete_bookings = BookingModel::with(['hotel', 'room.roomType', 'starRating'])
            ->where('guest_id', $guestId)
            ->where('status', BookingModel::STATUS_CHECKED_OUT)
            ->orderByDesc('check_out_date')
            ->paginate(10);

        $incomplete_bookings = BookingModel::with(['hotel', 'room.roomType'])
            ->where('guest_id', $guestId)
            ->whereIn('status', [
                BookingModel::STATUS_PENDING,
                BookingModel::STATUS_CONFIRMED,
                BookingModel::STATUS_CHECKED_IN,
            ])
            ->orderByDesc('check_in_date')
            ->paginate(10);

        $star_ratings = StarRatingModel::with(['booking.room.hotel'])
            ->where('guest_id', $guestId)
            ->orderByDesc('id')
            ->paginate(10);

        $notifications = UserNotificationModel::where('guest_id', $guestId)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('frontend.contents.booking.detail', compact(
            'bookings',
            'complete_bookings',
            'incomplete_bookings',
            'star_ratings',
            'notifications',
            'statusFilter',
            'searchCode'
        ));
    }

    /**
     * Xem chi tiết 1 đơn đặt phòng & lịch sử trạng thái (kèm danh sách phòng cùng đoàn nếu có).
     */
    public function show($id)
    {
        $guestId = $this->syncOrphanBookingsForGuest() ?: (Auth::id() ?: Auth::guard('guest')->id());
        $booking = BookingModel::with([
            'hotel.province',
            'room.roomType',
            'payment',
            'statusHistories',
            'starRating',
        ])
            ->where('guest_id', $guestId)
            ->findOrFail($id);

        $siblingBookings = collect();
        if (!empty($booking->transaction_ref) && strpos((string)$booking->transaction_ref, 'GRP-') === 0) {
            $siblingBookings = BookingModel::with(['hotel.province', 'room.roomType'])
                ->where('transaction_ref', $booking->transaction_ref)
                ->orderBy('id')
                ->get();
        }

        return view('frontend.contents.booking.show', compact('booking', 'siblingBookings'));
    }

    /**
     * Khách hàng hủy đặt phòng theo chính sách (Chỉ được hủy khi đơn đang ở trạng thái Chờ xác nhận hoặc Đã xác nhận trước 24h so với giờ Check-in 14:00).
     */
    public function cancel(Request $request, $id)
    {
        $guestId = $this->syncOrphanBookingsForGuest() ?: (Auth::id() ?: Auth::guard('guest')->id());
        $booking = BookingModel::where('guest_id', $guestId)->findOrFail($id);

        if (!$booking->canBeCancelledByGuest()) {
            return redirect()->back()
                ->with('error', 'Đơn đặt phòng này không thể tự hủy trực tuyến (chỉ hỗ trợ hủy miễn phí trước 24 giờ so với giờ nhận phòng 14:00). Vui lòng liên hệ Hotline khách sạn để được hỗ trợ.');
        }

        $reason = $request->input('cancel_reason', 'Khách hàng chủ động yêu cầu hủy đặt phòng.');
        $this->bookingService->transitionStatus(
            $booking,
            BookingModel::STATUS_CANCELLED,
            $reason,
            'guest',
            (int)$guestId
        );

        return redirect()->back()
            ->with('success', 'Đã hủy đơn đặt phòng #' . $booking->booking_code . ' thành công.');
    }

    /**
     * Chuẩn hóa chuỗi liên hệ (loại bỏ khoảng trắng/dấu gạch ngang/dấu chấm cho SĐT và đổi +84 -> 0).
     */
    protected function normalizeContactPhone(string $contact): string
    {
        $cleaned = preg_replace('/[\s\.\-]+/', '', trim($contact));
        if (strpos($cleaned, '+84') === 0) {
            $cleaned = '0' . substr($cleaned, 3);
        }
        return $cleaned;
    }

    /**
     * Tra cứu đơn đặt phòng cho khách vãng lai (Bắt buộc xác thực Mã đặt phòng + Email/SĐT để bảo vệ dữ liệu cá nhân PII).
     * Hỗ trợ hiển thị trọn bộ các phòng thuộc cùng nhóm đặt gộp (Multi-Room Group Booking).
     */
    public function lookup(Request $request)
    {
        $bookingCode = strtoupper(trim((string)$request->input('booking_code', '')));
        $contact = trim((string)$request->input('contact', ''));
        $normalizedPhone = $this->normalizeContactPhone($contact);
        $foundBooking = null;
        $siblingBookings = collect();
        $lookupError = null;
        $currentGuestId = $this->syncOrphanBookingsForGuest() ?: (Auth::id() ?: Auth::guard('guest')->id());

        if ($bookingCode !== '') {
            $isSessionRecent = (session('last_booking_code') === $bookingCode);

            if ($contact === '' && !$isSessionRecent && !$currentGuestId) {
                $lookupError = 'Vui lòng nhập thêm Email hoặc Số điện thoại đặt phòng để xác thực bảo mật thông tin.';
            } else {
                $query = BookingModel::with(['hotel.province', 'room.roomType', 'payment', 'statusHistories'])
                    ->where(function ($q) use ($bookingCode) {
                        $q->where('booking_code', $bookingCode)
                            ->orWhere('transaction_ref', $bookingCode);
                    });

                if ($contact !== '') {
                    $query->where(function ($q) use ($contact, $normalizedPhone) {
                        $q->whereRaw('LOWER(email) = ?', [strtolower($contact)])
                            ->orWhere('phone', $contact)
                            ->orWhere('phone_number', $contact)
                            ->orWhere('phone', $normalizedPhone)
                            ->orWhere('phone_number', $normalizedPhone)
                            ->orWhereRaw("REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '.', '') = ?", [$normalizedPhone])
                            ->orWhereRaw("REPLACE(REPLACE(REPLACE(phone_number, ' ', ''), '-', ''), '.', '') = ?", [$normalizedPhone]);
                    });
                } elseif ($currentGuestId && !$isSessionRecent) {
                    $query->where('guest_id', $currentGuestId);
                }

                $foundBooking = $query->first();
                if (!$foundBooking) {
                    $lookupError = 'Không tìm thấy đơn đặt phòng khớp với mã "' . $bookingCode . '" và thông tin liên hệ đã nhập.';
                } elseif (!empty($foundBooking->transaction_ref) && strpos((string)$foundBooking->transaction_ref, 'GRP-') === 0) {
                    $siblingBookings = BookingModel::with(['hotel.province', 'room.roomType'])
                        ->where('transaction_ref', $foundBooking->transaction_ref)
                        ->orderBy('id')
                        ->get();
                }
            }
        }

        return view('frontend.contents.booking.lookup', compact('bookingCode', 'contact', 'foundBooking', 'siblingBookings', 'lookupError'));
    }

    /**
     * Cho phép khách vãng lai hủy đơn đặt phòng hợp lệ sau khi xác thực đúng Mã đặt phòng + Email/Số điện thoại.
     */
    public function cancelByLookup(Request $request)
    {
        $bookingCode = strtoupper(trim((string)$request->input('booking_code', '')));
        $contact = trim((string)$request->input('contact', ''));
        $normalizedPhone = $this->normalizeContactPhone($contact);

        if ($bookingCode === '' || $contact === '') {
            return redirect()->back()->with('error', 'Vui lòng cung cấp đầy đủ Mã đặt phòng và Email/Số điện thoại xác thực.');
        }

        $booking = BookingModel::where('booking_code', $bookingCode)
            ->where(function ($q) use ($contact, $normalizedPhone) {
                $q->whereRaw('LOWER(email) = ?', [strtolower($contact)])
                    ->orWhere('phone', $contact)
                    ->orWhere('phone_number', $contact)
                    ->orWhere('phone', $normalizedPhone)
                    ->orWhere('phone_number', $normalizedPhone)
                    ->orWhereRaw("REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '.', '') = ?", [$normalizedPhone])
                    ->orWhereRaw("REPLACE(REPLACE(REPLACE(phone_number, ' ', ''), '-', ''), '.', '') = ?", [$normalizedPhone]);
            })
            ->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Thông tin xác thực không khớp với đơn đặt phòng.');
        }

        if (!$booking->canBeCancelledByGuest()) {
            return redirect()->back()->with('error', 'Đơn đặt phòng này không thể tự hủy trực tuyến (chỉ hỗ trợ hủy miễn phí trước 24 giờ so với giờ nhận phòng 14:00).');
        }

        $reason = $request->input('cancel_reason', 'Khách hàng vãng lai yêu cầu hủy qua cổng tra cứu đơn.');
        $this->bookingService->transitionStatus(
            $booking,
            BookingModel::STATUS_CANCELLED,
            $reason,
            'guest',
            $booking->guest_id ? (int)$booking->guest_id : null
        );

        return redirect()->route('booking.lookup', ['booking_code' => $bookingCode, 'contact' => $contact])
            ->with('success', 'Đã hủy đơn đặt phòng #' . $booking->booking_code . ' và hoàn trả tồn kho phòng thành công.');
    }
}
