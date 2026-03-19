<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Booking Form ပြသရန်
    public function list()
    {
        $roomTypes = RoomType::all();
        $rooms = Room::all();
        return view('admin.newbooking.booking', compact('roomTypes', 'rooms'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'guest_name'   => 'required|string|max:255',
            'phone'        => 'required|string',
            'room_type_id' => 'required|exists:room_types,id',
            'room_id'      => 'required|exists:rooms,id',
            'check_in'     => 'required|date',
            'check_out'    => 'required|date|after:check_in',
            'note'         => 'nullable|string',
        ]);


        Booking::create([
            'guest_name'   => $request->guest_name,
            'phone'        => $request->phone,
            'room_type_id' => $request->room_type_id,
            'room_id'      => $request->room_id,
            'check_in'     => $request->check_in,
            'check_out'    => $request->check_out,
            'note'         => $request->note,
            'status'       => 'pending',
        ]);


        return redirect()->route('bookings.index')->with('success', 'Booking created successfully!');
    }


    public function index()
    {

        $bookings = Booking::with(['roomType', 'room', 'rating'])->latest()->paginate(10);
        return view('admin.management', compact('bookings'));
    }


    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $roomTypes = RoomType::all();
        $rooms = Room::all();

        return view('admin.newbooking.edit', compact('booking', 'roomTypes', 'rooms'));
    }

    // ပြင်ဆင်ထားသော Data များကို သိမ်းဆည်းရန်
    public function update(Request $request, $id)
    {
        $request->validate([
            'guest_name'   => 'required|string|max:255',
            'phone'        => 'required|string',
            'room_type_id' => 'required|exists:room_types,id',
            'room_id'      => 'required|exists:rooms,id',
            'check_in'     => 'required|date',
            'check_out'    => 'required|date|after:check_in',
            'status'       => 'required|string',
            'note'         => 'nullable|string',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'guest_name'   => $request->guest_name,
            'phone'        => $request->phone,
            'room_type_id' => $request->room_type_id,
            'room_id'      => $request->room_id,
            'check_in'     => $request->check_in,
            'check_out'    => $request->check_out,
            'status'       => $request->status,
            'note'         => $request->note,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully!');
    }
    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();
        return back()->with('success', 'Booking deleted successfully!');
    }
}
