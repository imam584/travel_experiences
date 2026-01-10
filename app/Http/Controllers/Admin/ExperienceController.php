<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::orderBy('created_at', 'desc')->get();
        return view('pages.admin.experiences.index', compact('experiences'));
    }

    public function create()
    {
        return view('pages.admin.experiences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'location' => 'required|max:255',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images/experiences'), $imageName);
            $validated['image'] = $imageName;
        }

        Experience::create($validated);

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman berhasil ditambahkan!');
    }

    public function show($id)
    {
        $experience = Experience::findOrFail($id);
        return view('pages.admin.experiences.show', compact('experience'));
    }

    public function edit($id)
    {
        $experience = Experience::findOrFail($id);
        return view('pages.admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, $id)
    {
        $experience = Experience::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'location' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $oldImagePath = public_path('images/experiences/' . $experience->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images/experiences'), $imageName);
            $validated['image'] = $imageName;
        }

        $experience->update($validated);

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman berhasil diupdate!');
    }

    public function destroy($id)
    {
        $experience = Experience::findOrFail($id);

        $imagePath = public_path('images/experiences/' . $experience->image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $experience->delete();

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman berhasil dihapus!');
    }
}