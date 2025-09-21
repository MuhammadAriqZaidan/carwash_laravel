<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with('car')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function carBookingsIndex(Car $car)
    {
        $bookings = $car->bookings()->where('user_id', Auth::id())->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create(Car $car)
    {
        return view('bookings.create', compact('car'));
    }

    public function store(Request $request, Car $car)
    {
        $request->validate([
            'booking_time' => 'required|date',
        ]);

        Booking::create([
            'user_id' => Auth::id(),
            'car_id' => $car->id,
            'booking_time' => $request->booking_time,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibuat!');
    }


    public function confirm(Booking $booking)
    {
        if ($booking->car->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengkonfirmasi booking ini.');
        }

        if ($booking->status === 'pending') {
            $booking->status = 'confirmed';
            $booking->save();
            return redirect()->route('bookings.index')->with('success', 'Booking berhasil dikonfirmasi!');
        }

        return redirect()->route('bookings.index')->with('error', 'Booking sudah dikonfirmasi atau dibatalkan.');
    }

    public function destroy(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403); 
        }

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibatalkan.');
    }
}
