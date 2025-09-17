@extends('layouts.app')

@section('title', 'Edit Penilaian')

@section('content')
<div class="container">
    <h2>Edit Penilaian</h2>
    <form action="{{ route('penilaian.update', $penilaian->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>No</label>
            <select name="alternatif_id" class="form-control">
                @foreach($alternatifs as $alt)
                    <option value="{{ $alt->id }}" {{ $penilaian->alternatif_id == $alt->id ? 'selected' : '' }}>
                        {{ $alt->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Kode</label>
            <select name="kriteria_id" class="form-control">
                @foreach($kriterias as $k)
                    <option value="{{ $k->id }}" {{ $penilaian->kriteria_id == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <select name="subkriteria_id" class="form-control">
                @foreach($subkriterias as $sk)
                    <option value="{{ $sk->id }}" {{ $penilaian->subkriteria_id == $sk->id ? 'selected' : '' }}>
                        {{ $sk->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nilai</label>
            <input type="number" step="0.01" name="nilai" value="{{ $penilaian->nilai }}" class="form-control" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('penilaian.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
