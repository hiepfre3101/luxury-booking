@extends('admin.layouts.dashboard')
@section('title', 'Chỉnh Sửa Quốc Gia')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Chỉnh Sửa Quốc Gia: {{ $country->name }}</h1>
    <a href="{{ route('admin.country') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Cập Nhật Quốc Gia</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.country.update', $country->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-8">
                    <label class="font-weight-bold">Tên Quốc gia <span class="text-danger">*</span></label>
                    <input type="text" name="country_name" value="{{ old('country_name', $country->name) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Mã ISO Quốc gia</label>
                    <input type="text" name="code" value="{{ old('code', $country->code ?: 'VN') }}" class="form-control" placeholder="VD: VN, US, JP">
                </div>
            </div>

            <div class="card mb-4 bg-light border">
                <div class="card-body py-3">
                    <h6 class="font-weight-bold text-gray-800 mb-3"><i class="fas fa-image mr-1 text-primary"></i> Hình Ảnh Đại Diện Quốc Gia</h6>
                    <div class="form-row align-items-center">
                        <div class="col-md-3 text-center mb-2 mb-md-0">
                            @php $currentImg = old('country_image', $country->image ?: 'place-1.jpg'); @endphp
                            <img id="preview_country_image" src="{{ asset('Frontend/images/' . $currentImg) }}"
                                 alt="Preview" class="img-thumbnail shadow-sm" style="max-height:120px; max-width:180px; object-fit:cover; border-radius:6px;">
                            <input type="hidden" name="country_image" value="{{ $currentImg }}">
                        </div>
                        <div class="col-md-9">
                            <label class="font-weight-bold mb-1">Chọn ảnh mới để thay thế</label>
                            <input type="file" name="upload_image" id="upload_country_image" class="form-control-file" accept="image/*"
                                   onchange="previewImage(this, 'preview_country_image')">
                            <small class="text-muted d-block mt-2">Hỗ trợ các định dạng ảnh: JPG, PNG, WEBP. Nếu không upload ảnh mới sẽ giữ ảnh hiện tại.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.country') }}" class="btn btn-secondary mr-2">Hủy</a>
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
