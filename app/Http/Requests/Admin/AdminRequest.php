<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'password' => 'nullable|min:6',
            'phone' => 'nullable|max:30',
        ];
    }

    public function attributes()
    {
        return [
            'user_name' => 'Tên đăng nhập',
            'email' => 'Email',
            'password' => 'Mật khẩu',
            'phone' => 'Số điện thoại',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute là bắt buộc',
            'max' => ':attribute không quá :max ký tự',
            'min' => ':attribute tối thiểu :min ký tự',
            'email' => ':attribute không đúng định dạng',
            'unique' => ':attribute đã tồn tại. Vui lòng nhập email khác',
        ];
    }
}
