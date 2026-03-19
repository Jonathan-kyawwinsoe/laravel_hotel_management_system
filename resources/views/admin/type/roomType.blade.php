@extends('dashboard')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-8 offset-2 card p-3 shadow-sm rounded">
                <form action="{{ route('room-types.store') }}" method="post" enctype="multipart/form-data">
                    @csrf <div class="card-body">
                        <h4 class="mb-4 text-primary">Create New Room Type</h4>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label font-weight-bold">Room Type Name</label>
                                    <input type="text" name="roomTypeName" class="form-control"
                                        placeholder="e.g. Deluxe Double Room" required>
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label font-weight-bold">Max Occupancy (Capacity)</label>
                                    <select name="capacity" class="form-control" required>
                                        <option value="">Choose Capacity...</option>
                                        <option value="1">1 Person</option>
                                        <option value="2">2 Persons</option>
                                        <option value="3">3 Persons</option>
                                        <option value="4">4+ Persons</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label font-weight-bold">Base Price (Per Night)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="price" class="form-control" placeholder="0.00"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label font-weight-bold">Available Rooms (Count)</label>
                                    <input type="number" name="total_rooms" class="form-control" placeholder="e.g. 10">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-weight-bold">Amenities / Description</label>
                            <textarea name="description" cols="30" rows="5" class="form-control"
                                placeholder="Describe room features (e.g. WiFi, Aircon, Bathtub...)"></textarea>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary w-100 rounded shadow-sm py-2">
                                <i class="fas fa-plus-circle me-1"></i> Save Room Type
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="">
            <table class="table table-hover shadow-sm ">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Capacity</th>
                        <th>Price</th>
                        <th>Total Rooms</th>
                        <th>Description</th>
                        <th>Created Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roomTypes as $type)
                        <tr>
                            <td>{{ $type->id }}</td>
                            <td>{{ $type->name }}</td>
                            <td>{{ $type->capacity }}</td>
                            <td>{{ $type->price }}</td>
                            <td>{{ $type->total_rooms }}</td>
                            <td>{{ $type->description }}</td>
                            <td>{{ $type->created_at->format('d-M-Y') }}</td>
                            <td>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
