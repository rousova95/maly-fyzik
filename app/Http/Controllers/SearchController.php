<?php

namespace App\Http\Controllers;

use App\Models\Experiment;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q') ?? '');

        $experiments = collect();

        if ($query !== '') {
            $experiments = Experiment::with('categories')
                ->where(function ($search) use ($query) {
                    $search->where('title', 'LIKE', '%' . $query . '%')
                        ->orWhere('introduction', 'LIKE', '%' . $query . '%')
                        ->orWhere('materials', 'LIKE', '%' . $query . '%')
                        ->orWhere('procedure', 'LIKE', '%' . $query . '%')
                        ->orWhere('result', 'LIKE', '%' . $query . '%')
                        ->orWhere('explanation', 'LIKE', '%' . $query . '%')
                        ->orWhereHas('categories', function ($category) use ($query) {
                            $category->where('name_c', 'LIKE', '%' . $query . '%');
                        });
               })->orderBy('id')->paginate(6)->withQueryString();
        }

        return view('search', [
            'query' => $query,
            'experiments' => $experiments,
        ]);
    }
}