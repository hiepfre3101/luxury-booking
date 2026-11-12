<?php

namespace App\Mail;

use App\Models\Frontend\BookingModel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingStatusMail extends Mailable
{
    use Queueable, SerializesModels;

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
