<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if (!$this->filled('user_name') && $this->filled('name')) {
            $this->merge(['user_name' => $this->input('name')]);
        }
        if (!$this->filled('name') && $this->filled('user_name')) {
            $this->merge(['name' => $this->input('user_name')]);
        }
        if (!$this->filled('password_confirm') && $this->filled('password_confirmation')) {
            $this->merge(['password_confirm' => $this->input('password_confirmation')]);
        }
    }

    public function rules()
    {
        return [
            'user_name' => 'required|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('guests', 'email')->ignore($this->id),
            ],
            'password' => 'required|min:6',
            'password_confirm' => 'required|same:password',
        ];
    }

    public function attributes()
    {
        return [
            'user_name' => 'Họ tên / Tên đăng nhập',
            'email' => 'Email',
            'password' => 'Mật khẩu',
            'password_confirm' => 'Mật khẩu xác nhận',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute là bắt buộc',
            'max' => ':attribute không quá 255 ký tự',
            'min' => ':attribute tối thiểu :min ký tự',
            'email' => ':attribute không đúng định dạng',
            'same' => ':attribute không trùng khớp',
            'unique' => ':attribute đã tồn tại. Vui lòng nhập email khác',
        ];
    }
}
