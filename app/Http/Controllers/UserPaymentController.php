<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class UserPaymentController extends Controller
{
    public function create(int $bookingId)
    {
        $booking = Booking::with('roomType')
            ->where('user_id', request()->user()->id)
            ->findOrFail($bookingId);

        $amount = $booking->roomType ? $booking->roomType->price : 0;

        return view('user.payment', compact('booking', 'amount'));
    }

    public function store(Request $request, int $bookingId)
    {
        $booking = Booking::with('roomType')
            ->where('user_id', $request->user()->id)
            ->findOrFail($bookingId);

        $request->validate([
            'payment_method' => 'required|string',
            'transaction_id' => 'nullable|string',
            'payment_slip' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        $amount = $booking->roomType ? $booking->roomType->price : 0;
        $slipPath = null;

        if ($request->hasFile('payment_slip')) {
            $slipPath = $request->file('payment_slip')->store('payment_slips', 'public');
        }

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'payment_slip' => $slipPath,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.booking.rate', $booking->id)
            ->with('success', 'Payment submitted! Please leave a rating.');
    }
}
