<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpgradeHotelManagementSchema extends Migration
{
    /**
     * Nâng cấp toàn bộ 16 bảng cơ sở dữ liệu để tương thích 100% với cả
     * các migration gốc năm 2021 lẫn hệ thống Eloquent Model, Repository, Controller nâng cao.
     * Không xóa bất kỳ bảng hoặc cột cũ nào.
     *
     * @return void
     */
    public function up()
    {
        // 1. Nâng cấp bảng admins
        Schema::table('admins', function (Blueprint $table) {
            if (!Schema::hasColumn('admins', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('admins', 'full_name')) {
                $table->string('full_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('admins', 'birth_year')) {
                $table->integer('birth_year')->nullable()->after('password');
            }
            if (!Schema::hasColumn('admins', 'address')) {
                $table->string('address')->nullable()->after('birth_year');
            }
            if (!Schema::hasColumn('admins', 'phone_number')) {
                $table->string('phone_number', 50)->nullable()->after('address');
            }
            if (!Schema::hasColumn('admins', 'country_id')) {
                $table->unsignedInteger('country_id')->nullable()->default(1)->after('phone_number');
            }
            if (!Schema::hasColumn('admins', 'role')) {
                $table->string('role', 40)->default('staff')->after('email');
            }
            if (!Schema::hasColumn('admins', 'is_active')) {
                $table->tinyInteger('is_active')->default(1)->after('image');
            }
        });

        // 2. Nâng cấp bảng guests
        Schema::table('guests', function (Blueprint $table) {
            if (!Schema::hasColumn('guests', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('guests', 'full_name')) {
                $table->string('full_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('guests', 'birth_year')) {
                $table->integer('birth_year')->nullable()->after('password');
            }
            if (!Schema::hasColumn('guests', 'phone_number')) {
                $table->string('phone_number', 50)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('guests', 'country_id')) {
                $table->unsignedInteger('country_id')->nullable()->default(1)->after('address');
            }
            if (!Schema::hasColumn('guests', 'is_active')) {
                $table->tinyInteger('is_active')->default(1)->after('image');
            }
        });

        // 3. Nâng cấp bảng countries
        Schema::table('countries', function (Blueprint $table) {
            if (!Schema::hasColumn('countries', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('countries', 'code')) {
                $table->string('code', 15)->nullable()->after('name');
            }
            if (!Schema::hasColumn('countries', 'country_code')) {
                $table->string('country_code', 15)->nullable()->after('country_name');
            }
            if (!Schema::hasColumn('countries', 'image')) {
                $table->string('image')->nullable()->after('country_code');
            }
            if (!Schema::hasColumn('countries', 'description')) {
                $table->text('description')->nullable()->after('image');
            }
            if (!Schema::hasColumn('countries', 'is_active')) {
                $table->tinyInteger('is_active')->default(1)->after('description');
            }
        });

        // 4. Nâng cấp bảng provinces
        Schema::table('provinces', function (Blueprint $table) {
            if (!Schema::hasColumn('provinces', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('provinces', 'image')) {
                $table->string('image')->nullable()->after('province_name');
            }
            if (!Schema::hasColumn('provinces', 'description')) {
                $table->text('description')->nullable()->after('province_image');
            }
            if (!Schema::hasColumn('provinces', 'is_active')) {
                $table->tinyInteger('is_active')->default(1)->after('description');
            }
        });

        // 5. Nâng cấp bảng categories
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('categories', 'image')) {
                $table->string('image')->nullable()->after('category_name');
            }
            if (!Schema::hasColumn('categories', 'description')) {
                $table->text('description')->nullable()->after('category_image');
            }
            if (!Schema::hasColumn('categories', 'is_active')) {
                $table->tinyInteger('is_active')->default(1)->after('description');
            }
        });

        // 6. Nâng cấp bảng hotels
        Schema::table('hotels', function (Blueprint $table) {
            if (!Schema::hasColumn('hotels', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('hotels', 'address')) {
                $table->string('address')->nullable()->after('hotel_name');
            }
            if (!Schema::hasColumn('hotels', 'phone')) {
                $table->string('phone', 50)->nullable()->after('hotel_phone');
            }
            if (!Schema::hasColumn('hotels', 'email')) {
                $table->string('email')->nullable()->after('hotel_email');
            }
            if (!Schema::hasColumn('hotels', 'website')) {
                $table->string('website')->nullable()->after('hotel_website');
            }
            if (!Schema::hasColumn('hotels', 'image')) {
                $table->string('image')->nullable()->after('hotel_image');
            }
            if (!Schema::hasColumn('hotels', 'price')) {
                $table->bigInteger('price')->default(0)->after('image');
            }
            if (!Schema::hasColumn('hotels', 'status')) {
                $table->integer('status')->default(1)->after('price');
            }
            if (!Schema::hasColumn('hotels', 'hotel_address')) {
                $table->string('hotel_address')->nullable()->after('hotel_name');
            }
            if (!Schema::hasColumn('hotels', 'star_level')) {
                $table->tinyInteger('star_level')->default(5)->after('category_id');
            }
        });

        // 7. Nâng cấp bảng room_types
        Schema::table('room_types', function (Blueprint $table) {
            if (!Schema::hasColumn('room_types', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('room_types', 'code')) {
                $table->string('code', 30)->nullable()->after('name');
            }
            if (!Schema::hasColumn('room_types', 'base_price')) {
                $table->bigInteger('base_price')->default(0)->after('room_price');
            }
            if (!Schema::hasColumn('room_types', 'default_capacity')) {
                $table->integer('default_capacity')->default(2)->after('base_price');
            }
            if (!Schema::hasColumn('room_types', 'default_area')) {
                $table->integer('default_area')->default(28)->after('default_capacity');
            }
            if (!Schema::hasColumn('room_types', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
            if (!Schema::hasColumn('room_types', 'status')) {
                $table->integer('status')->default(1)->after('description');
            }
            if (!Schema::hasColumn('room_types', 'area')) {
                $table->integer('area')->default(28)->after('person_number');
            }
            if (!Schema::hasColumn('room_types', 'bed_type')) {
                $table->string('bed_type', 120)->default('1 Giường Đôi Lớn (King)')->after('area');
            }
            if (!Schema::hasColumn('room_types', 'is_active')) {
                $table->tinyInteger('is_active')->default(1)->after('description');
            }
        });

        // 8. Nâng cấp bảng facility
        Schema::table('facility', function (Blueprint $table) {
            if (!Schema::hasColumn('facility', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('facility', 'icon')) {
                $table->string('icon', 80)->default('fas fa-check-circle')->after('facility');
            }
            if (!Schema::hasColumn('facility', 'description')) {
                $table->string('description')->nullable()->after('icon');
            }
            if (!Schema::hasColumn('facility', 'is_active')) {
                $table->tinyInteger('is_active')->default(1)->after('description');
            }
        });

        // 9. Nâng cấp bảng room
        Schema::table('room', function (Blueprint $table) {
            if (!Schema::hasColumn('room', 'room_code')) {
                $table->string('room_code', 50)->nullable()->index()->after('room_type_id');
            }
            if (!Schema::hasColumn('room', 'name')) {
                $table->string('name')->nullable()->after('room_code');
            }
            if (!Schema::hasColumn('room', 'room_name')) {
                $table->string('room_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('room', 'price')) {
                $table->bigInteger('price')->default(0)->after('room_price');
            }
            if (!Schema::hasColumn('room', 'sale_price')) {
                $table->bigInteger('sale_price')->default(0)->after('price');
            }
            if (!Schema::hasColumn('room', 'quantity')) {
                $table->integer('quantity')->default(1)->after('sale_price');
            }
            if (!Schema::hasColumn('room', 'status')) {
                $table->string('status', 30)->default('available')->index()->after('quantity');
            }
            if (!Schema::hasColumn('room', 'availability_status')) {
                $table->string('availability_status', 30)->default('available')->index()->after('status');
            }
            if (!Schema::hasColumn('room', 'area')) {
                $table->integer('area')->default(32)->after('room_price');
            }
            if (!Schema::hasColumn('room', 'capacity')) {
                $table->integer('capacity')->default(2)->after('area');
            }
            if (!Schema::hasColumn('room', 'number_people')) {
                $table->integer('number_people')->default(2)->after('capacity');
            }
            if (!Schema::hasColumn('room', 'max_children')) {
                $table->integer('max_children')->default(1)->after('number_people');
            }
            if (!Schema::hasColumn('room', 'image')) {
                $table->string('image')->nullable()->after('room_images');
            }
            if (!Schema::hasColumn('room', 'gallery_images')) {
                $table->text('gallery_images')->nullable()->after('image');
            }
            if (!Schema::hasColumn('room', 'images')) {
                $table->text('images')->nullable()->after('gallery_images');
            }
            if (!Schema::hasColumn('room', 'thumbnail')) {
                $table->string('thumbnail')->nullable()->after('images');
            }
            if (!Schema::hasColumn('room', 'description')) {
                $table->text('description')->nullable()->after('thumbnail');
            }
        });

        // 10. Nâng cấp bảng room_facilities
        Schema::table('room_facilities', function (Blueprint $table) {
            if (!Schema::hasColumn('room_facilities', 'facility_id')) {
                $table->unsignedInteger('facility_id')->nullable()->index()->after('room_id');
                $table->foreign('facility_id', 'room_facilities_facility_id_foreign')
                    ->references('id')->on('facility')->onDelete('cascade');
            }
            if (!Schema::hasColumn('room_facilities', 'facilities_json')) {
                $table->text('facilities_json')->nullable()->after('room_facility_id');
            }
        });

        // 11. Nâng cấp bảng payment
        Schema::table('payment', function (Blueprint $table) {
            if (!Schema::hasColumn('payment', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('payment', 'code')) {
                $table->string('code', 50)->nullable()->after('name');
            }
            if (!Schema::hasColumn('payment', 'payment_code')) {
                $table->string('payment_code', 50)->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('payment', 'description')) {
                $table->string('description')->nullable()->after('payment_code');
            }
            if (!Schema::hasColumn('payment', 'is_active')) {
                $table->tinyInteger('is_active')->default(1)->after('description');
            }
        });

        // 12. Tạo bảng coupons (Mã giảm giá)
        if (!Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->increments('id');
                $table->string('code', 50)->unique();
                $table->string('name')->nullable();
                $table->string('title')->nullable();
                $table->string('discount_type', 20)->default('percent'); // percent | fixed
                $table->bigInteger('discount_value')->default(0);
                $table->bigInteger('min_order_amount')->default(0);
                $table->bigInteger('max_discount_amount')->nullable();
                $table->integer('usage_limit')->default(100);
                $table->integer('used_count')->default(0);
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->text('description')->nullable();
                $table->tinyInteger('is_active')->default(1);
                $table->timestamps();
            });
        }

        // 13. Nâng cấp bảng booking
        Schema::table('booking', function (Blueprint $table) {
            if (!Schema::hasColumn('booking', 'booking_code')) {
                $table->string('booking_code', 50)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('booking', 'hotel_id')) {
                $table->unsignedInteger('hotel_id')->nullable()->after('guest_id');
                $table->foreign('hotel_id', 'booking_hotel_id_foreign')
                    ->references('id')->on('hotels')->onDelete('set null');
            }
            if (!Schema::hasColumn('booking', 'quantity')) {
                $table->integer('quantity')->default(1)->after('room_id');
            }
            if (!Schema::hasColumn('booking', 'room_number')) {
                $table->integer('room_number')->default(1)->after('quantity');
            }
            if (!Schema::hasColumn('booking', 'adults')) {
                $table->integer('adults')->default(2)->after('room_number');
            }
            if (!Schema::hasColumn('booking', 'adult_number')) {
                $table->integer('adult_number')->default(2)->after('adults');
            }
            if (!Schema::hasColumn('booking', 'children')) {
                $table->integer('children')->default(0)->after('adult_number');
            }
            if (!Schema::hasColumn('booking', 'children_number')) {
                $table->integer('children_number')->default(0)->after('children');
            }
            if (!Schema::hasColumn('booking', 'total_nights')) {
                $table->integer('total_nights')->default(1)->after('children_number');
            }
            if (!Schema::hasColumn('booking', 'nights')) {
                $table->integer('nights')->default(1)->after('total_nights');
            }
            if (!Schema::hasColumn('booking', 'phone')) {
                $table->string('phone', 30)->nullable()->after('email');
            }
            if (!Schema::hasColumn('booking', 'phone_number')) {
                $table->string('phone_number', 50)->nullable()->default('')->after('phone');
            }
            if (!Schema::hasColumn('booking', 'address')) {
                $table->string('address')->nullable()->default('')->after('phone_number');
            }
            if (!Schema::hasColumn('booking', 'guests_count')) {
                $table->integer('guests_count')->default(2)->after('number_room');
            }
            if (!Schema::hasColumn('booking', 'nights_count')) {
                $table->integer('nights_count')->default(1)->after('guests_count');
            }
            if (!Schema::hasColumn('booking', 'room_price_per_night')) {
                $table->bigInteger('room_price_per_night')->default(0)->after('nights_count');
            }
            if (!Schema::hasColumn('booking', 'subtotal_price')) {
                $table->bigInteger('subtotal_price')->default(0)->after('room_price_per_night');
            }
            if (!Schema::hasColumn('booking', 'discount_amount')) {
                $table->bigInteger('discount_amount')->default(0)->after('subtotal_price');
            }
            if (!Schema::hasColumn('booking', 'coupon_id')) {
                $table->unsignedInteger('coupon_id')->nullable()->after('discount_amount');
                $table->foreign('coupon_id')->references('id')->on('coupons')->onDelete('set null');
            }
            if (!Schema::hasColumn('booking', 'coupon_code')) {
                $table->string('coupon_code', 50)->nullable()->after('coupon_id');
            }
            if (!Schema::hasColumn('booking', 'status')) {
                $table->string('status', 30)->default('pending')->index()->after('is_payment');
            }
            if (!Schema::hasColumn('booking', 'booking_status')) {
                // pending | confirmed | checked_in | checked_out | cancelled
                $table->string('booking_status', 30)->default('pending')->index()->after('status');
            }
            if (!Schema::hasColumn('booking', 'payment_status')) {
                // unpaid | paid | refunded | failed
                $table->string('payment_status', 30)->default('unpaid')->index()->after('booking_status');
            }
            if (!Schema::hasColumn('booking', 'payment_reference')) {
                $table->string('payment_reference', 100)->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('booking', 'transaction_ref')) {
                $table->string('transaction_ref', 100)->nullable()->after('payment_reference');
            }
            if (!Schema::hasColumn('booking', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('transaction_ref');
            }
            if (!Schema::hasColumn('booking', 'message')) {
                $table->text('message')->nullable()->after('booking_note');
            }
            if (!Schema::hasColumn('booking', 'note')) {
                $table->text('note')->nullable()->after('message');
            }
            if (!Schema::hasColumn('booking', 'admin_note')) {
                $table->text('admin_note')->nullable()->after('note');
            }
            if (!Schema::hasColumn('booking', 'cancel_reason')) {
                $table->string('cancel_reason')->nullable()->after('admin_note');
            }
            if (!Schema::hasColumn('booking', 'confirmed_at')) {
                $table->timestamp('confirmed_at')->nullable()->after('cancel_reason');
            }
            if (!Schema::hasColumn('booking', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable()->after('confirmed_at');
            }
            if (!Schema::hasColumn('booking', 'checked_in_at')) {
                $table->timestamp('checked_in_at')->nullable()->after('cancelled_at');
            }
            if (!Schema::hasColumn('booking', 'checked_out_at')) {
                $table->timestamp('checked_out_at')->nullable()->after('checked_in_at');
            }

            $table->index(['room_id', 'status', 'check_in_date', 'check_out_date'], 'idx_booking_overlap_lookup');
        });

        // 14. Nâng cấp bảng star_rating
        Schema::table('star_rating', function (Blueprint $table) {
            if (!Schema::hasColumn('star_rating', 'hotel_id')) {
                $table->unsignedInteger('hotel_id')->nullable()->index()->after('guest_id');
                $table->foreign('hotel_id', 'star_rating_hotel_id_foreign')
                    ->references('id')->on('hotels')->onDelete('set null');
            }
            if (!Schema::hasColumn('star_rating', 'room_id')) {
                $table->unsignedInteger('room_id')->nullable()->index()->after('booking_id');
                $table->foreign('room_id', 'star_rating_room_id_foreign')
                    ->references('id')->on('room')->onDelete('set null');
            }
            $table->unique('booking_id', 'star_rating_booking_id_unique');
            if (!Schema::hasColumn('star_rating', 'rating')) {
                $table->integer('rating')->default(5)->after('level');
            }
            if (!Schema::hasColumn('star_rating', 'comment')) {
                $table->text('comment')->nullable()->after('description');
            }
            if (!Schema::hasColumn('star_rating', 'status')) {
                $table->string('status', 30)->default('approved')->index()->after('comment');
            }
            if (!Schema::hasColumn('star_rating', 'is_approved')) {
                $table->tinyInteger('is_approved')->default(1)->after('status');
            }
            if (!Schema::hasColumn('star_rating', 'admin_reply')) {
                $table->text('admin_reply')->nullable()->after('is_approved');
            }
        });

        // Cho phép các cột cũ có giá trị mặc định / NULL để tương thích hoàn toàn khi thêm mới qua Eloquent Model
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `admins` MODIFY `user_name` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `guests` MODIFY `user_name` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `countries` MODIFY `country_name` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `provinces` MODIFY `country_id` INT UNSIGNED NULL DEFAULT 1");
            DB::statement("ALTER TABLE `provinces` MODIFY `province_name` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `provinces` MODIFY `province_image` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `categories` MODIFY `category_name` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `categories` MODIFY `category_image` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `hotels` MODIFY `hotel_name` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `hotels` MODIFY `hotel_phone` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `hotels` MODIFY `hotel_email` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `hotels` MODIFY `hotel_image` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `room_types` MODIFY `room_type` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `room_types` MODIFY `room_price` BIGINT NOT NULL DEFAULT 0");
            DB::statement("ALTER TABLE `facility` MODIFY `facility` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `room` MODIFY `room_number` INT NOT NULL DEFAULT 1");
            DB::statement("ALTER TABLE `room` MODIFY `room_price` BIGINT NOT NULL DEFAULT 0");
            DB::statement("ALTER TABLE `room` MODIFY `room_images` TEXT NULL");
            DB::statement("ALTER TABLE `room_facilities` MODIFY `room_facility_id` INT UNSIGNED NULL");
            DB::statement("ALTER TABLE `room_facilities` MODIFY `description` VARCHAR(255) NULL");
            DB::statement("ALTER TABLE `payment` MODIFY `payment_method` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `booking` MODIFY `booking_date` DATETIME NULL DEFAULT CURRENT_TIMESTAMP");
            DB::statement("ALTER TABLE `booking` MODIFY `number_room` INT NOT NULL DEFAULT 1");
            DB::statement("ALTER TABLE `booking` MODIFY `is_payment` INT NOT NULL DEFAULT 0");
            DB::statement("ALTER TABLE `booking` MODIFY `total_price` BIGINT NOT NULL DEFAULT 0");
            DB::statement("ALTER TABLE `booking` MODIFY `address` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `booking` MODIFY `phone_number` VARCHAR(255) NULL DEFAULT ''");
            DB::statement("ALTER TABLE `star_rating` MODIFY `booking_id` INT UNSIGNED NULL");
            DB::statement("ALTER TABLE `star_rating` MODIFY `level` INT NOT NULL DEFAULT 5");
        }

        // 15. Tạo bảng booking_status_histories (Lịch sử trạng thái đặt phòng & Log quản trị)
        if (!Schema::hasTable('booking_status_histories')) {
            Schema::create('booking_status_histories', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('booking_id');
                $table->string('from_status', 30)->nullable();
                $table->string('to_status', 30);
                $table->string('changed_by_type', 30)->default('system'); // admin | guest | system
                $table->unsignedInteger('changed_by_id')->nullable();
                $table->string('changed_by_name', 120)->nullable();
                $table->text('note')->nullable();
                $table->foreign('booking_id')->references('id')->on('booking')->onDelete('cascade');
                $table->timestamps();
            });
        }

        // 16. Tạo bảng user_notifications (Thông báo tự động cho khách hàng)
        if (!Schema::hasTable('user_notifications')) {
            Schema::create('user_notifications', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('guest_id')->nullable();
                $table->unsignedInteger('booking_id')->nullable();
                $table->string('title');
                $table->text('message');
                $table->string('type', 40)->default('booking_created');
                $table->tinyInteger('is_read')->default(0);
                $table->foreign('guest_id')->references('id')->on('guests')->onDelete('cascade');
                $table->foreign('booking_id')->references('id')->on('booking')->onDelete('set null');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_notifications');
        Schema::dropIfExists('booking_status_histories');
        if (Schema::hasTable('booking') && Schema::hasColumn('booking', 'coupon_id')) {
            Schema::table('booking', function (Blueprint $table) {
                $table->dropForeign(['coupon_id']);
            });
        }
        Schema::dropIfExists('coupons');
    }
}
