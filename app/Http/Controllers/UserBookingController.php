<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class UserBookingController extends Controller
{
    public function create()
    {
        $roomTypes = RoomType::all();
        $rooms = Room::all();

        return view('user.booking', compact('roomTypes', 'rooms'));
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

        $booking = Booking::create([
            'guest_name'   => $request->guest_name,
            'phone'        => $request->phone,
            'room_type_id' => $request->room_type_id,
            'room_id'      => $request->room_id,
            'check_in'     => $request->check_in,
            'check_out'    => $request->check_out,
            'note'         => $request->note,
            'status'       => 'pending',
            'user_id'      => $request->user()->id,
        ]);

        return redirect()
            ->route('user.payment.create', $booking->id)
            ->with('success', 'Booking created successfully! Please complete your payment.');
    }

    public function rate($bookingId)
    {
        $booking = Booking::with(['roomType', 'room', 'rating'])
            ->where('user_id', request()->user()->id)
            ->findOrFail($bookingId);

        return view('user.rate', compact('booking'));
    }

    public function storeRating(Request $request, $bookingId)
    {
        $booking = Booking::where('user_id', $request->user()->id)
            ->findOrFail($bookingId);

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:255',
        ]);

        $booking->rating()->updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'user_id' => $request->user()->id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return redirect()
            ->route('user.booking.rate', $booking->id)
            ->with('success', 'Thanks for your rating!');
    }
}
