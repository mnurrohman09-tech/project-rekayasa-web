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
    public function index(Request $request) // 1. Tambahkan parameter Request $request
    {
        $search = $request->input('search');

        // 2. Tambahkan logika pencarian & pagination (atau tetap get() jika tidak ingin pakai pagination)
        $projects = Project::when($search, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('teknologi', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        })->latest()->paginate(6); // Bisa diubah jadi ->get() jika tidak pakai pagination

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