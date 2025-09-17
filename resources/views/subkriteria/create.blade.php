@extends('layouts.app')

@section('title', 'Tambah Subkriteria')

@section('content')
<div class="card">
    <div class="card-header">Tambah Subkriteria</div>
    <div class="card-body">
        <form action="{{ route('subkriteria.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Kriteria</label>
                <select name="kriteria_id" class="form-control" required>
                    @foreach($kriterias as $kriteria)
                        <option value="{{ $kriteria->id }}">{{ $kriteria->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Nama Subkriteria</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Bobot</label>
                <input type="number" name="bobot" step="0.01" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('subkriteria.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
