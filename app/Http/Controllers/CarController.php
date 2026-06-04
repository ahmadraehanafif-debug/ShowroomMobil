<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::query();

        if ($request->has('brand') && $request->brand) {
            $query->where('brand', $request->brand);
        }

        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('brand', 'like', "%{$search}%")
                ->orWhere('model', 'like', "%{$search}%");
        }

        $cars = $query->paginate(12);
        $brands = Car::distinct()->pluck('brand');

        return view('cars.index', [
            'cars' => $cars,
            'brands' => $brands
        ]);
    }

    public function show($slug)
    {
        $car = Car::where('slug', $slug)->firstOrFail();
        $car->increment('views');
        $relatedCars = Car::where('brand', $car->brand)
            ->where('id', '!=', $car->id)
            ->take(3)
            ->get();

        return view('cars.show', [
            'car' => $car,
            'relatedCars' => $relatedCars
        ]);
    }
}

