@extends('layouts.app')

@section('title', 'Data Subkriteria')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Data Subkriteria</h5>
        <a href="{{ route('subkriteria.create', ['kriteria' => request()->route('kriteria')]) }}" class="btn btn-primary btn-sm">Tambah Subkriteria</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Subkriteria</th>
                    <th>nilai Bobot</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subkriterias as $sub)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $sub->nama }}</td>
                        <td>{{ $sub->bobot }}</td>
                        <td>
                            <a href="{{ route('subkriteria.edit', $sub->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('subkriteria.destroy', $sub->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus data?')" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
