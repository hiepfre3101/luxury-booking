<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\FacilityModel;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));

        $facilities = FacilityModel::when($search !== '', function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('icon', 'like', "%{$search}%");
        })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.facility.index', compact('facilities', 'search'));
    }

    public function create()
    {
        return view('admin.contents.facility.create');
    }

    public function store(Request $request)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.facility')
                ->with('error', 'Tài khoản Nhân viên không có quyền thêm tiện nghi. Vui lòng liên hệ Quản lý!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Tên tiện nghi là bắt buộc.',
        ]);

        FacilityModel::create([
            'name' => $request->input('name'),
            'icon' => $request->input('icon', 'fas fa-concierge-bell'),
            'description' => $request->input('description', 'Tiện nghi khách sạn cao cấp'),
        ]);

        return redirect()->route('admin.facility')
            ->with('success', 'Đã thêm tiện nghi mới thành công!');
    }

    public function edit($id)
    {
        $facility = FacilityModel::findOrFail($id);
        return view('admin.contents.facility.edit', compact('facility'));
    }

    public function update(Request $request, $id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.facility')
                ->with('error', 'Tài khoản Nhân viên không có quyền cập nhật tiện nghi. Vui lòng liên hệ Quản lý!');
        }

        $facility = FacilityModel::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Tên tiện nghi là bắt buộc.',
        ]);

        $facility->update([
            'name' => $request->input('name'),
            'icon' => $request->input('icon', $facility->icon ?: 'fas fa-concierge-bell'),
            'description' => $request->input('description', $facility->description),
        ]);

        return redirect()->route('admin.facility')
            ->with('success', 'Đã cập nhật tiện nghi thành công!');
    }

    public function destroy($id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.facility')
                ->with('error', 'Tài khoản Nhân viên không có quyền xóa tiện nghi. Vui lòng liên hệ Quản lý!');
        }
        $facility = FacilityModel::findOrFail($id);
        $facility->delete();

        return redirect()->route('admin.facility')
            ->with('success', 'Đã xóa tiện nghi thành công!');
    }
}
