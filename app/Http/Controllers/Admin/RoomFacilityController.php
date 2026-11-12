<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\FacilityModel;
use App\Models\Admin\RoomFacilityModel;
use App\Models\Admin\RoomModel;
use Illuminate\Http\Request;

class RoomFacilityController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->input('search', ''));

        $roomFacilities = RoomFacilityModel::with(['room.hotel', 'room.roomType', 'facilityItem'])
            ->whereIn('id', RoomFacilityModel::selectRaw('MAX(id)')->groupBy('room_id'))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('description', 'like', "%{$search}%")
                        ->orWhereHas('room', function ($rq) use ($search) {
                            $rq->where('name', 'like', "%{$search}%")
                                ->orWhere('room_code', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('room_id')
            ->paginate(10)
            ->appends($request->query());

        $allFacilities = FacilityModel::orderBy('name')->get()->keyBy('id');

        return view('admin.contents.room_facility.index', compact('roomFacilities', 'allFacilities', 'search'));
    }

    public function create(Request $request)
    {
        $rooms = RoomModel::with(['hotel', 'roomType'])->orderBy('hotel_id')->get();
        $facilities = FacilityModel::orderBy('name')->get();
        $room = $request->filled('room_id') ? RoomModel::find($request->input('room_id')) : null;

        return view('admin.contents.room_facility.submit', compact('rooms', 'facilities', 'room'));
    }

    public function store(Request $request)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.room.facility')
                ->with('error', 'Tài khoản Nhân viên không có quyền thêm cấu hình tiện nghi phòng. Vui lòng liên hệ Quản lý!');
        }

        $request->validate([
            'room_id' => 'required|integer|exists:room,id',
            'room_facility_id' => 'required',
        ], [
            'room_id.required' => 'Vui lòng chọn phòng.',
            'room_facility_id.required' => 'Vui lòng chọn ít nhất 1 tiện nghi.',
        ]);

        $rawIds = (array)$request->input('room_facility_id', []);
        $facilityIds = array_values(array_unique(array_filter(array_map('intval', $rawIds))));
        $primaryId = $facilityIds[0] ?? optional(FacilityModel::first())->id;
        if (empty($facilityIds) && $primaryId) {
            $facilityIds = [(int)$primaryId];
        }
        $jsonIds = json_encode($facilityIds);
        $roomId = (int)$request->input('room_id');
        $desc = $request->input('description', 'Tiện nghi phòng tiêu chuẩn');

        RoomFacilityModel::where('room_id', $roomId)->delete();
        foreach ($facilityIds as $fId) {
            RoomFacilityModel::create([
                'room_id' => $roomId,
                'facility_id' => $fId,
                'room_facility_id' => $fId,
                'facilities_json' => $jsonIds,
                'description' => $desc,
            ]);
        }

        return redirect()->route('admin.room.facility')
            ->with('success', 'Đã lưu cấu hình tiện nghi cho phòng thành công!');
    }

    public function edit($id)
    {
        $room_facility = RoomFacilityModel::with('room')->findOrFail($id);
        $room = $room_facility->room;
        $rooms = RoomModel::with(['hotel', 'roomType'])->orderBy('hotel_id')->get();
        $facilities = FacilityModel::orderBy('name')->get();
        $room_facilities = $room_facility->facility_ids_array;

        return view('admin.contents.room_facility.edit', compact(
            'room_facility',
            'room',
            'rooms',
            'facilities',
            'room_facilities'
        ));
    }

    public function update(Request $request, $id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.room.facility')
                ->with('error', 'Tài khoản Nhân viên không có quyền cập nhật cấu hình tiện nghi phòng. Vui lòng liên hệ Quản lý!');
        }

        $roomFacility = RoomFacilityModel::findOrFail($id);

        $rawIds = (array)$request->input('room_facility_id', []);
        $facilityIds = array_values(array_unique(array_filter(array_map('intval', $rawIds))));
        $primaryId = $facilityIds[0] ?? ($roomFacility->facility_id ?: $roomFacility->room_facility_id);
        if (empty($facilityIds) && $primaryId) {
            $facilityIds = [(int)$primaryId];
        }
        $jsonIds = json_encode($facilityIds);
        $targetRoomId = (int)$request->input('room_id', $roomFacility->room_id);
        $desc = $request->input('description', $roomFacility->description);

        $roomFacility->update([
            'room_id' => $targetRoomId,
            'facility_id' => $primaryId,
            'room_facility_id' => $primaryId,
            'facilities_json' => $jsonIds,
            'description' => $desc,
        ]);

        if (!empty($facilityIds)) {
            RoomFacilityModel::where('room_id', $targetRoomId)
                ->where('id', '!=', $roomFacility->id)
                ->whereNotIn('facility_id', $facilityIds)
                ->delete();

            $existingIds = RoomFacilityModel::where('room_id', $targetRoomId)
                ->pluck('facility_id')
                ->map(function ($v) {
                    return (int)$v;
                })
                ->all();

            foreach ($facilityIds as $fId) {
                if (!in_array((int)$fId, $existingIds, true)) {
                    RoomFacilityModel::create([
                        'room_id' => $targetRoomId,
                        'facility_id' => (int)$fId,
                        'room_facility_id' => (int)$fId,
                        'facilities_json' => $jsonIds,
                        'description' => $desc,
                    ]);
                }
            }
        }

        RoomFacilityModel::where('room_id', $targetRoomId)->update([
            'facilities_json' => $jsonIds,
            'description' => $desc,
        ]);

        return redirect()->route('admin.room.facility')
            ->with('success', 'Đã cập nhật tiện nghi của phòng thành công!');
    }

    public function destroy($id)
    {
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if ($currentAdmin && !$currentAdmin->isManagerOrAbove()) {
            return redirect()->route('admin.room.facility')
                ->with('error', 'Tài khoản Nhân viên không có quyền xóa cấu hình tiện nghi phòng. Vui lòng liên hệ Quản lý!');
        }
        $roomFacility = RoomFacilityModel::findOrFail($id);
        $roomFacility->delete();

        return redirect()->route('admin.room.facility')
            ->with('success', 'Đã xóa bản ghi tiện nghi phòng thành công!');
    }
}
