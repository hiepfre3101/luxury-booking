<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ChangePasswordRequest;
use App\Http\Requests\Frontend\GuestRequest;
use App\Models\Frontend\UserNotificationModel;
use App\Repositories\Frontend\GuestRepository;
use App\Repositories\Frontend\StarRatingRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GuestManagerController extends Controller
{
    protected $starRepo;
    protected $guestRepo;

    public function __construct(
        StarRatingRepository $starRepo,
        GuestRepository $guestRepo
    ) {
        $this->starRepo = $starRepo;
        $this->guestRepo = $guestRepo;
    }

    public function show()
    {
        $guest = Auth::guard('web')->user();
        $notifications = UserNotificationModel::where('guest_id', $guest->id)
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        return view('frontend.contents.profile.profile', compact('guest', 'notifications'));
    }

    public function edit()
    {
        $guest = Auth::guard('web')->user();
        return view('frontend.contents.profile.edit', compact('guest'));
    }

    public function update(GuestRequest $request)
    {
        $guest = Auth::guard('web')->user();

        $fullName = $request->input('full_name')
            ?: ($request->input('name') ?: trim($request->input('first_name', '') . ' ' . $request->input('last_name', '')));
        if (empty($fullName)) {
            $fullName = $request->input('user_name', $guest->user_name);
        }

        $phoneVal = $request->input('phone', $request->input('phone_number', $guest->phone));

        $dataUpdate = [
            'first_name' => $request->input('first_name', $guest->first_name),
            'last_name' => $request->input('last_name', $guest->last_name),
            'full_name' => $fullName,
            'name' => $fullName,
            'user_name' => $request->input('user_name', $guest->user_name),
            'email' => $request->input('email', $guest->email),
            'phone' => $phoneVal,
            'phone_number' => $phoneVal,
            'address' => $request->input('address', $guest->address),
        ];

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $imageName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $imageName);
            $dataUpdate['image'] = $imageName;
        } elseif ($request->filled('image') && is_string($request->input('image'))) {
            $dataUpdate['image'] = $request->input('image');
        }

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($request->input('password'));
        }

        $guest->update($dataUpdate);

        return redirect()->route('profile')
            ->with('success', 'Đã cập nhật hồ sơ cá nhân thành công!');
    }

    public function editPassword()
    {
        return view('frontend.auth.changepassword');
    }

    public function updatePassword(ChangePasswordRequest $request)
    {
        $user = Auth::guard('web')->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Mật khẩu hiện tại không chính xác. Vui lòng thử lại!');
        }

        if (strcmp($request->current_password, $request->new_password) === 0) {
            return redirect()->back()->with('error', 'Mật khẩu mới không được trùng với mật khẩu hiện tại!');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Đổi mật khẩu thành công!');
    }

    public function markNotificationsRead()
    {
        $guestId = Auth::guard('web')->id();
        UserNotificationModel::where('guest_id', $guestId)->update(['is_read' => true]);

        return redirect()->back()->with('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }
}
