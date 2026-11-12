<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            if (isset($admin->is_active) && !$admin->is_active) {
                Auth::guard('admin')->logout();
                return redirect()->route('admin.auth.login')
                    ->with('error', 'Tài khoản quản trị đã bị vô hiệu hóa.');
            }
            return $next($request);
        }

        return redirect()->route('admin.auth.login');
    }
}
