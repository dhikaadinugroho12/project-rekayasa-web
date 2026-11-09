@extends('admin.template')

@section('title', 'Dashboard')

@section('content')

    <div class="container-fluid">

        <div class="mb-4">
            <h3 class="fw-bold">Dashboard Admin</h3>
            <p class="text-muted">
                Selamat datang di halaman pengelolaan proyek.
            </p>
        </div>

        <div class="row">

            <div class="col-md-7 mb-4">
                <div class="card border-0 shadow-sm text-white"
                    style="background: linear-gradient(135deg, #176b3a, #2e9b60);">
                    <div class="card-body p-4">

                        <h4 class="fw-bold">Selamat Datang, Admin!</h4>

                        <p class="mb-3">
                            Sistem Manajemen Proyek Laravel
                        </p>

                        <p class="mb-0">
                            Kelola data proyek dengan lebih mudah melalui
                            halaman administrator ini.
                        </p>

                    </div>
                </div>
            </div>

            <div class="col-md-5 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">Pengelolaan Proyek</h5>

                        <p class="text-muted">
                            Masuk ke halaman data proyek untuk melihat,
                            menambahkan, mengubah, dan menghapus proyek.
                        </p>

                        <a href="{{ route('admin.projects.index') }}" class="btn btn-success">
                            Kelola Proyek
                        </a>

                    </div>
                </div>
            </div>

        </div>

    </div>

@endsection
