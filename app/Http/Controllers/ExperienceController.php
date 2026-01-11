<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
   public function index(Request $request)
   {
    $search = $request->input('search');
    
    // Kita buat query dasar terlebih dahulu
    $query = Experience::query();

    // Jika ada pencarian, tambahkan filter
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('location', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    // Gunakan paginate() alih-alih get() atau all()
    // Angka 9 artinya menampilkan 9 data per halaman (3 baris x 3 kolom)
    $experiences = $query->latest()->paginate(9)->withQueryString();
    
    return view('pages.experiences', compact('experiences', 'search'));
    }
}