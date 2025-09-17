@extends('layouts.app')

@section('title', 'Tambah Alternatif')

@section('content')
<div class="card">
    <div class="card-header">Tambah Alternatif</div>
    <div class="card-body">
        <form action="{{ route('alternatif.index') }}" method="POST">
            @csrf
              <div class="mb-3">
                <label>Kode Alternatif</label>
                <input type="text" name="kode" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama Alternatif</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
