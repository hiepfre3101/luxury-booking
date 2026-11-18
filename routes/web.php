<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Hệ Thống Đặt Phòng Khách Sạn Luxury Booking
|--------------------------------------------------------------------------
*/

Route::group(['prefix' => 'laravel-filemanager'], function () {
    if (class_exists(\UniSharp\LaravelFilemanager\Lfm::class)) {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    }
});

/**
 * KHU VỰC KHÁCH HÀNG (FRONTEND)
 */
Route::get('/', 'FrontEnd\HomePageController@index')->name('home');
Route::get('/homepage', 'FrontEnd\HomePageController@index')->name('homepage.index');

// Xác thực tài khoản khách hàng
Route::get('login', 'Auth\Frontend\LoginController@login')->name('login');
Route::get('user/login', 'Auth\Frontend\LoginController@login')->name('user.login');
Route::post('login', 'Auth\Frontend\LoginController@store')->name('login.store');
Route::post('user/login', 'Auth\Frontend\LoginController@store')->name('user.login.submit');
Route::get('register', 'Auth\Frontend\RegisterController@create')->name('register');
Route::get('user/register', 'Auth\Frontend\RegisterController@create')->name('user.register');
Route::get('register/create', 'Auth\Frontend\RegisterController@create')->name('register.create');
Route::post('register', 'Auth\Frontend\RegisterController@store')->name('register.store');
Route::post('user/register', 'Auth\Frontend\RegisterController@store')->name('user.register.submit');
Route::match(['get', 'post'], 'logout', 'Auth\Frontend\LoginController@logout')->name('logout');
Route::match(['get', 'post'], 'user/logout', 'Auth\Frontend\LoginController@logout')->name('user.logout');

Route::get('forgot-password', 'Auth\Frontend\ForgotPasswordController@getEmail')->name('forgot_password.getEmail');
Route::get('user/forgot-password', 'Auth\Frontend\ForgotPasswordController@getEmail')->name('user.forgot');
Route::post('forgot-password/send', 'Auth\Frontend\ForgotPasswordController@sendEmail')->name('forgot_password.sendEmail');
Route::post('user/forgot-password/send', 'Auth\Frontend\ForgotPasswordController@sendEmail')->name('user.send.mail');
Route::get('forgot-password/token={token}', 'Auth\Frontend\ForgotPasswordController@getReset')->name('forgot_password');
Route::post('forgot-password/update/{token}', 'Auth\Frontend\ForgotPasswordController@resetPassword')->name('forgot_password.update');
Route::post('user/forgot-password/update/{token}', 'Auth\Frontend\ForgotPasswordController@resetPassword')->name('user.set_password');

Route::get('auth/{provider}', 'Auth\Frontend\LoginController@redirectToProvider')->name('provider');
Route::get('auth/{provider}/callback', 'Auth\Frontend\LoginController@handleProviderCallback')->name('provider.callback');

// Tìm kiếm & lọc phòng thông minh
Route::get('search', 'FrontEnd\SearchController@search')->name('search');
Route::get('search-rooms', 'FrontEnd\SearchController@search')->name('search.index');
Route::get('rooms', 'FrontEnd\SearchController@search')->name('rooms.search');
Route::get('search/country/{id}', 'FrontEnd\SearchController@searchByCountry')->where('id', '[0-9]+')->name('search.country');
Route::get('search/province/{id}', 'FrontEnd\SearchController@searchByProvince')->where('id', '[0-9]+')->name('search.province');
Route::get('search/category/{id}', 'FrontEnd\SearchController@searchByCategory')->where('id', '[0-9]+')->name('search.category');

