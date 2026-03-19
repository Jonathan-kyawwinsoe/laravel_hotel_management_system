@extends('dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 card p-4 shadow-sm rounded border-0">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="text-primary fw-bold mb-0">💳 Payment Details</h3>
                    <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary btn-sm">Back to Bookings</a>
                </div>

                <form method="GET" class="row g-2 mb-4">
                    <div class="col-md-2">
                        <input type="text" name="booking_id" class="form-control" placeholder="Booking ID"
                            value="{{ request('booking_id') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="payment_method" class="form-control">
                            <option value="">All Methods</option>
                            <option value="kbzpay" {{ request('payment_method') === 'kbzpay' ? 'selected' : '' }}>KBZPay</option>
                            <option value="cbpay" {{ request('payment_method') === 'cbpay' ? 'selected' : '' }}>CB Pay</option>
                            <option value="wavepay" {{ request('payment_method') === 'wavepay' ? 'selected' : '' }}>WavePay</option>
                            <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="card" {{ request('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary w-100" type="submit">Filter</button>
                        <a class="btn btn-outline-secondary w-100" href="{{ route('payments.index') }}">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Booking</th>
                                <th>Guest</th>
                                <th>Room Type</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Slip</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $payment)
                                <tr>
                                    <td>#{{ $payment->id }}</td>
                                    <td>#{{ $payment->booking_id }}</td>
                                    <td>{{ optional($payment->booking->user)->name ?? '-' }}</td>
                                    <td>{{ optional($payment->booking->roomType)->name }}</td>
                                    <td>${{ number_format($payment->amount, 2) }}</td>
                                    <td class="text-capitalize">{{ $payment->payment_method }}</td>
                                    <td>
                                        @if ($payment->status === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($payment->payment_slip)
                                            <a class="btn btn-sm btn-outline-secondary"
                                                href="{{ route('payments.slip', $payment->id) }}" target="_blank">View</a>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>{{ $payment->created_at->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">No payments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
