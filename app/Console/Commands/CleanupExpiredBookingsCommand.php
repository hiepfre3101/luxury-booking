<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use Illuminate\Console\Command;

class CleanupExpiredBookingsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:cleanup-expired {--timeout=30 : Số phút tối đa giữ chỗ cho đơn thanh toán trực tuyến chưa thanh toán}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tự động hủy các đơn đặt phòng trực tuyến quá hạn thanh toán và đồng bộ trạng thái phòng vật lý';

    /**
     * Execute the console command.
     *
     * @param  BookingService  $bookingService
     * @return int
     */
    public function handle(BookingService $bookingService)
    {
        $timeout = max(5, (int) $this->option('timeout'));
        $cancelledCount = $bookingService->cleanupExpiredPendingBookings($timeout);
        $syncedRooms = $bookingService->syncAllRoomsOccupancyStatus();

        $this->info("Đã tự động hủy {$cancelledCount} đơn quá hạn thanh toán và đồng bộ {$syncedRooms} phòng.");

        return 0;
    }
}
