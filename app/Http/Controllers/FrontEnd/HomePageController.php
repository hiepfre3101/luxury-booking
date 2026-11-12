<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Admin\CategoryModel;
use App\Models\Admin\CountryModel;
use App\Models\Admin\CouponModel;
use App\Models\Admin\FacilityModel;
use App\Models\Admin\HotelModel;
use App\Models\Admin\ProvinceModel;
use App\Models\Admin\RoomModel;
use App\Models\Admin\RoomTypeModel;
use App\Models\Frontend\StarRatingModel;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Trang chủ khách hàng: Banner, Thanh tìm kiếm thông minh, Danh sách phòng nổi bật, Địa điểm, Khuyến mãi, Đánh giá.
     */
    public function index(Request $request)
    {
        $provinces = ProvinceModel::withCount('hotels')->orderBy('id')->get();
        $categories = CategoryModel::withCount('hotels')->orderBy('id')->get();
        $countries = CountryModel::orderBy('id')->paginate(5);
        $roomTypes = RoomTypeModel::orderBy('id')->get();
        $facilities = FacilityModel::orderBy('id')->get();

        $checkIn = $request->input('check_in_date', Carbon::tomorrow()->format('Y-m-d'));
        $checkOut = $request->input('check_out_date', Carbon::tomorrow()->addDays(2)->format('Y-m-d'));

        $featuredRooms = RoomModel::with(['hotel.province', 'roomType', 'facility', 'approvedReviews'])
            ->where('status', '!=', RoomModel::STATUS_INACTIVE)
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $this->bookingService->attachBatchAvailability($featuredRooms, $checkIn, $checkOut);

        $featuredHotels = HotelModel::with(['province', 'category', 'rooms'])
            ->where('is_active', 1)
            ->orderByDesc('id')
            ->limit(6)
            ->get();
        $hotels = $featuredHotels;

        $coupons = CouponModel::where('is_active', 1)
            ->orderByDesc('id')
            ->get()
            ->filter(function (CouponModel $c) {
                return $c->isValidNow();
            })
            ->take(4)
            ->values();
        $activeCoupons = $coupons;

        $reviews = StarRatingModel::with(['guest', 'room.hotel', 'hotel'])
            ->where('status', 'approved')
            ->orderByDesc('id')
            ->limit(6)
            ->get();
        $ratings = $reviews;

        return view('frontend.dashboard', compact(
            'provinces',
            'categories',
            'countries',
            'roomTypes',
            'facilities',
            'featuredRooms',
            'featuredHotels',
            'hotels',
            'coupons',
            'activeCoupons',
            'reviews',
            'ratings',
            'checkIn',
            'checkOut'
        ));
    }

    /**
     * Chuyển hướng tìm kiếm từ trang chủ sang bộ lọc tìm kiếm phòng thông minh.
     */
    public function search(Request $request)
    {
        return app(SearchController::class)->search($request);
    }
}
