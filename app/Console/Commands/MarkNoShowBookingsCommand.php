<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use Illuminate\Console\Command;

class MarkNoShowBookingsCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'bookings:mark-no-show';

    /**
     * @var string
     */
    protected $description = 'Kiểm toán đêm: tự động ghi nhận vắng mặt cho các đơn đã xác nhận mà khách không đến nhận phòng (tôn trọng check-in muộn đã xác nhận)';

    /**
     * @param  BookingService  $bookingService
     * @return int
     */
    public function handle(BookingService $bookingService)
    {
        $result = $bookingService->markNoShowBookings();

        $this->info("Đã ghi nhận vắng mặt cho {$result['marked']} đơn.");
        if ($result['skipped_pending_review'] > 0) {
            $this->warn("Bỏ qua {$result['skipped_pending_review']} đơn có yêu cầu check-in muộn đang chờ duyệt, cần lễ tân xử lý thủ công.");
        }

        return 0;
    }
}
