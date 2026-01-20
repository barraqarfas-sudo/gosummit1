@extends('layouts.admin')

@section('content')
<h3 class="fw-bold mb-4">Edit Data Jalur</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.jalur.update', $jalur->id_jalur) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Gunung</label>
                <select name="gunung_id" class="form-select" required>
                    <option value="">-- Pilih Gunung --</option>
                    @foreach($gunungs as $g)
                    <option value="{{ $g->id_gunungs }}" {{ $jalur->gunung_id == $g->id_gunungs ? 'selected' : '' }}>
                        {{ $g->nama }}
                    </option>
                    @endforeach
                </select>
                <small class="text-muted">Pastikan jalur ini terhubung ke gunung yang benar.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Jalur</label>
                <input type="text" name="nama_jalur" class="form-control" value="{{ $jalur->nama_jalur }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas Harian (Orang)</label>
                <input type="number" name="kapasitas_harian" class="form-control" value="{{ $jalur->kapasitas_harian }}" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.jalur.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection