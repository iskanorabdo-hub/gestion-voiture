<?php

namespace App\Http\Controllers\Client;

use App\Models\Car;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function home()
    {
        \ = Car::latest()->take(6)->get();
        \ = Car::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(4)
            ->get();
        
        return view('client.home', compact('latestCars', 'popularCars'));
    }

    public function cars(Request \)
    {
        \ = Car::query();

        if (\->filled('car_type')) {
            \->where('car_type', \->car_type);
        }

        if (\->filled('min_price')) {
            \->where('daily_rent_price', '>=', \->min_price);
        }

        if (\->filled('max_price')) {
            \->where('daily_rent_price', '<=', \->max_price);
        }

        if (\->filled('search')) {
            \->where(function(\) use (\) {
                \->where('name', 'like', '%' . \->search . '%')
                  ->orWhere('brand', 'like', '%' . \->search . '%')
                  ->orWhere('model', 'like', '%' . \->search . '%');
            });
        }

        \ = \->paginate(12);
        \ = Car::distinct()->pluck('car_type');

        return view('client.cars.index', compact('cars', 'carTypes'));
    }

    public function show(Car \)
    {
        \ = Car::where('car_type', \->car_type)
            ->where('id', '!=', \->id)
            ->take(3)
            ->get();

        return view('client.cars.show', compact('car', 'relatedCars'));
    }

    public function profile()
    {
        \ = Auth::user();
        \ = \->bookings()->with('car')->latest()->get();
        
        return view('client.profile', compact('user', 'bookings'));
    }
}
