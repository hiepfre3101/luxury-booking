<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\HotelModel;
use App\Models\Admin\RoomModel;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\GuestModel;
use App\Models\Frontend\StarRatingModel;
use Illuminate\Http\Request;

class StarRatingController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));
        $status = $request->input('status');
        $rating = $request->input('rating');
        $guestId = $request->input('guest_id');

        $star_ratings = StarRatingModel::with(['guest', 'booking.room.hotel', 'room', 'hotel'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('comment', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('admin_reply', 'like', "%{$search}%")
                        ->orWhereHas('guest', function ($gq) use ($search) {
                            $gq->where('name', 'like', "%{$search}%")
                                ->orWhere('user_name', 'like', "%{$search}%")
                                ->orWhere('full_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when(!empty($status), function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when(!empty($rating), function ($q) use ($rating) {
                $q->where('rating', (int)$rating);
            })
            ->when(!empty($guestId), function ($q) use ($guestId) {
                $q->where('guest_id', (int)$guestId);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.star_rating.index', compact(
            'star_ratings',
            'search',
            'status',
            'rating',
            'guestId'
        ));
    }

    public function create()
    {
        $guests = GuestModel::orderBy('user_name')->get();
        $bookings = BookingModel::with(['room', 'hotel'])->orderByDesc('id')->limit(50)->get();
        $rooms = RoomModel::with('hotel')->orderBy('id')->get();
        $hotels = HotelModel::orderBy('name')->get();

        return view('admin.contents.star_rating.create', compact('guests', 'bookings', 'rooms', 'hotels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|integer|exists:guests,id',
            'booking_id' => 'required|integer|exists:booking,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:2000',
        ], [
            'guest_id.required' => 'Vui lòng chọn khách hàng.',
            'booking_id.required' => 'Vui lòng chọn đơn đặt phòng.',
            'comment.required' => 'Nội dung đánh giá là bắt buộc.',
        ]);

        $booking = BookingModel::find($request->input('booking_id'));

        StarRatingModel::updateOrCreate(
            ['booking_id' => (int)$request->input('booking_id')],
            [
                'guest_id' => (int)$request->input('guest_id'),
                'hotel_id' => $booking ? $booking->hotel_id : $request->input('hotel_id'),
                'room_id' => $booking ? $booking->room_id : $request->input('room_id'),
                'rating' => (int)$request->input('rating', 5),
                'comment' => $request->input('comment'),
                'status' => $request->input('status', 'approved'),
                'admin_reply' => $request->input('admin_reply'),
            ]
        );

        return redirect()->route('admin.star_rating')
            ->with('success', 'Đã thêm đánh giá phòng thành công!');
    }

    public function edit($id)
    {
        $review = StarRatingModel::with(['guest', 'booking.room.hotel'])->findOrFail($id);
        $guests = GuestModel::orderBy('user_name')->get();
        $bookings = BookingModel::with(['room', 'hotel'])->orderByDesc('id')->limit(50)->get();

        return view('admin.contents.star_rating.edit', compact('review', 'guests', 'bookings'));
    }

    public function update(Request $request, $id)
    {
        $review = StarRatingModel::findOrFail($id);

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:2000',
            'status' => 'required|in:approved,pending,hidden',
        ]);

        $review->update([
            'rating' => (int)$request->input('rating', $review->rating),
            'comment' => $request->input('comment', $review->comment),
            'status' => $request->input('status', $review->status),
            'admin_reply' => $request->input('admin_reply'),
        ]);

        return redirect()->route('admin.star_rating')
            ->with('success', 'Đã cập nhật và kiểm duyệt đánh giá thành công!');
    }

    public function toggleModeration($id)
    {
        $review = StarRatingModel::findOrFail($id);
        $review->status = $review->status === 'approved' ? 'hidden' : 'approved';
        $review->save();

        return redirect()->back()
            ->with('success', 'Đã chuyển trạng thái hiển thị đánh giá sang: ' . $review->status_label);
    }

    public function destroy($id)
    {
        $review = StarRatingModel::findOrFail($id);
        $review->delete();

        return redirect()->route('admin.star_rating')
            ->with('success', 'Đã xóa đánh giá thành công!');
    }
}
