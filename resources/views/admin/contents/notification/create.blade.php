@extends('admin.layouts.dashboard')
@section('title', 'Gửi Thông Báo Cho Khách Hàng')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Gửi Thông Báo Mới Đến Khách Hàng</h1>
    <a href="{{ route('admin.notification') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Nội Dung Thông Báo</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.notification.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Khách hàng nhận <span class="text-danger">*</span></label>
                    <select name="guest_id" class="form-control" required>
                        @foreach($guests as $g)
                            <option value="{{ $g->id }}">{{ $g->display_name }} ({{ $g->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Liên kết đơn đặt phòng (Tùy chọn)</label>
                    <select name="booking_id" class="form-control">
                        <option value="">-- Không gắn đơn cụ thể --</option>
                        @foreach($bookings as $b)
                            <option value="{{ $b->id }}">#{{ $b->booking_code ?: $b->id }} - {{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Tiêu đề thông báo <span class="text-danger">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="VD: Ưu đãi tri ân khách hàng thân thiết..." required>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Nội dung chi tiết <span class="text-danger">*</span></label>
                <textarea name="message" rows="3" class="form-control" required>{{ old('message') }}</textarea>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.notification') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-paper-plane mr-1"></i> Gửi Thông Báo</button>
            </div>
        </form>
    </div>
</div>
@endsection
