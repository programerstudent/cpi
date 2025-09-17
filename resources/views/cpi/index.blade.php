@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Hasil Perhitungan CPI - Pemilihan Tempat Pariwisata</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Peringkat</th>
                <th>Nama Tempat</th>
                <th>Skor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasil as $i => $row)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row['alternatif'] }}</td>
                <td>{{ number_format($row['skor'], 4) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
