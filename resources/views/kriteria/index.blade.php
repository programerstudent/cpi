@extends('layouts.app')

@section('title', 'Data Kriteria')

@section('content')
<h3>Data Kriteria</h3>
<a href="{{ route('kriteria.create') }}" class="btn btn-primary mb-3">Tambah Kriteria</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode kriteria</th>
            <th>Nama</th>
            <th>Bobot kriteria</th>
            <th>sifat Kriteria</th>
            <th>Subkriteria</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kriteria as $k)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $k->kode }}</td>
            <td>{{ $k->nama }}</td>
            <td>{{ $k->bobot }}</td>
            <td>{{ $k->sifat == 1 ? 'positif' : 'negatif' }}</td>
            <td> {{$k->subkriteria}}
            <a href="{{ route('subkriteria.index', $k->id) }}" class="btn btn-success btn-sm">Tambah</a> </td>

        <td>

                <a href="{{ route('kriteria.edit', $k->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('kriteria.destroy', $k->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
