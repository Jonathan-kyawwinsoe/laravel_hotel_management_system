<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function list()
    {

        $roomTypes = RoomType::all();


        return view('admin.type.roomType', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'roomTypeName' => 'required',
            'capacity' => 'required|integer',
            'price' => 'required|numeric',
            'total_rooms' => 'required|integer',
            'description' => 'required',
        ]);
        RoomType::create([
            'name'        => $request->roomTypeName, 
            'capacity'    => $request->capacity,
            'price'       => $request->price,
            'total_rooms' => $request->total_rooms,
            'description' => $request->description,
        ]);

        return redirect()->route('roomtype.list');
    }
}
