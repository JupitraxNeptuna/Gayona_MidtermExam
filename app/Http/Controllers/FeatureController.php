<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feature;

class FeatureController extends Controller
{
    public function index()
    {
        $features = Feature::orderByRaw('CAST(id AS UNSIGNED) ASC')->get();

        return view('pages.features', compact('features'));
    }
}
