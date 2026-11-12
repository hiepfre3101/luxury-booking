<?php

namespace App\Http\Controllers\Admin;

use App\Exports\Admin\GuestExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FileRequest;
use App\Http\Requests\Frontend\GuestRequest;
use App\Imports\Admin\GuestImport;
use App\Models\Frontend\BookingModel;
use App\Models\Frontend\GuestModel;
use App\Models\Frontend\StarRatingModel;
use App\Repositories\Frontend\GuestRepository;
use App\Repositories\Frontend\StarRatingRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class GuestController extends Controller
{
    protected $guestRepo;
    protected $starRatingRepo;

    public function __construct(GuestRepository $guestRepo, StarRatingRepository $starRatingRepo)
    {
        $this->guestRepo = $guestRepo;
        $this->starRatingRepo = $starRatingRepo;
    }

    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));
        $isActive = $request->input('is_active');

        $guests = GuestModel::withCount(['bookings', 'starRatings'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('user_name', 'like', "%{$search}%")
                        ->orWhere('full_name', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($isActive !== null && $isActive !== '', function ($q) use ($isActive) {
                $q->where('is_active', (int)$isActive);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.contents.guest.index', compact('guests', 'search', 'isActive'));
    }

    public function show($id)
    {
        $guest = GuestModel::with([
            'bookings' => function ($q) {
                $q->with(['hotel', 'room.roomType'])->orderByDesc('id');
            },
            'starRatings.booking.room',
        ])->findOrFail($id);

        return view('admin.contents.guest.show', compact('guest'));
    }

    public function getStarRating($id)
    {
        return redirect()->route('admin.star_rating', ['guest_id' => $id]);
    }

    public function create()
    {
        return view('admin.contents.guest.submit');
    }

    public function edit($id)
    {
        $guest = GuestModel::findOrFail($id);
        return view('admin.contents.guest.edit', compact('guest'));
    }

    public function store(GuestRequest $request)
    {
        $fullName = $request->input('full_name') ?: trim($request->input('first_name', '') . ' ' . $request->input('last_name', ''));
        if (empty($fullName)) {
            $fullName = $request->input('user_name');
        }

        GuestModel::create([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'name' => $fullName,
            'full_name' => $fullName,
            'user_name' => $request->input('user_name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'phone_number' => $request->input('phone'),
            'address' => $request->input('address'),
            'image' => $request->input('image', 'person_1.jpg'),
            'is_active' => $request->has('is_active') ? (int)$request->input('is_active') : 1,
            'password' => Hash::make($request->input('password') ?: '12345678'),
        ]);

        return redirect()->route('admin.guest')
            ->with('success', 'Đã thêm khách hàng mới thành công!');
    }

    public function update(GuestRequest $request, $id)
    {
        $guest = GuestModel::findOrFail($id);

        $fullName = $request->input('full_name') ?: trim($request->input('first_name', '') . ' ' . $request->input('last_name', ''));
        if (empty($fullName)) {
            $fullName = $request->input('user_name', $guest->user_name);
        }

        $dataUpdate = [
            'first_name' => $request->input('first_name', $guest->first_name),
            'last_name' => $request->input('last_name', $guest->last_name),
            'name' => $fullName,
            'full_name' => $fullName,
            'user_name' => $request->input('user_name', $guest->user_name),
            'email' => $request->input('email', $guest->email),
            'phone' => $request->input('phone', $guest->phone),
            'phone_number' => $request->input('phone', $guest->phone),
            'address' => $request->input('address', $guest->address),
            'image' => $request->input('image', $guest->image ?: 'person_1.jpg'),
            'is_active' => $request->has('is_active') ? (int)$request->input('is_active') : $guest->is_active,
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($request->input('password'));
        }

        $guest->update($dataUpdate);

        return redirect()->route('admin.guest')
            ->with('success', 'Đã cập nhật thông tin khách hàng thành công!');
    }

    public function toggleStatus($id)
    {
        $guest = GuestModel::findOrFail($id);
        $guest->is_active = !$guest->is_active;
        $guest->save();

        $msg = $guest->is_active ? 'Đã mở khóa tài khoản khách hàng.' : 'Đã tạm khóa tài khoản khách hàng.';
        return redirect()->back()->with('success', $msg);
    }

    public function destroy($id)
    {
        $guest = GuestModel::findOrFail($id);

        $activeBookings = BookingModel::where('guest_id', $guest->id)
            ->whereIn('status', BookingModel::ACTIVE_STATUSES)
            ->count();

        if ($activeBookings > 0) {
            return redirect()->route('admin.guest')
                ->with('error', "Không thể xóa khách hàng \"{$guest->display_name}\" vì đang có {$activeBookings} đơn đặt phòng còn hiệu lực!");
        }

        $totalBookings = BookingModel::where('guest_id', $guest->id)->count();
        if ($totalBookings > 0) {
            $guest->update(['is_active' => 0]);
            return redirect()->route('admin.guest')
                ->with('warning', "Khách hàng \"{$guest->display_name}\" đã có {$totalBookings} lịch sử đặt phòng nên hệ thống đã khóa tài khoản thay vì xóa vĩnh viễn để bảo toàn lịch sử.");
        }

        StarRatingModel::where('guest_id', $guest->id)->delete();
        $guest->delete();

        return redirect()->route('admin.guest')
            ->with('success', 'Đã xóa tài khoản khách hàng thành công!');
    }

    public function import(FileRequest $request)
    {
        Excel::import(new GuestImport(), $request->file('select_file'));
        return redirect()->route('admin.guest')->with('success', 'Nhập danh sách khách hàng thành công!');
    }

    public function export()
    {
        return Excel::download(new GuestExport(), 'guests.xlsx');
    }
}
