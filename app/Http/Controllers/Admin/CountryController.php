<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CountryRequest;
use App\Models\Admin\CountryModel;
use App\Models\Admin\ProvinceModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CountryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));

        $countries = CountryModel::withCount('provinces')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('country_code', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.country.index', compact('countries', 'search'));
    }

    public function create()
    {
        return view('admin.contents.country.submit');
    }

    public function edit($id)
    {
        $country = CountryModel::findOrFail($id);
        return view('admin.contents.country.edit', compact('country'));
    }

    public function store(CountryRequest $request)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.country')
                ->with('error', 'Tài khoản Nhân viên không có quyền thêm mới Quốc gia. Vui lòng liên hệ Quản lý!');
        }

        $code = strtoupper($request->input('code', $request->input('country_code', 'VN')));

        $image = 'place-1.jpg';
        if ($request->hasFile('upload_image') && $request->file('upload_image')->isValid()) {
            $file = $request->file('upload_image');
            $image = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Frontend/images'), $image);
        }

        CountryModel::create([
            'name' => $request->input('country_name', $request->input('name')),
            'code' => $code,
            'country_code' => $code,
            'image' => $image,
        ]);

        return redirect()->route('admin.country')
            ->with('success', 'Đã thêm Quốc gia mới thành công!');
    }

    public function update(CountryRequest $request, $id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.country')
                ->with('error', 'Tài khoản Nhân viên không có quyền cập nhật Quốc gia. Vui lòng liên hệ Quản lý!');
        }

        $country = CountryModel::findOrFail($id);
        $code = strtoupper($request->input('code', $request->input('country_code', $country->code ?: 'VN')));

        $image = $request->input('country_image', $request->input('image', $country->image ?: 'place-1.jpg'));
        if ($request->hasFile('upload_image') && $request->file('upload_image')->isValid()) {
            $file = $request->file('upload_image');
            $image = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Frontend/images'), $image);
        }

        $country->update([
            'name' => $request->input('country_name', $request->input('name', $country->name)),
            'code' => $code,
            'country_code' => $code,
            'image' => $image,
        ]);

        return redirect()->route('admin.country')
            ->with('success', 'Đã cập nhật Quốc gia thành công!');
    }

    public function destroy($id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.country')
                ->with('error', 'Tài khoản Nhân viên không có quyền xóa Quốc gia. Vui lòng liên hệ Quản lý!');
        }
        $country = CountryModel::findOrFail($id);
        $provinceCount = ProvinceModel::where('country_id', $country->id)->count();

        if ($provinceCount > 0) {
            return redirect()->route('admin.country')
                ->with('error', "Không thể xóa quốc gia \"{$country->name}\" vì đang có {$provinceCount} tỉnh/thành phố trực thuộc!");
        }

        $country->delete();
        return redirect()->route('admin.country')
            ->with('success', 'Đã xóa Quốc gia thành công!');
    }
}
