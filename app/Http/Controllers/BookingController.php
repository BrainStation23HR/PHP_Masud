<?php
namespace App\Http\Controllers;

use App\Models\Desk;
use App\Models\Booking;
use App\Models\Location;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $locations = Location::all();
        return view('booking', compact('locations'));
    }

    public function getAvailableDesks(Request $request)
    {
        $locations = Location::all();
        $availableDesks = collect();

        if ($request->filled(['date', 'start_time', 'end_time', 'location_id'])) {
            $locationId = $request->location_id;

            $start = Carbon::parse("{$request->date} {$request->start_time}");
            $end = Carbon::parse("{$request->date} {$request->end_time}");

            if ($start->diffInMinutes($end) != 60) {
                return back()->withErrors(['time' => 'Time block must be exactly 1 hour.'])->withInput();
            }

            $desks = Desk::where('location_id', $locationId)->get();

            $availableDesks = $desks->filter(function ($desk) use ($start, $end) {
                return !$desk->bookings()->where(function ($q) use ($start, $end) {
                    $q->where('start_time', '<', $end)
                        ->where('end_time', '>', $start);
                })->exists();
            });
        }

        return view('booking', compact('locations', 'availableDesks'));
    }

    public function book(Request $request)
    {
        $request->validate([
            'desk_id' => 'required|exists:desks,id',
            'location_id' => 'required|exists:locations,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'email' => 'required|email'
        ]);

        $start = Carbon::parse("{$request->date} {$request->start_time}");
        $end = Carbon::parse("{$request->date} {$request->end_time}");

        // ❌ Prevent double booking for this desk
        $overlap = Booking::where('desk_id', $request->desk_id)
            ->where(function ($q) use ($start, $end) {
                $q->where('start_time', '<', $end)
                    ->where('end_time', '>', $start);
            })
            ->exists();

        if ($overlap) {
            return back()->withErrors(['booking' => 'This desk is already booked in that time range.']);
        }

        // ❌ Prevent multiple bookings for same user (email)
        $hasBooking = Booking::where('email', $request->email)
            ->where('end_time', '>', Carbon::now())
            ->exists();

        if ($hasBooking) {
            return back()->withErrors(['booking' => 'You already have an active or upcoming booking.']);
        }

        // ✅ Book it
        Booking::create([
            'desk_id' => $request->desk_id,
            'location_id' => $request->location_id,
            'email' => $request->email,
            'start_time' => $start,
            'end_time' => $end
        ]);

        return redirect()->route('booking')->with('success', 'Desk successfully booked!');
    }
}
