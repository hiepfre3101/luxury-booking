<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\CategoryModel;
use App\Models\Admin\HotelModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));

        $categories = CategoryModel::withCount('hotels')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.category.index', compact('categories', 'search'));
    }

    public function create()
    {
        return view('admin.contents.category.create');
    }

    public function store(Request $request)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.category')
                ->with('error', 'Tài khoản Nhân viên không có quyền thêm danh mục chỗ nghỉ. Vui lòng liên hệ Quản lý!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'upload_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ], [
            'name.required' => 'Tên danh mục chỗ nghỉ là bắt buộc.',
            'upload_image.image' => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'upload_image.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, webp, gif.',
            'upload_image.max' => 'Dung lượng ảnh tối đa là 5MB.',
        ]);

        $image = 'room-1.jpg';
        if ($request->hasFile('upload_image') && $request->file('upload_image')->isValid()) {
            $file = $request->file('upload_image');
            $image = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Frontend/images'), $image);
        }

        CategoryModel::create([
            'name' => $request->input('name'),
            'image' => $image,
        ]);

        return redirect()->route('admin.category')
            ->with('success', 'Đã thêm danh mục chỗ nghỉ thành công!');
    }

    public function edit($id)
    {
        $category = CategoryModel::findOrFail($id);
        return view('admin.contents.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.category')
                ->with('error', 'Tài khoản Nhân viên không có quyền cập nhật danh mục chỗ nghỉ. Vui lòng liên hệ Quản lý!');
        }

        $category = CategoryModel::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'upload_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ], [
            'name.required' => 'Tên danh mục chỗ nghỉ là bắt buộc.',
            'upload_image.image' => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'upload_image.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, webp, gif.',
            'upload_image.max' => 'Dung lượng ảnh tối đa là 5MB.',
        ]);

        $image = $request->input('image', $category->image ?: 'room-1.jpg');
        if ($request->hasFile('upload_image') && $request->file('upload_image')->isValid()) {
            $file = $request->file('upload_image');
            $image = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Frontend/images'), $image);
        }

        $category->update([
            'name' => $request->input('name'),
            'image' => $image,
        ]);

        return redirect()->route('admin.category')
            ->with('success', 'Đã cập nhật danh mục chỗ nghỉ thành công!');
    }

    public function destroy($id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.category')
                ->with('error', 'Tài khoản Nhân viên không có quyền xóa danh mục chỗ nghỉ. Vui lòng liên hệ Quản lý!');
        }
        $category = CategoryModel::findOrFail($id);
        $hotelCount = HotelModel::where('category_id', $category->id)->count();

        if ($hotelCount > 0) {
            return redirect()->route('admin.category')
                ->with('error', "Không thể xóa danh mục \"{$category->name}\" vì đang có {$hotelCount} khách sạn thuộc danh mục này!");
        }

        $category->delete();
        return redirect()->route('admin.category')
            ->with('success', 'Đã xóa danh mục chỗ nghỉ thành công!');
    }
}
