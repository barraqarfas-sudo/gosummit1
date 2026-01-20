@extends('layouts.admin')

@section('content')
<h3 class="fw-bold mb-4">Tambah Harga Tiket</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.harga.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Pilih Jalur Pendakian</label>
                <select name="jalur_id" class="form-select" required>
                    <option value="">-- Pilih Gunung & Jalur --</option>
                    @foreach($jalurs as $j)
                        <option value="{{ $j->id_jalur }}">
                            {{ $j->gunung->nama }} - Via {{ $j->nama_jalur }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Hari</label>
                <select name="jenis_hari" class="form-select" required>
                    <option value="weekday">Weekday (Senin - Jumat)</option>
                    <option value="weekend">Weekend (Sabtu - Minggu & Libur)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nominal Harga (Rp)</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="harga" class="form-control" placeholder="Contoh: 15000" min="0" required>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Harga</button>
                <a href="{{ route('admin.harga.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection