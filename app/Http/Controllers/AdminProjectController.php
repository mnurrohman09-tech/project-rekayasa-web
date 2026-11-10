<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Selesai,In Progress',
        ], [
            'title.required' => 'Judul project wajib diisi.',
            'description.required' => 'Deskripsi project wajib diisi.',
            'teknologi.required' => 'Teknologi wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus Selesai atau In Progress.',
        ]);

        $data = $request->only(['title', 'description', 'teknologi', 'status']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $data['image'] = $namaFile;
        }

        Project::create($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Selesai,In Progress',
        ], [
            'title.required' => 'Judul project wajib diisi.',
            'description.required' => 'Deskripsi project wajib diisi.',
            'teknologi.required' => 'Teknologi wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus Selesai atau In Progress.',
        ]);

        $data = $request->only(['title', 'description', 'teknologi', 'status']);

        if ($request->hasFile('image')) {
            // Hapus gambar lama kalau ada, supaya folder images tidak menumpuk file tak terpakai
            if ($project->image && file_exists(public_path('images/' . $project->image))) {
                unlink(public_path('images/' . $project->image));
            }

            $file = $request->file('image');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $data['image'] = $namaFile;
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        // Hapus file gambarnya sekalian supaya tidak jadi sampah di folder public/images
        if ($project->image && file_exists(public_path('images/' . $project->image))) {
            unlink(public_path('images/' . $project->image));
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }

    public function exportPdf()
    {
        $projects = Project::all();

        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'))
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'chroot' => public_path(),
                'isRemoteEnabled' => true,
            ]);

        return $pdf->stream('projects.pdf');
    }
}