// Chi tiết khách sạn & Chi tiết phòng (Tách riêng trang Chi tiết phòng và trang Form Đặt phòng)
Route::get('hotel', 'FrontEnd\HotelController@hotel')->name('hotel');
Route::get('hotel/{id}', 'FrontEnd\HotelController@hotel')->where('id', '[0-9]+')->name('hotel.detail');
Route::get('hotels/{id}', 'FrontEnd\HotelController@hotel')->where('id', '[0-9]+')->name('hotel.index');
Route::get('room/{id}', 'FrontEnd\HotelController@roomDetail')->where('id', '[0-9]+')->name('room.detail');
Route::get('room/{id}/booking', 'FrontEnd\HotelController@roomBooking')->where('id', '[0-9]+')->name('room.booking');

// Quy trình đặt phòng & tính giá / mã giảm giá / tra cứu đơn đặt phòng
Route::get('booking/lookup', 'FrontEnd\BookingManagerController@lookup')->name('booking.lookup');
Route::post('booking/lookup/cancel', 'FrontEnd\BookingManagerController@cancelByLookup')->name('booking.lookup.cancel');
Route::match(['get', 'post'], 'booking', 'FrontEnd\HotelController@booking')->name('booking');
Route::match(['get', 'post'], 'booking/checkout', 'FrontEnd\HotelController@booking')->name('booking.index');
Route::post('booking/store', 'FrontEnd\BookingController@store')->name('booking.store');
Route::post('booking/store-single', 'FrontEnd\BookingController@store')->name('booking.store.single');
Route::get('booking/preview-pricing', 'FrontEnd\BookingController@previewPricing')->name('booking.preview_pricing');
Route::get('booking/preview-price', 'FrontEnd\BookingController@previewPricing')->name('booking.preview.pricing');
Route::post('booking/{id}/special-request', 'FrontEnd\BookingController@addSpecialRequest')->where('id', '[0-9]+')->name('booking.special_request');

// Thanh toán Sandbox & Kết quả đặt phòng & Cổng thanh toán IPN Webhook
Route::get('payment-vnpay', 'PaymentController@create')->name('payment-vnpay');
Route::get('payment/sandbox/{id?}', 'PaymentController@sandbox')->name('payment.sandbox');
Route::post('payment/sandbox/process/{id?}', 'PaymentController@processSandbox')->name('payment.sandbox.process');
Route::get('return-vnpay', 'PaymentController@returnUrl')->name('return-vnpay');
Route::match(['get', 'post'], 'payment/vnpay/ipn', 'PaymentController@vnpayIpn')->name('payment.vnpay.ipn');
Route::get('payment', 'PaymentController@payment')->name('payment');
Route::post('payment', 'FrontEnd\BookingController@store')->name('payment.index');

