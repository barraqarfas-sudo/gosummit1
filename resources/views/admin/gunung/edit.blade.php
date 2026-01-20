@extends('layouts.admin')

@section('content')
<h3 class="fw-bold mb-4">Edit Data Gunung</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.gunung.update', $gunung->id_gunungs) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Gunung</label>
                <input type="text" name="nama" class="form-control" value="{{ $gunung->nama }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" value="{{ $gunung->lokasi }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Lengkap</label>
                <textarea name="deskripsi" class="form-control" rows="5" required>{{ $gunung->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Gunung</label>

                @if($gunung->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $gunung->gambar) }}" alt="Foto saat ini" class="img-thumbnail" style="height: 150px;">
                </div>
                @endif

                <input type="file" name="gambar" class="form-control" accept="image/*">
                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.gunung.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection