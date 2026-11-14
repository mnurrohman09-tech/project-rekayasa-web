@extends('admin.template')
@section('title', 'Halaman Home')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <!-- Baris Atas: Search Bar di Kiri, Tombol di Kanan -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <!-- Form Search Manual -->
            <form action="{{ route('admin.projects.index') }}" method="GET" class="d-flex" style="width: 300px;">
                <input type="text" name="search" class="form-control me-2" placeholder="Cari project..." value="{{ request('search') }}">
                <button class="btn btn-outline-primary" type="submit">Cari</button>
                @if(request('search'))
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary ms-1">Reset</a>
                @endif
            </form>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">Tambah Data</a>
                <a href="{{ route('admin.projects.pdf') }}" target="_blank" class="btn btn-success">Export PDF</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered w-100" id="tb_project">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Teknologi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $index => $project)
                    <tr>
                        <!-- Jika pakai pagination, nomor urut otomatis menyesuaikan halaman aktif -->
                        <td>{{ $projects->firstItem() + $index }}</td>
                        <td>
                            <img src="{{ str_starts_with($project->image ?? '', 'projects/')
                                    ? asset('storage/'.$project->image)
                                    : asset('images/'.$project->image) }}" class="img-thumbnail"
                                style="width: 80px; height: 50px; object-fit: cover;">
                        </td>
                        <td>{{ $project->title }}</td>
                        <td>{{ $project->description }}</td>
                        <td>{{ $project->teknologi }}</td>
                        <td>{{ $project->status }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.projects.edit', $project->id) }}"
                                    class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.projects.destroy', $project->id) }}" method="post"
                                    onsubmit="return confirm('apakah data ini dihapus ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bagian Pagination agar data ke-7 sampai 10 bisa terlihat -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                Menampilkan {{ $projects->firstItem() ?? 0 }} sampai {{ $projects->lastItem() ?? 0 }} dari {{ $projects->total() }} data
            </div>
            <div>
                {{ $projects->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection