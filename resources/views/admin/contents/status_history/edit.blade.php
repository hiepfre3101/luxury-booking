@extends('admin.layouts.dashboard')
@section('title', 'Chỉnh Sửa Nhật Ký Trạng Thái')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Chỉnh Sửa Nhật Ký Trạng Thái #{{ $history->id }}</h1>
    <a href="{{ route('admin.status_history') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Cập Nhật Nhật Ký Xử Lý</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.status_history.update', $history->id) }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Đơn đặt phòng <span class="text-danger">*</span></label>
                    <select name="booking_id" class="form-control" required>
                        @foreach($bookings as $b)
                            <option value="{{ $b->id }}" {{ (int)$history->booking_id === (int)$b->id ? 'selected' : '' }}>
                                #{{ $b->booking_code ?: $b->id }} - {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Từ trạng thái</label>
                    <select name="from_status" class="form-control">
                        <option value="">-- Khởi tạo mới --</option>
                        @foreach(\App\Models\Frontend\BookingModel::STATUS_LABELS as $k => $v)
                            <option value="{{ $k }}" {{ $history->from_status === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Sang trạng thái <span class="text-danger">*</span></label>
                    <select name="to_status" class="form-control" required>
                        @foreach(\App\Models\Frontend\BookingModel::STATUS_LABELS as $k => $v)
                            <option value="{{ $k }}" {{ $history->to_status === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Ghi chú xử lý <span class="text-danger">*</span></label>
                <textarea name="note" rows="3" class="form-control" required>{{ old('note', $history->note) }}</textarea>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.status_history') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Cập Nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection
