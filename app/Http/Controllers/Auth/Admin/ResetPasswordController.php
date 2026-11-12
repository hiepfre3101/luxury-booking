<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChangePasswordRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        return view('admin.auth.changepassword');
    }

    public function update(ChangePasswordRequest $request)
    {
        $admin = Auth::guard('admin')->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return redirect()->back()->with('error', 'Mật khẩu hiện tại không chính xác. Vui lòng thử lại!');
        }

        if (strcmp($request->current_password, $request->new_password) === 0) {
            return redirect()->back()->with(
                'error',
                'Mật khẩu mới không được trùng với mật khẩu hiện tại!'
            );
        }

        $admin->password = Hash::make($request->new_password);
        $admin->save();

        return redirect()->back()->with('success', 'Đổi mật khẩu quản trị thành công!');
    }
}
