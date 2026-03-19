@extends('dashboard')

@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Room List</h1>
        </div>

        <div class="">
            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-body shadow">
                            <form action="{{ route('room.create') }}" method="post" class="p-3 rounded">
                                @csrf
                                <input type="text" name="roomName" value=""
                                    class=" form-control @error('roomName') is-invalid @enderror "
                                    placeholder="Room Name...">

                                <input type="submit" value="Create" class="btn btn-outline-primary mt-3">
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col ">
                    <table class="table table-hover shadow-sm ">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Created Date</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rooms as $room)
                                <tr>
                                    <td>{{ $room->id }}</td>
                                    <td>{{ $room->roomName }}</td>
                                    <td>{{ $room->created_at->format('d-M-Y') }}</td>
                                </tr>
                            @endforeach

                            @if ($rooms->isEmpty())
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No rooms found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
