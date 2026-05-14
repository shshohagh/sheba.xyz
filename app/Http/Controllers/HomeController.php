<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)->withCount('services')->get();
        $featuredServices = Service::where('status', true)
            ->inRandomOrder()
            ->take(8)
            ->get();

        return view('home.index', compact('categories', 'featuredServices'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $categories = Category::where('status', true)->withCount('services')->get();
        $services = Service::where('status', true)
            ->where('name', 'like', "%{$query}%")
            ->get();
        $featuredServices = collect();

        return view('home.index', compact('categories', 'services', 'featuredServices'));
    }
}
