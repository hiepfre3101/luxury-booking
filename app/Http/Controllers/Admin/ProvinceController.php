<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProvinceRequest;
use App\Models\Admin\CountryModel;
use App\Models\Admin\HotelModel;
use App\Models\Admin\ProvinceModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProvinceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));
        $countryId = $request->input('country_id', $request->input('country'));

        $provinces = ProvinceModel::with('country')
            ->withCount('hotels')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->when(!empty($countryId), function ($q) use ($countryId) {
                $q->where('country_id', $countryId);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        $countries = CountryModel::orderBy('name')->get();

        return view('admin.contents.province.index', compact('provinces', 'countries', 'search', 'countryId'));
    }

    public function getProvinces(Request $request)
    {
        return $this->index($request);
    }

    public function create()
    {
        $countries = CountryModel::orderBy('name')->get();
        return view('admin.contents.province.submit', compact('countries'));
    }

    public function edit($id)
    {
        $province = ProvinceModel::findOrFail($id);
        $countries = CountryModel::orderBy('name')->get();
        return view('admin.contents.province.edit', compact('province', 'countries'));
    }

    public function store(ProvinceRequest $request)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.province')
                ->with('error', 'Tài khoản Nhân viên không có quyền thêm Tỉnh/Thành phố. Vui lòng liên hệ Quản lý!');
        }

        $image = 'place-1.jpg';
        if ($request->hasFile('upload_image') && $request->file('upload_image')->isValid()) {
            $file = $request->file('upload_image');
            $image = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Frontend/images'), $image);
        }

        ProvinceModel::create([
            'country_id' => (int)$request->input('country_id'),
            'name' => $request->input('province_name', $request->input('name')),
            'image' => $image,
        ]);

        return redirect()->route('admin.province')
            ->with('success', 'Đã thêm Tỉnh/Thành phố mới thành công!');
    }

    public function update(ProvinceRequest $request, $id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.province')
                ->with('error', 'Tài khoản Nhân viên không có quyền cập nhật Tỉnh/Thành phố. Vui lòng liên hệ Quản lý!');
        }

        $province = ProvinceModel::findOrFail($id);

        $image = $request->input('province_image', $request->input('image', $province->image ?: 'place-1.jpg'));
        if ($request->hasFile('upload_image') && $request->file('upload_image')->isValid()) {
            $file = $request->file('upload_image');
            $image = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Frontend/images'), $image);
        }

        $province->update([
            'country_id' => (int)$request->input('country_id', $province->country_id),
            'name' => $request->input('province_name', $request->input('name', $province->name)),
            'image' => $image,
        ]);

        return redirect()->route('admin.province')
            ->with('success', 'Đã cập nhật Tỉnh/Thành phố thành công!');
    }

    public function destroy($id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.province')
                ->with('error', 'Tài khoản Nhân viên không có quyền xóa Tỉnh/Thành phố. Vui lòng liên hệ Quản lý!');
        }
        $province = ProvinceModel::findOrFail($id);
        $hotelCount = HotelModel::where('province_id', $province->id)->count();

        if ($hotelCount > 0) {
            return redirect()->route('admin.province')
                ->with('error', "Không thể xóa \"{$province->name}\" vì đang có {$hotelCount} khách sạn trực thuộc!");
        }

        $province->delete();
        return redirect()->route('admin.province')
            ->with('success', 'Đã xóa Tỉnh/Thành phố thành công!');
    }
}
