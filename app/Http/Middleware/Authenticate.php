<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Auth;

class Authenticate extends Middleware
{
    /**
     * Handle an incoming request and verify account active status.
     */
    public function handle($request, Closure $next, ...$guards)
    {
        $this->authenticate($request, $guards);

        foreach ($guards as $guard) {
            $user = Auth::guard($guard)->user();
            if ($user && isset($user->is_active) && !$user->is_active) {
                Auth::guard($guard)->logout();
                if ($guard === 'admin') {
                    return redirect()->route('admin.auth.login')
                        ->with('error', 'Tài khoản quản trị của bạn đã bị khóa.');
                }
                return redirect()->route('login')
                    ->with('error', 'Tài khoản của bạn đã bị tạm khóa. Vui lòng liên hệ bộ phận hỗ trợ.');
            }
        }

        // Check default guard if no guard specified
        if (empty($guards)) {
            $user = Auth::guard('web')->user();
            if ($user && isset($user->is_active) && !$user->is_active) {
                Auth::guard('web')->logout();
                return redirect()->route('login')
                    ->with('error', 'Tài khoản của bạn đã bị tạm khóa. Vui lòng liên hệ bộ phận hỗ trợ.');
            }
        }

        return $next($request);
    }

    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.auth.login');
            }
            return route('login');
        }
    }
}
