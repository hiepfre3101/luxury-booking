<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Admin\AdminModel;
use App\Models\Frontend\GuestModel;
use App\Models\Admin\RoomModel;
use App\Models\Frontend\BookingModel;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;

class HotelBookingFeatureTest extends TestCase
{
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
    }

    /**
     * Kiểm tra trang chủ, trang tìm kiếm lọc phòng và trang chi tiết phòng hoạt động tốt.
     */
    public function test_public_homepage_search_and_room_detail_pages()
    {
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Pacific');

        $checkIn = Carbon::now()->addDays(10)->toDateString();
        $checkOut = Carbon::now()->addDays(12)->toDateString();

        $searchResponse = $this->get("/search?checkin={$checkIn}&checkout={$checkOut}&min_price=500000&max_price=3000000&sort_by=price_asc&only_available=1");
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Tìm Kiếm & Lọc Phòng Thông Minh');

        $roomDetailResponse = $this->get("/room/1?checkin={$checkIn}&checkout={$checkOut}");
        $roomDetailResponse->assertStatus(200);
        $roomDetailResponse->assertSee('HN-DLX-101');
        $roomDetailResponse->assertSee('Tiến Hành Đặt Phòng Này');

        $roomBookingResponse = $this->get("/room/1/booking?checkin={$checkIn}&checkout={$checkOut}");
        $roomBookingResponse->assertStatus(200);
        $roomBookingResponse->assertSee('Đặt Phòng Trực Tuyến');
        $roomBookingResponse->assertSee('Thông Tin Người Liên Hệ Nhận Phòng');

        $lookupResponse = $this->get('/booking/lookup');
        $lookupResponse->assertStatus(200);
        $lookupResponse->assertSee('Tra Cứu Đơn Đặt Phòng');

        // Kiểm tra API preview giá & mã giảm giá
        $previewResponse = $this->getJson("/booking/preview-pricing?room_id=1&checkin={$checkIn}&checkout={$checkOut}&quantity=1&coupon_code=LUXURY20");
        $previewResponse->assertStatus(200)
            ->assertJson([
                'nights' => 2,
                'subtotal' => 2400000,
                'discount_amount' => 480000,
                'final_total' => 1920000,
            ]);
    }

    /**
     * Kiểm tra đăng ký, đăng nhập khách hàng và phân quyền bảo vệ khu vực Admin.
     */
    public function test_guest_authentication_and_admin_authorization_protection()
    {
        // Khách chưa đăng nhập truy cập /admin phải bị chuyển hướng tới trang đăng nhập Admin
        $unauthAdmin = $this->get('/admin');
        $unauthAdmin->assertRedirect();

        // Đăng ký tài khoản khách hàng mới
        $registerResponse = $this->post('/register', [
            'name' => 'Trần Khách Hàng Mới',
            'user_name' => 'trankhachmoi',
            'email' => 'khachmoi@example.com',
            'phone_number' => '0912345678',
            'address' => 'Hà Nội',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]);
        $registerResponse->assertRedirect();
        $this->assertDatabaseHas('guests', ['email' => 'khachmoi@example.com']);

        // Khách hàng đã đăng nhập vẫn KHÔNG được phép vào khu vực /admin
        $guest = GuestModel::where('email', 'khachmoi@example.com')->first();
        $guestTryAdmin = $this->actingAs($guest, 'web')->get('/admin');
        $guestTryAdmin->assertRedirect();

        // Quản trị viên đăng nhập hợp lệ truy cập được Dashboard và Xuất báo cáo CSV
        $admin = AdminModel::findOrFail(1);
        $adminDashboard = $this->actingAs($admin, 'admin')->get('/admin');
        $adminDashboard->assertStatus(200);

        $exportCsv = $this->actingAs($admin, 'admin')->get('/admin/reports/export?format=csv');
        $exportCsv->assertStatus(200);
    }

    /**
     * Kiểm tra quy trình đặt phòng trực tuyến hợp lệ, chặn trùng lịch qua HTTP POST và khách hủy đặt phòng.
     */
    public function test_customer_booking_flow_anti_overbooking_and_cancellation()
    {
        $guest = GuestModel::findOrFail(1);
        $room = RoomModel::findOrFail(6);
        $room->update(['quantity' => 1, 'room_number' => 1, 'status' => 'available', 'availability_status' => 'available']);

        $checkIn = Carbon::now()->addDays(25)->toDateString();
        $checkOut = Carbon::now()->addDays(27)->toDateString();

        // 1. Đặt phòng hợp lệ kèm mã giảm giá WELCOME10
        $bookResponse = $this->actingAs($guest, 'web')->post('/booking/store-single', [
            'room_id' => $room->id,
            'quantity' => 1,
            'checkin' => $checkIn,
            'checkout' => $checkOut,
            'adults' => 2,
            'children' => 0,
            'name' => $guest->name,
            'email' => $guest->email,
            'phone_number' => $guest->phone_number,
            'address' => $guest->address,
            'coupon_code' => 'WELCOME10',
            'payment' => 1,
            'note' => 'Đặt phòng kiểm thử Feature Test',
        ]);
        $bookResponse->assertStatus(200);
        $bookResponse->assertSee('ĐẶT PHÒNG THÀNH CÔNG');

        $createdBooking = BookingModel::where('room_id', $room->id)
            ->whereDate('check_in_date', $checkIn)
            ->first();
        $this->assertNotNull($createdBooking);
        $this->assertEquals('WELCOME10', $createdBooking->coupon_code);

        // 2. Gửi yêu cầu đặt trùng lịch vào cùng phòng khi đã hết chỗ -> Phải bị từ chối và redirect kèm thông báo lỗi
        $dupResponse = $this->actingAs($guest, 'web')->from("/room/{$room->id}")->post('/booking/store-single', [
            'room_id' => $room->id,
            'quantity' => 1,
            'checkin' => $checkIn,
            'checkout' => $checkOut,
            'adults' => 2,
            'children' => 0,
            'name' => 'Khách Đặt Trùng',
            'email' => 'trunglich@example.com',
            'phone_number' => '0999888777',
            'address' => 'Hà Nội',
            'payment' => 1,
        ]);
        $dupResponse->assertRedirect("/room/{$room->id}");
        $dupResponse->assertSessionHas('error');

        // 3. Khách hàng hủy đơn đặt phòng theo chính sách
        $cancelResponse = $this->actingAs($guest, 'web')->post("/user-booking/{$createdBooking->id}/cancel", [
            'cancel_reason' => 'Thay đổi lịch công tác đột xuất',
        ]);
        $cancelResponse->assertRedirect();
        $this->assertEquals('cancelled', $createdBooking->fresh()->booking_status);

        // 4. Đặt gộp nhiều phòng (Multi-room booking) kèm mã giảm giá LUXURY20 cho khách vãng lai & Tra cứu / Hủy qua Lookup
        \Illuminate\Support\Facades\Auth::guard('web')->logout();
        $multiCheckIn = Carbon::now()->addDays(30)->toDateString();
        $multiCheckOut = Carbon::now()->addDays(31)->toDateString();

        $multiPreview = $this->getJson("/booking/preview-pricing?room_ids=1,2&quantities=1,1&checkin={$multiCheckIn}&checkout={$multiCheckOut}&coupon_code=LUXURY20");
        $multiPreview->assertStatus(200)
            ->assertJson([
                'nights' => 1,
                'subtotal' => 3300000,
                'discount_amount' => 500000,
                'final_total' => 2800000,
            ]);

        $multiBookResp = $this->post('/payment', [
            'room' => [1, 2],
            'quantity' => [1, 1],
            'checkin' => $multiCheckIn,
            'checkout' => $multiCheckOut,
            'name' => 'Khách Đoàn Vãng Lai',
            'email' => 'doanvanglai@example.com',
            'phone_number' => '0901112233',
            'address' => 'TP. Hồ Chí Minh',
            'coupon_code' => 'LUXURY20',
            'payment' => 1,
        ]);
        $multiBookResp->assertStatus(200);
        $multiBookResp->assertSee('ĐẶT PHÒNG THÀNH CÔNG');

        $multiBookings = BookingModel::where('email', 'doanvanglai@example.com')
            ->whereDate('check_in_date', $multiCheckIn)
            ->orderBy('id')
            ->get();
        $this->assertCount(2, $multiBookings);
        $this->assertEquals(500000, (int)$multiBookings->sum('discount_amount'));
        $this->assertEquals(2800000, (int)$multiBookings->sum('total_price'));

        // Tra cứu vãng lai có xác thực Email và Hủy đơn vãng lai
        $firstMulti = $multiBookings->first();
        $lookupCancel = $this->post('/booking/lookup/cancel', [
            'booking_code' => $firstMulti->booking_code,
            'contact' => 'doanvanglai@example.com',
            'cancel_reason' => 'Đoàn dời lịch sang tháng sau',
        ]);
        $lookupCancel->assertRedirect();
        $this->assertEquals('cancelled', $firstMulti->fresh()->booking_status);
    }

    /**
     * Kiểm tra toàn bộ 16 bảng quản trị Admin (SB Admin 2) và Lịch đặt phòng trực quan đều hoạt động HTTP 200.
     */
    public function test_all_16_admin_crud_tables_and_calendar_render_200()
    {
        $admin = AdminModel::findOrFail(1);

        $adminUrls = [
            '/admin',
            '/admin/booking',
            '/admin/room/detail',
            '/admin/room/list',
            '/admin/room-type',
            '/admin/facility',
            '/admin/room/facility',
            '/admin/hotel',
            '/admin/category',
            '/admin/province',
            '/admin/country',
            '/admin/guest',
            '/admin/staff',
            '/admin/star-rating',
            '/admin/coupon',
            '/admin/payment-method',
            '/admin/status-history',
            '/admin/notification',
        ];

        foreach ($adminUrls as $url) {
            $resp = $this->actingAs($admin, 'admin')->get($url);
            $resp->assertStatus(200);
        }

        $adminFormUrls = [
            '/admin/booking/create',
            '/admin/booking/show/1',
            '/admin/booking/edit/1',
            '/admin/room/create',
            '/admin/room/edit/1',
            '/admin/room-type/create',
            '/admin/room-type/edit/1',
            '/admin/facility/create',
            '/admin/facility/edit/1',
            '/admin/room/facility/create',
            '/admin/room/facility/edit/1',
            '/admin/hotel/create',
            '/admin/hotel/edit/1',
            '/admin/category/create',
            '/admin/category/edit/1',
            '/admin/province/create',
            '/admin/province/edit/1',
            '/admin/country/create',
            '/admin/country/edit/1',
            '/admin/guest/create',
            '/admin/guest/edit/1',
            '/admin/staff/create',
            '/admin/staff/edit/1',
            '/admin/star-rating/create',
            '/admin/star-rating/edit/1',
            '/admin/coupon/create',
            '/admin/coupon/edit/1',
            '/admin/payment-method/create',
            '/admin/payment-method/edit/1',
            '/admin/status-history/create',
            '/admin/status-history/edit/1',
            '/admin/notification/create',
            '/admin/notification/edit/1',
        ];

        foreach ($adminFormUrls as $formUrl) {
            $resp = $this->actingAs($admin, 'admin')->get($formUrl);
            $resp->assertStatus(200);
        }

        // Kiểm tra các trang công khai xác thực (chưa đăng nhập)
        \Illuminate\Support\Facades\Auth::guard('admin')->logout();
        \Illuminate\Support\Facades\Auth::guard('web')->logout();
        foreach (['/login', '/register', '/forgot-password', '/admin/login'] as $publicAuthUrl) {
            $resp = $this->get($publicAuthUrl);
            $resp->assertStatus(200);
        }

        // Kiểm tra thêm các trang tài khoản khách hàng, lịch sử đặt phòng, chi tiết khách sạn
        $guest = GuestModel::findOrFail(1);
        $customerUrls = [
            '/hotel/1',
            '/profile/1',
            '/profile/edit/1',
            '/change-password',
            '/user-booking/1',
            '/user-booking/detail/1',
        ];

        foreach ($customerUrls as $cUrl) {
            $resp = $this->actingAs($guest, 'web')->get($cUrl);
            $resp->assertStatus(200);
        }
    }

    /**
     * Kiểm tra toàn diện: Cổng Thanh toán Sandbox VNPay, Gửi Đánh giá 5 sao, Đọc Thông báo,
     * Cập nhật Hồ sơ, API Lịch phòng JSON, Phân quyền RBAC (Staff vs Super Admin) và Chống giảm âm tồn kho.
     */
    public function test_sandbox_payment_reviews_notifications_rbac_and_admin_operations()
    {
        $guest = GuestModel::findOrFail(1);

        // 1. Đặt phòng chọn Thanh toán trực tuyến (payment = 2) -> Chuyển hướng sang Sandbox Gateway
        $ci = Carbon::now()->addDays(60)->toDateString();
        $co = Carbon::now()->addDays(62)->toDateString();

        $onlineBookResp = $this->actingAs($guest, 'web')->post('/booking/store-single', [
            'room_id' => 1,
            'quantity' => 1,
            'checkin' => $ci,
            'checkout' => $co,
            'adults' => 2,
            'children' => 0,
            'name' => $guest->name,
            'email' => $guest->email,
            'phone_number' => $guest->phone_number,
            'address' => $guest->address,
            'payment' => 2,
        ]);
        $onlineBookResp->assertRedirect();

        $onlineBooking = BookingModel::where('room_id', 1)
            ->whereDate('check_in_date', $ci)
            ->firstOrFail();
        $this->assertEquals('unpaid', $onlineBooking->payment_status);

        // Truy cập trang cổng thanh toán Sandbox
        $sandboxPage = $this->actingAs($guest, 'web')->get("/payment/sandbox?booking_id={$onlineBooking->id}&booking_code={$onlineBooking->booking_code}");
        $sandboxPage->assertStatus(200);
        $sandboxPage->assertSee('Cổng Thanh Toán Trực Tuyến');

        // Xử lý thanh toán Sandbox thành công (action = success)
        $sandboxProcess = $this->actingAs($guest, 'web')->post('/payment/sandbox/process', [
            'booking_id' => $onlineBooking->id,
            'booking_ids' => (string)$onlineBooking->id,
            'action' => 'success',
            'bank_code' => 'NCB',
        ]);
        $sandboxProcess->assertRedirect();
        $this->assertEquals('paid', $onlineBooking->fresh()->payment_status);
        $this->assertNotEmpty($onlineBooking->fresh()->payment_reference);

        // 2. Khách hàng cập nhật hồ sơ & đánh dấu đã đọc tất cả thông báo
        $updateProfileResp = $this->actingAs($guest, 'web')->put("/profile/update/{$guest->id}", [
            'name' => 'Phạm Hoàng Hiệp VIP',
            'email' => $guest->email,
            'phone_number' => '0966888999',
            'address' => 'Cầu Giấy, Hà Nội',
            'country' => 1,
        ]);
        $updateProfileResp->assertRedirect();

        $readNotifResp = $this->actingAs($guest, 'web')->post("/profile/notifications/read/{$guest->id}");
        $readNotifResp->assertRedirect();
        $this->assertEquals(0, \App\Models\Frontend\UserNotificationModel::where('guest_id', $guest->id)->where('is_read', 0)->count());

        // 3. Khách hàng gửi đánh giá 5 sao cho đơn đã trả phòng (checked_out)
        $completedBooking = BookingModel::create([
            'booking_code' => 'BK-TEST-REV01',
            'guest_id' => $guest->id,
            'hotel_id' => 1,
            'room_id' => 1,
            'name' => $guest->name,
            'email' => $guest->email,
            'phone' => '0966888999',
            'phone_number' => '0966888999',
            'quantity' => 1,
            'room_number' => 1,
            'adults' => 2,
            'total_nights' => 1,
            'total_price' => 1200000,
            'payment_id' => 1,
            'payment_status' => 'paid',
            'status' => 'checked_out',
            'booking_status' => 'checked_out',
            'booking_date' => Carbon::now()->subDays(5),
            'check_in_date' => Carbon::now()->subDays(4)->format('Y-m-d 14:00:00'),
            'check_out_date' => Carbon::now()->subDays(3)->format('Y-m-d 12:00:00'),
        ]);

        $reviewResp = $this->actingAs($guest, 'web')->post('/rating', [
            'booking_id' => $completedBooking->id,
            'rating' => 5,
            'comment' => 'Trải nghiệm tuyệt vời, phòng sạch đẹp và nhân viên chu đáo!',
        ]);
        $reviewResp->assertRedirect();
        $this->assertDatabaseHas('star_rating', [
            'booking_id' => $completedBooking->id,
            'rating' => 5,
        ]);

        // 4. Kiểm tra API Lịch phòng JSON & Phân quyền RBAC trong Admin (Staff vs Super Admin)
        $staffAdmin = AdminModel::where('role', 'staff')->firstOrFail();
        $superAdmin = AdminModel::where('role', 'super_admin')->firstOrFail();

        // Nhân viên vận hành xem được API Lịch đặt phòng trực quan và xác nhận được đơn đặt phòng
        $calendarApi = $this->actingAs($staffAdmin, 'admin')->getJson('/admin/room/calendar?hotel_id=1');
        $calendarApi->assertStatus(200);

        $confirmByStaff = $this->actingAs($staffAdmin, 'admin')->post('/admin/booking/status/4', [
            'status' => 'confirmed',
            'admin_note' => 'Nhân viên xác nhận đơn #4',
        ]);
        $confirmByStaff->assertRedirect();
        $this->assertEquals('confirmed', BookingModel::findOrFail(4)->booking_status);

        // Nhân viên BỊ CHẶN khi cố tình xóa Khách sạn, tạo Mã giảm giá hoặc xóa Nhân sự quản trị
        $staffDeleteHotel = $this->actingAs($staffAdmin, 'admin')->post('/admin/hotel/delete/1');
        $staffDeleteHotel->assertRedirect('/admin/hotel');
        $staffDeleteHotel->assertSessionHas('error');
        $this->assertDatabaseHas('hotels', ['id' => 1]);

        $staffCreateCoupon = $this->actingAs($staffAdmin, 'admin')->post('/admin/coupon', [
            'code' => 'HACK99',
            'name' => 'Mã trái phép',
            'discount_type' => 'percent',
            'discount_value' => 90,
        ]);
        $staffCreateCoupon->assertRedirect('/admin/coupon');
        $staffCreateCoupon->assertSessionHas('error');
        $this->assertDatabaseMissing('coupons', ['code' => 'HACK99']);

        $staffDeleteStaff = $this->actingAs($staffAdmin, 'admin')->post('/admin/staff/delete/1');
        $staffDeleteStaff->assertRedirect('/admin/staff');
        $staffDeleteStaff->assertSessionHas('error');
        $this->assertDatabaseHas('admins', ['id' => 1]);

        // Super Admin tạo được mã giảm giá mới hợp lệ
        $adminCreateCoupon = $this->actingAs($superAdmin, 'admin')->post('/admin/coupon', [
            'code' => 'VIP2026',
            'name' => 'Ưu đãi VIP 2026',
            'discount_type' => 'fixed',
            'discount_value' => 200000,
            'min_order_amount' => 1000000,
            'usage_limit' => 50,
            'is_active' => 1,
        ]);
        $adminCreateCoupon->assertRedirect('/admin/coupon');
        $this->assertDatabaseHas('coupons', ['code' => 'VIP2026']);
    }

    /**
     * Kiểm thử các kịch bản biên & trường hợp âm (Negative & Boundary Tests) từ nhận xét của 5 Senior (QA, BA, Tester, Dev, UI/UX):
     * 1. Chặn đặt phòng vượt sức chứa tối đa (adult_number > max_guests * quantity).
     * 2. Chặn cập nhật hồ sơ trùng Email của thành viên khác (GuestRequest unique email).
     * 3. Chuẩn hóa số điện thoại (+84 / khoảng trắng / dấu gạch ngang) khi đặt & tra cứu đơn.
     * 4. Hủy đơn đã thanh toán (paid) tự động chuyển trạng thái thanh toán sang Hoàn tiền (refunded).
     * 5. Chặn đánh giá sao cho đơn chưa trả phòng (status != checked_out).
     * 6. Admin chỉnh sửa 1 phòng lẻ trong đoàn GRP-... vẫn bảo toàn chiết khấu mã giảm giá đoàn.
     */
    public function test_negative_and_boundary_cases_qa_ba_dev_fixes()
    {
        $this->seed();

        $guest1 = GuestModel::where('email', 'khachhang@gmail.com')->firstOrFail();
        $guest2 = GuestModel::where('email', 'thuthuy@gmail.com')->firstOrFail();
        $superAdmin = AdminModel::where('role', 'super_admin')->firstOrFail();

        // 1. Chặn đặt phòng vượt quá sức chứa tối đa (20 người lớn cho 1 phòng đơn)
        $ci = Carbon::today()->addDays(40)->format('Y-m-d');
        $co = Carbon::today()->addDays(41)->format('Y-m-d');
        $overCapacityResp = $this->actingAs($guest1, 'web')->post('/booking/store', [
            'room_id' => 1,
            'hotel_id' => 1,
            'quantity' => 1,
            'checkin' => $ci,
            'checkout' => $co,
            'adults' => 20,
            'name' => $guest1->name,
            'email' => $guest1->email,
            'phone_number' => '0988111222',
            'payment' => 1,
        ]);
        $overCapacityResp->assertSessionHasErrors('adult_number');

        // 2. Chặn khách hàng đổi Email trùng với tài khoản khách hàng khác
        $dupEmailResp = $this->actingAs($guest1, 'web')->put("/profile/update/{$guest1->id}", [
            'name' => $guest1->name,
            'email' => $guest2->email,
            'phone_number' => '0988111222',
        ]);
        $dupEmailResp->assertSessionHasErrors('email');

        // 3. Chuẩn hóa SĐT khi đặt phòng (+84 977-888-999) và tra cứu bằng SĐT có khoảng trắng (0977 888 999)
        $phoneBookResp = $this->post('/booking/store', [
            'room_id' => 1,
            'hotel_id' => 1,
            'quantity' => 1,
            'checkin' => $ci,
            'checkout' => $co,
            'adults' => 2,
            'name' => 'Khách Kiểm Thử SĐT',
            'email' => 'guest_phone_test@example.com',
            'phone_number' => '+84 977-888-999',
            'payment' => 2,
        ]);
        $phoneBookResp->assertRedirect();

        $phoneBooking = BookingModel::where('email', 'guest_phone_test@example.com')->firstOrFail();
        $this->assertEquals('0977888999', $phoneBooking->phone);

        // Tra cứu với SĐT có khoảng trắng và dấu gạch ngang vẫn khớp
        $lookupPhoneResp = $this->get('/booking/lookup?booking_code=' . $phoneBooking->booking_code . '&contact=' . urlencode('0977 888-999'));
        $lookupPhoneResp->assertStatus(200);
        $lookupPhoneResp->assertSee($phoneBooking->booking_code);

        // 4. Thanh toán Sandbox cho đơn trên rồi Hủy đơn -> payment_status tự động chuyển sang 'refunded'
        $this->post('/payment/sandbox/process', [
            'booking_id' => $phoneBooking->id,
            'booking_ids' => (string)$phoneBooking->id,
            'action' => 'success',
            'sandbox_signature' => \App\Http\Controllers\PaymentController::generateSandboxSignature(
                (int)$phoneBooking->id,
                (string)$phoneBooking->id,
                (float)$phoneBooking->total_price
            ),
        ]);
        $this->assertEquals('paid', $phoneBooking->fresh()->payment_status);

        $cancelPaidResp = $this->post('/booking/lookup/cancel', [
            'booking_code' => $phoneBooking->booking_code,
            'contact' => '0977 888 999',
            'cancel_reason' => 'Kiểm thử hoàn tiền khi hủy đơn đã thanh toán',
        ]);
        $cancelPaidResp->assertRedirect();
        $this->assertEquals('cancelled', $phoneBooking->fresh()->booking_status);
        $this->assertEquals('refunded', $phoneBooking->fresh()->payment_status);

        // 5. Chặn gửi đánh giá 5 sao cho đơn chưa trả phòng (status != checked_out)
        $pendingBooking = BookingModel::where('guest_id', $guest1->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();
        if ($pendingBooking) {
            $uncompletedReview = $this->actingAs($guest1, 'web')->post('/rating', [
                'booking_id' => $pendingBooking->id,
                'rating' => 5,
                'comment' => 'Đánh giá khi chưa trả phòng',
            ]);
            $uncompletedReview->assertRedirect();
            $uncompletedReview->assertSessionHas('error');
            $this->assertDatabaseMissing('star_rating', ['booking_id' => $pendingBooking->id]);
        }

        // 6. Admin chỉnh sửa 1 phòng lẻ trong đoàn GRP-... vẫn giữ nguyên chiết khấu đoàn
        $grpCi = Carbon::today()->addDays(45)->format('Y-m-d');
        $grpCo = Carbon::today()->addDays(46)->format('Y-m-d');
        $this->actingAs($guest2, 'web')->post('/payment', [
            'room' => [1, 2],
            'quantity' => [1, 1],
            'checkin' => $grpCi,
            'checkout' => $grpCo,
            'name' => $guest2->name,
            'email' => $guest2->email,
            'phone_number' => '0912345678',
            'address' => 'Hà Nội',
            'coupon_code' => 'LUXURY20',
            'payment' => 1,
        ]);

        $grpRoom1 = BookingModel::where('room_id', 1)->whereDate('check_in_date', $grpCi)->firstOrFail();
        $this->assertGreaterThan(0, (float)$grpRoom1->discount_amount);

        // Admin cập nhật ghi chú / tên khách của phòng lẻ số 1 trong đoàn
        $adminUpdateGrp = $this->actingAs($superAdmin, 'admin')->post("/admin/booking/{$grpRoom1->id}", [
            'name' => 'Trần Thu Thủy (Đoàn VIP)',
            'email' => $guest2->email,
            'phone' => '0912345678',
            'room_id' => 1,
            'room_number' => 1,
            'adult_number' => 2,
            'check_in_date' => $grpCi,
            'check_out_date' => $grpCo,
            'status' => $grpRoom1->status,
            'payment_status' => $grpRoom1->payment_status,
            'admin_note' => 'Cập nhật tên đoàn nhưng giữ nguyên giảm giá nhóm',
        ]);
        $adminUpdateGrp->assertRedirect();
        $this->assertGreaterThan(0, (float)$grpRoom1->fresh()->discount_amount);
    }

    /**
     * Kiểm thử toàn diện tất cả chức năng chính và chức năng con (Sub-functions)
     * của cả tác nhân Khách hàng và Quản trị viên (Full CRUD: Create, Store, Show, Search/Filter, Edit, Update, Toggle, Destroy + Ràng buộc toàn vẹn).
     */
    public function test_all_customer_and_admin_sub_functions_end_to_end()
    {
        \Illuminate\Support\Facades\Mail::fake();

        // =====================================================================
        // PHẦN A: CÁC CHỨC NĂNG CON CỦA TÁC NHÂN KHÁCH HÀNG (FRONTEND)
        // =====================================================================
        $guest = GuestModel::findOrFail(1);

        // A1. Tìm kiếm theo Quốc gia, Tỉnh/Thành phố, Danh mục & Bộ lọc nâng cao (giá, tiện nghi, sức chứa, sắp xếp)
        $this->get('/search/country/1')->assertStatus(200);
        $this->get('/search/province/1')->assertStatus(200);
        $this->get('/search/category/1')->assertStatus(200);
        $this->get('/search?province_id=1&category_id=1&room_type_id=1&facility_ids[]=1&min_price=100000&max_price=9000000&adults=2&children=1&sort_by=rating_desc')
            ->assertStatus(200);

        // A2. Trang đặt phòng gộp nhiều phòng (Checkout GET/POST) & Chuyển hướng đánh giá sao
        $ci = Carbon::today()->addDays(55)->format('Y-m-d');
        $co = Carbon::today()->addDays(57)->format('Y-m-d');
        $this->get("/booking?room[]=1&quantity[]=1&checkin={$ci}&checkout={$co}")->assertStatus(200);
        $this->actingAs($guest, 'web')->get('/star-booking')->assertRedirect();

        // A3. Đổi mật khẩu khách hàng (Kiểm tra sai mật khẩu cũ & đổi mật khẩu hợp lệ)
        $wrongPassResp = $this->actingAs($guest, 'web')->post('/change-password/update', [
            'current_password' => 'wrong_password_123',
            'new_password' => 'newpassword123',
            'confirm_password' => 'newpassword123',
        ]);
        $wrongPassResp->assertRedirect();
        $wrongPassResp->assertSessionHas('error');

        $guest->update(['password' => \Illuminate\Support\Facades\Hash::make('12345678')]);
        $validPassResp = $this->actingAs($guest, 'web')->post('/change-password/update', [
            'current_password' => '12345678',
            'new_password' => '87654321',
            'confirm_password' => '87654321',
        ]);
        $validPassResp->assertRedirect();
        $validPassResp->assertSessionHas('success');
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('87654321', $guest->fresh()->password));

        // A4. Quên mật khẩu & Đặt lại mật khẩu khách hàng qua Token
        \Illuminate\Support\Facades\Auth::guard('web')->logout();
        $forgotSend = $this->post('/forgot-password/send', ['email' => $guest->email]);
        $forgotSend->assertRedirect();
        $resetRecord = \App\Models\Frontend\PasswordGuestReset::where('email', $guest->email)->firstOrFail();

        $this->get('/forgot-password/token=' . $resetRecord->token)->assertStatus(200);
        $resetUpdate = $this->post('/forgot-password/update/' . $resetRecord->token, [
            'password' => '12345678',
            'password_confirm' => '12345678',
        ]);
        $resetUpdate->assertRedirect('/login');
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('12345678', $guest->fresh()->password));

        // A5. Đăng nhập & Đăng xuất khách hàng
        $loginResp = $this->post('/login', [
            'email' => $guest->email,
            'password' => '12345678',
        ]);
        $loginResp->assertRedirect();
        $this->post('/logout')->assertRedirect();

        // A6. Cổng thanh toán Sandbox: Kịch bản khách hủy giao dịch tại cổng (action = cancel)
        $unpaidBooking = BookingModel::create([
            'booking_code' => 'BK-SANDBOX-CANCEL',
            'guest_id' => $guest->id,
            'hotel_id' => 1,
            'room_id' => 1,
            'name' => $guest->name,
            'email' => $guest->email,
            'phone' => '0966888999',
            'quantity' => 1,
            'room_number' => 1,
            'adults' => 2,
            'total_nights' => 1,
            'total_price' => 1200000,
            'payment_id' => 2,
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'booking_status' => 'pending',
            'check_in_date' => Carbon::today()->addDays(80)->format('Y-m-d 14:00:00'),
            'check_out_date' => Carbon::today()->addDays(81)->format('Y-m-d 12:00:00'),
        ]);
        $cancelGateway = $this->actingAs($guest, 'web')->post('/payment/sandbox/process', [
            'booking_id' => $unpaidBooking->id,
            'booking_ids' => (string)$unpaidBooking->id,
            'action' => 'cancel',
            'sandbox_signature' => \App\Http\Controllers\PaymentController::generateSandboxSignature(
                (int)$unpaidBooking->id,
                (string)$unpaidBooking->id,
                (float)$unpaidBooking->total_price
            ),
        ]);
        $cancelGateway->assertRedirect();
        $this->assertEquals('failed', $unpaidBooking->fresh()->payment_status);

        $this->get('/return-vnpay?vnp_ResponseCode=00')->assertRedirect('/payment');
        $this->get('/return-vnpay?vnp_ResponseCode=24')->assertRedirect('/payment');

        // =====================================================================
        // PHẦN B: CÁC CHỨC NĂNG CON CỦA TÁC NHÂN QUẢN TRỊ VIÊN (ADMIN PORTAL)
        // =====================================================================
        $superAdmin = AdminModel::where('role', 'super_admin')->firstOrFail();

        // B1. Quên mật khẩu & Đặt lại mật khẩu Admin + Đăng nhập Admin
        \Illuminate\Support\Facades\Auth::guard('admin')->logout();
        $this->get('/admin/forgot-password')->assertStatus(200);
        $this->post('/admin/forgot-password/send', ['email' => $superAdmin->email])->assertRedirect();
        $adminReset = \App\Models\Admin\PasswordAdminReset::where('email', $superAdmin->email)->firstOrFail();
        $this->get('/admin/forgot-password/token=' . $adminReset->token)->assertStatus(200);
        $this->post('/admin/forgot-password/update/' . $adminReset->token, [
            'password' => '12345678',
            'password_confirm' => '12345678',
        ])->assertRedirect();

        $this->post('/admin/login', [
            'email' => $superAdmin->email,
            'password' => '12345678',
        ])->assertRedirect();

        // B2. Hồ sơ cá nhân Admin & Đổi mật khẩu Admin
        $this->actingAs($superAdmin, 'admin')->get('/admin/profile')->assertStatus(200);
        $this->actingAs($superAdmin, 'admin')->get('/admin/profile/edit')->assertStatus(200);
        $this->actingAs($superAdmin, 'admin')->post('/admin/profile/update', [
            'user_name' => $superAdmin->user_name,
            'full_name' => 'Tổng Quản Trị Luxury',
            'email' => $superAdmin->email,
            'phone' => '0909999888',
            'address' => 'Hà Nội',
        ])->assertRedirect('/admin/profile');

        $this->actingAs($superAdmin, 'admin')->get('/admin/change-password')->assertStatus(200);
        $this->actingAs($superAdmin, 'admin')->post('/admin/change-password/update', [
            'current_password' => '12345678',
            'new_password' => 'adminpass123',
            'confirm_password' => 'adminpass123',
        ])->assertRedirect();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('adminpass123', $superAdmin->fresh()->password));
        $superAdmin->update(['password' => \Illuminate\Support\Facades\Hash::make('12345678')]);

        // B3. Các API JSON & Điều hướng phụ trợ trong Admin (Lịch phòng, Lọc khách sạn theo tỉnh, Lọc phòng theo khách sạn)
        $this->actingAs($superAdmin, 'admin')->getJson('/admin/room/list_hotels?province_id=1')->assertStatus(200);
        $this->actingAs($superAdmin, 'admin')->getJson('/admin/room/calendar?hotel_id=1&view_mode=week')->assertStatus(200);
        $this->actingAs($superAdmin, 'admin')->getJson('/admin/hotel/list_provinces?country_id=1')->assertStatus(200);
        $this->actingAs($superAdmin, 'admin')->get('/admin/hotel/list_hotels?province=1')->assertRedirect();
        $this->actingAs($superAdmin, 'admin')->get('/admin/province/1/hotels')->assertRedirect();
        $this->actingAs($superAdmin, 'admin')->get('/admin/hotel/1/rooms')->assertRedirect();
        $this->actingAs($superAdmin, 'admin')->get('/admin/room/list_rooms?hotel=1')->assertRedirect();
        $this->actingAs($superAdmin, 'admin')->get('/admin/room/show/1')->assertStatus(200);
        $this->actingAs($superAdmin, 'admin')->get('/admin/guest/show/1')->assertStatus(200);
        $this->actingAs($superAdmin, 'admin')->get('/admin/guest/star-rating/1')->assertRedirect();

        // B4. CRUD Quốc gia (Country): Thêm mới -> Sửa -> Chặn xóa khi có Tỉnh -> Xóa bản ghi rỗng
        $this->actingAs($superAdmin, 'admin')->post('/admin/country', [
            'country_name' => 'Nhật Bản Test',
            'code' => 'JP',
        ])->assertRedirect('/admin/country');
        $newCountry = \App\Models\Admin\CountryModel::where('name', 'Nhật Bản Test')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/country/{$newCountry->id}", [
            'country_name' => 'Nhật Bản Updated',
            'code' => 'JPN',
        ])->assertRedirect('/admin/country');
        $this->assertEquals('Nhật Bản Updated', $newCountry->fresh()->name);

        // Chặn xóa quốc gia đang có tỉnh/thành phố (id = 1)
        $this->actingAs($superAdmin, 'admin')->post('/admin/country/delete/1')->assertSessionHas('error');
        // Xóa quốc gia mới chưa có tỉnh/thành phố
        $this->actingAs($superAdmin, 'admin')->post("/admin/country/delete/{$newCountry->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('countries', ['id' => $newCountry->id]);

        // B5. CRUD Tỉnh/Thành phố (Province): Thêm mới -> Sửa -> Chặn xóa khi có Khách sạn -> Xóa bản ghi rỗng
        $this->actingAs($superAdmin, 'admin')->post('/admin/province', [
            'country_id' => 1,
            'province_name' => 'Phú Quốc Test',
        ])->assertRedirect('/admin/province');
        $newProvince = \App\Models\Admin\ProvinceModel::where('name', 'Phú Quốc Test')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/province/{$newProvince->id}", [
            'country_id' => 1,
            'province_name' => 'Đảo Phú Quốc Updated',
        ])->assertRedirect('/admin/province');
        $this->assertEquals('Đảo Phú Quốc Updated', $newProvince->fresh()->name);

        $this->actingAs($superAdmin, 'admin')->post('/admin/province/delete/1')->assertSessionHas('error');
        $this->actingAs($superAdmin, 'admin')->post("/admin/province/delete/{$newProvince->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('provinces', ['id' => $newProvince->id]);

        // B6. CRUD Danh mục chỗ nghỉ (Category): Thêm mới -> Sửa -> Chặn xóa khi có Khách sạn -> Xóa bản ghi rỗng
        $this->actingAs($superAdmin, 'admin')->post('/admin/category', [
            'name' => 'Biệt Thự Nghỉ Dưỡng Test',
        ])->assertRedirect('/admin/category');
        $newCat = \App\Models\Admin\CategoryModel::where('name', 'Biệt Thự Nghỉ Dưỡng Test')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/category/{$newCat->id}", [
            'name' => 'Biệt Thự Biển Updated',
        ])->assertRedirect('/admin/category');
        $this->assertEquals('Biệt Thự Biển Updated', $newCat->fresh()->name);

        $this->actingAs($superAdmin, 'admin')->post('/admin/category/delete/1')->assertSessionHas('error');
        $this->actingAs($superAdmin, 'admin')->post("/admin/category/delete/{$newCat->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $newCat->id]);

        // B7. CRUD Khách sạn (Hotel): Thêm mới -> Sửa -> Chặn xóa khi có đơn -> Xóa khách sạn rỗng
        $this->actingAs($superAdmin, 'admin')->post('/admin/hotel', [
            'province_id' => 1,
            'category_id' => 1,
            'hotel_name' => 'Khách Sạn Kiểm Thử CRUD',
            'hotel_phone' => '02439998888',
            'hotel_email' => 'crudhotel@luxury.vn',
            'address' => 'Hoàn Kiếm, Hà Nội',
        ])->assertRedirect('/admin/hotel');
        $newHotel = \App\Models\Admin\HotelModel::where('name', 'Khách Sạn Kiểm Thử CRUD')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/hotel/{$newHotel->id}", [
            'province_id' => 1,
            'category_id' => 1,
            'hotel_name' => 'Khách Sạn Kiểm Thử CRUD Updated',
            'hotel_phone' => '02439997777',
            'hotel_email' => 'crudhotel@luxury.vn',
            'address' => 'Ba Đình, Hà Nội',
        ])->assertRedirect('/admin/hotel');
        $this->assertEquals('Khách Sạn Kiểm Thử CRUD Updated', $newHotel->fresh()->name);

        $this->actingAs($superAdmin, 'admin')->post('/admin/hotel/delete/1')->assertSessionHas('error');
        $this->actingAs($superAdmin, 'admin')->post("/admin/hotel/delete/{$newHotel->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('hotels', ['id' => $newHotel->id]);

        // B8. CRUD Loại phòng (RoomType): Thêm mới -> Sửa -> Chặn xóa khi có Phòng -> Xóa bản ghi rỗng
        $this->actingAs($superAdmin, 'admin')->post('/admin/room-type', [
            'name' => 'Hạng Tổng Thống Test',
            'person_number' => 4,
            'bed_type' => '2 Giường King',
        ])->assertRedirect('/admin/room-type');
        $newType = \App\Models\Admin\RoomTypeModel::where('name', 'Hạng Tổng Thống Test')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/room-type/{$newType->id}", [
            'name' => 'Hạng Tổng Thống Royal Updated',
            'person_number' => 6,
            'bed_type' => '3 Giường King',
        ])->assertRedirect('/admin/room-type');
        $this->assertEquals(6, (int)$newType->fresh()->person_number);

        $this->actingAs($superAdmin, 'admin')->post('/admin/room-type/delete/1')->assertSessionHas('error');
        $this->actingAs($superAdmin, 'admin')->post("/admin/room-type/delete/{$newType->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('room_types', ['id' => $newType->id]);

        // B9. CRUD Tiện nghi (Facility) & Tiện nghi từng phòng (RoomFacility)
        $this->actingAs($superAdmin, 'admin')->post('/admin/facility', [
            'name' => 'Phòng Xông Hơi Đá Muối Test',
            'icon' => 'fas fa-spa',
            'description' => 'Tiện nghi chăm sóc sức khỏe',
        ])->assertRedirect('/admin/facility');
        $newFac = \App\Models\Admin\FacilityModel::where('name', 'Phòng Xông Hơi Đá Muối Test')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/facility/{$newFac->id}", [
            'name' => 'Phòng Xông Hơi Himalaya Updated',
            'icon' => 'fas fa-hot-tub',
            'description' => 'Tiện nghi cao cấp',
        ])->assertRedirect('/admin/facility');
        $this->assertEquals('Phòng Xông Hơi Himalaya Updated', $newFac->fresh()->name);

        // CRUD RoomFacility trên 1 phòng mới tạo
        $this->actingAs($superAdmin, 'admin')->post('/admin/room', [
            'hotel_id' => 1,
            'room_type_id' => 1,
            'room_code' => 'TEST-RM-999',
            'name' => 'Phòng Kiểm Thử Toàn Diện 999',
            'room_number' => 2,
            'room_price' => 1500000,
            'sale_price' => 1350000,
            'area' => 35,
            'capacity' => 2,
            'facility_ids' => [1, $newFac->id],
        ])->assertRedirect('/admin/room/list');
        $newRoom = RoomModel::where('room_code', 'TEST-RM-999')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/room/{$newRoom->id}", [
            'hotel_id' => 1,
            'room_type_id' => 1,
            'room_code' => 'TEST-RM-999',
            'name' => 'Phòng Kiểm Thử Toàn Diện 999 Updated',
            'room_number' => 3,
            'room_price' => 1600000,
            'sale_price' => 1400000,
            'area' => 40,
            'capacity' => 3,
            'facility_ids' => [1, 2],
        ])->assertRedirect('/admin/room/list');
        $this->assertEquals(3, (int)$newRoom->fresh()->quantity);

        $this->actingAs($superAdmin, 'admin')->post('/admin/room/facility', [
            'room_id' => $newRoom->id,
            'room_facility_id' => [1, 2, $newFac->id],
            'description' => 'Cấu hình tiện nghi phòng 999',
        ])->assertRedirect('/admin/room/facility');
        $rfRecord = \App\Models\Admin\RoomFacilityModel::where('room_id', $newRoom->id)->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/room/facility/update/{$rfRecord->id}", [
            'room_id' => $newRoom->id,
            'room_facility_id' => [1],
            'description' => 'Cấu hình tiện nghi phòng 999 rút gọn',
        ])->assertRedirect('/admin/room/facility');

        $this->actingAs($superAdmin, 'admin')->post("/admin/room/facility/delete/{$rfRecord->id}")->assertRedirect('/admin/room/facility');
        $this->actingAs($superAdmin, 'admin')->post("/admin/room/delete/{$newRoom->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('room', ['id' => $newRoom->id]);

        $this->actingAs($superAdmin, 'admin')->post("/admin/facility/delete/{$newFac->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('facility', ['id' => $newFac->id]);

        // B10. CRUD Khách hàng (Guest): Thêm -> Sửa -> Khóa/Mở khóa (Toggle) -> Xóa
        $this->actingAs($superAdmin, 'admin')->post('/admin/guest', [
            'user_name' => 'guest_crud_test',
            'full_name' => 'Khách Hàng Kiểm Thử CRUD',
            'email' => 'guest_crud_test@example.com',
            'phone' => '0933444555',
            'address' => 'Đà Nẵng',
            'password' => '12345678',
        ])->assertRedirect('/admin/guest');
        $crudGuest = GuestModel::where('email', 'guest_crud_test@example.com')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/guest/{$crudGuest->id}", [
            'user_name' => 'guest_crud_updated',
            'full_name' => 'Khách Hàng Kiểm Thử Updated',
            'email' => 'guest_crud_test@example.com',
            'phone' => '0933444666',
            'address' => 'Hội An',
        ])->assertRedirect('/admin/guest');
        $this->assertEquals('Khách Hàng Kiểm Thử Updated', $crudGuest->fresh()->full_name);

        $this->actingAs($superAdmin, 'admin')->post("/admin/guest/toggle/{$crudGuest->id}")->assertRedirect();
        $this->assertEquals(0, (int)$crudGuest->fresh()->is_active);
        $this->actingAs($superAdmin, 'admin')->post("/admin/guest/toggle/{$crudGuest->id}")->assertRedirect();
        $this->assertEquals(1, (int)$crudGuest->fresh()->is_active);

        $this->actingAs($superAdmin, 'admin')->post("/admin/guest/delete/{$crudGuest->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('guests', ['id' => $crudGuest->id]);

        // B11. CRUD Quản trị viên (Staff): Thêm -> Sửa -> Chặn tự xóa chính mình -> Xóa nhân sự phụ
        $this->actingAs($superAdmin, 'admin')->post('/admin/staff', [
            'user_name' => 'staff_crud_test',
            'full_name' => 'Nhân Sự Kiểm Thử CRUD',
            'email' => 'staff_crud@luxury.vn',
            'phone' => '0911222888',
            'role' => 'staff',
            'password' => '12345678',
        ])->assertRedirect('/admin/staff');
        $newStaff = AdminModel::where('email', 'staff_crud@luxury.vn')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/staff/{$newStaff->id}", [
            'user_name' => 'staff_crud_updated',
            'full_name' => 'Nhân Sự Kiểm Thử Updated',
            'email' => 'staff_crud@luxury.vn',
            'phone' => '0911222999',
            'role' => 'admin',
        ])->assertRedirect('/admin/staff');
        $this->assertEquals('admin', $newStaff->fresh()->role);

        // Chặn tự xóa tài khoản đang đăng nhập
        $this->actingAs($superAdmin, 'admin')->post("/admin/staff/delete/{$superAdmin->id}")->assertSessionHas('error');
        // Xóa tài khoản nhân sự phụ thành công
        $this->actingAs($superAdmin, 'admin')->post("/admin/staff/delete/{$newStaff->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('admins', ['id' => $newStaff->id]);

        // B12. CRUD Đánh giá sao (StarRating): Thêm -> Sửa & Phản hồi -> Ẩn/Hiện (Toggle Moderation) -> Xóa
        $this->actingAs($superAdmin, 'admin')->post('/admin/star-rating', [
            'guest_id' => 1,
            'booking_id' => 3,
            'rating' => 5,
            'comment' => 'Đánh giá tạo từ trang quản trị để kiểm thử',
            'status' => 'approved',
            'admin_reply' => 'Cảm ơn quý khách!',
        ])->assertRedirect('/admin/star-rating');
        $newReview = \App\Models\Frontend\StarRatingModel::where('comment', 'Đánh giá tạo từ trang quản trị để kiểm thử')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/star-rating/{$newReview->id}", [
            'rating' => 4,
            'comment' => 'Đánh giá đã cập nhật nội dung',
            'status' => 'approved',
            'admin_reply' => 'Ban quản lý xin ghi nhận đóng góp!',
        ])->assertRedirect('/admin/star-rating');
        $this->assertEquals(4, (int)$newReview->fresh()->rating);

        $this->actingAs($superAdmin, 'admin')->post("/admin/star-rating/toggle/{$newReview->id}")->assertRedirect();
        $this->assertEquals('hidden', $newReview->fresh()->status);

        $this->actingAs($superAdmin, 'admin')->post("/admin/star-rating/delete/{$newReview->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('star_rating', ['id' => $newReview->id]);

        // B13. CRUD Mã giảm giá (Coupon): Thêm -> Sửa -> Xóa
        $this->actingAs($superAdmin, 'admin')->post('/admin/coupon', [
            'code' => 'TESTCRUD50',
            'name' => 'Mã Kiểm Thử CRUD',
            'discount_type' => 'percent',
            'discount_value' => 15,
            'min_order_amount' => 500000,
            'is_active' => 1,
        ])->assertRedirect('/admin/coupon');
        $crudCoupon = \App\Models\Admin\CouponModel::where('code', 'TESTCRUD50')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/coupon/{$crudCoupon->id}", [
            'code' => 'TESTCRUD50',
            'name' => 'Mã Kiểm Thử CRUD Updated',
            'discount_type' => 'percent',
            'discount_value' => 25,
            'min_order_amount' => 600000,
            'is_active' => 1,
        ])->assertRedirect('/admin/coupon');
        $this->assertEquals(25, (float)$crudCoupon->fresh()->discount_value);

        $this->actingAs($superAdmin, 'admin')->post("/admin/coupon/delete/{$crudCoupon->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('coupons', ['id' => $crudCoupon->id]);

        // B14. CRUD Phương thức thanh toán (PaymentMethod): Thêm -> Sửa -> Chặn xóa khi đang dùng -> Xóa bản ghi mới
        $this->actingAs($superAdmin, 'admin')->post('/admin/payment-method', [
            'name' => 'Ví Điện Tử MoMo Test',
            'code' => 'MOMO_TEST',
            'description' => 'Thanh toán qua ví MoMo',
            'is_active' => 1,
        ])->assertRedirect('/admin/payment-method');
        $newPay = \App\Models\Frontend\PaymentModel::where('code', 'MOMO_TEST')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/payment-method/{$newPay->id}", [
            'name' => 'Ví MoMo Quốc Tế Updated',
            'code' => 'MOMO_TEST',
            'description' => 'Cập nhật mô tả ví MoMo',
            'is_active' => 1,
        ])->assertRedirect('/admin/payment-method');
        $this->assertEquals('Ví MoMo Quốc Tế Updated', $newPay->fresh()->name);

        $this->actingAs($superAdmin, 'admin')->post('/admin/payment-method/delete/1')->assertSessionHas('error');
        $this->actingAs($superAdmin, 'admin')->post("/admin/payment-method/delete/{$newPay->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('payment', ['id' => $newPay->id]);

        // B15. CRUD Nhật ký trạng thái đặt phòng (StatusHistory): Thêm -> Sửa -> Xóa
        $this->actingAs($superAdmin, 'admin')->post('/admin/status-history', [
            'booking_id' => 1,
            'from_status' => 'pending',
            'to_status' => 'confirmed',
            'note' => 'Nhật ký kiểm thử tự động',
        ])->assertRedirect('/admin/status-history');
        $newHist = \App\Models\Frontend\BookingStatusHistoryModel::where('note', 'Nhật ký kiểm thử tự động')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/status-history/{$newHist->id}", [
            'booking_id' => 1,
            'from_status' => 'confirmed',
            'to_status' => 'checked_in',
            'note' => 'Nhật ký kiểm thử đã cập nhật',
        ])->assertRedirect('/admin/status-history');
        $this->assertEquals('checked_in', $newHist->fresh()->to_status);

        $this->actingAs($superAdmin, 'admin')->post("/admin/status-history/delete/{$newHist->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('booking_status_histories', ['id' => $newHist->id]);

        // B16. CRUD Thông báo khách hàng (Notification): Thêm -> Sửa -> Xóa
        $this->actingAs($superAdmin, 'admin')->post('/admin/notification', [
            'guest_id' => 1,
            'booking_id' => 1,
            'title' => 'Thông báo kiểm thử CRUD',
            'message' => 'Nội dung thông báo kiểm thử CRUD',
            'type' => 'system_notice',
        ])->assertRedirect('/admin/notification');
        $newNotif = \App\Models\Frontend\UserNotificationModel::where('title', 'Thông báo kiểm thử CRUD')->firstOrFail();

        $this->actingAs($superAdmin, 'admin')->post("/admin/notification/{$newNotif->id}", [
            'guest_id' => 1,
            'booking_id' => 1,
            'title' => 'Thông báo kiểm thử CRUD Updated',
            'message' => 'Nội dung đã cập nhật',
            'type' => 'system_notice',
            'is_read' => 1,
        ])->assertRedirect('/admin/notification');
        $this->assertEquals(1, (int)$newNotif->fresh()->is_read);

        $this->actingAs($superAdmin, 'admin')->post("/admin/notification/delete/{$newNotif->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('user_notifications', ['id' => $newNotif->id]);

        // B17. CRUD Đơn đặt phòng từ Admin (BookingManagerController): Tạo mới -> Chặn xóa khi đang confirmed -> Chuyển trạng thái -> Xóa khi đã hủy
        $admCi = Carbon::today()->addDays(90)->format('Y-m-d');
        $admCo = Carbon::today()->addDays(92)->format('Y-m-d');
        $this->actingAs($superAdmin, 'admin')->post('/admin/booking', [
            'room_id' => 1,
            'guest_id' => 1,
            'name' => 'Khách Đặt Tại Quầy Admin',
            'email' => 'admin_booked@example.com',
            'phone' => '0977123456',
            'check_in_date' => $admCi,
            'check_out_date' => $admCo,
            'room_number' => 1,
            'adult_number' => 2,
            'status' => 'confirmed',
            'payment_id' => 1,
            'payment_status' => 'unpaid',
        ])->assertRedirect();
        $admBooking = BookingModel::where('email', 'admin_booked@example.com')->firstOrFail();

        // Chặn xóa đơn đang ở trạng thái confirmed
        $this->actingAs($superAdmin, 'admin')->post("/admin/booking/delete/{$admBooking->id}")->assertSessionHas('error');

        // Chuyển trạng thái sang cancelled rồi xóa thành công
        $this->actingAs($superAdmin, 'admin')->post("/admin/booking/status/{$admBooking->id}", [
            'status' => 'cancelled',
            'admin_note' => 'Khách báo hủy qua điện thoại',
        ])->assertRedirect();
        $this->assertEquals('cancelled', $admBooking->fresh()->status);

        $this->actingAs($superAdmin, 'admin')->post("/admin/booking/delete/{$admBooking->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('booking', ['id' => $admBooking->id]);
    }
}
