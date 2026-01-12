@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Data Pemeliharaan</h3>

    <form action="{{ route('maintenance.store') }}" method="POST">
        @csrf

        <div class="mb-2">
            <label>Nama Alat</label>
            <input type="text" name="nama_alat" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Jenis Pemeliharaan</label>
            <select name="jenis_pemeliharaan" class="form-control" required>
                <option value="Preventif">Preventif</option>
                <option value="Korektif">Korektif</option>
            </select>
        </div>

        <div class="mb-2">
            <label>Tanggal Perawatan</label>
            <input type="date" name="tanggal_perawatan" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Komponen Diperiksa</label>
            <textarea name="komponen_diperiksa" class="form-control" required></textarea>
        </div>

        <div class="mb-2">
            <label>Tindakan Perbaikan</label>
            <textarea name="tindakan_perbaikan" class="form-control"></textarea>
        </div>

        <div class="mb-2">
            <label>Suku Cadang Diganti</label>
            <input type="text" name="suku_cadang_diganti" class="form-control">
        </div>

        <div class="mb-3">
            <label>Pelaksana</label>
            <input type="text" name="pelaksana" class="form-control" required>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
