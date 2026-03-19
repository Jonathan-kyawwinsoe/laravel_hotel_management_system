@extends('dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 card p-4 shadow-sm rounded border-0">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="text-primary fw-bold mb-0">📅 Booking Management</h3>
                    <a href="{{ route('bookings.list') }}" class="btn btn-primary shadow-sm">
                        <i class="fas fa-plus me-1"></i> New Booking
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Guest Name</th>
                                <th>Room Type</th>
                                <th>Check In/Out</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Rating</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookings as $booking)
                                <tr>
                                    <td>#{{ $booking->id }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $booking->guest_name }}</div>
                                        <small class="text-muted">{{ $booking->phone }}</small>
                                    </td>
                                    <td>{{ $booking->roomType->name }}</td>
                                    <td>
                                        <small>In: {{ $booking->check_in }}</small><br>
                                        <small>Out: {{ $booking->check_out }}</small>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        ${{ number_format($booking->roomType->price, 2) }}</td>
                                    <td>
                                        @if ($booking->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($booking->status == 'confirmed')
                                            <span class="badge bg-success">Confirmed</span>
                                        @else
                                            <span class="badge bg-danger">Cancelled</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($booking->rating)
                                            <span class="text-warning">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="fa{{ $i <= $booking->rating->rating ? 's' : 'r' }} fa-star"></i>
                                                @endfor
                                            </span>
                                            <div class="small text-muted">
                                                {{ $booking->rating->rating }}/5
                                            </div>
                                        @else
                                            <span class="text-muted">No rating</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('bookings.edit', $booking->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('payments.create', $booking->id) }}"
                                                class="btn btn-sm btn-outline-success" title="Add Payment">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </a>
                                            <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST"
                                                class="js-confirm-form" data-title="Delete this booking?"
                                                data-text="This action cannot be undone."
                                                data-confirm-text="Yes, delete">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger js-confirm-btn">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $bookings->links() }}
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
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
