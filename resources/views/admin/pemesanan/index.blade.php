@extends('layouts.admin')

@section('content')

<head>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
</head>
<h3 class="fw-bold mb-4">Verifikasi Tiket & Pembayaran</h3>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="mytable">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Pendaki</th>
                        <th>Tujuan</th>
                        <th>Metode Bayar</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                        <th>Bukti / Kode</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pemesanans as $p)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td>
                            <span class="fw-bold">{{ $p->user->name }}</span><br>
                            <small class="text-muted">{{ $p->user->email }}</small>
                        </td>
                        <td>
                            {{ $p->jalur->gunung->nama }}<br>
                            <span class="badge bg-light text-dark border">Via {{ $p->jalur->nama_jalur }}</span>
                        </td>

                        <td>
                            @if($p->metode_pembayaran == 'tunai')
                            <span class="badge bg-dark">TUNAI</span>
                            @else
                            <span class="badge bg-primary">TRANSFER</span>
                            @endif
                        </td>

                        <td class="fw-bold">Rp {{ number_format($p->total_biaya, 0, ',', '.') }}</td>

                        <td>
                            @if($p->status == 'menunggu pembayaran')
                            <span class="badge bg-warning text-dark">Belum Bayar</span>
                            @elseif($p->status == 'terbayar')
                            <span class="badge bg-info text-dark">Cek Bukti</span>
                            @else
                            <span class="badge bg-success">Selesai / Aktif</span>
                            @endif
                        </td>

                        <td>
                            @if($p->metode_pembayaran == 'tunai')
                            <div class="p-1 border rounded bg-light text-center" style="width: 100px;">
                                <small class="text-muted" style="font-size: 10px;">KODE TIKET</small><br>
                                <span class="fw-bold font-monospace text-primary">{{ $p->kode_unik }}</span>
                            </div>
                            @else
                            @if($p->bukti_pembayaran)
                            <button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#modalBukti{{ $p->id_pemesanan }}">
                                <i class="bi bi-image"></i> Foto
                            </button>
                            @else
                            <span class="text-muted small">-</span>
                            @endif
                            @endif
                        </td>

                        <td class="text-center">
                            @if($p->status == 'terbayar')
                            <button class="btn btn-sm btn-outline-success fw-bold opacity-75" disabled>
                                <i class="bi bi-check-circle-fill me-1"></i> Terverifikasi
                            </button>
                            @else
                            <form action="{{ route('admin.pemesanan.update', $p->id_pemesanan) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')

                                @if($p->metode_pembayaran == 'tunai')
                                <button type="submit" class="btn btn-sm btn-success shadow-sm" onclick="return confirm('Uang tunai sudah diterima dan sesuai?')">
                                    <i class="bi bi-cash-coin me-1"></i> Terima Tunai
                                </button>
                                @else
                                <button type="submit" class="btn btn-sm btn-primary shadow-sm" onclick="return confirm('Apakah bukti transfer ini valid?')">
                                    <i class="bi bi-check-lg me-1"></i> Verifikasi
                                </button>
                                @endif
                            </form>
                            @endif
                            @if($p->status == 'batal')
                            <span class="badge bg-danger">DIBATALKAN</span>

                            @elseif($p->status == 'selesai')
                            <button class="btn btn-sm btn-outline-success fw-bold opacity-75 mb-1" disabled>
                                <i class="bi bi-check-circle-fill"></i> Terverifikasi
                            </button>
                            <form action="{{ route('admin.pemesanan.batalkan', $p->id_pemesanan) }}" method="POST" class="d-block">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none p-0" onclick="return confirm('Batalkan paksa pesanan ini?')">
                                    <small>Batalkan</small>
                                </button>
                            </form>

                            @else

                            <form action="{{ route('admin.pemesanan.batalkan', $p->id_pemesanan) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-sm btn-danger mb-1" title="Tolak / Batalkan" onclick="return confirm('Yakin ingin membatalkan/menolak pesanan ini?')">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    
                    </tr>

                    @if($p->bukti_pembayaran)
                    <div class="modal fade" id="modalBukti{{ $p->id_pemesanan }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Bukti Transfer #{{ $p->id_pemesanan }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="{{ asset('storage/' . $p->bukti_pembayaran) }}" class="img-fluid rounded" alt="Bukti Transfer">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Belum ada data pemesanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
<script>
    $(document).ready(function() {
        $('#myTable').DataTable();
    });
</script>
@endsection