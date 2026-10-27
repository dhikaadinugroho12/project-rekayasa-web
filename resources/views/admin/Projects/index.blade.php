@extends('admin.template')

@section('title', 'Project Page')

@section('content')
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <h5 class="mb-0">Data Project</h5>

                        <div class="d-flex align-items-center gap-2">
                            {{-- Form pencarian --}}
                            <form action="{{ route('admin.projects.index') }}" method="GET">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Cari project..."
                                        value="{{ request('search') }}" style="min-width: 180px;">

                                    <button type="submit" class="btn btn-outline-primary">
                                        Search
                                    </button>
                                </div>
                            </form>

                            {{-- Tombol tambah data --}}
                            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary text-nowrap">
                                Tambah Data
                            </a>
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
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            @if ($project->image)
                                                <img src="{{ asset('images/' . $project->image) }}"
                                                    alt="{{ $project->title }}" class="img-thumbnail"
                                                    style="width: 80px; height: 50px; object-fit: cover;">
                                            @else
                                                <span>No Image Available</span>
                                            @endif
                                        </td>

                                        <td>{{ $project->title }}</td>
                                        <td>{{ $project->description }}</td>
                                        <td>{{ $project->teknologi }}</td>
                                        <td>{{ $project->status }}</td>

                                        <td>
                                            <a href="{{ route('admin.projects.edit', $project->id) }}"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Apakah data ini akan dihapus?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            Data project tidak ditemukan.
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
