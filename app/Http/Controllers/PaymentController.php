<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with(['booking.roomType', 'booking.user'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->when($request->filled('payment_method'), function ($query) use ($request) {
                $query->where('payment_method', $request->string('payment_method'));
            })
            ->when($request->filled('booking_id'), function ($query) use ($request) {
                $query->where('booking_id', $request->integer('booking_id'));
            })
            ->when($request->filled('from'), function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->string('from'));
            })
            ->when($request->filled('to'), function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->string('to'));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.payment.index', compact('payments'));
    }

    public function slip(int $id)
    {
        $payment = Payment::findOrFail($id);
        if (!$payment->payment_slip) {
            abort(404);
        }

        $disk = Storage::disk('public');
        if (!$disk->exists($payment->payment_slip)) {
            abort(404);
        }

        return response()->file($disk->path($payment->payment_slip));
    }

    public function create($booking_id)
    {
        $booking = Booking::with('roomType')->findOrFail($booking_id);
        $amount = $booking->roomType ? $booking->roomType->price : 0;

        return view('admin.payment.payment', compact('booking', 'amount'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric',
            'payment_method' => 'required|string',
            'transaction_id' => 'nullable|string',
            'payment_slip' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'status' => 'nullable|in:pending,completed',
        ]);

        $booking = Booking::with('roomType')->findOrFail($request->booking_id);
        $amount = $booking->roomType ? $booking->roomType->price : $request->amount;

        $slipPath = null;
        if ($request->hasFile('payment_slip')) {
            $slipPath = $request->file('payment_slip')->store('payment_slips', 'public');
        }

        $payment = Payment::create([
            'booking_id' => $request->booking_id,
            'amount' => $amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'payment_slip' => $slipPath,
            'status' => $request->status ?? 'pending',
        ]);

        if ($payment->status === 'completed') {
            $booking->update(['status' => 'confirmed']);
        }

        // အောင်မြင်မှု Message နှင့် ပြန်လည်ညွှန်ကြားခြင်း
        return redirect()->route('bookings.index')->with('success', 'Payment successful!');
    }
}
