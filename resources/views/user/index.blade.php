@extends('layouts.user')

@section('content')
<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Petualangan Menantimu</h1>
        <p class="lead">Pesan tiket pendakian gunung favoritmu dengan mudah dan cepat.</p>
        <a href="{{ route('cari') }}" class="btn btn-lg btn-outline-light mt-3">Mulai Mendaki</a>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">REKOMENDASI !!</h2>
            <p class="text-muted">Gunung favorit para pendaki</p>
        </div>

        <div class="row g-4">
            @foreach($rekomendasi as $gunung)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div style="height: 200px; overflow: hidden; position: relative;">
                        @if($gunung->gambar)
                            <img src="{{ asset('storage/' . $gunung->gambar) }}" class="w-100 h-100 object-fit-cover" alt="{{ $gunung->nama }}">
                        @else
                            <div class="w-100 h-100 bg-secondary d-flex align-items-center justify-content-center text-white">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif

                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-warning text-dark shadow fw-bold">
                                <i class="bi bi-fire me-1"></i> {{ $gunung->bookings_count }}x Dipesan
                            </span>
                        </div>
                    </div>

                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">{{ $gunung->nama }}</h5>
                        <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-danger"></i> {{ $gunung->lokasi }}</p>
                        
                        <a href="{{ route('gunung.detail', $gunung->id_gunungs) }}" class="btn btn-outline-primary rounded-pill px-4">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection