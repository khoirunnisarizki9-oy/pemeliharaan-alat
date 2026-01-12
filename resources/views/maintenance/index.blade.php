@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Data Pemeliharaan Alat</h3>
        <a href="{{ route('maintenance.create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered align-middle table-hover mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th style="width:50px">No</th>
                    <th>Nama Alat</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Komponen Diperiksa</th>
                    <th>Tindakan Perbaikan</th>
                    <th>Suku Cadang</th>
                    <th>Pelaksana</th>
                    <th style="width:160px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($maintenanceLogs as $log)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $log->nama_alat }}</td>
                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $log->jenis_pemeliharaan }}
                        </span>
                    </td>
                    <td>{{ $log->tanggal_perawatan }}</td>
                    <td>{{ $log->komponen_diperiksa }}</td>
                    <td>{{ $log->tindakan_perbaikan ?? '-' }}</td>
                    <td>{{ $log->suku_cadang_diganti ?? '-' }}</td>
                    <td>{{ $log->pelaksana }}</td>
                    <td class="text-center">

                        <a href="{{ route('maintenance.edit', $log->id) }}"
                           class="btn btn-warning btn-sm mb-1">
                            Edit
                        </a>

                        <form action="{{ route('maintenance.destroy', $log->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        Data pemeliharaan belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
