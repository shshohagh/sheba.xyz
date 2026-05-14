<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $bookingsCount = $user->bookings()->count();
        $recentBookings = $user->bookings()->with('service')->latest()->take(5)->get();

        return view('dashboard.index', compact('bookingsCount', 'recentBookings'));
    }
}
