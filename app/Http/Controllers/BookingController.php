<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $carId = $request->query('car_id');
        $car = $carId ? Car::findOrFail($carId) : null;

        return view('bookings.create', ['car' => $car]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'booking_date' => 'required|date|after:today',
            'preferred_time' => 'required|date_format:H:i',
            'message' => 'nullable|string'
        ]);

        $validated['user_id'] = auth()->id();

        Booking::create($validated);

        return redirect()->route('bookings.confirmation')
            ->with('success', 'Pemesanan tes drive berhasil dibuat!');
    }

    public function confirmation()
    {
        return view('bookings.confirmation');
    }

    public function show($id)
    {
        $booking = Booking::findOrFail($id);

        if (auth()->id() !== $booking->user_id && !auth()->user()->is_admin) {
            abort(403);
        }

        return view('bookings.show', ['booking' => $booking]);
    }
}

