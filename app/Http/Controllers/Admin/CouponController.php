<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\CouponModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));
        $isActive = $request->input('is_active');

        $coupons = CouponModel::when($search !== '', function ($q) use ($search) {
            $q->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%");
        })
            ->when($isActive !== null && $isActive !== '', function ($q) use ($isActive) {
                $q->where('is_active', (int)$isActive);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.coupon.index', compact('coupons', 'search', 'isActive'));
    }

    public function create()
    {
        return view('admin.contents.coupon.create');
    }

    public function store(Request $request)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.coupon')
                ->with('error', 'Tài khoản Nhân viên không có quyền tạo mới Mã giảm giá. Vui lòng liên hệ Quản lý!');
        }

        $request->merge(['code' => strtoupper(trim((string)$request->input('code')))]);

        $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'name' => 'required|string|max:255',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->input('discount_type') === 'percent' && (float)$value > 100) {
                        $fail('Mức giảm theo phần trăm (%) không được vượt quá 100%.');
                    }
                },
            ],
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ], [
            'code.required' => 'Mã giảm giá là bắt buộc.',
            'code.unique' => 'Mã giảm giá này đã tồn tại.',
            'name.required' => 'Tên chương trình ưu đãi là bắt buộc.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
        ]);

        CouponModel::create([
            'code' => $request->input('code'),
            'name' => $request->input('name'),
            'discount_type' => $request->input('discount_type', 'percent'),
            'discount_value' => (float)$request->input('discount_value', 10),
            'min_order_amount' => (float)$request->input('min_order_amount', 0),
            'max_discount_amount' => $request->filled('max_discount_amount') ? (float)$request->input('max_discount_amount') : null,
            'usage_limit' => $request->filled('usage_limit') ? (int)$request->input('usage_limit') : 100,
            'used_count' => 0,
            'start_date' => $request->input('start_date') ?: null,
            'end_date' => $request->input('end_date') ?: null,
            'is_active' => $request->has('is_active') ? (int)$request->input('is_active') : 1,
        ]);

        return redirect()->route('admin.coupon')
            ->with('success', 'Đã tạo mã giảm giá ' . $request->input('code') . ' thành công!');
    }

    public function edit($id)
    {
        $coupon = CouponModel::findOrFail($id);
        return view('admin.contents.coupon.edit', compact('coupon'));
    }

    public function update(Request $request, $id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.coupon')
                ->with('error', 'Tài khoản Nhân viên không có quyền chỉnh sửa cấu hình Mã giảm giá. Vui lòng liên hệ Quản lý!');
        }

        $coupon = CouponModel::findOrFail($id);
        $request->merge(['code' => strtoupper(trim((string)$request->input('code')))]);

        $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($coupon->id)],
            'name' => 'required|string|max:255',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->input('discount_type') === 'percent' && (float)$value > 100) {
                        $fail('Mức giảm theo phần trăm (%) không được vượt quá 100%.');
                    }
                },
            ],
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $coupon->update([
            'code' => $request->input('code'),
            'name' => $request->input('name'),
            'discount_type' => $request->input('discount_type'),
            'discount_value' => (float)$request->input('discount_value'),
            'min_order_amount' => (float)$request->input('min_order_amount', 0),
            'max_discount_amount' => $request->filled('max_discount_amount') ? (float)$request->input('max_discount_amount') : null,
            'usage_limit' => $request->filled('usage_limit') ? (int)$request->input('usage_limit') : ($coupon->usage_limit ?: 100),
            'start_date' => $request->input('start_date') ?: null,
            'end_date' => $request->input('end_date') ?: null,
            'is_active' => $request->has('is_active') ? (int)$request->input('is_active') : 0,
        ]);

        return redirect()->route('admin.coupon')
            ->with('success', 'Đã cập nhật mã giảm giá ' . $coupon->code . ' thành công!');
    }

    public function destroy($id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.coupon')
                ->with('error', 'Tài khoản Nhân viên không có quyền xóa Mã giảm giá. Vui lòng liên hệ Quản lý!');
        }

        $coupon = CouponModel::findOrFail($id);
        $activeBookingsWithCoupon = \App\Models\Frontend\BookingModel::where('coupon_code', $coupon->code)
            ->whereIn('status', \App\Models\Frontend\BookingModel::ACTIVE_STATUSES)
            ->count();

        if ($activeBookingsWithCoupon > 0) {
            $coupon->update(['is_active' => 0]);
            return redirect()->route('admin.coupon')
                ->with('warning', "Mã giảm giá \"{$coupon->code}\" đang được áp dụng cho {$activeBookingsWithCoupon} đơn đặt phòng hiệu lực nên đã được chuyển sang trạng thái \"Tạm ngừng\" để bảo toàn dữ liệu đối soát.");
        }

        $coupon->delete();

        return redirect()->route('admin.coupon')
            ->with('success', 'Đã xóa mã giảm giá thành công!');
    }
}
