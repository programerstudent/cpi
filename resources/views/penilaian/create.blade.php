@extends('layouts.app')

@section('title', 'Tambah Penilaian')

@section('content')
<div class="container">
    <h2>Tambah Penilaian</h2>

    <form action="{{ route('penilaian.store') }}" method="POST">
        @csrf
        <input type="hidden" name="alternatif_id" value="{{ request()->route('alternatif_id') }}">
        @forelse ($kriteria as $row=>$kr)
        <div class="mb-3">
            <label>{{ $kr->kode }} - {{ $kr->nama }}</label>
            <select name="subkriteria_ids[]" class="form-control" required>
                <option value="">-- Pilih Sub Kriteria --</option>
                @foreach($kr->subKriterias as $sk)
                    <option value="{{ $sk->id }}">{{ $sk->nama }}</option>
                @endforeach
            </select>
        </div>
        @empty
            Belum ada kriteria
        @endforelse
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('penilaian.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</script>
@endsection
