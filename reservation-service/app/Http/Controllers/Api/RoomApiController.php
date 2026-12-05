<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Resources\RoomResource;
use App\Models\Room;

class RoomApiController extends Controller
{
    public function index()
    {
        return RoomResource::collection(Room::orderBy('name')->get());
    }

    public function store(StoreRoomRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $room = Room::create($data);

        return (new RoomResource($room))->response()->setStatusCode(201);
    }

    public function update(StoreRoomRequest $request, Room $room)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', $room->is_active);

        $room->update($data);

        return new RoomResource($room);
    }
}
