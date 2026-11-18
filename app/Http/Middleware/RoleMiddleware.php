<?php

namespace App\Http\Middleware;

use App\Models\Admin\AdminModel;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Phân quyền theo vai trò quản trị (cột `role` của bảng admins).
 *
 * Dùng trên route: ->middleware('role:manager') hoặc ->middleware('role:super_admin').
 *   - manager     : Quản lý trở lên (manager, super_admin)
 *   - super_admin : Chỉ Tổng quản trị
 */
class RoleMiddleware
{
    const MESSAGES = [
        'manager' => 'Chức năng này chỉ dành cho Quản lý hoặc Tổng quản trị. Vui lòng liên hệ Quản lý!',
        'super_admin' => 'Chức năng này chỉ dành cho Tổng quản trị (Super Admin).',
    ];

    public function handle(Request $request, Closure $next, string $role)
    {
        /** @var AdminModel|null $admin */
        $admin = Auth::guard('admin')->user();

        $allowed = $admin && (
            ($role === 'manager' && $admin->isManagerOrAbove())
            || ($role === 'super_admin' && $admin->isSuperAdmin())
        );

        if ($allowed) {
            return $next($request);
        }

        $message = self::MESSAGES[$role] ?? 'Bạn không có quyền truy cập chức năng này.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 403);
        }

        // Quay lại trang chứa nút vừa bấm (Referer). Không dùng url()->previous() vì session cũng lưu
        // các URL vừa bị từ chối → có thể redirect qua lại giữa hai trang bị chặn.
        $referer = (string)$request->headers->get('referer', '');
        $sameHost = $referer !== '' && parse_url($referer, PHP_URL_HOST) === $request->getHost();
        $target = ($sameHost && $referer !== $request->fullUrl()) ? $referer : route('admin.dashboard');

        return redirect()->to($target)->with('error', $message);
    }
}