// Khu vực cá nhân của khách hàng đã đăng nhập
Route::group(['middleware' => 'auth'], function () {
    Route::get('profile/edit/{id?}', 'FrontEnd\GuestManagerController@edit')->where('id', '[0-9]+')->name('profile.edit');
    Route::get('user-edit/{id?}', 'FrontEnd\GuestManagerController@edit')->where('id', '[0-9]+')->name('user.edit');
    Route::match(['post', 'put'], 'profile/update/{id?}', 'FrontEnd\GuestManagerController@update')->where('id', '[0-9]+')->name('profile.update');
    Route::match(['post', 'put'], 'user-update/{id?}', 'FrontEnd\GuestManagerController@update')->where('id', '[0-9]+')->name('user.update');
    Route::post('profile/notifications/read/{id?}', 'FrontEnd\GuestManagerController@markNotificationsRead')->name('profile.notifications.read');
    Route::post('user/notifications/read/{id?}', 'FrontEnd\GuestManagerController@markNotificationsRead')->name('user.notifications.read');
    Route::get('profile/{id?}', 'FrontEnd\GuestManagerController@show')->where('id', '[0-9]+')->name('profile');
    Route::get('user/{id?}', 'FrontEnd\GuestManagerController@show')->where('id', '[0-9]+')->name('user');

    Route::get('change-password', 'FrontEnd\GuestManagerController@editPassword')->name('change_password.edit');
    Route::get('user-change-password', 'FrontEnd\GuestManagerController@editPassword')->name('user.change.password');
    Route::match(['post', 'put'], 'change-password/update', 'FrontEnd\GuestManagerController@updatePassword')->name('change_password.update');
    Route::match(['post', 'put'], 'user-change-password/update', 'FrontEnd\GuestManagerController@updatePassword')->name('user.update.password');

    Route::get('booking/list', 'FrontEnd\BookingManagerController@getBooking')->name('booking.list');
    Route::get('booking/detail/{id}', 'FrontEnd\BookingManagerController@show')->where('id', '[0-9]+')->name('booking.detail.show');
    Route::get('booking-detail/{id}', 'FrontEnd\BookingManagerController@show')->where('id', '[0-9]+')->name('user.booking.detail');
    Route::get('user-booking/detail/{id}', 'FrontEnd\BookingManagerController@show')->where('id', '[0-9]+');
    Route::get('user-booking/{id?}', 'FrontEnd\BookingManagerController@getBooking')->where('id', '[0-9]+')->name('user.booking');
    Route::post('booking/cancel/{id}', 'FrontEnd\BookingManagerController@cancel')->where('id', '[0-9]+')->name('booking.cancel');
    Route::post('user-booking/{id}/cancel', 'FrontEnd\BookingManagerController@cancel')->where('id', '[0-9]+')->name('user.booking.cancel');

    Route::match(['get', 'post'], 'comment', 'FrontEnd\StarRatingController@comment')->name('comment');
    Route::post('rating', 'FrontEnd\StarRatingController@comment')->name('rating');
    Route::get('star-booking', 'FrontEnd\StarRatingController@index')->name('booking.star');
});

