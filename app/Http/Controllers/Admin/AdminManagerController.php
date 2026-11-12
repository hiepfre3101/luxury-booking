<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminRequest;
use App\Repositories\Admin\AdminRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminManagerController extends Controller
{
    protected $adminRepo;

    public function __construct(AdminRepository $adminRepo)
    {
        $this->adminRepo = $adminRepo;
    }

    public function show()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.contents.profile.profile', ['admin' => $admin]);
    }

    public function edit()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.contents.profile.edit', ['admin' => $admin]);
    }

    public function update(AdminRequest $request)
    {
        $admin = Auth::guard('admin')->user();
        $fullName = $request->input('full_name', $admin->full_name ?: $admin->user_name);
        $data = [
            'user_name' => $request->input('user_name', $admin->user_name),
            'name' => $fullName,
            'full_name' => $fullName,
            'email' => $request->input('email', $admin->email),
            'phone' => $request->input('phone', $admin->phone),
            'phone_number' => $request->input('phone', $admin->phone),
            'address' => $request->input('address', $admin->address),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }

        $admin->update($data);

        return redirect()->route('admin.profile')
            ->with('success', 'Đã cập nhật hồ sơ quản trị viên thành công!');
    }
}
