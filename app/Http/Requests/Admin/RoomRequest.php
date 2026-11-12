<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'hotel_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'room_number' => 'required|integer|min:1',
            'room_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'area' => 'nullable|numeric|min:0',
            'capacity' => 'nullable|integer|min:1',
            'room_images' => 'nullable',
            'upload_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'upload_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ];
    }

    public function attributes()
    {
        return [
            'hotel_id' => 'Khách sạn / Chỗ nghỉ',
            'room_type_id' => 'Hạng phòng / Loại phòng',
            'room_number' => 'Số lượng phòng',
            'room_price' => 'Giá phòng mỗi đêm',
            'sale_price' => 'Giá khuyến mãi',
            'area' => 'Diện tích phòng',
            'capacity' => 'Sức chứa tối đa',
            'room_images' => 'Hình ảnh phòng',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute là bắt buộc',
            'numeric' => ':attribute phải là số hợp lệ',
            'integer' => ':attribute phải là số nguyên',
            'min' => ':attribute tối thiểu là :min',
        ];
    }
}
