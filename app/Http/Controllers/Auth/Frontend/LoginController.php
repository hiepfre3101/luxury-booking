<?php

namespace App\Http\Controllers\Auth\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\LoginRequest;
use App\Models\Frontend\GuestModel;
use App\Repositories\Frontend\GuestRepository;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    protected $guestRepo;

    public function __construct(GuestRepository $guestRepo)
    {
        $this->middleware('guest')->except('logout');
        $this->guestRepo = $guestRepo;
    }

    public function login()
    {
        return view('frontend.auth.login');
    }

    public function store(LoginRequest $request)
    {
        $throttleKey = 'guest_login|' . Str::lower($request->input('email')) . '|' . $request->ip();
        $limiter = app(RateLimiter::class);
        if ($limiter->tooManyAttempts($throttleKey, 5)) {
            $seconds = $limiter->availableIn($throttleKey);
            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', "Bạn đã thử đăng nhập sai quá nhiều lần. Vui lòng thử lại sau {$seconds} giây.");
        }

        $guest = GuestModel::where('email', $request->email)->first();
        if ($guest && isset($guest->is_active) && !$guest->is_active) {
            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Tài khoản của bạn đã bị tạm khóa. Vui lòng liên hệ quản trị viên.');
        }

        if (Auth::guard('web')->attempt(
            ['email' => $request->email, 'password' => $request->password],
            $request->boolean('remember')
        )) {
            $limiter->clear($throttleKey);
            $request->session()->regenerate();
            return redirect()->intended(route('home'))
                ->with('message', 'Đăng nhập thành công!');
        }

        $limiter->hit($throttleKey, 60);

        return redirect()->back()
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'Email hoặc mật khẩu không chính xác.');
    }

    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function handleProviderCallback($provider)
    {
        $user = Socialite::driver($provider)->user();
        $guest = $this->findOrCreateUser($user, $provider);
        Auth::login($guest, true);
        return redirect()->intended(route('home'));
    }

    public function findOrCreateUser($user, $provider)
    {
        $guest = $this->guestRepo->where('email', $user->email);
        if ($guest) {
            return $guest;
        }
        return $this->guestRepo->create([
            'user_name' => isset($user->name) ? $user->name : 'User',
            'full_name' => isset($user->name) ? $user->name : 'User',
            'email' => $user->email,
            'password' => Hash::make(Str::random(8)),
            'provider' => $provider,
            'provider_id' => $user->id,
            'is_active' => 1,
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        return redirect()->route('home')->with('message', 'Bạn đã đăng xuất thành công.');
    }
}
