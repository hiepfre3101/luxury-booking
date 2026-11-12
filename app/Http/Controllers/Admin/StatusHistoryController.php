<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\BookingStatusHistoryModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatusHistoryController extends Controller
{
    /**
     * Chỉ Super Admin mới có quyền hiệu chỉnh hoặc xóa ghi chú kiểm toán bổ sung.
     */
    protected function ensureSuperAdmin(): void
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin || !$admin->isSuperAdmin()) {
            abort(403, 'Chỉ Super Admin mới có quyền quản lý nâng cao đối với nhật ký trạng thái.');
        }
    }

    /**
     * Kiểm tra bản ghi nhật ký gốc do hệ thống/luồng nghiệp vụ tự động sinh ra (bất biến - Append-Only).
     */
    protected function isImmutableSystemAuditLog(BookingStatusHistoryModel $history): bool
    {
        return $history->from_status === null
            || in_array($history->changed_by_type, ['system', 'guest'], true);
    }

    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));
        $toStatus = $request->input('to_status');

        $histories = BookingStatusHistoryModel::with('booking')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('note', 'like', "%{$search}%")
                    ->orWhereHas('booking', function ($bq) use ($search) {
                        $bq->where('booking_code', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            })
            ->when(!empty($toStatus), function ($q) use ($toStatus) {
                $q->where('to_status', $toStatus);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.status_history.index', compact('histories', 'search', 'toStatus'));
    }

    public function create()
    {
        $bookings = BookingModel::orderByDesc('id')->limit(100)->get();
        return view('admin.contents.status_history.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|integer|exists:booking,id',
            'to_status' => 'required|string|max:30',
            'note' => 'required|string|max:1000',
        ], [
            'booking_id.required' => 'Vui lòng chọn đơn đặt phòng.',
            'to_status.required' => 'Vui lòng chọn trạng thái.',
            'note.required' => 'Nội dung ghi chú xử lý là bắt buộc.',
        ]);

        BookingStatusHistoryModel::create([
            'booking_id' => (int)$request->input('booking_id'),
            'from_status' => $request->input('from_status'),
            'to_status' => $request->input('to_status'),
            'changed_by_type' => $request->input('changed_by_type', 'admin'),
            'changed_by_id' => Auth::guard('admin')->id(),
            'note' => $request->input('note'),
        ]);

        return redirect()->route('admin.status_history')
            ->with('success', 'Đã thêm nhật ký xử lý đơn đặt phòng thành công!');
    }

    public function edit($id)
    {
        $this->ensureSuperAdmin();
        $history = BookingStatusHistoryModel::with('booking')->findOrFail($id);
        $bookings = BookingModel::orderByDesc('id')->limit(100)->get();

        return view('admin.contents.status_history.edit', compact('history', 'bookings'));
    }

    public function update(Request $request, $id)
    {
        $this->ensureSuperAdmin();
        $history = BookingStatusHistoryModel::findOrFail($id);

        if ($this->isImmutableSystemAuditLog($history)) {
            return redirect()->route('admin.status_history')
                ->with('error', 'Không thể chỉnh sửa nhật ký gốc do hệ thống/khách hàng tự động phát sinh nhằm bảo toàn tính bất biến của dữ liệu kiểm toán.');
        }

        $request->validate([
            'booking_id' => 'required|integer|exists:booking,id',
            'to_status' => 'required|string|max:30',
            'note' => 'required|string|max:1000',
        ]);

        $history->update([
            'booking_id' => (int)$request->input('booking_id'),
            'from_status' => $request->input('from_status'),
            'to_status' => $request->input('to_status'),
            'changed_by_type' => $request->input('changed_by_type', $history->changed_by_type ?: 'admin'),
            'note' => $request->input('note'),
        ]);

        return redirect()->route('admin.status_history')
            ->with('success', 'Đã cập nhật nhật ký xử lý đơn đặt phòng thành công!');
    }

    public function destroy($id)
    {
        $this->ensureSuperAdmin();
        $history = BookingStatusHistoryModel::findOrFail($id);

        if ($this->isImmutableSystemAuditLog($history)) {
            return redirect()->route('admin.status_history')
                ->with('error', 'Không thể xóa nhật ký gốc do hệ thống/khách hàng tự động phát sinh nhằm bảo toàn tính bất biến của dữ liệu kiểm toán.');
        }

        $history->delete();

        return redirect()->route('admin.status_history')
            ->with('success', 'Đã xóa bản ghi nhật ký trạng thái thành công!');
    }
}
