@extends('layouts.app')

@section('title', 'Data Alternatif')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Data Alternatif</h5>
        <a href="{{ route('alternatif.create') }}" class="btn btn-primary btn-sm">Tambah Alternatif</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class >{{ session('success') }}</div>
        @endif
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Alternatif</th>
                    <th>Nama Alternatif</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alternatif as $alt)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $alt->kode }}</td>
                        <td>{{ $alt->nama }}</td>
                        <td>
                            <a href="{{ route('alternatif.edit', $alt->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('alternatif.destroy', $alt->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus data?')" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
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
