@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Data Pemeliharaan</h3>

    <form action="{{ route('maintenance.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Alat</label>
            <input type="text" name="nama_alat" class="form-control"
                   value="{{ $data->nama_alat }}" required>
        </div>

        <div class="mb-3">
            <label>Jenis Pemeliharaan</label>
            <select name="jenis_pemeliharaan" class="form-control">
                <option value="Preventif" {{ $data->jenis_pemeliharaan == 'Preventif' ? 'selected' : '' }}>
                    Preventif
                </option>
                <option value="Korektif" {{ $data->jenis_pemeliharaan == 'Korektif' ? 'selected' : '' }}>
                    Korektif
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Perawatan</label>
            <input type="date" name="tanggal_perawatan" class="form-control"
                   value="{{ $data->tanggal_perawatan }}" required>
        </div>

        <div class="mb-3">
            <label>Komponen Diperiksa</label>
            <textarea name="komponen_diperiksa" class="form-control">{{ $data->komponen_diperiksa }}</textarea>
        </div>

        <div class="mb-3">
            <label>Tindakan Perbaikan</label>
            <textarea name="tindakan_perbaikan" class="form-control">{{ $data->tindakan_perbaikan }}</textarea>
        </div>

        <div class="mb-3">
            <label>Suku Cadang</label>
            <input type="text" name="suku_cadang" class="form-control"
                   value="{{ $data->suku_cadang }}">
        </div>

        <div class="mb-3">
            <label>Pelaksana</label>
            <input type="text" name="pelaksana" class="form-control"
                   value="{{ $data->pelaksana }}" required>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('maintenance.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
