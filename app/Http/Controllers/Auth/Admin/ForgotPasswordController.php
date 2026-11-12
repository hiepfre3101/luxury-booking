<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResetPasswordRequest;
use App\Mail\ResetPassword;
use App\Models\Admin\AdminModel;
use App\Models\Admin\PasswordAdminReset;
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
        return view('admin.auth.forgot');
    }

    public function sendEmail(Request $request)
    {
        $this->validate(
            $request,
            [
                'email' => 'required|email|exists:admins,email',
            ],
            [
                'email.required' => 'Email là bắt buộc',
                'email.email' => 'Email chưa đúng định dạng',
                'email.exists' => 'Email không tồn tại trong hệ thống quản trị',
            ]
        );

        $email = $request->email;
        $admin = AdminModel::where('email', $email)->first();

        if ($admin) {
            $passwordReset = PasswordAdminReset::updateOrCreate(
                ['email' => $admin->email],
                ['token' => Str::random(60)]
            );

            try {
                Mail::to($email)->send(new ResetPassword($passwordReset->token));
            } catch (\Throwable $e) {
                Log::warning('Admin password reset mail error: ' . $e->getMessage());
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
        $data = PasswordAdminReset::where('token', $token)->firstOrFail();
        return view('admin.auth.forgot_password', ['token' => $token, 'data' => $data]);
    }

    public function resetPassword(ResetPasswordRequest $request, $token)
    {
        $data = PasswordAdminReset::where('token', $token)->firstOrFail();
        if (Carbon::parse($data->updated_at)->addMinutes(720)->isPast()) {
            $data->delete();
            return view('admin.auth.forgot_password', [
                'token' => $token,
                'message' => 'Link đặt lại mật khẩu này đã hết hạn hoặc không hợp lệ!'
            ]);
        }

        $admin = AdminModel::where('email', $data->email)->firstOrFail();
        $admin->update(['password' => Hash::make($request->password)]);
        $data->delete();

        return redirect()->route('admin.auth.login')
            ->with('message', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
    }
}
