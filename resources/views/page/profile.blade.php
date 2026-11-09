@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center p-4">

                        <h2 class="mb-4">Profile Mahasiswa</h2>

                        <img src="{{ asset('gambar/profile.jpg') }}" alt="Foto Mahasiswa" class="rounded-circle mb-4"
                            width="150" height="150" style="object-fit: cover;">

                        <h4 class="fw-bold">{{ $mahasiswa['nama'] }}</h4>
                        <p class="text-muted">Mahasiswa Universitas Pamulang</p>

                        <hr>

                        <div class="text-start">
                            <p><strong>Nama:</strong> {{ $mahasiswa['nama'] }}</p>
                            <p><strong>NIM:</strong> {{ $mahasiswa['nim'] }}</p>
                            <p><strong>Program Studi:</strong> {{ $mahasiswa['prodi'] }}</p>
                            <p><strong>Kampus:</strong> {{ $mahasiswa['kampus'] }}</p>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <a href="{{ route('home') }}" class="btn btn-primary">Home</a>
                            <a href="{{ route('profile') }}" class="btn btn-primary">Profile</a>
                            <a href="{{ route('project.index') }}" class="btn btn-primary">Project</a>
                            <a href="{{ route('about') }}" class="btn btn-primary">About</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
