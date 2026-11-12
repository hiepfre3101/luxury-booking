<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HotelRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id') ?? $this->input('id');
        return [
            'province_id' => 'required|integer',
            'category_id' => 'required|integer',
            'hotel_name' => [
                'required',
                'max:255',
                Rule::unique('hotels', 'name')->ignore($id),
            ],
            'hotel_phone' => 'required|max:50',
            'hotel_email' => 'required|email|max:255',
            'hotel_image' => $id ? 'nullable' : 'nullable',
            'upload_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ];
    }

    public function attributes()
    {
        return [
            'province_id' => 'Tỉnh/Thành phố',
            'category_id' => 'Loại chỗ nghỉ',
            'hotel_name' => 'Tên khách sạn / chỗ nghỉ',
            'hotel_phone' => 'Điện thoại',
            'hotel_email' => 'Email',
            'hotel_image' => 'Ảnh đại diện',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute là bắt buộc',
            'max' => ':attribute không quá :max ký tự',
            'email' => ':attribute không đúng định dạng',
            'unique' => ':attribute đã tồn tại. Vui lòng nhập tên khác',
        ];
    }
}