/**
 * KHU VỰC QUẢN TRỊ VIÊN (ADMIN PORTAL - SB ADMIN 2)
 */
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::get('login', 'Auth\Admin\LoginController@login')->name('auth.login');
    Route::get('sign-in', 'Auth\Admin\LoginController@login')->name('login');
    Route::post('login', 'Auth\Admin\LoginController@loginAdmin')->name('auth.loginAdmin');
    Route::match(['get', 'post'], 'logout', 'Auth\Admin\LoginController@logout')->name('auth.logout');
    Route::get('forgot-password', 'Auth\Admin\ForgotPasswordController@getEmail')->name('forgot_password.getEmail');
    Route::post('forgot-password/send', 'Auth\Admin\ForgotPasswordController@sendEmail')->name('forgot_password.sendEmail');
    Route::get('forgot-password/token={token}', 'Auth\Admin\ForgotPasswordController@getReset')->name('forgot_password');
    Route::post('forgot-password/update/{token}', 'Auth\Admin\ForgotPasswordController@resetPassword')->name('forgot_password.update');

    Route::group(['middleware' => 'auth:admin'], function () {
        // Tạo tài khoản quản trị nội bộ (chỉ dành cho Super Admin đã xác thực)
        Route::get('register', 'Auth\Admin\RegisterController@create')->name('register');
        Route::post('register', 'Auth\Admin\RegisterController@store')->name('register.store');

        // 1. Dashboard thống kê & Xuất báo cáo CSV/Excel
        Route::get('/', 'AdminController@index')->name('dashboard');
        Route::get('/homepage', 'AdminController@index')->name('homepage');
        Route::get('/dashboard', 'AdminController@index')->name('dashboard.index');
        Route::get('/reports/export', 'AdminController@exportReport')->middleware('role:manager')->name('report.export');

        // Hồ sơ quản trị viên
        Route::get('profile', 'Admin\AdminManagerController@show')->name('profile');
        Route::get('profile/edit', 'Admin\AdminManagerController@edit')->name('profile.edit');
        Route::post('profile/update', 'Admin\AdminManagerController@update')->name('profile.update');
        Route::get('change-password', 'Auth\Admin\ResetPasswordController@index')->name('change_password');
        Route::post('change-password/update', 'Auth\Admin\ResetPasswordController@update')->name('change_password.update');

        // 2. Bảng booking - Quản lý Đặt phòng
        Route::get('booking', 'Admin\BookingManagerController@index')->name('booking');
        Route::get('booking/create', 'Admin\BookingManagerController@create')->name('booking.create');
        Route::post('booking', 'Admin\BookingManagerController@store')->name('booking.store');
        Route::get('booking/show/{id}', 'Admin\BookingManagerController@show')->where('id', '[0-9]+')->name('booking.show');
        Route::get('booking/edit/{id}', 'Admin\BookingManagerController@edit')->where('id', '[0-9]+')->name('booking.edit');
        Route::post('booking/{id}', 'Admin\BookingManagerController@update')->where('id', '[0-9]+')->name('booking.update');
        Route::post('booking/status/{id}', 'Admin\BookingManagerController@updateStatus')->where('id', '[0-9]+')->name('booking.status');
        Route::post('booking/relocate/{id}', 'Admin\BookingManagerController@relocate')->where('id', '[0-9]+')->name('booking.relocate');
        Route::post('booking/late-arrival/{id}', 'Admin\BookingManagerController@reviewLateArrival')->where('id', '[0-9]+')->name('booking.late_arrival');
        // Xóa vĩnh viễn đơn: chỉ Quản lý trở lên (nhân viên hủy đơn qua đổi trạng thái để còn lưu lịch sử)
        Route::post('booking/delete/{id}', 'Admin\BookingManagerController@destroy')->where('id', '[0-9]+')->middleware('role:manager')->name('booking.destroy');

        // 3. Lịch đặt phòng trực quan (Day / Week / Month)
        Route::get('room/detail', 'Admin\RoomDetailController@index')->name('room.detail');
        Route::get('room/list_hotels', 'Admin\RoomDetailController@getHotels')->name('room.list_hotels');
        Route::get('room/calendar', 'Admin\RoomDetailController@getRooms')->name('room.calendar');

        // 4. Bảng room - Quản lý Phòng
        Route::get('room/list', 'Admin\RoomController@index')->name('room.list');
        Route::get('room/show/{id}', 'Admin\RoomController@show')->where('id', '[0-9]+')->name('room.show');
        Route::get('room/list_rooms', 'Admin\RoomController@getRoomInHotel')->name('room.list_rooms');
        Route::get('room/search', 'Admin\RoomController@search')->name('room.search');
        Route::get('room/create', 'Admin\RoomController@create')->name('room.create');
        Route::get('room/edit/{id}', 'Admin\RoomController@edit')->where('id', '[0-9]+')->name('room.edit');
        Route::get('room/export/{id}', 'Admin\RoomController@export')->name('room.export');
        Route::post('room', 'Admin\RoomController@store')->name('room.store');
        Route::post('room/{id}', 'Admin\RoomController@update')->where('id', '[0-9]+')->name('room.update');
        Route::post('room/delete/{id}', 'Admin\RoomController@destroy')->where('id', '[0-9]+')->name('room.destroy');
        Route::post('room/import', 'Admin\RoomController@import')->name('room.import');

        // 5. Bảng room_types - Quản lý Loại phòng
        Route::get('room/type', 'Admin\RoomTypeController@index')->name('room.type');
        Route::get('room-type', 'Admin\RoomTypeController@index')->name('room_type');
        Route::get('room-type/create', 'Admin\RoomTypeController@create')->name('room_type.create');
        Route::post('room-type', 'Admin\RoomTypeController@store')->name('room_type.store');
        Route::get('room-type/edit/{id}', 'Admin\RoomTypeController@edit')->where('id', '[0-9]+')->name('room_type.edit');
        Route::post('room-type/{id}', 'Admin\RoomTypeController@update')->where('id', '[0-9]+')->name('room_type.update');
        Route::post('room-type/delete/{id}', 'Admin\RoomTypeController@destroy')->where('id', '[0-9]+')->name('room_type.destroy');

        // 6. Bảng facility - Quản lý Tiện nghi
        Route::get('facility', 'Admin\FacilityController@index')->name('facility');
        Route::get('facility/create', 'Admin\FacilityController@create')->name('facility.create');
        Route::post('facility', 'Admin\FacilityController@store')->name('facility.store');
        Route::get('facility/edit/{id}', 'Admin\FacilityController@edit')->where('id', '[0-9]+')->name('facility.edit');
        Route::post('facility/{id}', 'Admin\FacilityController@update')->where('id', '[0-9]+')->name('facility.update');
        Route::post('facility/delete/{id}', 'Admin\FacilityController@destroy')->where('id', '[0-9]+')->name('facility.destroy');

        // 7. Bảng room_facilities - Quản lý Tiện nghi từng phòng
        Route::get('room/facility', 'Admin\RoomFacilityController@index')->name('room.facility');
        Route::get('room/facility/create', 'Admin\RoomFacilityController@create')->name('room.facility.create');
        Route::post('room/facility', 'Admin\RoomFacilityController@store')->name('room.facility.store');
        Route::get('room/facility/edit/{id}', 'Admin\RoomFacilityController@edit')->where('id', '[0-9]+')->name('room.facility.edit');
        Route::post('room/facility/update/{id}', 'Admin\RoomFacilityController@update')->where('id', '[0-9]+')->name('room.facility.update');
        Route::post('room/facility/delete/{id}', 'Admin\RoomFacilityController@destroy')->where('id', '[0-9]+')->name('room.facility.destroy');

        // 8. Bảng hotels - Quản lý Khách sạn
        Route::get('hotel', 'Admin\HotelController@index')->name('hotel');
        Route::get('hotel/list_provinces', 'Admin\HotelController@getProvinces')->name('hotel.list_provinces');
        Route::get('hotel/list_hotels', 'Admin\HotelController@getHotelInProvince')->name('hotel.list_hotels');
        Route::get('hotel/search', 'Admin\HotelController@search')->name('hotel.search');
        Route::get('hotel/create', 'Admin\HotelController@create')->name('hotel.create');
        Route::get('hotel/edit/{id}', 'Admin\HotelController@edit')->where('id', '[0-9]+')->name('hotel.edit');
        Route::get('hotel/export/{id}', 'Admin\HotelController@export')->name('hotel.export');
        Route::get('hotel/{id}/rooms', 'Admin\RoomController@getRooms')->where('id', '[0-9]+')->name('hotel.room');
        Route::post('hotel', 'Admin\HotelController@store')->name('hotel.store');
        Route::post('hotel/{id}', 'Admin\HotelController@update')->where('id', '[0-9]+')->name('hotel.update');
        Route::post('hotel/delete/{id}', 'Admin\HotelController@destroy')->where('id', '[0-9]+')->name('hotel.destroy');
        Route::post('hotel/import', 'Admin\HotelController@import')->name('hotel.import');

        // 9. Bảng categories - Quản lý Danh mục chỗ nghỉ
        Route::get('category', 'Admin\CategoryController@index')->name('category');
        Route::get('category/create', 'Admin\CategoryController@create')->name('category.create');
        Route::post('category', 'Admin\CategoryController@store')->name('category.store');
        Route::get('category/edit/{id}', 'Admin\CategoryController@edit')->where('id', '[0-9]+')->name('category.edit');
        Route::post('category/{id}', 'Admin\CategoryController@update')->where('id', '[0-9]+')->name('category.update');
        Route::post('category/delete/{id}', 'Admin\CategoryController@destroy')->where('id', '[0-9]+')->name('category.destroy');

        // 10. Bảng provinces - Quản lý Tỉnh/Thành phố
        Route::get('province', 'Admin\ProvinceController@index')->name('province');
        Route::get('province/search', 'Admin\ProvinceController@getProvinces')->name('province.search');
        Route::get('province/create', 'Admin\ProvinceController@create')->name('province.create');
        Route::get('province/edit/{id}', 'Admin\ProvinceController@edit')->where('id', '[0-9]+')->name('province.edit');
        Route::get('province/{id}/hotels', 'Admin\HotelController@getHotels')->where('id', '[0-9]+')->name('province.hotel');
        Route::post('province', 'Admin\ProvinceController@store')->name('province.store');
        Route::post('province/{id}', 'Admin\ProvinceController@update')->where('id', '[0-9]+')->name('province.update');
        Route::post('province/delete/{id}', 'Admin\ProvinceController@destroy')->where('id', '[0-9]+')->name('province.destroy');

        // 11. Bảng countries - Quản lý Quốc gia
        Route::get('country', 'Admin\CountryController@index')->name('country');
        Route::get('country/create', 'Admin\CountryController@create')->name('country.create');
        Route::get('country/edit/{id}', 'Admin\CountryController@edit')->where('id', '[0-9]+')->name('country.edit');
        Route::post('country', 'Admin\CountryController@store')->name('country.store');
        Route::post('country/{id}', 'Admin\CountryController@update')->where('id', '[0-9]+')->name('country.update');
        Route::post('country/delete/{id}', 'Admin\CountryController@destroy')->where('id', '[0-9]+')->name('country.destroy');

        // 12. Bảng guests - Quản lý Khách hàng
        Route::get('guest', 'Admin\GuestController@index')->name('guest');
        Route::get('guest/show/{id}', 'Admin\GuestController@show')->where('id', '[0-9]+')->name('guest.show');
        Route::get('guest/create', 'Admin\GuestController@create')->name('guest.create');
        Route::get('guest/edit/{id}', 'Admin\GuestController@edit')->where('id', '[0-9]+')->name('guest.edit');
        Route::get('guest/star-rating/{id}', 'Admin\GuestController@getStarRating')->where('id', '[0-9]+')->name('guest.star_rating');
        Route::post('guest', 'Admin\GuestController@store')->name('guest.store');
        Route::post('guest/{id}', 'Admin\GuestController@update')->where('id', '[0-9]+')->name('guest.update');
        Route::post('guest/toggle/{id}', 'Admin\GuestController@toggleStatus')->where('id', '[0-9]+')->name('guest.toggle');
        // Xuất / nhập hàng loạt và xóa tài khoản khách hàng: chỉ Quản lý trở lên
        Route::group(['middleware' => 'role:manager'], function () {
            Route::get('guest/export', 'Admin\GuestController@export')->name('guest.export');
            Route::post('guest/delete/{id}', 'Admin\GuestController@destroy')->where('id', '[0-9]+')->name('guest.destroy');
            Route::post('guest/import', 'Admin\GuestController@import')->name('guest.import');
        });

        // 13. Bảng admins - Quản lý Quản trị viên / Nhân sự: chỉ Super Admin
        Route::group(['middleware' => 'role:super_admin'], function () {
            Route::get('staff', 'Admin\StaffController@index')->name('staff');
            Route::get('staff/create', 'Admin\StaffController@create')->name('staff.create');
            Route::post('staff', 'Admin\StaffController@store')->name('staff.store');
            Route::get('staff/edit/{id}', 'Admin\StaffController@edit')->where('id', '[0-9]+')->name('staff.edit');
            Route::post('staff/{id}', 'Admin\StaffController@update')->where('id', '[0-9]+')->name('staff.update');
            Route::post('staff/delete/{id}', 'Admin\StaffController@destroy')->where('id', '[0-9]+')->name('staff.destroy');
        });

        // 14. Bảng star_rating - Quản lý Đánh giá phòng
        Route::get('star-rating', 'Admin\StarRatingController@index')->name('star_rating');
        Route::get('star-rating/create', 'Admin\StarRatingController@create')->name('star_rating.create');
        Route::post('star-rating', 'Admin\StarRatingController@store')->name('star_rating.store');
        Route::get('star-rating/edit/{id}', 'Admin\StarRatingController@edit')->where('id', '[0-9]+')->name('star_rating.edit');
        Route::post('star-rating/{id}', 'Admin\StarRatingController@update')->where('id', '[0-9]+')->name('star_rating.update');
        Route::post('star-rating/toggle/{id}', 'Admin\StarRatingController@toggleModeration')->where('id', '[0-9]+')->name('star_rating.toggle');
        Route::post('star-rating/delete/{id}', 'Admin\StarRatingController@destroy')->where('id', '[0-9]+')->name('star_rating.destroy');

        // 15. Bảng coupons - Quản lý Mã giảm giá
        Route::get('coupon', 'Admin\CouponController@index')->name('coupon');
        Route::get('coupon/create', 'Admin\CouponController@create')->name('coupon.create');
        Route::post('coupon', 'Admin\CouponController@store')->name('coupon.store');
        Route::get('coupon/edit/{id}', 'Admin\CouponController@edit')->where('id', '[0-9]+')->name('coupon.edit');
        Route::post('coupon/{id}', 'Admin\CouponController@update')->where('id', '[0-9]+')->name('coupon.update');
        Route::post('coupon/delete/{id}', 'Admin\CouponController@destroy')->where('id', '[0-9]+')->name('coupon.destroy');

        // 16. Bảng payment - Quản lý Phương thức thanh toán
        Route::get('payment-method', 'Admin\PaymentMethodController@index')->name('payment');
        Route::get('payment', 'Admin\PaymentMethodController@index');
        Route::get('payment-method/create', 'Admin\PaymentMethodController@create')->name('payment.create');
        Route::get('payment/create', 'Admin\PaymentMethodController@create');
        Route::post('payment-method', 'Admin\PaymentMethodController@store')->name('payment.store');
        Route::get('payment-method/edit/{id}', 'Admin\PaymentMethodController@edit')->where('id', '[0-9]+')->name('payment.edit');
        Route::get('payment/edit/{id}', 'Admin\PaymentMethodController@edit')->where('id', '[0-9]+');
        Route::post('payment-method/{id}', 'Admin\PaymentMethodController@update')->where('id', '[0-9]+')->name('payment.update');
        Route::post('payment-method/delete/{id}', 'Admin\PaymentMethodController@destroy')->where('id', '[0-9]+')->name('payment.destroy');

        // 17. Bảng booking_status_histories - Quản lý Nhật ký trạng thái đặt phòng
        Route::get('status-history', 'Admin\StatusHistoryController@index')->name('status_history');
        Route::get('status-history/create', 'Admin\StatusHistoryController@create')->name('status_history.create');
        Route::post('status-history', 'Admin\StatusHistoryController@store')->name('status_history.store');
        Route::get('status-history/edit/{id}', 'Admin\StatusHistoryController@edit')->where('id', '[0-9]+')->name('status_history.edit');
        Route::post('status-history/{id}', 'Admin\StatusHistoryController@update')->where('id', '[0-9]+')->name('status_history.update');
        Route::post('status-history/delete/{id}', 'Admin\StatusHistoryController@destroy')->where('id', '[0-9]+')->name('status_history.destroy');

        // 18. Bảng user_notifications - Quản lý Thông báo khách hàng
        Route::get('notification', 'Admin\NotificationController@index')->name('notification');
        Route::get('notification/create', 'Admin\NotificationController@create')->name('notification.create');
        Route::post('notification', 'Admin\NotificationController@store')->name('notification.store');
        Route::get('notification/edit/{id}', 'Admin\NotificationController@edit')->where('id', '[0-9]+')->name('notification.edit');
        Route::post('notification/{id}', 'Admin\NotificationController@update')->where('id', '[0-9]+')->name('notification.update');
        Route::post('notification/delete/{id}', 'Admin\NotificationController@destroy')->where('id', '[0-9]+')->name('notification.destroy');
    });
});
