@extends('layouts.app')

@section('title', 'Data Alternatif')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Data Penilaian</h5>
        <a href="{{ route('alternatif.create') }}" class="btn btn-primary btn-sm">Proses Perangkingan</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class >{{ session('success') }}</div>
        @endif
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    @foreach ($kriteria as $k)
                        <th>{{ $k->kode }}</th>
                    @endforeach
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alternatif as $alt)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $alt->kode }}</td>
                        <td>{{ $alt->nama }}</td>
                        @foreach ($kriteria as $k)
                            <td>{{ $penilaian->where("alternatif_id", $alt->id)->where("kriteria_id", $k->id)->first()->nilai ?? 0 }}</td>
                        @endforeach
                        <td>
                            <a href="{{ route('penilaian.create', $alt->id) }}" class="btn btn-warning btn-sm">Nilai</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
