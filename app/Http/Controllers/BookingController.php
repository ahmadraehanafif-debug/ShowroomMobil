<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk melakukan tes drive.');
        }

        $user = auth()->user();
        if (!$user->hasCompleteProfile()) {
            return redirect()->route('customer.profile')->with('error', 'Lengkapi data diri di profil sebelum mengajukan tes drive.');
        }

        if (!$user->is_verified) {
            return redirect()->route('customer.profile')->with('error', 'Akun Anda belum diverifikasi admin. Tunggu konfirmasi sebelum mengajukan tes drive.');
        }

        $carId = $request->query('car_id');
        $car = $carId ? Car::findOrFail($carId) : null;

        return view('bookings.create', ['car' => $car]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user || !$user->hasCompleteProfile() || !$user->is_verified) {
            return redirect()->route('customer.profile')->with('error', 'Profil harus lengkap dan terverifikasi sebelum melakukan tes drive.');
        }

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

        $booking = Booking::create($validated);

        $message = "Booking Tes Drive Baru:\n"
            . "Nama: {$booking->customer_name}\n"
            . "Email: {$booking->customer_email}\n"
            . "Telepon: {$booking->customer_phone}\n"
            . "Mobil: {$booking->car->brand} {$booking->car->model}\n"
            . "Tanggal: {$booking->booking_date->format('d F Y')}\n"
            . "Waktu: {$booking->preferred_time->format('H:i')}\n"
            . ($booking->message ? "Pesan: {$booking->message}\n" : '');

        $whatsappUrl = 'https://api.whatsapp.com/send?phone=6287724976891&text=' . urlencode($message);

        return redirect()->away($whatsappUrl);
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

