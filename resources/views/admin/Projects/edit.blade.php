@extends('Admin.template')

@section('title', 'Edit Project')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h5 class="mb-4">Edit Data Project</h5>

            <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Project</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $project->title) }}"
                        required>
                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4" required>{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Teknologi</label>
                    <input type="text" name="technology" class="form-control"
                        value="{{ old('technology', $project->technology) }}" required>
                    @error('technology')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Selesai" {{ old('status', $project->status) == 'Selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="In Progress"
                            {{ old('status', $project->status) == 'In Progress' ? 'selected' : '' }}>
                            In Progress
                        </option>
                    </select>
                    @error('status')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Saat Ini</label><br>

                    @if ($project->images)
                        <img src="{{ asset('storage/' . $project->images) }}" alt="{{ $project->title }}"
                            class="img-thumbnail mb-2" style="width: 150px; height: 100px; object-fit: cover;">
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif
                </div>

                <div class="mb-4">
                    <label class="form-label">Ganti Gambar (opsional)</label>
                    <input type="file" name="images" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>
                    @error('images')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
