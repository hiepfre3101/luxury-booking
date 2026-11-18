<?php

namespace Tests\Feature;

use App\Models\Admin\AdminModel;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\GuestModel;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

/**
 * Kiểm tra phân quyền theo vai trò quản trị: staff / manager / super_admin.
 */
class AdminRoleAuthorizationTest extends TestCase
{
    protected static $migrated = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (!self::$migrated) {
            Artisan::call('migrate:fresh', ['--seed' => true]);
            self::$migrated = true;
        }
    }

    protected function loginAs(string $email): self
    {
        return $this->actingAs(AdminModel::where('email', $email)->firstOrFail(), 'admin');
    }

    public function test_staff_dashboard_shows_operations_but_hides_revenue()
    {
        $response = $this->loginAs('staff@gmail.com')->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Nhận / Trả Phòng Hôm Nay');
        $response->assertSee('Công Suất Phòng (Occupancy - OCC)');
        $response->assertDontSee('Doanh Thu Đủ Điều Kiện');
        $response->assertDontSee('RevPAR');
        $response->assertDontSee('monthlyRevenueChart');
        $response->assertDontSee(route('admin.report.export', ['type' => 'revenue']), false);
        $response->assertDontSee(route('admin.staff'), false);
    }

    public function test_manager_and_super_admin_dashboard_show_revenue()
    {
        foreach (['quanly@gmail.com', 'admin@gmail.com'] as $email) {
            $response = $this->loginAs($email)->get('/admin');

            $response->assertStatus(200);
            $response->assertSee('Doanh Thu Đủ Điều Kiện');
            $response->assertSee('RevPAR');
            $response->assertSee('monthlyRevenueChart');
        }
    }

    public function test_staff_cannot_export_revenue_report()
    {
        $this->loginAs('staff@gmail.com')
            ->get('/admin/reports/export?type=revenue')
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->loginAs('staff@gmail.com')
            ->getJson('/admin/reports/export?type=revenue')
            ->assertStatus(403);

        $this->loginAs('quanly@gmail.com')
            ->get('/admin/reports/export?type=revenue')
            ->assertStatus(200);
    }

    public function test_staff_cannot_delete_booking()
    {
        $booking = BookingModel::firstOrFail();

        $this->loginAs('staff@gmail.com')
            ->post("/admin/booking/delete/{$booking->id}")
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertNotNull(BookingModel::find($booking->id));
    }

    public function test_staff_cannot_delete_or_export_guests()
    {
        $guest = GuestModel::firstOrFail();

        $this->loginAs('staff@gmail.com')
            ->post("/admin/guest/delete/{$guest->id}")
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertNotNull(GuestModel::find($guest->id));

        $this->loginAs('staff@gmail.com')
            ->get('/admin/guest/export')
            ->assertRedirect()
            ->assertSessionHas('error');

        // Nhân viên vẫn xem được danh sách khách hàng, nhưng không thấy nút Xuất Excel
        $this->loginAs('staff@gmail.com')
            ->get('/admin/guest')
            ->assertStatus(200)
            ->assertDontSee(route('admin.guest.export'), false);
    }

    public function test_only_super_admin_manages_admin_accounts()
    {
        foreach (['staff@gmail.com', 'quanly@gmail.com'] as $email) {
            $this->loginAs($email)
                ->get('/admin/staff')
                ->assertRedirect()
                ->assertSessionHas('error');
        }

        $this->loginAs('admin@gmail.com')
            ->get('/admin/staff')
            ->assertStatus(200);
    }

    public function test_staff_keeps_front_desk_operations()
    {
        foreach (['/admin/booking', '/admin/booking/create', '/admin/room/detail', '/admin/guest', '/admin/room/list'] as $url) {
            $this->loginAs('staff@gmail.com')->get($url)->assertStatus(200);
        }
    }
}
