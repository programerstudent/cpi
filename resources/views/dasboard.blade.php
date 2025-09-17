@extends('layouts.app')

@section('title', 'Dashboard SPK CPI')

@section('content')
<div class="container">
    <h1 class="mb-4">Dashboard SPK CPI - Tempat Pariwisata</h1>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Kriteria</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $jumlahKriteria }} Kriteria</h5>
                    <a href="{{ route('kriteria.index') }}" class="btn btn-light btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Subkriteria</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $jumlahSubkriteria }} Subkriteria</h5>
                    <a href="{{ route('subkriteria.index') }}" class="btn btn-light btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Alternatif</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $jumlahAlternatif }} Alternatif</h5>
                    <a href="{{ route('alternatif.index') }}" class="btn btn-light btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>

    <hr>

    <div class="mt-4">
        <a href="{{ route('cpi.index') }}" class="btn btn-danger btn-lg">Mulai Perhitungan CPI</a>
    </div>
</div>
@endsection
