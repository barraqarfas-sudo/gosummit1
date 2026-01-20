@extends('layouts.user')

@section('content')
<div class="container py-5">
    <div class="row mb-5 justify-content-center">
        <div class="col-md-8 text-center">
            <h2 class="fw-bold mb-3">Temukan Destinasi Pendakianmu</h2>
            <p class="text-muted">Cari gunung favoritmu dan rencanakan pendakian sekarang.</p>

            <form action="{{ route('cari') }}" method="GET" class="d-flex shadow-sm mt-4">
                <input type="text" name="search" class="form-control form-control-lg border-0" placeholder="Cari nama gunung atau lokasi..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary px-4">Cari</button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse($gunungs as $gunung)
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm overflow-hidden">
                <div style="height: 200px; overflow: hidden;">
                    @if($gunung->gambar)
                    <img src="{{ asset('storage/' . $gunung->gambar) }}" class="w-100 h-100 object-fit-cover" alt="{{ $gunung->nama }}">
                    @else
                    <div class="w-100 h-100 bg-secondary d-flex align-items-center justify-content-center text-white">
                        <span class="opacity-50"><i class="bi bi-image-fill fs-1"></i></span>
                    </div>
                    @endif
                </div>
                <div class="card-body">
                    <h5 class="card-title fw-bold text-dark">{{ $gunung->nama }}</h5>
                    <p class="text-primary small mb-2">
                        <i class="bi bi-geo-alt-fill"></i> {{ $gunung->lokasi }}
                    </p>
                    <p class="card-text text-muted small">
                        {{ Str::limit($gunung->deskripsi, 100) }}
                    </p>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('gunung.detail', $gunung->id_gunungs) }}" class="btn btn-outline-dark w-100">Lihat Detail & Jalur</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">Maaf, gunung yang Anda cari tidak ditemukan.</p>
            <a href="{{ route('cari') }}" class="btn btn-link">Lihat Semua Gunung</a>
        </div>
        @endforelse
    </div>
</div>
@endsection