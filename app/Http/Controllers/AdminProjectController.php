<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;

class AdminProjectController extends Controller
{
    // Menampilkan semua project
    public function index()
    {
        $projects = Project::latest()->get();

        return view('admin.projects.index', compact('projects'));
    }

    // Menampilkan form tambah project
    public function create()
    {
        return view('admin.projects.create');
    }

    // Menyimpan project baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technology' => 'required|string|max:255',
            'status' => 'required|string|max:50',
            'images' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['images'] = $request->file('images')->store('projects', 'public');

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil ditambahkan.');
    }

    // Menampilkan detail project
    public function show(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.show', compact('project'));
    }

    // Menampilkan form edit
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.edit', compact('project'));
    }

    // Menyimpan perubahan project
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technology' => 'required|string|max:255',
            'status' => 'required|string|max:50',
            'images' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Jangan menimpa gambar lama jika tidak ada gambar baru
        unset($validated['images']);

        if ($request->hasFile('images')) {
            $oldImage = $project->images;

            $newImage = $request->file('images')->store('projects', 'public');

            $validated['images'] = $newImage;

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil diperbarui.');
    }

    // Menghapus project
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        if ($project->images) {
            Storage::disk('public')->delete($project->images);
        }

        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil dihapus.');
    }
}
