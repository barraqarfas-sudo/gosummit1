@extends('layouts.admin')

@section('content')
<h3 class="fw-bold mb-4">Tambah Gunung Baru</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.gunung.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Gunung</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Gunung Rinjani" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lombok, Nusa Tenggara Barat" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Lengkap</label>
                <textarea name="deskripsi" class="form-control" rows="5" placeholder="Tuliskan deskripsi dan keindahan gunung ini..." required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Gunung (Opsional)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <small class="text-muted">Format: JPG, PNG. Maksimal 2MB.</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Gunung</button>
                <a href="{{ route('admin.gunung.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection