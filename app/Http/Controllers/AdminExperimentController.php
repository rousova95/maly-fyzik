<?php

namespace App\Http\Controllers;

use App\Models\Experiment;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminExperimentController extends Controller
{
    public function index()
    {
        $experiments = Experiment::with('categories')
            ->orderBy('id')
            ->get();

        return view('admin.index', [
            'experiments' => $experiments
        ]);
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.form', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'introduction' => 'required|string',
            'materials' => 'required|string',
            'procedure' => 'required|string',
            'result' => 'required|string',
            'explanation' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $image = $request->file('image');
        $filename = $image->hashName();

        $image->move(public_path('images/experiments'), $filename);

        $data['image_e'] = 'images/experiments/' . $filename;

        $experiment = Experiment::create($data);

        $experiment->categories()->sync($data['categories']);

        return redirect()->route('admin.experiments');
    }

    public function edit(Experiment $experiment)
    {
        $categories = Category::all();

        return view('admin.edit', [
            'experiment' => $experiment,
            'categories' => $categories
        ]);
    }
    public function update(Request $request, Experiment $experiment)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'introduction' => 'required|string',
            'materials' => 'required|string',
            'procedure' => 'required|string',
            'result' => 'required|string',
            'explanation' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = $image->hashName();

            $image->move(public_path('images/experiments'), $filename);

            $data['image_e'] = 'images/experiments/' . $filename;
        }

        $experiment->update($data);

        $experiment->categories()->sync($data['categories']);

        return redirect()->route('admin.experiments');
    }

    public function destroy(Experiment $experiment)
{
    $experiment->delete();

    return redirect()->route('admin.experiments');
}
}
