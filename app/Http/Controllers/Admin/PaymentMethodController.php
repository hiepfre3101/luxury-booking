<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\PaymentModel;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));

        $payments = PaymentModel::withCount('bookings')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('payment_code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.payment.index', compact('payments', 'search'));
    }

    public function create()
    {
        return view('admin.contents.payment.create');
    }

    public function store(Request $request)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.payment')
                ->with('error', 'Tài khoản Nhân viên không có quyền thêm phương thức thanh toán. Vui lòng liên hệ Quản lý!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Tên phương thức thanh toán là bắt buộc.',
        ]);

        $codeVal = strtoupper($request->input('code', $request->input('payment_code', 'CASH')));
        PaymentModel::create([
            'name' => $request->input('name'),
            'code' => $codeVal,
            'payment_code' => $codeVal,
            'description' => $request->input('description', 'Thanh toán an toàn'),
            'is_active' => $request->has('is_active') ? (int)$request->input('is_active') : 1,
        ]);

        return redirect()->route('admin.payment')
            ->with('success', 'Đã thêm phương thức thanh toán mới thành công!');
    }

    public function edit($id)
    {
        $payment = PaymentModel::findOrFail($id);
        return view('admin.contents.payment.edit', compact('payment'));
    }

    public function update(Request $request, $id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.payment')
                ->with('error', 'Tài khoản Nhân viên không có quyền thay đổi phương thức thanh toán. Vui lòng liên hệ Quản lý!');
        }

        $payment = PaymentModel::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        $codeVal = strtoupper($request->input('code', $request->input('payment_code', $payment->code ?: 'CASH')));
        $payment->update([
            'name' => $request->input('name'),
            'code' => $codeVal,
            'payment_code' => $codeVal,
            'description' => $request->input('description', $payment->description),
            'is_active' => $request->has('is_active') ? (int)$request->input('is_active') : 0,
        ]);

        return redirect()->route('admin.payment')
            ->with('success', 'Đã cập nhật phương thức thanh toán thành công!');
    }

    public function destroy($id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.payment')
                ->with('error', 'Tài khoản Nhân viên không có quyền xóa phương thức thanh toán. Vui lòng liên hệ Quản lý!');
        }
        $payment = PaymentModel::findOrFail($id);
        $bookingCount = BookingModel::where('payment_id', $payment->id)->count();

        if ($bookingCount > 0) {
            return redirect()->route('admin.payment')
                ->with('error', "Không thể xóa phương thức \"{$payment->name}\" vì đang có {$bookingCount} đơn đặt phòng sử dụng!");
        }

        $payment->delete();
        return redirect()->route('admin.payment')
            ->with('success', 'Đã xóa phương thức thanh toán thành công!');
    }
}
