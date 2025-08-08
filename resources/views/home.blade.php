@extends('layout')

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Check Your Booking Status</h2>

        <!-- Booking Status Form -->
        <form method="POST" action="{{ route('check.status') }}" class="card p-4 shadow-sm">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Enter your email address</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" required>

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($errors->has('email') && !$errors->get('email')[0] == 'Not booked')
                    <div class="text-danger mt-2">{{ $errors->first('email') }}</div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary w-100">Check Status</button>
        </form>

        <!-- Booking Status Table -->
        @isset($bookingStatus)
            <div class="mt-5">
                <h4>Booking Result</h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped mt-3">
                        <thead class="table-light">
                            <tr>
                                <th>Location ID</th>
                                <th>Desk ID</th>
                                <th>Start Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookingStatus as $booking)
                                <tr>
                                    <td>{{ $booking['location_id'] }}</td>
                                    <td>{{ $booking['desk_id'] }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking['start_time'])->format('Y-m-d H:i') }}</td>
                                    <td>
                                        @if ($booking['status'] === 'Completed')
                                            <span class="badge bg-success">Completed</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Upcoming</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endisset
        @isset($message)
            <div class="mt-5">
                <h4>Message</h4>
                <div class="text-danger fs-5">
                    {{ $message }}
                </div>
            </div>
        @endisset
    </div>
@endsection