@extends('layouts.app')

@section('title', 'Edit Alternatif')

@section('content')
<div class="card">
    <div class="card-header">Edit Alternatif</div>
    <div class="card-body">
        <form action="{{ route('alternatif.update', $alternatif->id) }}" method="POST">
            @csrf @method('PUT')
             <div class="mb-3">
                <label>Kode Alternatif</label>
                <input type="text" name="kode" value="{{ $alternatif->kode }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama Alternatif</label>
                <input type="text" name="nama" value="{{ $alternatif->nama }}" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
