@extends('dashboard')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-8 offset-2 card p-4 shadow-sm border-0">
                <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                    @csrf
                    @method('PUT') <h3 class="mb-4 text-primary fw-bold text-center">✏️ Edit Booking</h3>
                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="fw-bold">Guest Full Name</label>
                            <input type="text" name="guest_name" value="{{ $booking->guest_name }}" class="form-control"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold">Phone Number</label>
                            <input type="text" name="phone" value="{{ $booking->phone }}" class="form-control"
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Room Type</label>
                        <select name="room_type_id" class="form-control" required>
                            @foreach ($roomTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ $booking->room_type_id == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Room</label>
                        <select name="room_id" class="form-control" required>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" {{ $booking->room_id == $room->id ? 'selected' : '' }}>
                                    {{ $room->roomName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="fw-bold">Check-in</label>
                            <input type="date" name="check_in" value="{{ $booking->check_in }}" class="form-control"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold">Check-out</label>
                            <input type="date" name="check_out" value="{{ $booking->check_out }}" class="form-control"
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Booking Status</label>
                        <select name="status" class="form-control">
                            <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed
                            </option>
                            <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                            </option>
                        </select>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success w-100">Update Booking</button>
                        <a href="{{ route('bookings.index') }}" class="btn btn-link w-100 text-muted mt-2">Back to List</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
