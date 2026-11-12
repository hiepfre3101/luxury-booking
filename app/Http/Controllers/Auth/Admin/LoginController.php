<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Models\Admin\AdminModel;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:admin')->except('logout');
    }

    public function login()
    {
        return view('admin.auth.login');
    }

    public function loginAdmin(LoginRequest $request)
    {
        $throttleKey = 'admin_login|' . Str::lower($request->input('email')) . '|' . $request->ip();
        $limiter = app(RateLimiter::class);
        if ($limiter->tooManyAttempts($throttleKey, 5)) {
            $seconds = $limiter->availableIn($throttleKey);
            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', "Bạn đã thử đăng nhập sai quá nhiều lần. Vui lòng thử lại sau {$seconds} giây.");
        }

        $admin = AdminModel::where('email', $request->email)->first();
        if ($admin && isset($admin->is_active) && !$admin->is_active) {
            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Tài khoản quản trị của bạn đã bị khóa.');
        }

        if (Auth::guard('admin')->attempt(
            ['email' => $request->email, 'password' => $request->password],
            $request->boolean('remember')
        )) {
            $limiter->clear($throttleKey);
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        $limiter->hit($throttleKey, 60);

        return redirect()->back()
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'Email hoặc mật khẩu không chính xác.');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.auth.login')
            ->with('message', 'Đã đăng xuất khỏi hệ thống quản trị.');
    }
}
