<?php

namespace App\Http\Controllers\Auth\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ResetPasswordRequest;
use App\Mail\UserResetPassword;
use App\Models\Frontend\GuestModel;
use App\Models\Frontend\PasswordGuestReset;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function getEmail()
    {
        return view('frontend.auth.forgot');
    }

    public function sendEmail(Request $request)
    {
        $this->validate(
            $request,
            [
                'email' => 'required|email|exists:guests,email',
            ],
            [
                'email.required' => 'Email là bắt buộc',
                'email.email' => 'Email chưa đúng định dạng',
                'email.exists' => 'Email không tồn tại trong hệ thống',
            ]
        );

        $email = $request->email;
        $guest = GuestModel::where('email', $email)->first();

        if ($guest) {
            $passwordReset = PasswordGuestReset::updateOrCreate(
                ['email' => $guest->email],
                ['token' => Str::random(60)]
            );

            try {
                Mail::to($email)->send(new UserResetPassword($passwordReset->token));
            } catch (\Throwable $e) {
                Log::warning('Guest password reset mail error: ' . $e->getMessage());
            }

            return redirect()->back()->with(
                'message',
                'Một đường link đặt lại mật khẩu đã được gửi đến email của bạn!'
            );
        }

        return redirect()->back()->with('error', 'Không tìm thấy email');
    }

    public function getReset($token)
    {
        $data = PasswordGuestReset::where('token', $token)->firstOrFail();
        return view('frontend.auth.forgot_password', ['token' => $token, 'data' => $data]);
    }

    public function resetPassword(ResetPasswordRequest $request, $token)
    {
        $data = PasswordGuestReset::where('token', $token)->firstOrFail();
        if (Carbon::parse($data->updated_at)->addMinutes(720)->isPast()) {
            $data->delete();
            return view('frontend.auth.forgot_password', [
                'token' => $token,
                'message' => 'Link đặt lại mật khẩu này đã hết hạn hoặc không hợp lệ!'
            ]);
        }

        $guest = GuestModel::where('email', $data->email)->firstOrFail();
        $guest->update(['password' => Hash::make($request->password)]);
        $data->delete();

        return redirect()->route('login')
            ->with('message', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
    }
}
