@extends('layouts.user')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h3 class="fw-bold mb-4">Riwayat Booking</h3>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {!! session('success') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Gunung & Jalur</th>
                                    <th>Tanggal</th>
                                    <th>Total Biaya</th>
                                    <th>Metode & Status</th>
                                    <th class="text-center">Instruksi / Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayat as $item)
                                <tr>
                                    <td class="ps-4 text-muted">#{{ $item->id_pemesanan }}</td>
                                    <td>
                                        <span class="fw-bold text-dark">{{ $item->jalur->gunung->nama }}</span><br>
                                        <small class="text-muted">Via {{ $item->jalur->nama_jalur }}</small>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}</td>
                                    <td class="fw-bold">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>

                                    <td>
                                        @if($item->metode_pembayaran == 'tunai')
                                        <span class="badge bg-secondary mb-1"><i class="bi bi-cash"></i> Tunai</span>
                                        @else
                                        <span class="badge bg-primary mb-1"><i class="bi bi-bank"></i> Transfer</span>
                                        @endif
                                        <br>

                                        @if($item->status == 'menunggu pembayaran')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                        @elseif($item->status == 'terbayar')
                                        <span class="badge bg-success text-white">Tiket Telah Aktif</span>
                                        @elseif($item->status == 'dibatalkan')
                                        <span class="badge bg-danger">Cancel</span>
                                        @else
                                        <span class="badge bg-success">Selesai / Aktif</span>
                                        @endif
                                    </td>

                                    <td class="text-center" style="min-width: 200px;">

                                        @if($item->metode_pembayaran == 'tunai')
                                        <div class="bg-light border rounded p-2">
                                            <small class="text-muted d-block" style="font-size: 0.7rem;">TUNJUKKAN KODE INI:</small>
                                            <span class="fw-bold fs-5 text-dark font-monospace">{{ $item->kode_unik }}</span>
                                        </div>
                                        @if($item->status != 'terbayar')
                                        <small class="text-danger d-block mt-1 fst-italic" style="font-size: 0.75rem;">*Bayar di Pos Pendakian</small>
                                        @else
                                        <small class="text-success d-block mt-1 fw-bold"><i class="bi bi-check-circle"></i> Lunas</small>
                                        @endif

                                        @else
                                        @if($item->status == 'menunggu pembayaran')
                                        <button type="button" class="btn btn-sm btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#uploadModal{{ $item->id_pemesanan }}">
                                            <i class="bi bi-upload me-1"></i> Upload Bukti
                                        </button>
                                        @elseif($item->status == 'terbayar')
                                        <div class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Tiket Aktif</div>
                                        
                                        @elseif($item->status == 'dibatalkan')
                                        <div class="text-danger fw-bold"><i class="bi bi-check-circle-fill"></i>Dibatalkan</div>
                                        @else
                                        <span class="badge bg-success">Selesai / Aktif</span>
                                        @endif
                                        <small class="text-muted">Sedang diverifikasi admin...</small>
                                        @endif


                                        <div class="mt-2">
                                            @if($item->status != 'selesai' && $item->status != 'dibatalkan')
                                            <form action="{{ route('user.booking.cancel', $item->id_pemesanan) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-danger border-0" onclick="return confirm('Yakin ingin membatalkan pesanan ini? Data tidak bisa dikembalikan.')">
                                                    <i class="bi bi-x-circle"></i> Batalkan Pesanan
                                                </button>
                                            </form>
                                            @endif

                                            @if($item->status == 'dibatalkan')
                                            <span class="badge bg-danger">DIBATALKAN</span>
                                            @endif
                                        </div>

                                    </td>
                                </tr>

                                @if($item->metode_pembayaran == 'transfer')
                                <div class="modal fade" id="uploadModal{{ $item->id_pemesanan }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="{{ route('user.upload_pembayaran', $item->id_pemesanan) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Upload Bukti Transfer</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="alert alert-info small">
                                                        Silakan transfer sebesar <strong>Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</strong><br>
                                                        Ke Bank BRI: <strong>1234-5678-9000</strong> (GOSUMMIT)
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Foto Bukti</label>
                                                        <input type="file" name="bukti_pembayaran" class="form-control" required accept="image/*">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Kirim</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @endif

                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">Belum ada riwayat pendakian.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection