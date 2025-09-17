<?php

namespace App\Http\Controllers;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Alternatif;
use App\Models\SubKriteria;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
      public function index()
    {
        $alternatif = Alternatif::all();
        $kriteria = Kriteria::all();
        $penilaian = Penilaian::all();
        return view('penilaian.index', compact('alternatif', "kriteria", "penilaian"));
    }

    public function create()
    {
        $kriteria= Kriteria::with("subKriterias")->get();
        return view('penilaian.create', compact('kriteria'));
    }

    public function store(Request $request)
    {
        $subKriteria = SubKriteria::whereIn('id', $request->subkriteria_ids)->get();
        $data = [];
        foreach ($subKriteria as $sub) {
            $data[] = [
                'alternatif_id' => $request->alternatif_id,
                'kriteria_id' => $sub->kriteria_id,
                'subkriteria_id' => $sub->id,
                'nilai' => $sub->bobot,
                'created_at' => now(),
            ];
        }
        Penilaian::insert($data);
        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil ditambahkan');
    }

    public function edit($id)
    {
        $penilaians = Penilaian::findOrFail($id);
        $alternatif = Alternatif::all();
        $subkriteria = SubKriteria::with('kriteria')->get();
        return view('penilaian.edit', compact('penilaian', 'alternatif', 'subkriteria'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'alternatif_id' => 'required|exists:alternatifs,id',
            'subkriteria_id' => 'required|exists:subkriterias,id',
            'nilai' => 'required|numeric',
        ]);

        $penilaian = Penilaian::findOrFail($id);
        $penilaian->update($request->all());
        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil diperbarui');
    }

    public function destroy($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $penilaian->delete();
        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil dihapus');
    }
}

