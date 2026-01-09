<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $experiences = Experience::orderBy('created_at', 'desc')->get();
        return view('pages.admin.experiences.index', compact('experiences'));
    }

    // Form tambah data
    public function create()
    {
        return view('pages.admin.experiences.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'location' => 'required|max:255',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Upload gambar
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images/experiences'), $imageName);
            $validated['image'] = $imageName;
        }

        Experience::create($validated);

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman berhasil ditambahkan!');
    }

    // Tampilkan detail
    public function show($id)
    {
        $experience = Experience::findOrFail($id);
        return view('pages.admin.experiences.show', compact('experience'));
    }

    // Form edit data
    public function edit($id)
    {
        $experience = Experience::findOrFail($id);
        return view('pages.admin.experiences.edit', compact('experience'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $experience = Experience::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'location' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Jika ada gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            $oldImagePath = public_path('images/experiences/' . $experience->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            // Upload gambar baru
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images/experiences'), $imageName);
            $validated['image'] = $imageName;
        }

        $experience->update($validated);

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman berhasil diupdate!');
    }

    // Hapus data
    public function destroy($id)
    {
        $experience = Experience::findOrFail($id);

        // Hapus gambar
        $imagePath = public_path('images/experiences/' . $experience->image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $experience->delete();

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman berhasil dihapus!');
    }
}