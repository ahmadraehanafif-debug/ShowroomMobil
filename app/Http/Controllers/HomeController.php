<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\BlogPost;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCars = Car::where('is_sold', false)
            ->latest()
            ->get();

        return view('home', [
            'featuredCars' => $featuredCars,
        ]);
    }
}

