@extends('layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Search Available Desks</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('booking_get') }}" method="post" class="row g-3 mb-4">
        @csrf
        <div class="col-md-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" id="date" name="date" class="form-control" required value="{{ old('date') }}">
        </div>

        <div class="col-md-3">
            <label for="start_time" class="form-label">Start Time</label>
            <input type="time" id="start_time" name="start_time" class="form-control" required value="{{ old('start_time') }}">
        </div>

        <div class="col-md-3">
            <label for="end_time" class="form-label">End Time</label>
            <input type="time" id="end_time" name="end_time" class="form-control" required value="{{ old('end_time') }}">
        </div>

        <div class="col-md-3">
            <label for="location_id" class="form-label">Location</label>
            <select name="location_id" id="location_id" class="form-select" required>
                <option value="">Select Location</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    @isset($availableDesks)
        <div class="card">
            <div class="card-header">Available Desks</div>
            <div class="card-body">
                @if($availableDesks->isEmpty())
                    <p class="text-danger">No available desks found for the selected time range.</p>
                @else
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Desk Number</th>
                                <th>Location</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($availableDesks as $desk)
                                <tr>
                                    <td>{{ $desk->desk_number }}</td>
                                    <td>{{ $desk->location->name }}</td>
                                    <td>
                                        <form action="{{ route('booking.book') }}" method="post" class="d-flex">
                                            @csrf
                                            <input type="hidden" name="desk_id" value="{{ $desk->id }}">
                                            <input type="hidden" name="location_id" value="{{ $desk->location_id }}">
                                            <input type="hidden" name="date" value="{{ old('date') }}">
                                            <input type="hidden" name="start_time" value="{{ old('start_time') }}">
                                            <input type="hidden" name="end_time" value="{{ old('end_time') }}">
                                            <input type="email" name="email" class="form-control me-2" placeholder="Enter email" required>
                                            <button type="submit" class="btn btn-success btn-sm">Book</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    @endisset
</div>
@endsection
