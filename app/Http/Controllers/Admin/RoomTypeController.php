<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\RoomModel;
use App\Models\Admin\RoomTypeModel;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));

        $types = RoomTypeModel::withCount('rooms')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.roomtype.index', compact('types', 'search'));
    }

    public function create()
    {
        return view('admin.contents.roomtype.create');
    }

    public function store(Request $request)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.room_type')
                ->with('error', 'Tài khoản Nhân viên không có quyền thêm loại phòng. Vui lòng liên hệ Quản lý!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'person_number' => 'required|integer|min:1|max:30',
            'bed_type' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'upload_image' => \App\Support\ImageUpload::RULE,
        ], [
            'name.required' => 'Tên loại phòng là bắt buộc.',
            'person_number.required' => 'Sức chứa tiêu chuẩn là bắt buộc.',
            'upload_image.image' => 'Hình ảnh phải là tệp ảnh hợp lệ.',
            'upload_image.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, webp, gif.',
            'upload_image.max' => 'Hình ảnh không được vượt quá 5MB.',
        ]);

        $image = 'room-1.jpg';
        if ($request->hasFile('upload_image') && $request->file('upload_image')->isValid()) {
            $file = $request->file('upload_image');
            $image = \App\Support\ImageUpload::store($file);
        }

        RoomTypeModel::create([
            'name' => $request->input('name'),
            'person_number' => (int)$request->input('person_number', 2),
            'bed_type' => $request->input('bed_type', '1 Giường Đôi Lớn'),
            'description' => $request->input('description'),
            'image' => $image,
        ]);

        return redirect()->route('admin.room_type')
            ->with('success', 'Đã thêm loại phòng mới thành công!');
    }

    public function edit($id)
    {
        $type = RoomTypeModel::findOrFail($id);
        return view('admin.contents.roomtype.edit', compact('type'));
    }

    public function update(Request $request, $id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.room_type')
                ->with('error', 'Tài khoản Nhân viên không có quyền cập nhật loại phòng. Vui lòng liên hệ Quản lý!');
        }

        $type = RoomTypeModel::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'person_number' => 'required|integer|min:1|max:30',
            'bed_type' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'upload_image' => \App\Support\ImageUpload::RULE,
        ], [
            'name.required' => 'Tên loại phòng là bắt buộc.',
            'person_number.required' => 'Sức chứa tiêu chuẩn là bắt buộc.',
            'upload_image.image' => 'Hình ảnh phải là tệp ảnh hợp lệ.',
            'upload_image.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, webp, gif.',
            'upload_image.max' => 'Hình ảnh không được vượt quá 5MB.',
        ]);

        $image = $request->input('image', $type->image ?: 'room-1.jpg');
        if ($request->hasFile('upload_image') && $request->file('upload_image')->isValid()) {
            $file = $request->file('upload_image');
            $image = \App\Support\ImageUpload::store($file);
        }

        $type->update([
            'name' => $request->input('name'),
            'person_number' => (int)$request->input('person_number', $type->person_number ?: 2),
            'bed_type' => $request->input('bed_type', $type->bed_type),
            'description' => $request->input('description'),
            'image' => $image,
        ]);

        return redirect()->route('admin.room_type')
            ->with('success', 'Đã cập nhật loại phòng thành công!');
    }

    public function destroy($id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.room_type')
                ->with('error', 'Tài khoản Nhân viên không có quyền xóa loại phòng. Vui lòng liên hệ Quản lý!');
        }
        $type = RoomTypeModel::findOrFail($id);
        $roomCount = RoomModel::where('room_type_id', $type->id)->count();

        if ($roomCount > 0) {
            return redirect()->route('admin.room_type')
                ->with('error', "Không thể xóa loại phòng \"{$type->name}\" vì đang có {$roomCount} phòng thuộc loại này!");
        }

        $type->delete();
        return redirect()->route('admin.room_type')
            ->with('success', 'Đã xóa loại phòng thành công!');
    }
}
