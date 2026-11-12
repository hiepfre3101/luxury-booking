@extends('admin.layouts.dashboard')
@section('title', 'Thêm Đánh Giá Phòng Mới')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Thêm Đánh Giá Phòng</h1>
    <a href="{{ route('admin.star_rating') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thông Tin Đánh Giá</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.star_rating.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Khách hàng <span class="text-danger">*</span></label>
                    <select name="guest_id" class="form-control" required>
                        @foreach($guests as $g)
                            <option value="{{ $g->id }}">{{ $g->display_name }} ({{ $g->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Đơn đặt phòng <span class="text-danger">*</span></label>
                    <select name="booking_id" class="form-control" required>
                        @foreach($bookings as $b)
                            <option value="{{ $b->id }}">#{{ $b->booking_code ?: $b->id }} - {{ optional($b->room)->display_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Điểm đánh giá (1 - 5 Sao)</label>
                    <select name="rating" class="form-control">
                        @for($s = 5; $s >= 1; $s--)
                            <option value="{{ $s }}">{{ $s }} Sao</option>
                        @endfor
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Trạng thái hiển thị</label>
                    <select name="status" class="form-control">
                        <option value="approved">Hiển thị trên website</option>
                        <option value="hidden">Ẩn</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Nội dung nhận xét của khách hàng <span class="text-danger">*</span></label>
                <textarea name="comment" rows="3" class="form-control" required>{{ old('comment') }}</textarea>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Phản hồi từ Quản trị viên</label>
                <textarea name="admin_reply" rows="2" class="form-control">{{ old('admin_reply') }}</textarea>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.star_rating') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Lưu Đánh Giá</button>
            </div>
        </form>
    </div>
</div>
@endsection
