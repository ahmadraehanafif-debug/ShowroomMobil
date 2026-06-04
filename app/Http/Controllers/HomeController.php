<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\BlogPost;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCars = Car::latest()->take(6)->get();
        $latestBlogs = BlogPost::where('published_at', '!=', null)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('home', [
            'featuredCars' => $featuredCars,
            'latestBlogs' => $latestBlogs
        ]);
    }
}

