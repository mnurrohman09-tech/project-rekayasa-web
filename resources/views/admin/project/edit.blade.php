@extends('admin.template')

@section('title', 'Edit Project')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h5 class="mb-0">Form Edit Project</h5>
                <a href="{{ route('admin.project.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

            <form action="{{ route('admin.project.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.project._form', ['project' => $project])

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.project.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
