@extends('layouts.admin')

@section('content')
<h3 class="fw-bold mb-4">Edit Harga Tiket</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.harga.update', $harga->id_harga) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Pilih Jalur Pendakian</label>
                <select name="jalur_id" class="form-select" required>
                    <option value="">-- Pilih Gunung & Jalur --</option>
                    @foreach($jalurs as $j)
                        <option value="{{ $j->id_jalur }}" {{ $harga->jalur_id == $j->id_jalur ? 'selected' : '' }}>
                            {{ $j->gunung->nama }} - Via {{ $j->nama_jalur }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Hari</label>
                <select name="jenis_hari" class="form-select" required>
                    <option value="weekday" {{ $harga->jenis_hari == 'weekday' ? 'selected' : '' }}>Weekday (Senin - Jumat)</option>
                    <option value="weekend" {{ $harga->jenis_hari == 'weekend' ? 'selected' : '' }}>Weekend (Sabtu - Minggu & Libur)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nominal Harga (Rp)</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="harga" class="form-control" value="{{ $harga->harga }}" min="0" required>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.harga.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection