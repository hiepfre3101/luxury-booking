<?php

namespace App\Http\Requests\Frontend;

use App\Support\ImageUpload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class GuestRequest extends FormRequest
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
        if (!$this->filled('phone') && $this->filled('phone_number')) {
            $this->merge(['phone' => $this->input('phone_number')]);
        }
    }

    public function rules()
    {
        $guestId = $this->is('admin/*')
            ? $this->route('id')
            : (Auth::guard('web')->id() ?: (Auth::id() ?: $this->route('id')));

        return [
            'user_name' => 'required|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('guests', 'email')->ignore($guestId),
            ],
            'password' => 'nullable|min:6',
            'phone' => 'nullable|max:30',
            'address' => 'nullable|max:255',
            // Ảnh đại diện: khi có file thì bắt buộc là ảnh thật (chặn upload .php, .html...)
            'image' => $this->hasFile('image') ? ImageUpload::RULE : 'nullable|string|max:255',
        ];
    }

    public function attributes()
    {
        return [
            'user_name' => 'Họ và tên',
            'email' => 'Email',
            'password' => 'Mật khẩu',
            'phone' => 'Số điện thoại',
            'address' => 'Địa chỉ',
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
            'image.image' => 'Ảnh đại diện phải là tệp hình ảnh.',
            'image.mimes' => 'Ảnh đại diện phải có định dạng: jpeg, png, jpg, webp, gif.',
            'image.max' => 'Ảnh đại diện không được vượt quá 5MB.',
        ];
    }
}
