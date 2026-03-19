<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
// use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function list()
    {
        $totalBookings = Booking::count();
        $pendingCount = Booking::where('status', 'pending')->count();
        $confirmedCount = Booking::where('status', 'confirmed')->count();
        $cancelledCount = Booking::where('status', 'cancelled')->count();
        $totalPayments = Payment::where('status', 'completed')->sum('amount');
        $userCount = User::count();

        $latestBookings = Booking::with(['roomType', 'room', 'user'])
            ->latest()
            ->take(8)
            ->get();

        $payments = Payment::with(['booking.roomType', 'booking.room'])
            ->latest()
            ->take(8)
            ->get();

        $days = collect(range(6, 0))->map(function ($i) {
            return Carbon::today()->subDays($i);
        });

        $bookingSeries = $days->map(function ($day) {
            return Booking::whereDate('created_at', $day)->count();
        });

        $paymentSeries = $days->map(function ($day) {
            return (float) Payment::where('status', 'completed')
                ->whereDate('created_at', $day)
                ->sum('amount');
        });

        $chartLabels = $days->map(fn ($day) => $day->format('M d'));

        return view('admin.dash.list', compact(
            'payments',
            'latestBookings',
            'totalBookings',
            'pendingCount',
            'confirmedCount',
            'cancelledCount',
            'totalPayments',
            'userCount',
            'bookingSeries',
            'paymentSeries',
            'chartLabels'
        ));
    }
}
