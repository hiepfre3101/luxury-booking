<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\StarRatingModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StarRatingController extends Controller
{
    public function index()
    {
        $guestId = Auth::id() ?: Auth::guard('guest')->id();
        return redirect()->route('user.booking', $guestId);
    }

    /**
     * Khách hàng đánh giá phòng từ 1 đến 5 sao sau khi hoàn tất lưu trú (checked_out).
     */
    public function comment(Request $request)
    {
        $guestId = Auth::id() ?: Auth::guard('guest')->id();

        $rawRating = $request->input('rating', $request->input('level'));
        if (is_array($rawRating)) {
            $rawRating = $rawRating[0] ?? 5;
        }
        $rating = max(1, min(5, (int)$rawRating));
        $commentText = trim((string)$request->input('comment', $request->input('description', '')));
        $bookingId = (int)$request->input('booking_id');

        if ($commentText === '') {
            return redirect()->back()->with('error', 'Vui lòng nhập nội dung nhận xét đánh giá.');
        }

        $booking = null;
        if ($guestId) {
            $booking = BookingModel::where('id', $bookingId)
                ->where('guest_id', $guestId)
                ->first();
        }

        // Hỗ trợ khách vãng lai (không đăng nhập) đánh giá phòng qua mã đơn + email xác thực
        if (!$booking) {
            $bookingCode = trim((string)$request->input('booking_code', session('last_booking_code')));
            $email = strtolower(trim((string)$request->input('email', session('last_booking_email'))));
            if ($bookingCode || $email) {
                $booking = BookingModel::where('id', $bookingId)
                    ->when($bookingCode, function ($q) use ($bookingCode) {
                        $q->where('booking_code', $bookingCode);
                    })
                    ->when($email, function ($q) use ($email) {
                        $q->where('email', $email);
                    })
                    ->first();
            }
        }

        if (!$booking) {
            return redirect()->back()->with('error', 'Không tìm thấy đơn đặt phòng hợp lệ để đánh giá.');
        }

        if ($booking->status !== BookingModel::STATUS_CHECKED_OUT) {
            return redirect()->back()->with('error', 'Quý khách chỉ có thể đánh giá phòng sau khi đã hoàn tất lưu trú (Đã trả phòng).');
        }

        $existingReview = StarRatingModel::where('booking_id', $booking->id)->first();

        if ($existingReview) {
            $existingReview->update([
                'rating' => $rating,
                'level' => $rating,
                'comment' => $commentText,
                'description' => $commentText,
            ]);
            return redirect()->back()->with('success', 'Đã cập nhật đánh giá của Quý khách!');
        }

        StarRatingModel::create([
            'guest_id' => $guestId ?: ($booking->guest_id ?: null),
            'booking_id' => $booking->id,
            'hotel_id' => $booking->hotel_id,
            'room_id' => $booking->room_id,
            'rating' => $rating,
            'level' => $rating,
            'comment' => $commentText,
            'description' => $commentText,
            'status' => 'approved',
            'is_approved' => 1,
        ]);

        return redirect()->back()->with('success', 'Cảm ơn Quý khách đã gửi đánh giá lưu trú!');
    }
}
