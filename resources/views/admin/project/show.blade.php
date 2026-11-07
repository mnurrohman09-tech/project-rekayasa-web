@extends('admin.template')

@section('title', 'Detail Project')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h5 class="mb-0">Detail Project</h5>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

            <table class="table table-borderless mb-0">
                <tr>
                    <th style="width: 180px;">Gambar</th>
                    <td>
                        @if ($project->image)
                            <img src="{{ asset('images/' . $project->image) }}" alt="Gambar Project"
                                class="img-fluid rounded border" style="max-width: 260px;">
                        @else
                            <span class="text-muted">Tidak ada gambar</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Judul</th>
                    <td>{{ $project->title }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $project->description }}</td>
                </tr>
                <tr>
                    <th>Teknologi</th>
                    <td>{{ $project->teknologi }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge {{ $project->status == 'Selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $project->status }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>{{ $project->created_at?->format('d M Y H:i') }}</td>
                </tr>
            </table>

            <div class="mt-4">
                <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
@endsection
