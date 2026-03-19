<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderBoardController extends Controller
{
    public function index(Request $request)
    {
        $orders = Booking::with(['roomType', 'room', 'user'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('admin.order_board', compact('orders'));
    }

    public function confirm(int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'confirmed']);

        return back()->with('success', 'Booking confirmed.');
    }

    public function cancel(int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled.');
    }
}
