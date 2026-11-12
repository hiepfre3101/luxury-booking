<?php

namespace App\Http\Controllers;

use App\Models\Frontend\BookingModel;
use App\Models\Frontend\UserNotificationModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Tạo chữ ký bảo mật HMAC-SHA256 cho phiên giao dịch mô phỏng Sandbox chống giả mạo tham số.
     */
    public static function generateSandboxSignature(int $bookingId, string $bookingIds, float $totalPrice): string
    {
        $payload = $bookingId . '|' . $bookingIds . '|' . (int)round($totalPrice);
        return hash_hmac('sha256', $payload, (string)config('app.key', 'hotelier-sandbox-secret'));
    }

    /**
     * Xác minh chữ ký phản hồi (vnp_SecureHash) từ cổng thanh toán VNPay Sandbox.
     */
    public static function verifyVnpayReturnSignature(array $queryParams): bool
    {
        $providedHash = (string)($queryParams['vnp_SecureHash'] ?? '');
        if ($providedHash === '') {
            return false;
        }

        $inputData = [];
        foreach ($queryParams as $key => $value) {
            if (strpos((string)$key, 'vnp_') === 0 && $key !== 'vnp_SecureHash' && $key !== 'vnp_SecureHashType') {
                $inputData[$key] = $value;
            }
        }
        if (empty($inputData)) {
            return false;
        }

        ksort($inputData);
        $parts = [];
        foreach ($inputData as $key => $value) {
            $parts[] = urlencode((string)$key) . '=' . urlencode((string)$value);
        }
        $hashData = implode('&', $parts);
        $secret = (string)config('services.vnpay.hash_secret', config('app.key', 'hotelier-sandbox-secret'));

        $expectedSha512 = hash_hmac('sha512', $hashData, $secret);
        $expectedSha256 = hash_hmac('sha256', $hashData, $secret);

        return hash_equals($expectedSha512, $providedHash) || hash_equals($expectedSha256, $providedHash);
    }

    /**
     * Kiểm tra quyền truy cập/thanh toán đơn đặt phòng cho cả khách thành viên đã đăng nhập và khách vãng lai.
     */
    protected function authorizeBookingPaymentAccess(Request $request, BookingModel $booking): void
    {
        if (Auth::guard('admin')->check()) {
            return;
        }

        $currentGuestId = Auth::id() ?: Auth::guard('guest')->id();
        if ($currentGuestId) {
            if (!empty($booking->guest_id) && (int)$booking->guest_id !== (int)$currentGuestId) {
                abort(403, 'Bạn không có quyền truy cập hoặc thanh toán đơn đặt phòng của tài khoản khác.');
            }
            return;
        }

        // Đối với khách vãng lai chưa đăng nhập: bắt buộc xác minh qua phiên đặt phòng vừa tạo, chữ ký Sandbox hoặc mã đơn + thông tin liên hệ
        $sessionBookingId = (int)session('last_booking_id', 0);
        $sessionBookingIds = array_filter(array_map('intval', explode(',', (string)session('last_booking_ids', ''))));
        if ($sessionBookingId === (int)$booking->id || in_array((int)$booking->id, $sessionBookingIds, true)) {
            return;
        }

        $reqCode = trim((string)$request->input('booking_code', session('last_booking_code', '')));
        $reqEmail = strtolower(trim((string)$request->input('email', session('last_booking_email', ''))));
        $reqPhone = preg_replace('/[\s\.\-]+/', '', trim((string)$request->input('phone', session('last_booking_phone', ''))));
        $bookingPhone = preg_replace('/[\s\.\-]+/', '', (string)$booking->phone);

        if ($reqCode !== '' && strcasecmp($reqCode, (string)$booking->booking_code) === 0) {
            if (
                ($reqEmail !== '' && strtolower((string)$booking->email) === $reqEmail)
                || ($reqPhone !== '' && $bookingPhone !== '' && $reqPhone === $bookingPhone)
            ) {
                return;
            }
        }

        abort(403, 'Vui lòng đăng nhập hoặc xác minh thông tin đặt phòng hợp lệ trước khi thực hiện thanh toán.');
    }

    /**
     * Màn hình cổng thanh toán mô phỏng (Sandbox VNPay / Thẻ nội địa).
     */
    public function sandbox(Request $request, $id = null)
    {
        $bookingId = $id ?: ($request->input('booking_id') ?: session('last_booking_id'));
        $bookingCode = $request->input('booking_code') ?: session('last_booking_code');
        $bookingIdsRaw = $request->input('booking_ids') ?: session('last_booking_ids');
        $booking = null;

        if ($bookingId) {
            $booking = BookingModel::with(['hotel', 'room.roomType', 'payment'])->find($bookingId);
        } elseif ($bookingCode) {
            $booking = BookingModel::with(['hotel', 'room.roomType', 'payment'])->where('booking_code', $bookingCode)->first();
        }

        if (!$booking) {
            return redirect()->route('homepage.index')->with('error', 'Không tìm thấy đơn đặt phòng cần thanh toán.');
        }

        $this->authorizeBookingPaymentAccess($request, $booking);

        $batchIds = array_filter(array_map('intval', explode(',', (string)($bookingIdsRaw ?: ''))));
        if (empty($batchIds)) {
            if (!empty($booking->transaction_ref) && strpos((string)$booking->transaction_ref, 'GRP-') === 0) {
                $batchIds = BookingModel::where('transaction_ref', $booking->transaction_ref)
                    ->where('status', '!=', BookingModel::STATUS_CANCELLED)
                    ->where('payment_status', '!=', BookingModel::PAYMENT_PAID)
                    ->pluck('id')
                    ->map(function ($val) {
                        return (int)$val;
                    })
                    ->all();
            }
            if (empty($batchIds)) {
                $batchIds = [(int)$booking->id];
            }
        }
        $batchBookings = BookingModel::with(['hotel', 'room.roomType', 'payment'])
            ->whereIn('id', $batchIds)
            ->get()
            ->filter(function (BookingModel $item) use ($booking) {
                if ((int)$item->id === (int)$booking->id) {
                    return true;
                }
                if (!empty($booking->transaction_ref) && $item->transaction_ref === $booking->transaction_ref) {
                    return true;
                }
                if (!empty($booking->guest_id) && (int)$item->guest_id === (int)$booking->guest_id) {
                    return true;
                }
                return false;
            })
            ->values();

        if ($batchBookings->isEmpty()) {
            $batchBookings = collect([$booking]);
        }

        $totalPrice = $batchBookings->isNotEmpty()
            ? (float)$batchBookings->sum('total_price')
            : (float)$booking->total_price;
        $bookingIds = implode(',', $batchBookings->pluck('id')->all() ?: [$booking->id]);
        $sandboxSignature = self::generateSandboxSignature((int)$booking->id, $bookingIds, $totalPrice);

        // Lưu chữ ký phiên Sandbox vào session để đối chiếu bắt buộc khi xử lý kết quả
        session([
            'sandbox_sig_' . $booking->id => $sandboxSignature,
            'last_booking_id' => $booking->id,
            'last_booking_ids' => $bookingIds,
            'last_booking_code' => $booking->booking_code,
        ]);

        return view('frontend.contents.booking.sandbox_payment', compact('booking', 'batchBookings', 'totalPrice', 'bookingIds', 'sandboxSignature'));
    }

    /**
     * Xử lý kết quả thanh toán mô phỏng (Sandbox).
     * Bắt buộc kiểm tra chữ ký HMAC-SHA256, xác thực quyền sở hữu và dùng DB Transaction + lockForUpdate() chống cập nhật đồng thời.
     */
    public function processSandbox(Request $request, $id = null)
    {
        $bookingId = $id ?: ($request->input('booking_id') ?: session('last_booking_id'));
        $bookingIdsRaw = $request->input('booking_ids') ?: session('last_booking_ids');
        $action = $request->input('action', $request->input('result', 'success')); // success | cancel

        $booking = BookingModel::findOrFail($bookingId);
        $this->authorizeBookingPaymentAccess($request, $booking);

        $currentGuestId = Auth::id() ?: Auth::guard('guest')->id();

        $batchIds = array_filter(array_map('intval', explode(',', (string)($bookingIdsRaw ?: ''))));
        if (empty($batchIds)) {
            if (!empty($booking->transaction_ref) && strpos((string)$booking->transaction_ref, 'GRP-') === 0) {
                $batchIds = BookingModel::where('transaction_ref', $booking->transaction_ref)
                    ->where('status', '!=', BookingModel::STATUS_CANCELLED)
                    ->where('payment_status', '!=', BookingModel::PAYMENT_PAID)
                    ->pluck('id')
                    ->map(function ($val) {
                        return (int)$val;
                    })
                    ->all();
            }
            if (empty($batchIds)) {
                $batchIds = [(int)$booking->id];
            }
        }
        $batchBookings = BookingModel::with(['hotel', 'room.roomType', 'payment'])
            ->whereIn('id', $batchIds)
            ->get()
            ->filter(function (BookingModel $item) use ($booking) {
                if ((int)$item->id === (int)$booking->id) {
                    return true;
                }
                if (!empty($booking->transaction_ref) && $item->transaction_ref === $booking->transaction_ref) {
                    return true;
                }
                if (!empty($booking->guest_id) && (int)$item->guest_id === (int)$booking->guest_id) {
                    return true;
                }
                return false;
            })
            ->values();

        if ($batchBookings->isEmpty()) {
            $batchBookings = collect([$booking]);
        }

        $totalPrice = (float)$batchBookings->sum('total_price');
        $resolvedBookingIds = implode(',', $batchBookings->pluck('id')->all());

        // Bắt buộc kiểm tra chữ ký HMAC-SHA256 (từ form gửi lên hoặc từ phiên Sandbox đã khởi tạo hợp lệ)
        $expectedSig = self::generateSandboxSignature((int)$booking->id, $resolvedBookingIds, $totalPrice);
        $providedSig = (string)$request->input('sandbox_signature', session('sandbox_sig_' . $booking->id, ''));
        if ($providedSig === '' || !hash_equals($expectedSig, $providedSig)) {
            abort(403, 'Chữ ký xác thực giao dịch Sandbox bắt buộc và không hợp lệ.');
        }

        $targetIds = $batchBookings->pluck('id')->map(function ($val) {
            return (int)$val;
        })->all();

        $alreadyPaid = false;
        $txnRef = 'VNP-SANDBOX-' . date('YmdHis') . '-' . $booking->id;

        DB::transaction(function () use ($targetIds, $booking, $action, $txnRef, &$alreadyPaid) {
            $lockedBookings = BookingModel::whereIn('id', $targetIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $lockedPrimary = $lockedBookings->firstWhere('id', $booking->id) ?: $lockedBookings->first();
            if (!$lockedPrimary || $lockedPrimary->payment_status === BookingModel::PAYMENT_PAID) {
                $alreadyPaid = true;
                return;
            }

            if ($action === 'success') {
                foreach ($lockedBookings as $bk) {
                    if ($bk->payment_status === BookingModel::PAYMENT_PAID) {
                        continue;
                    }
                    $bk->update([
                        'is_payment' => 1,
                        'payment_status' => BookingModel::PAYMENT_PAID,
                        'payment_reference' => $txnRef,
                        'transaction_ref' => (!empty($bk->transaction_ref) && strpos((string)$bk->transaction_ref, 'GRP-') === 0) ? $bk->transaction_ref : $txnRef,
                        'paid_at' => now(),
                    ]);

                    if ($bk->guest_id) {
                        UserNotificationModel::create([
                            'guest_id' => $bk->guest_id,
                            'booking_id' => $bk->id,
                            'title' => 'Thanh toán thành công đơn #' . $bk->booking_code,
                            'message' => 'Giao dịch thanh toán mô phỏng Sandbox ' . $txnRef . ' với số tiền ' . number_format($bk->total_price) . ' VNĐ đã được ghi nhận.',
                            'type' => 'payment_success',
                            'is_read' => false,
                        ]);
                    }
                }
            } else {
                foreach ($lockedBookings as $bk) {
                    if ($bk->payment_status !== BookingModel::PAYMENT_PAID) {
                        $bk->update([
                            'payment_status' => BookingModel::PAYMENT_FAILED,
                        ]);
                    }
                }
            }
        });

        if ($alreadyPaid) {
            return redirect()->route('payment', ['booking_code' => $booking->booking_code])
                ->with('message', 'Đơn đặt phòng #' . $booking->booking_code . ' đã được thanh toán trước đó (Không ghi nhận trùng).');
        }

        if ($action === 'success') {
            if ($currentGuestId) {
                return redirect()->route('booking.detail.show', $booking->id)
                    ->with('success', 'Thanh toán Sandbox thành công! Mã giao dịch: ' . $txnRef);
            }

            return redirect()->route('payment', ['booking_code' => $booking->booking_code])
                ->with('success', 'Thanh toán Sandbox thành công! Mã giao dịch: ' . $txnRef);
        }

        if ($currentGuestId) {
            return redirect()->route('booking.detail.show', $booking->id)
                ->with('error', 'Giao dịch thanh toán thử nghiệm đã bị hủy. Bạn có thể thanh toán lại hoặc thanh toán tại quầy.');
        }

        return redirect()->route('payment', ['booking_code' => $booking->booking_code])
            ->with('error', 'Giao dịch thanh toán thử nghiệm đã bị hủy.');
    }

    /**
     * Giữ tương thích với route payment-vnpay cũ.
     */
    public function create(Request $request)
    {
        return $this->sandbox($request);
    }

    /**
     * Xử lý URL phản hồi từ cổng VNPay Sandbox (bắt buộc kiểm tra cả vnp_SecureHash và vnp_ResponseCode).
     */
    public function returnUrl(Request $request)
    {
        if (!self::verifyVnpayReturnSignature($request->query())) {
            return redirect()->route('payment')->with('error', 'Chữ ký phản hồi thanh toán không hợp lệ hoặc bị giả mạo.');
        }

        if ($request->input('vnp_ResponseCode') === '00') {
            return redirect()->route('payment')->with('success', 'Thanh toán VNPay Sandbox thành công!');
        }
        return redirect()->route('payment')->with('error', 'Giao dịch thanh toán chưa hoàn tất.');
    }

    public function payment(Request $request)
    {
        $bookingCode = $request->input('booking_code') ?: session('last_booking_code');
        $booking = $bookingCode
            ? BookingModel::with(['hotel', 'room.roomType', 'payment'])->where('booking_code', $bookingCode)->first()
            : session('booking');

        if ($booking instanceof BookingModel) {
            $this->authorizeBookingPaymentAccess($request, $booking);
        }

        return view('frontend.contents.booking.payment', compact('booking'));
    }

    /**
     * Endpoint IPN (Instant Payment Notification / Server-to-Server Webhook)
     * Nhận phản hồi thanh toán bất đồng bộ trực tiếp từ cổng VNPay để chống mất đơn khi khách tắt trình duyệt.
     */
    public function vnpayIpn(Request $request)
    {
        $inputData = $request->all();
        if (!self::verifyVnpayReturnSignature($inputData)) {
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid Checksum'], 200);
        }

        $orderCode = $request->input('vnp_TxnRef');
        $vnpAmount = ((float)$request->input('vnp_Amount', 0)) / 100;
        $responseCode = $request->input('vnp_ResponseCode');
        $transactionNo = $request->input('vnp_TransactionNo');

        $booking = BookingModel::where('booking_code', $orderCode)
            ->orWhere('id', (int)preg_replace('/[^0-9]/', '', (string)$orderCode))
            ->first();

        if (!$booking) {
            return response()->json(['RspCode' => '01', 'Message' => 'Order Not Found'], 200);
        }

        if ($booking->payment_status === BookingModel::PAYMENT_PAID) {
            return response()->json(['RspCode' => '02', 'Message' => 'Order already confirmed'], 200);
        }

        if ($responseCode === '00') {
            DB::transaction(function () use ($booking, $transactionNo, $vnpAmount) {
                $booking->update([
                    'is_payment' => 1,
                    'payment_status' => BookingModel::PAYMENT_PAID,
                    'payment_reference' => 'VNPAY-IPN-' . ($transactionNo ?: date('YmdHis')),
                    'paid_at' => now(),
                ]);

                if ($booking->status === BookingModel::STATUS_PENDING) {
                    $booking->update([
                        'status' => BookingModel::STATUS_CONFIRMED,
                        'booking_status' => BookingModel::STATUS_CONFIRMED,
                        'confirmed_at' => now(),
                    ]);
                }

                if ($booking->guest_id) {
                    UserNotificationModel::create([
                        'guest_id' => $booking->guest_id,
                        'booking_id' => $booking->id,
                        'title' => 'Thanh toán thành công đơn #' . $booking->booking_code,
                        'message' => 'Giao dịch thanh toán trực tuyến (' . number_format($vnpAmount) . ' VNĐ) đã được hệ thống ghi nhận thành công.',
                        'type' => 'payment_success',
                        'is_read' => false,
                    ]);
                }
            });

            return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success'], 200);
        }

        return response()->json(['RspCode' => '00', 'Message' => 'Payment Failed Acknowledged'], 200);
    }
}
