@extends('admin.layouts.dashboard')
@section('title', 'Chỉnh Sửa Khách Sạn - ' . $hotel->name)
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Chỉnh Sửa Khách Sạn: {{ $hotel->name }}</h1>
    <a href="{{ route('admin.hotel') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Cập Nhật Thông Tin Khách Sạn</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.hotel.update', $hotel->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Tên khách sạn / Chỗ nghỉ <span class="text-danger">*</span></label>
                    <input type="text" name="hotel_name" value="{{ old('hotel_name', $hotel->name) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Tỉnh / Thành phố <span class="text-danger">*</span></label>
                    <select name="province_id" class="form-control" required>
                        @foreach($provinces ?? [] as $p)
                            <option value="{{ $p->id }}" {{ (int)old('province_id', $hotel->province_id) === (int)$p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Loại hình chỗ nghỉ <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-control" required>
                        @foreach($categories ?? [] as $c)
                            <option value="{{ $c->id }}" {{ (int)old('category_id', $hotel->category_id) === (int)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Số điện thoại <span class="text-danger">*</span></label>
                    <input type="text" name="hotel_phone" value="{{ old('hotel_phone', $hotel->phone) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Email liên hệ <span class="text-danger">*</span></label>
                    <input type="email" name="hotel_email" value="{{ old('hotel_email', $hotel->email) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Website</label>
                    <input type="text" name="hotel_website" value="{{ old('hotel_website', $hotel->website) }}" class="form-control">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-8">
                    <label class="font-weight-bold">Địa chỉ chi tiết</label>
                    <input type="text" name="address" value="{{ old('address', $hotel->address) }}" class="form-control" placeholder="Số nhà, tên đường, quận/huyện...">
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Trạng thái hoạt động</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ $hotel->is_active ? 'selected' : '' }}>Đang hoạt động</option>
                        <option value="0" {{ !$hotel->is_active ? 'selected' : '' }}>Ngừng hoạt động</option>
                    </select>
                </div>
            </div>

            <div class="card mb-4 bg-light border">
                <div class="card-body py-3">
                    <h6 class="font-weight-bold text-gray-800 mb-3"><i class="fas fa-image mr-1 text-primary"></i> Hình Ảnh Đại Diện Khách Sạn</h6>
                    <div class="form-row align-items-center">
                        <div class="col-md-3 text-center mb-2 mb-md-0">
                            @php $currentImg = old('hotel_image', $hotel->image ?: 'room-1.jpg'); @endphp
                            <img id="preview_hotel_image" src="{{ asset('Frontend/images/' . $currentImg) }}"
                                 alt="Preview" class="img-thumbnail shadow-sm" style="max-height:120px; max-width:180px; object-fit:cover; border-radius:6px;">
                            <input type="hidden" name="hotel_image" value="{{ $currentImg }}">
                        </div>
                        <div class="col-md-9">
                            <label class="font-weight-bold mb-1">Chọn ảnh đại diện mới</label>
                            <input type="file" name="upload_image" id="upload_hotel_image" class="form-control-file" accept="image/*"
                                   onchange="previewImage(this, 'preview_hotel_image')">
                            <small class="text-muted d-block mt-2">Hỗ trợ các định dạng ảnh: JPG, PNG, WEBP. Nếu không upload ảnh mới, hệ thống sẽ tự động giữ ảnh hiện tại.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Mô tả giới thiệu khách sạn</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description', $hotel->description) }}</textarea>
            </div>

            <div class="text-right">
                <a href="{{ route('admin.hotel') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Cập Nhật</button>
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
