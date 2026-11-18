<?php

namespace App\Http\Requests\Admin;

use App\Support\ImageUpload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CountryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id') ?? $this->input('id');
        return [
            'country_name' => [
                'required',
                'max:255',
                Rule::unique('countries', 'name')->ignore($id),
            ],
            'upload_image' => ImageUpload::RULE,
        ];
    }

    public function attributes()
    {
        return [
            'country_name' => 'Tên Quốc gia',
            'upload_image' => 'Hình ảnh',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute là bắt buộc',
            'max' => ':attribute không quá 255 ký tự',
            'unique' => ':attribute đã tồn tại. Vui lòng nhập tên khác',
            'upload_image.image' => 'Hình ảnh phải là tệp ảnh hợp lệ.',
            'upload_image.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, webp, gif.',
            'upload_image.max' => 'Hình ảnh không được vượt quá 5MB.',
        ];
    }
}
