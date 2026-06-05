<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort_price')) {
            if ($request->sort_price === 'price_desc') {
                $query->orderBy('price', 'desc');
            } elseif ($request->sort_price === 'price_asc') {
                $query->orderBy('price', 'asc');
            }
        }

        if ($request->filled('sort_year')) {
            if ($request->sort_year === 'year_desc') {
                $query->orderBy('year', 'desc');
            } elseif ($request->sort_year === 'year_asc') {
                $query->orderBy('year', 'asc');
            }
        }

        $cars = $query->paginate(12);
        $brands = collect($this->allCarBrands())->unique()->sort()->values();

        $wishlistIds = [];
        if (Auth::check()) {
            $wishlistIds = Auth::user()->wishlists()->pluck('car_id')->toArray();
        }

        return view('cars.index', [
            'cars' => $cars,
            'brands' => $brands,
            'wishlistIds' => $wishlistIds,
        ]);
    }

    private function allCarBrands(): array
    {
        return [
            'Abarth', 'Alfa Romeo', 'Aston Martin', 'Audi', 'BAIC', 'Bentley', 'BMW', 'BYD',
            'Cadillac', 'Chevrolet', 'Chery', 'Chrysler', 'Citroen', 'Daihatsu', 'Datsun',
            'DFSK', 'Ferrari', 'Fiat', 'FORD', 'GAC', 'Geely', 'Genesis', 'Great Wall',
            'GMC', 'Hino', 'Honda', 'Hyundai', 'Infiniti', 'Isuzu', 'Jaguar', 'Jeep',
            'Kia', 'Lamborghini', 'Land Rover', 'Lexus', 'Maserati', 'Mazda', 'McLaren',
            'Mercedes-Benz', 'MG', 'Mini', 'Mitsubishi', 'Nissan', 'Opel', 'Pagani',
            'Peugeot', 'Porsche', 'Proton', 'Renault', 'Rolls-Royce', 'Saab', 'Seat',
            'Skoda', 'Smart', 'SsangYong', 'Subaru', 'Suzuki', 'Tata', 'Toyota', 'Volkswagen',
            'Volvo', 'Wuling', 'Zotye',
            // Merek historis atau jarang terlihat di Indonesia
            'Acura', 'AMC', 'Aixam', 'Asia', 'Austin', 'Bajaj', 'Bristol', 'DeLorean',
            'Dodge', 'Eagle', 'Foton', 'Holden', 'Isdera', 'Lancia', 'Lotus', 'Mahindra',
            'Maruti', 'Mitsubishi Fuso', 'Nissan Diesel', 'Packard', 'Peugot', 'Perodua',
            'Plymouth', 'Proton', 'Rover', 'Saipa', 'Scion', 'Shelby', 'Subaru', 'Tata',
            'Triumph', 'TVR', 'UMM', 'Vauxhall', 'Yamaha'
        ];
    }

    public function show(Car $car)
    {
        $car->increment('views');
        $relatedCars = Car::where('brand', $car->brand)
            ->where('id', '!=', $car->id)
            ->take(3)
            ->get();

        $inWishlist = false;
        if (Auth::check()) {
            $inWishlist = Auth::user()->wishlists()->where('car_id', $car->id)->exists();
        }

        return view('cars.show', [
            'car' => $car,
            'relatedCars' => $relatedCars,
            'inWishlist' => $inWishlist,
        ]);
    }
}

