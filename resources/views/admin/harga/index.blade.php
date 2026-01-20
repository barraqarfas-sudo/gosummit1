@extends('layouts.admin')

@section('content')
<head>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Kelola Daftar Harga</h3>
    <a href="{{ route('admin.harga.create') }}" class="btn btn-primary">+ Tambah Harga</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0" id="myTable">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Gunung & Jalur</th>
                    <th>Jenis Hari</th>
                    <th>Harga Tiket</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hargas as $h)
                <tr>
                    <td class="ps-4">{{ $loop->iteration }}</td>
                    <td>
                        <span class="fw-bold">{{ $h->jalur->gunung->nama }}</span><br>
                        <span class="text-muted small">Via {{ $h->jalur->nama_jalur }}</span>
                    </td>
                    <td>
                        @if($h->jenis_hari == 'weekend')
                        <span class="badge bg-danger">Weekend (Sabtu-Minggu)</span>
                        @else
                        <span class="badge bg-success">Weekday (Senin-Jumat)</span>
                        @endif
                    </td>
                    <td class="fw-bold">Rp {{ number_format($h->harga, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.harga.edit', $h->id_harga) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.harga.destroy', $h->id_harga) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus harga ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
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