@extends('layouts.app')

@section('content')
<h3>Dashboard Pemeliharaan Alat</h3>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('maintenance.create') }}" class="btn btn-primary mb-3">
    + Tambah Data
</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nama Alat</th>
            <th>Jenis</th>
            <th>Tanggal</th>
            <th>Komponen</th>
            <th>Tindakan</th>
            <th>Suku Cadang</th>
            <th>Pelaksana</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($maintenanceLogs as $log)
        <tr>
            <td>{{ $log->nama_alat }}</td>
            <td>{{ $log->jenis_pemeliharaan }}</td>
            <td>{{ $log->tanggal_perawatan }}</td>
            <td>{{ $log->komponen_diperiksa }}</td>
            <td>{{ $log->tindakan_perbaikan ?? '-' }}</td>
            <td>{{ $log->suku_cadang_diganti ?? '-' }}</td>
            <td>{{ $log->pelaksana }}</td>
            <td>
                <a href="{{ route('maintenance.edit', $log->id) }}"
                   class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('maintenance.destroy', $log->id) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">Data belum ada</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
