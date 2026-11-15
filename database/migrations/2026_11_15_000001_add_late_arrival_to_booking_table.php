<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLateArrivalToBookingTable extends Migration
{
    /**
     * Nghiệp vụ Check-in muộn (Late Arrival) & phí vắng mặt (No-Show):
     * - Khách gửi yêu cầu check-in muộn kèm ngày dự kiến đến, quản trị viên xác nhận hoặc từ chối.
     * - Đơn giữ nguyên ngày nhận/trả phòng: các đêm từ ngày nhận phòng đến ngày dự kiến đến là "đêm giữ phòng" và vẫn tính 100% giá.
     * - Ghi nhận phí No-Show khi khách không đến.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('booking', function (Blueprint $table) {
            if (!Schema::hasColumn('booking', 'late_arrival_status')) {
                // null | requested | confirmed | rejected
                $table->string('late_arrival_status', 20)->nullable();
            }
            if (!Schema::hasColumn('booking', 'expected_arrival_date')) {
                $table->date('expected_arrival_date')->nullable();
            }
            if (!Schema::hasColumn('booking', 'late_arrival_note')) {
                $table->string('late_arrival_note', 500)->nullable();
            }
            if (!Schema::hasColumn('booking', 'late_arrival_requested_at')) {
                $table->timestamp('late_arrival_requested_at')->nullable();
            }
            if (!Schema::hasColumn('booking', 'late_arrival_confirmed_at')) {
                $table->timestamp('late_arrival_confirmed_at')->nullable();
            }
            if (!Schema::hasColumn('booking', 'late_arrival_confirmed_by')) {
                $table->unsignedInteger('late_arrival_confirmed_by')->nullable();
            }
            if (!Schema::hasColumn('booking', 'no_show_fee')) {
                $table->decimal('no_show_fee', 15, 2)->nullable();
            }
        });
    }

    /**
     * @return void
     */
    public function down()
    {
        $columns = array_values(array_filter([
            'late_arrival_status',
            'expected_arrival_date',
            'late_arrival_note',
            'late_arrival_requested_at',
            'late_arrival_confirmed_at',
            'late_arrival_confirmed_by',
            'no_show_fee',
        ], function ($col) {
            return Schema::hasColumn('booking', $col);
        }));

        if (!empty($columns)) {
            Schema::table('booking', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
}
