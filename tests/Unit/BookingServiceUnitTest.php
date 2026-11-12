<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\BookingService;
use App\Models\Admin\RoomModel;
use App\Models\Frontend\BookingModel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use RuntimeException;

class BookingServiceUnitTest extends TestCase
{
    /** @var BookingService */
    protected $bookingService;

    protected static $migrated = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (!self::$migrated) {
            Artisan::call('migrate:fresh', ['--seed' => true]);
            self::$migrated = true;
        } else {
            Artisan::call('db:seed');
        }

        $this->bookingService = app(BookingService::class);
    }

    /**
     * Kiểm tra tính số đêm hợp lệ và từ chối khi ngày nhận phòng >= ngày trả phòng.
     */
    public function test_calculate_nights_and_reject_invalid_dates()
    {
        $nights = $this->bookingService->calculateNights('2026-12-01', '2026-12-04');
        $this->assertEquals(3, $nights);

        $this->expectException(RuntimeException::class);
        $this->bookingService->calculateNights('2026-12-05', '2026-12-05');
    }

    /**
     * Kiểm tra tính tổng tiền và áp dụng mã giảm giá theo phần trăm (có trần tối đa) và số tiền cố định.
     */
    public function test_calculate_pricing_with_valid_and_invalid_coupons()
    {
        $room = RoomModel::findOrFail(1); // Giá 1.200.000đ / đêm
        $checkIn = Carbon::now()->addDays(20)->toDateString();
        $checkOut = Carbon::now()->addDays(22)->toDateString(); // 2 đêm => Subtotal = 2.400.000đ

        // Áp dụng mã LUXURY20 (20% của 2.400.000đ = 480.000đ <= trần 500.000đ)
        $pricingPercent = $this->bookingService->calculatePricing($room, $checkIn, $checkOut, 1, 'LUXURY20');
        $this->assertEquals(2, $pricingPercent['nights']);
        $this->assertEquals(2400000, $pricingPercent['subtotal']);
        $this->assertEquals(480000, $pricingPercent['discount_amount']);
        $this->assertEquals(1920000, $pricingPercent['total_price']);
        $this->assertNull($pricingPercent['coupon_error']);

        // Áp dụng mã SUMMER300K (Giảm cố định 300.000đ)
        $pricingFixed = $this->bookingService->calculatePricing($room, $checkIn, $checkOut, 1, 'SUMMER300K');
        $this->assertEquals(300000, $pricingFixed['discount_amount']);
        $this->assertEquals(2100000, $pricingFixed['total_price']);

        // Mã không tồn tại
        $pricingInvalid = $this->bookingService->calculatePricing($room, $checkIn, $checkOut, 1, 'INVALIDCODE99');
        $this->assertEquals(0, $pricingInvalid['discount_amount']);
        $this->assertNotNull($pricingInvalid['coupon_error']);
    }

    /**
     * Kiểm tra cơ chế chống đặt trùng lịch (Anti-Overbooking) và cho phép nhận phòng
     * đúng vào ngày khách trước trả phòng (Check-out ngày X -> Check-in ngày X hợp lệ).
     */
    public function test_prevent_overlapping_bookings_and_allow_same_day_turnover()
    {
        $room = RoomModel::findOrFail(6);
        $room->update(['quantity' => 1, 'room_number' => 1, 'status' => 'available', 'availability_status' => 'available']);

        $d1 = Carbon::now()->addDays(30)->toDateString();
        $d2 = Carbon::now()->addDays(33)->toDateString();
        $d3 = Carbon::now()->addDays(35)->toDateString();

        // Khách 1 đặt từ d1 -> d2 thành công
        $created1 = $this->bookingService->createBooking([
            'guest_id' => 1,
            'room_id' => $room->id,
            'room_number' => 1,
            'check_in_date' => $d1,
            'check_out_date' => $d2,
            'name' => 'Khách Hàng Một',
            'email' => 'khach1@example.com',
            'phone' => '0911111111',
            'address' => 'Hà Nội',
            'payment_id' => 1,
        ]);
        $this->assertNotNull($created1->id);
        $this->assertEquals('pending', $created1->booking_status);

        // Kiểm tra số lượng trống trong khoảng giao nhau [d1+1, d2] phải bằng 0
        $overlapStart = Carbon::now()->addDays(31)->toDateString();
        $availDuringStay = $this->bookingService->getAvailableRoomQuantity($room->id, $overlapStart, $d2);
        $this->assertEquals(0, $availDuringStay);

        // Khách 2 cố tình đặt trùng lịch [d1+1 -> d3] -> Phải bị từ chối bằng ValidationException
        $overbookingBlocked = false;
        try {
            $this->bookingService->createBooking([
                'guest_id' => 2,
                'room_id' => $room->id,
                'room_number' => 1,
                'check_in_date' => $overlapStart,
                'check_out_date' => $d3,
                'name' => 'Khách Hàng Hai',
                'email' => 'khach2@example.com',
                'phone' => '0922222222',
                'address' => 'Đà Nẵng',
                'payment_id' => 1,
            ]);
        } catch (ValidationException $ex) {
            $overbookingBlocked = true;
        }
        $this->assertTrue($overbookingBlocked, 'Hệ thống phải chặn đặt phòng trùng lịch khi hết số lượng phòng khả dụng.');

        // Khách 3 đặt nối tiếp đúng vào ngày Khách 1 trả phòng (Check-in = d2, Check-out = d3) -> Phải HỢP LỆ
        $availOnCheckoutDay = $this->bookingService->getAvailableRoomQuantity($room->id, $d2, $d3);
        $this->assertEquals(1, $availOnCheckoutDay, 'Phòng trả vào ngày X phải sẵn sàng đón khách mới từ ngày X.');

        $createdTurnover = $this->bookingService->createBooking([
            'guest_id' => 2,
            'room_id' => $room->id,
            'room_number' => 1,
            'check_in_date' => $d2,
            'check_out_date' => $d3,
            'name' => 'Khách Hàng Nối Tiếp',
            'email' => 'khach3@example.com',
            'phone' => '0933333333',
            'address' => 'TP.HCM',
            'payment_id' => 1,
        ]);
        $this->assertNotNull($createdTurnover->id);
    }

    /**
     * Kiểm tra xử lý hai yêu cầu đặt phòng đồng thời cho phòng cuối cùng và giải phóng phòng khi hủy đơn.
     */
    public function test_concurrent_booking_requests_and_cancelled_status_releases_room()
    {
        $room = RoomModel::findOrFail(7);
        $room->update(['quantity' => 1, 'room_number' => 1, 'status' => 'available', 'availability_status' => 'available']);

        $checkIn = Carbon::now()->addDays(40)->toDateString();
        $checkOut = Carbon::now()->addDays(42)->toDateString();

        $successCount = 0;
        $failCount = 0;

        for ($req = 1; $req <= 2; $req++) {
            try {
                $this->bookingService->createBooking([
                    'guest_id' => $req,
                    'room_id' => $room->id,
                    'room_number' => 1,
                    'check_in_date' => $checkIn,
                    'check_out_date' => $checkOut,
                    'name' => 'Khách Đồng Thời ' . $req,
                    'email' => "concurrent{$req}@example.com",
                    'phone' => '098800011' . $req,
                    'address' => 'Việt Nam',
                    'payment_id' => 1,
                ]);
                $successCount++;
            } catch (ValidationException $e) {
                $failCount++;
            }
        }

        $this->assertEquals(1, $successCount, 'Chỉ đúng 1 yêu cầu được phép thành công khi chỉ còn 1 phòng.');
        $this->assertEquals(1, $failCount, 'Yêu cầu đồng thời thứ 2 phải bị từ chối.');

        // Khi đơn thứ nhất bị HỦY (cancelled), phòng phải lập tức khả dụng trở lại
        $firstBooking = BookingModel::where('room_id', $room->id)
            ->whereDate('check_in_date', $checkIn)
            ->firstOrFail();

        $this->bookingService->transitionStatus($firstBooking, BookingService::STATUS_CANCELLED, 'Khách hủy lịch', 'guest', 1);
        $this->assertEquals(BookingService::STATUS_CANCELLED, $firstBooking->fresh()->booking_status);

        $availAfterCancel = $this->bookingService->getAvailableRoomQuantity($room->id, $checkIn, $checkOut);
        $this->assertEquals(1, $availAfterCancel, 'Sau khi hủy đơn, phòng phải được giải phóng về trạng thái trống.');
    }

    /**
     * Kiểm tra quy tắc chuyển trạng thái (State Machine) của đơn đặt phòng.
     */
    public function test_booking_status_state_machine_transitions()
    {
        $booking = BookingModel::findOrFail(4); // Đang ở trạng thái pending
        $this->assertEquals(BookingService::STATUS_PENDING, $booking->booking_status);

        // Chuyển hợp lệ: pending -> confirmed -> checked_in -> checked_out
        $this->bookingService->transitionStatus($booking, BookingService::STATUS_CONFIRMED, 'Quản trị viên xác nhận', 'admin', 1);
        $this->assertEquals(BookingService::STATUS_CONFIRMED, $booking->fresh()->booking_status);

        $this->bookingService->transitionStatus($booking->fresh(), BookingService::STATUS_CHECKED_IN, 'Khách nhận phòng', 'admin', 1);
        $this->assertEquals(BookingService::STATUS_CHECKED_IN, $booking->fresh()->booking_status);

        $this->bookingService->transitionStatus($booking->fresh(), BookingService::STATUS_CHECKED_OUT, 'Khách trả phòng', 'admin', 1);
        $this->assertEquals(BookingService::STATUS_CHECKED_OUT, $booking->fresh()->booking_status);

        // Từ checked_out không được phép chuyển ngược về cancelled hoặc pending
        $this->expectException(ValidationException::class);
        $this->bookingService->transitionStatus($booking->fresh(), BookingService::STATUS_CANCELLED, 'Thao tác sai', 'admin', 1);
    }

    /**
     * Kiểm tra các quy tắc nghiệp vụ Senior BA:
     * 1. Per-Night Peak Occupancy (2 đơn nối tiếp trên quỹ 2 phòng vẫn còn trống 1 phòng suốt cả khoảng).
     * 2. Giới hạn mã WELCOME10 chỉ dùng 1 lần/khách hàng.
     * 3. Tự động gắn guest_id khi khách đặt phòng bằng Email trùng với tài khoản thành viên.
     */
    public function test_ba_per_night_peak_occupancy_and_coupon_abuse_protection()
    {
        $room = RoomModel::findOrFail(5);
        $room->update(['quantity' => 2, 'room_number' => 2, 'status' => 'available', 'availability_status' => 'available']);

        $d1 = Carbon::now()->addDays(50)->toDateString();
        $d2 = Carbon::now()->addDays(52)->toDateString();
        $d3 = Carbon::now()->addDays(54)->toDateString();

        // Đơn 1 đặt 1 phòng từ d1 -> d2 (kèm email của thành viên guest_id = 1 nhưng không truyền guest_id)
        $b1 = $this->bookingService->createBooking([
            'room_id' => $room->id,
            'room_number' => 1,
            'check_in_date' => $d1,
            'check_out_date' => $d2,
            'name' => 'Phạm Hoàng Hiệp (Quên Đăng Nhập)',
            'email' => 'khachhang@gmail.com',
            'phone' => '0966888999',
            'coupon_code' => 'WELCOME10',
        ]);
        // Phải tự động gắn kết vào tài khoản thành viên có email khachhang@gmail.com (guest_id = 1)
        $this->assertEquals(1, (int)$b1->guest_id);

        // Đơn 2 đặt 1 phòng nối tiếp từ d2 -> d3
        $this->bookingService->createBooking([
            'room_id' => $room->id,
            'room_number' => 1,
            'check_in_date' => $d2,
            'check_out_date' => $d3,
            'name' => 'Khách Nối Tiếp',
            'email' => 'noitiep50@example.com',
            'phone' => '0912345670',
        ]);

        // Kiểm tra tồn kho từ d1 -> d3: Mỗi đêm chỉ có tối đa 1 phòng bận trên tổng 2 phòng => Phải còn trống 1 phòng!
        $availFullSpan = $this->bookingService->getAvailableRoomQuantity($room->id, $d1, $d3);
        $this->assertEquals(1, $availFullSpan, 'Per-Night Peak Occupancy: Phải còn trống 1 phòng từ d1 đến d3 (không bị báo hết phòng ảo).');
        $this->assertEquals(1, $room->fresh()->getAvailableQuantity($d1, $d3), 'RoomModel::getAvailableQuantity phải đồng nhất với thuật toán Per-Night Peak Occupancy của BookingService.');

        // Cùng khách hàng khachhang@gmail.com cố tình dùng lại mã WELCOME10 lần thứ 2 -> Phải bị từ chối
        $reuseBlocked = false;
        try {
            $this->bookingService->createBooking([
                'room_id' => $room->id,
                'room_number' => 1,
                'check_in_date' => $d1,
                'check_out_date' => $d3,
                'name' => 'Phạm Hoàng Hiệp',
                'email' => 'khachhang@gmail.com',
                'phone' => '0966888999',
                'coupon_code' => 'WELCOME10',
            ]);
        } catch (ValidationException $e) {
            $reuseBlocked = true;
        }
        $this->assertTrue($reuseBlocked, 'Mã WELCOME10 chỉ được phép sử dụng 1 lần duy nhất cho mỗi khách hàng.');
    }

    /**
     * Kiểm tra tự động hủy đơn thanh toán trực tuyến quá hạn (cleanupExpiredPendingBookings),
     * đồng bộ tiện nghi phòng (all_facility_ids) và đồng bộ cột CSDL hai chiều.
     */
    public function test_expired_pending_booking_cleanup_and_facility_sync()
    {
        $room = RoomModel::with(['facility', 'roomFacilities'])->findOrFail(1);
        $this->assertCount(7, $room->all_facility_ids, 'Phòng mẫu phải trả về đầy đủ 7 tiện nghi đã seed.');
        $this->assertContains(3, $room->all_facility_ids);
        $this->assertContains(8, $room->facility->facility_ids_array);

        $ci = Carbon::now()->addDays(70)->toDateString();
        $co = Carbon::now()->addDays(72)->toDateString();

        $expiredOnline = $this->bookingService->createBooking([
            'room_id' => $room->id,
            'room_number' => 1,
            'check_in_date' => $ci,
            'check_out_date' => $co,
            'name' => 'Khách Quá Hạn Thanh Toán Online',
            'email' => 'expired_online@example.com',
            'phone' => '0911222333',
            'payment_id' => 2, // VNPay Sandbox
        ]);
        \Illuminate\Support\Facades\DB::table('booking')
            ->where('id', $expiredOnline->id)
            ->update(['created_at' => Carbon::now()->subMinutes(45)]);

        $cancelledCount = $this->bookingService->cleanupExpiredPendingBookings(30);
        $this->assertGreaterThanOrEqual(1, $cancelledCount);
        $this->assertEquals(BookingService::STATUS_CANCELLED, $expiredOnline->fresh()->booking_status);

        // Kiểm tra hàm lọc hiệu lực mã giảm giá (CouponModel::isValidNow)
        $validCoupon = new \App\Models\Admin\CouponModel([
            'code' => 'TESTVALID',
            'is_active' => 1,
            'start_date' => Carbon::today()->subDay(),
            'end_date' => Carbon::today()->addDays(5),
            'usage_limit' => 10,
            'used_count' => 2,
        ]);
        $this->assertTrue($validCoupon->isValidNow());

        $expiredCoupon = new \App\Models\Admin\CouponModel([
            'code' => 'TESTEXPIRED',
            'is_active' => 1,
            'end_date' => Carbon::today()->subDay(),
        ]);
        $this->assertFalse($expiredCoupon->isValidNow());

        $exhaustedCoupon = new \App\Models\Admin\CouponModel([
            'code' => 'TESTEXHAUSTED',
            'is_active' => 1,
            'usage_limit' => 5,
            'used_count' => 5,
        ]);
        $this->assertFalse($exhaustedCoupon->isValidNow());
    }
}
