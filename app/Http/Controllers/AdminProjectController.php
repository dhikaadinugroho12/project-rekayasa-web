<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class AdminProjectController extends Controller
{
    // Menampilkan semua project dan fitur pencarian
    public function index(Request $request)
    {
        $projects = Project::when($request->search, function ($query, $search) {
            $query->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('teknologi', 'like', '%' . $search . '%');
        })
        ->latest()
        ->get();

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
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi'   => 'required|string|max:255',
            'status'      => 'required|string|max:50',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['image'] = $request->file('image')->store('projects', 'public');

        Project::create($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    // Menampilkan detail project
    public function show(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.show', compact('project'));
    }

    // Menampilkan form edit project
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.edit', compact('project'));
    }

    // Memperbarui data project
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi'   => 'required|string|max:255',
            'status'      => 'required|string|max:50',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }

            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    // Menghapus project
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }

    // Export PDF semua project
    public function exportPdf()
    {
        $projects = Project::all();

        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-projects.pdf');
    }

    // Export PDF detail project berdasarkan ID
    public function exportPdfById($id)
    {
        $project = Project::findOrFail($id);

        $pdf = Pdf::loadView(
            'admin.projects.pdf_single',
            compact('project')
        );

        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream(
            'laporan-project-' . $project->id . '.pdf'
        );
    }
}
