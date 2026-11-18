<?php

namespace App\Mail;

use App\Models\Frontend\BookingModel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Email thông báo trạng thái đơn đặt phòng.
 *
 * ShouldQueue: Mail::send() chỉ đẩy job vào hàng đợi rồi trả response ngay; tiến trình
 * `php artisan queue:work` gửi email ở nền. Nhờ vậy khách / lễ tân không phải chờ SMTP
 * (vài giây mỗi email, tới 30 giây nếu máy chủ mail không phản hồi).
 */
class BookingStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** Thử gửi lại tối đa 3 lần, cách nhau 60 giây, nếu máy chủ mail tạm lỗi. */
    public $tries = 3;
    public $retryAfter = 60;

    /** Đơn đã bị xóa trước khi worker kịp gửi → bỏ qua job thay vì báo lỗi. */
    public $deleteWhenMissingModels = true;

    public $booking;
    public $eventType;
    public $note;

    public function __construct(BookingModel $booking, $eventType = 'created', $note = null)
    {
        $this->booking = $booking->loadMissing(['hotel', 'room.roomType', 'payment']);
        $this->eventType = $eventType;
        $this->note = $note;
    }

    public function build()
    {
        $subjects = [
            'created' => '[Luxury Booking] Tiếp nhận yêu cầu đặt phòng #' . $this->booking->booking_code,
            'confirmed' => '[Luxury Booking] Xác nhận đặt phòng thành công #' . $this->booking->booking_code,
            'checked_in' => '[Luxury Booking] Chào mừng Quý khách nhận phòng #' . $this->booking->booking_code,
            'checked_out' => '[Luxury Booking] Cảm ơn Quý khách đã lưu trú #' . $this->booking->booking_code,
            'cancelled' => '[Luxury Booking] Thông báo hủy đặt phòng #' . $this->booking->booking_code,
        ];

        $subject = $subjects[$this->eventType] ?? ('[Luxury Booking] Cập nhật đơn đặt phòng #' . $this->booking->booking_code);

        return $this->subject($subject)
            ->view('frontend.contents.email.booking_status', [
                'booking' => $this->booking,
                'eventType' => $this->eventType,
                'note' => $this->note,
            ]);
    }
}
