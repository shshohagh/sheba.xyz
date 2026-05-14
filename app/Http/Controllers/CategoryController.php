<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)->get();

        return view('categories.index', compact('categories'));
    }

    public function show($slug)
    {
        $category = Category::where('slug', $slug)->where('status', true)->firstOrFail();
        $services = $category->services()->where('status', true)->get();

        return view('categories.show', compact('category', 'services'));
    }
}
