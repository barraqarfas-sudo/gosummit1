@extends('layouts.admin')

@section('content')
<h3 class="fw-bold mb-4">Tambah Jalur Baru</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.jalur.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih Gunung</label>
                <select name="gunung_id" class="form-select" required>
                    <option value="">-- Pilih Gunung --</option>
                    @foreach($gunungs as $g)
                    <option value="{{ $g->id_gunungs }}">{{ $g->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Jalur</label>
                <input type="text" name="nama_jalur" class="form-control" placeholder="Contoh: Jalur Cibodas" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas Harian (Orang)</label>
                <input type="number" name="kapasitas_harian" class="form-control" placeholder="0" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Jalur</button>
                <a href="{{ route('admin.jalur.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection