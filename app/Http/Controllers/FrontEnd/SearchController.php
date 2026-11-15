<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Admin\CategoryModel;
use App\Models\Admin\CountryModel;
use App\Models\Admin\FacilityModel;
use App\Models\Admin\HotelModel;
use App\Models\Admin\ProvinceModel;
use App\Models\Admin\RoomModel;
use App\Models\Admin\RoomTypeModel;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class SearchController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Tìm kiếm & lọc phòng thông minh:
     * - Theo ngày nhận & trả phòng
     * - Theo địa điểm (Tỉnh/TP) hoặc Khách sạn
     * - Theo loại phòng
     * - Theo khoảng giá (min_price, max_price)
     * - Theo sức chứa / số khách (person_number)
     * - Theo tiện nghi (facilities[])
     * - Sắp xếp giá tăng / giảm (sort = price_asc | price_desc)
     * - Hiển thị chính xác số lượng phòng còn trống và không cho đặt phòng đã kín lịch.
     */
    public function search(Request $request)
    {
        $provinceId = $request->input('province', $request->input('province_id'));
        $hotelId = $request->input('hotel_id');
        $categoryId = $request->input('category_id');
        $roomTypeId = $request->input('room_type_id');
        // Số khách: ưu tiên tách riêng người lớn / trẻ em (form trang chủ), fallback về tổng số khách (person_number)
        $hasGuestSplit = $request->filled('adult_number') || $request->filled('children_number');
        $adultNumber = max(1, (int)$request->input('adult_number', 1));
        $childrenNumber = max(0, (int)$request->input('children_number', 0));
        $personNumber = $hasGuestSplit
            ? $adultNumber + $childrenNumber
            : max(1, (int)$request->input('person_number', 1));
        $minPrice = $request->filled('min_price') ? (float)$request->input('min_price') : null;
        $maxPrice = $request->filled('max_price') ? (float)$request->input('max_price') : null;
        $selectedFacilities = array_values(array_filter(array_map('intval', (array)$request->input('facilities', []))));
        $sort = $request->input('sort', $request->input('sort_by', 'recommended')); // price_asc, price_desc, recommended
        $onlyAvailable = $request->boolean('only_available', false);
        $keyword = trim((string)$request->input('keyword', $request->input('place', '')));

        $defaultCheckIn = Carbon::tomorrow()->format('Y-m-d');
        $defaultCheckOut = Carbon::tomorrow()->addDays(1)->format('Y-m-d');

        $rawCheckIn = $request->input('check_in_date', $request->input('checkin', $defaultCheckIn));
        $rawCheckOut = $request->input('check_out_date', $request->input('checkout', $defaultCheckOut));

        try {
            $checkInDate = Carbon::parse($rawCheckIn)->startOfDay();
            $checkOutDate = Carbon::parse($rawCheckOut)->startOfDay();
        } catch (\Throwable $e) {
            $checkInDate = Carbon::tomorrow()->startOfDay();
            $checkOutDate = Carbon::tomorrow()->addDay()->startOfDay();
        }

        $dateError = null;
        if ($checkInDate->gte($checkOutDate)) {
            $dateError = 'Ngày trả phòng phải lớn hơn ngày nhận phòng ít nhất 1 đêm. Hệ thống đã tự động điều chỉnh ngày trả phòng.';
            $checkOutDate = (clone $checkInDate)->addDay();
        }

        $check_in_date = $checkInDate->format('Y-m-d');
        $check_out_date = $checkOutDate->format('Y-m-d');
        $nights = max(1, $checkInDate->diffInDays($checkOutDate));

        $query = RoomModel::with(['hotel.province', 'hotel.category', 'roomType', 'facility', 'roomFacilities', 'approvedReviews'])
            ->where('status', '!=', RoomModel::STATUS_INACTIVE)
            ->whereHas('hotel', function ($hq) use ($provinceId, $categoryId) {
                $hq->where('is_active', 1);
                if (!empty($provinceId)) {
                    $hq->where('province_id', (int)$provinceId);
                }
                if (!empty($categoryId)) {
                    $hq->where('category_id', (int)$categoryId);
                }
            })
            ->when(!empty($hotelId), function ($q) use ($hotelId) {
                $q->where('hotel_id', (int)$hotelId);
            })
            ->when(!empty($roomTypeId), function ($q) use ($roomTypeId) {
                $q->where('room_type_id', (int)$roomTypeId);
            })
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('room_code', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhereHas('hotel', function ($hq) use ($keyword) {
                            $hq->where('name', 'like', "%{$keyword}%")
                                ->orWhere('address', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('roomType', function ($tq) use ($keyword) {
                            $tq->where('name', 'like', "%{$keyword}%");
                        });
                });
            })
            ->when($hasGuestSplit, function ($q) use ($adultNumber, $personNumber) {
                // Người lớn phải vừa sức chứa tiêu chuẩn; tổng khách phải vừa sức chứa + số trẻ em tối đa của phòng
                $q->where(function ($sub) use ($adultNumber) {
                    $sub->whereRaw('COALESCE(NULLIF(capacity, 0), number_people, 2) >= ?', [$adultNumber])
                        ->orWhereHas('roomType', function ($tq) use ($adultNumber) {
                            $tq->where('person_number', '>=', $adultNumber);
                        });
                })->whereRaw('COALESCE(NULLIF(capacity, 0), number_people, 2) + COALESCE(max_children, 1) >= ?', [$personNumber]);
            })
            ->when(!$hasGuestSplit && $request->filled('person_number'), function ($q) use ($personNumber) {
                $q->where(function ($sub) use ($personNumber) {
                    $sub->whereRaw('COALESCE(NULLIF(capacity, 0), number_people, 2) >= ?', [$personNumber])
                        ->orWhereHas('roomType', function ($tq) use ($personNumber) {
                            $tq->where('person_number', '>=', $personNumber);
                        });
                });
            })
            ->when($minPrice !== null, function ($q) use ($minPrice) {
                $q->whereRaw('COALESCE(NULLIF(sale_price, 0), price) >= ?', [$minPrice]);
            })
            ->when($maxPrice !== null, function ($q) use ($maxPrice) {
                $q->whereRaw('COALESCE(NULLIF(sale_price, 0), price) <= ?', [$maxPrice]);
            });

        if ($sort === 'price_asc') {
            $query->orderByRaw('COALESCE(NULLIF(sale_price, 0), price) ASC');
        } elseif ($sort === 'price_desc') {
            $query->orderByRaw('COALESCE(NULLIF(sale_price, 0), price) DESC');
        } elseif ($sort === 'capacity_desc') {
            $query->orderByRaw('COALESCE(NULLIF(capacity, 0), number_people, 2) DESC');
        } else {
            $query->orderByDesc('id');
        }

        $allMatchingRooms = $query->get();

        // Tính toán hàng loạt số lượng phòng còn trống chỉ với 1 câu truy vấn SQL duy nhất (chống N+1 query)
        $this->bookingService->attachBatchAvailability($allMatchingRooms, $check_in_date, $check_out_date);

        // Lọc theo tiện nghi & trạng thái còn phòng
        $filteredRooms = $allMatchingRooms->filter(function (RoomModel $room) use ($selectedFacilities, $onlyAvailable) {
            if (!empty($selectedFacilities)) {
                $roomFacIds = $room->all_facility_ids;
                foreach ($selectedFacilities as $reqFacId) {
                    if (!in_array((int)$reqFacId, $roomFacIds, true)) {
                        return false;
                    }
                }
            }

            if ($onlyAvailable && !$room->is_available_in_range) {
                return false;
            }

            return true;
        })->values();

        // Sắp xếp thông minh: ưu tiên phòng còn trống lên trước hoặc theo số phòng trống
        if ($sort === 'available_desc') {
            $filteredRooms = $filteredRooms->sortByDesc(function ($r) {
                return (int)$r->available_quantity * 1000 + (int)$r->id;
            })->values();
        } elseif ($sort === 'recommended' || $sort === '') {
            $filteredRooms = $filteredRooms->sortByDesc(function ($r) {
                return ($r->is_bookable ? 100000 : 0) + (int)$r->id;
            })->values();
        }

        // Phân trang kết quả phòng
        $perPage = 9;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $filteredRooms->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $rooms = new LengthAwarePaginator(
            $currentItems,
            $filteredRooms->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Nếu không tìm thấy phòng khớp bộ lọc chặt, tự động gợi ý 3 phòng gần đúng nhất đang còn trống
        $suggestedRooms = collect();
        if ($rooms->total() === 0) {
            $fallbackCandidates = RoomModel::with(['hotel.province', 'hotel.category', 'roomType', 'facility', 'approvedReviews'])
                ->where('status', '!=', RoomModel::STATUS_INACTIVE)
                ->orderByRaw('ABS(COALESCE(NULLIF(sale_price, 0), price) - ?) ASC', [$maxPrice ?: ($minPrice ?: 1500000)])
                ->limit(6)
                ->get();
            $this->bookingService->attachBatchAvailability($fallbackCandidates, $check_in_date, $check_out_date);
            $suggestedRooms = $fallbackCandidates->filter(function ($r) {
                return $r->is_available_in_range;
            })->take(3)->values();
            if ($suggestedRooms->isEmpty()) {
                $suggestedRooms = $fallbackCandidates->take(3)->values();
            }
        }

        // Danh sách khách sạn tương ứng (để tương thích với giao diện tìm kiếm khách sạn)
        $hotels = HotelModel::with(['province', 'category', 'rooms.roomType'])
            ->where('is_active', 1)
            ->when(!empty($provinceId), function ($q) use ($provinceId) {
                $q->where('province_id', (int)$provinceId);
            })
            ->when(!empty($categoryId), function ($q) use ($categoryId) {
                $q->where('category_id', (int)$categoryId);
            })
            ->paginate(10)
            ->appends($request->query());

        $provinces = ProvinceModel::orderBy('name')->get();
        $allHotels = HotelModel::where('is_active', 1)->orderBy('name')->get();
        $categories = CategoryModel::orderBy('name')->get();
        $roomTypes = RoomTypeModel::orderBy('name')->get();
        $facilities = FacilityModel::orderBy('name')->get();
        $province_name = !empty($provinceId) ? ProvinceModel::find($provinceId) : null;
        $person_number = $personNumber;
        // Giá trị hiển thị lại trên form (để trống nếu người dùng chưa lọc theo số khách)
        $adultInput = $hasGuestSplit ? $adultNumber : ($request->filled('person_number') ? $personNumber : null);
        $childrenInput = $hasGuestSplit ? $childrenNumber : null;
        $checkin = $check_in_date;
        $checkout = $check_out_date;
        $place = $keyword;
        $sortBy = $sort;
        $facilityIds = $selectedFacilities;

        return view('frontend.contents.search.index', compact(
            'rooms',
            'suggestedRooms',
            'hotels',
            'allHotels',
            'provinces',
            'categories',
            'roomTypes',
            'facilities',
            'province_name',
            'provinceId',
            'hotelId',
            'categoryId',
            'roomTypeId',
            'check_in_date',
            'check_out_date',
            'checkin',
            'checkout',
            'nights',
            'person_number',
            'personNumber',
            'adultInput',
            'childrenInput',
            'minPrice',
            'maxPrice',
            'selectedFacilities',
            'facilityIds',
            'sort',
            'sortBy',
            'onlyAvailable',
            'keyword',
            'place',
            'dateError'
        ));
    }

    public function searchByCountry($id)
    {
        $country = CountryModel::findOrFail($id);
        $provinces = ProvinceModel::where('country_id', $id)->paginate(9);
        return view('frontend.contents.search.searchbycountry', compact('provinces', 'country'));
    }

    public function searchByProvince(Request $request, $id)
    {
        $request->merge(['province' => $id]);
        return $this->search($request);
    }

    public function searchByCategory(Request $request, $id)
    {
        $request->merge(['category_id' => $id]);
        return $this->search($request);
    }
}
