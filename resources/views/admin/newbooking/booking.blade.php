@extends('dashboard')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-8 offset-2 card p-4 shadow-sm rounded border-0">

                <form action="{{ route('bookings.store') }}" method="post">
                    @csrf

                    <div class="card-body">
                        <h3 class="mb-4 text-primary fw-bold text-center">🏨 New Booking Reservation</h3>
                        <hr class="mb-4">

                        <h5 class="text-secondary mb-3"><i class="fas fa-user-circle me-2"></i>Guest Information</h5>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Guest Full Name</label>
                                    <input type="text" name="guest_name" class="form-control"
                                        placeholder="Enter guest name..." required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control" placeholder="09-xxxxxxxxx"
                                        required>
                                </div>
                            </div>
                        </div>

                        <h5 class="text-secondary mb-3"><i class="fas fa-bed me-2"></i>Stay Details</h5>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Select Room Type</label>
                                    <select name="room_type_id" class="form-control" required>
                                        <option value="">Choose Room Type...</option>
                                        @foreach ($roomTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }} -
                                                (${{ $type->price }}/night)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Room</label>
                                    <select name="room_id" class="form-control" required>
                                        <option value="">Choose Room </option>
                                        @foreach ($rooms as $room)
                                            <option value="{{ $room->id }}">{{ $room->roomName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Check-in Date</label>
                                    <input type="date" name="check_in" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Check-out Date</label>
                                    <input type="date" name="check_out" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Special Requests (Optional)</label>
                            <textarea name="note" cols="30" rows="3" class="form-control"
                                placeholder="Extra pillows, early check-in, etc..."></textarea>
                        </div>

                        <div class="row mt-4">
                            <div class="col-6">
                                <a href="{{ route('bookings.list') }}"
                                    class="btn btn-outline-secondary w-100 rounded">Cancel</a>
                            </div>
                            <div class="col-6">
                                <button type="submit" class="btn btn-primary w-100 rounded shadow-sm">
                                    <i class="fas fa-check-circle me-1"></i> Confirm Booking
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
