@extends('layouts.app')

@section('title', 'Edit Subkriteria')

@section('content')
<div class="card">
    <div class="card-header">Edit Subkriteria</div>
    <div class="card-body">
        <form action="{{ route('subkriteria.update', $subkriteria->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label>Kriteria</label>
                <select name="kriteria_id" class="form-control" required>
                    @foreach($kriterias as $kriteria)
                        <option value="{{ $kriteria->id }}" {{ $subkriteria->kriteria_id == $kriteria->id ? 'selected' : '' }}>
                            {{ $kriteria->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Nama Subkriteria</label>
                <input type="text" name="nama" value="{{ $subkriteria->nama }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Bobot</label>
                <input type="number" name="bobot" value="{{ $subkriteria->bobot }}" step="0.01" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('subkriteria.index', ['kriteria' => request()->route('kriteria')]) }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
