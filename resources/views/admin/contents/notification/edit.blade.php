@extends('admin.layouts.dashboard')
@section('title', 'Chỉnh Sửa Thông Báo Khách Hàng')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Chỉnh Sửa Thông Báo #{{ $notification->id }}</h1>
    <a href="{{ route('admin.notification') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Cập Nhật Thông Báo</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.notification.update', $notification->id) }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label class="font-weight-bold">Khách hàng nhận <span class="text-danger">*</span></label>
                    <select name="guest_id" class="form-control" required>
                        @foreach($guests as $g)
                            <option value="{{ $g->id }}" {{ (int)$notification->guest_id === (int)$g->id ? 'selected' : '' }}>
                                {{ $g->display_name }} ({{ $g->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Liên kết đơn đặt phòng</label>
                    <select name="booking_id" class="form-control">
                        <option value="">-- Không gắn đơn --</option>
                        @foreach($bookings as $b)
                            <option value="{{ $b->id }}" {{ (int)$notification->booking_id === (int)$b->id ? 'selected' : '' }}>
                                #{{ $b->booking_code ?: $b->id }} - {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Trạng thái đọc</label>
                    <select name="is_read" class="form-control">
                        <option value="0" {{ !$notification->is_read ? 'selected' : '' }}>Chưa đọc</option>
                        <option value="1" {{ $notification->is_read ? 'selected' : '' }}>Đã đọc</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Tiêu đề thông báo <span class="text-danger">*</span></label>
                <input type="text" name="title" value="{{ old('title', $notification->title) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Nội dung chi tiết <span class="text-danger">*</span></label>
                <textarea name="message" rows="3" class="form-control" required>{{ old('message', $notification->message) }}</textarea>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.notification') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Cập Nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection
