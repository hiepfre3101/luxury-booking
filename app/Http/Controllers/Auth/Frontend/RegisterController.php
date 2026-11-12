<?php

namespace App\Http\Controllers\Auth\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\RegisterRequest;
use App\Repositories\Frontend\GuestRepository;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    protected $guestRepo;

    public function __construct(GuestRepository $guestRepo)
    {
        $this->middleware('guest');
        $this->guestRepo = $guestRepo;
    }

    public function index()
    {
        return redirect()->route('register.create');
    }

    public function create()
    {
        return view('frontend.auth.register');
    }

    public function store(RegisterRequest $request)
    {
        $data = $request->all();
        $nameVal = $data['name'] ?? ($data['full_name'] ?? ($data['user_name'] ?? 'Khách hàng'));
        $phoneVal = $data['phone'] ?? ($data['phone_number'] ?? '');

        $dataInsert = [
            'name' => $nameVal,
            'full_name' => $nameVal,
            'user_name' => $data['user_name'] ?? $nameVal,
            'email' => $data['email'],
            'phone' => $phoneVal,
            'phone_number' => $phoneVal,
            'address' => $data['address'] ?? '',
            'password' => Hash::make($data['password']),
            'is_active' => 1,
        ];

        $this->guestRepo->create($dataInsert);

        return redirect()->route('login')
            ->with('message', 'Đăng ký tài khoản thành công! Vui lòng đăng nhập.');
    }
}
