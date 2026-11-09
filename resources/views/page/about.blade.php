@extends('layouts.app')

@section('title', 'About')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h2 class="mb-4">Tentang Aplikasi</h2>

                        <p>
                            Website ini dibuat sebagai media pembelajaran
                            praktikum mata kuliah Rekayasa Web.
                        </p>

                        <p>
                            Website ini berisi beberapa halaman, yaitu Home,
                            Profile, Project, dan About. Pengunjung dapat
                            melihat informasi mahasiswa serta berbagai
                            project yang telah dibuat.
                        </p>

                        <p>
                            Website ini dikembangkan menggunakan framework
                            Laravel dan Bootstrap.
                        </p>

                        <a href="{{ route('home') }}" class="btn btn-primary mt-3">
                            Kembali ke Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
