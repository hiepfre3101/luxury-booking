<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProvinceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id') ?? $this->input('id');
        return [
            'country_id' => 'required|integer',
            'province_name' => [
                'required',
                'max:255',
                Rule::unique('provinces', 'name')->ignore($id),
            ],
            'province_image' => 'nullable',
            'upload_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ];
    }

    public function attributes()
    {
        return [
            'country_id' => 'Quốc gia',
            'province_name' => 'Tên Tỉnh/Thành phố',
            'province_image' => 'Hình ảnh',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute là bắt buộc',
            'max' => ':attribute không quá 255 ký tự',
            'unique' => ':attribute đã tồn tại. Vui lòng nhập tên khác',
        ];
    }
}
