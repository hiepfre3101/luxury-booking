@extends('admin.layouts.dashboard')
@section('title', 'Gán Tiện Nghi Cho Phòng')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Gán Tiện Nghi Cho Phòng</h1>
    <a href="{{ route('admin.room.facility') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Chọn Phòng & Các Tiện Nghi Đi Kèm</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.room.facility.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="font-weight-bold">Chọn Phòng <span class="text-danger">*</span></label>
                @if(isset($room) && $room)
                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    <input type="text" class="form-control" value="{{ $room->display_name }} ({{ optional($room->hotel)->name }})" readonly>
                @else
                    <select name="room_id" class="form-control" required>
                        <option value="">-- Chọn phòng --</option>
                        @foreach($rooms ?? [] as $r)
                            <option value="{{ $r->id }}">[{{ optional($r->hotel)->name }}] {{ $r->room_code }} - {{ $r->display_name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div class="form-group">
                <label class="font-weight-bold d-block">Chọn các tiện nghi trang bị cho phòng <span class="text-danger">*</span></label>
                <div class="row px-2">
                    @foreach($facilities ?? [] as $fac)
                        <div class="col-md-4 col-sm-6 mb-2">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="room_facility_id[]" value="{{ $fac->id }}" class="custom-control-input" id="rf_{{ $fac->id }}" checked>
                                <label class="custom-control-label" for="rf_{{ $fac->id }}">{{ $fac->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Ghi chú tiện nghi</label>
                <input type="text" name="description" value="{{ old('description', 'Đầy đủ tiện nghi tiêu chuẩn') }}" class="form-control">
            </div>

            <div class="text-right">
                <a href="{{ route('admin.room.facility') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Lưu Cấu Hình</button>
            </div>
        </form>
    </div>
</div>
@endsection
