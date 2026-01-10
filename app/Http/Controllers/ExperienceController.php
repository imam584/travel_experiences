<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        if ($search) {
            $experiences = Experience::where('title', 'LIKE', "%{$search}%")
                ->orWhere('location', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%")
                ->get();
        } else {
            $experiences = Experience::all();
        }
        
        return view('pages.experiences', compact('experiences', 'search'));
    }

    public function show($id)
    {
        $experience = Experience::findOrFail($id);
        return view('pages.experience-detail', compact('experience'));
    }
}