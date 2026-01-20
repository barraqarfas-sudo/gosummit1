@extends('layouts.user')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cari') }}">Cari Gunung</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $gunung->nama }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden mb-4">
                @if($gunung->gambar)
                <img src="{{ asset('storage/' . $gunung->gambar) }}" class="img-fluid w-100" style="max-height: 450px; object-fit: cover;" alt="{{ $gunung->nama }}">
                @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 400px;">
                    <span class="fs-4">Tidak ada foto tersedia</span>
                </div>
                @endif
            </div>

            <div class="mb-5">
                <h1 class="fw-bold text-dark">{{ $gunung->nama }}</h1>
                <p class="text-muted fs-5"><i class="bi bi-geo-alt-fill text-danger me-2"></i>{{ $gunung->lokasi }}</p>
                <hr>
                <h5 class="fw-bold mt-4">Tentang Gunung Ini</h5>
                <p class="text-secondary" style="line-height: 1.8; text-align: justify;">
                    {!! nl2br(e($gunung->deskripsi)) !!}
                </p>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1;">
                <div class="card-header bg-primary text-white p-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-ticket-perforated me-2"></i>Pilih Jalur Pendakian</h5>
                </div>
                <div class="card-body p-0">

                    @if($gunung->jalur->count() > 0)
                    <div class="accordion accordion-flush" id="accordionJalur">
                        @foreach($gunung->jalur as $index => $jalur)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $jalur->id_jalur }}">
                                <button class="accordion-button {{ $index == 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $jalur->id_jalur }}">
                                    <div>
                                        <span class="fw-bold d-block">{{ $jalur->nama_jalur }}</span>
                                        <small class="text-muted">
                                            Kapasitas Harian: <span class="fw-bold text-dark">{{ $jalur->kapasitas_harian }}</span> orang
                                        </small>

                                        <div class="alert alert-warning py-1 px-2 mt-2 mb-0 small">
                                            <i class="bi bi-info-circle me-1"></i> Kuota dicek saat Anda memilih tanggal.
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse{{ $jalur->id_jalur }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" data-bs-parent="#accordionJalur">
                                <div class="accordion-body bg-light">

                                    <h6 class="fw-bold small text-muted mb-2">DAFTAR HARGA TIKET:</h6>
                                    <ul class="list-group list-group-flush mb-3 rounded">
                                        @forelse($jalur->harga as $harga)
                                        <li class="list-group-item d-flex justify-content-between align-items-center bg-white px-2 py-1">
                                            <span class="small">
                                                @if($harga->jenis_hari == 'weekday')
                                                <span class="badge bg-success me-1">Weekday</span> (Sen-Jum)
                                                @else
                                                <span class="badge bg-danger me-1">Weekend</span> (Sab-Min)
                                                @endif
                                            </span>
                                            <span class="fw-bold text-dark">Rp {{ number_format($harga->harga, 0, ',', '.') }}</span>
                                        </li>
                                        @empty
                                        <li class="list-group-item text-muted small text-center">Belum ada data harga.</li>
                                        @endforelse
                                    </ul>

                                    <div class="d-grid">
                                        @auth
                                        <a href="{{ route('user.booking', $jalur->id_jalur) }}" class="btn btn-primary fw-bold">
                                            Booking Sekarang
                                        </a>
                                        @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-dark">
                                            Login untuk Booking
                                        </a>
                                        @endauth
                                    </div>

                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-exclamation-circle fs-1 d-block mb-2"></i>
                        Belum ada jalur pendakian yang dibuka untuk gunung ini.
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection