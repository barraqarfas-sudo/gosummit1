@extends('layouts.admin')

@section('content')
<head>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
</head>
<div class="container-fluid px-0">
    <h3 class="fw-bold mb-4">Dashboard Admin</h3>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card bg-primary text-white border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-white-50">Total Pendaki</h6>
                    <h2 class="fw-bold mb-0">{{ $total_pendaki }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-white-50">Total Pendapatan (Semua)</h6>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($total_pendapatan_all, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Perlu Verifikasi</h6>
                    <h2 class="fw-bold mb-0">{{ $transaksi_perlu_cek }}</h2>
                    <small>Transaksi</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-white-50">Gunung Terdaftar</h6>
                    <h2 class="fw-bold mb-0">{{ $total_gunung }}</h2>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <h4 class="fw-bold mb-3"><i class="bi bi-table me-2"></i>Laporan Transaksi</h4>
    
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body bg-light rounded">
            <form action="{{ route('admin.dashboard') }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Dari Tanggal</label>
                        <input type="date" name="tgl_awal" class="form-control" value="{{ $tgl_awal }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Sampai Tanggal</label>
                        <input type="date" name="tgl_akhir" class="form-control" value="{{ $tgl_akhir }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="semua" {{ $status_pilih == 'semua' ? 'selected' : '' }}>Semua Status</option>
                            <option value="selesai" {{ $status_pilih == 'selesai' ? 'selected' : '' }}>Selesai / Lunas</option>
                            <option value="terbayar" {{ $status_pilih == 'terbayar' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="batal" {{ $status_pilih == 'batal' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="bi bi-filter me-1"></i> Filter Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="myTable">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Tanggal Trx</th>
                            <th>Customer</th>
                            <th>Jalur & Tujuan</th>
                            <th>Tgl Mendaki</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Total Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $row)
                        <tr>
                            <td class="ps-4">{{ $loop->iteration }}</td>
                            <td>{{ $row->created_at->format('d M Y') }}<br><small class="text-muted">{{ $row->created_at->format('H:i') }}</small></td>
                            <td>
                                <span class="fw-bold text-dark">{{ $row->user->name }}</span><br>
                                <small class="text-muted font-monospace">{{ $row->kode_unik ?? '-' }}</small>
                            </td>
                            <td>
                                {{ $row->jalur->gunung->nama }}<br>
                                <span class="badge bg-light text-secondary border">Via {{ $row->jalur->nama_jalur }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal_mulai)->format('d M Y') }}</td>
                            
                            <td>
                                @if($row->status == 'selesai')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($row->status == 'batal')
                                    <span class="badge bg-danger">DIBATALKAN</span>
                                @elseif($row->status == 'terbayar')
                                    <span class="badge bg-info text-dark">Verifikasi</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Bayar</span>
                                @endif
                            </td>

                            <td class="text-end pe-4 fw-bold">
                                @if($row->status == 'batal')
                                    <span class="text-decoration-line-through text-muted small me-2">Rp {{ number_format($row->total_biaya, 0, ',', '.') }}</span>
                                    <span class="text-danger">0</span>
                                @else
                                    Rp {{ number_format($row->total_biaya, 0, ',', '.') }}
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Tidak ada data transaksi pada periode tanggal ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    
                    @if($laporan->count() > 0)
                    <tfoot class="bg-light">
                        <tr>
                            <td colspan="6" class="text-end fw-bold py-3 text-secondary">TOTAL PENDAPATAN (Periode Ini) :</td>
                            <td class="text-end fw-bold py-3 pe-4 text-success fs-6">
                                Rp {{ number_format($pendapatan_laporan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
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