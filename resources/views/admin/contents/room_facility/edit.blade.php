@extends('admin.layouts.dashboard')
@section('title', 'Cập Nhật Tiện Nghi Phòng')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Cập Nhật Tiện Nghi Phòng: {{ optional($room)->display_name }}</h1>
    <a href="{{ route('admin.room.facility') }}" class="btn btn-sm btn-secondary "><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
</div>

<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Chỉnh Sửa Tiện Nghi Phòng</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.room.facility.update', $room_facility->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="font-weight-bold">Phòng</label>
                <input type="hidden" name="room_id" value="{{ $room_facility->room_id }}">
                <input type="text" class="form-control" value="{{ optional($room)->display_name ?? ('Phòng #' . $room_facility->room_id) }}" readonly>
            </div>

            <div class="form-group">
                <label class="font-weight-bold d-block">Chọn các tiện nghi trang bị cho phòng</label>
                <div class="row px-2">
                    @foreach($facilities ?? [] as $fac)
                        <div class="col-md-4 col-sm-6 mb-2">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="room_facility_id[]" value="{{ $fac->id }}" class="custom-control-input" id="rf_edit_{{ $fac->id }}"
                                       {{ in_array((int)$fac->id, array_map('intval', (array)($room_facilities ?? [])), true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="rf_edit_{{ $fac->id }}">{{ $fac->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Ghi chú tiện nghi</label>
                <input type="text" name="description" value="{{ old('description', $room_facility->description) }}" class="form-control">
            </div>

            <div class="text-right">
                <a href="{{ route('admin.room.facility') }}" class="btn btn-secondary mr-2">Hủy</a>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Cập Nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection
