@extends('admin.template')

@section('title', 'Data Project')

@section('content')

    <div class="row">
        <div class="col-md-12 mb-4">

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <!-- HEADER PROJECT -->
                    <div class="project-header">

                        <!-- JUDUL KIRI -->
                        <div class="project-heading">
                            <h5 class="fw-bold mb-1">Data Project</h5>
                            <p class="text-muted mb-0">
                                Daftar project yang telah dibuat.
                            </p>
                        </div>

                        <!-- TOOLBAR KANAN -->
                        <div class="project-toolbar">

                            <!-- EXPORT PDF -->
                            <a href="{{ route('admin.projects.exportPdf') }}" class="btn btn-primary text-nowrap">
                                <i class="bi bi-file-earmark-pdf"></i>
                                Export PDF
                            </a>

                            <!-- SEARCH -->
                            <form action="{{ route('admin.projects.index') }}" method="GET" class="project-search">

                                <input type="text" name="search" class="form-control" placeholder="Cari project..."
                                    value="{{ request('search') }}">

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i>
                                    Search
                                </button>

                            </form>

                            <!-- TAMBAH PROJECT -->
                            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary text-nowrap">
                                <i class="bi bi-plus-lg"></i>
                                Tambah Project
                            </a>

                        </div>

                    </div>

                    <!-- GARIS PEMISAH -->
                    <hr class="project-divider">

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

                                        <!-- NO -->
                                        <td>{{ $index + 1 }}</td>

                                        <!-- GAMBAR -->
                                        <td class="text-center">

                                            @if ($project->image)
                                                <img src="{{ asset('images/' . basename($project->image)) }}"
                                                    alt="{{ $project->title }}" class="img-thumbnail"
                                                    style="width: 80px; height: 60px; object-fit: cover;">
                                            @else
                                                <span class="text-muted small">
                                                    Tidak ada gambar
                                                </span>
                                            @endif

                                        </td>

                                        <!-- JUDUL -->
                                        <td class="fw-semibold">
                                            {{ $project->title }}
                                        </td>

                                        <!-- DESKRIPSI -->
                                        <td style="min-width: 200px; max-width: 300px;">
                                            {{ \Illuminate\Support\Str::limit($project->description, 80) }}
                                        </td>

                                        <!-- TEKNOLOGI -->
                                        <td>
                                            {{ $project->teknologi }}
                                        </td>

                                        <!-- STATUS -->
                                        <td>
                                            <span class="badge bg-success">
                                                {{ $project->status }}
                                            </span>
                                        </td>

                                        <!-- AKSI -->
                                        <td class="text-nowrap">

                                            <!-- EXPORT PDF DETAIL -->
                                            <a href="{{ route('admin.projects.pdfSingle', $project->id) }}"
                                                class="btn btn-info btn-sm" target="_blank">
                                                Export PDF
                                            </a>

                                            <!-- EDIT -->
                                            <a href="{{ route('admin.projects.edit', $project->id) }}"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <!-- HAPUS -->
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

@push('styles')
    <style>
        /* HEADER PROJECT */
        .project-header {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 20px;
            width: 100%;
        }

        /* JUDUL KIRI */
        .project-heading {
            flex-shrink: 0;
        }

        /* TOOLBAR KANAN */
        .project-toolbar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            gap: 8px;
        }

        /* SEARCH HORIZONTAL */
        .project-search {
            display: flex !important;
            flex-direction: row !important;
            align-items: stretch !important;
            width: 350px;
            margin: 0;
        }

        .project-search .form-control {
            flex: 1;
            min-width: 0;
            border-radius: 6px 0 0 6px;
        }

        .project-search .btn {
            border-radius: 0 6px 6px 0;
            white-space: nowrap;
        }

        /* GARIS PEMISAH */
        .project-divider {
            margin: 25px 0 20px;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .project-header {
                flex-wrap: wrap;
            }

            .project-toolbar {
                width: 100%;
                flex-wrap: wrap;
                justify-content: flex-start !important;
            }

            .project-search {
                max-width: 100%;
            }
        }
    </style>
@endpush
