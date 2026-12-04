<?php

namespace App\Http\Controllers;

use App\Models\TourGuide;
use Illuminate\Http\Request;

class TourGuideController extends Controller
{
    public function index()
    {
        $guides = TourGuide::where('is_available', true)
            ->latest()
            ->get();

        return view('tour-guides.index', compact('guides'));
    }

    public function show($id)
    {
        $guide = TourGuide::where('is_available', true)
            ->findOrFail($id);

        return view('tour-guides.show', compact('guide'));
    }
}
