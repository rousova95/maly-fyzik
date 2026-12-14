<?php

namespace App\Http\Controllers;

use App\Models\Experiment;

class ExperimentController extends Controller
{
    public function show(Experiment $experiment)
    {
        $experiment->load('categories');

        return view('experiment', [
            'experiment' => $experiment,
        ]);
    }
}