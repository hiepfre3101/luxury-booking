<?php

namespace App\Http\Requests\Admin;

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
        ];
    }

    public function attributes()
    {
        return [
            'country_name' => 'Tên Quốc gia',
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
