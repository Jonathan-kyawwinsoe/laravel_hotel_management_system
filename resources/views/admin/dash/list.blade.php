@extends('dashboard')

@section('content')
    <style>
        .lux-dashboard {
            color: #1a1a1a;
        }

        .lux-metric {
            background: linear-gradient(135deg, #111 0%, #1a1a1a 100%);
            color: #f5f1e8;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
        }

        .lux-metric .label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(245, 241, 232, 0.7);
        }

        .lux-metric .value {
            font-size: 28px;
            font-weight: 700;
            margin-top: 6px;
        }

        .lux-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #f0ede6;
            box-shadow: 0 10px 24px rgba(17, 17, 17, 0.08);
        }

        .lux-card .card-header {
            background: transparent;
            border-bottom: 1px solid #f4efe6;
        }

        .lux-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            background: #f7f2e8;
            color: #8a6b2f;
            font-weight: 600;
        }

        .lux-table thead th {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #6f6a60;
        }

        .lux-table tbody td {
            vertical-align: middle;
        }

        .lux-chart {
            padding: 16px 18px 8px;
        }

        .lux-badge {
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .lux-badge.pending {
            background: #f7e7c7;
            color: #8a6b2f;
        }

        .lux-badge.confirmed {
            background: #daf3e6;
            color: #1e7e57;
        }

        .lux-badge.cancelled {
            background: #f9d8d8;
            color: #b23b3b;
        }
    </style>

    <div class="container-fluid lux-dashboard">
        <div class="row g-3 mb-3">
            <div class="col-xl-3 col-md-6">
                <div class="lux-metric">
                    <div class="label">Total Bookings</div>
                    <div class="value">{{ $totalBookings }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="lux-metric">
                    <div class="label">Pending</div>
                    <div class="value">{{ $pendingCount }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="lux-metric">
                    <div class="label">Confirmed</div>
                    <div class="value">{{ $confirmedCount }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="lux-metric">
                    <div class="label">Cancelled</div>
                    <div class="value">{{ $cancelledCount }}</div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-xl-6">
                <div class="lux-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Payments (Completed)</div>
                            <div class="h4 mb-0">${{ number_format($totalPayments, 2) }}</div>
                        </div>
                        <span class="lux-chip">Revenue</span>
                    </div>
                    <div class="lux-chart">
                        <canvas id="trendChart" height="140"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="lux-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Registered Users</div>
                            <div class="h4 mb-0">{{ $userCount }}</div>
                        </div>
                        <span class="lux-chip">Accounts</span>
                    </div>
                    <div class="lux-chart">
                        <canvas id="statusChart" height="140"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-xl-7">
                <div class="lux-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Latest Bookings</h6>
                        <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-dark">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table lux-table">
                                <thead>
                                    <tr>
                                        <th>Booking</th>
                                        <th>Guest</th>
                                        <th>Room</th>
                                        <th>Dates</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($latestBookings as $booking)
                                        <tr>
                                            <td>#{{ $booking->id }}</td>
                                            <td>{{ $booking->guest_name }}</td>
                                            <td>{{ optional($booking->roomType)->name }}</td>
                                            <td>
                                                <small>{{ $booking->check_in }} → {{ $booking->check_out }}</small>
                                            </td>
                                            <td>
                                                @if ($booking->status === 'pending')
                                                    <span class="lux-badge pending">Pending</span>
                                                @elseif ($booking->status === 'confirmed')
                                                    <span class="lux-badge confirmed">Confirmed</span>
                                                @else
                                                    <span class="lux-badge cancelled">Cancelled</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No bookings found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="lux-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Latest Payments</h6>
                        <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-dark">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table lux-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($payments as $payment)
                                        <tr>
                                            <td>#{{ $payment->id }}</td>
                                            <td>${{ number_format($payment->amount, 2) }}</td>
                                            <td class="text-capitalize">{{ $payment->payment_method }}</td>
                                            <td>
                                                @if ($payment->status === 'completed')
                                                    <span class="lux-badge confirmed">Completed</span>
                                                @else
                                                    <span class="lux-badge pending">Pending</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">No payments found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>
    <script>
        const labels = @json($chartLabels);
        const bookingData = @json($bookingSeries);
        const paymentData = @json($paymentSeries);

        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels,
                datasets: [{
                        label: 'Bookings',
                        data: bookingData,
                        borderColor: '#c9a66b',
                        backgroundColor: 'rgba(201, 166, 107, 0.15)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Payments',
                        data: paymentData,
                        borderColor: '#2d5f4b',
                        backgroundColor: 'rgba(45, 95, 75, 0.12)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Confirmed', 'Cancelled'],
                datasets: [{
                    data: [{{ $pendingCount }}, {{ $confirmedCount }}, {{ $cancelledCount }}],
                    backgroundColor: ['#d4b176', '#2d5f4b', '#b05454']
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endsection
