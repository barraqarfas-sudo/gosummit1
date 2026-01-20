@extends('layouts.user')

@section('content')
<div class="container py-5">
    <div class="row g-5">

        <div class="col-lg-8">
            <h2 class="fw-bold mb-4">Formulir Pemesanan Tiket</h2>

            @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('user.booking.store') }}" method="POST">
                @csrf
                <input type="hidden" name="jalur_id" value="{{ $jalur->id_jalur }}">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0 text-primary">1. Rencana Perjalanan</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tanggal Mulai Mendaki</label>
                                <input type="date" name="tanggal_mulai" id="tgl_mendaki" class="form-control" required min="{{ date('Y-m-d') }}">
                                <div id="info-kuota" class="mt-2 small"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Lama Pendakian (Hari)</label>
                                <div class="input-group">
                                    <input type="number" name="lama_pendakian" class="form-control" value="2" min="1" max="5" required>
                                    <span class="input-group-text">Hari</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-primary">2. Data Anggota Tim</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addAnggota()">
                            <i class="bi bi-person-plus-fill me-1"></i> Tambah Anggota
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <p class="small text-muted mb-3">Isi data seluruh pendaki termasuk ketua tim (akun Anda).</p>

                        <div id="anggota-container">
                            <div class="row g-2 mb-3 pb-3 border-bottom anggota-row">
                                <div class="col-md-4">
                                    <label class="form-label small">Nama Lengkap</label>
                                    <input type="text" name="nama_anggota[]" class="form-control" value="{{ Auth::user()->name }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small">No Telepon</label>
                                    <input type="text" name="nik_anggota[]" class="form-control" placeholder="" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">Tanggal Lahir</label>
                                    <input type="date" name="tgl_lahir_anggota[]" class="form-control" required>
                                </div>
                                <div class="col-md-1 d-flex align-items-end">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0 text-primary">3. Metode Pembayaran</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-check custom-option p-3 border rounded">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="bayarTransfer" value="transfer" checked>
                                    <label class="form-check-label w-100 cursor-pointer" for="bayarTransfer">
                                        <span class="fw-bold d-block"><i class="bi bi-bank me-2"></i>Transfer Bank (Non-Tunai)</span>
                                        <small class="text-muted">Wajib upload bukti transfer setelah booking.</small>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-check custom-option p-3 border rounded">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="bayarTunai" value="tunai">
                                    <label class="form-check-label w-100 cursor-pointer" for="bayarTunai">
                                        <span class="fw-bold d-block"><i class="bi bi-cash-coin me-2"></i>Bayar Tunai di Lokasi</span>
                                        <small class="text-muted">Dapatkan kode unik untuk pembayaran di pos pendakian.</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 py-3 fw-bold shadow">
                    <i class="bi bi-check-circle-fill me-2"></i> Konfirmasi & Pesan Tiket
                </button>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                @if($jalur->gunung->gambar)
                <img src="{{ asset('storage/' . $jalur->gunung->gambar) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Gunung">
                @endif

                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-1">{{ $jalur->gunung->nama }}</h5>
                    <p class="text-muted mb-3"><i class="bi bi-signpost-2 me-1"></i> Via {{ $jalur->nama_jalur }}</p>

                    <hr>

                    <h6 class="fw-bold small text-secondary mb-3">DETAIL TARIF (Per Orang/Hari)</h6>
                    <ul class="list-group list-group-flush mb-4">
                        @forelse($jalur->harga as $h)
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>
                                @if($h->jenis_hari == 'weekday')
                                <span class="badge bg-success me-1">Weekday</span>
                                @else
                                <span class="badge bg-danger me-1">Weekend</span>
                                @endif
                            </span>
                            <span class="fw-bold">Rp {{ number_format($h->harga, 0, ',', '.') }}</span>
                        </li>
                        @empty
                        <li class="list-group-item text-muted small px-0">Harga belum diatur oleh admin.</li>
                        @endforelse
                    </ul>

                    <div class="alert alert-info small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Total biaya akan dihitung otomatis di halaman selanjutnya setelah Anda menekan tombol Konfirmasi.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        // Saat tanggal berubah
        $('#tgl_mendaki').on('change', function() {
            var tanggal = $(this).val();
            var jalurId = "{{ $jalur->id_jalur }}"; // Ambil ID jalur dari PHP
            var infoDiv = $('#info-kuota');

            // Reset tampilan dulu
            infoDiv.html('<span class="text-muted"><i class="bi bi-arrow-repeat spinner-border spinner-border-sm"></i> Mengecek ketersediaan...</span>');

            if (tanggal) {
                $.ajax({
                    url: "{{ route('check.quota') }}", // Panggil route yang kita buat tadi
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}", // Token keamanan wajib Laravel
                        jalur_id: jalurId,
                        tanggal: tanggal
                    },
                    success: function(response) {
                        // Jika Sukses, Tampilkan Sisa Kuota
                        if (response.sisa > 0) {
                            infoDiv.html(`
                                <div class="alert alert-success py-1 px-2 mb-0 border-success">
                                    <i class="bi bi-check-circle-fill me-1"></i> 
                                    <strong>Masih Tersedia!</strong> Sisa Kuota: <strong>${response.sisa}</strong> orang.
                                </div>
                            `);
                        } else {
                            // Jika Penuh
                            infoDiv.html(`
                                <div class="alert alert-danger py-1 px-2 mb-0 border-danger">
                                    <i class="bi bi-x-circle-fill me-1"></i> 
                                    <strong>Kuota Penuh!</strong> Silakan pilih tanggal lain.
                                </div>
                            `);
                            // Opsional: Reset input tanggal agar user tidak nekat submit
                            $('#tgl_mendaki').val('');
                        }
                    },
                    error: function() {
                        infoDiv.html('<span class="text-danger">Gagal mengecek kuota. Silakan coba lagi.</span>');
                    }
                });
            } else {
                infoDiv.html(''); // Kosongkan jika tanggal dihapus
            }
        });
    });

    function addAnggota() {
        const container = document.getElementById('anggota-container');
        const html = `
            <div class="row g-2 mb-3 pb-3 border-bottom anggota-row">
                <div class="col-md-4">
                    <input type="text" name="nama_anggota[]" class="form-control" placeholder="Nama Anggota" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="nik_anggota[]" class="form-control" placeholder="No Telepon" required>
                </div>
                <div class="col-md-3">
                    <input type="date" name="tgl_lahir_anggota[]" class="form-control" required>
                </div>
                <div class="col-md-1 d-flex align-items-center">
                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="this.closest('.anggota-row').remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
    }
</script>

@endsection