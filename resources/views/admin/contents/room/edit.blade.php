@extends('admin.layouts.dashboard')
@section('title', 'Chỉnh Sửa Phòng - ' . $room->display_name)
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Chỉnh Sửa Phòng: {{ $room->display_name }} ({{ $room->room_code }})</h1>
    <a href="{{ route('admin.room.list') }}" class="btn btn-sm btn-secondary ">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Quay Lại Danh Sách Phòng
    </a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Cập Nhật Thông Tin Phòng (Kiểm Tra Lịch Đặt Trước Khi Đổi Trạng Thái)</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.room.update', $room->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Mã phòng</label>
                    <input type="text" name="room_code" value="{{ old('room_code', $room->room_code) }}" class="form-control">
                </div>
                <div class="form-group col-md-5">
                    <label class="font-weight-bold">Tên phòng hiển thị <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $room->display_name) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Trạng thái phòng</label>
                    <select name="status" class="form-control">
                        @foreach(\App\Models\Admin\RoomModel::STATUS_LABELS as $sKey => $sLabel)
                            <option value="{{ $sKey }}" {{ old('status', $room->status) === $sKey ? 'selected' : '' }}>{{ $sLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Thuộc Khách sạn / Chỗ nghỉ <span class="text-danger">*</span></label>
                    <select name="hotel_id" class="form-control" required>
                        @foreach($hotels as $h)
                            <option value="{{ $h->id }}" {{ (int)old('hotel_id', $room->hotel_id) === (int)$h->id ? 'selected' : '' }}>{{ $h->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Hạng phòng / Loại phòng <span class="text-danger">*</span></label>
                    <select name="room_type_id" class="form-control" required>
                        @foreach($types as $t)
                            <option value="{{ $t->id }}" {{ (int)old('room_type_id', $room->room_type_id) === (int)$t->id ? 'selected' : '' }}>
                                {{ $t->name }} ({{ $t->person_number }} khách)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Giá niêm yết / đêm (VNĐ) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="room_price" value="{{ old('room_price', $room->price) }}" min="0" class="form-control" placeholder="1200000" required>
                        <div class="input-group-append"><span class="input-group-text">VNĐ</span></div>
                    </div>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Giá ưu đãi / đêm (VNĐ)</label>
                    <div class="input-group">
                        <input type="number" name="sale_price" value="{{ old('sale_price', $room->sale_price) }}" min="0" class="form-control" placeholder="Để trống nếu không giảm">
                        <div class="input-group-append"><span class="input-group-text">VNĐ</span></div>
                    </div>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số lượng phòng khả dụng <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="room_number" value="{{ old('room_number', $room->quantity) }}" min="1" class="form-control" required>
                        <div class="input-group-append"><span class="input-group-text">phòng</span></div>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Diện tích phòng</label>
                    <div class="input-group">
                        <input type="number" step="0.5" name="area" value="{{ old('area', $room->area ?: 28) }}" min="10" class="form-control">
                        <div class="input-group-append"><span class="input-group-text">m²</span></div>
                    </div>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Người lớn tối đa <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="capacity" value="{{ old('capacity', $room->max_guests) }}" min="1" class="form-control" required>
                        <div class="input-group-append"><span class="input-group-text">người</span></div>
                    </div>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Trẻ em tối đa</label>
                    <div class="input-group">
                        <input type="number" name="max_children" value="{{ old('max_children', $room->max_children ?? 1) }}" min="0" class="form-control">
                        <div class="input-group-append"><span class="input-group-text">bé</span></div>
                    </div>
                </div>
            </div>

            <div class="card mb-4 bg-light border">
                <div class="card-body py-3">
                    <h6 class="font-weight-bold text-gray-800 mb-3"><i class="fas fa-images mr-1 text-primary"></i> Hình Ảnh Phòng & Thư Viện Ảnh</h6>
                    <div class="form-row align-items-center">
                        <div class="form-group col-md-4 text-center mb-md-0">
                            <label class="font-weight-bold d-block text-left mb-1">Ảnh đại diện chính</label>
                            @php $currentThumb = old('thumbnail', $room->primary_image ?: 'room-1.jpg'); @endphp
                            <div class="mb-2">
                                <img id="preview_room_thumbnail" src="{{ asset('Frontend/images/' . $currentThumb) }}"
                                     alt="Preview" class="img-thumbnail shadow-sm" style="max-height:110px; max-width:180px; object-fit:cover; border-radius:6px;">
                            </div>
                            <input type="hidden" name="thumbnail" value="{{ $currentThumb }}">
                            <input type="file" name="upload_thumbnail" id="upload_room_thumbnail" class="form-control-file small" accept="image/*"
                                   onchange="previewImage(this, 'preview_room_thumbnail')">
                            <small class="text-muted d-block mt-1">Chọn ảnh mới để thay thế ảnh đại diện.</small>
                        </div>
                        <div class="form-group col-md-8 mb-md-0">
                            <div class="mb-3">
                                <label class="font-weight-bold mb-1">Upload thêm ảnh bộ sưu tập mới (Gallery)</label>
                                <input type="file" name="upload_images[]" class="form-control-file" multiple accept="image/*">
                                <small class="text-muted d-block">Giữ phím Ctrl để chọn nhiều ảnh tải lên cùng lúc.</small>
                            </div>
                            <div>
                                <label class="font-weight-bold mb-1">Hoặc nhập tên file ảnh thủ công (phân cách bằng dấu phẩy)</label>
                                <input type="text" name="room_images" value="{{ old('room_images', implode(', ', $room->decoded_images)) }}" class="form-control" placeholder="VD: room-1.jpg, room-2.jpg, room-3.jpg">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="font-weight-bold d-block">Tiện nghi đi kèm trong phòng</label>
                <div class="row px-2">
                    @foreach($facilities as $fac)
                        <div class="col-md-3 col-sm-6 mb-2">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="facility_ids[]" value="{{ $fac->id }}" class="custom-control-input" id="fac_{{ $fac->id }}"
                                       {{ in_array((int)$fac->id, $selectedFacilities ?? [], true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="fac_{{ $fac->id }}">{{ $fac->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Mô tả chi tiết phòng</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description', $room->description) }}</textarea>
            </div>

            <div class="text-right">
                <a href="{{ route('admin.room.list') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold">
                    <i class="fas fa-save mr-1"></i> Cập Nhật Phòng
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
@section('js')
<script>
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
