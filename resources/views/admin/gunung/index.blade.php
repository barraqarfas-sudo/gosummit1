@extends('layouts.admin')

@section('content')
<head>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Kelola Data Gunung</h3>
    <a href="{{ route('admin.gunung.create') }}" class="btn btn-primary">+ Tambah Gunung</a>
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
                    <th>Nama Gunung</th>
                    <th>Lokasi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gunungs as $g)
                <tr>
                    <td class="ps-4">{{ $loop->iteration }}</td>
                    <td class="fw-bold">{{ $g->nama }}</td>
                    <td>{{ $g->lokasi }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.gunung.edit', $g->id_gunungs) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.gunung.destroy', $g->id_gunungs) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus gunung ini?')">Hapus</button>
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