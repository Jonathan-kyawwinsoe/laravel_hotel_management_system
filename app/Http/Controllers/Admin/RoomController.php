<?php

namespace App\Http\Controllers\Admin;

use App\Models\Room;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function list()
    {
        $rooms = Room::all();
        return view('admin.room.room', compact('rooms'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'roomName' => 'required',
        ]);

        Room::create([
            'roomName' => $request->roomName,
        ]);

        return redirect()->route('room.list');
    }
}
