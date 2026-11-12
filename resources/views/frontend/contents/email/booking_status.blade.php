<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông báo đặt phòng #{{ $booking->booking_code }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.6; background-color: #f8fafc; padding: 24px;">
    <div style="max-width: 640px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px;">
        <h2 style="margin-top: 0; color: #1e3a8a;">Hệ Thống Đặt Phòng Khách Sạn Luxury</h2>
        <p>Xin chào <strong>{{ $booking->name }}</strong>,</p>

        @if($eventType === 'created')
            <p>Hệ thống đã tiếp nhận yêu cầu đặt phòng của Quý khách. Mã đặt phòng của Quý khách là <strong>{{ $booking->booking_code }}</strong>.</p>
        @elseif($eventType === 'confirmed')
            <p>Đơn đặt phòng <strong>#{{ $booking->booking_code }}</strong> của Quý khách đã được <strong>Xác nhận</strong>.</p>
        @elseif($eventType === 'checked_in')
            <p>Chào mừng Quý khách đã nhận phòng theo đơn <strong>#{{ $booking->booking_code }}</strong>. Chúc Quý khách có kỳ nghỉ tuyệt vời!</p>
        @elseif($eventType === 'checked_out')
            <p>Cảm ơn Quý khách đã hoàn tất lưu trú theo đơn <strong>#{{ $booking->booking_code }}</strong>. Rất mong nhận được đánh giá của Quý khách!</p>
        @elseif($eventType === 'cancelled')
            <p>Đơn đặt phòng <strong>#{{ $booking->booking_code }}</strong> đã được <strong>Hủy</strong>.</p>
        @else
            <p>Đơn đặt phòng <strong>#{{ $booking->booking_code }}</strong> vừa được cập nhật trạng thái: <strong>{{ $booking->status_label }}</strong>.</p>
        @endif

        @if(!empty($note))
            <p style="background: #f1f5f9; padding: 12px; border-left: 4px solid #3b82f6;">
                <strong>Ghi chú xử lý:</strong> {{ $note }}
            </p>
        @endif

        <table style="width: 100%; border-collapse: collapse; margin-top: 16px;">
            <tr style="background-color: #f1f8ff;">
                <td style="padding: 10px 12px;"><strong>Mã đặt phòng:</strong></td>
                <td style="padding: 10px 12px;">{{ $booking->booking_code }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 12px;"><strong>Khách sạn:</strong></td>
                <td style="padding: 10px 12px;">{{ optional($booking->hotel)->name ?? 'Luxury Hotel' }}</td>
            </tr>
            <tr style="background-color: #f1f8ff;">
                <td style="padding: 10px 12px;"><strong>Phòng:</strong></td>
                <td style="padding: 10px 12px;">{{ optional($booking->room)->display_name ?? 'Phòng tiêu chuẩn' }} (x{{ $booking->room_number }} phòng)</td>
            </tr>
            <tr>
                <td style="padding: 10px 12px;"><strong>Ngày nhận phòng:</strong></td>
                <td style="padding: 10px 12px;">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d/m/Y') }} (từ 14:00)</td>
            </tr>
            <tr style="background-color: #f1f8ff;">
                <td style="padding: 10px 12px;"><strong>Ngày trả phòng:</strong></td>
                <td style="padding: 10px 12px;">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d/m/Y') }} (trước 12:00)</td>
            </tr>
            <tr>
                <td style="padding: 10px 12px;"><strong>Số đêm lưu trú:</strong></td>
                <td style="padding: 10px 12px;">{{ $booking->nights }} đêm</td>
            </tr>
            @if($booking->discount_amount > 0)
            <tr style="background-color: #f1f8ff;">
                <td style="padding: 10px 12px;"><strong>Giảm giá ({{ $booking->coupon_code }}):</strong></td>
                <td style="padding: 10px 12px; color: #dc2626;">-{{ number_format($booking->discount_amount) }} VNĐ</td>
            </tr>
            @endif
            <tr style="background-color: #e2eef9;">
                <td style="padding: 10px 12px;"><strong>Tổng thanh toán:</strong></td>
                <td style="padding: 10px 12px; font-size: 16px; color: #16a34a;"><strong>{{ number_format($booking->total_price) }} VNĐ</strong></td>
            </tr>
            <tr>
                <td style="padding: 10px 12px;"><strong>Trạng thái đơn:</strong></td>
                <td style="padding: 10px 12px;">{{ $booking->status_label }} ({{ $booking->payment_status_label }})</td>
            </tr>
        </table>

        <p style="margin-top: 20px; font-size: 13px; color: #64748b;">
            Trân trọng,<br>
            Đội ngũ Chăm sóc Khách hàng Luxury Booking
        </p>
    </div>
</body>
</html>
