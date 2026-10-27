@extends('Admin.template')

@section('title', 'Tambah Project')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h5 class="mb-4">Tambah Data Project</h5>

            <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Project</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Teknologi</label>
                    <input type="text" name="technology" class="form-control" value="{{ old('technology') }}" required>
                    @error('technology')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>
                            In Progress
                        </option>
                    </select>
                    @error('status')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Gambar Project</label>
                    <input type="file" name="images" class="form-control" accept="image/jpeg,image/png,image/webp"
                        required>
                    <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    @error('images')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Project
                </button>

                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
