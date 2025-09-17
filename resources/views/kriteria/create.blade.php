@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
<h3>Tambah Kriteria</h3>
<form action="{{ route('kriteria.store') }}" method="POST">
    @csrf
     <div class="mb-3">
        <label>kode kriteria</label>
        <input type="number" step="0.01" name="kode" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Nama kriteria</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Bobot kriteria</label>
        <input type="number" step="0.01" name="bobot" class="form-control" required>
    </div>
    <div class="mb-3">
    <label for="type" class="form-label">Sifat</label>
    <select id="type" name="sifat" class="form-select" required>
        <option value="1" {{ old('sifat', $type ?? '1') == '1' ? 'selected' : '' }}>Tren Positif</option>
        <option value="0" {{ old('sifat', $type ?? '0') == '0' ? 'selected' : '' }}>Tren Negatif</option>
    </select>
    @error('type')
        <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
</div>

    <button type="submit" class="btn btn-success">Simpan</button>
</form>
@endsection
