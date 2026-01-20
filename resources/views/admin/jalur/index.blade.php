@extends('layouts.admin')

@section('content')
<head>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Kelola Jalur Pendakian</h3>
    <a href="{{ route('admin.jalur.create') }}" class="btn btn-primary">+ Tambah Jalur</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="myTable">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Gunung</th>
                    <th>Nama Jalur</th>
                    <th>Kapasitas/Hari</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jalurs as $j)
                <tr>
                    <td class="ps-4">{{ $loop->iteration }}</td>
                    <td><span class="badge bg-secondary">{{ $j->gunung->nama }}</span></td>
                    <td class="fw-bold">{{ $j->nama_jalur }}</td>
                    <td>{{ $j->kapasitas_harian }} orang</td>
                    <td class="text-center">
                        <a href="{{ route('admin.jalur.edit', $j->id_jalur) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.jalur.destroy', $j->id_jalur) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus jalur ini?')">Hapus</button>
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