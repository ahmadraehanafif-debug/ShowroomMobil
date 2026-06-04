<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Booking;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $totalCars = Car::count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $totalPosts = BlogPost::count();

        return view('admin.dashboard', [
            'totalCars' => $totalCars,
            'totalBookings' => $totalBookings,
            'pendingBookings' => $pendingBookings,
            'totalPosts' => $totalPosts
        ]);
    }

    public function carIndex()
    {
        $cars = Car::paginate(20);
        return view('admin.cars.index', ['cars' => $cars]);
    }

    public function carCreate()
    {
        return view('admin.cars.create');
    }

    public function carStore(Request $request)
    {
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:2000',
            'price' => 'required|numeric|min:0',
            'engine_type' => 'required|string',
            'transmission' => 'required|string',
            'fuel_type' => 'required|string',
            'seating' => 'required|integer|min:1',
            'color' => 'required|string',
            'description' => 'nullable|string',
            'meta_description' => 'nullable|string'
        ]);

        $validated['slug'] = \Illuminate\Support\Str::slug($validated['brand'] . ' ' . $validated['model'] . ' ' . $validated['year']);

        Car::create($validated);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Mobil berhasil ditambahkan!');
    }

    public function carEdit(Car $car)
    {
        return view('admin.cars.edit', ['car' => $car]);
    }

    public function carUpdate(Request $request, Car $car)
    {
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:2000',
            'price' => 'required|numeric|min:0',
            'engine_type' => 'required|string',
            'transmission' => 'required|string',
            'fuel_type' => 'required|string',
            'seating' => 'required|integer|min:1',
            'color' => 'required|string',
            'description' => 'nullable|string',
            'meta_description' => 'nullable|string'
        ]);

        $car->update($validated);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Mobil berhasil diperbarui!');
    }

    public function carDestroy(Car $car)
    {
        $car->delete();
        return redirect()->route('admin.cars.index')
            ->with('success', 'Mobil berhasil dihapus!');
    }

    public function bookingIndex()
    {
        $bookings = Booking::with('car', 'user')->latest()->paginate(20);
        return view('admin.bookings.index', ['bookings' => $bookings]);
    }

    public function bookingUpdate(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);

        $booking->update($validated);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Status pemesanan berhasil diperbarui!');
    }
}

