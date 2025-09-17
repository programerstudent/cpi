@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Kriteria</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">
            @csrf
            @method('PUT')


            <div class="mb-3">
                <label for="kode" class="form-label">kode</label>
                <input type="text" name="kode" id="kode" class="form-control @error('kode') is-invalid @enderror"
                       value="{{ old('kode', $kriteria->kode) }}" required>
                @error('kode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Kriteria</label>
                <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $kriteria->nama) }}" required>
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="bobot" class="form-label">Bobot (%)</label>
                <input type="number" step="0.01" name="bobot" id="bobot" class="form-control @error('bobot') is-invalid @enderror"
                       value="{{ old('bobot', $kriteria->bobot) }}" required>
                @error('bobot')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

                    <div class="mb-3">
            <label for="type" class="form-label">Sifat</label>
            <select id="type" name="sifat" class="form-select" required>
                <option value="1" {{ old('type', $type ?? '') == 1 ? 'selected' : '' }}>Tren Positif</option>
                <option value="0" {{ old('type', $type ?? '') == 0 ? 'selected' : '' }}>Tren Negatif</option>
            </select>
            @error('type')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
