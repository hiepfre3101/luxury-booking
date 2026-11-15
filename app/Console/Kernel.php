<?php

namespace App\Console;

use App\Console\Commands\CleanupExpiredBookingsCommand;
use App\Console\Commands\MarkNoShowBookingsCommand;
use App\Services\BookingService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        CleanupExpiredBookingsCommand::class,
        MarkNoShowBookingsCommand::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('bookings:cleanup-expired --timeout=30')->everyFiveMinutes();

        // Kiểm toán đêm: ghi nhận No-Show sau giờ chốt (qua nửa đêm ngày khách phải có mặt)
        $schedule->command('bookings:mark-no-show')->dailyAt('00:30');

        $schedule->call(function () {
            app(BookingService::class)->syncAllRoomsOccupancyStatus();
        })->hourly();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
