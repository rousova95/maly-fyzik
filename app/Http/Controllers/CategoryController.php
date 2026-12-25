<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $experiments = $category->experiments()->orderBy('experiments.id')->paginate(6);

        return view('category', [
            'category' => $category,
            'experiments' => $experiments,
        ]);
    }
}