@extends('admin.layouts.dashboard')
@section('title', 'Thêm Tiện Nghi Mới')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Thêm Tiện Nghi Mới</h1>
    <a href="{{ route('admin.facility') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thông Tin Tiện Nghi</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.facility.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Tên tiện nghi <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="VD: Wifi tốc độ cao miễn phí" required>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Class Icon (FontAwesome)</label>
                    <input type="text" name="icon" value="{{ old('icon', 'fas fa-wifi') }}" class="form-control" placeholder="VD: fas fa-wifi, fas fa-swimming-pool">
                </div>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Mô tả tiện nghi</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.facility') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Lưu Tiện Nghi</button>
            </div>
        </form>
    </div>
</div>
@endsection
