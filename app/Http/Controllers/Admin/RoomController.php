<?php

namespace App\Http\Controllers\Admin;

use App\Exports\Admin\RoomExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FileRequest;
use App\Http\Requests\Admin\RoomRequest;
use App\Imports\Admin\RoomImport;
use App\Models\Admin\CountryModel;
use App\Models\Admin\FacilityModel;
use App\Models\Admin\HotelModel;
use App\Models\Admin\RoomFacilityModel;
use App\Models\Admin\RoomModel;
use App\Models\Admin\RoomTypeModel;
use App\Models\Frontend\BookingModel;
use App\Repositories\Admin\CountryRepository;
use App\Repositories\Admin\FacilityRepository;
use App\Repositories\Admin\HotelRepository;
use App\Repositories\Admin\ProvinceRepository;
use App\Repositories\Admin\RoomFacilityRepository;
use App\Repositories\Admin\RoomRepository;
use App\Repositories\Admin\RoomTypeRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class RoomController extends Controller
{
    protected $roomRepo;
    protected $hotelRepo;
    protected $roomtypeRepo;
    protected $countryRepo;
    protected $provinceRepo;
    protected $facilityRepo;
    protected $roomFacilityRepo;

    public function __construct(
        RoomRepository $roomRepo,
        HotelRepository $hotelRepo,
        RoomTypeRepository $roomtypeRepo,
        ProvinceRepository $provinceRepo,
        CountryRepository $countryRepo,
        FacilityRepository $facilityRepo,
        RoomFacilityRepository $roomFacilityRepo
    ) {
        $this->roomRepo = $roomRepo;
        $this->hotelRepo = $hotelRepo;
        $this->roomtypeRepo = $roomtypeRepo;
        $this->countryRepo = $countryRepo;
        $this->provinceRepo = $provinceRepo;
        $this->facilityRepo = $facilityRepo;
        $this->roomFacilityRepo = $roomFacilityRepo;
    }

    /**
     * Danh sách phòng với tìm kiếm & bộ lọc theo khách sạn, loại phòng, trạng thái.
     */
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));
        $hotelId = $request->input('hotel_id', $request->input('hotel'));
        $roomTypeId = $request->input('room_type_id');
        $status = $request->input('status');

        $query = RoomModel::with(['hotel', 'roomType', 'facility'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('room_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhereHas('hotel', function ($hq) use ($search) {
                            $hq->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('roomType', function ($tq) use ($search) {
                            $tq->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when(!empty($hotelId), function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            })
            ->when(!empty($roomTypeId), function ($q) use ($roomTypeId) {
                $q->where('room_type_id', $roomTypeId);
            })
            ->when(!empty($status), function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->orderByDesc('id');

        $rooms = $query->paginate(10)->appends($request->query());
        $hotels = HotelModel::orderBy('name')->get();
        $types = RoomTypeModel::orderBy('name')->get();
        $countries = CountryModel::orderBy('name')->get();

        return view('admin.contents.room.index', compact(
            'rooms',
            'hotels',
            'types',
            'countries',
            'search',
            'hotelId',
            'roomTypeId',
            'status'
        ));
    }

    public function getProvinces(Request $request)
    {
        $country = $this->countryRepo->find($request->country_id);
        $provinces = $country ? $country->provinces : collect();
        return response()->json($provinces);
    }

    public function getHotelInProvince(Request $request)
    {
        return redirect()->route('admin.hotel', ['province_id' => $request->province]);
    }

    public function show($id)
    {
        $room = RoomModel::with(['hotel', 'roomType', 'facility', 'bookings' => function ($q) {
            $q->orderByDesc('check_in_date')->limit(15);
        }])->findOrFail($id);

        return view('admin.contents.room.show', compact('room'));
    }

    public function getRoomInHotel(Request $request)
    {
        return redirect()->route('admin.room.list', ['hotel_id' => $request->hotel]);
    }

    public function getRooms($id)
    {
        return redirect()->route('admin.room.list', ['hotel_id' => $id]);
    }

    public function create()
    {
        $hotels = HotelModel::orderBy('name')->get();
        $types = RoomTypeModel::orderBy('name')->get();
        $countries = CountryModel::orderBy('name')->get();
        $facilities = FacilityModel::orderBy('name')->get();

        return view('admin.contents.room.submit', compact('hotels', 'types', 'countries', 'facilities'));
    }

    public function edit($id)
    {
        $room = RoomModel::with(['hotel', 'roomType', 'facility', 'roomFacilities'])->findOrFail($id);
        $hotels = HotelModel::orderBy('name')->get();
        $types = RoomTypeModel::orderBy('name')->get();
        $facilities = FacilityModel::orderBy('name')->get();
        $selectedFacilities = $room->all_facility_ids;

        return view('admin.contents.room.edit', compact('room', 'hotels', 'types', 'facilities', 'selectedFacilities'));
    }

    public function store(RoomRequest $request)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.room.list')
                ->with('error', 'Tài khoản Nhân viên không có quyền thêm mới hạng phòng. Vui lòng liên hệ Quản lý!');
        }

        $images = $this->resolveRoomImages($request, []);
        $thumbnail = $this->resolveThumbnail($request, $images, 'room-1.jpg');
        $roomType = RoomTypeModel::find($request->input('room_type_id'));
        $roomCode = $request->input('room_code') ?: ('RM-' . strtoupper(Str::random(5)));
        $roomName = $request->input('name') ?: (($roomType ? $roomType->name : 'Phòng') . ' ' . $roomCode);

        $qtyVal = max(1, (int)$request->input('room_number', 1));
        $priceVal = (float)$request->input('room_price', 0);
        $rawSalePrice = $request->filled('sale_price') ? (float)$request->input('sale_price') : null;
        $salePriceVal = ($rawSalePrice !== null && $rawSalePrice > 0 && $rawSalePrice < $priceVal) ? $rawSalePrice : null;
        $capVal = max(1, (int)$request->input('capacity', $roomType ? $roomType->person_number : 2));
        $maxChildrenVal = max(0, (int)$request->input('max_children', 1));
        $statusVal = $request->input('status', RoomModel::STATUS_AVAILABLE);
        $encodedImages = json_encode(array_values($images));

        $room = RoomModel::create([
            'room_code' => $roomCode,
            'name' => $roomName,
            'hotel_id' => (int)$request->input('hotel_id'),
            'room_type_id' => (int)$request->input('room_type_id'),
            'quantity' => $qtyVal,
            'room_number' => $qtyVal,
            'price' => $priceVal,
            'room_price' => $priceVal,
            'sale_price' => $salePriceVal,
            'area' => (float)$request->input('area', 28),
            'capacity' => $capVal,
            'number_people' => $capVal,
            'max_children' => $maxChildrenVal,
            'status' => $statusVal,
            'availability_status' => $statusVal,
            'description' => $request->input('description'),
            'image' => $thumbnail,
            'thumbnail' => $thumbnail,
            'images' => $encodedImages,
            'gallery_images' => $encodedImages,
            'room_images' => $encodedImages,
        ]);

        $this->syncRoomFacilities($room, $request->input('facility_ids', []), $request->input('facility_description'));

        return redirect()->route('admin.room.list')
            ->with('success', 'Đã thêm phòng "' . $room->display_name . '" thành công!');
    }

    public function update(RoomRequest $request, $id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.room.list')
                ->with('error', 'Tài khoản Nhân viên không có quyền thay đổi giá gốc hoặc cấu hình hạng phòng. Vui lòng liên hệ Quản lý!');
        }

        $room = RoomModel::findOrFail($id);
        $newStatus = $request->input('status', $room->status);
        $qtyVal = max(1, (int)$request->input('room_number', $room->quantity));

        // Kiểm tra lịch đặt trước khi chuyển trạng thái sang bảo trì hoặc ngừng kinh doanh
        if (
            in_array($newStatus, [RoomModel::STATUS_MAINTENANCE, RoomModel::STATUS_INACTIVE], true)
            && $room->status !== $newStatus
        ) {
            $activeBookingsCount = BookingModel::where('room_id', $room->id)
                ->whereIn('status', BookingModel::ACTIVE_STATUSES)
                ->whereDate('check_out_date', '>', Carbon::today()->format('Y-m-d'))
                ->count();

            if ($activeBookingsCount > 0) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Không thể chuyển phòng sang trạng thái \"" . RoomModel::STATUS_LABELS[$newStatus] . "\" vì đang có {$activeBookingsCount} đơn đặt phòng còn hiệu lực!");
            }
        }

        // Chặn giảm số lượng phòng (quantity) xuống thấp hơn số phòng đã được khách đặt trong tương lai (Anti-Negative-Inventory)
        if ($qtyVal < (int)$room->quantity) {
            $upcomingBookings = BookingModel::where('room_id', $room->id)
                ->whereIn('status', BookingModel::ACTIVE_STATUSES)
                ->whereDate('check_out_date', '>', Carbon::today()->format('Y-m-d'))
                ->get(['check_in_date', 'check_out_date', 'room_number', 'quantity', 'number_room']);

            if ($upcomingBookings->isNotEmpty()) {
                $maxCheckOut = Carbon::parse($upcomingBookings->max('check_out_date'))->startOfDay();
                $peakBookedUpcoming = app(\App\Services\BookingService::class)->calculatePeakBookedQuantity(
                    $upcomingBookings,
                    Carbon::today()->startOfDay(),
                    $maxCheckOut->gt(Carbon::today()) ? $maxCheckOut : Carbon::today()->addDay()
                );

                if ($qtyVal < $peakBookedUpcoming) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', "Không thể giảm tổng quỹ phòng xuống {$qtyVal} phòng vì đang có tối đa {$peakBookedUpcoming} phòng đã được khách đặt trước trong thời gian tới!");
                }
            }
        }

        $existingImages = $room->decoded_images;
        $images = $this->resolveRoomImages($request, $existingImages);
        $thumbnail = $this->resolveThumbnail($request, $images, $room->thumbnail ?: 'room-1.jpg');
        $priceVal = (float)$request->input('room_price', $room->price);
        $rawSalePrice = $request->filled('sale_price') ? (float)$request->input('sale_price') : null;
        $salePriceVal = ($rawSalePrice !== null && $rawSalePrice > 0 && $rawSalePrice < $priceVal) ? $rawSalePrice : null;
        $capVal = max(1, (int)$request->input('capacity', $room->capacity ?: 2));
        $maxChildrenVal = max(0, (int)$request->input('max_children', $room->max_children ?? 1));
        $encodedImages = json_encode(array_values($images));

        $room->update([
            'room_code' => $request->input('room_code') ?: $room->room_code,
            'name' => $request->input('name') ?: $room->name,
            'hotel_id' => (int)$request->input('hotel_id', $room->hotel_id),
            'room_type_id' => (int)$request->input('room_type_id', $room->room_type_id),
            'quantity' => $qtyVal,
            'room_number' => $qtyVal,
            'price' => $priceVal,
            'room_price' => $priceVal,
            'sale_price' => $salePriceVal,
            'area' => (float)$request->input('area', $room->area ?: 28),
            'capacity' => $capVal,
            'number_people' => $capVal,
            'max_children' => $maxChildrenVal,
            'status' => $newStatus,
            'availability_status' => $newStatus,
            'description' => $request->input('description', $room->description),
            'image' => $thumbnail,
            'thumbnail' => $thumbnail,
            'images' => $encodedImages,
            'gallery_images' => $encodedImages,
            'room_images' => $encodedImages,
        ]);

        if ($request->has('facility_ids') || $request->has('facility_description')) {
            $this->syncRoomFacilities($room, $request->input('facility_ids', []), $request->input('facility_description'));
        }

        return redirect()->route('admin.room.list')
            ->with('success', 'Đã cập nhật thông tin phòng "' . $room->display_name . '" thành công!');
    }

    /**
     * Không cho phép xóa phòng đang có lịch đặt hợp lệ hoặc lịch sử đặt phòng gây mất dữ liệu.
     */
    public function destroy($id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.room.list')
                ->with('error', 'Tài khoản Nhân viên không có quyền xóa hạng phòng. Vui lòng liên hệ Quản lý!');
        }

        $room = RoomModel::findOrFail($id);

        $activeCount = BookingModel::where('room_id', $room->id)
            ->whereIn('status', BookingModel::ACTIVE_STATUSES)
            ->count();

        if ($activeCount > 0) {
            return redirect()->route('admin.room.list')
                ->with('error', "Không thể xóa phòng \"{$room->display_name}\" vì đang có {$activeCount} đơn đặt phòng còn hiệu lực!");
        }

        $totalHistoryCount = BookingModel::where('room_id', $room->id)->count();
        if ($totalHistoryCount > 0) {
            $room->update(['status' => RoomModel::STATUS_INACTIVE]);
            return redirect()->route('admin.room.list')
                ->with('warning', "Phòng \"{$room->display_name}\" đã có {$totalHistoryCount} lịch sử đặt phòng nên không xóa vĩnh viễn để bảo toàn dữ liệu; hệ thống đã chuyển phòng sang trạng thái \"Ngừng kinh doanh\".");
        }

        RoomFacilityModel::where('room_id', $room->id)->delete();
        $room->delete();

        return redirect()->route('admin.room.list')
            ->with('success', 'Đã xóa phòng thành công!');
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function import(FileRequest $request)
    {
        $importRoom = new RoomImport();
        DB::beginTransaction();
        $importRoom->import($request->file('select_file'));
        if ($importRoom->failures()->isNotEmpty()) {
            DB::rollback();
            return redirect()->route('admin.room.list')->withFailures($importRoom->failures());
        }
        DB::commit();
        return redirect()->route('admin.room.list')->with('success', 'Nhập dữ liệu phòng từ Excel thành công!');
    }

    public function export($id)
    {
        return Excel::download(new RoomExport($id), 'rooms.xlsx');
    }

    /**
     * Xử lý upload ảnh thumbnail đại diện chính.
     */
    protected function resolveThumbnail(Request $request, array $images, string $fallback = 'room-1.jpg'): string
    {
        if ($request->hasFile('upload_thumbnail') && $request->file('upload_thumbnail')->isValid()) {
            $file = $request->file('upload_thumbnail');
            $filename = time() . '_thumb_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Frontend/images'), $filename);
            return $filename;
        }
        // Nếu có hidden input 'thumbnail' giữ giá trị cũ
        if ($request->filled('thumbnail')) {
            return $request->input('thumbnail');
        }
        return $images[0] ?? $fallback;
    }

    /**
     * Xử lý upload nhiều ảnh hoặc danh sách tên file ảnh.
     */
    protected function resolveRoomImages(Request $request, array $fallback = []): array
    {
        $images = [];

        if ($request->hasFile('upload_images')) {
            foreach ((array)$request->file('upload_images') as $file) {
                if ($file && $file->isValid()) {
                    $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('Frontend/images'), $filename);
                    $images[] = $filename;
                }
            }
        }

        $rawImages = $request->input('room_images');
        if (is_array($rawImages)) {
            foreach ($rawImages as $img) {
                if (!empty($img)) {
                    $images[] = trim($img);
                }
            }
        } elseif (is_string($rawImages) && trim($rawImages) !== '') {
            $parts = array_map('trim', explode(',', $rawImages));
            foreach ($parts as $p) {
                if ($p !== '') {
                    $images[] = $p;
                }
            }
        }

        $images = array_values(array_unique(array_filter($images)));
        if (empty($images)) {
            return !empty($fallback) ? $fallback : ['room-1.jpg', 'room-2.jpg', 'room-3.jpg'];
        }

        return $images;
    }

    protected function syncRoomFacilities(RoomModel $room, $facilityIds, ?string $description = null): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', (array)$facilityIds))));
        if (empty($ids)) {
            $first = optional(FacilityModel::first())->id;
            if (!$first) {
                return;
            }
            $ids = [(int)$first];
        }

        $jsonIds = json_encode($ids);
        $desc = $description ?: 'Tiện nghi tiêu chuẩn phòng ' . $room->display_name;

        RoomFacilityModel::where('room_id', $room->id)->delete();
        foreach ($ids as $fId) {
            RoomFacilityModel::create([
                'room_id' => $room->id,
                'facility_id' => $fId,
                'room_facility_id' => $fId,
                'facilities_json' => $jsonIds,
                'description' => $desc,
            ]);
        }
    }
}
