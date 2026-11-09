@extends('admin.template')

@section('title', 'Data Project')

@section('content')

    <div class="row">

        <div class="col-md-12 mb-4">

            <div class="card border-0 shadow-sm rounded-3">

                <div class="card-body p-4">

                    <!-- JUDUL DAN TOMBOL -->
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                        <div>
                            <h5 class="fw-bold mb-1">Data Project</h5>
                            <p class="text-muted mb-0">
                                Daftar project yang telah dibuat.
                            </p>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-wrap">

                            <!-- PENCARIAN -->
                            <form action="{{ route('admin.projects.index') }}" method="GET">

                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Cari project..."
                                        value="{{ request('search') }}">

                                    <button type="submit" class="btn btn-outline-success">
                                        Search
                                    </button>
                                </div>

                            </form>

                            <!-- TAMBAH PROJECT -->
                            <a href="{{ route('admin.projects.create') }}" class="btn btn-success text-nowrap">
                                + Tambah Project
                            </a>

                        </div>

                    </div>

                    <!-- TABEL PROJECT -->
                    <div class="table-responsive">

                        <table class="table table-hover table-bordered align-middle w-100" id="tb_project">

                            <thead class="table-success">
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

                                        <td>{{ $index + 1 }}</td>

                                        <td class="text-center">

                                            @if ($project->image)
                                                <img src="{{ asset('images/' . $project->image) }}"
                                                    alt="{{ $project->title }}" class="img-thumbnail"
                                                    style="width: 80px; height: 60px; object-fit: cover;">
                                            @else
                                                <span class="text-muted small">
                                                    Tidak ada gambar
                                                </span>
                                            @endif

                                        </td>

                                        <td class="fw-semibold">
                                            {{ $project->title }}
                                        </td>

                                        <td style="min-width: 200px; max-width: 300px;">
                                            {{ \Illuminate\Support\Str::limit($project->description, 80) }}
                                        </td>

                                        <td>
                                            {{ $project->teknologi }}
                                        </td>

                                        <td>
                                            <span class="badge bg-success">
                                                {{ $project->status }}
                                            </span>
                                        </td>

                                        <td class="text-nowrap">

                                            <!-- EDIT -->
                                            <a href="{{ route('admin.projects.edit', $project->id) }}"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <!-- DELETE -->
                                            <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus project ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Data project belum tersedia.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
