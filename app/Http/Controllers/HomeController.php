<?php

namespace App\Http\Controllers;

use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id')->paginate(6);

        return view('home', [
            'categories' => $categories,
        ]);
    }
}