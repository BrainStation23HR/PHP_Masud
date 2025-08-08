<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function checkStatus(Request $request)
    {
        $bookings = Booking::where('email', $request->email)->get();

        if ($bookings->isEmpty()) {
            return view('home', ['message' => 'Not Booked']);
        }

        $bookingStatus = $bookings->map(function ($booking) {
            $now = Carbon::now();
            return [
                'location_id' => $booking->location_id,
                'desk_id' => $booking->desk_id,
                'start_time' => $booking->start_time,
                'status' => $booking->end_time && Carbon::parse($booking->end_time)->lt($now)
                    ? 'Completed'
                    : 'Upcoming',
            ];
        });

        return view('home', compact('bookingStatus'));
    }
}
