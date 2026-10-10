@extends('layouts.app')

@section('title', 'Profile Mahasiswa')

@section('content')
<div class="container mt-5">
    <h1 class="text-center mb-4">Profile Mahasiswa</h1>
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-header text-center">
            {{-- Class d-block mx-auto memastikan gambar terpusat sempurna --}}
            <img src="{{ asset('images/profil.jpg') }}" 
                 alt="Foto Profil" 
                 class="img-fluid rounded-circle d-block mx-auto my-3" 
                 style="width: 150px; height: 150px; object-fit: cover;">
            <h3 class="card-title text-center">{{ $mahasiswa['nama'] }}</h3>
        </div>
        <div class="card-body">
            <p class="card-text"><strong>NIM: </strong> {{ $mahasiswa['nim'] }}</p>
            <p class="card-text"><strong>Program Studi: </strong> {{ $mahasiswa['prodi'] }}</p>
            <p class="card-text"><strong>Email: </strong> {{ $mahasiswa['email'] }}</p>
            <p class="card-text"><strong>Kampus: </strong> {{ $mahasiswa['kampus'] }}</p>
        </div>
    </div>
</div>
@endsection