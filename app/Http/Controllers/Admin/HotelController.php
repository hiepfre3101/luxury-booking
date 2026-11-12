<?php

namespace App\Http\Controllers\Admin;

use App\Exports\Admin\HotelExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FileRequest;
use App\Http\Requests\Admin\HotelRequest;
use App\Imports\Admin\HotelImport;
use App\Models\Admin\CategoryModel;
use App\Models\Admin\CountryModel;
use App\Models\Admin\HotelModel;
use App\Models\Admin\ProvinceModel;
use App\Models\Admin\RoomModel;
use App\Models\Frontend\BookingModel;
use App\Repositories\Admin\CategoryRepository;
use App\Repositories\Admin\CountryRepository;
use App\Repositories\Admin\HotelRepository;
use App\Repositories\Admin\ProvinceRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class HotelController extends Controller
{
    protected $hotelRepo;
    protected $provinceRepo;
    protected $countryRepo;
    protected $categoryRepo;

    public function __construct(
        HotelRepository $hotelRepo,
        ProvinceRepository $provinceRepo,
        CountryRepository $countryRepo,
        CategoryRepository $categoryRepo
    ) {
        $this->hotelRepo = $hotelRepo;
        $this->provinceRepo = $provinceRepo;
        $this->countryRepo = $countryRepo;
        $this->categoryRepo = $categoryRepo;
    }

    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));
        $provinceId = $request->input('province_id', $request->input('province'));
        $categoryId = $request->input('category_id');

        $hotels = HotelModel::with(['province', 'category'])
            ->withCount('rooms')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('hotel_phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('hotel_email', 'like', "%{$search}%");
                });
            })
            ->when(!empty($provinceId), function ($q) use ($provinceId) {
                $q->where('province_id', $provinceId);
            })
            ->when(!empty($categoryId), function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        $countries = CountryModel::orderBy('name')->get();
        $provinces = ProvinceModel::orderBy('name')->get();
        $categories = CategoryModel::orderBy('name')->get();

        return view('admin.contents.hotel.index', compact(
            'hotels',
            'countries',
            'provinces',
            'categories',
            'search',
            'provinceId',
            'categoryId'
        ));
    }

    public function getProvinces(Request $request)
    {
        $provinces = ProvinceModel::where('country_id', $request->country_id)->orderBy('name')->get();
        return response()->json($provinces);
    }

    public function getHotelInProvince(Request $request)
    {
        return redirect()->route('admin.hotel', ['province_id' => $request->province]);
    }

    public function getHotels($id)
    {
        return redirect()->route('admin.hotel', ['province_id' => $id]);
    }

    public function create()
    {
        $countries = CountryModel::orderBy('name')->get();
        $provinces = ProvinceModel::orderBy('name')->get();
        $categories = CategoryModel::orderBy('name')->get();

        return view('admin.contents.hotel.submit', compact('countries', 'provinces', 'categories'));
    }

    public function edit($id)
    {
        $hotel = HotelModel::findOrFail($id);
        $countries = CountryModel::orderBy('name')->get();
        $provinces = ProvinceModel::orderBy('name')->get();
        $categories = CategoryModel::orderBy('name')->get();

        return view('admin.contents.hotel.edit', compact('hotel', 'countries', 'provinces', 'categories'));
    }

    public function store(HotelRequest $request)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.hotel')
                ->with('error', 'Tài khoản Nhân viên không có quyền thêm mới cơ sở Khách sạn. Vui lòng liên hệ Quản lý!');
        }

        $image = $request->input('hotel_image', 'room-1.jpg');
        if ($request->hasFile('upload_image') && $request->file('upload_image')->isValid()) {
            $file = $request->file('upload_image');
            $image = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Frontend/images'), $image);
        }

        HotelModel::create([
            'province_id' => (int)$request->input('province_id'),
            'category_id' => (int)$request->input('category_id'),
            'name' => $request->input('hotel_name'),
            'address' => $request->input('address', 'Việt Nam'),
            'phone' => $request->input('hotel_phone'),
            'email' => $request->input('hotel_email'),
            'website' => $request->input('hotel_website', 'https://luxurybooking.vn'),
            'description' => $request->input('description', ''),
            'image' => $image ?: 'room-1.jpg',
            'is_active' => $request->has('is_active') ? (int)$request->input('is_active') : 1,
        ]);

        return redirect()->route('admin.hotel')
            ->with('success', 'Đã thêm khách sạn mới thành công!');
    }

    public function update(HotelRequest $request, $id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.hotel')
                ->with('error', 'Tài khoản Nhân viên không có quyền thay đổi cấu hình Khách sạn. Vui lòng liên hệ Quản lý!');
        }

        $hotel = HotelModel::findOrFail($id);

        $image = $request->input('hotel_image', $hotel->image ?: 'room-1.jpg');
        if ($request->hasFile('upload_image') && $request->file('upload_image')->isValid()) {
            $file = $request->file('upload_image');
            $image = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Frontend/images'), $image);
        }

        $hotel->update([
            'province_id' => (int)$request->input('province_id', $hotel->province_id),
            'category_id' => (int)$request->input('category_id', $hotel->category_id),
            'name' => $request->input('hotel_name', $hotel->name),
            'address' => $request->input('address', $hotel->address),
            'phone' => $request->input('hotel_phone', $hotel->phone),
            'email' => $request->input('hotel_email', $hotel->email),
            'website' => $request->input('hotel_website', $hotel->website),
            'description' => $request->input('description', $hotel->description),
            'image' => $image ?: $hotel->image,
            'is_active' => $request->has('is_active') ? (int)$request->input('is_active') : $hotel->is_active,
        ]);

        return redirect()->route('admin.hotel')
            ->with('success', 'Đã cập nhật khách sạn "' . $hotel->name . '" thành công!');
    }

    public function destroy($id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.hotel')
                ->with('error', 'Tài khoản Nhân viên không có quyền xóa cơ sở Khách sạn. Vui lòng liên hệ Quản lý!');
        }

        $hotel = HotelModel::findOrFail($id);

        $activeBookings = BookingModel::where('hotel_id', $hotel->id)
            ->whereIn('status', BookingModel::ACTIVE_STATUSES)
            ->count();

        if ($activeBookings > 0) {
            return redirect()->route('admin.hotel')
                ->with('error', "Không thể xóa khách sạn \"{$hotel->name}\" vì đang có {$activeBookings} đơn đặt phòng còn hiệu lực!");
        }

        $roomsCount = RoomModel::where('hotel_id', $hotel->id)->count();
        if ($roomsCount > 0) {
            $hotel->update(['is_active' => 0]);
            return redirect()->route('admin.hotel')
                ->with('warning', "Khách sạn \"{$hotel->name}\" đang có {$roomsCount} phòng liên kết nên đã được chuyển sang trạng thái \"Ngừng hoạt động\" để bảo toàn dữ liệu.");
        }

        $hotel->delete();
        return redirect()->route('admin.hotel')
            ->with('success', 'Đã xóa khách sạn thành công!');
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function import(FileRequest $request)
    {
        $importHotel = new HotelImport();
        DB::beginTransaction();
        $importHotel->import($request->file('select_file'));
        if ($importHotel->failures()->isNotEmpty()) {
            DB::rollback();
            return redirect()->route('admin.hotel')->withFailures($importHotel->failures());
        }
        DB::commit();
        return redirect()->route('admin.hotel')->with('success', 'Nhập dữ liệu khách sạn thành công!');
    }

    public function export($id)
    {
        return Excel::download(new HotelExport($id), 'hotels.xlsx');
    }
}
