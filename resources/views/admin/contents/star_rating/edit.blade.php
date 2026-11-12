@extends('admin.layouts.dashboard')
@section('title', 'Kiểm Duyệt & Phản Hồi Đánh Giá Phòng')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Kiểm Duyệt & Phản Hồi Đánh Giá #{{ $review->id }}</h1>
    <a href="{{ route('admin.star_rating') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Cập Nhật Đánh Giá Của {{ optional($review->guest)->display_name ?? 'Khách hàng' }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.star_rating.update', $review->id) }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Điểm đánh giá (1 - 5 Sao)</label>
                    <select name="rating" class="form-control">
                        @for($s = 5; $s >= 1; $s--)
                            <option value="{{ $s }}" {{ (int)$review->rating === $s ? 'selected' : '' }}>{{ $s }} Sao</option>
                        @endfor
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Trạng thái hiển thị</label>
                    <select name="status" class="form-control">
                        <option value="approved" {{ $review->status === 'approved' ? 'selected' : '' }}>Đã duyệt (Hiển thị trên trang phòng)</option>
                        <option value="hidden" {{ $review->status === 'hidden' ? 'selected' : '' }}>Đã ẩn (Vi phạm quy định)</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Nội dung nhận xét <span class="text-danger">*</span></label>
                <textarea name="comment" rows="3" class="form-control" required>{{ old('comment', $review->comment) }}</textarea>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Phản hồi từ Ban Quản Lý Khách Sạn</label>
                <textarea name="admin_reply" rows="3" class="form-control" placeholder="Cảm ơn Quý khách đã lưu trú tại khách sạn...">{{ old('admin_reply', $review->admin_reply) }}</textarea>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.star_rating') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Lưu Thay Đổi</button>
            </div>
        </form>
    </div>
</div>
@endsection
