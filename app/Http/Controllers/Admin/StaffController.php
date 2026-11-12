<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\AdminModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));
        $role = $request->input('role');

        $admins = AdminModel::when($search !== '', function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('user_name', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        })
            ->when(!empty($role), function ($q) use ($role) {
                $q->where('role', $role);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.staff.index', compact('admins', 'search', 'role'));
    }

    public function create()
    {
        return view('admin.contents.staff.create');
    }

    public function store(Request $request)
    {
        $currentAdmin = Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isSuperAdmin()) {
            return redirect()->route('admin.staff')
                ->with('error', 'Chỉ Tổng Quản Trị (Super Admin) mới có quyền tạo mới tài khoản nhân sự quản trị!');
        }

        $request->validate([
            'user_name' => 'required|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'phone' => 'nullable|string|max:30',
            'role' => 'nullable|string|max:50',
            'password' => 'required|string|min:6',
        ], [
            'user_name.required' => 'Tên đăng nhập là bắt buộc.',
            'email.required' => 'Email là bắt buộc.',
            'email.unique' => 'Email quản trị viên này đã tồn tại.',
            'password.required' => 'Mật khẩu là bắt buộc.',
            'password.min' => 'Mật khẩu tối thiểu 6 ký tự.',
        ]);

        $fullName = $request->input('full_name') ?: $request->input('user_name');
        AdminModel::create([
            'user_name' => $request->input('user_name'),
            'name' => $fullName,
            'full_name' => $fullName,
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'phone_number' => $request->input('phone'),
            'role' => $request->input('role', 'admin'),
            'is_active' => $request->has('is_active') ? (int)$request->input('is_active') : 1,
            'password' => Hash::make($request->input('password')),
            'image' => $request->input('image', 'person_1.jpg'),
        ]);

        return redirect()->route('admin.staff')
            ->with('success', 'Đã thêm tài khoản quản trị viên thành công!');
    }

    public function edit($id)
    {
        $staff = AdminModel::findOrFail($id);
        return view('admin.contents.staff.edit', compact('staff'));
    }

    public function update(Request $request, $id)
    {
        $currentAdmin = Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isSuperAdmin()) {
            return redirect()->route('admin.staff')
                ->with('error', 'Chỉ Tổng Quản Trị (Super Admin) mới có quyền chỉnh sửa phân quyền nhân sự quản trị!');
        }

        $staff = AdminModel::findOrFail($id);

        $request->validate([
            'user_name' => 'required|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($staff->id)],
            'phone' => 'nullable|string|max:30',
            'role' => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6',
        ]);

        $fullName = $request->input('full_name') ?: $request->input('user_name');
        $dataUpdate = [
            'user_name' => $request->input('user_name'),
            'name' => $fullName,
            'full_name' => $fullName,
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'phone_number' => $request->input('phone'),
            'role' => $request->input('role', $staff->role ?: 'admin'),
            'is_active' => $request->has('is_active') ? (int)$request->input('is_active') : $staff->is_active,
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($request->input('password'));
        }

        $staff->update($dataUpdate);

        return redirect()->route('admin.staff')
            ->with('success', 'Đã cập nhật tài khoản quản trị viên thành công!');
    }

    public function destroy($id)
    {
        $currentAdmin = Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isSuperAdmin()) {
            return redirect()->route('admin.staff')
                ->with('error', 'Chỉ Tổng Quản Trị (Super Admin) mới có quyền xóa tài khoản nhân sự quản trị!');
        }

        $staff = AdminModel::findOrFail($id);

        if (Auth::guard('admin')->id() === $staff->id) {
            return redirect()->route('admin.staff')
                ->with('error', 'Bạn không thể tự xóa tài khoản quản trị đang đăng nhập!');
        }

        if (AdminModel::count() <= 1) {
            return redirect()->route('admin.staff')
                ->with('error', 'Hệ thống phải có ít nhất 1 tài khoản quản trị viên!');
        }

        $staff->delete();
        return redirect()->route('admin.staff')
            ->with('success', 'Đã xóa tài khoản quản trị viên thành công!');
    }
}
