<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExperienceController extends Controller
{
    // 🔹 LIST DATA
    public function index()
    {
        $experiences = Experience::latest()->get();
        return view('pages.admin.experiences.index', compact('experiences'));
    }

    // 🔹 FORM TAMBAH
    public function create()
    {
        return view('pages.admin.experiences.create');
    }

    // 🔹 SIMPAN DATA + UPLOAD GAMBAR
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // simpan gambar ke storage/app/public/experiences
        $imagePath = $request->file('image')->store('experiences', 'public');

        Experience::create([
            'title' => $request->title,
            'location' => $request->location,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Experience berhasil ditambahkan');
    }

    // 🔹 DETAIL (ADMIN)
    public function show(Experience $experience)
    {
        return view('pages.admin.experiences.show', compact('experience'));
    }

    // 🔹 FORM EDIT
    public function edit(Experience $experience)
    {
        return view('pages.admin.experiences.edit', compact('experience'));
    }

    // 🔹 UPDATE DATA
    public function update(Request $request, Experience $experience)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // hapus gambar lama
            Storage::disk('public')->delete($experience->image);

            $imagePath = $request->file('image')->store('experiences', 'public');
            $experience->image = $imagePath;
        }

        $experience->update([
            'title' => $request->title,
            'location' => $request->location,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Experience berhasil diperbarui');
    }

    // 🔹 HAPUS DATA
    public function destroy(Experience $experience)
    {
        Storage::disk('public')->delete($experience->image);
        $experience->delete();

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Experience berhasil dihapus');
    }
}
