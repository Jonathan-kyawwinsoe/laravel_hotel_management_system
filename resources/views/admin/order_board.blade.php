@extends('dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 card p-4 shadow-sm rounded border-0">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="text-primary fw-bold mb-0">🧾 Order Board</h3>
                    <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary btn-sm">Booking List</a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Guest</th>
                                <th>Room Type</th>
                                <th>Room</th>
                                <th>Check In/Out</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $booking)
                                <tr>
                                    <td>#{{ $booking->id }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $booking->guest_name }}</div>
                                        <small class="text-muted">{{ optional($booking->user)->email ?? '-' }}</small>
                                    </td>
                                    <td>{{ optional($booking->roomType)->name }}</td>
                                    <td>{{ optional($booking->room)->roomName }}</td>
                                    <td>
                                        <small>In: {{ $booking->check_in }}</small><br>
                                        <small>Out: {{ $booking->check_out }}</small>
                                    </td>
                                    <td>{{ $booking->phone }}</td>
                                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <form method="POST" action="{{ route('orders.confirm', $booking->id) }}"
                                                class="js-confirm-form" data-title="Confirm this booking?"
                                                data-text="This will mark the booking as confirmed."
                                                data-confirm-text="Yes, confirm">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-outline-success js-confirm-btn" type="button">
                                                    Confirm
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('orders.cancel', $booking->id) }}"
                                                class="js-confirm-form" data-title="Cancel this booking?"
                                                data-text="This will mark the booking as cancelled."
                                                data-confirm-text="Yes, cancel">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-outline-danger js-confirm-btn" type="button">
                                                    Cancel
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No pending bookings.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.js-confirm-btn').forEach((button) => {
            button.addEventListener('click', () => {
                const form = button.closest('.js-confirm-form');
                if (!form) {
                    return;
                }
                const title = form.dataset.title || 'Are you sure?';
                const text = form.dataset.text || '';
                const confirmText = form.dataset.confirmText || 'Yes';

                Swal.fire({
                    title,
                    text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: confirmText,
                    cancelButtonText: 'No',
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
