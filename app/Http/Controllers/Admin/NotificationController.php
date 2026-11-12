<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\GuestModel;
use App\Models\Frontend\UserNotificationModel;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));
        $isRead = $request->input('is_read');

        $notifications = UserNotificationModel::with(['guest', 'booking'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('guest', function ($gq) use ($search) {
                        $gq->where('user_name', 'like', "%{$search}%")
                            ->orWhere('full_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            })
            ->when($isRead !== null && $isRead !== '', function ($q) use ($isRead) {
                $q->where('is_read', (int)$isRead);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.notification.index', compact('notifications', 'search', 'isRead'));
    }

    public function create()
    {
        $guests = GuestModel::orderBy('user_name')->get();
        $bookings = BookingModel::orderByDesc('id')->limit(100)->get();

        return view('admin.contents.notification.create', compact('guests', 'bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|integer|exists:guests,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ], [
            'guest_id.required' => 'Vui lòng chọn khách hàng nhận thông báo.',
            'title.required' => 'Tiêu đề thông báo là bắt buộc.',
            'message.required' => 'Nội dung thông báo là bắt buộc.',
        ]);

        UserNotificationModel::create([
            'guest_id' => (int)$request->input('guest_id'),
            'booking_id' => $request->input('booking_id') ?: null,
            'title' => $request->input('title'),
            'message' => $request->input('message'),
            'type' => $request->input('type', 'system_notice'),
            'is_read' => $request->has('is_read') ? (int)$request->input('is_read') : 0,
        ]);

        return redirect()->route('admin.notification')
            ->with('success', 'Đã gửi thông báo đến khách hàng thành công!');
    }

    public function edit($id)
    {
        $notification = UserNotificationModel::findOrFail($id);
        $guests = GuestModel::orderBy('user_name')->get();
        $bookings = BookingModel::orderByDesc('id')->limit(100)->get();

        return view('admin.contents.notification.edit', compact('notification', 'guests', 'bookings'));
    }

    public function update(Request $request, $id)
    {
        $notification = UserNotificationModel::findOrFail($id);

        $request->validate([
            'guest_id' => 'required|integer|exists:guests,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $notification->update([
            'guest_id' => (int)$request->input('guest_id'),
            'booking_id' => $request->input('booking_id') ?: null,
            'title' => $request->input('title'),
            'message' => $request->input('message'),
            'type' => $request->input('type', $notification->type ?: 'system_notice'),
            'is_read' => $request->has('is_read') ? (int)$request->input('is_read') : 0,
        ]);

        return redirect()->route('admin.notification')
            ->with('success', 'Đã cập nhật thông báo thành công!');
    }

    public function destroy($id)
    {
        $notification = UserNotificationModel::findOrFail($id);
        $notification->delete();

        return redirect()->route('admin.notification')
            ->with('success', 'Đã xóa thông báo thành công!');
    }
}
