<?php

namespace App\Http\Controllers\Admin;

use App\Models\Fu\Room;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RoomController extends Controller
{
    public function getRoomByArea($id, Request $request)
    {
        $rooms = Room::where('area_id', $id)->orderBy('room_name')->get();

        return $this->res('success','Get data success', $rooms);
    }
}
